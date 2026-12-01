<?php

namespace DonorNexa\Models;

use DonorNexa\Core\Validator;

class BloodRequest
{
    public const URGENCIES = ['critical', 'urgent', 'normal'];

    public static function remaining(array $request): int
    {
        return max(0, (int) $request['units_needed'] - (int) $request['units_fulfilled']);
    }

    public static function validate(array $in, array $groups): Validator
    {
        $v = new Validator();

        if (!in_array((string) ($in['blood_group'] ?? ''), $groups, true)) {
            $v->addError('blood_group', 'Please select a valid blood group.');
        }

        $units = (string) ($in['units_needed'] ?? '');
        if (!ctype_digit($units) || (int) $units < 1 || (int) $units > 20) {
            $v->addError('units_needed', 'Units needed must be between 1 and 20.');
        }

        if (!in_array((string) ($in['urgency'] ?? ''), self::URGENCIES, true)) {
            $v->addError('urgency', 'Please select an urgency level.');
        }

        $when = strtotime((string) ($in['required_by'] ?? ''));
        if ($when === false || $when <= time()) {
            $v->addError('required_by', 'Required-by time must be a valid date in the future.');
        }

        $ward = trim((string) ($in['ward'] ?? ''));
        if (mb_strlen($ward) > 80) {
            $v->addError('ward', 'Ward cannot exceed 80 characters.');
        }

        if (mb_strlen((string) ($in['notes'] ?? '')) > 500) {
            $v->addError('notes', 'Notes cannot exceed 500 characters.');
        }

        return $v;
    }
}