<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Access Denied | DonorNexa</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(appBase() . '/assets/css/style.css', ENT_QUOTES, 'UTF-8') ?>">
</head>
<body class="error-page">
    <main class="container error-box">
        <p class="error-code">403</p>
        <h1>Access denied</h1>
        <p>Your account does not have permission to view this page, or the form session has expired. Please go back and try again.</p>
        <a class="btn btn-primary" href="<?= htmlspecialchars(url(''), ENT_QUOTES, 'UTF-8') ?>">Back to home</a>
    </main>
</body>
</html>
