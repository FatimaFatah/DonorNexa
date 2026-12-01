<?php

namespace DonorNexa\Repositories;

use DonorNexa\Core\Database;

class NotificationRepository
{
    public static function add(int $userId, string $message): void
    {
        $st = Database::connect()->prepare('INSERT INTO notifications (user_id, message) VALUES (:u, :m)');
        $st->execute([':u' => $userId, ':m' => mb_substr($message, 0, 255)]);
    }

    public static function recent(int $userId, int $limit = 8): array
    {
        $sql = "SELECT id, message, is_read, created_at FROM notifications
                WHERE user_id = :u ORDER BY created_at DESC, id DESC LIMIT " . (int) $limit;
        $st = Database::connect()->prepare($sql);
        $st->execute([':u' => $userId]);

        return $st->fetchAll();
    }

    public static function markAllRead(int $userId): void
    {
        $st = Database::connect()->prepare('UPDATE notifications SET is_read = 1 WHERE user_id = :u AND is_read = 0');
        $st->execute([':u' => $userId]);
    }
}