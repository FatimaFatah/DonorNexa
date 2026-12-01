<?php

namespace DonorNexa\Models\Rules;

use DateTimeImmutable;
use DonorNexa\Contracts\EligibilityRule;

class WeightRule implements EligibilityRule
{
    public function check(array $donor, array $cfg, DateTimeImmutable $today): ?string
    {
        if ((float) $donor['weight'] < $cfg['min_weight']) {
            return "Weight must be at least {$cfg['min_weight']} kg.";
        }

        return null;
    }
}
