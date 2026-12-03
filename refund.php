<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
page_head(['title' => 'Refund & Cancellation Policy – GoldRateAPI Paid Plans', 'description' => 'Refund and cancellation policy for GoldRateAPI paid plans: no auto-renewal, 7-day refund window, downtime refunds and how to request a refund by email.', 'path' => 'refund', 'crumbs' => [['Refund & Cancellation Policy', 'refund']]]);
$co = e(cfg('company')); $site = e(cfg('site_name')); $mail = e(cfg('support_email'));
?>
<section class="page-head"><div class="wrap narrow"><?= crumbs_html([['Refund & Cancellation Policy', 'refund']]) ?><h1>Refund & <span class="hl">Cancellation Policy</span></h1><p>Last updated: 2 December 2026</p></div></section>
<section style="padding-bottom:80px"><div class="wrap narrow prose">
<p>This policy applies to paid plans purchased on <?= $site ?>, operated by <?= $co ?>.</p>
<h2>Try before you buy</h2>
<p>Every account gets a Free plan with 1,000 hits per month, so you can test the API fully before paying.</p>
<h2>Cancellation</h2>
<p>Paid plans are prepaid and <strong>do not renew automatically</strong>. There is nothing to cancel – when the plan period ends, your account moves back to the Free plan.</p>
<h2>Refunds</h2>
<ul><li>You can request a full refund within <strong>7 days</strong> of payment if you have used less than 10% of the plan's monthly hits.</li><li>If the Service is unavailable for more than 72 continuous hours due to a fault on our side, you can request a pro-rata refund for the affected days.</li><li>No refund is given after 7 days, or when the plan has been used beyond 10% of its hits, or for accounts blocked for breaking the <a href="/terms">Terms of Service</a>.</li><li>Duplicate or failed payments where money was deducted are refunded in full.</li></ul>
<h2>How to request</h2>
<p>Email <a href="mailto:<?= $mail ?>"><?= $mail ?></a> with your registered mobile number and payment ID. Approved refunds are processed to the original payment method within 5–7 working days.</p>
</div></section>
<?php page_foot();
