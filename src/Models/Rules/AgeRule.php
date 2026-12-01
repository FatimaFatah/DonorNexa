<?php

namespace DonorNexa\Models\Rules;

use DateTimeImmutable;
use DateTimeZone;
use DonorNexa\Contracts\EligibilityRule;


class AgeRule implements EligibilityRule
{
    public function check(array $donor, array $cfg, DateTimeImmutable $today): ?string
    {
        $age = (new DateTimeImmutable($donor['dob'], new DateTimeZone('Asia/Karachi')))->diff($today)->y;

        if ($age < $cfg['min_age'] || $age > $cfg['max_age']) {
            return "Age must be between {$cfg['min_age']} and {$cfg['max_age']} years.";
        }

        return null;
    }
}
