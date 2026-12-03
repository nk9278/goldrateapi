<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

start_session();
$_SESSION['demo_ok'] = 1;
if (empty($_SESSION['demo_token'])) $_SESSION['demo_token'] = bin2hex(random_bytes(16));
sec_record('view');
$spot = get_rates('spot');
$crumbs = [['Gold price calculator', 'tools/gold-price-calculator']];
$faqs = [
    ['How do I calculate the price of gold jewellery?', '<p>Multiply the net gold weight by the per-gram rate for its purity, add making charges, then add GST. This calculator does it for you with today\'s rate.</p>'],
    ['What GST applies to gold jewellery?', '<p>3% on gold. Making charges are usually taxed with the jewellery when sold together; when billed separately as a making service, 5% applies. Choose the method in the calculator.</p>'],
    ['Is the calculated price exact?', '<p>No. It is an estimate. Your jeweller\'s rate, purity factor, making charges and hallmarking charge may differ.</p>'],
];
page_head([
    'title' => 'Gold Price Calculator – Jewellery Price with Making & GST',
    'description' => 'Free gold jewellery price calculator for India: weight × today\'s 22K/24K/18K rate + making charges + GST (3% and 5%). Uses the live rate, fully editable.',
    'path' => 'tools/gold-price-calculator', 'nav' => 'tools', 'crumbs' => $crumbs,
    'graph' => [faq_schema($faqs), [
        '@type' => 'WebApplication', 'name' => 'Gold price calculator', 'url' => url('tools/gold-price-calculator'),
        'applicationCategory' => 'FinanceApplication', 'operatingSystem' => 'Any',
        'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'INR'], 'provider' => ['@id' => url('#org')],
    ]],
]);
$r24 = $spot['gold']['24k'] ?? '';
?>
<section class="page-head"><div class="wrap narrow">
  <?= crumbs_html($crumbs) ?>
  <h1>Gold <span class="hl">price calculator</span></h1>
  <p>Estimate the price of gold jewellery with <strong>today's live rate</strong>, making charges and GST. Every number is editable.</p>
</div></section>
<section style="padding-bottom:70px"><div class="wrap">
  <div class="calc" data-calc data-board-sec data-t="<?= e($_SESSION['demo_token']) ?>" data-rates='<?= e(json_encode(array_map(fn($r) => $r ? ['gold' => array_intersect_key($r['gold'], ['24k' => 1, '22k' => 1, '18k' => 1])] : null, ['spot' => $spot, 'mcx' => get_rates('mcx')]), JSON_LD_FLAGS)) ?>'>
    <form class="card" onsubmit="return false" aria-label="Gold price calculator">
      <div class="field"><label>Rate type</label>
        <div class="radio-row"><label><input type="radio" name="rt" value="spot" checked> Bullion spot</label><label><input type="radio" name="rt" value="mcx"> MCX</label></div></div>
      <div class="field"><label>Purity</label>
        <div class="radio-row"><label><input type="radio" name="pur" value="22k" checked> 22K (916)</label><label><input type="radio" name="pur" value="24k"> 24K (999)</label><label><input type="radio" name="pur" value="18k"> 18K (750)</label></div></div>
      <div class="grid g2" style="gap:14px">
        <div class="field"><label for="c-w">Net gold weight (grams)</label><input id="c-w" type="number" min="0" step="0.001" value="10" inputmode="decimal"></div>
        <div class="field"><label for="c-r">Rate per 10 g (₹, excl. GST)</label><input id="c-r" type="number" min="0" step="1" value="<?= e($r24) ?>" inputmode="decimal"><p class="hint" data-rate-note>Live rate filled in. You can edit it.</p></div>
      </div>
      <div class="field"><label>Making charges</label>
        <div class="radio-row"><label><input type="radio" name="mk" value="pct" checked> % of gold value</label><label><input type="radio" name="mk" value="pg"> ₹ per gram</label><label><input type="radio" name="mk" value="flat"> Flat ₹</label></div></div>
      <div class="grid g2" style="gap:14px">
        <div class="field"><label for="c-m">Making value</label><input id="c-m" type="number" min="0" step="0.01" value="12" inputmode="decimal"></div>
        <div class="field"><label for="c-h">Hallmarking charge (₹, optional)</label><input id="c-h" type="number" min="0" step="1" value="0" inputmode="decimal"></div>
      </div>
      <div class="field"><label>GST method</label>
        <div class="radio-row"><label><input type="radio" name="gst" value="a" checked> 3% on total</label><label><input type="radio" name="gst" value="b"> 3% gold + 5% making</label></div>
        <p class="hint">Finished jewellery is usually billed at 3% on the total. Choose the second option when making is billed separately as a service.</p></div>
    </form>
    <div class="calc-out" aria-live="polite">
      <h2>Estimated price</h2>
      <div class="calc-line"><span>Gold value</span><span data-o="gold">—</span></div>
      <div class="calc-line"><span>Making charges</span><span data-o="making">—</span></div>
      <div class="calc-line"><span>Hallmarking</span><span data-o="hall">—</span></div>
      <div class="calc-line"><span>GST</span><span data-o="gst">—</span></div>
      <div class="calc-line total"><span>Total</span><span data-o="total">—</span></div>
      <p style="font-size:13px;color:#b8ad99;margin-top:14px">Estimate only. Rates exclude GST until added above. Your jeweller's rate, purity factor and charges may differ.</p>
    </div>
  </div>

  <div class="wrap narrow prose" style="padding:0;margin-top:50px">
    <?php answer_block('How is the price of gold jewellery calculated?', 'Price = (net weight × per-gram rate for the purity) + making charges + GST, plus any hallmarking charge. The rate used is the 22K, 24K or 18K rate, not always 24K. GST on gold is 3%; making billed separately as a service attracts 5%.', ['22K rate ≈ 24K rate × 0.916', '18K rate ≈ 24K rate × 0.75', 'Making charges: %, per gram or flat']); ?>
    <h2>How this calculator works</h2>
    <p>The calculator loads today's live rate from our <a href="/bullion-spot-rate-api">bullion spot</a> or <a href="/mcx-gold-rate-api">MCX</a> feed for the purity you choose. It then adds your making charges and applies GST using the method you select. The full explanation with a worked example is in <a href="/blog/jewellery-price-calculation-gst-making-charges">how jewellery price is calculated in India</a>.</p>
    <h2>Questions</h2>
    <?php faq_block($faqs); ?>
    <?php resources_block(src('gst', 'bis')); ?>
    <?php related_block([
        ['/live-gold-rate', 'Live gold rate today', '24K, 22K, 18K and silver'],
        ['/blog/24k-vs-22k-vs-18k-gold-rate', '24K vs 22K vs 18K', 'Purity and rate formula'],
        ['/for/jewellers', 'For jewellers', 'Put live prices on your website'],
        ['/tools/api-hits-calculator', 'API hits calculator', 'Estimate your monthly API usage'],
    ]); ?>
  </div>
</div></section>
<script>
(function () {
  var box = document.querySelector('[data-calc]'); if (!box) return;
  var rates = JSON.parse(box.getAttribute('data-rates') || '{}');
  var $ = function (s) { return box.querySelector(s); };
  var val = function (n) { var r = box.querySelector('input[name="' + n + '"]:checked'); return r ? r.value : ''; };
  var num = function (id) { var v = parseFloat(document.getElementById(id).value); return isFinite(v) && v > 0 ? v : 0; };
  var inr = function (n) { return '₹' + n.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); };
  var userEdited = false;
  document.getElementById('c-r').addEventListener('input', function () { userEdited = true; calc(); });
  function fillRate() {
    var d = rates[val('rt')]; if (!d || !d.gold) return;
    var v = d.gold[val('pur')]; if (v && !userEdited) document.getElementById('c-r').value = Math.round(v);
  }
  function calc() {
    var w = num('c-w'), r10 = num('c-r'), m = num('c-m'), h = num('c-h');
    var gold = w * r10 / 10, mk = val('mk'), making = mk === 'pct' ? gold * m / 100 : mk === 'pg' ? w * m : m;
    var gst = val('gst') === 'a' ? (gold + making) * 0.03 : gold * 0.03 + making * 0.05;
    $('[data-o=gold]').textContent = inr(gold); $('[data-o=making]').textContent = inr(making);
    $('[data-o=hall]').textContent = inr(h); $('[data-o=gst]').textContent = inr(gst);
    $('[data-o=total]').textContent = inr(gold + making + gst + h);
  }
  box.addEventListener('change', function (e) {
    if (e.target.name === 'rt' || e.target.name === 'pur') { userEdited = false; fillRate(); }
    calc();
  });
  box.addEventListener('input', calc);
  fillRate(); calc();
})();
</script>
<?php page_foot();
