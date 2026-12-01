<?php

namespace DonorNexa\Services;

use DonorNexa\Core\Database;

class SidebarCounts
{
    public static function donorOpenMatches(int $userId): int
    {
        return self::countFor(
            "SELECT COUNT(*) FROM request_matches m
             JOIN blood_requests r ON r.id = m.request_id
             WHERE m.donor_id = :u AND m.status = 'notified' AND r.status = 'open'",
            $userId
        );
    }

    public static function pendingHospitals(): int
    {
        return (int) Database::connect()
            ->query("SELECT COUNT(*) FROM hospitals WHERE verification_status = 'pending'")
            ->fetchColumn();
    }

    public static function unreadNotifications(int $userId): int
    {
        return self::countFor(
            'SELECT COUNT(*) FROM notifications WHERE user_id = :u AND is_read = 0',
            $userId
        );
    }

    private static function countFor(string $sql, int $userId): int
    {
        $st = Database::connect()->prepare($sql);
        $st->execute([':u' => $userId]);

        return (int) $st->fetchColumn();
    }
}