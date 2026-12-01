<?php

// JSON endpoint for the admin live donor search (debounced in validation.js).
require_once __DIR__ . '/../src/bootstrap.php';

use DonorNexa\Core\Auth;
use DonorNexa\Repositories\DonorRepository;

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if (!Auth::hasRole('admin')) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Administrator access required.']);
    exit;
}

$q = trim(mb_substr((string) ($_GET['q'] ?? ''), 0, 60));

if (mb_strlen($q) < 2) {
    echo json_encode(['ok' => true, 'data' => []]);
    exit;
}

try {
    $rows = DonorRepository::search($q);
    // Phone numbers are masked for admin search results too.
    foreach ($rows as &$row) {
        $row['phone'] = maskPhone($row['phone']);
    }
    echo json_encode(['ok' => true, 'data' => $rows]);
} catch (Throwable $e) {
    error_log('[donor_search] ' . $e->getMessage(), 3, BASE_PATH . '/logs/error.log');
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Search is temporarily unavailable.']);
}
