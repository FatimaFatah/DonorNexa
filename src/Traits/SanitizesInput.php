<?php

namespace DonorNexa\Traits;

trait SanitizesInput
{
    protected function post(string $key, int $max = 255): string
    {
        return trim(mb_substr((string) ($_POST[$key] ?? ''), 0, $max));
    }

    protected function get(string $key, int $max = 255): string
    {
        return trim(mb_substr((string) ($_GET[$key] ?? ''), 0, $max));
    }

    protected function ip(): string
    {
        return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    }
}