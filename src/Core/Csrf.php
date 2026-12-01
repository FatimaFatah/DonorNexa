<?php

namespace DonorNexa\Core;

class Csrf
{
    private const TOKEN_KEY = '_csrf_token';

    public static function generateToken(): string
    {
        Session::start();

        $token = Session::get(self::TOKEN_KEY);

        if (!$token) {
            $token = bin2hex(random_bytes(32));
            Session::set(self::TOKEN_KEY, $token);
        }

        return $token;
    }

    public static function getToken(): string
    {
        return self::generateToken();
    }

    public static function verifyToken(?string $token): bool
    {
        if (!$token) {
            return false;
        }

        $sessionToken = Session::get(self::TOKEN_KEY);

        return is_string($sessionToken)
            && hash_equals($sessionToken, $token);
    }

    public static function validateRequest(): bool
    {
        $token = $_POST['_csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);

        return self::verifyToken(
            is_string($token) ? $token : null
        );
    }

    public static function field(): string
    {
        return '<input type="hidden" name="_csrf_token" value="'
            . htmlspecialchars(self::getToken(), ENT_QUOTES, 'UTF-8')
            . '">';
    }
}