<?php
/** @var string $activePage */

// Public header for guests. Logged-in users see the sidebar from partials/sidebar.php instead.
$publicLinks = [
    'home'         => ['label' => 'Home',         'href' => url('')],
    'how-it-works' => ['label' => 'How It Works', 'href' => url('') . '#how-it-works'],
    'statistics'   => ['label' => 'Statistics',   'href' => url('') . '#statistics'],
    'blood-groups' => ['label' => 'Blood Groups', 'href' => url('blood-groups')],
    'about'        => ['label' => 'About',        'href' => url('about')],
    'contact'      => ['label' => 'Contact',      'href' => url('contact')],
];
?>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="<?= e(url('')) ?>" aria-label="DonorNexa home">
            <span class="brand-mark" aria-hidden="true"><?= icon('drop') ?></span>
            <span class="brand-name">DonorNexa</span>
        </a>

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
            <span class="sr-only">Toggle menu</span>
            <span class="bars" aria-hidden="true"></span>
        </button>

        <nav id="site-nav" class="site-nav" aria-label="Main navigation">
            <ul>
                <?php foreach ($publicLinks as $key => $link): ?>
                    <li>
                        <a href="<?= e($link['href']) ?>"
                           class="<?= $activePage === $key ? 'is-active' : '' ?>"
                           <?= $activePage === $key ? 'aria-current="page"' : '' ?>>
                            <?= e($link['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="nav-actions">
                <a class="btn btn-outline btn-sm" href="<?= e(url('login')) ?>">Login</a>
                <a class="btn btn-primary btn-sm" href="<?= e(url('register')) ?>">Register</a>
            </div>
        </nav>
    </div>
</header>