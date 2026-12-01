<?php

namespace DonorNexa\Services;

use DonorNexa\Contracts\RankingStrategy;

class WeightedRankingStrategy implements RankingStrategy
{
    private const DAY_CAP = 365;

    public function score(array $candidate, array $request): float
    {
        $exact  = $candidate['blood_group'] === $request['blood_group'] ? 40.0 : 20.0;
        $city   = (int) $candidate['city_id'] === (int) $request['city_id'] ? 25.0 : 0.0;
        $days   = min((int) $candidate['days_since_last'], self::DAY_CAP);
        $recent = $days / self::DAY_CAP * 20.0;
        $rate   = ((int) $candidate['yes_count'] + 1) / ((int) $candidate['responded_count'] + 2);

        return round($exact + $city + $recent + $rate * 15.0, 2);
    }
}
