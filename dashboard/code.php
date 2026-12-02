<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';

$u = require_login();
$st = db()->prepare('SELECT id, label, api_key FROM api_keys WHERE user_id = ? AND status = "active" ORDER BY id');
$st->execute([$u['id']]);
$keys = $st->fetchAll();

$sel = null;
foreach ($keys as $k) if ((int)$k['id'] === (int)input('key', 10, 'get')) $sel = $k;
$sel = $sel ?? ($keys[0] ?? null);
$type = in_array(input('type', 10, 'get'), ['spot', 'mcx', 'both'], true) ? input('type', 10, 'get') : 'spot';

dash_open($u, 'code', 'Get code');
?>
<h1 class="mb0">Get code</h1>
<p class="muted">Choose a key and rate type – the code below is generated with your key. Copy it into your website or app.</p>

<form method="get" class="card flex" style="align-items:flex-end">
  <div style="flex:1;min-width:200px"><label for="key">API key</label>
    <select id="key" name="key" onchange="this.form.submit()">
      <?php foreach ($keys as $k): ?><option value="<?= (int)$k['id'] ?>" <?= $sel && $k['id'] === $sel['id'] ? 'selected' : '' ?>><?= e($k['label']) ?> (<?= e(substr($k['api_key'], 0, 10)) ?>…)</option><?php endforeach; ?>
    </select></div>
  <div style="flex:1;min-width:200px"><label for="type">Rate type</label>
    <select id="type" name="type" onchange="this.form.submit()">
      <option value="spot" <?= $type === 'spot' ? 'selected' : '' ?>>Bullion Spot Rate</option>
      <option value="mcx" <?= $type === 'mcx' ? 'selected' : '' ?>>MCX Exchange Rate</option>
      <option value="both" <?= $type === 'both' ? 'selected' : '' ?>>Both (1 hit)</option>
    </select></div>
  <noscript><button class="btn btn-dark btn-sm">Update</button></noscript>
</form>

<?php if ($sel): ?>
  <div class="mt2"><?php snippet_box($sel['api_key'], $type, 'gen'); ?></div>
  <div class="alert alert-info mt2">Using the <strong>widget</strong> or <strong>JavaScript</strong> in a browser? Add your website under <a href="/dashboard/keys">Allowed domains</a> first, so nobody else can use your key. For busy websites, use the <strong>PHP</strong> code – it caches the rate and saves hits.</div>
<?php else: ?>
  <p class="mt2">You have no active key. <a href="/dashboard/keys">Create a key</a>.</p>
<?php endif; ?>
<?php dash_close();
