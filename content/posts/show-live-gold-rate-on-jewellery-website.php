<?php
return [
    'slug' => 'show-live-gold-rate-on-jewellery-website',
    'status' => 'published',
    'title' => 'How to Show a Live Gold Rate on a Jewellery Website',
    'h1' => 'How to show a live gold rate on a jewellery website (step by step)',
    'description' => 'Step-by-step guide to add a live gold and silver rate to a jewellery website: choose a rate type, widget or server code, caching, design and GST labels.',
    'cluster' => 'jewellery-website',
    'keywords' => ['how to show live gold rate on website', 'gold rate on jewellery website', 'live gold rate website'],
    'published' => '2026-12-02',
    'updated' => '2026-12-02',
    'answer' => 'To show a live gold rate on a jewellery website, get a gold rate API key, decide between the bullion spot rate and the MCX rate, then either paste a ready-made widget (quickest) or fetch the rate on your server and cache it for 60 seconds (best for busy sites). Always label the rate "excluding GST" and show when it was last updated.',
    'body' => <<<'HTML'
<h2 id="why">Why the gold rate box matters</h2>
<p>On most jewellery websites the "today's gold rate" box is one of the first things visitors look for. Customers use it to decide whether today is a good day to buy, and to check that your shop is fair. A rate that is clearly live – with a time next to it – builds trust. A rate that is two days old does the opposite.</p>

<h2 id="decide">Step 1: Decide which rate to show</h2>
<div class="table-wrap"><table>
<thead><tr><th>Option</th><th>Best for</th><th>API parameter</th></tr></thead>
<tbody>
<tr><td>Bullion Spot Rate</td><td>Jewellery shops – closest to the local physical market rate customers hear</td><td><code>type=spot</code></td></tr>
<tr><td>MCX Exchange Rate</td><td>National brands, apps and portals that want a neutral benchmark</td><td><code>type=mcx</code></td></tr>
<tr><td>Both</td><td>Sites that want to show market context side by side</td><td><code>type=both</code> (one hit)</td></tr>
</tbody></table></div>
<p>Not sure? Read <a href="/blog/mcx-rate-vs-bullion-spot-rate">MCX rate vs bullion spot rate</a>. You can change the type later without changing your plan.</p>

<h2 id="method">Step 2: Choose widget or server code</h2>
<p>There are two ways to put the rate on your pages:</p>
<ul>
<li><strong>Widget (no coding).</strong> Paste two lines of HTML. The rate loads in the visitor's browser and refreshes itself. Perfect for small sites and WordPress or Shopify page builders. Every page view uses a hit, so it suits sites with modest traffic. See the <a href="/gold-rate-widget">gold rate widget</a>.</li>
<li><strong>Server code with cache (recommended).</strong> Your server fetches the rate, saves it for 60 seconds and shows the saved copy to every visitor. Your API usage stays flat no matter how many people visit. Ready code is available for <a href="/integrations/php">PHP</a>, <a href="/integrations/wordpress">WordPress</a> and <a href="/integrations/flutter">Flutter apps</a>.</li>
</ul>

<h2 id="setup">Step 3: Set up your key</h2>
<ol>
<li><a href="/signup">Sign up with your mobile number</a>. Your free key is created automatically.</li>
<li>In <strong>Dashboard → API keys</strong>, add your website domain under <em>Allowed domains</em>. This stops anyone else from using your key in their browser.</li>
<li>In <strong>Dashboard → Get code</strong>, choose your rate type and language and copy the code – your key is already inside.</li>
</ol>

<h2 id="cache">Step 4: Cache and fall back</h2>
<p>If you use server code, two habits keep your site fast and reliable:</p>
<ul>
<li><strong>Cache for 30–60 seconds.</strong> Gold rates do not need second-by-second updates on a shop website. One minute of caching reduces usage to at most 1,440 calls a day.</li>
<li><strong>Keep the last good rate.</strong> If a call fails, show the last saved rate with its time instead of an empty box. GoldRateAPI also does this on its side and marks old data with <code>"stale": true</code>.</li>
</ul>

<h2 id="design">Step 5: Design the rate box</h2>
<p>A good rate box is small, readable on a phone and honest. We recommend:</p>
<ul>
<li>Show <strong>22K first</strong> – it is what most customers buy – then 24K, 18K and silver.</li>
<li>Use the unit customers expect: <strong>per 10 grams</strong> for gold and <strong>per kg</strong> for silver. Add per-gram values if you sell light jewellery.</li>
<li>Add a small line: <em>"Rates exclude GST and making charges. Updated 11:32 AM."</em></li>
<li>Link the box to a full rate page or your product catalogue.</li>
</ul>
<p>You can see a working example on our own <a href="/live-gold-rate">live gold rate page</a>, which uses exactly this approach.</p>

<h2 id="prices">Step 6 (optional): Calculate product prices</h2>
<p>Once the rate is live, you can calculate product prices automatically: <em>weight × rate + making charges + GST</em>. Many shops keep the calculation simple and transparent on the product page. The exact formula, including how GST applies to making charges, is explained in <a href="/blog/jewellery-price-calculation-gst-making-charges">how jewellery price is calculated in India</a>, and you can try it in our <a href="/tools/gold-price-calculator">gold price calculator</a>.</p>

<h2 id="checklist">Launch checklist</h2>
<div class="table-wrap"><table>
<thead><tr><th>Check</th><th>Why</th></tr></thead>
<tbody>
<tr><td>Domain added to the key</td><td>Stops key misuse from other websites</td></tr>
<tr><td>"Excluding GST" label visible</td><td>Avoids confusion at the counter</td></tr>
<tr><td>Update time shown</td><td>Proves the rate is live</td></tr>
<tr><td>Looks right on a phone</td><td>Most visitors are on mobile</td></tr>
<tr><td>Cache in place (server code)</td><td>Keeps usage and costs low</td></tr>
<tr><td>Fallback tested</td><td>No blank box if the network blips</td></tr>
</tbody></table></div>
<h2 id="code">Minimal server code (PHP)</h2>
<p>This is the smallest useful version: fetch, cache for 60 seconds, fall back to the last copy. Full versions are in the <a href="/integrations/php">PHP guide</a>.</p>
<div class="code"><pre>$cache = __DIR__ . '/rates.json';
if (!is_file($cache) || time() - filemtime($cache) > 60) {
    $ch = curl_init('https://goldrateapi.in/api/v1/rates?type=spot');
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 8,
        CURLOPT_HTTPHEADER => ['X-API-Key: YOUR_API_KEY']]);
    $res = json_decode((string) curl_exec($ch), true);
    if (!empty($res['success'])) file_put_contents($cache, json_encode($res['data']));
}
$r = json_decode((string) @file_get_contents($cache), true);</pre></div>

<h2 id="problems">Common problems and fixes</h2>
<div class="table-wrap"><table>
<thead><tr><th>Problem</th><th>Likely cause</th><th>Fix</th></tr></thead>
<tbody>
<tr><td>Widget shows "not allowed"</td><td>Your domain is not in the key's allowed list</td><td>Add the domain (without https://) in Dashboard → API keys</td></tr>
<tr><td>Rate never changes</td><td>Cache file not refreshing, or market closed</td><td>Check folder write permission; check <code>updated_at</code></td></tr>
<tr><td>401 error</td><td>Key missing or mistyped</td><td>Copy the key again from the dashboard</td></tr>
<tr><td>429 error</td><td>Monthly or per-minute limit reached</td><td>Add caching or upgrade the plan</td></tr>
<tr><td>Rate differs from a nearby shop</td><td>Different rate type or the shop's margin</td><td>Label your rate type; add your margin if needed</td></tr>
</tbody></table></div>

<h2 id="next">What to do next</h2>
<p>Once the rate box is live, the natural next step is automatic product prices. Store each product's net weight, purity and making charge, then calculate the price from the live rate when the page loads. Customers see prices that always match today's rate, and your staff never update price tags by hand again.</p>
HTML,
    'faqs' => [
        ['Can I show the gold rate on WordPress without a plugin?', '<p>Yes. Use the small <code>[gold_rates]</code> shortcode from our <a href="/integrations/wordpress">WordPress guide</a> or paste the widget in a Custom HTML block.</p>'],
        ['How many API hits will my jewellery website need?', '<p>With server-side caching of 1 minute, at most about 43,000 hits a month; with 5 minutes, about 8,700. A widget uses one hit per page view plus refreshes.</p>'],
        ['Should I show 22K or 24K first?', '<p>22K first for jewellery shops, because most Indian jewellery is 22K. Investment-focused sites often lead with 24K.</p>'],
    ],
    'sources' => ['mdn', 'php', 'wp', 'gsearch'],
    'related_pages' => [
        ['/for/jewellers', 'Gold rate API for jewellers', 'Use cases and plans for shops'],
        ['/gold-rate-widget', 'Gold rate widget', 'Two lines, no coding'],
        ['/integrations', 'Integrations', 'PHP, WordPress, Flutter'],
    ],
    'related_posts' => ['gold-rate-api-india-guide', 'jewellery-price-calculation-gst-making-charges', 'mcx-rate-vs-bullion-spot-rate'],
];
