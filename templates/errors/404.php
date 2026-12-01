<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 Page Not Found | DonorNexa</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(appBase() . '/assets/css/style.css', ENT_QUOTES, 'UTF-8') ?>">
</head>
<body class="error-page">
    <main class="container error-box">
        <p class="error-code">404</p>
        <h1>Page not found</h1>
        <p>The page you are looking for does not exist or has moved.</p>
        <a class="btn btn-primary" href="<?= htmlspecialchars(url(''), ENT_QUOTES, 'UTF-8') ?>">Back to home</a>
    </main>
</body>
</html>
