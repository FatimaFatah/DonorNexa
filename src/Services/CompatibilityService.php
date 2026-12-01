<?php

namespace DonorNexa\Services;

use DonorNexa\Core\Database;

class CompatibilityService
{
    public static function matrix(): array
    {
        $pdo = Database::connect();

        $groups = $pdo->query('SELECT code FROM blood_groups')->fetchAll(\PDO::FETCH_COLUMN);
        $pairs  = $pdo->query('SELECT donor_group, recipient_group FROM blood_compatibility')->fetchAll();

        $matrix = [];

        foreach ($groups as $group) {
            $matrix[$group] = ['donates_to' => [], 'receives_from' => []];
        }

        foreach ($pairs as $pair) {
            $matrix[$pair['donor_group']]['donates_to'][] = $pair['recipient_group'];
            $matrix[$pair['recipient_group']]['receives_from'][] = $pair['donor_group'];
        }

        return $matrix;
    }

    public static function donorGroupsFor(string $recipientGroup): array
    {
        $st = Database::connect()->prepare(
            'SELECT donor_group FROM blood_compatibility WHERE recipient_group = :g'
        );
        $st->execute([':g' => $recipientGroup]);

        return $st->fetchAll(\PDO::FETCH_COLUMN);
    }

    public static function groupCodes(): array
    {
        return Database::connect()->query('SELECT code FROM blood_groups')->fetchAll(\PDO::FETCH_COLUMN);
    }
}