<?php
return [
    'slug' => 'jewellery-price-calculation-gst-making-charges',
    'status' => 'published',
    'title' => 'Jewellery Price Calculation in India: Making Charges & GST',
    'h1' => 'How jewellery price is calculated in India: gold rate, making charges and GST',
    'description' => 'The formula behind a gold jewellery bill in India – gold value, making charges, hallmarking and GST (3% and 5%) – with a worked example and a free calculator.',
    'cluster' => 'pricing-gst',
    'keywords' => ['how jewellery price is calculated in india', 'gold jewellery price formula', 'gst on gold jewellery', 'making charges gst'],
    'published' => '2026-12-02',
    'updated' => '2026-12-02',
    'answer' => 'A gold jewellery price in India is calculated as <strong>gold value (weight × today\'s rate for that purity) + making charges + GST</strong>, plus a small hallmarking charge. GST on gold is 3%. When making charges are part of the jewellery sale they are usually taxed with it; when billed separately as a making (job-work) service, 5% GST applies to them.',
    'body' => <<<'HTML'
<h2 id="formula">The basic formula</h2>
<div class="code"><pre>Price = Gold value + Making charges + GST (+ hallmarking)

Gold value     = Net gold weight (g) × Rate per gram for that purity
Making charges = % of gold value  OR  ₹ per gram  OR  a fixed amount</pre></div>
<p>Each part is simple on its own. Confusion usually comes from three places: which purity rate is used, how making charges are quoted, and how GST is applied.</p>

<h2 id="rate">Part 1: The gold rate for the right purity</h2>
<p>Jewellery is rarely 24K. Most Indian jewellery is <strong>22K (916)</strong>, which is 91.6% gold; diamond and studded jewellery is often <strong>18K (750)</strong>, 75% gold. So the shop uses the 22K or 18K rate, not the 24K rate. A common way to derive them is from the 24K rate:</p>
<div class="table-wrap"><table>
<thead><tr><th>Purity</th><th>Gold content</th><th>Rate from 24K (illustrative 24K = ₹78,450 / 10 g)</th></tr></thead>
<tbody>
<tr><td>24K (999)</td><td>99.9%</td><td>₹78,450</td></tr>
<tr><td>22K (916)</td><td>91.6%</td><td>₹78,450 × 0.916 = ₹71,860</td></tr>
<tr><td>18K (750)</td><td>75%</td><td>₹78,450 × 0.75 = ₹58,838</td></tr>
</tbody></table></div>
<p>Shops may use slightly different factors, so the 22K and 18K rates vary a little between jewellers. More in <a href="/blog/24k-vs-22k-vs-18k-gold-rate">24K vs 22K vs 18K gold</a>. A <a href="/">gold rate API</a> can supply all three rates ready-made.</p>

<h2 id="making">Part 2: Making charges</h2>
<p>Making charges pay for design, craftsmanship and the small amount of gold lost while making the piece (sometimes shown separately as "wastage"). Jewellers quote them in three ways:</p>
<ul>
<li><strong>Percentage of gold value</strong> – for example 8% to 25%, depending on design. Machine-made chains are at the low end; intricate handmade or antique pieces at the high end.</li>
<li><strong>Per gram</strong> – for example ₹500 per gram.</li>
<li><strong>Flat amount</strong> – common for very light items.</li>
</ul>
<p>Making charges are often the only part of the price that is negotiable, and they differ most between shops. Always ask how they are calculated.</p>

<h2 id="gst">Part 3: GST</h2>
<p>GST on gold – bars, coins and jewellery – is <strong>3%</strong>. For making charges, how the bill is structured matters:</p>
<ul>
<li>When you buy finished jewellery from a shop, the jewellery is a single sale and the shop commonly charges 3% GST on the total value, making charges included.</li>
<li>When making is billed separately as a service – for example when a goldsmith makes jewellery from your own gold (job work) – 5% GST applies to the making charges.</li>
</ul>
<p>Rules and their interpretation can change, so jewellers should confirm their billing method with their tax advisor and the official GST portal. Our calculator lets you try both ways.</p>

<h2 id="example">Worked example</h2>
<p>A 22K chain weighing 10 g, 22K rate ₹71,860 per 10 g, making charges 12% (all numbers illustrative):</p>
<div class="table-wrap"><table>
<thead><tr><th>Line</th><th class="num">A: GST 3% on total</th><th class="num">B: Making billed separately</th></tr></thead>
<tbody>
<tr><td>Gold value (10 g × ₹7,186)</td><td class="num">₹71,860.00</td><td class="num">₹71,860.00</td></tr>
<tr><td>Making charges (12%)</td><td class="num">₹8,623.20</td><td class="num">₹8,623.20</td></tr>
<tr><td>GST on gold</td><td class="num" rowspan="1">₹2,414.50 (3% of ₹80,483.20)</td><td class="num">₹2,155.80 (3%)</td></tr>
<tr><td>GST on making</td><td class="num">included above</td><td class="num">₹431.16 (5%)</td></tr>
<tr><td><strong>Total</strong></td><td class="num"><strong>₹82,897.70</strong></td><td class="num"><strong>₹83,070.16</strong></td></tr>
</tbody></table></div>
<p>Hallmarking adds a small fixed charge per piece. Try your own numbers in the <a href="/tools/gold-price-calculator">gold price calculator</a>.</p>

<h2 id="hallmark">Check the hallmark</h2>
<p>Gold jewellery sold in India must carry a BIS hallmark with a six-digit HUID (Hallmark Unique Identification) code. The hallmark shows the purity (for example 22K916), so you know which rate should apply. You can verify a HUID with the BIS CARE app.</p>

<h2 id="tips">Tips for buyers and jewellers</h2>
<ul>
<li><strong>Buyers:</strong> compare net gold weight, purity and making charges separately – not just the final price. Ask for a detailed bill.</li>
<li><strong>Jewellers:</strong> show the gold rate, making charges and GST as separate lines on your website and bill. Transparency wins repeat customers.</li>
<li><strong>Websites:</strong> fetch the live rate from an API and calculate product prices automatically, so prices never go out of date. See <a href="/blog/show-live-gold-rate-on-jewellery-website">how to show a live gold rate on a jewellery website</a>.</li>
</ul>
<h2 id="compare">How to compare quotes from two shops</h2>
<p>Two shops can quote very different totals for similar pieces. Break each quote into the same lines before deciding:</p>
<div class="table-wrap"><table>
<thead><tr><th>Line (illustrative)</th><th class="num">Shop A</th><th class="num">Shop B</th></tr></thead>
<tbody>
<tr><td>Net weight</td><td class="num">10.00 g</td><td class="num">9.80 g</td></tr>
<tr><td>22K rate per gram</td><td class="num">₹7,186</td><td class="num">₹7,150</td></tr>
<tr><td>Making charges</td><td class="num">12%</td><td class="num">₹950 / g</td></tr>
<tr><td>Gold value</td><td class="num">₹71,860</td><td class="num">₹70,070</td></tr>
<tr><td>Making amount</td><td class="num">₹8,623</td><td class="num">₹9,310</td></tr>
</tbody></table></div>
<p>Shop B has a lower rate but higher making charges and a lighter piece. Comparing line by line shows what you are really paying for. Also check that both pieces carry the same purity hallmark.</p>

<h2 id="exchange">How old-gold exchange is valued</h2>
<p>When you exchange old jewellery, the shop usually tests its purity, works out the pure gold content and pays for it at a rate close to the day's rate, minus a deduction that varies by shop:</p>
<div class="code"><pre>Exchange value ≈ Net weight × (Purity % ÷ 100) × Today's 24K rate per gram − deduction</pre></div>
<p>Stones, enamel and making charges are not paid back. Hallmarked jewellery is easier to value because its purity is already certified.</p>

<h2 id="bill">What to check on the bill</h2>
<ul>
<li>Gross weight, stone weight (if any) and <strong>net gold weight</strong>.</li>
<li><strong>Purity</strong> and the HUID of each piece.</li>
<li>The <strong>rate per gram</strong> used, and whether it is 22K or 24K.</li>
<li>Making charges shown separately, with the method (% or per gram).</li>
<li>GST shown as separate CGST and SGST lines (or IGST for inter-state sales).</li>
<li>The shop's GSTIN and a proper tax invoice.</li>
</ul>
HTML,
    'faqs' => [
        ['What is the GST on gold jewellery in India?', '<p>3% on the value of gold. Making charges are usually taxed with the jewellery when sold together; making billed separately as a service attracts 5%.</p>'],
        ['Are making charges negotiable?', '<p>Often, yes. They vary by shop and design and are usually the only flexible part of the price.</p>'],
        ['Why does the 22K rate differ between shops?', '<p>Shops start from different reference rates and use slightly different purity factors and margins.</p>'],
        ['Does the gold rate on websites include GST?', '<p>Usually not. GoldRateAPI rates exclude GST and making charges and say so in every response.</p>'],
    ],
    'sources' => ['gst', 'bis', 'ibja'],
    'related_pages' => [
        ['/tools/gold-price-calculator', 'Gold price calculator', 'Try the formula with today\'s rate'],
        ['/for/jewellers', 'For jewellers', 'Show live rates in your shop'],
        ['/live-gold-rate', 'Live gold rate today', '22K and 24K, excluding GST'],
    ],
    'related_posts' => ['24k-vs-22k-vs-18k-gold-rate', 'show-live-gold-rate-on-jewellery-website', 'mcx-rate-vs-bullion-spot-rate'],
];
