<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
page_head(['title' => 'Terms of Service – GoldRateAPI Gold & Silver Rate API', 'description' => 'Terms of service for the GoldRateAPI live gold and silver rate API and website: acceptable use, plans and limits, indicative rates, liability and jurisdiction.', 'path' => 'terms', 'crumbs' => [['Terms of Service', 'terms']]]);
$co = e(cfg('company')); $site = e(cfg('site_name')); $mail = e(cfg('support_email'));
?>
<section class="page-head"><div class="wrap narrow"><?= crumbs_html([['Terms of Service', 'terms']]) ?><h1>Terms <span class="hl">of Service</span></h1><p>Last updated: 2 December 2026</p></div></section>
<section style="padding-bottom:80px"><div class="wrap narrow prose">
<p>These terms apply to the <?= $site ?> website and API (the "Service"), operated by <?= $co ?>, Lucknow, India ("we", "us"). By creating an account or using the API, you agree to these terms.</p>
<h2>1. The Service</h2>
<p>The Service provides indicative gold, silver and platinum rates in Indian rupees through an API, a website widget and web pages. Two rate types are offered: the MCX Exchange Rate (derived from the live MCX commodity exchange price) and the Bullion Spot Rate (based on the physical bullion market). <strong>All rates exclude GST</strong>, making charges and jeweller margins.</p>
<h2>2. Rates are indicative</h2>
<p>Rates are for information and display purposes only. They are not an offer to buy or sell, and are not investment, trading, tax or financial advice. Rates may be delayed, differ from rates at any particular shop or exchange, or occasionally be wrong. You are responsible for checking rates before using them for any transaction, invoice or price. We are not liable for any loss arising from the use of the rates.</p>
<h2>3. Your account</h2>
<ul><li>You sign up with a mobile number verified by OTP and must give correct details.</li><li>You are responsible for keeping your API keys secret and for all usage on your keys.</li><li>One person or business should not create multiple free accounts to get more free hits.</li></ul>
<h2>4. Acceptable use</h2>
<p>You may show the rates on your own websites and apps, and on websites and apps you build for your clients, within your plan's limits. You must not:</p>
<ul><li>resell, sub-license or offer the raw API or data feed to others as a competing rate API or data service;</li><li>scrape, crawl, screenshot or otherwise automatically collect rates from the pages of this website (for example the live rate board, calculators or internal endpoints) – rates for use in your own products must be taken through the API with your own key;</li><li>try to bypass limits, share keys publicly or overload the Service;</li><li>use the Service for anything unlawful or misleading.</li></ul>
<h2>5. Plans, limits and payment</h2>
<p>Plans are based on API hits per month as shown on the <a href="/pricing">pricing page</a>. Paid plans are prepaid for one month or one year and do not renew automatically. When a limit is reached, the API returns an error until the next month or an upgrade; we never charge automatically for extra hits. Prices may change for future purchases with notice on the website. See our <a href="/refund">Refund &amp; Cancellation Policy</a>.</p>
<h2>6. Availability</h2>
<p>We aim for high availability but do not guarantee uninterrupted service. Markets close on holidays and outside market hours, and source data can be delayed. Planned or unplanned downtime does not entitle you to compensation beyond what is stated in the refund policy.</p>
<h2>7. Suspension</h2>
<p>We may suspend or block keys or accounts that break these terms, create abuse or risk to the Service, or fail payment, with or without notice.</p>
<h2>8. Limitation of liability</h2>
<p>To the maximum extent allowed by law, our total liability for any claim is limited to the amount you paid us in the 3 months before the claim. We are not liable for indirect or consequential losses, including loss of profit or business.</p>
<h2>9. Changes</h2>
<p>We may update these terms. Continued use after changes means you accept the updated terms.</p>
<h2>10. Law and jurisdiction</h2>
<p>These terms are governed by the laws of India. Courts at Lucknow, Uttar Pradesh have exclusive jurisdiction.</p>
<h2>Contact</h2><p>Email <a href="mailto:<?= $mail ?>"><?= $mail ?></a> or visit the <a href="/contact">contact page</a>.</p>
</div></section>
<?php page_foot();
