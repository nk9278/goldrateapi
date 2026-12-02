<?php
declare(strict_types=1);

function razorpay_enabled(): bool
{
    return cfg('razorpay.key_id') !== '' && cfg('razorpay.key_secret') !== '' && cfg('razorpay.key_id') !== null;
}

function plan_amount(array $plan, string $cycle): int
{
    return (int)($cycle === 'year' ? $plan['price_year'] : $plan['price_month']);
}

/** POST to Razorpay REST API. */
function rzp_post(string $path, array $body): ?array
{
    $ch = curl_init('https://api.razorpay.com/v1/' . ltrim($path, '/'));
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true, CURLOPT_POST => true, CURLOPT_TIMEOUT => 15,
        CURLOPT_USERPWD => cfg('razorpay.key_id') . ':' . cfg('razorpay.key_secret'),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_POSTFIELDS => json_encode($body),
    ]);
    $res = curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    $d = json_decode((string)$res, true);
    if ($code >= 300 || !is_array($d)) { log_line('payments.log', "rzp $path http=$code " . substr((string)$res, 0, 300)); return null; }
    return $d;
}

/**
 * Marks a payment as paid and activates the plan. Safe to call twice (webhook + browser).
 */
function complete_payment(string $orderId, string $paymentId): bool
{
    $pdo = db();
    $pdo->beginTransaction();
    $st = $pdo->prepare('SELECT * FROM payments WHERE rzp_order_id = ? FOR UPDATE');
    $st->execute([$orderId]);
    $p = $st->fetch();
    if (!$p) { $pdo->rollBack(); return false; }
    if ($p['status'] === 'paid') { $pdo->commit(); return true; }

    $st = $pdo->prepare('SELECT * FROM users WHERE id = ? FOR UPDATE');
    $st->execute([$p['user_id']]);
    $u = $st->fetch();

    $days = $p['cycle'] === 'year' ? 365 : 30;
    // Same plan still running -> extend from its end date. Otherwise start today.
    $start = time();
    if ($u['plan_code'] === $p['plan_code'] && $u['plan_expires'] && strtotime($u['plan_expires']) > time()) {
        $start = strtotime($u['plan_expires']);
    }
    $expires = date('Y-m-d H:i:s', $start + $days * 86400);

    $pdo->prepare('UPDATE payments SET status = "paid", rzp_payment_id = ?, paid_at = NOW() WHERE id = ?')->execute([$paymentId, $p['id']]);
    $pdo->prepare('UPDATE users SET plan_code = ?, plan_expires = ? WHERE id = ?')->execute([$p['plan_code'], $expires, $p['user_id']]);
    $pdo->commit();
    log_line('payments.log', "paid order=$orderId user={$p['user_id']} plan={$p['plan_code']} till=$expires");
    return true;
}
