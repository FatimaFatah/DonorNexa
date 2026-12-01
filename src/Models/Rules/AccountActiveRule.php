<?php

namespace DonorNexa\Models\Rules;

use DateTimeImmutable;
use DonorNexa\Contracts\EligibilityRule;

class AccountActiveRule implements EligibilityRule
{
    public function check(array $donor, array $cfg, DateTimeImmutable $today): ?string
    {
        return ($donor['status'] ?? '') === 'active' ? null : 'Your account is not active.';
    }
}
