<?php

namespace DonorNexa\Controllers;

use DonorNexa\Core\Auth;
use DonorNexa\Core\Pagination;
use DonorNexa\Core\Session;
use DonorNexa\Repositories\AuditRepository;
use DonorNexa\Repositories\DonorRepository;
use DonorNexa\Repositories\CityRepository;
use DonorNexa\Repositories\HospitalRepository;
use DonorNexa\Repositories\NotificationRepository;
use DonorNexa\Repositories\RequestRepository;
use DonorNexa\Repositories\SettingRepository;
use DonorNexa\Repositories\UserRepository;
use DonorNexa\Services\AuditService;
use DonorNexa\Services\CompatibilityService;
use DonorNexa\Services\StatsService;
use DonorNexa\Core\Validator;

class AdminController extends BaseController
{
    private const SETTINGS = [
        'cooldown_days'        => ['label' => 'Donation cool-down (days)',        'min' => 30, 'max' => 365],
        'min_age'              => ['label' => 'Minimum donor age',                'min' => 18, 'max' => 18],
        'max_age'              => ['label' => 'Maximum donor age',                'min' => 60, 'max' => 60],
        'min_weight'           => ['label' => 'Minimum donor weight (kg)',        'min' => 50, 'max' => 50],
        'initial_pool_size'    => ['label' => 'Initial donors notified',          'min' => 1,  'max' => 50],
        'critical_pool_growth' => ['label' => 'Extra donors added per expansion', 'min' => 1,  'max' => 20],
        'max_open_critical'    => ['label' => 'Max open critical requests per hospital', 'min' => 1, 'max' => 10],
    ];

    public function dashboard(): void
    {
        $this->requireRole('admin');

        $this->render('admin/dashboard', [
            'pageTitle'  => 'Admin Dashboard',
            'activePage' => 'admin-dashboard',
            'overview'   => StatsService::adminOverview(),
            'pending'    => HospitalRepository::list(['status' => 'pending'], 'h.hospital_name', 'ASC', 5, 0),
            'recentAudit' => AuditRepository::list([], 6, 0),
            'scripts'    => ['js/app.js', 'js/countdown.js', 'js/validation.js', 'js/charts.js'],
        ]);
    }

    public function hospitals(): void
    {
        $this->requireRole('admin');

        $filters = ['q' => $this->get('q', 100), 'status' => $this->get('status', 20)];
        $pager   = new Pagination(HospitalRepository::count($filters), 10);
        [$col, $dir, $sort] = Pagination::sortBy([
            'name' => 'h.hospital_name', 'trust' => 'h.trust_score', 'status' => 'h.verification_status',
        ], 'name');

        $this->render('admin/hospitals', [
            'pageTitle'  => 'Hospital Verification',
            'activePage' => 'admin-hospitals',
            'rows'       => HospitalRepository::list($filters, $col, $dir, $pager->perPage, $pager->offset),
            'pager'      => $pager,
            'filters'    => $filters,
            'sort'       => $sort,
            'dir'        => $dir,
        ]);
    }

    public function verifyHospital(): void
    {
        $admin = $this->requireRole('admin');
        $this->requireCsrf();

        $userId   = (int) ($_POST['user_id'] ?? 0);
        $decision = (string) ($_POST['decision'] ?? '');
        $hospital = HospitalRepository::findProfile($userId);

        if (!$hospital || !in_array($decision, ['approve', 'reject'], true)) {
            $this->respondError('Hospital not found or invalid decision.', 'admin/hospitals');
        }

        $old = $hospital['verification_status'];

        if ($decision === 'approve') {
            HospitalRepository::setVerification($userId, 'verified');
            UserRepository::setStatus($userId, 'active');
            NotificationRepository::add($userId, 'Your hospital has been verified. You can now post blood requests.');
            AuditService::log('hospital_verified', 'hospital', $userId, $old, 'verified', $admin['id']);
            $message = "{$hospital['hospital_name']} verified.";
        } else {
            HospitalRepository::setVerification($userId, 'rejected');
            UserRepository::setStatus($userId, 'blocked');
            AuditService::log('hospital_rejected', 'hospital', $userId, $old, 'rejected', $admin['id']);
            $message = "{$hospital['hospital_name']} rejected.";
        }

        $this->respondOk(
            $message,
            'admin/hospitals',
            'hospital-row-' . $userId,
            'admin/partials/hospital_row',
            ['h' => HospitalRepository::findRow($userId)]
        );
    }

    public function licence(): void
    {
        $this->requireRole('admin');

        $hospital = HospitalRepository::findProfile((int) $this->get('id', 10));

        if (!$hospital) {
            $this->abort(404);
        }

        $path = BASE_PATH . '/public/' . $hospital['licence_file'];

        if (!is_file($path)) {
            $this->abort(404);
        }

        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="licence-' . (int) $this->get('id', 10) . '.pdf"');
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, no-store');
        readfile($path);
        exit;
    }

    public function donors(): void
    {
        $this->requireRole('admin');

        $filters = [
            'q'           => $this->get('q', 100),
            'blood_group' => $this->get('blood_group', 3),
            'city_id'     => $this->get('city_id', 10),
            'status'      => $this->get('status', 10),
            'available'   => $this->get('available', 1),
            'eligible'    => $this->get('eligible', 3),
        ];
        $pager = new Pagination(DonorRepository::adminCount($filters), 10);
        [$col, $dir, $sort] = Pagination::sortBy([
            'name' => 'u.name', 'blood' => 'd.blood_group', 'city' => 'c.city_name',
            'last' => 'd.last_donation_date', 'total' => 'd.total_donations', 'joined' => 'u.created_at',
        ], 'name', 'ASC');

        $this->render('admin/donors', [
            'pageTitle'  => 'Donor Records',
            'activePage' => 'admin-donors',
            'rows'       => DonorRepository::adminList($filters, $col, $dir, $pager->perPage, $pager->offset),
            'pager'      => $pager,
            'filters'    => $filters,
            'sort'       => $sort,
            'dir'        => $dir,
            'groups'     => CompatibilityService::groupCodes(),
            'cities'     => CityRepository::all(),
        ]);
    }

    public function users(): void
    {
        $this->requireRole('admin');

        $filters = ['q' => $this->get('q', 100), 'role' => $this->get('role', 10), 'status' => $this->get(
            'status',
            10
        )];
        $pager   = new Pagination(UserRepository::count($filters), 10);
        [$col, $dir, $sort] = Pagination::sortBy([
            'name' => 'u.name', 'email' => 'u.email', 'joined' => 'u.created_at', 'role' => 'u.role',
        ], 'joined');

        $this->render('admin/users', [
            'pageTitle'  => 'Users',
            'activePage' => 'admin-users',
            'rows'       => UserRepository::list($filters, $col, $dir, $pager->perPage, $pager->offset),
            'pager'      => $pager,
            'filters'    => $filters,
            'sort'       => $sort,
            'dir'        => $dir,
        ]);
    }

    public function setUserStatus(): void
    {
        $admin = $this->requireRole('admin');
        $this->requireCsrf();

        $userId  = (int) ($_POST['user_id'] ?? 0);
        $status  = (string) ($_POST['status'] ?? '');
        $target  = UserRepository::findById($userId);
        $fromDonors = ($_POST['context'] ?? '') === 'donors';
        $redirect   = $fromDonors ? 'admin/donors' : 'admin/users';

        if (!$target || !in_array($status, ['active', 'blocked'], true)) {
            $this->respondError('User not found.', $redirect);
        }
        if ($target['role'] === 'admin' || $userId === $admin['id']) {
            $this->respondError('Administrator accounts cannot be blocked from this screen.', $redirect);
        }

        $old = $target['status'];
        UserRepository::setStatus($userId, $status);
        AuditService::log(
            $status === 'blocked' ? 'user_blocked' : 'user_unblocked',
            'user',
            $userId,
            $old,
            $status,
            $admin['id']
        );
        $message = $target['name'] . ' is now ' . $status . '.';

        if ($fromDonors) {
            $this->respondOk($message, $redirect, 'donor-row-' . $userId, 'admin/partials/donor_row', [
                'd' => DonorRepository::adminRow($userId),
            ]);
        }

        $this->respondOk($message, $redirect, 'user-row-' . $userId, 'admin/partials/user_row', [
            'u' => UserRepository::listRow($userId),
        ]);
    }

    public function requests(): void
    {
        $this->requireRole('admin');

        $filters = [
            'q' => $this->get('q', 100), 'status' => $this->get('status', 20),
            'urgency' => $this->get('urgency', 10), 'blood_group' => $this->get('blood_group', 3),
        ];
        $pager = new Pagination(RequestRepository::countAll($filters), 10);
        [$col, $dir, $sort] = Pagination::sortBy([
            'created' => 'r.created_at', 'required_by' => 'r.required_by',
            'units' => 'r.units_needed', 'urgency' => "FIELD(r.urgency,'critical','urgent','normal')",
        ], 'created');

        $this->render('admin/requests', [
            'pageTitle'  => 'Blood Requests',
            'activePage' => 'admin-requests',
            'rows'       => RequestRepository::listAll($filters, $col, $dir, $pager->perPage, $pager->offset),
            'pager'      => $pager,
            'filters'    => $filters,
            'sort'       => $sort,
            'dir'        => $dir,
            'groups'     => \DonorNexa\Services\CompatibilityService::groupCodes(),
        ]);
    }

    public function cities(): void
    {
        $this->requireRole('admin');

        $this->render('admin/cities', [
            'pageTitle'  => 'Cities',
            'activePage' => 'admin-cities',
            'cities'     => CityRepository::all(),
        ]);
    }

    public function addCity(): void
    {
        $admin = $this->requireRole('admin');
        $this->requireCsrf();

        $name     = $this->post('city_name', 80);
        $province = $this->post('province', 60);

        if ($name === '' || $province === '') {
            Session::flash('error', 'City name and province are required.');
        } else {
            CityRepository::add($name, $province);
            AuditService::log('city_added', 'city', null, null, "$name, $province", $admin['id']);
            Session::flash('success', "City $name added.");
        }

        $this->redirect('admin/cities');
    }

    public function deleteCity(): void
    {
        $admin = $this->requireRole('admin');
        $this->requireCsrf();

        $id = (int) ($_POST['city_id'] ?? 0);

        if (CityRepository::delete($id)) {
            AuditService::log('city_deleted', 'city', $id, 'exists', 'deleted', $admin['id']);
            Session::flash('success', 'City deleted.');
        } else {
            Session::flash('error', 'This city is in use by donors or hospitals and cannot be deleted.');
        }

        $this->redirect('admin/cities');
    }

    public function settings(): void
    {
        $this->requireRole('admin');

        $this->render('admin/settings', [
            'pageTitle'  => 'System Settings',
            'activePage' => 'admin-settings',
            'settings'   => SettingRepository::all(),
            'definitions' => self::SETTINGS,
            'errors'     => [],
        ]);
    }

    public function saveSettings(): void
    {
        $admin = $this->requireRole('admin');
        $this->requireCsrf();

        $validator = new Validator();
        $values = [];

        foreach (self::SETTINGS as $key => $def) {
            $raw = trim((string) ($_POST[$key] ?? ''));
            if (!ctype_digit($raw) || (int) $raw < $def['min'] || (int) $raw > $def['max']) {
                $validator->addError(
                    $key,
                    "{$def['label']} must be a whole number between {$def['min']} and {$def['max']}."
                );
            } else {
                $values[$key] = $raw;
            }
        }

        if (isset($values['min_age'], $values['max_age']) && (int) $values['min_age'] > (int) $values['max_age']) {
            $validator->addError('max_age', 'Maximum age must be greater than minimum age.');
        }

        $errors = $validator->errors();

        if ($validator->fails()) {
            $this->render('admin/settings', [
                'pageTitle' => 'System Settings', 'activePage' => 'admin-settings',
                'settings' => array_merge(SettingRepository::all(), array_map('strval', $_POST)),
                'definitions' => self::SETTINGS, 'errors' => $errors,
            ]);
            return;
        }

        $old = SettingRepository::all();
        foreach ($values as $key => $value) {
            if (($old[$key] ?? null) !== $value) {
                SettingRepository::set($key, $value);
                AuditService::log(
                    'setting_changed',
                    'setting',
                    null,
                    $key . '=' . ($old[$key] ?? ''),
                    $key . '=' . $value,
                    $admin['id']
                );
            }
        }

        Session::flash('success', 'Settings saved. Changes apply to new eligibility checks and requests.');
        $this->redirect('admin/settings');
    }

    public function audit(): void
    {
        $this->requireRole('admin');

        $filters = ['q' => $this->get('q', 100)];
        $pager   = new Pagination(AuditRepository::count($filters), 20);

        $this->render('admin/audit', [
            'pageTitle'  => 'Audit Log',
            'activePage' => 'admin-audit',
            'rows'       => AuditRepository::list($filters, $pager->perPage, $pager->offset),
            'pager'      => $pager,
            'filters'    => $filters,
        ]);
    }

    public function reports(): void
    {
        $this->requireRole('admin');

        $types = ['requests' => 'Blood requests', 'donors' => 'Donors', 'hospitals' => 'Hospitals',
                'donations' => 'Donations'];
        $type  = $this->get('type', 20);

        if (isset($types[$type]) && isset($_GET['download'])) {
            $this->sendCsv($type);
        }

        $this->render('admin/reports', [
            'pageTitle'  => 'Reports',
            'activePage' => 'admin-reports',
            'types'      => $types,
        ]);
    }

    private function sendCsv(string $type): void
    {
        [$headers, $rows] = StatsService::reportRows($type);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="donornexa-' . $type . '-' . date('Ymd-His') . '.csv"');
        header('Cache-Control: no-store');

        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, $headers);
        foreach ($rows as $row) {
            fputcsv($out, $row);
        }
        fclose($out);
        exit;
    }
}