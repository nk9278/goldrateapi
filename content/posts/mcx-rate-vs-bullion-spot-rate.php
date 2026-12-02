<?php
return [
    'slug' => 'mcx-rate-vs-bullion-spot-rate',
    'status' => 'published',
    'title' => 'MCX Rate vs Bullion Spot Rate: Which Gold Rate to Show?',
    'h1' => 'MCX rate vs bullion spot rate: which gold rate should you show?',
    'description' => 'The difference between the MCX gold rate and the bullion spot rate in India, why they differ during the day, and which one jewellers and apps should show.',
    'cluster' => 'rates-explained',
    'keywords' => ['mcx rate vs spot rate', 'mcx gold rate vs market rate', 'bullion spot rate', 'difference between mcx and spot gold price'],
    'published' => '2026-12-02',
    'updated' => '2026-12-02',
    'answer' => 'The <strong>MCX rate</strong> is the gold price discovered on the MCX commodity exchange, where gold futures trade in rupees. The <strong>bullion spot rate</strong> is the price at which physical gold changes hands between bullion dealers for immediate delivery. They usually move together but can differ by a small premium or discount. Jewellery shops tend to show the spot rate; national apps often show the MCX rate.',
    'body' => <<<'HTML'
<h2 id="mcx">What the MCX gold rate is</h2>
<p>MCX (Multi Commodity Exchange of India) runs a regulated market where traders buy and sell gold <em>futures</em> – contracts to buy or sell gold at a future date. Because thousands of participants trade continuously, the MCX price reacts within seconds to the international gold price and the rupee–dollar rate. It is quoted for 999 purity, in rupees per 10 grams for the main gold contract.</p>
<p>Two things are worth knowing:</p>
<ul>
<li>A futures price is not exactly the price of physical gold today. It includes market expectations up to the contract's expiry.</li>
<li>Contracts expire. When one contract ends, the market moves to the next one, and a good data provider rolls over automatically so your rate does not jump or freeze.</li>
</ul>

<h2 id="spot">What the bullion spot rate is</h2>
<p>The spot rate is the price of <strong>physical gold for immediate delivery</strong>, quoted by bullion dealers who supply jewellers. Dealers watch the exchange price but also price in local demand, supply, transport and their own margin. In wedding season, for example, physical demand can push the spot rate above the exchange-linked price; in slow periods it can sit below.</p>
<p>Because this is the rate a jeweller actually pays, it is also the rate local customers tend to hear and compare.</p>

<h2 id="compare">Side-by-side comparison</h2>
<div class="table-wrap"><table>
<thead><tr><th>Aspect</th><th>MCX Exchange Rate</th><th>Bullion Spot Rate</th></tr></thead>
<tbody>
<tr><td>What it measures</td><td>Exchange price of gold futures</td><td>Physical gold for immediate delivery</td></tr>
<tr><td>Who sets it</td><td>Trading on the exchange</td><td>Bullion dealers in the physical market</td></tr>
<tr><td>Changes</td><td>Every second in trading hours</td><td>Follows the exchange, plus a local premium/discount</td></tr>
<tr><td>Same across India?</td><td>Yes</td><td>Varies slightly by market</td></tr>
<tr><td>Best for</td><td>Apps, portals, fintech, national brands</td><td>Jewellery shops and local buyers</td></tr>
<tr><td>GoldRateAPI parameter</td><td><code>type=mcx</code></td><td><code>type=spot</code></td></tr>
</tbody></table></div>

<h2 id="why-differ">Why the two rates differ during the day</h2>
<p>Think of the MCX rate as the national reference and the spot rate as the local shelf price. The gap between them – sometimes a few hundred rupees per 10 grams – comes from:</p>
<ol>
<li><strong>Futures vs physical.</strong> A futures price includes the cost of holding gold until expiry.</li>
<li><strong>Local demand.</strong> Festivals and weddings raise physical demand.</li>
<li><strong>Supply and logistics.</strong> Getting physical bars to a city costs money.</li>
<li><strong>Timing.</strong> Physical market references are often set a few times a day, while the exchange moves every second.</li>
</ol>
<p>GoldRateAPI's Bullion Spot Rate handles the timing issue by anchoring to the physical market reference several times during the day and moving with the live exchange price in between. So it stays current without losing its link to the physical market. Both rates exclude GST.</p>

<h2 id="which">Which rate should you show?</h2>
<ul>
<li><strong>Jewellery shop website or showroom display:</strong> the <a href="/bullion-spot-rate-api">Bullion Spot Rate</a>. It matches what customers hear locally.</li>
<li><strong>Gold savings, loan or investment app:</strong> the <a href="/mcx-gold-rate-api">MCX Exchange Rate</a> as a neutral, verifiable benchmark – or both.</li>
<li><strong>News or comparison portal:</strong> both, clearly labelled, so readers understand the difference.</li>
<li><strong>Billing software:</strong> the rate your shop actually prices with – usually spot, plus your margin.</li>
</ul>
<p>Whatever you choose, label it clearly: "Bullion spot rate, excluding GST, updated 4:15 PM" is far better than a bare number.</p>

<h2 id="closed">What happens when the market is closed?</h2>
<p>Outside trading hours and on exchange holidays, prices stop moving. A good API returns the last rate with its time instead of an error. GoldRateAPI does this for both rate types and adds <code>"stale": true</code> only if a rate could not be refreshed when it should have been.</p>

<h2 id="try">See both rates live</h2>
<p>Compare the two side by side on our <a href="/live-gold-rate">live gold rate page</a>, or fetch both in one call with <code>type=both</code> – it counts as a single hit.</p>
<h2 id="both-response">Getting both rates in one call</h2>
<p>If you want to show market context, fetch both types in a single request. The response contains one object for each:</p>
<div class="code"><pre>GET /api/v1/rates?type=both

{
  "success": true,
  "data": {
    "spot": { "type": "spot", "gold": { "24k": 78450, "22k": 71860, ... }, ... },
    "mcx":  { "type": "mcx",  "gold": { "24k": 78210, "22k": 71640, ... }, ... }
  }
}</pre></div>
<p class="hint">Illustrative numbers. Both objects have the same structure, so the same display code works for either.</p>

<h2 id="day">A typical day, illustrated</h2>
<div class="table-wrap"><table>
<thead><tr><th>Time</th><th>What happens</th><th>Effect</th></tr></thead>
<tbody>
<tr><td>Morning</td><td>Exchange opens; physical market sets its first reference</td><td>Both rates update; spot may open at a premium or discount</td></tr>
<tr><td>Day</td><td>Exchange price moves with global gold and the rupee</td><td>Both rates move together; the gap stays roughly steady</td></tr>
<tr><td>Afternoon / evening</td><td>Physical market reference is refreshed</td><td>The gap between spot and MCX can widen or narrow</td></tr>
<tr><td>Night / holidays</td><td>Exchange closed</td><td>Last rates are returned with their update time</td></tr>
</tbody></table></div>

<h2 id="mistakes">Mistakes to avoid</h2>
<ul>
<li><strong>Calling an exchange price the "shop rate".</strong> Label each rate with its type.</li>
<li><strong>Mixing types on one page</strong> without saying which is which.</li>
<li><strong>Comparing a rate excluding GST with a bill including GST.</strong> Always compare like with like.</li>
<li><strong>Showing a rate without a time.</strong> In a moving market, the time is part of the information.</li>
</ul>
HTML,
    'faqs' => [
        ['Why is the MCX gold rate different from my jeweller\'s rate?', '<p>Your jeweller buys physical gold at the spot rate, then adds GST, making charges and margin. The MCX rate is an exchange price for futures, so it will rarely match a shop bill.</p>'],
        ['Is the spot rate higher than the MCX rate?', '<p>Not always. It can be above (strong physical demand) or below (weak demand) the exchange-linked price.</p>'],
        ['Do both rates exclude GST?', '<p>Yes. Both rate types from GoldRateAPI exclude GST, making charges and margin.</p>'],
        ['Can I get both rates in one API call?', '<p>Yes. Use <code>type=both</code>; it counts as one hit.</p>'],
    ],
    'sources' => ['mcx', 'ibja', 'rbi'],
    'related_pages' => [
        ['/mcx-gold-rate-api', 'MCX gold rate API', 'Exchange benchmark rate as JSON'],
        ['/bullion-spot-rate-api', 'Bullion spot rate API', 'Physical market rate as JSON'],
        ['/live-gold-rate', 'Live gold rate today', 'Both rates side by side'],
    ],
    'related_posts' => ['24k-vs-22k-vs-18k-gold-rate', 'gold-rate-api-india-guide', 'show-live-gold-rate-on-jewellery-website'],
];
