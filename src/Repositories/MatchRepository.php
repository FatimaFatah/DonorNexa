<?php

namespace DonorNexa\Repositories;

use DonorNexa\Core\Database;

class MatchRepository
{
    public static function candidates(array $groups, int $requestId): array
    {
        if ($groups === []) {
            return [];
        }

        $in = implode(',', array_fill(0, count($groups), '?'));
        $sql = "SELECT v.user_id, v.name, v.blood_group, v.city_id, v.city_name, v.days_since_last,
                       (SELECT COUNT(*) FROM request_matches m
                        WHERE m.donor_id = v.user_id AND m.status IN ('accepted','donated')) AS yes_count,
                       (SELECT COUNT(*) FROM request_matches m
                        WHERE m.donor_id = v.user_id
                          AND m.status IN ('accepted','donated','declined')) AS responded_count
                FROM v_eligible_donors v
                WHERE v.blood_group IN ($in)
                  AND v.user_id NOT IN (SELECT donor_id FROM request_matches WHERE request_id = ?)";
        $st = Database::connect()->prepare($sql);
        $st->execute(array_merge($groups, [$requestId]));

        return $st->fetchAll();
    }

    public static function countAll(int $requestId): int
    {
        $st = Database::connect()->prepare('SELECT COUNT(*) FROM request_matches WHERE request_id = :r');
        $st->execute([':r' => $requestId]);

        return (int) $st->fetchColumn();
    }

    public static function countStatus(int $requestId, array $statuses): int
    {
        $in = implode(',', array_fill(0, count($statuses), '?'));
        $st = Database::connect()->prepare(
            "SELECT COUNT(*) FROM request_matches WHERE request_id = ? AND status IN ($in)"
        );
        $st->execute(array_merge([$requestId], $statuses));

        return (int) $st->fetchColumn();
    }

    public static function insert(int $requestId, int $donorId, float $score): int
    {
        $pdo = Database::connect();
        $st = $pdo->prepare(
            'INSERT INTO request_matches (request_id, donor_id, score) VALUES (:r, :d, :s)'
        );
        $st->execute([':r' => $requestId, ':d' => $donorId, ':s' => $score]);

        return (int) $pdo->lastInsertId();
    }

    public static function forRequestRanked(int $requestId): array
    {
        $sql = "SELECT m.id, m.donor_id, m.score, m.status, m.responded_at, m.decline_reason,
                       u.name, d.blood_group, d.phone, d.last_donation_date, d.total_donations,
                       c.city_name
                FROM request_matches m
                JOIN donors d ON d.user_id = m.donor_id
                JOIN users u ON u.id = d.user_id
                JOIN cities c ON c.id = d.city_id
                WHERE m.request_id = :r
                ORDER BY FIELD(m.status, 'accepted','donated','notified','declined','no_response'), m.score DESC";
        $st = Database::connect()->prepare($sql);
        $st->execute([':r' => $requestId]);

        return $st->fetchAll();
    }

    public static function forDonor(int $donorId): array
    {
        $sql = "SELECT m.id, m.status, m.score, m.notified_at, m.responded_at, m.decline_reason,
                       r.id AS request_id, r.blood_group, r.units_needed, r.units_fulfilled,
                       r.urgency, r.required_by, r.status AS request_status, r.ward,
                       h.hospital_name, c.city_name
                FROM request_matches m
                JOIN blood_requests r ON r.id = m.request_id
                JOIN hospitals h ON h.user_id = r.hospital_id
                JOIN cities c ON c.id = h.city_id
                WHERE m.donor_id = :d
                ORDER BY m.notified_at DESC, m.id DESC";
        $st = Database::connect()->prepare($sql);
        $st->execute([':d' => $donorId]);

        return $st->fetchAll();
    }

    public static function find(int $matchId): ?array
    {
        $sql = "SELECT m.*, r.hospital_id, r.status AS request_status, r.required_by,
                       r.units_needed, r.units_fulfilled, r.blood_group AS request_group
                FROM request_matches m
                JOIN blood_requests r ON r.id = m.request_id
                WHERE m.id = :id";
        $st = Database::connect()->prepare($sql);
        $st->execute([':id' => $matchId]);

        return $st->fetch() ?: null;
    }

    public static function setStatus(int $matchId, string $status): void
    {
        $st = Database::connect()->prepare(
            'UPDATE request_matches SET status = :s, responded_at = NOW() WHERE id = :id'
        );
        $st->execute([':s' => $status, ':id' => $matchId]);
    }

    public static function decline(int $matchId, int $donorId, ?string $reason): bool
    {
        $st = Database::connect()->prepare(
            "UPDATE request_matches
             SET status = 'declined', decline_reason = :reason, responded_at = NOW()
             WHERE id = :id AND donor_id = :d AND status = 'notified'"
        );
        $st->execute([':reason' => $reason ?: null, ':id' => $matchId, ':d' => $donorId]);

        return $st->rowCount() > 0;
    }

    public static function markNoResponse(int $requestId): array
    {
        $pdo = Database::connect();
        $st = $pdo->prepare("SELECT donor_id FROM request_matches WHERE request_id = :r AND status = 'notified'");
        $st->execute([':r' => $requestId]);
        $donors = array_map('intval', $st->fetchAll(\PDO::FETCH_COLUMN));

        $up = $pdo->prepare(
            "UPDATE request_matches SET status = 'no_response' WHERE request_id = :r AND status = 'notified'"
        );
        $up->execute([':r' => $requestId]);

        return $donors;
    }

    public static function acceptedDonorIds(int $requestId): array
    {
        $st = Database::connect()->prepare(
            "SELECT donor_id FROM request_matches WHERE request_id = :r AND status = 'accepted'"
        );
        $st->execute([':r' => $requestId]);

        return array_map('intval', $st->fetchAll(\PDO::FETCH_COLUMN));
    }
}