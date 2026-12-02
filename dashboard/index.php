<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';

$u = require_login();
$plan = user_plan($u);
$used = month_hits((int)$u['id']);
$limit = (int)$plan['monthly_hits'];
$pct = $limit ? min(100, round($used / $limit * 100, 1)) : 0;

$st = db()->prepare('SELECT * FROM api_keys WHERE user_id = ? AND status = "active" ORDER BY id LIMIT 1');
$st->execute([$u['id']]);
$key = $st->fetch();

// last 14 days
$st = db()->prepare('SELECT day, hits FROM usage_daily WHERE user_id = ? AND day >= CURDATE() - INTERVAL 13 DAY');
$st->execute([$u['id']]);
$byDay = array_column($st->fetchAll(), 'hits', 'day');
$days = [];
for ($i = 13; $i >= 0; $i--) { $d = date('Y-m-d', strtotime("-$i day")); $days[$d] = (int)($byDay[$d] ?? 0); }
$max = max(1, max($days));
$today = $days[date('Y-m-d')];

dash_open($u, 'home', 'Overview');
?>
<div class="flex between">
  <div>
    <h1 class="mb0">Hello<?= $u['name'] ? ', ' . e(explode(' ', $u['name'])[0]) : '' ?> 👋</h1>
    <p class="muted">Here is how your API is doing this month.</p>
  </div>
  <a class="btn btn-gold btn-sm" href="/dashboard/code">Get code for my website</a>
</div>

<?php if (!$u['name'] || !$u['email']): ?>
  <div class="alert alert-info mt1">Please <a href="/dashboard/profile">complete your profile</a> so we can send you invoices and important updates.</div>
<?php endif; ?>
<?php
$st = db()->prepare('SELECT COUNT(*) FROM api_keys WHERE user_id = ? AND status = "active" AND COALESCE(allowed_ips, "") = "" AND COALESCE(allowed_domains, "") = ""');
sec_migrate(); $st->execute([$u['id']]);
if ((int)$st->fetchColumn() > 0): ?>
  <div class="alert alert-error mt1">Your key is not active yet. For security, every key needs a whitelist: <a href="/dashboard/keys">add your server IP or website domain</a>.</div>
<?php endif; ?>
<?php if ($pct >= 80): ?>
  <div class="alert alert-error mt1">You have used <?= $pct ?>% of this month's hits. <a href="/dashboard/billing">Upgrade your plan</a> to avoid interruptions.</div>
<?php endif; ?>

<div class="grid g4 mt2">
  <div class="stat"><div class="lbl">Hits used this month</div><div class="val"><?= inr($used) ?></div>
    <div class="bar <?= $pct >= 80 ? 'warn' : '' ?>"><i style="width:<?= $pct ?>%"></i></div></div>
  <div class="stat"><div class="lbl">Hits remaining</div><div class="val"><?= inr(max(0, $limit - $used)) ?></div><div class="hint">of <?= inr($limit) ?> · resets on 1st</div></div>
  <div class="stat"><div class="lbl">Hits today</div><div class="val"><?= inr($today) ?></div></div>
  <div class="stat"><div class="lbl">Current plan</div><div class="val"><?= e($plan['name']) ?></div>
    <div class="hint"><?= $plan['code'] === 'free' ? '<a href="/dashboard/billing">Upgrade</a>' : 'Valid till ' . e(date('j M Y', strtotime((string)$u['plan_expires']))) ?></div></div>
</div>

<div class="grid g2 mt2" style="align-items:start">
  <div class="card">
    <h3>Your API key</h3>
    <?php if ($key): ?>
      <div class="key-box"><code id="k1"><?= e($key['api_key']) ?></code><button class="btn btn-ghost btn-sm" data-copy="#k1">Copy</button></div>
      <p class="hint">Keep it secret. Lock it to your domains in <a href="/dashboard/keys">API keys</a>.</p>
    <?php else: ?>
      <p>No active key. <a href="/dashboard/keys">Create one</a>.</p>
    <?php endif; ?>
    <h3 class="mt2">Test it now</h3>
    <div class="code"><div class="code-head"><span>cURL</span><button class="copy-btn" data-copy="#t1">Copy</button></div>
<pre id="t1">curl "<?= e(url('api/v1/rates?type=both')) ?>" \
  -H "X-API-Key: <?= e($key['api_key'] ?? 'YOUR_API_KEY') ?>"</pre></div>
  </div>
  <div class="card">
    <h3>Last 14 days</h3>
    <div class="chart" aria-label="Hits per day">
      <?php foreach ($days as $d => $h): ?>
        <div title="<?= e(date('j M', strtotime($d))) ?>: <?= $h ?> hits"><b style="height:<?= round($h / $max * 100) ?>%"></b><?= e(date('j', strtotime($d))) ?></div>
      <?php endforeach; ?>
    </div>
    <p class="hint mt1">Tip: call the API from your server and cache it for 60 seconds to save hits.</p>
  </div>
</div>

<div class="card mt2">
  <h3>Live rates right now</h3>
  <?php rate_board(); ?>
</div>
<?php dash_close();
