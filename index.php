<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$faqs = [
    ['What is a gold rate API?', '<p>A gold rate API gives your website or app the latest gold and silver price as JSON, so the rate updates on its own without anyone typing it in. GoldRateAPI returns 24K, 22K and 18K gold per 10 grams, silver per kg and per gram values, in Indian rupees.</p>'],
    ['Is the gold rate API free?', '<p>Yes. Every account gets <strong>1,000 free hits every month</strong>, with no card needed. Sign up with your mobile number and your API key is created instantly. Paid plans start at ₹299/month when you need more hits.</p>'],
    ['What is the difference between Bullion Spot Rate and MCX Exchange Rate?', '<p>The <strong>MCX Exchange Rate</strong> is derived directly from the live MCX commodity exchange price. The <strong>Bullion Spot Rate</strong> follows the physical bullion (spot) market rate at which local bullion dealers trade. You can use either one, or both, with the same API key.</p>'],
    ['Do the rates include GST?', '<p>No. All rates from GoldRateAPI are <strong>excluding GST</strong>, making charges and jeweller margin. You can add your own GST and margin on your website.</p>'],
    ['How often are the rates updated?', '<p>Rates are refreshed every few seconds during market hours. Each response has an <code>updated_at</code> time so you always know how fresh the rate is.</p>'],
    ['Can I use it on a WordPress, Shopify or PHP website?', '<p>Yes. You can call the REST API from any language (PHP, JavaScript, Python, Flutter and more) or paste our ready-made widget script into any website, including WordPress and Shopify.</p>'],
];

page_head([
    'title' => 'Gold Rate API India – Live Gold & Silver Price JSON API',
    'description' => 'Live gold rate API for India: 24K, 22K, 18K gold and silver as JSON – MCX exchange or bullion spot rate, excluding GST. 1,000 free hits every month.',
    'path' => '',
    'schema' => [
        [
            '@type' => 'SoftwareApplication', '@id' => url('#app'), 'name' => 'GoldRateAPI – Live Gold & Silver Rate API', 'provider' => ['@id' => url('#org')],
            'applicationCategory' => 'DeveloperApplication', 'operatingSystem' => 'Any', 'url' => url(),
            'description' => 'REST API for live gold and silver rates in India (MCX exchange and bullion spot), excluding GST.',
            'offers' => ['@type' => 'AggregateOffer', 'priceCurrency' => 'INR', 'lowPrice' => '0', 'highPrice' => '1999', 'offerCount' => '4'],
        ],
        faq_schema($faqs),
    ],
]);
?>
<section class="hero">
  <div class="wrap hero-grid">
    <div>
      <span class="eyebrow"><i></i>Live rates · Updated every few seconds</span>
      <h1>Live <em>Gold Rate API</em> for Indian websites &amp; apps</h1>
      <p class="lead">Show today's 24K, 22K and 18K gold and silver rates on your jewellery website or app. Choose the <strong>MCX Exchange Rate</strong> or the <strong>Bullion Spot Rate</strong>. Clean JSON, rupee values, all excluding GST.</p>
      <div class="hero-cta">
        <a class="btn btn-gold" href="/signup" data-ev="cta_click" data-ev-label="home_hero">Get free API key →</a>
        <a class="link-arrow" href="/docs">Read the docs →</a>
      </div>
      <div class="stat-chips" aria-label="Key facts">
        <div class="stat-chip"><b>1,000</b><span>free hits every month</span></div>
        <div class="stat-chip"><b>2</b><span>rate types: MCX &amp; bullion spot</span></div>
        <div class="stat-chip"><b>~5 s</b><span>refresh in market hours</span></div>
        <div class="stat-chip"><b>₹0</b><span>to start, no card needed</span></div>
      </div>
    </div>
    <div><?php rate_board(); ?></div>
  </div>
</section>

<section style="padding:0 0 64px">
  <div class="wrap narrow">
    <?php answer_block('What is GoldRateAPI?', 'GoldRateAPI is a REST API that returns the live gold and silver rate in India as JSON – 24K, 22K and 18K gold per 10 g and per gram, and silver per kg – as either the MCX Exchange Rate or the Bullion Spot Rate. All rates exclude GST. Sign up with mobile OTP and get 1,000 free hits every month.', ['Endpoint: <code>GET /api/v1/rates</code>', 'Rates refresh every few seconds in market hours', 'Last good rate returned when markets are closed', 'Built by 2nd Code, working since 2019', 'Serving businesses across India']); ?>
  </div>
</section>

<section class="section section-alt">
  <div class="wrap">
    <div class="sec-head">
      <span class="kicker">Two rate types, one key</span>
      <h2>Pick the rate your customers <span class="hl">trust.</span></h2>
      <p>Every API key can fetch both rate types. Use one, or show both side by side.</p>
    </div>
    <div class="grid g2 pastel">
      <div class="card type-card">
        <span class="tag">type=spot</span>
        <div class="icon">◆</div>
        <h3><a href="/bullion-spot-rate-api">Bullion Spot Rate</a></h3>
        <p>Follows the physical bullion market – the rate at which local bullion dealers buy and sell. Closest to the price a jewellery shop sees at the counter.</p>
        <ul><li>Best for jewellery shops and showrooms</li><li>Matches local market expectations</li><li>Gold 24K / 22K / 18K and silver</li></ul>
      </div>
      <div class="card type-card">
        <span class="tag">type=mcx</span>
        <div class="icon">▲</div>
        <h3><a href="/mcx-gold-rate-api">MCX Exchange Rate</a></h3>
        <p>Benchmark rate derived directly from the live price on the MCX commodity exchange. Transparent, market-wide and the same everywhere in India.</p>
        <ul><li>Best for apps, portals and fintech</li><li>Exchange-linked benchmark price</li><li>Gold 24K / 22K / 18K and silver</li></ul>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="sec-head">
      <span class="kicker">Why GoldRateAPI</span>
      <h2>Built for jewellers and <span class="hl">developers.</span></h2>
    </div>
    <div class="grid g3 pastel">
      <div class="card"><div class="icon">⚡</div><h3>Live, every few seconds</h3><p>Rates refresh every few seconds in market hours, with an <code>updated_at</code> time in every response.</p></div>
      <div class="card"><div class="icon">₹</div><h3>Indian units &amp; rupees</h3><p>Gold per 10 g, silver per kg, plus per-gram values. Indian rupees, excluding GST – ready to display.</p></div>
      <div class="card"><div class="icon">🔑</div><h3>Instant API key</h3><p>Sign up with mobile OTP and your free key is created automatically. No forms, no waiting.</p></div>
      <div class="card"><div class="icon">&lt;/&gt;</div><h3>Copy-paste code</h3><p>Ready code for PHP, JavaScript, Python, Flutter and cURL, plus a no-code widget for any website.</p></div>
      <div class="card"><div class="icon">🛡</div><h3>Domain lock</h3><p>Lock each key to your own domains so nobody can reuse it from their website.</p></div>
      <div class="card"><div class="icon">📈</div><h3>Usage dashboard</h3><p>See hits used, hits left and daily usage. Upgrade in one click when you grow.</p></div>
    </div>
  </div>
</section>

<section class="section section-dark">
  <div class="wrap grid g2" style="align-items:center;gap:48px">
    <div>
      <span class="kicker">Developer friendly</span>
      <h2>One request. <span class="hl">Clean JSON.</span></h2>
      <p>Send your key in the <code>X-API-Key</code> header and choose <code>type=spot</code>, <code>type=mcx</code> or <code>type=both</code>. That's it.</p>
      <div class="steps grid mt2" style="gap:22px">
        <div class="step"><h3>Sign up with OTP</h3><p>Verify your mobile number – your free key is ready instantly.</p></div>
        <div class="step"><h3>Copy your code</h3><p>Pick your language in the dashboard and copy the generated script.</p></div>
        <div class="step"><h3>Go live</h3><p>Rates show on your site and update on their own.</p></div>
      </div>
    </div>
    <div class="code">
      <div class="code-head"><span>GET /api/v1/rates?type=spot</span><button class="copy-btn" data-copy="#home-code">Copy</button></div>
<pre id="home-code">curl "<?= e(url('api/v1/rates?type=spot')) ?>" \
  -H "X-API-Key: YOUR_API_KEY"

{
  "success": true,
  "data": {
    "type": "spot",
    "currency": "INR",
    "gst": "excluded",
    "gold": {
      "unit": "10 g",
      "24k": 78450, "22k": 71860, "18k": 58840,
      "per_gram": { "24k": 7845, "22k": 7186, "18k": 5884 }
    },
    "silver": { "unit": "1 kg", "rate": 92300, "per_gram": 92.3 },
    "updated_at": "2026-12-02T17:45:05+05:30"
  }
}</pre>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="sec-head">
      <span class="kicker">Use cases &amp; integrations</span>
      <h2>Works with the way you <span class="hl">build.</span></h2>
      <p>From a two-line widget to a Flutter app – pick your path.</p>
    </div>
    <?php related_block([
        ['/for/jewellers', 'For jewellers', 'Live rates on your website, app and billing screen'],
        ['/for/developers', 'For developers & agencies', 'Domain-locked keys for every client'],
        ['/gold-rate-widget', 'Gold rate widget', 'Two lines of HTML, no coding'],
        ['/integrations/php', 'PHP', 'cURL with cache and fallback'],
        ['/integrations/wordpress', 'WordPress', '[gold_rates] shortcode'],
        ['/integrations/flutter', 'Flutter', 'Android & iOS widget'],
        ['/silver-rate-api', 'Silver rate API', 'Silver per kg and per gram'],
        ['/tools/gold-price-calculator', 'Gold price calculator', 'Weight × rate + making + GST'],
    ], ''); ?>
  </div>
</section>

<section class="section section-alt">
  <div class="wrap">
    <div class="sec-head">
      <span class="kicker">Guides</span>
      <h2>Start with a <span class="hl">question.</span></h2>
      <p>Practical guides for jewellers and developers in India.</p>
    </div>
    <div class="grid g3"><?php foreach (array_slice(blog_posts(), 0, 6) as $bp) echo post_card($bp); ?></div>
    <p class="center mt2"><a class="btn btn-ghost" href="/blog">All guides</a></p>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="sec-head">
      <span class="kicker">Simple pricing</span>
      <h2>Start free. Pay only as you <span class="hl">grow.</span></h2>
      <p>Pricing is based on API hits per month. No hidden charges.</p>
    </div>
    <div class="grid g4 pastel">
      <?php foreach (all_plans() as $p): ?>
        <div class="card center">
          <h3 style="color:var(--gold-ink);text-transform:uppercase;letter-spacing:.06em;font-size:.95rem"><?= e($p['name']) ?></h3>
          <div class="price"><?= $p['price_month'] ? '₹' . inr($p['price_month']) : 'Free' ?><?php if ($p['price_month']): ?><small>/mo</small><?php endif; ?></div>
          <p class="muted mb0"><?= inr($p['monthly_hits']) ?> hits / month</p>
        </div>
      <?php endforeach; ?>
    </div>
    <p class="center mt2"><a class="btn btn-ghost" href="/pricing">Compare all plans</a></p>
  </div>
</section>

<section class="section section-alt">
  <div class="wrap narrow">
    <div class="sec-head"><span class="kicker">Customers</span><h2>What customers <span class="hl">say</span></h2></div>
    <div class="empty-slot center">Real customer reviews will be shown here once customers share them. We never publish invented testimonials.</div>
    <div class="sec-head mt3"><span class="kicker">FAQ</span><h2>Questions, <span class="hl">answered.</span></h2></div>
    <?php faq_block($faqs); ?>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="cta-band">
      <div><h2>Show live gold rates in minutes</h2><p>1,000 free hits every month. No card required.</p></div>
      <a class="btn btn-gold" href="/signup" data-ev="cta_click" data-ev-label="home_band">Get your free API key →</a>
    </div>
  </div>
</section>
<?php page_foot();
