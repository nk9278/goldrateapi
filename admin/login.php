<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';
start_session();
if (is_admin()) redirect('admin');
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $_SESSION['admin_fail'] = array_filter($_SESSION['admin_fail'] ?? [], fn($t) => $t > time() - 900);
    if (count($_SESSION['admin_fail']) >= 5) {
        $error = 'Too many attempts. Try again in 15 minutes.';
    } else {
        $okUser = hash_equals((string)cfg('admin.username'), input('username'));
        $hash = (string)cfg('admin.password_hash');
        if ($okUser && $hash !== '' && password_verify(input('password'), $hash)) {
            session_regenerate_id(true);
            $_SESSION['is_admin'] = 1;
            $_SESSION['admin_seen'] = time();
            unset($_SESSION['admin_fail']);
            redirect('admin');
        }
        $_SESSION['admin_fail'][] = time();
        usleep(600000);
        $error = 'Wrong username or password.';
    }
}
page_head(['title' => 'Admin login', 'path' => 'admin/login', 'noindex' => true]);
?>
<section class="section"><div class="wrap"><div class="form-card">
  <h1 style="font-size:1.6rem">Admin login</h1>
  <?= flashes() ?>
  <?php if ((string)cfg('admin.password_hash') === ''): ?><div class="alert alert-info">Admin is disabled until <code>admin.password_hash</code> is set in config.php.</div><?php endif; ?>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <form method="post"><?= csrf_field() ?>
    <div class="field"><label for="u">Username</label><input id="u" name="username" type="text" required autocomplete="username"></div>
    <div class="field"><label for="p">Password</label><input id="p" name="password" type="password" required autocomplete="current-password"></div>
    <button class="btn btn-gold btn-block">Log in</button>
  </form>
</div></div></section>
<?php page_foot();
