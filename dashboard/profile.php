<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';

$u = require_login();
$next = (string)($_GET['next'] ?? $_POST['next'] ?? '');
if (!preg_match('~^/[a-z0-9/_\-?=&.]*$~i', $next) || str_starts_with($next, '//')) $next = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim(substr((string)($_POST['name'] ?? ''), 0, 100));
    $email = trim(strtolower((string)($_POST['email'] ?? '')));
    $company = trim(substr((string)($_POST['company'] ?? ''), 0, 150));
    $website = trim(substr((string)($_POST['website'] ?? ''), 0, 200));
    if (mb_strlen($name) < 2) $errors[] = 'Please enter your name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if ($website !== '' && !preg_match('~^https?://~i', $website)) $website = 'https://' . $website;
    if ($website !== '' && !filter_var($website, FILTER_VALIDATE_URL)) $errors[] = 'Please enter a valid website address.';
    if (!$errors) {
        db()->prepare('UPDATE users SET name = ?, email = ?, company = ?, website = ? WHERE id = ?')
            ->execute([$name, $email, $company ?: null, $website ?: null, $u['id']]);
        flash('success', 'Profile saved.');
        redirect($next ?: 'dashboard');
    }
    $u = array_merge($u, compact('name', 'email', 'company', 'website'));
}

dash_open($u, 'profile', 'Profile');
?>
<h1 class="mb0"><?= !empty($_GET['welcome']) ? 'One last step' : 'Profile' ?></h1>
<p class="muted"><?= !empty($_GET['welcome']) ? 'Tell us a little about you. Your free API key is already active.' : 'Your account details. Used on invoices and for important updates.' ?></p>
<?php foreach ($errors as $er): ?><div class="alert alert-error"><?= e($er) ?></div><?php endforeach; ?>
<form method="post" class="card" style="max-width:620px">
  <?= csrf_field() ?><input type="hidden" name="next" value="<?= e($next) ?>">
  <div class="field"><label>Mobile number</label><input type="text" value="+91 <?= e($u['mobile']) ?>" disabled></div>
  <div class="field"><label for="name">Full name *</label><input id="name" name="name" type="text" required value="<?= e($u['name']) ?>"></div>
  <div class="field"><label for="email">Email *</label><input id="email" name="email" type="email" required value="<?= e($u['email']) ?>"></div>
  <div class="field"><label for="company">Business / company name</label><input id="company" name="company" type="text" value="<?= e($u['company']) ?>"></div>
  <div class="field"><label for="website">Website</label><input id="website" name="website" type="url" placeholder="https://" value="<?= e($u['website']) ?>"></div>
  <button class="btn btn-gold" type="submit">Save &amp; continue</button>
</form>
<?php dash_close();
