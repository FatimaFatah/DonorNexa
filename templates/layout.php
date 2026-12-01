<?php
/** @var string $content      Rendered page body (set by BaseController) */
/** @var string $pageTitle    Page title */
/** @var string $activePage   Used to highlight the current nav link */
/** @var string[] $scripts    Script paths under public/assets to load at the end of the page */

use DonorNexa\Core\Auth;

// Logged-in donors, hospitals and administrators get the dashboard shell (sidebar and top bar).
// Guests get the public header.
$inApp = Auth::check() && in_array(Auth::role(), ['donor', 'hospital', 'admin'], true);
?>
<!DOCTYPE html>
<html lang="en">
<?php require BASE_PATH . '/templates/partials/header.php'; ?>
<body class="<?= $inApp ? 'is-app' : 'is-public' ?>">
    <a class="skip-link" href="#main">Skip to main content</a>

<?php if ($inApp): ?>
    <div class="app-shell">
        <?php require BASE_PATH . '/templates/partials/sidebar.php'; ?>

        <div class="app-main">
            <?php require BASE_PATH . '/templates/partials/topbar.php'; ?>

            <main id="main" class="app-content">
                <div class="container">
                    <?php require BASE_PATH . '/templates/partials/flash.php'; ?>
                </div>
                <?= $content ?>
            </main>

            <?php require BASE_PATH . '/templates/partials/footer.php'; ?>
        </div>
    </div>
<?php else: ?>
    <?php require BASE_PATH . '/templates/partials/navbar.php'; ?>

    <main id="main">
        <div class="container">
            <?php require BASE_PATH . '/templates/partials/flash.php'; ?>
        </div>
        <?= $content ?>
    </main>

    <?php require BASE_PATH . '/templates/partials/footer.php'; ?>
<?php endif; ?>

    <div id="ajax-status" class="toast" role="status" aria-live="polite" hidden></div>

    <?php foreach ($scripts as $script): ?>
        <script src="<?= e(asset($script)) ?>" defer></script>
    <?php endforeach; ?>
</body>
</html>