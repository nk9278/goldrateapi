<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$errors = []; $sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    start_session();
    $name = trim(substr((string)($_POST['name'] ?? ''), 0, 100));
    $email = trim((string)($_POST['email'] ?? ''));
    $mobile = trim(substr((string)($_POST['mobile'] ?? ''), 0, 20));
    $msg = trim(substr((string)($_POST['message'] ?? ''), 0, 3000));
    if (!empty($_POST['website_url'])) $errors[] = 'Spam detected.'; // honeypot
    if (mb_strlen($name) < 2) $errors[] = 'Please enter your name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email.';
    if (mb_strlen($msg) < 10) $errors[] = 'Please write a short message (at least 10 characters).';
    if (($_SESSION['contact_at'] ?? 0) > time() - 60) $errors[] = 'Please wait a minute before sending another message.';
    if (!$errors) {
        db()->prepare('INSERT INTO contact_messages (name,email,mobile,message,ip) VALUES (?,?,?,?,?)')->execute([$name, $email, $mobile ?: null, $msg, client_ip()]);
        $_SESSION['contact_at'] = time();
        @mail((string)cfg('support_email'), 'GoldRateAPI contact: ' . $name, "From: $name <$email> $mobile\n\n$msg", 'From: noreply@' . parse_url((string)cfg('site_url'), PHP_URL_HOST));
        $sent = true;
    }
}
page_head([
    'title' => 'Contact & Support | GoldRateAPI',
    'description' => 'Contact GoldRateAPI for API support, custom plans or billing questions. Email, WhatsApp or send us a message.',
    'path' => 'contact', 'nav' => 'contact',
]);
?>
<section class="page-head"><div class="wrap"><div class="crumbs"><a href="/">Home</a> / Contact</div><h1>Contact &amp; support</h1><p>Questions about the API, a custom plan or billing? We usually reply within a few hours on working days.</p></div></section>
<section style="padding-bottom:80px"><div class="wrap grid g2" style="align-items:start;gap:36px">
  <div class="grid" style="gap:18px">
    <div class="card"><div class="icon">✉</div><h3>Email</h3><p><a href="mailto:<?= e(cfg('support_email')) ?>"><?= e(cfg('support_email')) ?></a></p></div>
    <div class="card"><div class="icon">☎</div><h3>WhatsApp</h3><p><a href="https://wa.me/<?= e(cfg('whatsapp')) ?>" target="_blank" rel="noopener"><?= e(cfg('support_phone')) ?></a><br><span class="muted">Mon–Sat, 10 AM – 7 PM IST</span></p></div>
    <div class="card"><div class="icon">📄</div><h3>Documentation</h3><p>Most answers are in the <a href="/docs">API docs</a>.</p></div>
  </div>
  <div class="card">
    <?php if ($sent): ?>
      <div class="alert alert-success">Thank you! Your message has been sent. We will get back to you soon.</div>
    <?php else: ?>
      <?php foreach ($errors as $er): ?><div class="alert alert-error"><?= e($er) ?></div><?php endforeach; ?>
      <form method="post"><?= csrf_field() ?>
        <div style="position:absolute;left:-9999px" aria-hidden="true"><input type="text" name="website_url" tabindex="-1" autocomplete="off"></div>
        <div class="field"><label for="n">Name *</label><input id="n" name="name" type="text" required value="<?= e($_POST['name'] ?? '') ?>"></div>
        <div class="field"><label for="em">Email *</label><input id="em" name="email" type="email" required value="<?= e($_POST['email'] ?? '') ?>"></div>
        <div class="field"><label for="mo">Mobile</label><input id="mo" name="mobile" type="tel" value="<?= e($_POST['mobile'] ?? '') ?>"></div>
        <div class="field"><label for="ms">Message *</label><textarea id="ms" name="message" rows="5" required><?= e($_POST['message'] ?? '') ?></textarea></div>
        <button class="btn btn-gold btn-block">Send message</button>
      </form>
    <?php endif; ?>
  </div>
</div></section>
<?php page_foot();
