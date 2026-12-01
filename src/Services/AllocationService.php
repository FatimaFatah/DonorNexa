<?php

namespace DonorNexa\Services;

use DonorNexa\Core\Database;
use DonorNexa\Models\BloodRequest;
use DonorNexa\Repositories\HospitalRepository;
use DonorNexa\Repositories\RequestRepository;
use DonorNexa\Repositories\MatchRepository;
use DonorNexa\Repositories\NotificationRepository;
use PDO;
use Throwable;

class AllocationService
{
    public const TRUST_PENALTY_CANCEL = 10;

    public static function respond(int $donorId, int $matchId, string $action, ?string $reason = null): string
    {
        $match = MatchRepository::find($matchId);

        if (!$match || (int) $match['donor_id'] !== $donorId) {
            return 'not_found';
        }

        if ($action !== 'decline') {
            return self::accept($donorId, $matchId);
        }

        $reason = $reason !== null ? mb_substr(trim($reason), 0, 255) : null;

        if (!MatchRepository::decline($matchId, $donorId, $reason)) {
            return 'not_pending';
        }

        AuditService::log('match_declined', 'request_match', $matchId, 'notified', 'declined', $donorId);

        return 'declined';
    }

    public static function accept(int $donorId, int $matchId): string
    {
        $pdo = Database::connect();
        $match = MatchRepository::find($matchId);

        if (!$match || (int) $match['donor_id'] !== $donorId) {
            return 'not_found';
        }

        $requestId = (int) $match['request_id'];

        try {
            $pdo->beginTransaction();

            $req = self::lockRequest($pdo, $requestId);

            $st = $pdo->prepare('SELECT status FROM request_matches WHERE id = :id AND donor_id = :d FOR UPDATE');
            $st->execute([':id' => $matchId, ':d' => $donorId]);
            $status = $st->fetchColumn();

            $result = 'accepted';

            if ($status === false) {
                $result = 'not_found';
            } elseif ($status !== 'notified') {
                $result = 'not_pending';
            } elseif ($req['status'] !== 'open' || strtotime($req['required_by']) <= time()) {
                $result = 'closed';
            } else {
                $taken = (int) self::count($pdo, $requestId, ['accepted']);
                if ((int) $req['units_fulfilled'] + $taken >= (int) $req['units_needed']) {
                    $result = 'full';
                }
            }

            if ($result === 'accepted') {
                $up = $pdo->prepare(
                    "UPDATE request_matches SET status = 'accepted', responded_at = NOW() WHERE id = :id"
                );
                $up->execute([':id' => $matchId]);
            }

            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('[accept] ' . $e->getMessage(), 3, BASE_PATH . '/logs/error.log');

            return 'error';
        }

        if ($result === 'accepted') {
            AuditService::log('match_accepted', 'request_match', $matchId, 'notified', 'accepted', $donorId);
            NotificationRepository::add(
                (int) $match['hospital_id'],
                'A donor accepted your ' . $match['request_group'] . ' request.'
            );
        }

        return $result;
    }

    public static function recordDonation(int $hospitalId, int $matchId, int $units): string
    {
        $pdo = Database::connect();
        $match = MatchRepository::find($matchId);

        if (!$match || (int) $match['hospital_id'] !== $hospitalId) {
            return 'not_found';
        }
        if ($match['status'] !== 'accepted') {
            return 'not_accepted';
        }

        $requestId = (int) $match['request_id'];

        try {
            $pdo->beginTransaction();

            $req = self::lockRequest($pdo, $requestId);

            $st = $pdo->prepare('SELECT status FROM request_matches WHERE id = :id FOR UPDATE');
            $st->execute([':id' => $matchId]);
            $status = $st->fetchColumn();

            $result = 'recorded';

            if ($status !== 'accepted') {
                $result = 'not_accepted';
            } elseif ($req['status'] !== 'open') {
                $result = 'closed';
            } elseif ($units > BloodRequest::remaining($req)) {
                $result = 'over_units';
            }

            if ($result === 'recorded') {
                $ins = $pdo->prepare(
                    'INSERT INTO donations (match_id, units, donated_on, verified_by)
                     VALUES (:m, :u, CURDATE(), :v)'
                );
                $ins->execute([':m' => $matchId, ':u' => $units, ':v' => $hospitalId]);

                $up = $pdo->prepare('UPDATE blood_requests SET units_fulfilled = units_fulfilled + :u WHERE id = :id');
                $up->execute([':u' => $units, ':id' => $requestId]);

                if ((int) $req['units_fulfilled'] + $units >= (int) $req['units_needed']) {
                    $pdo->prepare("UPDATE blood_requests SET status = 'fulfilled' WHERE id = :id")
                        ->execute([':id' => $requestId]);
                    MatchRepository::markNoResponse($requestId);
                }
            }

            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('[donation] ' . $e->getMessage(), 3, BASE_PATH . '/logs/error.log');

            return 'error';
        }

        if ($result === 'recorded') {
            AuditService::log('donation_recorded', 'donation', $matchId, 'accepted', 'donated:' . $units);
            NotificationRepository::add((int) $match['donor_id'], 'Thank you! Your donation has been recorded.');
        }

        return $result;
    }

    public static function closeRequest(int $hospitalId, int $requestId, string $action): string
    {
        if (!in_array($action, ['fulfilled', 'cancelled'], true)) {
            return 'invalid';
        }

        $pdo = Database::connect();
        $req = RequestRepository::findForHospital($requestId, $hospitalId);

        if (!$req) {
            return 'not_found';
        }

        try {
            $pdo->beginTransaction();
            $locked = self::lockRequest($pdo, $requestId);

            if ($locked['status'] !== 'open') {
                $pdo->rollBack();

                return 'closed';
            }

            $pdo->prepare('UPDATE blood_requests SET status = :s WHERE id = :id')
                ->execute([':s' => $action, ':id' => $requestId]);
            MatchRepository::markNoResponse($requestId);

            if ($action === 'cancelled') {
                HospitalRepository::adjustTrust($hospitalId, -self::TRUST_PENALTY_CANCEL);
            }

            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('[close] ' . $e->getMessage(), 3, BASE_PATH . '/logs/error.log');

            return 'error';
        }

        foreach (MatchRepository::acceptedDonorIds($requestId) as $donorId) {
            NotificationRepository::add($donorId, "A request you accepted was {$action}. Thank you for responding.");
        }
        AuditService::log('request_' . $action, 'blood_request', $requestId, 'open', $action);

        return $action;
    }

    private static function lockRequest(PDO $pdo, int $requestId): array
    {
        $st = $pdo->prepare(
            'SELECT id, hospital_id, status, units_needed, units_fulfilled, required_by, blood_group
             FROM blood_requests WHERE id = :id FOR UPDATE'
        );
        $st->execute([':id' => $requestId]);
        $row = $st->fetch();

        if (!$row) {
            throw new \RuntimeException("Request $requestId not found while locking.");
        }

        return $row;
    }

    private static function count(PDO $pdo, int $requestId, array $statuses): int
    {
        $in = implode(',', array_fill(0, count($statuses), '?'));
        $st = $pdo->prepare("SELECT COUNT(*) FROM request_matches WHERE request_id = ? AND status IN ($in)");
        $st->execute(array_merge([$requestId], $statuses));

        return (int) $st->fetchColumn();
    }

    public static function messageFor(string $result): string
    {
        return match ($result) {
            'accepted'     => 'Thank you! You have accepted this request. The hospital will contact you.',
            'declined'     => 'You have declined this request. Thank you for letting us know.',
            'recorded'     => 'Donation recorded and inventory updated.',
            'full'         => 'All required units have already been allocated to other donors.',
            'closed'       => 'This request is no longer open.',
            'not_pending'  => 'This request has already been responded to.',
            'not_accepted' => 'Only accepted donors can donate. Accept status is required first.',
            'over_units'   => 'Units entered are more than the units still needed.',
            'not_found'    => 'Request not found.',
            'fulfilled'    => 'Request marked as fulfilled.',
            'cancelled'    => 'Request cancelled. Your trust score has been reduced.',
            'invalid'      => 'Invalid action.',
            default        => 'Something went wrong. Please try again.',
        };
    }
}