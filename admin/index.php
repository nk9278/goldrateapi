<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';
require __DIR__ . '/_layout.php';
require_admin();
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    $planCode = (input('plan_code', 20) ?: 'free');
    if (plan($planCode)) {
        $exp = $planCode === 'free' ? null : ((preg_match('/^\d{4}-\d{2}-\d{2}$/', input('plan_expires', 10)) ? input('plan_expires', 10) : '') ?: date('Y-m-d', strtotime('+30 days'))) . ' 23:59:59';
        $status = input('status', 10) === 'blocked' ? 'blocked' : 'active';
        $pdo->prepare('UPDATE users SET plan_code = ?, plan_expires = ?, status = ? WHERE id = ?')->execute([$planCode, $exp, $status, $id]);
        flash('success', 'User #' . $id . ' updated.');
    }
    redirect('admin' . (isset($_GET['q']) ? '?q=' . rawurlencode(input('q', 100, 'get')) : ''));
}

$ym = date('Y-m');
$stats = [
    'Users' => (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    'Paid users' => (int)$pdo->query('SELECT COUNT(*) FROM users WHERE plan_code <> "free" AND plan_expires > NOW()')->fetchColumn(),
    'Hits this month' => (int)$pdo->query("SELECT COALESCE(SUM(hits),0) FROM usage_monthly WHERE ym = '$ym'")->fetchColumn(),
    'Revenue this month' => '₹' . inr((int)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE status='paid' AND paid_at >= '" . date('Y-m-01') . "'")->fetchColumn() / 100),
];

$q = trim(input('q', 500, 'get'));
$sql = "SELECT u.*, COALESCE(m.hits,0) AS month_hits FROM users u LEFT JOIN usage_monthly m ON m.user_id = u.id AND m.ym = ?";
$args = [$ym];
if ($q !== '') { $sql .= ' WHERE u.mobile LIKE ? OR u.name LIKE ? OR u.email LIKE ? OR u.company LIKE ?'; $like = "%$q%"; array_push($args, $like, $like, $like, $like); }
$sql .= ' ORDER BY u.id DESC LIMIT 200';
$st = $pdo->prepare($sql); $st->execute($args);
$users = $st->fetchAll();
$plans = all_plans();

admin_open('Overview', 'index');
?>
<h1>Overview</h1>
<div class="grid g4"><?php foreach ($stats as $l => $v): ?><div class="stat"><div class="lbl"><?= e($l) ?></div><div class="val"><?= is_int($v) ? inr($v) : e($v) ?></div></div><?php endforeach; ?></div>

<div class="flex between mt3"><h2 class="mb0" style="font-size:1.4rem">Users</h2>
  <form method="get" class="flex"><input type="text" name="q" value="<?= e($q) ?>" placeholder="Search mobile, name, email" style="width:260px"><button class="btn btn-dark btn-sm">Search</button></form></div>
<div class="table-wrap mt1"><table>
  <thead><tr><th>#</th><th>User</th><th>Joined</th><th class="num">Hits (month)</th><th>Plan / expiry / status</th></tr></thead>
  <tbody>
  <?php foreach ($users as $r): $eff = user_plan($r); ?>
    <tr>
      <td><?= (int)$r['id'] ?></td>
      <td><strong><?= e($r['name'] ?: '—') ?></strong><br><span class="muted">+91 <?= e($r['mobile']) ?><?= $r['email'] ? ' · ' . e($r['email']) : '' ?><?= $r['company'] ? '<br>' . e($r['company']) : '' ?><?= $r['website'] ? '<br><a href="' . e($r['website']) . '" target="_blank" rel="noopener nofollow">' . e($r['website']) . '</a>' : '' ?></span></td>
      <td><?= e(date('j M Y', strtotime($r['created_at']))) ?></td>
      <td class="num"><?= inr($r['month_hits']) ?> / <?= inr($eff['monthly_hits']) ?></td>
      <td>
        <form method="post" class="flex" style="gap:6px"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
          <select name="plan_code" style="width:auto;padding:8px"><?php foreach ($plans as $p): ?><option value="<?= e($p['code']) ?>" <?= $p['code'] === $r['plan_code'] ? 'selected' : '' ?>><?= e($p['name']) ?></option><?php endforeach; ?></select>
          <input type="date" name="plan_expires" value="<?= $r['plan_expires'] ? e(date('Y-m-d', strtotime($r['plan_expires']))) : '' ?>" style="width:auto;padding:8px">
          <select name="status" style="width:auto;padding:8px"><option value="active">Active</option><option value="blocked" <?= $r['status'] === 'blocked' ? 'selected' : '' ?>>Blocked</option></select>
          <button class="btn btn-dark btn-sm">Save</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$users): ?><tr><td colspan="5" class="muted">No users found.</td></tr><?php endif; ?>
  </tbody>
</table></div>
<?php admin_close();
