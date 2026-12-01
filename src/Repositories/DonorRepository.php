<?php

namespace DonorNexa\Repositories;

use DonorNexa\Core\Database;

class DonorRepository
{
    public static function countRegistered(): int
    {
        $sql = "SELECT COUNT(*)
                FROM donors d
                JOIN users u ON u.id = d.user_id
                WHERE u.status = 'active'";

        return (int) Database::connect()->query($sql)->fetchColumn();
    }

    public static function findProfile(int $userId): ?array
    {
        $sql = "SELECT u.name, u.email, u.status, d.*, c.city_name, c.province
                FROM donors d
                JOIN users u ON u.id = d.user_id
                JOIN cities c ON c.id = d.city_id
                WHERE d.user_id = :id";
        $st = Database::connect()->prepare($sql);
        $st->execute([':id' => $userId]);

        return $st->fetch() ?: null;
    }

    public static function createProfile(int $userId, array $d): void
    {
        $sql = 'INSERT INTO donors (user_id, blood_group, dob, weight, city_id, phone, cnic, photo)
                VALUES (:user_id, :blood_group, :dob, :weight, :city_id, :phone, :cnic, :photo)';
        $st = Database::connect()->prepare($sql);
        $st->execute([
            ':user_id' => $userId, ':blood_group' => $d['blood_group'], ':dob' => $d['dob'],
            ':weight' => $d['weight'], ':city_id' => $d['city_id'], ':phone' => $d['phone'],
            ':cnic' => $d['cnic'] ?: null, ':photo' => $d['photo'] ?? null,
        ]);
    }

    public static function updateProfile(int $userId, array $d): void
    {
        $sql = 'UPDATE donors
                SET city_id = :city_id, phone = :phone, weight = :weight, cnic = :cnic,
                    photo = COALESCE(:photo, photo)
                WHERE user_id = :id';
        $st = Database::connect()->prepare($sql);
        $st->execute([
            ':city_id' => $d['city_id'], ':phone' => $d['phone'], ':weight' => $d['weight'],
            ':cnic' => $d['cnic'] ?: null, ':photo' => $d['photo'] ?? null, ':id' => $userId,
        ]);
    }

    public static function setAvailability(int $userId, bool $available): void
    {
        $st = Database::connect()->prepare('UPDATE donors SET is_available = :a WHERE user_id = :id');
        $st->execute([':a' => $available ? 1 : 0, ':id' => $userId]);
    }

    public static function donationHistory(int $userId): array
    {
        $sql = "SELECT dn.id, dn.units, dn.donated_on, r.blood_group, r.urgency,
                       h.hospital_name, c.city_name
                FROM donations dn
                JOIN request_matches m ON m.id = dn.match_id
                JOIN blood_requests r ON r.id = m.request_id
                JOIN hospitals h ON h.user_id = r.hospital_id
                JOIN cities c ON c.id = h.city_id
                WHERE m.donor_id = :id
                ORDER BY dn.donated_on DESC, dn.id DESC";
        $st = Database::connect()->prepare($sql);
        $st->execute([':id' => $userId]);

        return $st->fetchAll();
    }

    private static function adminFilterSql(array $f): array
    {
        $where = [];
        $params = [];

        if (!empty($f['q'])) {
            $where[] = '(u.name LIKE :q1 OR u.email LIKE :q2 OR d.phone LIKE :q3)';
            $params[':q1'] = '%' . $f['q'] . '%';
            $params[':q2'] = $params[':q1'];
            $params[':q3'] = $params[':q1'];
        }
        if (!empty($f['blood_group'])) {
            $where[] = 'd.blood_group = :bg';
            $params[':bg'] = $f['blood_group'];
        }
        if (!empty($f['city_id']) && ctype_digit((string) $f['city_id'])) {
            $where[] = 'd.city_id = :city';
            $params[':city'] = (int) $f['city_id'];
        }
        if (!empty($f['status']) && in_array($f['status'], ['active', 'blocked'], true)) {
            $where[] = 'u.status = :status';
            $params[':status'] = $f['status'];
        }
        if (($f['available'] ?? '') === '0' || ($f['available'] ?? '') === '1') {
            $where[] = 'd.is_available = :available';
            $params[':available'] = (int) $f['available'];
        }
        if (($f['eligible'] ?? '') === 'yes') {
            $where[] = 'u.id IN (SELECT user_id FROM v_eligible_donors)';
        } elseif (($f['eligible'] ?? '') === 'no') {
            $where[] = 'u.id NOT IN (SELECT user_id FROM v_eligible_donors)';
        }

        return [$where ? ' WHERE ' . implode(' AND ', $where) : '', $params];
    }

    private const ADMIN_SELECT = "SELECT u.id, u.name, u.email, u.status, d.user_id, d.blood_group, d.phone,
                   d.is_available, d.last_donation_date, d.total_donations, c.city_name, d.city_id,
                   (u.id IN (SELECT user_id FROM v_eligible_donors)) AS is_eligible
            FROM donors d
            JOIN users u ON u.id = d.user_id
            JOIN cities c ON c.id = d.city_id";

    public static function adminCount(array $f): int
    {
        [$where, $params] = self::adminFilterSql($f);
        $st = Database::connect()->prepare(
            'SELECT COUNT(*) FROM donors d JOIN users u ON u.id = d.user_id JOIN cities c ON c.id = d.city_id' . $where
        );
        $st->execute($params);

        return (int) $st->fetchColumn();
    }

    public static function adminList(array $f, string $orderBy, string $dir, int $limit, int $offset): array
    {
        [$where, $params] = self::adminFilterSql($f);
        $sql = self::ADMIN_SELECT . $where
             . " ORDER BY $orderBy $dir, u.id ASC LIMIT " . (int) $limit . ' OFFSET ' . (int) $offset;
        $st = Database::connect()->prepare($sql);
        $st->execute($params);

        return $st->fetchAll();
    }

    public static function adminRow(int $userId): ?array
    {
        $st = Database::connect()->prepare(self::ADMIN_SELECT . ' WHERE d.user_id = :id');
        $st->execute([':id' => $userId]);

        return $st->fetch() ?: null;
    }

    public static function search(string $q, int $limit = 20): array
    {
        $sql = "SELECT u.id, u.name, u.email, u.status, d.blood_group, c.city_name, d.phone
                FROM donors d
                JOIN users u ON u.id = d.user_id
                JOIN cities c ON c.id = d.city_id
                WHERE u.name LIKE :q1 OR d.blood_group = :exact OR c.city_name LIKE :q2
                ORDER BY u.name LIMIT " . (int) $limit;
        $st = Database::connect()->prepare($sql);
        $like = '%' . $q . '%';
        $st->execute([':q1' => $like, ':q2' => $like, ':exact' => strtoupper($q)]);

        return $st->fetchAll();
    }
}