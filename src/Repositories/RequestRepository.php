<?php

namespace DonorNexa\Repositories;

use DonorNexa\Core\Database;
use PDO;

class RequestRepository
{
    public static function countOpen(): int
    {
        $sql = "SELECT COUNT(*) FROM blood_requests WHERE status = 'open' AND required_by > NOW()";

        return (int) Database::connect()->query($sql)->fetchColumn();
    }

    public static function sumUnitsFulfilled(): int
    {
        return (int) Database::connect()
            ->query('SELECT COALESCE(SUM(units_fulfilled), 0) FROM blood_requests')
            ->fetchColumn();
    }

    public static function publicEmergencies(int $limit = 20): array
    {
        $sql = "SELECT v.id, v.blood_group, v.city_name, v.urgency,
                       v.required_by, v.units_remaining,
                       TIMESTAMPDIFF(SECOND, NOW(), v.required_by) AS seconds_left
                FROM v_public_emergencies v
                ORDER BY FIELD(v.urgency, 'critical', 'urgent', 'normal'), v.required_by
                LIMIT :limit";

        $stmt = Database::connect()->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public static function create(int $hospitalId, array $d, int $poolSize): int
    {
        $pdo = Database::connect();
        $sql = 'INSERT INTO blood_requests
                    (hospital_id, blood_group, units_needed, urgency, required_by, ward, notes, pool_size)
                VALUES (:h, :g, :u, :urg, :req, :ward, :notes, :pool)';
        $st = $pdo->prepare($sql);
        $st->execute([
            ':h' => $hospitalId, ':g' => $d['blood_group'], ':u' => (int) $d['units_needed'],
            ':urg' => $d['urgency'], ':req' => date('Y-m-d H:i:s', strtotime($d['required_by'])),
            ':ward' => $d['ward'] ?: null, ':notes' => $d['notes'] ?: null, ':pool' => $poolSize,
        ]);

        return (int) $pdo->lastInsertId();
    }

    public static function find(int $id): ?array
    {
        $sql = "SELECT r.*, h.hospital_name, h.city_id, c.city_name
                FROM blood_requests r
                JOIN hospitals h ON h.user_id = r.hospital_id
                JOIN cities c ON c.id = h.city_id
                WHERE r.id = :id";
        $st = Database::connect()->prepare($sql);
        $st->execute([':id' => $id]);

        return $st->fetch() ?: null;
    }

    public static function findForHospital(int $id, int $hospitalId): ?array
    {
        $row = self::find($id);

        return ($row && (int) $row['hospital_id'] === $hospitalId) ? $row : null;
    }

    public static function countForHospital(int $hospitalId): int
    {
        $st = Database::connect()->prepare('SELECT COUNT(*) FROM blood_requests WHERE hospital_id = :h');
        $st->execute([':h' => $hospitalId]);

        return (int) $st->fetchColumn();
    }

    public static function listForHospital(
        int $hospitalId,
        string $orderBy,
        string $dir,
        int $limit,
        int $offset
    ): array {
        $sql = "SELECT r.*, (SELECT COUNT(*) FROM request_matches m
                             WHERE m.request_id = r.id AND m.status IN ('accepted','donated')) AS accepted_count
                FROM blood_requests r
                WHERE r.hospital_id = :h
                ORDER BY $orderBy $dir LIMIT " . (int) $limit . " OFFSET " . (int) $offset;
        $st = Database::connect()->prepare($sql);
        $st->execute([':h' => $hospitalId]);

        return $st->fetchAll();
    }

    public static function dashboardRow(int $id, int $hospitalId): ?array
    {
        $sql = "SELECT r.*, (SELECT COUNT(*) FROM request_matches m
                             WHERE m.request_id = r.id AND m.status IN ('accepted','donated')) AS accepted_count
                FROM blood_requests r
                WHERE r.id = :id AND r.hospital_id = :h";
        $st = Database::connect()->prepare($sql);
        $st->execute([':id' => $id, ':h' => $hospitalId]);

        return $st->fetch() ?: null;
    }

    public static function countOpenCriticalFor(int $hospitalId): int
    {
        $sql = "SELECT COUNT(*) FROM blood_requests
                WHERE hospital_id = :h AND status = 'open' AND urgency = 'critical' AND required_by > NOW()";
        $st = Database::connect()->prepare($sql);
        $st->execute([':h' => $hospitalId]);

        return (int) $st->fetchColumn();
    }

    private static function filterSql(array $f): array
    {
        $where = [];
        $params = [];
        if (!empty($f['status']) && in_array($f['status'], ['open', 'fulfilled', 'cancelled', 'expired'], true)) {
            $where[] = 'r.status = :status';
            $params[':status'] = $f['status'];
        }
        if (!empty($f['urgency']) && in_array($f['urgency'], ['critical', 'urgent', 'normal'], true)) {
            $where[] = 'r.urgency = :urgency';
            $params[':urgency'] = $f['urgency'];
        }
        if (!empty($f['blood_group'])) {
            $where[] = 'r.blood_group = :bg';
            $params[':bg'] = $f['blood_group'];
        }
        if (!empty($f['q'])) {
            $where[] = '(h.hospital_name LIKE :q1 OR r.ward LIKE :q2)';
            $params[':q1'] = '%' . $f['q'] . '%';
            $params[':q2'] = $params[':q1'];
        }

        return [$where ? ' WHERE ' . implode(' AND ', $where) : '', $params];
    }

    public static function countAll(array $f): int
    {
        [$where, $params] = self::filterSql($f);
        $st = Database::connect()->prepare(
            'SELECT COUNT(*) FROM blood_requests r JOIN hospitals h ON h.user_id = r.hospital_id' . $where
        );
        $st->execute($params);

        return (int) $st->fetchColumn();
    }

    public static function listAll(array $f, string $orderBy, string $dir, int $limit, int $offset): array
    {
        [$where, $params] = self::filterSql($f);
        $sql = "SELECT r.*, h.hospital_name, c.city_name
                FROM blood_requests r
                JOIN hospitals h ON h.user_id = r.hospital_id
                JOIN cities c ON c.id = h.city_id"
             . $where . " ORDER BY $orderBy $dir LIMIT " . (int) $limit . " OFFSET " . (int) $offset;
        $st = Database::connect()->prepare($sql);
        $st->execute($params);

        return $st->fetchAll();
    }

    public static function setStatus(int $id, string $status): void
    {
        $st = Database::connect()->prepare('UPDATE blood_requests SET status = :s WHERE id = :id');
        $st->execute([':s' => $status, ':id' => $id]);
    }

    public static function expireDue(): array
    {
        $rows = Database::connect()
            ->query("SELECT id FROM blood_requests WHERE status = 'open' AND required_by <= NOW()")
            ->fetchAll(PDO::FETCH_COLUMN);

        return array_map('intval', $rows);
    }

    public static function criticalNeedingPool(): array
    {
        $sql = "SELECT r.id FROM blood_requests r
                WHERE r.status = 'open' AND r.urgency = 'critical' AND r.required_by > NOW()
                  AND (r.units_needed - r.units_fulfilled - (
                        SELECT COUNT(*) FROM request_matches m
                        WHERE m.request_id = r.id AND m.status = 'accepted')) > 0
                  AND NOT EXISTS (
                        SELECT 1 FROM request_matches m
                        WHERE m.request_id = r.id AND m.status = 'notified')";

        return array_map('intval', Database::connect()->query($sql)->fetchAll(PDO::FETCH_COLUMN));
    }

    public static function growPool(int $id, int $by, int $maxPool = 50): void
    {
        $st = Database::connect()->prepare(
            'UPDATE blood_requests SET pool_size = LEAST(pool_size + :by, :max) WHERE id = :id'
        );
        $st->execute([':by' => $by, ':max' => $maxPool, ':id' => $id]);
    }
}