<?php

namespace DonorNexa\Controllers;

use DonorNexa\Core\Auth;
use DonorNexa\Core\Database;
use DonorNexa\Core\Session;
use DonorNexa\Exceptions\AppException;
use DonorNexa\Models\Donor;
use DonorNexa\Models\Hospital;
use DonorNexa\Models\User;
use DonorNexa\Repositories\CityRepository;
use DonorNexa\Repositories\DonorRepository;
use DonorNexa\Repositories\HospitalRepository;
use DonorNexa\Repositories\SettingRepository;
use DonorNexa\Repositories\UserRepository;
use DonorNexa\Services\AuditService;
use DonorNexa\Services\CompatibilityService;
use DonorNexa\Services\UploadService;
use PDOException;

class AuthController extends BaseController
{
    public function loginForm(): void
    {
        $this->redirectIfLoggedIn();

        $this->render('public/login', [
            'pageTitle' => 'Login', 'activePage' => 'login', 'errors' => [], 'old' => [],
        ]);
    }

    public function login(): void
    {
        $this->redirectIfLoggedIn();
        $this->requireCsrf();

        $email    = mb_strtolower($this->post('email', 150));
        $password = (string) ($_POST['password'] ?? '');
        $errors   = [];

        if ($email === '' || $password === '') {
            $errors['form'] = 'Email and password are required.';
        } elseif (UserRepository::recentFailedAttempts($email) >= 5) {
            $errors['form'] = 'Too many failed attempts. Please wait 15 minutes and try again.';
        } else {
            $user = UserRepository::findByEmail($email);

            if (!$user || !password_verify($password, $user['password_hash'])) {
                UserRepository::recordFailedAttempt($email, $this->ip());
                $errors['form'] = 'Invalid email or password.';
            } elseif (
                $user['status'] === 'blocked'
                || ($user['status'] === 'pending' && $user['role'] !== 'hospital')
            ) {
                $errors['form'] = $this->blockedMessage($user);
            } else {
                UserRepository::clearAttempts($email);
                Auth::login($user);

                if (isset($_POST['remember'])) {
                    Auth::rememberMe((int) $user['id']);
                }

                Session::flash('success', 'Welcome back, ' . $user['name'] . '.');
                $this->redirect(User::roleHome($user['role']));
            }
        }

        $this->render('public/login', [
            'pageTitle' => 'Login', 'activePage' => 'login',
            'errors' => $errors, 'old' => ['email' => $email],
        ]);
    }

    public function logout(): void
    {
        $this->requireCsrf();
        Auth::logout();
        Session::start();
        Session::flash('success', 'You have been logged out.');
        $this->redirect('');
    }

    public function donorForm(): void
    {
        $this->redirectIfLoggedIn();
        $this->renderDonorForm([], []);
    }

    public function registerDonor(): void
    {
        $this->redirectIfLoggedIn();
        $this->requireCsrf();

        $in   = $this->accountInput();
        $cfg  = SettingRepository::ints();
        $v1   = User::validateAccount($in, true);
        $v2   = Donor::validateProfile($in, $cfg, CompatibilityService::groupCodes(), CityRepository::ids());
        $errors = array_merge($v1->errors(), $v2->errors());

        if (!isset($errors['email']) && UserRepository::emailExists($in['email'])) {
            $errors['email'] = 'This email is already registered.';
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
            $this->renderDonorForm($errors, $in);
        }

        $pdo = Database::connect();

        try {
            $pdo->beginTransaction();
            $userId = UserRepository::create(
                $in['name'],
                $in['email'],
                password_hash($in['password'], PASSWORD_DEFAULT),
                'donor',
                'active'
            );
            DonorRepository::createProfile($userId, [
                'blood_group' => $in['blood_group'], 'dob' => $in['dob'], 'weight' => $in['weight'],
                'city_id' => (int) $in['city_id'], 'phone' => $in['phone'], 'cnic' => $in['cnic'], 'photo' => $photo,
            ]);
            $pdo->commit();
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            $errors[str_contains($e->getMessage(), 'uq_donor_phone') ? 'phone' : 'email']
                = str_contains($e->getMessage(), 'uq_donor_phone')
                    ? 'This phone number is already registered.'
                    : 'This email is already registered.';
            $this->renderDonorForm($errors, $in);
        }

        AuditService::log('donor_registered', 'user', $userId, null, 'donor', $userId);
        Auth::login(['id' => $userId, 'name' => $in['name'], 'email' => $in['email'], 'role' => 'donor']);
        Session::flash('success', 'Registration successful. Thank you for becoming a donor!');
        $this->redirect('donor');
    }

    public function hospitalForm(): void
    {
        $this->redirectIfLoggedIn();
        $this->renderHospitalForm([], []);
    }

    public function registerHospital(): void
    {
        $this->redirectIfLoggedIn();
        $this->requireCsrf();

        $in = $this->accountInput();
        $in['hospital_name'] = $this->post('hospital_name', 150);
        $in['licence_no']    = $this->post('licence_no', 60);
        $in['address']       = $this->post('address', 255);

        $errors = array_merge(
            User::validateAccount($in, true)->errors(),
            Hospital::validateProfile($in, CityRepository::ids())->errors()
        );

        if (!isset($errors['email']) && UserRepository::emailExists($in['email'])) {
            $errors['email'] = 'This email is already registered.';
        }

        $licence = null;
        if (($_FILES['licence']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            $errors['licence'] = 'Please upload your licence document (PDF).';
        } else {
            try {
                $licence = UploadService::licence($_FILES['licence']);
            } catch (AppException $e) {
                $errors['licence'] = $e->getMessage();
            }
        }

        if ($errors !== []) {
            $this->renderHospitalForm($errors, $in);
        }

        $pdo = Database::connect();

        try {
            $pdo->beginTransaction();
            $userId = UserRepository::create(
                $in['name'],
                $in['email'],
                password_hash($in['password'], PASSWORD_DEFAULT),
                'hospital',
                'pending'
            );
            HospitalRepository::createProfile($userId, [
                'hospital_name' => $in['hospital_name'], 'licence_no' => $in['licence_no'],
                'licence_file' => $licence, 'city_id' => (int) $in['city_id'], 'address' => $in['address'],
            ]);
            $pdo->commit();
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            $errors['licence_no'] = 'This licence number is already registered.';
            $this->renderHospitalForm($errors, $in);
        }

        AuditService::log('hospital_registered', 'user', $userId, null, 'pending', $userId);
        Session::flash(
            'success',
            'Registration received. Your hospital will be active after administrator verification.'
        );
        $this->redirect('login');
    }

    private function renderDonorForm(array $errors, array $old): void
    {
        $this->render('public/register_donor', [
            'pageTitle'  => 'Register as Donor', 'activePage' => 'register',
            'errors'     => $errors, 'old' => $old,
            'groups'     => CompatibilityService::groupCodes(),
            'cities'     => CityRepository::all(),
            'cfg'        => SettingRepository::ints(),
        ]);
        exit;
    }

    private function renderHospitalForm(array $errors, array $old): void
    {
        $this->render('public/register_hospital', [
            'pageTitle'  => 'Register Hospital', 'activePage' => 'register',
            'errors'     => $errors, 'old' => $old,
            'cities'     => CityRepository::all(),
        ]);
        exit;
    }

    private function accountInput(): array
    {
        return [
            'name'             => $this->post('name', 100),
            'email'            => mb_strtolower($this->post('email', 150)),
            'password'         => (string) ($_POST['password'] ?? ''),
            'confirm_password' => (string) ($_POST['confirm_password'] ?? ''),
            'blood_group'      => $this->post('blood_group', 3),
            'dob'              => $this->post('dob', 10),
            'weight'           => $this->post('weight', 6),
            'city_id'          => $this->post('city_id', 10),
            'phone'            => $this->post('phone', 12),
            'cnic'             => $this->post('cnic', 15),
        ];
    }

    private function redirectIfLoggedIn(): void
    {
        if (Auth::check()) {
            $this->redirect(User::roleHome(Auth::role() ?? 'donor'));
        }
    }

    private function blockedMessage(array $user): string
    {
        if ($user['role'] === 'hospital') {
            $profile = HospitalRepository::findProfile((int) $user['id']);
            if ($profile && $profile['verification_status'] === 'rejected') {
                return 'Your hospital registration was rejected. Contact the administrator for details.';
            }
        }

        return 'This account is not active. Please contact the administrator.';
    }
}