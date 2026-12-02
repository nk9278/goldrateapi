<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$plans = all_plans();
$u = current_user();
$faqs = [
    ['What counts as one hit?', '<p>Every successful API call counts as one hit. A call with <code>type=both</code> returns both rate types and still counts as one hit. Failed calls (wrong key, limit reached) are not counted.</p>'],
    ['What happens when I reach my monthly limit?', '<p>The API returns a <code>429 monthly_limit_reached</code> error until the next month starts, or until you upgrade. We never charge you automatically for extra hits.</p>'],
    ['How many hits does my website need?', '<p>If your website refreshes the rate every 10 minutes, it uses about 4,300 hits a month. Every 5 minutes is about 8,700 hits, and every minute is about 43,000 hits. Tip: call the API from your server and cache the result, so visitors don\'t use extra hits.</p>'],
    ['Can I change or cancel my plan?', '<p>Yes. Upgrade any time from your dashboard. Plans are prepaid for a month or a year and simply move back to Free when they end – there is no auto-renewal.</p>'],
    ['Do rates include GST?', '<p>No. All gold, silver and platinum rates from the API exclude GST, making charges and jeweller margin.</p>'],
];

page_head([
    'title' => 'Pricing – Gold Rate API Plans from ₹0 | GoldRateAPI',
    'description' => 'Simple hit-based pricing for the live gold and silver rate API. Free 1,000 hits/month, Basic ₹299, Pro ₹799, Business ₹1,999. Yearly plans get 2 months free.',
    'path' => 'pricing',
    'nav' => 'pricing',
    'schema' => [
        faq_schema($faqs),
        [
            '@context' => 'https://schema.org', '@type' => 'Product', 'name' => 'GoldRateAPI – Live Gold & Silver Rate API',
            'description' => 'Live gold, silver and platinum rate API for India, excluding GST.',
            'brand' => ['@type' => 'Brand', 'name' => 'GoldRateAPI'],
            'offers' => array_map(fn($p) => [
                '@type' => 'Offer', 'name' => $p['name'] . ' plan', 'price' => (string)$p['price_month'], 'priceCurrency' => 'INR',
                'url' => url('pricing'), 'availability' => 'https://schema.org/InStock',
            ], $plans),
        ],
    ],
]);
?>
<section class="page-head center">
  <div class="wrap">
    <span class="kicker">Pricing</span>
    <h1>Simple, hit-based pricing</h1>
    <p style="margin:0 auto">Start with 1,000 free hits every month. Upgrade only when your website needs more.</p>
  </div>
</section>

<section style="padding-bottom:70px">
  <div class="wrap center">
    <div class="billing-toggle" role="group" aria-label="Billing cycle">
      <button type="button" class="on" data-billing="month">Monthly</button>
      <button type="button" data-billing="year">Yearly <small>2 months free</small></button>
    </div>
    <div class="plans" style="text-align:left">
      <?php foreach ($plans as $p):
        $m = $p['price_month'] ? '₹' . inr($p['price_month']) . '<small>/month</small>' : '₹0<small>/month</small>';
        $y = $p['price_year'] ? '₹' . inr($p['price_year']) . '<small>/year</small>' : '₹0<small>/year</small>';
        $href = $p['code'] === 'free' ? ($u ? '/dashboard' : '/signup') : ($u ? '/dashboard/billing?plan=' . $p['code'] : '/signup?plan=' . $p['code']);
      ?>
      <div class="plan <?= $p['is_featured'] ? 'featured' : '' ?>">
        <?php if ($p['is_featured']): ?><span class="badge">Most popular</span><?php endif; ?>
        <h3><?= e($p['name']) ?></h3>
        <div class="price" data-price-month="<?= e($m) ?>" data-price-year="<?= e($y) ?>"><?= $m ?></div>
        <div class="hits"><?= inr($p['monthly_hits']) ?> hits / month</div>
        <ul>
          <li><?= (int)$p['per_minute'] ?> requests per minute</li>
          <li><?= (int)$p['max_keys'] ?> API key<?= $p['max_keys'] > 1 ? 's' : '' ?></li>
          <li>Spot + MCX rates</li>
          <li>Gold, silver<?= '' ?> &amp; per-gram values</li>
          <li>Website widget &amp; code</li>
          <li><?= $p['code'] === 'free' ? 'Email support' : ($p['code'] === 'business' ? 'Priority WhatsApp support' : 'WhatsApp support') ?></li>
        </ul>
        <a class="btn <?= $p['is_featured'] ? 'btn-gold' : 'btn-dark' ?> btn-block" href="<?= e($href) ?>"><?= $p['code'] === 'free' ? 'Start free' : 'Choose ' . e($p['name']) ?></a>
      </div>
      <?php endforeach; ?>
    </div>
    <p class="hint mt2">Prices are in Indian rupees. Rates delivered by the API are excluding GST. Need more than 2,00,000 hits? <a href="/contact">Contact us</a> for a custom plan.</p>
  </div>
</section>

<section class="section section-alt">
  <div class="wrap narrow">
    <div class="sec-head"><h2>Pricing questions</h2></div>
    <?php faq_block($faqs); ?>
  </div>
</section>
<?php page_foot();
