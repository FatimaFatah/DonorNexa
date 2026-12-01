<?php

namespace DonorNexa\Models\Rules;

use DateTimeImmutable;
use DateTimeZone;
use DonorNexa\Contracts\EligibilityRule;

class CooldownRule implements EligibilityRule
{
    public function check(array $donor, array $cfg, DateTimeImmutable $today): ?string
    {
        if (empty($donor['last_donation_date'])) {
            return null;
        }

        $next = (new DateTimeImmutable($donor['last_donation_date'], new DateTimeZone('Asia/Karachi')))
            ->modify('+' . $cfg['cooldown_days'] . ' days');

        return $next > $today ? 'Cool-down period after your last donation is not over yet.' : null;
    }
}
