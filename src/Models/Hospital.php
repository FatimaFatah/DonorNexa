<?php

namespace DonorNexa\Models;

use DonorNexa\Core\Validator;

class Hospital
{
    public const MIN_TRUST_TO_POST = 40;

    public static function canPost(array $hospital): bool
    {
        return $hospital['verification_status'] === 'verified'
            && (int) $hospital['trust_score'] >= self::MIN_TRUST_TO_POST;
    }

    public static function validateProfile(array $in, array $cityIds): Validator
    {
        $v = new Validator();
        $name = trim((string) ($in['hospital_name'] ?? ''));
        $licence = trim((string) ($in['licence_no'] ?? ''));

        $v->required('hospital_name', $name, 'Hospital name')->maxLength('hospital_name', $name, 150, 'Hospital name');
        $v->required('licence_no', $licence, 'Licence number')->maxLength('licence_no', $licence, 60, 'Licence number');
        if ($licence !== '' && !preg_match('/^[A-Za-z0-9\-\/]+$/', $licence)) {
            $v->addError('licence_no', 'Licence number may contain only letters, numbers, - and /.');
        }
        if (!in_array((int) ($in['city_id'] ?? 0), $cityIds, true)) {
            $v->addError('city_id', 'Please select a city.');
        }

        return $v;
    }
}