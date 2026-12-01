<?php

namespace DonorNexa\Controllers;

use DonorNexa\Core\Pagination;
use DonorNexa\Core\Session;
use DonorNexa\Exceptions\AppException;
use DonorNexa\Models\Donor;
use DonorNexa\Repositories\CityRepository;
use DonorNexa\Repositories\DonorRepository;
use DonorNexa\Repositories\MatchRepository;
use DonorNexa\Repositories\NotificationRepository;
use DonorNexa\Repositories\SettingRepository;
use DonorNexa\Repositories\UserRepository;
use DonorNexa\Services\AllocationService;
use DonorNexa\Services\AuditService;
use DonorNexa\Services\CompatibilityService;
use DonorNexa\Services\UploadService;
use DonorNexa\Exceptions\ValidationException;

class DonorController extends BaseController
{
    private const BADGES = [1 => 'First donation', 5 => 'Five donations', 10 => 'Ten donations'];

    public function dashboard(): void
    {
        $user    = $this->requireRole('donor');
        $profile = $this->profileOrAbort($user['id']);

        $matches = MatchRepository::forDonor($user['id']);
        $open    = array_filter($matches, fn ($m) => $m['status'] === 'notified' && $m['request_status'] === 'open');

        $this->render('donor/dashboard', [
            'pageTitle'     => 'My Dashboard',
            'activePage'    => 'donor-dashboard',
            'profile'       => $profile,
            'eligibility'   => Donor::evaluate($profile, SettingRepository::ints()),
            'openCount'     => count($open),
            'notifications' => NotificationRepository::recent($user['id']),
            'badges'        => self::badges((int) $profile['total_donations']),
        ]);

        NotificationRepository::markAllRead($user['id']);
    }

    public function profileForm(): void
    {
        $user    = $this->requireRole('donor');
        $profile = $this->profileOrAbort($user['id']);

        $this->renderProfile($profile, [], $profile);
    }

    public function updateProfile(): void
    {
        $user    = $this->requireRole('donor');
        $profile = $this->profileOrAbort($user['id']);
        $this->requireCsrf();

        $in = [
            'name'        => $this->post('name', 100),
            'phone'       => $this->post('phone', 12),
            'city_id'     => $this->post('city_id', 10),
            'weight'      => $this->post('weight', 6),
            'cnic'        => $this->post('cnic', 15),
            'blood_group' => $profile['blood_group'],
            'dob'         => $profile['dob'],
        ];

        $errors = [];
        try {
            Donor::validateProfile(
                $in,
                SettingRepository::ints(),
                CompatibilityService::groupCodes(),
                CityRepository::ids()
            )
                ->throwIfFails();
        } catch (ValidationException $e) {
            $errors = $e->errors();
        }

        if (mb_strlen($in['name']) < 2) {
            $errors['name'] = 'Full name must be at least 2 characters.';
        }

        $photo = null;
        if (($_FILES['photo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $photo = UploadService::photo($_FILES['photo']);
            } catch (AppException $e) {
                $errors['photo'] = $e->getMessage();
            }
        }

        if ($errors !== []) {
            $this->renderProfile($profile, $errors, array_merge($profile, $in));
        }

        DonorRepository::updateProfile($user['id'], [
            'city_id' => (int) $in['city_id'], 'phone' => $in['phone'], 'weight' => $in['weight'],
            'cnic' => $in['cnic'], 'photo' => $photo,
        ]);
        UserRepository::updateName($user['id'], $in['name']);
        AuditService::log('profile_updated', 'donor', $user['id'], null, 'updated', $user['id']);

        Session::set('user_name', $in['name']);
        Session::flash('success', 'Profile updated successfully.');
        $this->redirect('donor/profile');
    }

    public function toggleAvailability(): void
    {
        $user    = $this->requireRole('donor');
        $profile = $this->profileOrAbort($user['id']);
        $this->requireCsrf();

        $on = ($_POST['available'] ?? '') === '1';
        DonorRepository::setAvailability($user['id'], $on);
        AuditService::log(
            'availability_changed',
            'donor',
            $user['id'],
            (string) $profile['is_available'],
            $on ? '1' : '0',
            $user['id']
        );

        Session::flash(
            'success',
            $on
                ? 'You are now available for requests.'
                : 'You are now switched OFF. You will not receive new requests.'
        );
        $this->redirect('donor');
    }

    public function requests(): void
    {
        $user = $this->requireRole('donor');

        $this->render('donor/requests', [
            'pageTitle'  => 'Matched Requests',
            'activePage' => 'donor-requests',
            'matches'    => MatchRepository::forDonor($user['id']),
        ]);
    }

    public function respond(): void
    {
        $user = $this->requireRole('donor');
        $this->requireCsrf();

        $matchId = (int) ($_POST['match_id'] ?? 0);
        $action  = (string) ($_POST['action'] ?? '');
        $reason  = $this->post('reason', 255);

        $result = AllocationService::respond($user['id'], $matchId, $action, $reason);
        $msg    = AllocationService::messageFor($result);

        in_array($result, ['accepted', 'declined'], true)
            ? Session::flash('success', $msg)
            : Session::flash('error', $msg);

        $this->redirect('donor/requests');
    }

    public function history(): void
    {
        $user    = $this->requireRole('donor');
        $profile = $this->profileOrAbort($user['id']);
        $history = DonorRepository::donationHistory($user['id']);

        $this->render('donor/history', [
            'pageTitle'  => 'Donation History',
            'activePage' => 'donor-history',
            'history'    => $history,
            'total'      => (int) $profile['total_donations'],
            'badges'     => self::badges((int) $profile['total_donations']),
        ]);
    }

    public static function badges(int $donations): array
    {
        $list = [];
        foreach (self::BADGES as $needed => $label) {
            $list[] = ['label' => $label, 'earned' => $donations >= $needed];
        }

        return $list;
    }

    private function profileOrAbort(int $userId): array
    {
        $profile = DonorRepository::findProfile($userId);

        if ($profile === null) {
            $this->abort(403);
        }

        return $profile;
    }

    private function renderProfile(array $profile, array $errors, array $old): void
    {
        $this->render('donor/profile', [
            'pageTitle'  => 'My Profile',
            'activePage' => 'donor-profile',
            'profile'    => $profile,
            'errors'     => $errors,
            'old'        => $old,
            'cities'     => CityRepository::all(),
            'cfg'        => SettingRepository::ints(),
        ]);
        exit;
    }
}