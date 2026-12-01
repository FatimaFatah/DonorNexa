<?php

require_once __DIR__ . '/../src/bootstrap.php';

use DonorNexa\Controllers\AdminController;
use DonorNexa\Controllers\AuthController;
use DonorNexa\Controllers\DonorController;
use DonorNexa\Controllers\HospitalController;
use DonorNexa\Controllers\PublicController;
use DonorNexa\Core\Router;
use DonorNexa\Services\ExpiryService;

ExpiryService::run();

$router  = new Router();
$public  = new PublicController();
$auth    = new AuthController();
$donor   = new DonorController();
$hosp    = new HospitalController();
$admin   = new AdminController();

$router->get('/', [$public, 'home']);
$router->get('/blood-groups', [$public, 'bloodGroups']);
$router->get('/about', [$public, 'about']);
$router->get('/contact', [$public, 'contact']);

$router->get('/login', [$auth, 'loginForm']);
$router->post('/login', [$auth, 'login']);
$router->post('/logout', [$auth, 'logout']);
$router->get('/register', [$public, 'registerChooser']);
$router->get('/register/donor', [$auth, 'donorForm']);
$router->post('/register/donor', [$auth, 'registerDonor']);
$router->get('/register/hospital', [$auth, 'hospitalForm']);
$router->post('/register/hospital', [$auth, 'registerHospital']);

$router->get('/donor', [$donor, 'dashboard']);
$router->get('/donor/profile', [$donor, 'profileForm']);
$router->post('/donor/profile', [$donor, 'updateProfile']);
$router->post('/donor/availability', [$donor, 'toggleAvailability']);
$router->get('/donor/requests', [$donor, 'requests']);
$router->post('/donor/respond', [$donor, 'respond']);
$router->get('/donor/history', [$donor, 'history']);

$router->get('/hospital', [$hosp, 'dashboard']);
$router->get('/hospital/request/new', [$hosp, 'createForm']);
$router->post('/hospital/request/new', [$hosp, 'create']);
$router->get('/hospital/ranked', [$hosp, 'ranked']);
$router->post('/hospital/donation', [$hosp, 'recordDonation']);
$router->post('/hospital/request/close', [$hosp, 'closeRequest']);
$router->get('/hospital/inventory', [$hosp, 'inventory']);
$router->post('/hospital/inventory', [$hosp, 'saveInventory']);
$router->get('/hospital/donations', [$hosp, 'donations']);

$router->get('/admin', [$admin, 'dashboard']);
$router->get('/admin/hospitals', [$admin, 'hospitals']);
$router->post('/admin/hospitals/verify', [$admin, 'verifyHospital']);
$router->get('/admin/licence', [$admin, 'licence']);
$router->get('/admin/donors', [$admin, 'donors']);
$router->get('/admin/users', [$admin, 'users']);
$router->post('/admin/users/status', [$admin, 'setUserStatus']);
$router->get('/admin/requests', [$admin, 'requests']);
$router->get('/admin/cities', [$admin, 'cities']);
$router->post('/admin/cities', [$admin, 'addCity']);
$router->post('/admin/cities/delete', [$admin, 'deleteCity']);
$router->get('/admin/settings', [$admin, 'settings']);
$router->post('/admin/settings', [$admin, 'saveSettings']);
$router->get('/admin/audit', [$admin, 'audit']);
$router->get('/admin/reports', [$admin, 'reports']);

$router->get('/health', function () {
    echo '<h2 style="color:green;">DonorNexa is Running Successfully!</h2>';
    echo '<p>Application: Working</p>';
    echo '<p>Router: Working</p>';
});

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);