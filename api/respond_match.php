<?php

// phpcs:ignoreFile PSR1.Files.SideEffects -- Entry/config file: declares constants and runs setup by design.

// JSON endpoint: donor accepts or declines a matched request without a page reload.
// Requires a logged-in donor and the CSRF token in the X-CSRF-Token header.
require_once __DIR__ . '/../src/bootstrap.php';

use DonorNexa\Core\Auth;
use DonorNexa\Core\Csrf;
use DonorNexa\Services\AllocationService;

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function jsonOut(int $code, array $payload): void
{
    http_response_code($code);
    echo json_encode($payload);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    jsonOut(405, ['ok' => false, 'error' => 'Use POST.']);
}
if (!Auth::hasRole('donor')) {
    jsonOut(401, ['ok' => false, 'error' => 'Please log in as a donor.']);
}
if (!Csrf::validateRequest()) {
    jsonOut(403, ['ok' => false, 'error' => 'Your session expired. Refresh the page and try again.']);
}

$matchId = (int) ($_POST['match_id'] ?? 0);
$action  = (string) ($_POST['action'] ?? '');
$reason  = trim(mb_substr((string) ($_POST['reason'] ?? ''), 0, 255));

if ($matchId < 1 || !in_array($action, ['accept', 'decline'], true)) {
    jsonOut(422, ['ok' => false, 'error' => 'Invalid request.']);
}

try {
    $result = AllocationService::respond(Auth::id(), $matchId, $action, $reason);
} catch (Throwable $e) {
    error_log('[respond_match] ' . $e->getMessage(), 3, BASE_PATH . '/logs/error.log');
    jsonOut(500, ['ok' => false, 'error' => 'Something went wrong. Please try again.']);
}

$ok = in_array($result, ['accepted', 'declined'], true);
jsonOut($ok ? 200 : 409, [
    'ok'      => $ok,
    'status'  => $result,
    'message' => AllocationService::messageFor($result),
]);
