<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$u = current_user();
$demoKey = 'YOUR_API_KEY';
if ($u) {
    $st = db()->prepare('SELECT api_key FROM api_keys WHERE user_id = ? AND status = "active" ORDER BY id LIMIT 1');
    $st->execute([$u['id']]);
    $demoKey = $st->fetchColumn() ?: $demoKey;
}
$ep = url('api/v1/rates');

page_head([
    'title' => 'Gold Rate API Documentation – Endpoint, JSON & Code',
    'description' => 'Gold rate API documentation: authentication, MCX and spot rate types, JSON response, errors, limits and code in PHP, JavaScript, Python, Flutter and cURL.',
    'crumbs' => [['Docs', 'docs']],
    'path' => 'docs',
    'nav' => 'docs',
    'schema' => [[
        '@type' => 'TechArticle', 'headline' => 'GoldRateAPI documentation', 'url' => url('docs'),
        'inLanguage' => 'en-IN', 'publisher' => ['@id' => url('#org')], 'author' => ['@id' => url('author/nityanand#person')],
    ]],
    'with_person' => true,
]);
?>
<section class="page-head">
  <div class="wrap">
    <?= crumbs_html([['Docs', 'docs']]) ?>
    <h1>Gold rate <span class="hl">API documentation</span></h1>
    <p>Everything you need to show live gold, silver and platinum rates. One endpoint, one header, clean JSON.</p>
  </div>
</section>

<section style="padding-bottom:80px">
  <div class="wrap docs-layout">
    <nav class="docs-nav" aria-label="Docs sections">
      <a href="#quick-start">Quick start</a>
      <a href="#auth">Authentication</a>
      <a href="#whitelist">Whitelist</a>
      <a href="#endpoint">Endpoint</a>
      <a href="#types">Rate types</a>
      <a href="#response">Response</a>
      <a href="#errors">Errors</a>
      <a href="#limits">Limits &amp; headers</a>
      <a href="#code">Code examples</a>
      <a href="#widget">Website widget</a>
      <a href="#best">Best practices</a>
    </nav>
    <div class="prose" style="min-width:0">
      <?php answer_block('How do I call the gold rate API?', 'Send <code>GET /api/v1/rates?type=spot</code> (or <code>mcx</code> or <code>both</code>) with your key in the <code>X-API-Key</code> header. The JSON response holds 24K, 22K and 18K gold per 10 g and per gram, silver per kg and per gram, the update time and your remaining hits. All rates exclude GST.', ['Base URL: ' . e(url('api/v1/rates')), 'Auth: X-API-Key header', 'Errors: 400, 401, 403, 429, 503']); ?>
      <h2 id="quick-start">Quick start</h2>
      <ol>
        <li><a href="/signup">Sign up with your mobile number</a> – your free API key is created automatically.</li>
        <li>Call the endpoint with your key in the <code>X-API-Key</code> header.</li>
        <li>Show the rates on your website or app. All rates are in rupees and <strong>exclude GST</strong>.</li>
      </ol>

      <h2 id="auth">Authentication</h2>
      <p>Send your key in the <code>X-API-Key</code> header. You can also use <code>Authorization: Bearer YOUR_API_KEY</code>, or the <code>api_key</code> query parameter (not recommended, as URLs get logged).</p>

      <h2 id="whitelist">Whitelist (required)</h2>
      <p>For security, every key works only from places you allow:</p>
      <ul>
        <li><strong>Server calls</strong> (PHP, Node, Python, your app's backend) must come from an <strong>allowed server IP</strong>. Find your server's IP by running <code>curl <?= e(url('api/v1/myip')) ?></code> on that server.</li>
        <li><strong>Browser calls</strong> (widget or JavaScript) must come from an <strong>allowed domain</strong>.</li>
      </ul>
      <p>Add both under <em>Dashboard → API keys</em>. A key with an empty whitelist returns <code>403</code>.</p>

      <h2 id="endpoint">Endpoint</h2>
      <div class="endpoint"><span class="method">GET</span><?= e($ep) ?></div>
      <div class="table-wrap mt1"><table>
        <thead><tr><th>Parameter</th><th>Values</th><th>Default</th><th>Description</th></tr></thead>
        <tbody><tr><td><code>type</code></td><td><code>spot</code>, <code>mcx</code>, <code>both</code></td><td><code>spot</code></td><td>Which rate to return. <code>both</code> returns both rate types in one call (counts as 1 hit).</td></tr></tbody>
      </table></div>

      <h2 id="types">Rate types</h2>
      <div class="table-wrap"><table>
        <thead><tr><th>type</th><th>Name</th><th>What it is</th></tr></thead>
        <tbody>
          <?php foreach (RATE_TYPES as $t => $info): ?>
            <tr><td><code><?= $t ?></code></td><td><strong><?= e($info['label']) ?></strong></td><td><?= e($info['desc']) ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table></div>
      <p class="mt1">Units: gold and platinum per <strong>10 grams</strong>, silver per <strong>1 kg</strong>. Each metal also has a <code>per_gram</code> value. Purity: 24K = 999, 22K = 916, 18K = 750.</p>

      <h2 id="response">Response</h2>
      <div class="code"><div class="code-head"><span>200 OK · application/json</span></div>
<pre>{
  "success": true,
  "data": {
    "type": "spot",
    "type_label": "Bullion Spot Rate",
    "currency": "INR",
    "gst": "excluded",
    "gold": {
      "unit": "10 g",
      "24k": 78450,
      "22k": 71860,
      "18k": 58840,
      "per_gram": { "24k": 7845, "22k": 7186, "18k": 5884 }
    },
    "silver": { "unit": "1 kg", "rate": 92300, "per_gram": 92.3 },
    "updated_at": "2026-12-02T17:45:05+05:30",
    "stale": false
  },
  "usage": { "plan": "free", "monthly_limit": 1000, "used": 12, "remaining": 988 }
}</pre></div>
      <p class="mt1">With <code>type=both</code>, <code>data</code> contains two objects: <code>data.spot</code> and <code>data.mcx</code>. <code>stale</code> becomes <code>true</code> if the rate could not be refreshed for more than 2 minutes – the last known rate is returned so your site never breaks. A <code>platinum</code> object is included whenever platinum rates are available.</p>

      <h2 id="errors">Errors</h2>
      <div class="table-wrap"><table>
        <thead><tr><th>HTTP</th><th>error</th><th>Meaning</th></tr></thead>
        <tbody>
          <tr><td>400</td><td><code>invalid_type</code></td><td><code>type</code> must be spot, mcx or both.</td></tr>
          <tr><td>401</td><td><code>invalid_api_key</code></td><td>Key missing, wrong or revoked.</td></tr>
          <tr><td>403</td><td><code>ip_not_whitelisted</code> / <code>ip_not_allowed</code></td><td>Server call from an IP that is not in the key's whitelist. The response includes <code>your_ip</code>.</td></tr>
          <tr><td>403</td><td><code>domain_not_whitelisted</code> / <code>domain_not_allowed</code></td><td>Browser call from a domain that is not in the key's whitelist.</td></tr>
          <tr><td>403</td><td><code>account_blocked</code></td><td>Account blocked – contact support.</td></tr>
          <tr><td>429</td><td><code>monthly_limit_reached</code></td><td>All hits of your plan used this month. Upgrade or wait for the 1st.</td></tr>
          <tr><td>429</td><td><code>too_many_requests</code></td><td>Per-minute limit crossed. See <code>Retry-After</code>.</td></tr>
          <tr><td>503</td><td><code>rates_unavailable</code></td><td>Temporary issue. Retry after a few seconds.</td></tr>
        </tbody>
      </table></div>
      <div class="code mt1"><pre>{ "success": false, "error": "monthly_limit_reached", "message": "You have used all 1000 hits ...", "upgrade_url": "<?= e(url('pricing')) ?>" }</pre></div>

      <h2 id="limits">Limits &amp; headers</h2>
      <p>Every successful call counts as one hit. Failed calls are not counted. Monthly hits reset on the 1st of every month.</p>
      <div class="table-wrap"><table>
        <thead><tr><th>Plan</th><th class="num">Hits / month</th><th class="num">Requests / minute</th></tr></thead>
        <tbody><?php foreach (all_plans() as $p): ?><tr><td><?= e($p['name']) ?></td><td class="num"><?= inr($p['monthly_hits']) ?></td><td class="num"><?= (int)$p['per_minute'] ?></td></tr><?php endforeach; ?></tbody>
      </table></div>
      <p class="mt1">Response headers: <code>X-RateLimit-Limit</code> (monthly hits), <code>X-Hits-Remaining</code>, <code>X-Plan</code>.</p>

      <h2 id="code">Code examples</h2>
      <?php if ($u): ?><p>Your own API key is already filled in below.</p><?php else: ?><p>Replace <code>YOUR_API_KEY</code> with your key. <a href="/signup">Get a free key</a>.</p><?php endif; ?>
      <?php snippet_box($demoKey, 'spot', 'docs'); ?>

      <h2 id="widget">Website widget (no coding)</h2>
      <p>Paste two lines anywhere on your website. The widget shows gold 24K/22K/18K and silver, and refreshes itself.</p>
      <div class="table-wrap"><table>
        <thead><tr><th>Attribute</th><th>Values</th></tr></thead>
        <tbody>
          <tr><td><code>data-key</code></td><td>Your API key</td></tr>
          <tr><td><code>data-type</code></td><td><code>spot</code> or <code>mcx</code></td></tr>
          <tr><td><code>data-theme</code></td><td><code>light</code> or <code>dark</code></td></tr>
          <tr><td><code>data-refresh</code></td><td>Seconds between refreshes (minimum 30, default 60)</td></tr>
        </tbody>
      </table></div>
      <p class="mt1"><strong>Important:</strong> in a browser your key is visible to visitors. Always add your domain under <em>Dashboard → API keys → Allowed domains</em> so the key only works on your website. Each visitor's page load uses hits, so on busy websites prefer the PHP server-side example with caching.</p>

      <h2 id="best">Best practices</h2>
      <ul>
        <li>Call the API from your server and cache the result for 30–60 seconds. One cached call can serve thousands of visitors.</li>
        <li>Never show a blank price – keep the last good rate if a call fails.</li>
        <li>Show "excluding GST" next to the rate, and add your own GST and making charges for final prices.</li>
        <li>Keep your key secret in mobile apps by calling the API through your own backend.</li>
      </ul>
      <p>Platform guides: <a href="/integrations/php">PHP</a>, <a href="/integrations/wordpress">WordPress</a>, <a href="/integrations/flutter">Flutter</a>, <a href="/gold-rate-widget">HTML widget</a>.</p>
      <?php resources_block(src('owasp', 'mdn', 'php')); ?>
      <?php related_block([
          ['/integrations', 'Integrations', 'Platform guides'],
          ['/pricing', 'Pricing', 'Plans and limits'],
          ['/blog/show-live-gold-rate-on-jewellery-website', 'Live rate on a website', 'Step-by-step guide'],
      ]); ?>
    </div>
  </div>
</section>
<?php page_foot();
