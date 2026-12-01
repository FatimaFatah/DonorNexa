<?php

namespace DonorNexa\Services;

use DonorNexa\Contracts\RankingStrategy;
use DonorNexa\Models\BloodRequest;
use DonorNexa\Repositories\MatchRepository;
use DonorNexa\Repositories\NotificationRepository;
use DonorNexa\Repositories\RequestRepository;

class MatchingService
{
    private static ?RankingStrategy $strategy = null;

    public static function notifyPool(int $requestId): int
    {
        $req = RequestRepository::find($requestId);

        if (!$req || $req['status'] !== 'open') {
            return 0;
        }

        $slots = (int) $req['pool_size'] - MatchRepository::countAll($requestId);
        $needed = BloodRequest::remaining($req) - MatchRepository::countStatus($requestId, ['accepted']);

        if ($slots <= 0 || $needed <= 0) {
            return 0;
        }

        $groups = CompatibilityService::donorGroupsFor($req['blood_group']);
        $ranked = [];

        foreach (MatchRepository::candidates($groups, $requestId) as $candidate) {
            $ranked[] = ['donor' => $candidate, 'score' => self::score($candidate, $req)];
        }

        usort($ranked, static fn (array $a, array $b): int => $b['score'] <=> $a['score']);

        $picked = array_slice($ranked, 0, $slots);
        $message = sprintf(
            'New %s request: %s blood needed in %s. Open "Matched requests" to respond.',
            strtolower(label($req['urgency'])),
            $req['blood_group'],
            $req['city_name']
        );

        foreach ($picked as $row) {
            $donorId = (int) $row['donor']['user_id'];
            MatchRepository::insert($requestId, $donorId, $row['score']);
            NotificationRepository::add($donorId, $message);
        }

        if ($picked !== []) {
            AuditService::log('donors_notified', 'blood_request', $requestId, null, (string) count($picked));
        }

        return count($picked);
    }

    public static function score(array $candidate, array $request): float
    {
        return self::strategy()->score($candidate, $request);
    }

    public static function useStrategy(RankingStrategy $strategy): void
    {
        self::$strategy = $strategy;
    }

    private static function strategy(): RankingStrategy
    {
        return self::$strategy ??= new WeightedRankingStrategy();
    }
}