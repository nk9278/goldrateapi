<?php
/** Content for product, integration and use-case pages. Rendered by includes/landing.php */

$wpCode = <<<'PHP'
<?php
/**
 * Live gold rate shortcode for WordPress.
 * Paste into your child theme's functions.php (or a code-snippets plugin).
 * Use on any page or post:  [gold_rates]   or   [gold_rates type="mcx"]
 */
add_shortcode('gold_rates', function ($atts) {
    $a    = shortcode_atts(['type' => 'spot'], $atts);
    $type = in_array($a['type'], ['spot', 'mcx'], true) ? $a['type'] : 'spot';
    $tkey = 'gra_rates_' . $type;

    $data = get_transient($tkey);               // 60-second cache = far fewer API hits
    if ($data === false) {
        $res = wp_remote_get('https://goldrateapi.in/api/v1/rates?type=' . $type, [
            'timeout' => 8,
            'headers' => ['X-API-Key' => 'YOUR_API_KEY'],
        ]);
        if (!is_wp_error($res) && wp_remote_retrieve_response_code($res) === 200) {
            $json = json_decode(wp_remote_retrieve_body($res), true);
            if (!empty($json['success'])) {
                $data = $json['data'];
                set_transient($tkey, $data, 60);
                update_option($tkey . '_last', $data, false);   // fallback copy
            }
        }
        if ($data === false) {
            $data = get_option($tkey . '_last');        // never show an empty box
        }
    }
    if (empty($data['gold'])) {
        return '';
    }

    $rows = [
        'Gold 24K (per 10 g)' => $data['gold']['24k'],
        'Gold 22K (per 10 g)' => $data['gold']['22k'],
        'Gold 18K (per 10 g)' => $data['gold']['18k'],
        'Silver (per kg)'     => $data['silver']['rate'],
    ];
    $html = '<table class="gold-rates"><tbody>';
    foreach ($rows as $label => $value) {
        $html .= '<tr><th>' . esc_html($label) . '</th><td>₹' . esc_html(number_format_i18n((float) $value)) . '</td></tr>';
    }
    $html .= '</tbody></table><p class="gold-rates-note">Rates exclude GST.</p>';
    return $html;
});
PHP;

$flutterCode = <<<'DART'
// pubspec.yaml -> dependencies: http: ^1.2.0
import 'dart:convert';

import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;

Future<Map<String, dynamic>> fetchGoldRates() async {
  final res = await http.get(
    Uri.parse('https://goldrateapi.in/api/v1/rates?type=spot'),
    headers: {'X-API-Key': 'YOUR_API_KEY'},
  );
  final json = jsonDecode(res.body) as Map<String, dynamic>;
  if (json['success'] != true) {
    throw Exception(json['message'] ?? 'Rates unavailable');
  }
  return json['data'] as Map<String, dynamic>;
}

class GoldRatesCard extends StatefulWidget {
  const GoldRatesCard({super.key});

  @override
  State<GoldRatesCard> createState() => _GoldRatesCardState();
}

class _GoldRatesCardState extends State<GoldRatesCard> {
  late Future<Map<String, dynamic>> _future;

  @override
  void initState() {
    super.initState();
    _future = fetchGoldRates();
  }

  Future<void> _refresh() async {
    setState(() {
      _future = fetchGoldRates();
    });
    await _future;
  }

  @override
  Widget build(BuildContext context) {
    return RefreshIndicator(
      onRefresh: _refresh,
      child: FutureBuilder<Map<String, dynamic>>(
        future: _future,
        builder: (context, snap) {
          if (snap.connectionState != ConnectionState.done) {
            return const Center(child: CircularProgressIndicator());
          }
          if (snap.hasError || !snap.hasData) {
            return ListView(children: const [ListTile(title: Text('Rates unavailable. Pull to retry.'))]);
          }
          final gold = snap.data!['gold'] as Map<String, dynamic>;
          final silver = snap.data!['silver'] as Map<String, dynamic>;
          return ListView(
            children: [
              ListTile(title: const Text('Gold 24K / 10 g'), trailing: Text('₹${gold['24k']}')),
              ListTile(title: const Text('Gold 22K / 10 g'), trailing: Text('₹${gold['22k']}')),
              ListTile(title: const Text('Gold 18K / 10 g'), trailing: Text('₹${gold['18k']}')),
              ListTile(title: const Text('Silver / kg'), trailing: Text('₹${silver['rate']}')),
              const ListTile(subtitle: Text('Rates exclude GST')),
            ],
          );
        },
      ),
    );
  }
}
DART;

$codeBox = fn(string $label, string $code, string $id) =>
    '<div class="code"><div class="code-head"><span>' . e($label) . '</span><button type="button" class="copy-btn" data-copy="#' . $id . '">Copy</button></div><pre id="' . $id . '">' . e($code) . '</pre></div>';

$common_related = [
    ['/docs', 'API documentation', 'Endpoint, response, errors and limits'],
    ['/pricing', 'Pricing', 'Free 1,000 hits, paid plans from ₹299'],
    ['/live-gold-rate', 'Live gold rate today', 'See both rate types live'],
];

$pages = [

/* ------------------------------------------------------------------ */
'mcx-gold-rate-api' => [
    'path' => 'mcx-gold-rate-api',
    'title' => 'MCX Gold Rate API – Live MCX Gold & Silver Price JSON',
    'description' => 'MCX gold rate API for India: live MCX-based 24K, 22K, 18K gold and silver rates as JSON, excluding GST. Free 1,000 hits a month, instant OTP sign-up.',
    'crumbs' => [['MCX gold rate API', 'mcx-gold-rate-api']],
    'h1' => 'MCX gold rate API',
    'lead' => 'Get the live <strong>MCX Exchange Rate</strong> for gold and silver in one API call – converted to 24K, 22K and 18K per 10 grams, silver per kg, all in rupees and excluding GST.',
    'board' => true,
    'service' => true, 'service_type' => 'MCX gold and silver rate API',
    'answer' => ['What is the MCX gold rate API?',
        'It is a REST endpoint that returns the gold and silver rate derived from the live MCX commodity exchange price, already converted to Indian jewellery units. Call <code>/api/v1/rates?type=mcx</code> with your key and you get clean JSON you can show on any website or app.',
        ['Endpoint: <code>GET /api/v1/rates?type=mcx</code>', 'Gold 24K, 22K, 18K per 10 g + per gram', 'Silver per kg + per gram', 'All values exclude GST', '1,000 free hits every month']],
    'sections' => [
        ['Why use the MCX Exchange Rate', '<p>The MCX (Multi Commodity Exchange of India) is where gold and silver futures trade in rupees. Because every trader in the country sees the same exchange price, an MCX-linked rate is the most <strong>transparent benchmark</strong> you can show. It is the natural choice for fintech apps, portals, comparison sites and any product that serves customers across many cities.</p><p>Our MCX Exchange Rate takes the live exchange price and presents it the way Indian users expect: 24K (999), 22K (916) and 18K (750) gold per 10 grams, and silver (999) per kilogram, with per-gram values included so you never have to divide in your own code.</p>'],
        ['What you get in each response', '<div class="table-wrap"><table><thead><tr><th>Field</th><th>Meaning</th></tr></thead><tbody><tr><td><code>gold.24k</code>, <code>gold.22k</code>, <code>gold.18k</code></td><td>Gold rate per 10 g for each purity</td></tr><tr><td><code>gold.per_gram</code></td><td>The same three rates per gram</td></tr><tr><td><code>silver.rate</code></td><td>Silver rate per kg (999)</td></tr><tr><td><code>silver.per_gram</code></td><td>Silver per gram</td></tr><tr><td><code>updated_at</code></td><td>Time the rate was last refreshed (IST)</td></tr><tr><td><code>stale</code></td><td><code>true</code> if the rate could not be refreshed for over 2 minutes</td></tr></tbody></table></div>'],
        ['Market hours and holidays', '<p>MCX bullion contracts trade on weekdays from the morning session until late at night. Outside trading hours and on exchange holidays the price does not move, so the API returns the <strong>last traded rate</strong> together with its <code>updated_at</code> time. Your website keeps showing a sensible number instead of a blank box.</p>'],
        ['MCX rate or bullion spot rate?', '<p>If your customers buy jewellery from a local shop, they usually compare your price with the physical market rate – the <a href="/bullion-spot-rate-api">Bullion Spot Rate</a>. If you serve a national audience or need a neutral benchmark, use the MCX rate. You do not have to choose forever: the same key returns either one, or both with <code>type=both</code>. Read the full comparison in <a href="/blog/mcx-rate-vs-bullion-spot-rate">MCX rate vs bullion spot rate</a>.</p>'],
    ],
    'snippet' => 'mcx',
    'faqs' => [
        ['Is this the official MCX data feed?', '<p>No. GoldRateAPI is an independent service. The MCX Exchange Rate is derived from the live MCX price and converted to jewellery units. For trading decisions, always check the exchange itself.</p>'],
        ['Does the MCX gold rate include GST?', '<p>No. All rates are excluding GST, making charges and jeweller margin.</p>'],
        ['Can I get the MCX rate and the spot rate together?', '<p>Yes. Call <code>type=both</code> to get both rate types in one response. It counts as one hit.</p>'],
        ['What happens when MCX is closed?', '<p>The API returns the last traded rate with its <code>updated_at</code> time, so your site never shows a blank price.</p>'],
    ],
    'resources' => src('mcx', 'rbi', 'owasp'),
    'related' => array_merge([['/bullion-spot-rate-api', 'Bullion spot rate API', 'The physical market rate'], ['/blog/mcx-rate-vs-bullion-spot-rate', 'MCX vs spot rate guide', 'Which rate should you show?']], $common_related),
],

/* ------------------------------------------------------------------ */
'bullion-spot-rate-api' => [
    'path' => 'bullion-spot-rate-api',
    'title' => 'Bullion Spot Rate API – Live Physical Gold Rate India',
    'description' => 'Bullion spot rate API: the physical (sarafa) market gold and silver rate as JSON – 24K, 22K, 18K per 10 g and silver per kg, excluding GST. Free plan.',
    'crumbs' => [['Bullion spot rate API', 'bullion-spot-rate-api']],
    'h1' => 'Bullion spot rate API',
    'lead' => 'Show the rate your customers actually hear in the market. The <strong>Bullion Spot Rate</strong> follows the physical bullion (sarafa) market and moves live with the exchange during the day.',
    'board' => true,
    'service' => true, 'service_type' => 'Bullion spot rate API',
    'answer' => ['What is the bullion spot rate?',
        'The bullion spot rate is the price at which physical gold and silver is bought and sold by bullion dealers for immediate delivery. It can sit slightly above or below the exchange price because of local demand, supply and premiums. Our API returns it with <code>type=spot</code>.',
        ['Endpoint: <code>GET /api/v1/rates?type=spot</code>', 'Closest to the counter price at jewellery shops', 'Gold 24K / 22K / 18K and silver', 'Excluding GST', 'Same key also returns the MCX rate']],
    'sections' => [
        ['Who should use the spot rate', '<p>Jewellery shops, showrooms and local gold buyers compare prices with the physical market every day. When a customer walks in with a rate they heard from a bullion dealer, your website should not show something very different. The Bullion Spot Rate is designed for exactly this: <strong>jewellery websites, billing screens, in-store displays and WhatsApp rate updates</strong>.</p>'],
        ['How the spot rate is built', '<p>The spot rate is anchored to the physical bullion market reference several times during market hours. Between those reference points it moves together with the live exchange price, so it stays current without jumping around. Every response carries an <code>updated_at</code> time, and a <code>stale</code> flag tells you if the rate could not be refreshed recently.</p><p>Because it reflects the physical market, the spot rate can differ from the <a href="/mcx-gold-rate-api">MCX Exchange Rate</a> by a small amount during the day. That difference is normal – it is the market premium or discount.</p>'],
        ['Units and purity', '<div class="table-wrap"><table><thead><tr><th>Metal</th><th>Purity</th><th>Unit in API</th></tr></thead><tbody><tr><td>Gold 24K</td><td>999 (99.9%)</td><td>per 10 g + per gram</td></tr><tr><td>Gold 22K</td><td>916 (91.6%)</td><td>per 10 g + per gram</td></tr><tr><td>Gold 18K</td><td>750 (75%)</td><td>per 10 g + per gram</td></tr><tr><td>Silver</td><td>999</td><td>per kg + per gram</td></tr></tbody></table></div><p>Learn how purity changes the price in <a href="/blog/24k-vs-22k-vs-18k-gold-rate">24K vs 22K vs 18K gold</a>.</p>'],
        ['Add your own margin', '<p>Most jewellers show their own selling rate. Fetch the spot rate from your server, add your margin, GST and making charges, then display the result. The <a href="/tools/gold-price-calculator">gold price calculator</a> shows the exact maths.</p>'],
    ],
    'snippet' => 'spot',
    'faqs' => [
        ['Is the spot rate the same in every city?', '<p>Physical rates vary a little between markets. Our Bullion Spot Rate is one consistent reference that follows the physical market; your local shop rate may differ slightly.</p>'],
        ['Does the spot rate include GST?', '<p>No. It excludes GST, making charges and jeweller margin.</p>'],
        ['How often is the spot rate updated?', '<p>It moves with the live exchange price every few seconds during market hours and is re-anchored to the physical market reference several times a day.</p>'],
        ['Can I switch to the MCX rate later?', '<p>Yes. Change <code>type=spot</code> to <code>type=mcx</code> – same key, same plan.</p>'],
    ],
    'resources' => src('ibja', 'bis', 'mcx'),
    'related' => array_merge([['/mcx-gold-rate-api', 'MCX gold rate API', 'Exchange benchmark rate'], ['/for/jewellers', 'For jewellers', 'Show live rates in your shop']], $common_related),
],

/* ------------------------------------------------------------------ */
'silver-rate-api' => [
    'path' => 'silver-rate-api',
    'title' => 'Silver Rate API India – Live Silver Price per kg in JSON',
    'description' => 'Live silver rate API for India: silver (999) per kg and per gram as JSON, MCX or bullion spot rate, excluding GST. Same key also returns gold. Free plan.',
    'crumbs' => [['Silver rate API', 'silver-rate-api']],
    'h1' => 'Silver rate API for India',
    'lead' => 'Live <strong>silver rate per kg and per gram</strong> for your website or app – from the MCX exchange or the bullion spot market, in rupees and excluding GST. Gold comes in the same response.',
    'board' => true,
    'service' => true, 'service_type' => 'Silver rate API',
    'answer' => ['How do I get the live silver rate in India by API?',
        'Call <code>GET /api/v1/rates</code> with your API key. The <code>silver</code> object holds the rate per kilogram (<code>rate</code>) and per gram (<code>per_gram</code>) for 999 silver. Choose <code>type=mcx</code> for the exchange rate or <code>type=spot</code> for the physical market rate.',
        ['Silver 999 per kg and per gram', 'MCX or bullion spot rate', 'Gold included in the same call', 'Excluding GST', 'Free 1,000 hits / month']],
    'sections' => [
        ['Built for silver sellers too', '<p>Silver jewellery, utensils, coins and gift articles are priced by weight, often in grams. Our silver rate API gives you both the <strong>per-kg</strong> rate that the market quotes and a ready <strong>per-gram</strong> value, so you can price a 25 g anklet or a 1 kg bar without extra maths.</p>'],
        ['Example response (silver part)', '<div class="code"><pre>"silver": {
  "unit": "1 kg",
  "rate": 92300,
  "per_gram": 92.3
}</pre></div><p class="hint">Illustrative numbers. Live values come from the API.</p>'],
        ['Silver price in India: what moves it', '<p>Silver follows the international silver price, the rupee–dollar exchange rate and import duty, and it is traded on MCX in rupees per kg. Industrial demand (solar panels, electronics) also moves silver more than gold, which is why silver can change faster during the day. We explain this in <a href="/blog/how-silver-rate-is-decided-in-india">how the silver rate is decided in India</a>.</p>'],
        ['Use cases', '<ul><li>Silver jewellery and article stores showing a daily rate</li><li>Jewellery billing software that needs today\'s silver rate</li><li>Apps sending a morning gold + silver rate notification</li><li>Gift and corporate silver coin sellers</li></ul>'],
    ],
    'snippet' => 'spot',
    'faqs' => [
        ['Is silver priced per kg or per gram?', '<p>The market quotes silver per kg. The API gives both: <code>silver.rate</code> (per kg) and <code>silver.per_gram</code>.</p>'],
        ['Does the silver rate include GST?', '<p>No. Silver rates exclude GST and making charges.</p>'],
        ['Do I need a separate key for silver?', '<p>No. Every response includes gold and silver together.</p>'],
    ],
    'resources' => src('mcx', 'gst', 'rbi'),
    'related' => array_merge([['/blog/how-silver-rate-is-decided-in-india', 'How the silver rate is decided', 'What moves silver prices in India']], $common_related),
],

/* ------------------------------------------------------------------ */
'gold-rate-widget' => [
    'path' => 'gold-rate-widget',
    'title' => 'Live Gold Rate Widget for Website – Free, No Coding',
    'description' => 'Add a live gold rate widget to any website in two lines – WordPress, Shopify or HTML. Shows 24K, 22K, 18K gold and silver, auto-refreshes, excludes GST.',
    'crumbs' => [['Gold rate widget', 'gold-rate-widget']],
    'h1' => 'Live gold rate widget for your website',
    'lead' => 'Paste two lines of code and your website shows <strong>today\'s gold and silver rate</strong>, refreshing on its own. Works on WordPress, Shopify, Wix custom code and plain HTML.',
    'board' => false,
    'service' => true, 'service_type' => 'Gold rate website widget',
    'answer' => ['How do I add a live gold rate to my website without coding?',
        'Sign up free, copy your API key, add your domain under Allowed domains, then paste the widget snippet where the rates should appear. The widget shows gold 24K, 22K, 18K and silver, refreshes every 60 seconds by default and notes that rates exclude GST.',
        ['2 lines of HTML', 'Light and dark themes', 'Spot or MCX rate', 'Domain lock keeps your key safe', 'Free plan included']],
    'sections' => [
        ['Step by step', '<ol><li><a href="/signup">Create a free account</a> with your mobile number.</li><li>Open <strong>Dashboard → API keys</strong> and add your website domain under <em>Allowed domains</em>.</li><li>Open <strong>Dashboard → Get code → Website widget</strong> and copy the snippet (your key is filled in).</li><li>Paste it into your page: in WordPress use a <em>Custom HTML</em> block; in Shopify use a <em>Custom Liquid</em> section.</li><li>Publish. The widget loads the rate and refreshes it automatically.</li></ol>'],
        ['Options', '<div class="table-wrap"><table><thead><tr><th>Attribute</th><th>Values</th><th>Default</th></tr></thead><tbody><tr><td><code>data-type</code></td><td><code>spot</code>, <code>mcx</code></td><td><code>spot</code></td></tr><tr><td><code>data-theme</code></td><td><code>light</code>, <code>dark</code></td><td><code>light</code></td></tr><tr><td><code>data-refresh</code></td><td>seconds, minimum 30</td><td>60</td></tr></tbody></table></div>'],
        ['How many hits will the widget use?', '<p>The widget runs in each visitor\'s browser, so <strong>every page view uses hits</strong>, plus one hit per refresh while the page stays open. A small shop site with a few hundred views a day fits the free plan; a busy site should use the <a href="/integrations/php">PHP server-side code</a> with caching instead, where one cached call serves every visitor. Estimate your usage with the <a href="/tools/api-hits-calculator">API hits calculator</a>.</p>'],
        ['Keep your key safe', '<p>A browser widget exposes the key in the page source. That is expected – which is why every key has a <strong>domain lock</strong>. Once your domain is added, the key only works from your website, and copies on other sites are refused.</p>'],
    ],
    'snippet' => null,
    'extra_code' => true,
    'faqs' => [
        ['Is the gold rate widget free?', '<p>Yes. It works on the free plan (1,000 hits per month). Busy websites may need a paid plan or the server-side code.</p>'],
        ['Will it slow down my website?', '<p>No. The script is small, loads asynchronously and does not block your page.</p>'],
        ['Can I change the design?', '<p>Choose light or dark. For a fully custom design, use the JavaScript or PHP code from the docs and style it yourself.</p>'],
    ],
    'resources' => src('mdn', 'gsearch'),
    'related' => array_merge([['/integrations/wordpress', 'WordPress integration', 'Shortcode with caching'], ['/blog/show-live-gold-rate-on-jewellery-website', 'Show live gold rate on a website', 'Full step-by-step guide']], $common_related),
],

/* ------------------------------------------------------------------ */
'integrations' => [
    'path' => 'integrations',
    'title' => 'Gold Rate API Integrations – PHP, WordPress, Flutter',
    'description' => 'Integrate the live gold rate API with PHP, WordPress, Flutter, JavaScript or Python. Copy-paste code with caching and fallbacks for Indian jewellery sites.',
    'crumbs' => [['Integrations', 'integrations']],
    'h1' => 'Gold rate API integrations',
    'lead' => 'One REST endpoint works everywhere. Pick your platform for a tested, copy-paste setup with <strong>caching and safe fallbacks</strong>.',
    'answer' => ['Which platforms does the gold rate API support?',
        'Any platform that can make an HTTPS request: PHP, WordPress, Laravel, Node.js, Python, Flutter, Android, iOS and plain HTML via the widget. You send your key in the <code>X-API-Key</code> header and read JSON. Server-side calls with a short cache are the most efficient.',
        ['PHP and WordPress guides', 'Flutter (Android & iOS)', 'JavaScript and Python examples in the docs', 'No-code widget for any site']],
    'sections' => [
        ['Choose your platform', '<div class="related-grid"><a class="related-card" href="/integrations/php"><strong>PHP</strong><span>cURL with a 60-second file cache and fallback</span></a><a class="related-card" href="/integrations/wordpress"><strong>WordPress</strong><span>[gold_rates] shortcode with transients</span></a><a class="related-card" href="/integrations/flutter"><strong>Flutter</strong><span>Android & iOS card widget with pull-to-refresh</span></a><a class="related-card" href="/gold-rate-widget"><strong>HTML widget</strong><span>Two lines, no coding</span></a></div>'],
        ['Rules that apply everywhere', '<ul><li><strong>Cache</strong> the response for 30–60 seconds on your server. One call can serve thousands of visitors.</li><li><strong>Keep the last good rate</strong> if a call fails, so your page never shows a blank price.</li><li><strong>Hide the key</strong> in mobile apps by calling through your own backend when possible.</li><li><strong>Show "excluding GST"</strong> next to the rate and add your own GST and making charges for final prices.</li></ul>'],
    ],
    'snippet' => 'spot',
    'faqs' => [
        ['Do you have an SDK?', '<p>You do not need one – the API is a single GET request. Ready code for each language is in the docs and in your dashboard.</p>'],
        ['Can I use it with Shopify?', '<p>Yes, with the HTML widget in a Custom Liquid section, or from your own backend.</p>'],
    ],
    'resources' => src('php', 'wp', 'flutter', 'mdn'),
    'related' => $common_related,
],

/* ------------------------------------------------------------------ */
'integrations/php' => [
    'path' => 'integrations/php',
    'title' => 'Gold Rate API in PHP – Live Gold Price with cURL & Cache',
    'description' => 'Show the live gold and silver rate on a PHP website using cURL, a 60-second cache and a safe fallback. Copy-paste code for the GoldRateAPI JSON endpoint.',
    'crumbs' => [['Integrations', 'integrations'], ['PHP', 'integrations/php']],
    'h1' => 'Gold rate API in PHP',
    'lead' => 'The most efficient way to show live rates: call the API from PHP, <strong>cache for 60 seconds</strong>, and serve every visitor from the cache.',
    'answer' => ['How do I call the gold rate API from PHP?',
        'Use cURL to send a GET request to <code>/api/v1/rates</code> with the header <code>X-API-Key</code>. Decode the JSON, save <code>data</code> to a small cache file, and reuse it for 60 seconds. If a call fails, read the last saved copy so the page always shows a rate.',
        ['Works on PHP 7.4 and 8.x', 'No library needed – just cURL', 'About 1,440 hits/day max with a 60 s cache', 'Fallback to the last good rate']],
    'sections' => [
        ['Why server-side is best', '<p>With the widget, every visitor uses a hit. With PHP and a 60-second cache, your site makes <strong>at most one call per minute</strong> no matter how many people visit – about 43,000 calls a month if the site runs all day, or far fewer if you cache longer. Want even fewer? Cache for 5 minutes and you need about 8,700 hits a month.</p>'],
        ['Show it in HTML', '<p>After including the function from the code below, print the rates anywhere:</p><div class="code"><pre>&lt;?php $r = goldrates(); if ($r): ?&gt;
  &lt;p&gt;Gold 22K: ₹&lt;?= number_format($r[\'gold\'][\'22k\']) ?&gt; / 10 g (excl. GST)&lt;/p&gt;
&lt;?php endif; ?&gt;</pre></div>'],
        ['Adding your selling price', '<p>Most shops add a margin. Keep it simple and transparent: <code>$sell = $r[\'gold\'][\'22k\'] + $margin;</code> then show GST and making charges separately on the bill. See <a href="/blog/jewellery-price-calculation-gst-making-charges">how jewellery price is calculated</a>.</p>'],
    ],
    'snippet' => 'spot',
    'faqs' => [
        ['Where should I save the cache file?', '<p>Any folder PHP can write to, ideally outside the public web folder. The example saves next to the script for simplicity.</p>'],
        ['Does it work with Laravel?', '<p>Yes. Use <code>Http::withHeaders([\'X-API-Key\' => ...])->get(...)</code> and <code>Cache::remember()</code> with 60 seconds.</p>'],
    ],
    'resources' => src('php', 'owasp'),
    'related' => array_merge([['/integrations/wordpress', 'WordPress', 'Shortcode version'], ['/integrations', 'All integrations', 'Other platforms']], $common_related),
],

/* ------------------------------------------------------------------ */
'integrations/wordpress' => [
    'path' => 'integrations/wordpress',
    'title' => 'Gold Rate on WordPress – Live Rate Shortcode (No Plugin)',
    'description' => 'Add a live gold and silver rate to WordPress with a small [gold_rates] shortcode – cached with transients, safe fallback, no heavy plugin. Copy-paste code.',
    'crumbs' => [['Integrations', 'integrations'], ['WordPress', 'integrations/wordpress']],
    'h1' => 'Live gold rate on WordPress',
    'lead' => 'A tiny <code>[gold_rates]</code> shortcode puts today\'s gold and silver rate on any page or post – cached with WordPress transients so it stays fast and uses few hits.',
    'answer' => ['How do I show the gold rate on a WordPress site?',
        'Paste the shortcode code below into your child theme\'s functions.php (or a code-snippets plugin), replace YOUR_API_KEY, then add <code>[gold_rates]</code> to any page. The rate is cached for 60 seconds with a transient and falls back to the last good value if a call fails.',
        ['No extra plugin required', 'Uses the WordPress HTTP API', '60-second transient cache', '<code>[gold_rates type="mcx"]</code> for the MCX rate']],
    'sections' => [
        ['The shortcode', '%WP_CODE%'],
        ['Style the table', '<p>The shortcode outputs a simple table with the class <code>gold-rates</code>. Add a few lines in <em>Appearance → Customize → Additional CSS</em>, for example <code>.gold-rates td{text-align:right;font-weight:600}</code>.</p>'],
        ['Prefer no code?', '<p>Use the <a href="/gold-rate-widget">gold rate widget</a> in a Custom HTML block. It is quicker to set up but uses a hit for every page view, so the shortcode is better for busy sites.</p>'],
    ],
    'snippet' => null,
    'faqs' => [
        ['Will this break when I update my theme?', '<p>Put the code in a child theme or a code-snippets plugin, not the parent theme, so theme updates do not remove it.</p>'],
        ['Does it work with WooCommerce?', '<p>Yes. You can show the shortcode on product pages. Changing product prices automatically from the rate needs custom development.</p>'],
    ],
    'resources' => src('wp', 'php'),
    'related' => array_merge([['/integrations/php', 'PHP integration', 'Plain PHP version'], ['/gold-rate-widget', 'Gold rate widget', 'No-code option']], $common_related),
],

/* ------------------------------------------------------------------ */
'integrations/flutter' => [
    'path' => 'integrations/flutter',
    'title' => 'Gold Rate API in Flutter – Live Gold Price App Widget',
    'description' => 'Show live gold and silver rates in a Flutter app for Android and iOS. Complete widget with http, FutureBuilder and pull-to-refresh, using GoldRateAPI JSON.',
    'crumbs' => [['Integrations', 'integrations'], ['Flutter', 'integrations/flutter']],
    'h1' => 'Gold rate API in Flutter',
    'lead' => 'A complete, ready-to-use Flutter widget that shows <strong>live gold and silver rates</strong> with pull-to-refresh – for jewellery apps on Android and iOS.',
    'answer' => ['How do I show live gold rates in a Flutter app?',
        'Add the http package, call <code>/api/v1/rates</code> with your key in the <code>X-API-Key</code> header, decode the JSON and render it with a FutureBuilder. Store the Future in initState so the API is not called on every rebuild, and use RefreshIndicator for pull-to-refresh.',
        ['Package: http ^1.2.0', 'Works on Android and iOS', 'One call per screen open / refresh', 'Hide your key behind your backend for production']],
    'sections' => [
        ['Complete widget', '%FLUTTER_CODE%'],
        ['Use it in a screen', '<div class="code"><pre>Scaffold(
  appBar: AppBar(title: const Text(\'Today\\\'s rates\')),
  body: const GoldRatesCard(),
)</pre></div>'],
        ['Call through your backend', '<p>Keys work only from <strong>whitelisted server IPs</strong> (or whitelisted website domains for browsers). Phones change IP all the time, so a published app should call <strong>your own server</strong>, which calls GoldRateAPI from its whitelisted IP and caches the response. In the code above, replace the GoldRateAPI URL with your backend URL. This also keeps your key out of the app.</p>'],
    ],
    'snippet' => null,
    'faqs' => [
        ['Do I need any other package?', '<p>Only <code>http</code>. <code>dart:convert</code> and Material widgets come with Flutter.</p>'],
        ['How many hits will my app use?', '<p>One per screen open and one per pull-to-refresh. A backend cache reduces this to about one call per minute for all users.</p>'],
    ],
    'resources' => src('flutter', 'owasp'),
    'related' => array_merge([['/integrations', 'All integrations', 'PHP, WordPress and more']], $common_related),
],

/* ------------------------------------------------------------------ */
'for/jewellers' => [
    'path' => 'for/jewellers',
    'title' => 'Gold Rate API for Jewellers – Live Rates on Your Website',
    'description' => 'Live gold rate for jewellery shops: show today\'s 22K and 24K rate on your website, billing screen or app. Bullion spot or MCX rate, excluding GST.',
    'crumbs' => [['For jewellers', 'for/jewellers']],
    'h1' => 'Live gold rate for jewellers',
    'lead' => 'Stop typing the rate every morning. Your website, app and billing screen show <strong>today\'s gold and silver rate automatically</strong> – the spot market rate your customers already know.',
    'board' => true,
    'answer' => ['Why should a jewellery shop use a gold rate API?',
        'Customers check the gold rate before they visit. A live rate on your website builds trust, saves staff time and avoids outdated prices. The API updates every few seconds, so your site, app and billing system always show the same correct rate.',
        ['No manual daily updates', 'Same rate on website, app and counter', 'Spot rate close to the local market', 'Add your own margin and making charges']],
    'sections' => [
        ['Where jewellers use live rates', '<ul><li><strong>Website home page</strong> – a "today\'s gold rate" box is often the most viewed part of a jewellery site.</li><li><strong>Product prices</strong> – calculate price from weight × rate + making charges + GST.</li><li><strong>Billing software</strong> – pull the current rate into the bill instead of typing it.</li><li><strong>Schemes and savings plans</strong> – convert instalments into grams at today\'s rate.</li><li><strong>WhatsApp and SMS</strong> – send the morning rate to your customer list.</li></ul>'],
        ['Spot or MCX for a shop?', '<p>Most shops prefer the <a href="/bullion-spot-rate-api">Bullion Spot Rate</a> because it is closest to the price local bullion dealers quote. The <a href="/mcx-gold-rate-api">MCX Exchange Rate</a> is a neutral national benchmark. Your key gives you both, so you can show either one – or both side by side.</p>'],
        ['What it costs', '<p>A typical shop website using server-side caching fits the <strong>Basic plan (₹299/month)</strong> or even the free plan if the rate is cached for 10 minutes. See <a href="/pricing">pricing</a> or estimate your hits with the <a href="/tools/api-hits-calculator">API hits calculator</a>.</p>'],
        ['Need a website too?', '<p>GoldRateAPI is built by <a href="https://2ndcode.com" target="_blank" rel="noopener">2nd Code</a>, a website and app development team working since 2019. If you need a jewellery website or app with live rates built in, <a href="/contact">contact us</a>.</p>'],
    ],
    'snippet' => null,
    'faqs' => [
        ['Can I show my own rate instead of the market rate?', '<p>Yes. Fetch the market rate and add or subtract your margin in your code before displaying it.</p>'],
        ['Do the rates include GST and making charges?', '<p>No. Rates exclude GST, making charges and margin. Add them on your side.</p>'],
        ['Is there a free trial?', '<p>The free plan gives 1,000 hits every month with no time limit and no card.</p>'],
    ],
    'resources' => src('bis', 'gst', 'ibja'),
    'related' => array_merge([['/tools/gold-price-calculator', 'Gold price calculator', 'Weight × rate + making + GST'], ['/blog/show-live-gold-rate-on-jewellery-website', 'Live rate on a jewellery website', 'Step-by-step guide']], $common_related),
],

/* ------------------------------------------------------------------ */
'for/developers' => [
    'path' => 'for/developers',
    'title' => 'Gold Price API for Developers & Agencies – India JSON',
    'description' => 'Gold price API for developers and web agencies in India: clean JSON, per-gram values, domain-locked keys, 429 limits and multiple keys for client projects.',
    'crumbs' => [['For developers', 'for/developers']],
    'h1' => 'Gold price API for developers and agencies',
    'lead' => 'Build jewellery websites, apps and fintech tools faster. One predictable endpoint, <strong>Indian units out of the box</strong>, and keys you can lock to each client\'s domain.',
    'answer' => ['What makes GoldRateAPI developer-friendly?',
        'One GET endpoint, JSON in rupees with 24K/22K/18K and per-gram values already calculated, clear error codes (401, 403, 429, 503), usage headers on every response, a stale flag instead of empty data, and multiple domain-locked keys for different client projects.',
        ['<code>X-Hits-Remaining</code> header', 'Standard HTTP error codes', 'Up to 10 keys on Business', 'Code in PHP, JS, Python, Flutter']],
    'sections' => [
        ['Built for client work', '<p>Agencies build many jewellery sites. Create a separate key per client, lock each one to that client\'s domain, and revoke or regenerate a key without touching the others. All keys share one monthly hit pool, so you buy one plan instead of one per site. The <strong>Business plan</strong> gives 2,00,000 hits a month and 10 keys.</p>'],
        ['Predictable responses', '<div class="table-wrap"><table><thead><tr><th>Status</th><th>When</th></tr></thead><tbody><tr><td>200</td><td>Success – rates in <code>data</code></td></tr><tr><td>401</td><td>Missing or invalid key</td></tr><tr><td>403</td><td>Domain not allowed / account blocked</td></tr><tr><td>429</td><td>Monthly or per-minute limit reached</td></tr><tr><td>503</td><td>Temporary issue – retry</td></tr></tbody></table></div><p>Full details in the <a href="/docs">API documentation</a>.</p>'],
        ['Performance tips', '<ul><li>Cache server-side for 30–60 seconds.</li><li>Use <code>type=both</code> when you need both rate types – one hit.</li><li>Read <code>X-Hits-Remaining</code> to alert yourself before a limit.</li><li>Respect <code>Retry-After</code> on 429 responses.</li></ul>'],
    ],
    'snippet' => 'both',
    'faqs' => [
        ['Is there a sandbox?', '<p>The free plan works as a sandbox – 1,000 real hits a month.</p>'],
        ['Can I resell the API to my clients?', '<p>You can build websites and apps for clients that show the rates. You cannot resell the raw API or data feed as your own rate API – see the <a href="/terms">terms</a>.</p>'],
    ],
    'resources' => src('owasp', 'mdn', 'php'),
    'related' => array_merge([['/integrations', 'Integrations', 'PHP, WordPress, Flutter'], ['/blog/gold-rate-api-india-guide', 'Gold rate API guide', 'How to choose a provider']], $common_related),
],

];

$pages['integrations/wordpress']['sections'][0][1] = $codeBox('functions.php', $wpCode, 'wp-code');
$pages['integrations/flutter']['sections'][0][1] = $codeBox('gold_rates_card.dart', $flutterCode, 'flutter-code');
$pages['gold-rate-widget']['sections'][] = ['Widget code', $codeBox('HTML', code_snippets('YOUR_API_KEY', 'spot')['widget'][1], 'widget-code')];

return $pages;
