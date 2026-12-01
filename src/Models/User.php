<?php

namespace DonorNexa\Models;

use DonorNexa\Core\Validator;

class User
{
    public const ROLES    = ['admin', 'hospital', 'donor'];
    public const STATUSES = ['active', 'pending', 'blocked'];

    public static function validateAccount(array $in, bool $withPassword): Validator
    {
        $v = new Validator();
        $name  = trim((string) ($in['name'] ?? ''));
        $email = trim((string) ($in['email'] ?? ''));

        $v->required('name', $name, 'Full name')->maxLength('name', $name, 100, 'Full name');
        $v->required('email', $email, 'Email')->email('email', $email)->maxLength('email', $email, 150, 'Email');

        if ($withPassword) {
            $password = (string) ($in['password'] ?? '');
            $confirm  = (string) ($in['confirm_password'] ?? '');
            $v->required('password', $password, 'Password')->minLength('password', $password, 8, 'Password');
            $v->matches('confirm_password', $confirm, $password, 'Password confirmation');
        }

        return $v;
    }

    public static function roleHome(string $role): string
    {
        return match ($role) {
            'admin'    => 'admin',
            'hospital' => 'hospital',
            default    => 'donor',
        };
    }
}