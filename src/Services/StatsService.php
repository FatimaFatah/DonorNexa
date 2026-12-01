<?php

namespace DonorNexa\Services;

use DonorNexa\Core\Database;
use DonorNexa\Repositories\DonorRepository;
use DonorNexa\Repositories\HospitalRepository;
use DonorNexa\Repositories\RequestRepository;

class StatsService
{
    public static function publicStats(): array
    {
        return [
            'donors'          => DonorRepository::countRegistered(),
            'hospitals'       => HospitalRepository::countVerified(),
            'active_requests' => RequestRepository::countOpen(),
            'units_fulfilled' => RequestRepository::sumUnitsFulfilled(),
        ];
    }

    private static function count(string $sql): int
    {
        return (int) Database::connect()->query($sql)->fetchColumn();
    }

    public static function adminOverview(): array
    {
        $pdo = Database::connect();

        return [
            'eligible_donors'    => (int) $pdo->query('SELECT COUNT(*) FROM v_eligible_donors')->fetchColumn(),
            'pending_hospitals'  => self::count(
                "SELECT COUNT(*) FROM hospitals WHERE verification_status = 'pending'"
            ),
            'open_critical'      => self::count(
                "SELECT COUNT(*) FROM blood_requests WHERE status = 'open' AND urgency = 'critical'"
            ),
            'blocked_users'      => self::count("SELECT COUNT(*) FROM users WHERE status = 'blocked'"),
            'fulfilment_rate'    => self::fulfilmentRate(),
        ];
    }

    public static function requestsPerWeek(int $weeks = 8): array
    {
        $sql = "SELECT YEARWEEK(created_at, 1) AS yw, MIN(DATE(created_at)) AS week_start, COUNT(*) AS total
                FROM blood_requests
                WHERE created_at >= NOW() - INTERVAL " . (int) $weeks . " WEEK
                GROUP BY yw ORDER BY yw";
        $rows = Database::connect()->query($sql)->fetchAll();

        return [
            'labels' => array_map(fn ($r) => date('d M', strtotime($r['week_start'])), $rows),
            'values' => array_map(fn ($r) => (int) $r['total'], $rows),
        ];
    }

    public static function demandVsSupply(): array
    {
        $sql = "SELECT g.code,
                       COALESCE(d.demand, 0) AS demand,
                       COALESCE(s.supply, 0) AS supply
                FROM blood_groups g
                LEFT JOIN (SELECT blood_group, SUM(units_needed) AS demand FROM blood_requests GROUP BY blood_group) d
                       ON d.blood_group = g.code
                LEFT JOIN (SELECT blood_group,
                        SUM(units_available) AS supply FROM blood_inventory GROUP BY blood_group) s
                       ON s.blood_group = g.code
                ORDER BY g.code";
        $rows = Database::connect()->query($sql)->fetchAll();

        return [
            'labels' => array_column($rows, 'code'),
            'demand' => array_map('intval', array_column($rows, 'demand')),
            'supply' => array_map('intval', array_column($rows, 'supply')),
        ];
    }

    public static function fulfilmentWeekly(int $weeks = 8): array
    {
        $sql = "SELECT YEARWEEK(created_at, 1) AS yw, MIN(DATE(created_at)) AS week_start,
                       SUM(units_fulfilled) AS fulfilled, SUM(units_needed) AS needed
                FROM blood_requests
                WHERE created_at >= NOW() - INTERVAL " . (int) $weeks . " WEEK
                GROUP BY yw ORDER BY yw";
        $rows = Database::connect()->query($sql)->fetchAll();

        return [
            'labels' => array_map(fn ($r) => date('d M', strtotime($r['week_start'])), $rows),
            'values' => array_map(
                fn ($r) => (int) $r['needed'] > 0 ? round((int) $r['fulfilled'] / (int) $r['needed'] * 100, 1) : 0.0,
                $rows
            ),
        ];
    }

    public static function fulfilmentRate(): float
    {
        $row = Database::connect()
            ->query(
                'SELECT COALESCE(SUM(units_fulfilled), 0) AS f, COALESCE(SUM(units_needed), 0) AS n
                 FROM blood_requests'
            )
            ->fetch();

        return (int) $row['n'] > 0 ? round((int) $row['f'] / (int) $row['n'] * 100, 1) : 0.0;
    }

    public static function reportRows(string $type): array
    {
        $pdo = Database::connect();

        return match ($type) {
            'donors' => [
                ['Name', 'Email', 'Blood group', 'City', 'Phone', 'Last donation', 'Total donations', 'Account status'],
                $pdo->query("SELECT u.name, u.email, d.blood_group, c.city_name, d.phone, d.last_donation_date,
                                    d.total_donations, u.status
                             FROM donors d JOIN users u ON u.id = d.user_id JOIN cities c ON c.id = d.city_id
                             ORDER BY u.name")->fetchAll(\PDO::FETCH_NUM),
            ],
            'hospitals' => [
                ['Hospital', 'Licence no', 'City', 'Verification', 'Trust score', 'Email'],
                $pdo->query("SELECT h.hospital_name, h.licence_no, c.city_name,
                                    h.verification_status, h.trust_score, u.email
                             FROM hospitals h JOIN users u ON u.id = h.user_id JOIN cities c ON c.id = h.city_id
                             ORDER BY h.hospital_name")->fetchAll(\PDO::FETCH_NUM),
            ],
            'donations' => [
                ['Donated on', 'Donor', 'Blood group', 'Units', 'Hospital', 'Request id'],
                $pdo->query("SELECT dn.donated_on, u.name, r.blood_group, dn.units, h.hospital_name, r.id
                             FROM donations dn
                             JOIN request_matches m ON m.id = dn.match_id
                             JOIN users u ON u.id = m.donor_id
                             JOIN blood_requests r ON r.id = m.request_id
                             JOIN hospitals h ON h.user_id = r.hospital_id
                             ORDER BY dn.donated_on DESC")->fetchAll(\PDO::FETCH_NUM),
            ],
            default => [
                ['Created', 'Hospital', 'Blood group', 'Units needed', 'Units fulfilled', 'Urgency', 'Required by',
                        'Status'],
                $pdo->query("SELECT r.created_at, h.hospital_name, r.blood_group, r.units_needed, r.units_fulfilled,
                                    r.urgency, r.required_by, r.status
                             FROM blood_requests r JOIN hospitals h ON h.user_id = r.hospital_id
                             ORDER BY r.created_at DESC")->fetchAll(\PDO::FETCH_NUM),
            ],
        };
    }
}