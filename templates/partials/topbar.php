<?php
use DonorNexa\Core\Auth;
use DonorNexa\Services\SidebarCounts;

$user = Auth::user() ?? ['id' => 0, 'name' => '', 'role' => ''];
$role = (string) $user['role'];

// Bell links to the role's dashboard, where notifications are listed and marked as read.
$homePath = ['donor' => 'donor', 'hospital' => 'hospital', 'admin' => 'admin'][$role] ?? '';

$unread = SidebarCounts::unreadNotifications((int) $user['id']);

$parts    = preg_split('/\s+/', trim((string) $user['name'])) ?: [];
$first    = $parts[0] ?? '';
$initials = strtoupper(substr($parts[0] ?? '', 0, 1) . substr($parts[1] ?? '', 0, 1));

$roleNames = [
    'donor'    => 'Donor',
    'hospital' => 'Hospital',
    'admin'    => 'Administrator',
];
?>
<style>
    .icon-btn { position: relative; }
    .bell-dot {
        position: absolute; top: -4px; right: -4px;
        display: grid; place-items: center;
        min-width: 20px; height: 20px; padding: 0 5px;
        border-radius: 999px; border: 2px solid #fff;
        background: var(--red); color: #fff;
        font-size: 0.7rem; font-weight: 800; line-height: 1;
    }
</style>

<header class="topbar">
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
        <span class="sr-only">Toggle menu</span>
        <span class="bars" aria-hidden="true"></span>
    </button>

    <p class="topbar-greeting">Hello, <strong><?= e($first) ?></strong></p>

    <div class="topbar-right">
        <a class="icon-btn" href="<?= e(url($homePath)) ?>"
           aria-label="Notifications<?= $unread > 0 ? ', ' . $unread . ' unread' : '' ?>">
            <?= icon('bell') ?>
            <?php if ($unread > 0): ?>
                <span class="bell-dot" aria-hidden="true"><?= $unread > 9 ? '9+' : $unread ?></span>
            <?php endif; ?>
        </a>

        <div class="user-chip">
            <span class="avatar-initial" aria-hidden="true"><?= e($initials) ?></span>
            <span class="user-meta">
                <strong><?= e($user['name']) ?></strong>
                <span class="muted small"><?= e($roleNames[$role] ?? '') ?></span>
            </span>
        </div>
    </div>
</header>