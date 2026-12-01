<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="DonorNexa connects verified blood donors with hospitals during emergencies.">
    <meta name="api-base" content="<?= e(dirname(appBase()) . '/api') ?>">
    <meta name="csrf-token" content="<?= e(\DonorNexa\Core\Csrf::getToken()) ?>">
    <title><?= e($pageTitle) ?> | DonorNexa</title>
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
