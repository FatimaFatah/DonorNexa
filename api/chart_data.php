<?php

// JSON endpoint for admin dashboard charts (requests per week, demand vs supply, fulfilment).
require_once __DIR__ . '/../src/bootstrap.php';

use DonorNexa\Core\Auth;
use DonorNexa\Services\StatsService;

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if (!Auth::hasRole('admin')) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Administrator access required.']);
    exit;
}

try {
    echo json_encode([
        'ok'          => true,
        'weekly'      => StatsService::requestsPerWeek(8),
        'bloodSupply' => StatsService::demandVsSupply(),
        'fulfilment'  => StatsService::fulfilmentRate(),
        'fulfilmentWeekly' => StatsService::fulfilmentWeekly(8),
    ]);
} catch (Throwable $e) {
    error_log('[chart_data] ' . $e->getMessage(), 3, BASE_PATH . '/logs/error.log');
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Chart data is temporarily unavailable.']);
}
