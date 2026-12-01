<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload too large | DonorNexa</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(appBase() . '/assets/css/style.css', ENT_QUOTES, 'UTF-8') ?>">
</head>
<body class="error-page">
    <main class="container error-box">
        <p class="error-code">413</p>
        <h1>Upload too large</h1>
        <p>The file you sent is bigger than the server accepts. Profile photos must be JPG or PNG and no larger than 2 MB.</p>
        <a class="btn btn-primary" href="<?= htmlspecialchars(url(''), ENT_QUOTES, 'UTF-8') ?>">Back to home</a>
    </main>
</body>
</html>
