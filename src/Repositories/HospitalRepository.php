<?php

namespace DonorNexa\Repositories;

use DonorNexa\Core\Database;

class HospitalRepository
{
    public static function countVerified(): int
    {
        $sql = "SELECT COUNT(*) FROM hospitals WHERE verification_status = 'verified'";

        return (int) Database::connect()->query($sql)->fetchColumn();
    }

    public static function findProfile(int $userId): ?array
    {
        $sql = "SELECT u.name, u.email, u.status, h.*, c.city_name, c.province
                FROM hospitals h
                JOIN users u ON u.id = h.user_id
                JOIN cities c ON c.id = h.city_id
                WHERE h.user_id = :id";
        $st = Database::connect()->prepare($sql);
        $st->execute([':id' => $userId]);

        return $st->fetch() ?: null;
    }

    public static function createProfile(int $userId, array $d): void
    {
        $sql = "INSERT INTO hospitals
                    (user_id, hospital_name, licence_no, licence_file, city_id, address, verification_status)
                VALUES (:user_id, :name, :licence_no, :licence_file, :city_id, :address, 'pending')";
        $st = Database::connect()->prepare($sql);
        $st->execute([
            ':user_id' => $userId, ':name' => $d['hospital_name'], ':licence_no' => $d['licence_no'],
            ':licence_file' => $d['licence_file'], ':city_id' => $d['city_id'], ':address' => $d['address'] ?: null,
        ]);
    }

    public static function setVerification(int $userId, string $status): void
    {
        $st = Database::connect()->prepare('UPDATE hospitals SET verification_status = :s WHERE user_id = :id');
        $st->execute([':s' => $status, ':id' => $userId]);
    }

    public static function adjustTrust(int $userId, int $delta): void
    {
        $sql = 'UPDATE hospitals
                SET trust_score = GREATEST(0, LEAST(100, trust_score + :d))
                WHERE user_id = :id';
        $st = Database::connect()->prepare($sql);
        $st->execute([':d' => $delta, ':id' => $userId]);
    }

    private static function filterSql(array $f): array
    {
        $where = [];
        $params = [];
        if (!empty($f['q'])) {
            $where[] = '(h.hospital_name LIKE :q1 OR h.licence_no LIKE :q2 OR c.city_name LIKE :q3)';
            $params[':q1'] = '%' . $f['q'] . '%';
            $params[':q2'] = $params[':q1'];
            $params[':q3'] = $params[':q1'];
        }
        if (!empty($f['status']) && in_array($f['status'], ['pending', 'verified', 'rejected'], true)) {
            $where[] = 'h.verification_status = :status';
            $params[':status'] = $f['status'];
        }

        return [$where ? ' WHERE ' . implode(' AND ', $where) : '', $params];
    }

    public static function count(array $f): int
    {
        [$where, $params] = self::filterSql($f);
        $st = Database::connect()->prepare(
            'SELECT COUNT(*) FROM hospitals h JOIN cities c ON c.id = h.city_id' . $where
        );
        $st->execute($params);

        return (int) $st->fetchColumn();
    }

    public static function list(array $f, string $orderBy, string $dir, int $limit, int $offset): array
    {
        [$where, $params] = self::filterSql($f);
        $sql = "SELECT h.user_id, h.hospital_name, h.licence_no, h.licence_file, h.verification_status,
                       h.trust_score, c.city_name, u.status AS account_status, u.email
                FROM hospitals h
                JOIN users u ON u.id = h.user_id
                JOIN cities c ON c.id = h.city_id"
             . $where . " ORDER BY $orderBy $dir LIMIT " . (int) $limit . " OFFSET " . (int) $offset;
        $st = Database::connect()->prepare($sql);
        $st->execute($params);

        return $st->fetchAll();
    }

    public static function findRow(int $userId): ?array
    {
        $sql = "SELECT h.user_id, h.hospital_name, h.licence_no, h.licence_file, h.verification_status,
                       h.trust_score, c.city_name, u.status AS account_status, u.email
                FROM hospitals h
                JOIN users u ON u.id = h.user_id
                JOIN cities c ON c.id = h.city_id
                WHERE h.user_id = :id";
        $st = Database::connect()->prepare($sql);
        $st->execute([':id' => $userId]);

        return $st->fetch() ?: null;
    }

    public static function inventory(int $userId): array
    {
        $sql = "SELECT g.code, COALESCE(i.units_available, 0) AS units_available
                FROM blood_groups g
                LEFT JOIN blood_inventory i ON i.blood_group = g.code AND i.hospital_id = :id
                ORDER BY g.code";
        $st = Database::connect()->prepare($sql);
        $st->execute([':id' => $userId]);

        return $st->fetchAll();
    }

    public static function setInventory(int $userId, string $group, int $units): void
    {
        $sql = 'INSERT INTO blood_inventory (hospital_id, blood_group, units_available)
                VALUES (:id, :g, :u)
                ON DUPLICATE KEY UPDATE units_available = VALUES(units_available)';
        $st = Database::connect()->prepare($sql);
        $st->execute([':id' => $userId, ':g' => $group, ':u' => $units]);
    }

    public static function donations(int $userId): array
    {
        $sql = "SELECT dn.id, dn.units, dn.donated_on, u.name AS donor_name, d.blood_group,
                       r.id AS request_id, r.urgency
                FROM donations dn
                JOIN request_matches m ON m.id = dn.match_id
                JOIN blood_requests r ON r.id = m.request_id
                JOIN donors d ON d.user_id = m.donor_id
                JOIN users u ON u.id = d.user_id
                WHERE r.hospital_id = :id
                ORDER BY dn.donated_on DESC, dn.id DESC";
        $st = Database::connect()->prepare($sql);
        $st->execute([':id' => $userId]);

        return $st->fetchAll();
    }
}