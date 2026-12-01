<?php

namespace DonorNexa\Core;

class Autoloader
{
    public static function register(): void
    {
        spl_autoload_register([self::class, 'load']);
    }

    public static function load(string $class): void
    {
        $prefix = 'DonorNexa\\';

        if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
            return;
        }

        $relativeClass = substr($class, strlen($prefix));

        $file = dirname(__DIR__) . '/'
              . str_replace('\\', '/', $relativeClass)
              . '.php';

        if (file_exists($file)) {
            require_once $file;
        }
    }
}
