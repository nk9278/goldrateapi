<?php
/** GET /api/v1/myip – returns the IP address your server calls from (to add in the API key whitelist). */
declare(strict_types=1);
require dirname(__DIR__, 2) . '/includes/bootstrap.php';
header('Content-Type: application/json');
header('Cache-Control: no-store');
echo json_encode(['ip' => client_ip(), 'note' => 'Add this IP under Dashboard → API keys → Allowed server IPs.']);
