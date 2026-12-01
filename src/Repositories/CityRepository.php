<?php

namespace DonorNexa\Repositories;

use DonorNexa\Core\Database;
use PDOException;

class CityRepository
{
    public static function all(): array
    {
        return Database::connect()->query('SELECT id, city_name, province FROM cities ORDER BY city_name')->fetchAll();
    }

    public static function ids(): array
    {
        return array_map('intval', Database::connect()->query('SELECT id FROM cities')->fetchAll(\PDO::FETCH_COLUMN));
    }

    public static function add(string $name, string $province): void
    {
        $st = Database::connect()->prepare('INSERT INTO cities (city_name, province) VALUES (:n, :p)');
        $st->execute([':n' => $name, ':p' => $province]);
    }

    public static function delete(int $id): bool
    {
        try {
            $st = Database::connect()->prepare('DELETE FROM cities WHERE id = :id');
            $st->execute([':id' => $id]);

            return $st->rowCount() > 0;
        } catch (PDOException) {
            return false;
        }
    }
}