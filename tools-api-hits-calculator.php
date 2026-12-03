<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$plans = all_plans();
$crumbs = [['API hits calculator', 'tools/api-hits-calculator']];
$faqs = [
    ['What is an API hit?', '<p>One successful request to the API. A call with <code>type=both</code> also counts as one hit.</p>'],
    ['How can I use fewer hits?', '<p>Fetch the rate on your server and cache it. With a cache, usage depends on the cache time – not on how many people visit your site.</p>'],
];
page_head([
    'title' => 'API Hits Calculator – How Many Gold Rate API Calls?',
    'description' => 'Estimate how many gold rate API hits your website or app needs per month – server cache vs browser widget – and see which GoldRateAPI plan fits.',
    'path' => 'tools/api-hits-calculator', 'nav' => 'tools', 'crumbs' => $crumbs,
    'graph' => [faq_schema($faqs), [
        '@type' => 'WebApplication', 'name' => 'API hits calculator', 'url' => url('tools/api-hits-calculator'),
        'applicationCategory' => 'DeveloperApplication', 'operatingSystem' => 'Any',
        'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'INR'], 'provider' => ['@id' => url('#org')],
    ]],
]);
?>
<section class="page-head"><div class="wrap narrow">
  <?= crumbs_html($crumbs) ?>
  <h1>API <span class="hl">hits calculator</span></h1>
  <p>Find out how many API hits your website or app will use each month, and which plan fits.</p>
</div></section>
<section style="padding-bottom:70px"><div class="wrap">
  <div class="calc" data-hits data-plans='<?= e(json_encode(array_map(fn($p) => ['name' => $p['name'], 'hits' => (int)$p['monthly_hits'], 'price' => (int)$p['price_month']], $plans), JSON_LD_FLAGS)) ?>'>
    <form class="card" onsubmit="return false" aria-label="API hits calculator">
      <div class="field"><label>How will you show the rate?</label>
        <div class="radio-row"><label><input type="radio" name="how" value="server" checked> Server code with cache</label><label><input type="radio" name="how" value="widget"> Browser widget</label></div></div>
      <div data-show="server">
        <div class="field"><label for="h-cache">Cache time (minutes)</label><input id="h-cache" type="number" min="0.5" step="0.5" value="1"></div>
        <div class="field"><label for="h-hours">Hours per day the site is visited</label><input id="h-hours" type="number" min="1" max="24" step="1" value="24"></div>
      </div>
      <div data-show="widget" hidden>
        <div class="field"><label for="h-views">Page views per day (pages with the widget)</label><input id="h-views" type="number" min="0" step="10" value="300"></div>
        <div class="field"><label for="h-stay">Average minutes a visitor keeps the page open</label><input id="h-stay" type="number" min="0" step="0.5" value="1"></div>
        <div class="field"><label for="h-ref">Widget refresh (seconds)</label><input id="h-ref" type="number" min="30" step="10" value="60"></div>
      </div>
      <div class="field"><label for="h-env">Number of websites / apps</label><input id="h-env" type="number" min="1" step="1" value="1"></div>
    </form>
    <div class="calc-out" aria-live="polite">
      <h2>Estimated usage</h2>
      <div class="calc-line"><span>Hits per day</span><span data-o="day">—</span></div>
      <div class="calc-line"><span>Hits per month (30 days)</span><span data-o="month">—</span></div>
      <div class="calc-line total"><span>Suggested plan</span><span data-o="plan">—</span></div>
      <p style="font-size:13px;color:#b8ad99;margin-top:14px">Estimate only. Keep a margin for traffic spikes.</p>
      <a class="btn btn-gold btn-block mt1" href="/pricing">See all plans</a>
    </div>
  </div>
  <div class="wrap narrow prose" style="padding:0;margin-top:50px">
    <?php answer_block('How many API hits does a jewellery website need?', 'With server-side caching, usage depends only on the cache time: a 1-minute cache uses at most about 43,200 hits a month, a 5-minute cache about 8,640 and a 10-minute cache about 4,320. With a browser widget, every page view uses at least one hit, so usage grows with traffic.', ['1-minute cache: ~43,200 hits/month', '5-minute cache: ~8,640 hits/month', 'Widget: ≥ 1 hit per page view']); ?>
    <h2>Server cache vs widget</h2>
    <p>The <a href="/integrations/php">PHP</a> and <a href="/integrations/wordpress">WordPress</a> code fetch the rate once per cache period and serve every visitor from that copy. The <a href="/gold-rate-widget">widget</a> runs in each visitor's browser, which is easier to set up but uses more hits on busy sites.</p>
    <h2>Questions</h2>
    <?php faq_block($faqs); ?>
    <?php related_block([
        ['/pricing', 'Pricing', 'Compare plans'],
        ['/docs', 'API documentation', 'Limits and headers'],
        ['/tools/gold-price-calculator', 'Gold price calculator', 'Jewellery price with GST'],
    ]); ?>
  </div>
</div></section>
<script>
(function () {
  var box = document.querySelector('[data-hits]'); if (!box) return;
  var plans = JSON.parse(box.getAttribute('data-plans') || '[]');
  var v = function (id) { var x = parseFloat(document.getElementById(id).value); return isFinite(x) && x > 0 ? x : 0; };
  function calc() {
    var how = box.querySelector('input[name=how]:checked').value, day;
    box.querySelectorAll('[data-show]').forEach(function (el) { el.hidden = el.getAttribute('data-show') !== how; });
    if (how === 'server') { var c = Math.max(0.5, v('h-cache')); day = Math.ceil(v('h-hours') * 60 / c); }
    else { var views = v('h-views'), stay = v('h-stay') * 60, ref = Math.max(30, v('h-ref')); day = Math.ceil(views * (1 + Math.floor(stay / ref))); }
    day = day * Math.max(1, Math.round(v('h-env')));
    var month = day * 30, fit = null;
    for (var i = 0; i < plans.length; i++) { if (plans[i].hits >= month) { fit = plans[i]; break; } }
    box.querySelector('[data-o=day]').textContent = day.toLocaleString('en-IN');
    box.querySelector('[data-o=month]').textContent = month.toLocaleString('en-IN');
    box.querySelector('[data-o=plan]').textContent = fit ? fit.name + (fit.price ? ' (₹' + fit.price.toLocaleString('en-IN') + '/mo)' : ' (₹0)') : 'Custom – contact us';
  }
  box.addEventListener('input', calc); box.addEventListener('change', calc); calc();
})();
</script>
<?php page_foot();
