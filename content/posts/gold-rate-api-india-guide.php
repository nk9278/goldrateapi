<?php
return [
    'slug' => 'gold-rate-api-india-guide',
    'status' => 'published',
    'title' => 'Gold Rate API in India: How It Works & How to Choose',
    'h1' => 'Gold rate API in India: what it is, how it works and how to choose one',
    'description' => 'What a gold rate API is, where Indian gold rates come from, what a good API response looks like, pricing models and a checklist to choose the right provider.',
    'cluster' => 'gold-rate-api',
    'keywords' => ['gold rate api', 'what is gold rate api', 'gold price api india', 'live gold rate api'],
    'published' => '2026-12-02',
    'updated' => '2026-12-02',
    'answer' => 'A <strong>gold rate API</strong> is a web service that returns the current gold (and usually silver) price as structured data, so a website, app or billing system can show the rate automatically instead of someone typing it every morning. In India, a good gold rate API gives 24K, 22K and 18K rates in rupees, states clearly whether GST is included, shows when the rate was last updated, and keeps working when the market is closed.',
    'body' => <<<'HTML'
<h2 id="why">Why businesses use a gold rate API</h2>
<p>Gold prices in India change many times a day. A jewellery website that shows yesterday's rate loses trust the moment a customer compares it with the market. Updating the rate by hand is slow, easy to forget and impossible to do every few minutes. An API solves this: your system asks for the rate, gets an answer in under a second, and shows it.</p>
<p>Typical users are:</p>
<ul>
<li><strong>Jewellery shops</strong> that want a "today's gold rate" box on their website and the same rate on their billing screen.</li>
<li><strong>Web agencies and developers</strong> building jewellery websites and apps for clients.</li>
<li><strong>Gold loan, savings scheme and fintech apps</strong> that convert money into grams of gold.</li>
<li><strong>News and comparison portals</strong> that publish daily rate tables.</li>
</ul>

<h2 id="sources">Where Indian gold rates come from</h2>
<p>There is no single "official" retail gold price in India. Rates come from a few connected sources:</p>
<div class="table-wrap"><table>
<thead><tr><th>Source</th><th>What it is</th><th>How it is used</th></tr></thead>
<tbody>
<tr><td>MCX</td><td>The Multi Commodity Exchange, where gold and silver futures trade in rupees</td><td>National, transparent benchmark that moves every second in market hours</td></tr>
<tr><td>Bullion (spot) market</td><td>Physical gold bought and sold by bullion dealers for immediate delivery</td><td>Closest to the rate a local jeweller pays; can carry a premium or discount to MCX</td></tr>
<tr><td>Association benchmark rates</td><td>Reference rates published at fixed times of day by industry bodies such as IBJA</td><td>Used as a daily reference by many jewellers and some financial products</td></tr>
</tbody></table></div>
<p>Behind all of them sit the international gold price (in US dollars), the rupee–dollar exchange rate and import duty. We explain the difference between the first two in detail in <a href="/blog/mcx-rate-vs-bullion-spot-rate">MCX rate vs bullion spot rate</a>.</p>

<h2 id="how">How a gold rate API works</h2>
<p>The provider collects the price from its source, converts it into the units people use in India and serves it from a URL called an <em>endpoint</em>. Your website calls that endpoint with a secret <em>API key</em> and receives JSON – a simple text format every programming language can read. A typical request looks like this:</p>
<div class="code"><pre>GET https://goldrateapi.in/api/v1/rates?type=spot
X-API-Key: YOUR_API_KEY</pre></div>
<p>And a good response contains everything you need to display the rate without extra maths:</p>
<div class="code"><pre>{
  "success": true,
  "data": {
    "type": "spot",
    "currency": "INR",
    "gst": "excluded",
    "gold": { "unit": "10 g", "24k": 78450, "22k": 71860, "18k": 58840,
              "per_gram": { "24k": 7845, "22k": 7186, "18k": 5884 } },
    "silver": { "unit": "1 kg", "rate": 92300, "per_gram": 92.3 },
    "updated_at": "2026-12-02T17:45:05+05:30",
    "stale": false
  }
}</pre></div>
<p class="hint">Numbers above are illustrative.</p>

<h2 id="checklist">What to look for: a 9-point checklist</h2>
<ol>
<li><strong>Indian units.</strong> Gold per 10 g and per gram, silver per kg. If you must convert troy ounces and dollars yourself, every page view becomes a calculation risk.</li>
<li><strong>All three purities.</strong> 24K (999), 22K (916) and 18K (750). Most jewellery in India is 22K.</li>
<li><strong>Clear GST status.</strong> The response should say whether GST is included. Rates for display are usually excluding GST.</li>
<li><strong>Update time.</strong> An <code>updated_at</code> field so you can show "updated 5:45 PM" and detect old data.</li>
<li><strong>Behaviour when markets are closed.</strong> The API should return the last rate, not an error or zero.</li>
<li><strong>Rate type choice.</strong> Exchange-linked and spot-market rates suit different businesses. A provider that offers both lets you switch without rewriting code.</li>
<li><strong>Fair limits.</strong> Hit-based plans with a real free tier, clear 429 errors when you cross a limit, and no surprise overage bills.</li>
<li><strong>Key security.</strong> Domain locking for keys used in browsers, and the ability to regenerate a key if it leaks.</li>
<li><strong>Support in your time zone.</strong> When a rate looks wrong at 10 AM, you need an answer the same morning.</li>
</ol>

<h2 id="pricing">How gold rate APIs are priced</h2>
<p>Most APIs charge by the number of requests ("hits") per month. A website that refreshes the rate every minute, all day, uses about 43,000 hits a month; every 10 minutes is about 4,300. The trick is <strong>server-side caching</strong>: your server fetches the rate once a minute and shows the cached copy to every visitor, so hits do not grow with traffic. Use our <a href="/tools/api-hits-calculator">API hits calculator</a> to estimate your plan, and compare plans on the <a href="/pricing">pricing page</a>.</p>

<h2 id="mistakes">Common mistakes to avoid</h2>
<ul>
<li><strong>Calling the API on every page view</strong> from the browser on a busy site. Cache on the server instead.</li>
<li><strong>Showing a blank or zero rate</strong> when a call fails. Keep the last good rate and show its time.</li>
<li><strong>Mixing GST-inclusive and exclusive numbers</strong> on the same page. Label clearly.</li>
<li><strong>Hard-coding a key in a public mobile app.</strong> Route the call through your own server.</li>
<li><strong>Forgetting purity maths.</strong> If your provider only gives 24K, you will have to calculate 22K and 18K yourself – and explain the method to customers. See <a href="/blog/24k-vs-22k-vs-18k-gold-rate">24K vs 22K vs 18K gold</a>.</li>
</ul>

<h2 id="start">Getting started in five minutes</h2>
<ol>
<li><a href="/signup">Sign up with your mobile number</a> – your free key (1,000 hits a month) is created instantly.</li>
<li>Open <strong>Dashboard → Get code</strong> and pick your language. The code already contains your key.</li>
<li>Paste it into your site, or follow the step-by-step guide to <a href="/blog/show-live-gold-rate-on-jewellery-website">show a live gold rate on a jewellery website</a>.</li>
</ol>
HTML,
    'faqs' => [
        ['Is there a free gold rate API in India?', '<p>Yes. GoldRateAPI has a free plan with 1,000 hits every month, no card needed. That is enough for testing and for small sites that cache the rate.</p>'],
        ['Do gold rate APIs include GST?', '<p>It depends on the provider. GoldRateAPI returns all rates excluding GST and says so in every response with <code>"gst": "excluded"</code>.</p>'],
        ['How often should my website refresh the gold rate?', '<p>Every 1 to 5 minutes is plenty for a jewellery website. Fetch on the server and cache, so the number of visitors does not change your API usage.</p>'],
        ['Which is better, MCX rate or spot rate?', '<p>Jewellery shops usually prefer the spot (physical market) rate; national apps and portals often use the MCX rate as a neutral benchmark. Many show both.</p>'],
    ],
    'sources' => ['mcx', 'ibja', 'rbi', 'owasp'],
    'related_pages' => [
        ['/', 'Gold rate API', 'Live MCX and spot rates as JSON'],
        ['/pricing', 'Pricing', 'Free 1,000 hits, paid from ₹299'],
        ['/docs', 'API documentation', 'Endpoint, response and errors'],
    ],
    'related_posts' => ['show-live-gold-rate-on-jewellery-website', 'mcx-rate-vs-bullion-spot-rate', '24k-vs-22k-vs-18k-gold-rate'],
];
