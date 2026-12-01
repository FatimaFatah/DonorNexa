<?php

namespace DonorNexa\Repositories;

use DonorNexa\Core\Database;

class UserRepository
{
    public static function findById(int $id): ?array
    {
        $st = Database::connect()->prepare('SELECT id, name, email, role, status FROM users WHERE id = :id');
        $st->execute([':id' => $id]);

        return $st->fetch() ?: null;
    }

    public static function findByEmail(string $email): ?array
    {
        $st = Database::connect()->prepare(
            'SELECT id, name, email, password_hash, role, status FROM users WHERE email = :e'
        );
        $st->execute([':e' => $email]);

        return $st->fetch() ?: null;
    }

    public static function emailExists(string $email): bool
    {
        $st = Database::connect()->prepare('SELECT 1 FROM users WHERE email = :e');
        $st->execute([':e' => $email]);

        return (bool) $st->fetchColumn();
    }

    public static function statusOf(int $id): ?string
    {
        $st = Database::connect()->prepare('SELECT status FROM users WHERE id = :id');
        $st->execute([':id' => $id]);
        $status = $st->fetchColumn();

        return $status === false ? null : (string) $status;
    }

    public static function create(string $name, string $email, string $hash, string $role, string $status): int
    {
        $pdo = Database::connect();
        $st  = $pdo->prepare(
            'INSERT INTO users (name, email, password_hash, role, status) VALUES (:n, :e, :h, :r, :s)'
        );
        $st->execute([':n' => $name, ':e' => $email, ':h' => $hash, ':r' => $role, ':s' => $status]);

        return (int) $pdo->lastInsertId();
    }

    public static function setStatus(int $id, string $status): void
    {
        $st = Database::connect()->prepare('UPDATE users SET status = :s WHERE id = :id');
        $st->execute([':s' => $status, ':id' => $id]);
    }

    public static function updateName(int $id, string $name): void
    {
        $st = Database::connect()->prepare('UPDATE users SET name = :n WHERE id = :id');
        $st->execute([':n' => $name, ':id' => $id]);
    }

    private static function filterSql(array $f): array
    {
        $where = [];
        $params = [];

        if (!empty($f['q'])) {
            $where[] = '(u.name LIKE :q1 OR u.email LIKE :q2)';
            $params[':q1'] = '%' . $f['q'] . '%';
            $params[':q2'] = $params[':q1'];
        }
        if (!empty($f['role']) && in_array($f['role'], ['admin', 'hospital', 'donor'], true)) {
            $where[] = 'u.role = :role';
            $params[':role'] = $f['role'];
        }
        if (!empty($f['status']) && in_array($f['status'], ['active', 'pending', 'blocked'], true)) {
            $where[] = 'u.status = :status';
            $params[':status'] = $f['status'];
        }

        return [$where ? ' WHERE ' . implode(' AND ', $where) : '', $params];
    }

    public static function count(array $f): int
    {
        [$where, $params] = self::filterSql($f);
        $st = Database::connect()->prepare('SELECT COUNT(*) FROM users u' . $where);
        $st->execute($params);

        return (int) $st->fetchColumn();
    }

    public static function list(array $f, string $orderBy, string $dir, int $limit, int $offset): array
    {
        [$where, $params] = self::filterSql($f);
        $sql = "SELECT u.id, u.name, u.email, u.role, u.status, u.created_at,
                       d.blood_group, h.hospital_name
                FROM users u
                LEFT JOIN donors d ON d.user_id = u.id
                LEFT JOIN hospitals h ON h.user_id = u.id"
             . $where
             . " ORDER BY $orderBy $dir LIMIT " . (int) $limit . " OFFSET " . (int) $offset;
        $st = Database::connect()->prepare($sql);
        $st->execute($params);

        return $st->fetchAll();
    }

    public static function listRow(int $id): ?array
    {
        $sql = "SELECT u.id, u.name, u.email, u.role, u.status, u.created_at, d.blood_group, h.hospital_name
                FROM users u
                LEFT JOIN donors d ON d.user_id = u.id
                LEFT JOIN hospitals h ON h.user_id = u.id
                WHERE u.id = :id";
        $st = Database::connect()->prepare($sql);
        $st->execute([':id' => $id]);

        return $st->fetch() ?: null;
    }

    public static function recentFailedAttempts(string $email): int
    {
        $st = Database::connect()->prepare(
            'SELECT COUNT(*) FROM login_attempts
             WHERE email = :e AND attempted_at > (NOW() - INTERVAL 15 MINUTE)'
        );
        $st->execute([':e' => $email]);

        return (int) $st->fetchColumn();
    }

    public static function recordFailedAttempt(string $email, string $ip): void
    {
        $st = Database::connect()->prepare('INSERT INTO login_attempts (email, ip_address) VALUES (:e, :ip)');
        $st->execute([':e' => $email, ':ip' => $ip]);
    }

    public static function clearAttempts(string $email): void
    {
        $st = Database::connect()->prepare('DELETE FROM login_attempts WHERE email = :e');
        $st->execute([':e' => $email]);
    }

    public static function saveRemember(int $userId, string $selector, string $hash, string $expires): void
    {
        $st = Database::connect()->prepare(
            'INSERT INTO remember_tokens (user_id, selector, token_hash, expires_at)
             VALUES (:u, :s, :h, :x)'
        );
        $st->execute([':u' => $userId, ':s' => $selector, ':h' => $hash, ':x' => $expires]);
    }

    public static function findRemember(string $selector): ?array
    {
        $st = Database::connect()->prepare(
            'SELECT user_id, token_hash, expires_at FROM remember_tokens WHERE selector = :s'
        );
        $st->execute([':s' => $selector]);

        return $st->fetch() ?: null;
    }

    public static function deleteRemember(string $selector): void
    {
        $st = Database::connect()->prepare('DELETE FROM remember_tokens WHERE selector = :s');
        $st->execute([':s' => $selector]);
    }
}