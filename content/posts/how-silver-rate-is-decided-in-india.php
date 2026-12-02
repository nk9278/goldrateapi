<?php
return [
    'slug' => 'how-silver-rate-is-decided-in-india',
    'status' => 'published',
    'title' => 'How the Silver Rate Is Decided in India (Explained)',
    'h1' => 'How the silver rate is decided in India',
    'description' => 'What moves the silver price in India – international prices, the rupee, import duty, MCX trading and industrial demand – and how to show the live silver rate.',
    'cluster' => 'silver-platinum',
    'keywords' => ['how silver rate is decided in india', 'silver price india factors', 'silver rate per kg', 'why silver price changes'],
    'published' => '2026-12-02',
    'updated' => '2026-12-02',
    'answer' => 'The silver rate in India is set by the <strong>international silver price</strong> (in US dollars per ounce), converted at the <strong>rupee–dollar exchange rate</strong>, plus <strong>import duty</strong> and local premiums. Silver futures trade on MCX in rupees per kg, which acts as the live national benchmark. Because silver is also an industrial metal, it usually moves faster than gold.',
    'body' => <<<'HTML'
<h2 id="global">1. The international silver price</h2>
<p>India imports most of the silver it uses, so the starting point is the global price, quoted in US dollars per troy ounce (31.1 grams). That price reacts to interest rates, the strength of the US dollar, investor demand and, unlike gold, factory demand.</p>

<h2 id="rupee">2. The rupee–dollar exchange rate</h2>
<p>The dollar price is converted into rupees. If the rupee weakens against the dollar, silver becomes more expensive in India even if the global price does not move. The Reserve Bank of India publishes reference exchange rates every working day.</p>

<h2 id="duty">3. Import duty and taxes</h2>
<p>The government charges customs duty on imported silver, set in the Union Budget, and GST applies when silver is sold. Changes in duty move the Indian price immediately. Rates shown on GoldRateAPI exclude GST.</p>

<h2 id="mcx">4. MCX trading</h2>
<p>Silver futures trade on MCX in rupees per kilogram. This price combines everything above and updates every second in trading hours, so it is the most widely followed live silver price in the country. Physical dealers then add or subtract a small premium based on local demand, giving the bullion spot rate.</p>

<h2 id="industry">5. Industrial demand</h2>
<p>Around half of global silver demand comes from industry – electronics, solar panels, batteries and medical uses. When industrial activity is strong, silver can rise faster than gold; when it slows, silver can fall faster. This is why silver is often described as more <strong>volatile</strong> than gold.</p>

<h2 id="summary">Summary of what moves silver</h2>
<div class="table-wrap"><table>
<thead><tr><th>Factor</th><th>Effect on Indian silver price</th></tr></thead>
<tbody>
<tr><td>Global silver price rises</td><td>Indian price rises</td></tr>
<tr><td>Rupee weakens vs dollar</td><td>Indian price rises</td></tr>
<tr><td>Import duty increased</td><td>Indian price rises</td></tr>
<tr><td>Strong industrial demand</td><td>Usually supports higher prices</td></tr>
<tr><td>Festival and wedding season</td><td>Physical premium can rise locally</td></tr>
</tbody></table></div>

<h2 id="units">Per kg, per gram and purity</h2>
<p>The market quotes silver per kilogram for 999 purity. Silver jewellery and articles are often sold per gram and may be 925 (sterling) or lower purity, so shops adjust the rate for purity and add making charges. Divide the per-kg rate by 1,000 for a per-gram rate – GoldRateAPI already gives both values.</p>

<h2 id="show">How to show the live silver rate</h2>
<p>If you sell silver, show the per-kg and per-gram rate with its update time and an "excluding GST" note. The <a href="/silver-rate-api">silver rate API</a> returns silver together with gold in every call, so one integration covers both metals. For setup steps, see <a href="/blog/show-live-gold-rate-on-jewellery-website">how to show a live rate on a jewellery website</a>.</p>
<h2 id="contracts">MCX silver contracts in brief</h2>
<p>MCX offers silver futures in several sizes, from large contracts used by traders and bullion businesses to smaller ones for individual participants. All of them are priced in rupees per kilogram, so their prices move together. Like gold, each contract has an expiry date, and the active price moves to the next contract as expiry approaches. A good rate feed follows the active contract automatically so your website does not show a frozen or jumping number.</p>

<h2 id="purity">Silver purity in India</h2>
<p>The quoted market rate is for <strong>999 silver</strong> (99.9% pure). Products sold to customers are often lower purity:</p>
<div class="table-wrap"><table>
<thead><tr><th>Purity</th><th>Silver content</th><th>Common use</th></tr></thead>
<tbody>
<tr><td>999</td><td>99.9%</td><td>Bars, coins, investment</td></tr>
<tr><td>925 (sterling)</td><td>92.5%</td><td>Jewellery, gifts</td></tr>
<tr><td>900 / 800</td><td>90% / 80%</td><td>Utensils, traditional articles, anklets</td></tr>
</tbody></table></div>
<p>To price a 925 article, multiply the 999 per-gram rate by 0.925, then add making charges and GST. BIS also has a hallmarking standard for silver; check the current rules before you buy or sell hallmarked silver.</p>

<h2 id="example">Worked example (illustrative)</h2>
<p>Suppose the 999 silver rate is ₹92,300 per kg, so ₹92.30 per gram. A 50 g sterling (925) silver bracelet would have a silver value of about 50 × 92.30 × 0.925 = <strong>₹4,269</strong>. The shop then adds making charges – often a larger share of the price for silver than for gold, because silver articles are lighter and more labour-intensive – and GST.</p>

<h2 id="volatility">Why silver moves more than gold</h2>
<p>Silver's price can move several percent in a day when industrial news or global interest rate expectations change, while gold usually moves less. For sellers, that means:</p>
<ul>
<li>Refresh the displayed rate more often than once a day.</li>
<li>Show the time next to the rate so customers understand it is live.</li>
<li>Recalculate product prices from the live rate instead of printing fixed price tags.</li>
</ul>

<h2 id="tips">Tips for silver sellers</h2>
<ul>
<li>Show both <strong>per kg</strong> (what the market quotes) and <strong>per gram</strong> (what your customers buy).</li>
<li>State the purity of each product clearly – 999, 925 or lower.</li>
<li>Keep "rates exclude GST" next to the rate to avoid confusion at billing.</li>
<li>Use one source for both gold and silver so both rates update together – see the <a href="/silver-rate-api">silver rate API</a>.</li>
</ul>
HTML,
    'faqs' => [
        ['Why does the silver rate change more than gold?', '<p>Silver has large industrial demand on top of investment demand, so it reacts more to economic news.</p>'],
        ['Is silver priced per kg in India?', '<p>The market quotes per kg for 999 silver. Shops often sell per gram.</p>'],
        ['Does the silver rate include GST?', '<p>Market and API rates are usually quoted excluding GST. GST is added on the bill.</p>'],
    ],
    'sources' => ['mcx', 'rbi', 'gst'],
    'related_pages' => [
        ['/silver-rate-api', 'Silver rate API', 'Live silver per kg and per gram'],
        ['/live-gold-rate', 'Live gold and silver rate', 'See today\'s rates'],
        ['/mcx-gold-rate-api', 'MCX rate API', 'Exchange-linked gold and silver'],
    ],
    'related_posts' => ['mcx-rate-vs-bullion-spot-rate', 'gold-rate-api-india-guide'],
];
