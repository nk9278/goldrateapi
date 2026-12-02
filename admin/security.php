<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';
require __DIR__ . '/_layout.php';
require_admin();
sec_migrate();
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $ip = input('ip', 45);
    if (filter_var($ip, FILTER_VALIDATE_IP)) {
        if (input('action', 10) === 'unblock') {
            $pdo->prepare('DELETE FROM ip_blocks WHERE ip = ?')->execute([$ip]);
            $pdo->prepare('DELETE FROM ip_watch WHERE ip = ?')->execute([$ip]);
            log_line('security.log', "UNBLOCK $ip by admin");
            flash('success', "$ip unblocked.");
        } elseif (input('action', 10) === 'block') {
            sec_block($ip, 'Manual block: ' . (input('reason', 150) ?: 'by admin'), '', false);
            flash('success', "$ip blocked permanently.");
        }
    } else {
        flash('error', 'Please enter a valid IP address.');
    }
    redirect('admin/security');
}

$blocks = $pdo->query('SELECT * FROM ip_blocks ORDER BY created_at DESC LIMIT 500')->fetchAll();
$watch = $pdo->query('SELECT * FROM ip_watch WHERE last_seen > UNIX_TIMESTAMP() - 3600 ORDER BY (last_seen - streak_start) DESC LIMIT 50')->fetchAll();
$wm = (int)cfg('security.watch_minutes', 45);

admin_open('Security', 'security');
?>
<h1>Security – auto-block</h1>
<p class="muted">Any IP that keeps taking rates from the website continuously for <strong><?= $wm ?> minutes</strong> (at least <?= (int)round((float)cfg('security.min_active_ratio', 0.6) * 100) ?>% of minutes active) is blocked permanently. Automated browsers are blocked after <?= (int)cfg('security.bot_minutes', 10) ?> minutes; <?= (int)cfg('security.copy_limit', 40) ?> rate copies or <?= (int)cfg('security.print_limit', 25) ?> print-screens in one streak also block. Logged-in customers, admins, verified search engines and <code>security.never_block_ips</code> are never blocked. API customers use keys + whitelist and are not affected.</p>

<div class="grid g3 mt2">
  <div class="stat"><div class="lbl">Blocked IPs</div><div class="val"><?= count($blocks) ?></div></div>
  <div class="stat"><div class="lbl">IPs watched (last hour)</div><div class="val"><?= count($watch) ?></div></div>
  <div class="stat"><div class="lbl">Block after</div><div class="val"><?= $wm ?> min</div></div>
</div>

<h2 class="mt3" style="font-size:1.3rem">Watching now (last hour)</h2>
<div class="table-wrap"><table>
  <thead><tr><th>IP</th><th class="num">Streak</th><th class="num">Active min</th><th class="num">Events</th><th class="num">Copies / PrtSc</th><th>Bot</th><th>Browser / last page</th><th>Action</th></tr></thead>
  <tbody>
  <?php foreach ($watch as $w): $dur = max(1, intdiv((int)$w['last_seen'] - (int)$w['streak_start'], 60)); ?>
    <tr><td><code><?= e($w['ip']) ?></code></td><td class="num"><?= $dur ?> min</td><td class="num"><?= (int)$w['active_minutes'] ?></td><td class="num"><?= (int)$w['events'] ?></td>
      <td class="num"><?= (int)$w['copies'] ?> / <?= (int)$w['prints'] ?></td><td><?= $w['bot'] ? '<span class="pill red">yes</span>' : '–' ?></td>
      <td style="font-size:13px"><?= e(mb_substr((string)$w['ua'], 0, 70)) ?><br><span class="muted"><?= e($w['last_path']) ?></span></td>
      <td><?php if (!ip_is_blocked($w['ip'])): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="block"><input type="hidden" name="ip" value="<?= e($w['ip']) ?>"><button class="btn btn-danger btn-sm">Block</button></form><?php else: ?><span class="pill red">blocked</span><?php endif; ?></td></tr>
  <?php endforeach; ?>
  <?php if (!$watch): ?><tr><td colspan="8" class="muted">Nobody is taking rates right now.</td></tr><?php endif; ?>
  </tbody>
</table></div>

<h2 class="mt3" style="font-size:1.3rem">Blocked IPs</h2>
<form method="post" class="flex card"><?= csrf_field() ?><input type="hidden" name="action" value="block">
  <input type="text" name="ip" placeholder="IP address" style="width:200px" required>
  <input type="text" name="reason" placeholder="Reason (optional)" style="flex:1;min-width:180px">
  <button class="btn btn-dark btn-sm">Block permanently</button></form>
<div class="table-wrap mt1"><table>
  <thead><tr><th>IP</th><th>Reason</th><th>Type</th><th>Blocked on</th><th>Action</th></tr></thead>
  <tbody>
  <?php foreach ($blocks as $b): ?>
    <tr><td><code><?= e($b['ip']) ?></code><br><span class="muted" style="font-size:12px">code <?= e(substr(hash('sha256', $b['ip']), 0, 10)) ?></span></td>
      <td><?= e($b['reason']) ?><br><span class="muted" style="font-size:12px"><?= e(mb_substr((string)$b['ua'], 0, 80)) ?></span></td>
      <td><?= $b['auto'] ? 'Automatic' : 'Manual' ?></td><td><?= e(date('j M Y, h:i A', strtotime($b['created_at']))) ?></td>
      <td><form method="post" onsubmit="return confirm('Unblock this IP?')"><?= csrf_field() ?><input type="hidden" name="action" value="unblock"><input type="hidden" name="ip" value="<?= e($b['ip']) ?>"><button class="btn btn-ghost btn-sm">Unblock</button></form></td></tr>
  <?php endforeach; ?>
  <?php if (!$blocks): ?><tr><td colspan="5" class="muted">No blocked IPs.</td></tr><?php endif; ?>
  </tbody>
</table></div>
<p class="hint">The blocked page shows the visitor a short code. If someone emails you a code, match it in the table above.</p>
<?php admin_close();
