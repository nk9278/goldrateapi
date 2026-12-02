<?php
return [
    'slug' => '24k-vs-22k-vs-18k-gold-rate',
    'status' => 'published',
    'title' => '24K vs 22K vs 18K Gold: Purity, Rate Formula & Uses',
    'h1' => '24K vs 22K vs 18K gold: purity, rate formula and which rate to show',
    'description' => 'The difference between 24K, 22K and 18K gold in India – purity, hallmark codes, how the 22K and 18K rates are calculated from 24K, and what each is used for.',
    'cluster' => 'rates-explained',
    'keywords' => ['24k vs 22k vs 18k gold', '22k gold rate formula', 'difference between 22k and 24k gold', '916 gold meaning'],
    'published' => '2026-12-02',
    'updated' => '2026-12-02',
    'answer' => '<strong>24K gold</strong> is 99.9% pure and used mainly for coins and bars. <strong>22K gold</strong> (hallmark 916) is 91.6% gold and is the standard for Indian jewellery. <strong>18K gold</strong> (hallmark 750) is 75% gold and is used for diamond and studded pieces. The 22K and 18K rates are usually derived from the 24K rate by purity: about 91.6% and 75% of it.',
    'body' => <<<'HTML'
<h2 id="karat">What "karat" means</h2>
<p>Karat (K) measures how much of a piece is pure gold, out of 24 parts. 24K means 24 of 24 parts are gold; 22K means 22 of 24 parts (91.6%); 18K means 18 of 24 parts (75%). The rest is other metals – usually copper, silver or zinc – which make the gold harder and change its colour.</p>
<p>In India the purity is shown as a three-digit <strong>fineness</strong> number in the BIS hallmark: 999 or 995 for 24K, 916 for 22K and 750 for 18K.</p>

<h2 id="table">24K vs 22K vs 18K at a glance</h2>
<div class="table-wrap"><table>
<thead><tr><th>Aspect</th><th>24K</th><th>22K</th><th>18K</th></tr></thead>
<tbody>
<tr><td>Gold content</td><td>99.9%</td><td>91.6%</td><td>75%</td></tr>
<tr><td>Hallmark fineness</td><td>999 / 995</td><td>916</td><td>750</td></tr>
<tr><td>Hardness</td><td>Very soft</td><td>Durable enough for jewellery</td><td>Hard; holds stones well</td></tr>
<tr><td>Colour</td><td>Deep yellow</td><td>Rich yellow</td><td>Lighter yellow (also white/rose)</td></tr>
<tr><td>Typical use</td><td>Coins, bars, investment</td><td>Most traditional jewellery</td><td>Diamond and studded jewellery</td></tr>
<tr><td>Rate relative to 24K</td><td>100%</td><td>about 91.6%</td><td>about 75%</td></tr>
</tbody></table></div>

<h2 id="formula">How 22K and 18K rates are calculated</h2>
<p>Markets quote the reference rate for 24K (999) gold. Lower purities are derived from it:</p>
<div class="code"><pre>22K rate = 24K rate × 0.916
18K rate = 24K rate × 0.750</pre></div>
<p>With an illustrative 24K rate of ₹78,450 per 10 g, that gives about <strong>₹71,860</strong> for 22K and <strong>₹58,838</strong> for 18K. Some jewellers use slightly different factors (for example to include refining costs), which is why 22K rates can vary a little from shop to shop.</p>
<p>GoldRateAPI returns all three purities ready-calculated – per 10 g and per gram – so your website does not need to do this maths. See the field list in the <a href="/docs">API documentation</a>.</p>

<h2 id="which">Which purity should you buy?</h2>
<ul>
<li><strong>For investment:</strong> 24K coins or bars. There are no design making charges, and the price follows the market rate closely.</li>
<li><strong>For everyday and wedding jewellery:</strong> 22K. It is the Indian standard, keeps a rich colour and resells easily.</li>
<li><strong>For diamond or stone jewellery:</strong> 18K. It is harder, so it holds stones securely and is less likely to bend.</li>
</ul>

<h2 id="show">Which rate should a jewellery website show?</h2>
<p>Show <strong>22K first</strong> – it is what most customers buy – then 24K and 18K. Always state the unit (per 10 g or per gram) and that rates exclude GST and making charges. If you sell diamond jewellery, make the 18K rate easy to find. Our step-by-step guide covers the full setup: <a href="/blog/show-live-gold-rate-on-jewellery-website">show a live gold rate on a jewellery website</a>.</p>

<h2 id="verify">How to verify purity</h2>
<p>Every hallmarked piece carries the BIS mark, the purity code (for example 22K916) and a six-digit HUID. You can check the HUID in the BIS CARE app. If a shop charges the 22K rate, the hallmark should say 916.</p>
<h2 id="other">Other purities you may see</h2>
<p>24K, 22K and 18K are the most common, but BIS hallmarking also covers other grades. You will mostly see them in exports, lightweight fashion jewellery or old family pieces:</p>
<div class="table-wrap"><table>
<thead><tr><th>Karat</th><th>Fineness</th><th>Gold content</th><th>Rate relative to 24K</th></tr></thead>
<tbody>
<tr><td>23K</td><td>958</td><td>95.8%</td><td>about 95.8%</td></tr>
<tr><td>20K</td><td>833</td><td>83.3%</td><td>about 83.3%</td></tr>
<tr><td>14K</td><td>585</td><td>58.5%</td><td>about 58.5%</td></tr>
</tbody></table></div>
<p>The rule is always the same: the rate follows the gold content. A 14K piece contains a little more than half the gold of a 24K piece of the same weight, so its gold value is a little more than half.</p>

<h2 id="example">Example: the same weight in three purities</h2>
<p>Here is what 10 grams is worth in gold value alone, using an illustrative 24K rate of ₹78,450 per 10 g. Making charges and GST come on top.</p>
<div class="table-wrap"><table>
<thead><tr><th>Purity</th><th class="num">Rate per 10 g</th><th class="num">Gold value of 10 g</th><th class="num">Pure gold inside</th></tr></thead>
<tbody>
<tr><td>24K (999)</td><td class="num">₹78,450</td><td class="num">₹78,450</td><td class="num">9.99 g</td></tr>
<tr><td>22K (916)</td><td class="num">₹71,860</td><td class="num">₹71,860</td><td class="num">9.16 g</td></tr>
<tr><td>18K (750)</td><td class="num">₹58,838</td><td class="num">₹58,838</td><td class="num">7.50 g</td></tr>
</tbody></table></div>
<p>The difference between 24K and 18K for the same 10 g is almost ₹20,000 in this example – which is why the purity on the bill matters as much as the weight. Try your own numbers in the <a href="/tools/gold-price-calculator">gold price calculator</a>.</p>

<h2 id="resale">Resale and exchange value</h2>
<p>When you sell or exchange old jewellery, the shop tests its purity and pays for the pure gold content, usually at a rate close to the day's 24K rate, minus a deduction that varies by shop. That means:</p>
<ul>
<li>Higher purity gives more value back per gram.</li>
<li>Making charges are not returned – they were paid for design and labour.</li>
<li>Hallmarked jewellery is easier to value, because the purity is already certified.</li>
</ul>
<p>For investment, many buyers therefore prefer 24K coins or bars, while 22K remains the favourite for jewellery that will be worn.</p>

<h2 id="myths">Common myths</h2>
<ul>
<li><strong>"18K is not real gold."</strong> It is – 75% pure gold, with other metals for strength.</li>
<li><strong>"The 22K rate is a fixed discount."</strong> It is a purity calculation, and it moves with the 24K rate every day.</li>
<li><strong>"All shops use the same 22K rate."</strong> They start from different references and margins, so small differences are normal. Compare the purity, weight and making charges, not just the headline rate.</li>
</ul>
HTML,
    'faqs' => [
        ['Is 22K gold the same as 916 gold?', '<p>Yes. 916 means 91.6% gold, which is 22 karat.</p>'],
        ['Why is 24K gold not used for jewellery?', '<p>It is very soft and bends or scratches easily, so it is used mainly for coins and bars.</p>'],
        ['How is the 22K gold rate calculated?', '<p>Usually as 24K rate × 0.916. Some jewellers use a slightly different factor.</p>'],
        ['Is 18K gold real gold?', '<p>Yes. It contains 75% pure gold, mixed with other metals for strength.</p>'],
    ],
    'sources' => ['bis', 'ibja', 'mcx'],
    'related_pages' => [
        ['/live-gold-rate', 'Live gold rate today', '24K, 22K and 18K rates live'],
        ['/tools/gold-price-calculator', 'Gold price calculator', 'Price any purity and weight'],
        ['/bullion-spot-rate-api', 'Bullion spot rate API', 'All three purities as JSON'],
    ],
    'related_posts' => ['jewellery-price-calculation-gst-making-charges', 'mcx-rate-vs-bullion-spot-rate', 'gold-rate-api-india-guide'],
];
