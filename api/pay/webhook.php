<?php
/** Razorpay webhook (events: payment.captured, order.paid). Set URL: https://goldrateapi.in/api/pay/webhook.php */
declare(strict_types=1);
require dirname(__DIR__, 2) . '/includes/bootstrap.php';

$raw = (string)file_get_contents('php://input');
$sig = $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ?? '';
$secret = (string)cfg('razorpay.webhook_secret');
if ($secret === '' || !hash_equals(hash_hmac('sha256', $raw, $secret), $sig)) {
    http_response_code(400);
    exit('bad signature');
}
$ev = json_decode($raw, true);
$p = $ev['payload']['payment']['entity'] ?? null;
if ($p && in_array($ev['event'] ?? '', ['payment.captured', 'order.paid'], true) && !empty($p['order_id'])) {
    complete_payment($p['order_id'], $p['id']);
}
http_response_code(200);
echo 'ok';
