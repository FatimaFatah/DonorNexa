<?php

namespace DonorNexa\Models\Rules;

use DateTimeImmutable;
use DonorNexa\Contracts\EligibilityRule;


class AvailabilityRule implements EligibilityRule
{
    public function check(array $donor, array $cfg, DateTimeImmutable $today): ?string
    {
        return (int) $donor['is_available'] === 1
            ? null
            : 'You are switched OFF. Switch ON availability to receive requests.';
    }
}
