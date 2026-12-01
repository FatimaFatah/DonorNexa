<?php

// JSON endpoint: public emergency board. Never returns patient names or phone numbers.
require_once __DIR__ . '/../src/bootstrap.php';

use DonorNexa\Repositories\RequestRepository;

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

try {
    echo json_encode(['ok' => true, 'data' => RequestRepository::publicEmergencies(20)]);
} catch (Throwable $e) {
    http_response_code(500);
    error_log('[emergencies] ' . $e->getMessage());
    echo json_encode(['ok' => false, 'error' => 'Emergencies are temporarily unavailable.']);
}
