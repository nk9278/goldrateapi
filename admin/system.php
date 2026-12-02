<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';
require __DIR__ . '/_layout.php';
require_admin();

$checks = [];
$add = function (string $name, bool $ok, string $detail) use (&$checks) { $checks[] = [$name, $ok, $detail]; };

$add('PHP version', version_compare(PHP_VERSION, '8.0', '>='), PHP_VERSION . ' (8.0+ needed)');
$add('cURL extension', function_exists('curl_init'), function_exists('curl_init') ? 'Installed' : 'Missing – enable cURL in hPanel → PHP configuration');
try { db()->query('SELECT 1 FROM plans LIMIT 1'); $add('Database', true, 'Connected, tables found'); }
catch (Throwable $e) { $add('Database', false, 'Error: ' . $e->getMessage()); }
foreach (['storage/cache', 'storage/logs', 'storage/leads'] as $d) {
    $p = ROOT . '/' . $d;
    $add("Folder $d writable", is_dir($p) && is_writable($p), is_dir($p) ? (is_writable($p) ? 'OK' : 'Not writable – set permission 755') : 'Folder missing – create it');
}
$add('Upstream URL', (string)cfg('upstream.url') !== '', (string)cfg('upstream.url'));
$myIp = '';
$ch = curl_init('https://api.ipify.org');
curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 5]);
$myIp = trim((string)curl_exec($ch)); curl_close($ch);
$add('This server\'s outgoing IP', filter_var($myIp, FILTER_VALIDATE_IP) !== false, ($myIp ?: 'Could not detect') . ' – whitelist this IP for both keys in the master API admin panel');
$add('Domain sent to master API', upstream_domain() !== '', upstream_domain() . ' – must match the domain registered for both keys in the master admin panel');

foreach (['spot', 'mcx'] as $t) {
    $key = (string)cfg('upstream.key_' . $t);
    if ($key === '' || str_starts_with($key, 'PUT_')) { $add("Master key ($t)", false, "Missing – fill upstream.key_$t in config.php"); continue; }
    $ch = curl_init((string)cfg('upstream.url'));
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 8, CURLOPT_HTTPHEADER => upstream_headers($key), CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; GoldRateAPI/1.0; +https://goldrateapi.in)']);
    $body = curl_exec($ch); $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE); $err = curl_error($ch); curl_close($ch);
    $j = json_decode((string)$body, true);
    $ok = $code === 200 && !empty($j['success']) && !empty($j['gold_24k']);
    $add("Master API ($t) – key " . substr($key, 0, 6) . '…', $ok, $ok
        ? 'OK · 24K ₹' . inr($j['gold_24k']) . ', silver ₹' . inr($j['silver'] ?? 0)
        : "HTTP $code " . ($err ? "· $err " : '') . '· ' . substr(strip_tags((string)$body), 0, 220));
}
$add('SMS provider', cfg('sms.provider') !== 'log', 'Provider: ' . cfg('sms.provider') . (cfg('sms.provider') === 'log' ? ' – test mode, OTP is NOT sent by SMS' : ''));
$add('Razorpay', razorpay_enabled(), razorpay_enabled() ? 'Keys set' : 'Not set – Upgrade buttons use WhatsApp');
$add('GA4', (string)cfg('analytics.ga4_id', '') !== '', (string)cfg('analytics.ga4_id', '') ?: 'Not set');
$add('Search Console tag', (string)cfg('analytics.gsc_verification', '') !== '', (string)cfg('analytics.gsc_verification', '') !== '' ? 'Set' : 'Not set');
$add('Debug mode off', !cfg('debug'), cfg('debug') ? 'debug is ON – turn it off on the live site' : 'OK');

$log = ROOT . '/storage/logs/upstream.log';
$tail = is_file($log) ? array_slice(file($log, FILE_IGNORE_NEW_LINES) ?: [], -8) : [];

admin_open('System check', 'system');
?>
<h1>System check</h1>
<p class="muted">Live test of the server, database and the master rate API. Refresh to test again.</p>
<div class="table-wrap"><table>
  <thead><tr><th>Check</th><th>Status</th><th>Details</th></tr></thead>
  <tbody><?php foreach ($checks as [$n, $ok, $d]): ?>
    <tr><td><?= e($n) ?></td><td><span class="pill <?= $ok ? 'green' : 'red' ?>"><?= $ok ? 'OK' : 'Problem' ?></span></td><td><?= e($d) ?></td></tr>
  <?php endforeach; ?></tbody>
</table></div>
<h2 class="mt3" style="font-size:1.3rem">Last upstream errors</h2>
<?php if ($tail): ?><div class="code"><pre><?= e(implode("\n", $tail)) ?></pre></div><?php else: ?><p class="muted">No errors logged.</p><?php endif; ?>
<?php admin_close();
