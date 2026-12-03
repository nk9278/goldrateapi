<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$spot = get_rates('spot');
$mcx = get_rates('mcx');
$today = date('j F Y');

$faqs = [
    ['What is the gold rate today in India?', '<p>The live 24K, 22K and 18K gold rate on this page is updated every few seconds. Rates are per 10 grams and exclude GST, making charges and jeweller margin.</p>'],
    ['Why are there two different gold rates?', '<p>The <strong>MCX Exchange Rate</strong> comes from the live MCX commodity exchange price. The <strong>Bullion Spot Rate</strong> follows the physical bullion market where local bullion dealers trade. They are usually close, but can differ slightly during the day.</p>'],
    ['Is GST included in these rates?', '<p>No. All rates shown are excluding GST. Your final jewellery bill will also include GST, making charges and the jeweller\'s margin.</p>'],
    ['Can I show this gold rate on my own website?', '<p>Yes. The same live rates are available through the <a href="/docs">GoldRateAPI</a>. Sign up free and get 1,000 hits every month.</p>'],
];

page_head([
    'title' => 'Gold Rate Today in India – Live 22K, 24K Gold & Silver',
    'description' => 'Live gold rate today in India: 24K, 22K and 18K gold per 10 g and silver per kg – MCX exchange and bullion spot rates, excluding GST, updated every few seconds.',
    'path' => 'live-gold-rate',
    'nav' => 'live',
    'crumbs' => [['Live gold rate today', 'live-gold-rate']],
    'schema' => [faq_schema($faqs)],
]);

function rate_table(?array $r): void
{
    if (!$r) { echo '<p class="muted">Rates are loading. Please refresh in a few seconds.</p>'; return; }
    $g = $r['gold']; $s = $r['silver'];
    ?>
    <div class="table-wrap"><table>
      <thead><tr><th>Metal</th><th class="num">1 gram</th><th class="num">10 grams</th><th class="num">100 grams</th></tr></thead>
      <tbody>
        <?php foreach (['24k' => 'Gold 24K (999)', '22k' => 'Gold 22K (916)', '18k' => 'Gold 18K (750)'] as $k => $label): ?>
          <tr><td><strong><?= $label ?></strong></td>
            <td class="num">₹<?= inr($g['per_gram'][$k], 2) ?></td>
            <td class="num"><strong>₹<?= inr($g[$k]) ?></strong></td>
            <td class="num">₹<?= inr(($g[$k] ?? 0) * 10) ?></td></tr>
        <?php endforeach; ?>
        <tr><td><strong>Silver (999)</strong></td>
          <td class="num">₹<?= inr($s['per_gram'], 2) ?></td>
          <td class="num">₹<?= inr(($s['per_gram'] ?? 0) * 10, 2) ?></td>
          <td class="num">₹<?= inr(($s['per_gram'] ?? 0) * 100) ?> <small class="muted">(1 kg ₹<?= inr($s['rate']) ?>)</small></td></tr>
        <?php if (!empty($r['platinum'])): ?>
          <tr><td><strong>Platinum</strong></td>
            <td class="num">₹<?= inr($r['platinum']['per_gram'], 2) ?></td>
            <td class="num">₹<?= inr($r['platinum']['rate']) ?></td>
            <td class="num">₹<?= inr($r['platinum']['rate'] * 10) ?></td></tr>
        <?php endif; ?>
      </tbody>
    </table></div>
    <p class="hint">Excluding GST · Last updated <?= e(date('h:i A, j M Y', strtotime($r['updated_at']))) ?></p>
    <?php
}
?>
<section class="page-head hero" style="padding-bottom:40px">
  <div class="wrap hero-grid">
    <div>
      <?= crumbs_html([['Live gold rate today', 'live-gold-rate']]) ?>
      <h1>Gold rate today <span class="hl">in India</span></h1>
      <p class="lead">Live 24K, 22K and 18K gold and silver rates for <?= e($today) ?>. Compare the <strong>MCX Exchange Rate</strong> with the <strong>Bullion Spot Rate</strong>. All rates exclude GST.</p>
      <div class="hero-cta"><a class="btn btn-gold" href="/signup">Use these rates on your website →</a></div>
    </div>
    <div><?php rate_board(); ?></div>
  </div>
</section>

<section class="section section-alt">
  <div class="wrap">
    <div class="grid g2" style="gap:36px">
      <div>
        <h2>Bullion Spot Rate</h2>
        <p class="muted"><?= e(RATE_TYPES['spot']['desc']) ?></p>
        <?php rate_table($spot); ?>
      </div>
      <div>
        <h2>MCX Exchange Rate</h2>
        <p class="muted"><?= e(RATE_TYPES['mcx']['desc']) ?></p>
        <?php rate_table($mcx); ?>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap narrow prose">
    <?php answer_block('What is the gold rate today in India?', 'The live 22K, 24K and 18K gold rate and the silver rate are shown above for ' . e($today) . ', updated every few seconds during market hours. Rates are per 10 grams for gold and per kg for silver, and they exclude GST (3%), making charges and the jeweller\'s margin.', ['Two rate types: MCX Exchange and Bullion Spot', '22K ≈ 24K × 0.916; 18K ≈ 24K × 0.75', 'Outside market hours the last rate is shown']); ?>
    <h2>How the gold rate in India is decided</h2>
    <p>The gold price in India follows the international gold price, the rupee–dollar exchange rate and import duty. During market hours, gold futures trade on the MCX (Multi Commodity Exchange), and that price acts as the benchmark across the country. Physical bullion dealers then set their own spot rate, which can be a little above or below the MCX price depending on local demand and supply.</p>
    <h3>24K vs 22K vs 18K gold</h3>
    <p>24K gold is 99.9% pure and is mostly used for coins and bars. 22K gold (91.6% pure, also called 916) is the most common purity for jewellery in India. 18K gold (75% pure) is used for diamond and studded jewellery. The 22K and 18K rates are calculated from the 24K rate according to purity.</p>
    <h3>Why your jeweller's price is higher</h3>
    <p>Rates on this page exclude GST (3% on gold), making charges and the jeweller's margin. The final price of a jewellery item adds all of these – see <a href="/blog/jewellery-price-calculation-gst-making-charges">how jewellery price is calculated</a> or try the <a href="/tools/gold-price-calculator">gold price calculator</a>. For the difference between the two rate types, read <a href="/blog/mcx-rate-vs-bullion-spot-rate">MCX rate vs bullion spot rate</a>.
    <h2>Questions about today's gold rate</h2>
    <?php faq_block($faqs); ?>
    <?php resources_block(src('mcx', 'ibja', 'bis', 'gst')); ?>
    <?php related_block([
        ['/mcx-gold-rate-api', 'MCX gold rate API', 'Exchange rate as JSON'],
        ['/bullion-spot-rate-api', 'Bullion spot rate API', 'Physical market rate as JSON'],
        ['/silver-rate-api', 'Silver rate API', 'Silver per kg and per gram'],
        ['/blog/24k-vs-22k-vs-18k-gold-rate', '24K vs 22K vs 18K', 'Purity and rate formula'],
    ]); ?>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="wrap">
    <div class="cta-band">
      <div><h2>Need these rates in your app?</h2><p>Get the same live rates as JSON. 1,000 free hits every month.</p></div>
      <a class="btn btn-gold" href="/signup">Get free API key →</a>
    </div>
  </div>
</section>
<?php page_foot();
