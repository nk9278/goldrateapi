<?php
/** Browser security signals from our own pages: copy, print-screen, automated browser. */
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';
header('Content-Type: application/json');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');
start_session();
$e = input('e', 10);
$t = input('t', 64);
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !in_array($e, ['copy', 'print', 'bot'], true)
    || empty($_SESSION['demo_token']) || !hash_equals($_SESSION['demo_token'], $t)) {
    http_response_code(204); exit;
}
// max 60 signals per session per hour (prevents filling the table)
$_SESSION['sec_sig'] = array_values(array_filter($_SESSION['sec_sig'] ?? [], fn($x) => $x > time() - 3600));
if (count($_SESSION['sec_sig']) >= 60) { http_response_code(204); exit; }
$_SESSION['sec_sig'][] = time();
session_write_close();
sec_record($e);
http_response_code(204);
