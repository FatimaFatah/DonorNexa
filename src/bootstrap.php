<?php

define('BASE_PATH', dirname(__DIR__));

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/Core/Autoloader.php';

use DonorNexa\Core\Auth;
use DonorNexa\Core\Autoloader;
use DonorNexa\Core\Session;

Autoloader::register();

require_once __DIR__ . '/helpers.php';

Session::start();

set_exception_handler(function (Throwable $e): void {
    $line = sprintf("[%s] %s in %s:%d\n", date('Y-m-d H:i:s'), $e->getMessage(), $e->getFile(), $e->getLine());
    @error_log($line, 3, BASE_PATH . '/logs/error.log');

    if (!headers_sent()) {
        http_response_code(500);
    }

    $debugMessage = APP_DEBUG ? $e->getMessage() : '';
    require BASE_PATH . '/templates/errors/500.php';
});

Auth::restoreRememberedLogin();