<?php

namespace DonorNexa\Repositories;

use DonorNexa\Core\Database;

class AuditRepository
{
    public static function insert(
        ?int $userId,
        string $action,
        string $entity,
        ?int $entityId,
        ?string $old,
        ?string $new,
        string $ip
    ): void {
        $sql = 'INSERT INTO audit_logs (user_id, action, entity, entity_id, old_value, new_value, ip_address)
                VALUES (:u, :a, :e, :eid, :old, :new, :ip)';
        $st = Database::connect()->prepare($sql);
        $st->execute([
            ':u' => $userId, ':a' => $action, ':e' => $entity, ':eid' => $entityId,
            ':old' => $old, ':new' => $new, ':ip' => mb_substr($ip, 0, 45),
        ]);
    }

    private static function filterSql(array $f): array
    {
        $where = [];
        $params = [];
        if (!empty($f['q'])) {
            $where[] = '(a.action LIKE :q1 OR a.entity LIKE :q2 OR u.name LIKE :q3)';
            $params[':q1'] = '%' . $f['q'] . '%';
            $params[':q2'] = $params[':q1'];
            $params[':q3'] = $params[':q1'];
        }

        return [$where ? ' WHERE ' . implode(' AND ', $where) : '', $params];
    }

    public static function count(array $f): int
    {
        [$where, $params] = self::filterSql($f);
        $st = Database::connect()->prepare(
            'SELECT COUNT(*) FROM audit_logs a LEFT JOIN users u ON u.id = a.user_id' . $where
        );
        $st->execute($params);

        return (int) $st->fetchColumn();
    }

    public static function list(array $f, int $limit, int $offset): array
    {
        [$where, $params] = self::filterSql($f);
        $sql = "SELECT a.*, u.name AS user_name
                FROM audit_logs a LEFT JOIN users u ON u.id = a.user_id"
             . $where . " ORDER BY a.created_at DESC, a.id DESC LIMIT " . (int) $limit . " OFFSET " . (int) $offset;
        $st = Database::connect()->prepare($sql);
        $st->execute($params);

        return $st->fetchAll();
    }
}