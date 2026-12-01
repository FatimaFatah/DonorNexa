<?php

namespace DonorNexa\Core;

use DonorNexa\Repositories\UserRepository;

class Auth
{
    private const REMEMBER_COOKIE = 'dn_remember';
    private const REMEMBER_DAYS   = 30;

    public static function login(array $user): void
    {
        Session::start();
        Session::regenerate();

        Session::set('user_id', (int) $user['id']);
        Session::set('user_name', $user['name'] ?? '');
        Session::set('user_email', $user['email'] ?? '');
        Session::set('user_role', $user['role'] ?? '');
        Session::set('logged_in', true);
    }

    public static function check(): bool
    {
        return Session::get('logged_in', false) === true && Session::has('user_id');
    }

    public static function id(): ?int
    {
        $id = Session::get('user_id');

        return $id !== null ? (int) $id : null;
    }

    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }

        return [
            'id'    => self::id(),
            'name'  => Session::get('user_name'),
            'email' => Session::get('user_email'),
            'role'  => Session::get('user_role'),
        ];
    }

    public static function role(): ?string
    {
        return Session::get('user_role');
    }

    public static function hasRole(string $role): bool
    {
        return self::check() && self::role() === $role;
    }

    public static function rememberMe(int $userId): void
    {
        $selector = bin2hex(random_bytes(12));
        $token    = bin2hex(random_bytes(32));
        $expires  = time() + self::REMEMBER_DAYS * 86400;

        UserRepository::saveRemember($userId, $selector, hash('sha256', $token), date('Y-m-d H:i:s', $expires));
        setcookie(self::REMEMBER_COOKIE, $selector . ':' . $token, self::cookieOptions($expires));
    }

    public static function restoreRememberedLogin(): void
    {
        if (self::check() || empty($_COOKIE[self::REMEMBER_COOKIE])) {
            return;
        }

        [$selector, $token] = self::splitCookie();
        $row = $selector !== null ? UserRepository::findRemember($selector) : null;

        if (
            !$row || strtotime($row['expires_at']) < time()
            || !hash_equals($row['token_hash'], hash('sha256', (string) $token))
        ) {
            self::clearRememberCookie();
            return;
        }

        $user = UserRepository::findById((int) $row['user_id']);

        if (!$user || $user['status'] !== 'active') {
            self::clearRememberCookie();
            return;
        }

        self::login($user);
    }

    public static function logout(): void
    {
        [$selector] = self::splitCookie();

        if ($selector !== null) {
            UserRepository::deleteRemember($selector);
        }

        self::clearRememberCookie();
        Session::destroy();
    }

    private static function splitCookie(): array
    {
        $parts = explode(':', (string) ($_COOKIE[self::REMEMBER_COOKIE] ?? ''), 2);

        return count($parts) === 2 ? [$parts[0], $parts[1]] : [null, null];
    }

    private static function clearRememberCookie(): void
    {
        setcookie(self::REMEMBER_COOKIE, '', self::cookieOptions(time() - 3600));
        unset($_COOKIE[self::REMEMBER_COOKIE]);
    }

    private static function cookieOptions(int $expires): array
    {
        return [
            'expires'  => $expires,
            'path'     => '/',
            'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Lax',
        ];
    }
}