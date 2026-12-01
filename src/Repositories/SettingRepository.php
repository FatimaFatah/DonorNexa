<?php

namespace DonorNexa\Repositories;

use DonorNexa\Core\Database;

class SettingRepository
{
    private static ?array $cache = null;

    public static function all(): array
    {
        if (self::$cache === null) {
            self::$cache = [];
            $rows = Database::connect()->query('SELECT setting_key, setting_value FROM settings')->fetchAll();
            foreach ($rows as $row) {
                self::$cache[$row['setting_key']] = $row['setting_value'];
            }
        }

        return self::$cache;
    }

    public static function ints(): array
    {
        return array_map('intval', self::all());
    }

    public static function set(string $key, string $value): void
    {
        $st = Database::connect()->prepare(
            'INSERT INTO settings (setting_key, setting_value) VALUES (:k, :v)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
        );
        $st->execute([':k' => $key, ':v' => $value]);
        self::$cache = null;
    }
}