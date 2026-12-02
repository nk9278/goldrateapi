<?php
declare(strict_types=1);
require dirname(__DIR__, 2) . '/includes/bootstrap.php';
header('Content-Type: application/json');

function out(array $a): void { echo json_encode($a); exit; }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') out(['success' => false]);
csrf_check();
$u = current_user();
if (!$u) out(['success' => false, 'message' => 'Please log in again.']);
if (!razorpay_enabled()) out(['success' => false, 'message' => 'Online payment is not active yet.']);

$plan = plan((string)($_POST['plan'] ?? ''));
$cycle = ($_POST['cycle'] ?? 'month') === 'year' ? 'year' : 'month';
if (!$plan || $plan['code'] === 'free' || !$plan['is_active']) out(['success' => false, 'message' => 'Invalid plan.']);

$amount = plan_amount($plan, $cycle) * 100; // paise
$receipt = 'u' . $u['id'] . '_' . time();
$order = rzp_post('orders', [
    'amount' => $amount, 'currency' => 'INR', 'receipt' => $receipt,
    'notes' => ['user_id' => (string)$u['id'], 'plan' => $plan['code'], 'cycle' => $cycle],
]);
if (!$order || empty($order['id'])) out(['success' => false, 'message' => 'Payment could not be started. Please try again.']);

db()->prepare('INSERT INTO payments (user_id, plan_code, cycle, amount, rzp_order_id) VALUES (?,?,?,?,?)')
    ->execute([$u['id'], $plan['code'], $cycle, $amount, $order['id']]);

out([
    'success' => true, 'key' => cfg('razorpay.key_id'), 'order_id' => $order['id'], 'amount' => $amount,
    'description' => $plan['name'] . ' plan – ' . ($cycle === 'year' ? '1 year' : '1 month'),
    'name' => (string)$u['name'], 'email' => (string)$u['email'], 'contact' => '+91' . $u['mobile'],
]);
