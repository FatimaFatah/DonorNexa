<?php

// phpcs:ignoreFile PSR1.Files.SideEffects -- Entry/config file: declares constants and runs setup by design.

// No output may appear before this opening tag (sessions and headers depend on it).

define('APP_NAME', 'DonorNexa');
define('APP_URL', 'http://localhost/DonorNexa/public');
define('APP_ENV', 'development');
define('APP_DEBUG', false);

date_default_timezone_set('Asia/Karachi');
