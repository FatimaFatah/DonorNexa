<?php
/** @var string $activePage */
use DonorNexa\Core\Auth;
use DonorNexa\Services\SidebarCounts;

$role = Auth::role();
$user = Auth::user();

// Menu per role. Keys match the $activePage values set by each controller.
// "Ranked Donors" is opened from a request on the hospital dashboard, so it is not listed here.
$menus = [
    'donor' => [
        'donor-dashboard' => ['label' => 'Dashboard',        'href' => url('donor'),          'icon' => 'grid'],
        'donor-profile'   => ['label' => 'My Profile',       'href' => url('donor/profile'),  'icon' => 'user'],
        'donor-requests'  => ['label' => 'Matched Requests', 'href' => url('donor/requests'), 'icon' => 'clipboard'],
        'donor-history'   => ['label' => 'Donation History', 'href' => url('donor/history'),  'icon' => 'history'],
    ],
    'hospital' => [
        'hospital-dashboard' => ['label' => 'Dashboard',        'href' => url('hospital'),             'icon' => 'grid'],
        'hospital-new'       => ['label' => 'Create Request',   'href' => url('hospital/request/new'), 'icon' => 'filePlus'],
        'hospital-inventory' => ['label' => 'Blood Inventory',  'href' => url('hospital/inventory'),   'icon' => 'box'],
        'hospital-donations' => ['label' => 'Manage Donations', 'href' => url('hospital/donations'),   'icon' => 'drop'],
    ],
    'admin' => [
        'admin-dashboard' => ['label' => 'Dashboard',        'href' => url('admin'),           'icon' => 'grid'],
        'admin-hospitals' => ['label' => 'Verify Hospitals', 'href' => url('admin/hospitals'), 'icon' => 'shield'],
        'admin-users'     => ['label' => 'Manage Users',     'href' => url('admin/users'),     'icon' => 'users'],
        'admin-donors'    => ['label' => 'Donors',           'href' => url('admin/donors'),    'icon' => 'drop'],
        'admin-requests'  => ['label' => 'Manage Requests',  'href' => url('admin/requests'),  'icon' => 'clipboard'],
        'admin-cities'    => ['label' => 'Manage Cities',    'href' => url('admin/cities'),    'icon' => 'pin'],
        'admin-reports'   => ['label' => 'Reports',          'href' => url('admin/reports'),   'icon' => 'chart'],
        'admin-audit'     => ['label' => 'Audit Logs',       'href' => url('admin/audit'),     'icon' => 'file'],
        'admin-settings'  => ['label' => 'Settings',         'href' => url('admin/settings'),  'icon' => 'gear'],
    ],
];

$roleTitles = [
    'donor'    => 'Donor portal',
    'hospital' => 'Hospital portal',
    'admin'    => 'Administrator',
];

// Live badge counts, keyed by the same menu keys.
$badges = [];
if ($role === 'donor') {
    $badges['donor-requests'] = SidebarCounts::donorOpenMatches((int) $user['id']);
}
if ($role === 'admin') {
    $badges['admin-hospitals'] = SidebarCounts::pendingHospitals();
}

$menu = $menus[$role] ?? [];
?>
<style>
    .side-label { flex: 1; }
    .side-badge {
        display: inline-grid; place-items: center;
        min-width: 24px; height: 22px; padding: 0 7px;
        border-radius: 999px; background: #fff; color: var(--red);
        font-size: 0.75rem; font-weight: 800;
    }
</style>

<aside class="sidebar" id="site-nav" aria-label="Main navigation">
    <a class="brand" href="<?= e(url('')) ?>" aria-label="DonorNexa home">
        <span class="brand-mark" aria-hidden="true"><?= icon('drop') ?></span>
        <span class="brand-name">DonorNexa</span>
    </a>

    <p class="side-role"><?= e($roleTitles[$role] ?? '') ?></p>

    <ul class="side-menu">
        <?php foreach ($menu as $key => $link): ?>
            <?php
            $isActive = ($activePage === $key);
            $count    = (int) ($badges[$key] ?? 0);
            ?>
            <li>
                <a class="side-link<?= $isActive ? ' is-active' : '' ?>"
                   href="<?= e($link['href']) ?>"
                   <?= $isActive ? 'aria-current="page"' : '' ?>>
                    <?= icon($link['icon']) ?>
                    <span class="side-label"><?= e($link['label']) ?></span>
                    <?php if ($count > 0): ?>
                        <span class="side-badge" aria-label="<?= $count ?> pending"><?= $count ?></span>
                    <?php endif; ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <form method="post" action="<?= e(url('logout')) ?>" class="side-logout">
        <?= \DonorNexa\Core\Csrf::field() ?>
        <button class="side-link side-logout-btn" type="submit">
            <?= icon('logout') ?>
            <span class="side-label">Logout</span>
        </button>
    </form>
</aside>