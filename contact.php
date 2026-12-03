<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

const PERSONAS = ['Jewellery shop', 'Jewellery brand / chain', 'Web developer / agency', 'App / fintech company', 'Bullion dealer', 'Other'];
const PLAN_INTEREST = ['Free plan / just testing', 'Basic (₹299)', 'Pro (₹799)', 'Business (₹1,999)', 'Custom / more than 2 lakh hits', 'Need a website or app built'];
const TIMELINES = ['This week', 'This month', 'In 1–3 months', 'Just exploring'];

start_session();
$errors = []; $sent = null;
$from = safe_next(input('from', 200, 'get') ?: input('from', 200));
if ($from === '' && !empty($_SERVER['HTTP_REFERER'])) {
    $ref = parse_url((string)$_SERVER['HTTP_REFERER']);
    if (($ref['host'] ?? '') === ($_SERVER['HTTP_HOST'] ?? '')) $from = safe_next((string)($ref['path'] ?? ''));
}

/** Simple per-IP rate limit: max 3 submissions per 10 minutes. Old files are cleaned up. */
function lead_rate_ok(): bool
{
    $dir = ROOT . '/storage/leads/rate';
    if (!is_dir($dir)) @mkdir($dir, 0755, true);
    if (random_int(1, 20) === 1) foreach (glob("$dir/*.json") ?: [] as $f) if (filemtime($f) < time() - 3600) @unlink($f);
    $f = $dir . '/' . hash('sha256', client_ip()) . '.json';
    $hits = is_file($f) ? array_filter((array)json_decode((string)file_get_contents($f), true), fn($t) => $t > time() - 600) : [];
    if (count($hits) >= 3) return false;
    $hits[] = time();
    @file_put_contents($f, json_encode(array_values($hits)), LOCK_EX);
    return true;
}

function page_cluster(string $path): string
{
    $map = ['/blog/' => 'guides', '/for/jewellers' => 'jewellery-website', '/gold-rate-widget' => 'jewellery-website', '/integrations' => 'integrations',
        '/pricing' => 'gold-rate-api', '/docs' => 'gold-rate-api', '/mcx' => 'rates-explained', '/bullion' => 'rates-explained',
        '/live-gold-rate' => 'live-rates', '/silver' => 'silver-platinum', '/tools/' => 'pricing-gst', '/for/developers' => 'gold-rate-api'];
    foreach ($map as $k => $c) if (str_starts_with($path, $k)) return $c;
    return $path === '/' ? 'gold-rate-api' : 'other';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $f = [
        'name' => input('name', 100), 'email' => strtolower(input('email', 150)), 'phone' => preg_replace('/[^\d+]/', '', input('phone', 20)),
        'business' => input('business', 60), 'plan' => input('plan', 60), 'timeline' => input('timeline', 40),
        'city' => input('city', 80), 'message' => input('message', 3000),
    ];
    if (input('website_url', 100) !== '') $errors[] = 'Spam detected.';           // honeypot
    if (mb_strlen($f['name']) < 2) $errors[] = 'Please enter your name.';
    if (strlen(preg_replace('/\D/', '', $f['phone'])) < 10) $errors[] = 'Please enter a valid phone number (10 digits or more).';
    if ($f['email'] !== '' && !filter_var($f['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email or leave it empty.';
    if (!in_array($f['business'], PERSONAS, true)) $errors[] = 'Please choose your business type.';
    if (!in_array($f['plan'], PLAN_INTEREST, true)) $f['plan'] = '';
    if (!in_array($f['timeline'], TIMELINES, true)) $f['timeline'] = '';
    if (input('consent', 5) !== '1') $errors[] = 'Please allow us to contact you about your request.';
    if (!$errors && !lead_rate_ok()) $errors[] = 'Too many messages from your connection. Please try again in a few minutes.';

    if (!$errors) {
        $score = 'cold';
        $paid = $f['plan'] !== '' && !str_starts_with($f['plan'], 'Free');
        $soon = in_array($f['timeline'], ['This week', 'This month'], true);
        if ($paid && $soon) $score = 'hot'; elseif ($paid || $soon) $score = 'warm';
        $cluster = page_cluster($from ?: '/contact');

        $full = $f['message'] . "\n\n---\nPhone: {$f['phone']}\nBusiness: {$f['business']}\nInterest: {$f['plan']}\nTimeline: {$f['timeline']}\nCity: {$f['city']}\nSource page: " . ($from ?: '-') . "\nCluster: $cluster\nScore: $score";
        db()->prepare('INSERT INTO contact_messages (name,email,mobile,message,ip) VALUES (?,?,?,?,?)')
            ->execute([$f['name'], $f['email'] ?: '-', $f['phone'], $full, client_ip()]);

        // Protected CSV (storage/ is blocked from the web)
        $csv = ROOT . '/storage/leads/leads.csv';
        $new = !is_file($csv);
        if ($fh = @fopen($csv, 'a')) {
            flock($fh, LOCK_EX);
            if ($new) fputcsv($fh, ['date', 'name', 'phone', 'email', 'business', 'interest', 'timeline', 'city', 'message', 'source_page', 'cluster', 'score']);
            $row = [date('Y-m-d H:i:s'), $f['name'], $f['phone'], $f['email'], $f['business'], $f['plan'], $f['timeline'], $f['city'], $f['message'], $from, $cluster, $score];
            fputcsv($fh, array_map(fn($v) => preg_match('/^[=+\-@\t\r]/', (string)$v) ? "'" . $v : $v, $row)); // CSV-injection safe
            flock($fh, LOCK_UN); fclose($fh);
        }
        @mail((string)cfg('support_email'), "GoldRateAPI lead ($score): {$f['name']}", $full . "\nEmail: {$f['email']}", 'From: noreply@' . parse_url((string)cfg('site_url'), PHP_URL_HOST));

        $wa = "Hi, I'm {$f['name']} ({$f['business']}" . ($f['city'] ? ", {$f['city']}" : '') . ").\nInterested in: " . ($f['plan'] ?: 'GoldRateAPI') . "\nTimeline: " . ($f['timeline'] ?: '-') . "\nPhone: {$f['phone']}\n" . ($f['message'] ? "Message: {$f['message']}" : '');
        $sent = 'https://wa.me/' . cfg('whatsapp') . '?text=' . rawurlencode($wa);
    }
}

$crumbs = [['Contact', 'contact']];
page_head([
    'title' => 'Contact GoldRateAPI – Support, Custom Plans & Sales',
    'description' => 'Contact GoldRateAPI for API support, custom plans or a jewellery website with live rates. Reply on WhatsApp or email, usually within a few working hours.',
    'path' => 'contact', 'nav' => 'contact', 'crumbs' => $crumbs, 'page_type' => 'ContactPage',
]);
?>
<section class="page-head"><div class="wrap"><?= crumbs_html($crumbs) ?><h1>Contact <span class="hl">GoldRateAPI</span></h1><p>Questions about the API, a custom plan or a jewellery website with live rates? We usually reply within a few hours on working days.</p></div></section>
<section style="padding-bottom:80px"><div class="wrap grid g2" style="align-items:start;gap:36px">
  <div class="grid pastel" style="gap:18px">
    <div class="card"><div class="icon">☎</div><h2 style="font-size:1.15rem">WhatsApp &amp; phone</h2><p><a href="https://wa.me/<?= e(cfg('whatsapp')) ?>" target="_blank" rel="noopener"><?= e(cfg('support_phone')) ?></a><br><span class="muted">Mon–Sat, 10 AM – 7 PM IST</span></p></div>
    <div class="card"><div class="icon">✉</div><h2 style="font-size:1.15rem">Email</h2><p><a href="mailto:<?= e(cfg('support_email')) ?>"><?= e(cfg('support_email')) ?></a></p></div>
    <div class="card"><div class="icon">📄</div><h2 style="font-size:1.15rem">Self-help</h2><p>Most answers are in the <a href="/docs">API docs</a>, the <a href="/pricing">pricing FAQ</a> and our <a href="/blog">guides</a>.</p></div>
  </div>
  <div class="card">
    <?php if ($sent): ?>
      <div class="alert alert-success">Thank you! Your message has been received. We will get back to you soon.</div>
      <p>Want a faster reply? Send the same details on WhatsApp:</p>
      <a class="btn btn-gold btn-block" id="wa-go" href="<?= e($sent) ?>" target="_blank" rel="noopener" data-ev="whatsapp_click" data-ev-label="lead_submit">Continue on WhatsApp</a>
      <script>window.addEventListener('load',function(){if(window.graTrack)window.graTrack('generate_lead','contact_form');try{window.open(document.getElementById('wa-go').href,'_blank','noopener');}catch(e){}});</script>
    <?php else: ?>
      <?php foreach ($errors as $er): ?><div class="alert alert-error"><?= e($er) ?></div><?php endforeach; ?>
      <form method="post" novalidate><?= csrf_field() ?>
        <input type="hidden" name="from" value="<?= e($from) ?>">
        <div style="position:absolute;left:-9999px" aria-hidden="true"><label for="hp">Website</label><input id="hp" type="text" name="website_url" tabindex="-1" autocomplete="off"></div>
        <div class="grid g2" style="gap:0 14px">
          <div class="field"><label for="n">Name *</label><input id="n" name="name" type="text" required autocomplete="name" value="<?= e(input('name', 100)) ?>"></div>
          <div class="field"><label for="ph">Phone / WhatsApp *</label><input id="ph" name="phone" type="tel" required autocomplete="tel" inputmode="tel" value="<?= e(input('phone', 20)) ?>"></div>
          <div class="field"><label for="em">Email</label><input id="em" name="email" type="email" autocomplete="email" value="<?= e(input('email', 150)) ?>"></div>
          <div class="field"><label for="ct">City</label><input id="ct" name="city" type="text" autocomplete="address-level2" value="<?= e(input('city', 80)) ?>"></div>
        </div>
        <div class="field"><label for="bt">Business type *</label><select id="bt" name="business" required><option value="">Choose…</option><?php foreach (PERSONAS as $o): ?><option <?= input('business', 60) === $o ? 'selected' : '' ?>><?= e($o) ?></option><?php endforeach; ?></select></div>
        <div class="grid g2" style="gap:0 14px">
          <div class="field"><label for="pl">Interested in</label><select id="pl" name="plan"><option value="">Choose…</option><?php foreach (PLAN_INTEREST as $o): ?><option <?= input('plan', 60) === $o ? 'selected' : '' ?>><?= e($o) ?></option><?php endforeach; ?></select></div>
          <div class="field"><label for="tl">Timeline</label><select id="tl" name="timeline"><option value="">Choose…</option><?php foreach (TIMELINES as $o): ?><option <?= input('timeline', 40) === $o ? 'selected' : '' ?>><?= e($o) ?></option><?php endforeach; ?></select></div>
        </div>
        <div class="field"><label for="ms">Message</label><textarea id="ms" name="message" rows="4"><?= e(input('message', 3000)) ?></textarea></div>
        <div class="field" style="display:flex;gap:10px;align-items:flex-start;font-size:14px">
          <input type="checkbox" id="cs" name="consent" value="1" style="margin-top:4px" <?= input('consent', 5) === '1' ? 'checked' : '' ?>>
          <label for="cs" style="font-weight:400;margin:0">I agree that GoldRateAPI may contact me by phone, WhatsApp or email about this request. See the <a href="/privacy">privacy policy</a>.</label>
        </div>
        <button class="btn btn-gold btn-block" data-ev="cta_click" data-ev-label="contact_submit">Send message</button>
      </form>
    <?php endif; ?>
  </div>
</div></section>
<?php page_foot();
