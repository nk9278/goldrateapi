<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';

$u = require_login();
$plan = user_plan($u);
$pdo = db();

function own_key(PDO $pdo, int $uid, $id): ?array
{
    $st = $pdo->prepare('SELECT * FROM api_keys WHERE id = ? AND user_id = ? AND status = "active"');
    $st->execute([(int)$id, $uid]);
    return $st->fetch() ?: null;
}

function clean_domains(string $raw): string
{
    $out = [];
    foreach (preg_split('/[\s,]+/', strtolower($raw)) as $d) {
        $d = preg_replace('~^https?://~', '', trim($d));
        $d = preg_replace('~[/:].*$~', '', $d);
        $d = preg_replace('/^www\./', '', $d);
        if ($d !== '' && preg_match('/^([a-z0-9-]+\.)+[a-z]{2,}$|^localhost$/', $d)) $out[$d] = true;
    }
    return implode(',', array_slice(array_keys($out), 0, 10));
}

$st = $pdo->prepare('SELECT COUNT(*) FROM api_keys WHERE user_id = ? AND status = "active"');
$st->execute([$u['id']]);
$activeCount = (int)$st->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $a = $_POST['action'] ?? '';
    if ($a === 'create') {
        if ($activeCount >= (int)$plan['max_keys']) {
            flash('error', "Your {$plan['name']} plan allows {$plan['max_keys']} active key(s). Upgrade to add more.");
        } else {
            $label = trim(substr((string)($_POST['label'] ?? ''), 0, 60)) ?: 'Key ' . ($activeCount + 1);
            create_key_for((int)$u['id'], $label);
            flash('success', 'New API key created.');
        }
    } elseif ($k = own_key($pdo, (int)$u['id'], $_POST['id'] ?? 0)) {
        if ($a === 'domains') {
            $pdo->prepare('UPDATE api_keys SET allowed_domains = ? WHERE id = ?')->execute([clean_domains((string)($_POST['domains'] ?? '')) ?: null, $k['id']]);
            flash('success', 'Allowed domains saved.');
        } elseif ($a === 'regenerate') {
            $pdo->prepare('UPDATE api_keys SET api_key = ? WHERE id = ?')->execute([new_api_key(), $k['id']]);
            flash('success', 'Key regenerated. The old key stopped working – update it in your website.');
        } elseif ($a === 'revoke') {
            if ($activeCount <= 1) {
                flash('error', 'You need at least one active key. Regenerate it instead.');
            } else {
                $pdo->prepare('UPDATE api_keys SET status = "revoked" WHERE id = ?')->execute([$k['id']]);
                flash('success', 'Key revoked.');
            }
        }
    }
    redirect('dashboard/keys');
}

$st = $pdo->prepare('SELECT * FROM api_keys WHERE user_id = ? AND status = "active" ORDER BY id');
$st->execute([$u['id']]);
$keys = $st->fetchAll();

dash_open($u, 'keys', 'API keys');
?>
<div class="flex between">
  <div><h1 class="mb0">API keys</h1><p class="muted"><?= count($keys) ?> of <?= (int)$plan['max_keys'] ?> keys used on the <?= e($plan['name']) ?> plan. All keys share your monthly hits.</p></div>
  <?php if (count($keys) < (int)$plan['max_keys']): ?>
    <form method="post" class="flex"><?= csrf_field() ?><input type="hidden" name="action" value="create">
      <input type="text" name="label" placeholder="Key name, e.g. Mobile app" maxlength="60" style="width:220px">
      <button class="btn btn-gold btn-sm" type="submit">Create key</button></form>
  <?php endif; ?>
</div>

<?php foreach ($keys as $k): ?>
  <div class="card mt2">
    <div class="flex between">
      <h3 class="mb0"><?= e($k['label']) ?></h3>
      <span class="muted" style="font-size:13px">Created <?= e(date('j M Y', strtotime($k['created_at']))) ?> · Last used <?= $k['last_used'] ? e(date('j M, h:i A', strtotime($k['last_used']))) : 'never' ?></span>
    </div>
    <div class="key-box mt1"><code id="key<?= (int)$k['id'] ?>"><?= e($k['api_key']) ?></code><button class="btn btn-ghost btn-sm" data-copy="#key<?= (int)$k['id'] ?>">Copy</button></div>

    <form method="post" class="mt2"><?= csrf_field() ?><input type="hidden" name="action" value="domains"><input type="hidden" name="id" value="<?= (int)$k['id'] ?>">
      <label for="d<?= (int)$k['id'] ?>">Allowed domains <span class="muted" style="font-weight:400">(for browser / widget use)</span></label>
      <div class="flex"><input id="d<?= (int)$k['id'] ?>" type="text" name="domains" value="<?= e(str_replace(',', ', ', (string)$k['allowed_domains'])) ?>" placeholder="mysite.com, shop.mysite.com" style="flex:1;min-width:220px">
      <button class="btn btn-dark btn-sm" type="submit">Save</button></div>
      <p class="hint"><?= $k['allowed_domains'] ? 'Browser calls work only from these domains (and their sub-domains). Server calls are not affected.' : 'Empty = browser calls from any website are allowed. Add your domain before using the widget.' ?></p>
    </form>

    <div class="row-actions mt1">
      <form method="post" onsubmit="return confirm('Regenerate this key? The current key will stop working immediately.')"><?= csrf_field() ?><input type="hidden" name="action" value="regenerate"><input type="hidden" name="id" value="<?= (int)$k['id'] ?>"><button class="btn btn-ghost btn-sm" type="submit">Regenerate</button></form>
      <?php if (count($keys) > 1): ?>
        <form method="post" onsubmit="return confirm('Revoke this key permanently?')"><?= csrf_field() ?><input type="hidden" name="action" value="revoke"><input type="hidden" name="id" value="<?= (int)$k['id'] ?>"><button class="btn btn-danger btn-sm" type="submit">Revoke</button></form>
      <?php endif; ?>
    </div>
  </div>
<?php endforeach; ?>
<?php dash_close();
