<?php
/** @var string $debugMessage  Only filled when APP_DEBUG is on (set by the exception handler). */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Something went wrong | DonorNexa</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(appBase() . '/assets/css/style.css', ENT_QUOTES, 'UTF-8') ?>">
</head>
<body class="error-page">
    <main class="container error-box">
        <p class="error-code">500</p>
        <h1>Something went wrong</h1>
        <p>We could not complete your request. The problem has been logged. Please try again in a moment.</p>
        <?php if (!empty($debugMessage)): ?>
            <p class="small muted">Debug: <?= htmlspecialchars($debugMessage, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <a class="btn btn-primary" href="<?= htmlspecialchars(url(''), ENT_QUOTES, 'UTF-8') ?>">Back to home</a>
    </main>
</body>
</html>
