<?php

// JSON endpoint: public statistics for the homepage counters.
require_once __DIR__ . '/../src/bootstrap.php';

use DonorNexa\Services\StatsService;

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

try {
    echo json_encode(['ok' => true, 'data' => StatsService::publicStats()]);
} catch (Throwable $e) {
    http_response_code(500);
    error_log('[stats] ' . $e->getMessage());
    echo json_encode(['ok' => false, 'error' => 'Statistics are temporarily unavailable.']);
}
