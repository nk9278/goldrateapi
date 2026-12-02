<?php
declare(strict_types=1);
require dirname(__DIR__, 2) . '/includes/bootstrap.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit(json_encode(['success' => false]));
csrf_check();
$u = current_user();
$order = (string)($_POST['razorpay_order_id'] ?? '');
$pay = (string)($_POST['razorpay_payment_id'] ?? '');
$sig = (string)($_POST['razorpay_signature'] ?? '');

$expected = hash_hmac('sha256', $order . '|' . $pay, (string)cfg('razorpay.key_secret'));
if (!$u || $order === '' || !hash_equals($expected, $sig)) {
    log_line('payments.log', "verify failed order=$order");
    flash('error', 'Payment could not be verified. If money was deducted, it will be activated automatically or refunded. Contact support if needed.');
    exit(json_encode(['success' => false]));
}
$st = db()->prepare('SELECT user_id FROM payments WHERE rzp_order_id = ?');
$st->execute([$order]);
if ((int)$st->fetchColumn() !== (int)$u['id']) exit(json_encode(['success' => false]));

$ok = complete_payment($order, $pay);
flash($ok ? 'success' : 'error', $ok ? 'Payment successful. Your plan is now active.' : 'Something went wrong. Please contact support.');
echo json_encode(['success' => $ok]);
