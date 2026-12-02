<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';
require __DIR__ . '/_layout.php';
require_admin();
$rows = db()->query('SELECT p.*, u.mobile, u.name FROM payments p JOIN users u ON u.id = p.user_id ORDER BY p.id DESC LIMIT 300')->fetchAll();
admin_open('Payments', 'payments');
?>
<h1>Payments</h1>
<div class="table-wrap"><table>
  <thead><tr><th>Date</th><th>User</th><th>Plan</th><th class="num">Amount</th><th>Status</th><th>Razorpay</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $p): ?>
    <tr><td><?= e(date('j M Y, h:i A', strtotime($p['created_at']))) ?></td>
      <td><?= e($p['name'] ?: '—') ?><br><span class="muted">+91 <?= e($p['mobile']) ?></span></td>
      <td><?= e(ucfirst($p['plan_code'])) ?> · <?= $p['cycle'] === 'year' ? 'Yearly' : 'Monthly' ?></td>
      <td class="num">₹<?= inr($p['amount'] / 100) ?></td>
      <td><span class="pill <?= $p['status'] === 'paid' ? 'green' : ($p['status'] === 'failed' ? 'red' : '') ?>"><?= e($p['status']) ?></span></td>
      <td><code><?= e($p['rzp_payment_id'] ?: $p['rzp_order_id']) ?></code></td></tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="6" class="muted">No payments yet.</td></tr><?php endif; ?>
  </tbody>
</table></div>
<?php admin_close();
