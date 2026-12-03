<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
page_head(['title' => 'Privacy Policy – How GoldRateAPI Handles Your Data', 'description' => 'How GoldRateAPI collects, uses and protects personal data: mobile OTP login, API usage logs, payments via Razorpay, cookies, retention and your rights.', 'path' => 'privacy', 'crumbs' => [['Privacy Policy', 'privacy']]]);
$co = e(cfg('company')); $site = e(cfg('site_name')); $mail = e(cfg('support_email'));
?>
<section class="page-head"><div class="wrap narrow"><?= crumbs_html([['Privacy Policy', 'privacy']]) ?><h1>Privacy <span class="hl">Policy</span></h1><p>Last updated: 2 December 2026</p></div></section>
<section style="padding-bottom:80px"><div class="wrap narrow prose">
<p>This policy explains how <?= $co ?> ("we") handles personal data on <?= $site ?>.</p>
<h2>What we collect</h2>
<ul><li><strong>Account data:</strong> mobile number (for OTP login), and optionally your name, email, business name and website.</li><li><strong>Usage data:</strong> API calls per day and month, last time each key was used, and IP addresses for security and abuse prevention.</li><li><strong>Payment data:</strong> plan, amount and Razorpay order/payment IDs. Card, UPI and bank details are handled by Razorpay and are never stored by us.</li><li><strong>Messages</strong> you send through the contact form.</li></ul>
<h2>How we use it</h2>
<ul><li>To create and secure your account and send OTPs.</li><li>To run the API, count hits and apply plan limits.</li><li>To process payments, send invoices and important service updates.</li><li>To answer support requests and prevent fraud and abuse.</li></ul>
<p>We do not sell your personal data.</p>
<h2>Sharing</h2>
<p>We share data only with service providers needed to run the Service – SMS/OTP provider, payment gateway (Razorpay), hosting and email – or when required by law.</p>
<h2>Cookies</h2>
<p>We use one essential session cookie to keep you logged in and to protect forms. We do not use advertising cookies.</p>
<h2>Retention</h2>
<p>We keep account data while your account is active. Payment records are kept as required by tax law. You can ask us to delete your account at any time.</p>
<h2>Your rights</h2>
<p>You can access, correct or delete your data by writing to <a href="mailto:<?= $mail ?>"><?= $mail ?></a>. We will respond within a reasonable time as per the Digital Personal Data Protection Act, 2023.</p>
<h2>Security</h2>
<p>We use HTTPS, hashed OTPs, CSRF protection and access controls. No system is 100% secure, so please keep your API keys private.</p>
</div></section>
<?php page_foot();
