<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>401 Login Required | DonorNexa</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(appBase() . '/assets/css/style.css', ENT_QUOTES, 'UTF-8') ?>">
</head>
<body class="error-page">
    <main class="container error-box">
        <p class="error-code">401</p>
        <h1>Please log in</h1>
        <p>You need to be logged in to view this page.</p>
        <a class="btn btn-primary" href="<?= htmlspecialchars(url('login'), ENT_QUOTES, 'UTF-8') ?>">Go to login</a>
    </main>
</body>
</html>
