<?php

namespace DonorNexa\Models;

use DateTimeImmutable;
use DateTimeZone;
use DonorNexa\Contracts\EligibilityRule;
use DonorNexa\Core\Validator;
use DonorNexa\Models\Rules\AccountActiveRule;
use DonorNexa\Models\Rules\AgeRule;
use DonorNexa\Models\Rules\AvailabilityRule;
use DonorNexa\Models\Rules\CooldownRule;
use DonorNexa\Models\Rules\WeightRule;

class Donor
{
    public static function evaluate(array $row, array $cfg, ?DateTimeImmutable $today = null): array
    {
        $tz    = new DateTimeZone('Asia/Karachi');
        $today ??= new DateTimeImmutable('today', $tz);

        $reasons = [];
        foreach (self::rules() as $rule) {
            $reason = $rule->check($row, $cfg, $today);
            if ($reason !== null) {
                $reasons[] = $reason;
            }
        }

        $next = null;
        if (!empty($row['last_donation_date'])) {
            $next = (new DateTimeImmutable($row['last_donation_date'], $tz))
                ->modify('+' . $cfg['cooldown_days'] . ' days');
        }

        return [
            'eligible'  => $reasons === [],
            'reasons'   => $reasons,
            'next_date' => $next?->format('Y-m-d'),
        ];
    }

    private static function rules(): array
    {
        return [
            new AccountActiveRule(),
            new AvailabilityRule(),
            new AgeRule(),
            new WeightRule(),
            new CooldownRule(),
        ];
    }

    public static function validateProfile(array $in, array $cfg, array $groups, array $cityIds): Validator
    {
        $v = new Validator();

        $group = (string) ($in['blood_group'] ?? '');
        if (!in_array($group, $groups, true)) {
            $v->addError('blood_group', 'Please select a valid blood group.');
        }

        $dob  = (string) ($in['dob'] ?? '');
        $date = \DateTime::createFromFormat('Y-m-d', $dob);
        if (!$date || $date->format('Y-m-d') !== $dob) {
            $v->addError('dob', 'Enter a valid date of birth.');
        } else {
            $age = (new \DateTime($dob))->diff(new \DateTime('today'))->y;
            if ($age < $cfg['min_age'] || $age > $cfg['max_age']) {
                $v->addError('dob', "Donors must be between {$cfg['min_age']} and {$cfg['max_age']} years old.");
            }
        }

        $weight = (string) ($in['weight'] ?? '');
        if (!is_numeric($weight) || (float) $weight < $cfg['min_weight'] || (float) $weight > 250) {
            $v->addError('weight', "Weight must be a number between {$cfg['min_weight']} and 250 kg.");
        }

        if (!in_array((int) ($in['city_id'] ?? 0), $cityIds, true)) {
            $v->addError('city_id', 'Please select a city.');
        }

        $phone = trim((string) ($in['phone'] ?? ''));
        if (!preg_match('/^03\d{2}-\d{7}$/', $phone)) {
            $v->addError('phone', 'Phone must be in the format 03XX-XXXXXXX.');
        }

        $cnic = trim((string) ($in['cnic'] ?? ''));
        if ($cnic !== '' && !preg_match('/^\d{5}-\d{7}-\d$/', $cnic)) {
            $v->addError('cnic', 'CNIC must be in the format #####-#######-#.');
        }

        return $v;
    }
}