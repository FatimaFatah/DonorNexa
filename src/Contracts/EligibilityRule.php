<?php

namespace DonorNexa\Contracts;

use DateTimeImmutable;

interface EligibilityRule
{
    public function check(array $donor, array $cfg, DateTimeImmutable $today): ?string;
}
