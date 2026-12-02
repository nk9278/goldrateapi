<?php
/** Live rates for this website's own pages only (no API key). Not a public endpoint. */
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

start_session();
$sameSite = ($_SERVER['HTTP_SEC_FETCH_SITE'] ?? 'same-origin') === 'same-origin';
if (empty($_SESSION['demo_ok']) || !$sameSite) {
    http_response_code(403);
    exit(json_encode(['success' => false, 'message' => 'Use the API with your free key: ' . url('signup')]));
}
$now = time();
$_SESSION['demo_hits'] = array_values(array_filter($_SESSION['demo_hits'] ?? [], fn($t) => $t > $now - 60));
if (count($_SESSION['demo_hits']) >= 20) {
    http_response_code(429);
    exit(json_encode(['success' => false]));
}
$_SESSION['demo_hits'][] = $now;
session_write_close();

echo json_encode(['success' => true, 'spot' => get_rates('spot'), 'mcx' => get_rates('mcx')], JSON_UNESCAPED_SLASHES);
