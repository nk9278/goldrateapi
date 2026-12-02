<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';

$u = require_login();
$cur = user_plan($u);
$want = (string)($_GET['plan'] ?? '');
$rzp = razorpay_enabled();

$st = db()->prepare('SELECT * FROM payments WHERE user_id = ? AND status = "paid" ORDER BY id DESC LIMIT 50');
$st->execute([$u['id']]);
$payments = $st->fetchAll();

dash_open($u, 'billing', 'Plan & billing');
?>
<h1 class="mb0">Plan &amp; billing</h1>
<p class="muted">You are on the <strong><?= e($cur['name']) ?></strong> plan<?= $cur['code'] !== 'free' ? ', valid till ' . e(date('j M Y', strtotime((string)$u['plan_expires']))) : '' ?>. Plans are prepaid – no auto-renewal. When a plan ends, your account moves back to Free.</p>

<div class="center mt1">
  <div class="billing-toggle" role="group" aria-label="Billing cycle">
    <button type="button" class="on" data-billing="month">Monthly</button>
    <button type="button" data-billing="year">Yearly <small>2 months free</small></button>
  </div>
</div>

<div class="plans">
<?php foreach (all_plans() as $p): if ($p['code'] === 'free') continue;
  $m = '₹' . inr($p['price_month']) . '<small>/month</small>';
  $y = '₹' . inr($p['price_year']) . '<small>/year</small>';
?>
  <div class="plan <?= $p['code'] === $want || (!$want && $p['is_featured']) ? 'featured' : '' ?>">
    <?php if ($p['code'] === $cur['code']): ?><span class="badge">Current plan</span><?php endif; ?>
    <h3><?= e($p['name']) ?></h3>
    <div class="price" data-price-month="<?= e($m) ?>" data-price-year="<?= e($y) ?>"><?= $m ?></div>
    <div class="hits"><?= inr($p['monthly_hits']) ?> hits / month</div>
    <ul><li><?= (int)$p['per_minute'] ?> requests / minute</li><li><?= (int)$p['max_keys'] ?> API keys</li></ul>
    <?php if ($rzp): ?>
      <form class="pay-form" data-plan="<?= e($p['code']) ?>">
        <input type="hidden" name="cycle" value="month" data-cycle-input>
        <button class="btn <?= $p['is_featured'] ? 'btn-gold' : 'btn-dark' ?> btn-block" type="submit"><?= $p['code'] === $cur['code'] ? 'Extend' : 'Upgrade' ?> to <?= e($p['name']) ?></button>
      </form>
    <?php else: ?>
      <a class="btn <?= $p['is_featured'] ? 'btn-gold' : 'btn-dark' ?> btn-block" target="_blank" rel="noopener"
         href="https://wa.me/<?= e(cfg('whatsapp')) ?>?text=<?= rawurlencode("Hi, I want to upgrade to the {$p['name']} plan on GoldRateAPI. My registered mobile: {$u['mobile']}") ?>">Upgrade to <?= e($p['name']) ?></a>
    <?php endif; ?>
  </div>
<?php endforeach; ?>
</div>
<?php if (!$rzp): ?><p class="hint center mt1">Online payment is being activated. Until then, tap Upgrade to complete your upgrade on WhatsApp.</p><?php endif; ?>

<h2 class="mt3" style="font-size:1.4rem">Payment history</h2>
<?php if ($payments): ?>
  <div class="table-wrap"><table>
    <thead><tr><th>Date</th><th>Plan</th><th>Cycle</th><th class="num">Amount</th><th>Payment ID</th></tr></thead>
    <tbody><?php foreach ($payments as $p): ?>
      <tr><td><?= e(date('j M Y', strtotime((string)$p['paid_at']))) ?></td><td><?= e(ucfirst($p['plan_code'])) ?></td><td><?= $p['cycle'] === 'year' ? 'Yearly' : 'Monthly' ?></td>
        <td class="num">₹<?= inr($p['amount'] / 100) ?></td><td><code><?= e($p['rzp_payment_id']) ?></code></td></tr>
    <?php endforeach; ?></tbody>
  </table></div>
<?php else: ?>
  <p class="muted">No payments yet.</p>
<?php endif; ?>

<?php if ($rzp): ?>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.querySelectorAll('.pay-form').forEach(function (f) {
  f.addEventListener('submit', function (ev) {
    ev.preventDefault();
    var btn = f.querySelector('button'); btn.disabled = true;
    var body = new FormData(); body.append('plan', f.dataset.plan); body.append('cycle', f.querySelector('[name=cycle]').value); body.append('csrf', <?= json_encode(csrf_token()) ?>);
    fetch('/api/pay/create.php', { method: 'POST', body: body, credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (o) {
      if (!o.success) { alert(o.message || 'Could not start payment.'); btn.disabled = false; return; }
      var rz = new Razorpay({
        key: o.key, amount: o.amount, currency: 'INR', order_id: o.order_id, name: 'GoldRateAPI', description: o.description,
        prefill: { name: o.name, email: o.email, contact: o.contact }, theme: { color: '#b8862b' },
        handler: function (resp) {
          var v = new FormData(); Object.keys(resp).forEach(function (k) { v.append(k, resp[k]); }); v.append('csrf', <?= json_encode(csrf_token()) ?>);
          fetch('/api/pay/verify.php', { method: 'POST', body: v, credentials: 'same-origin' }).then(function (r) { return r.json(); })
            .then(function (j) { location.href = '/dashboard/billing?' + (j.success ? 'paid=1' : 'failed=1'); });
        },
        modal: { ondismiss: function () { btn.disabled = false; } }
      });
      rz.open();
    }).catch(function () { btn.disabled = false; });
  });
});
</script>
<?php endif; ?>
<?php dash_close();
