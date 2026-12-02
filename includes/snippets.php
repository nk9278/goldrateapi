<?php
declare(strict_types=1);

/** Ready-to-paste code for each language. */
function code_snippets(string $key, string $type = 'spot'): array
{
    $type = in_array($type, ['spot', 'mcx', 'both'], true) ? $type : 'spot';
    $ep = url('api/v1/rates') . '?type=' . $type;
    $base = rtrim(cfg('site_url'), '/');
    $wType = $type === 'both' ? 'spot' : $type;

    return [
        'widget' => ['Website widget', <<<HTML
<!-- Paste where the rates should appear (works in any HTML, WordPress, Shopify) -->
<div data-goldrate-widget data-key="{$key}" data-type="{$wType}" data-theme="light" data-refresh="60"></div>
<script src="{$base}/widget.js" async></script>
<!-- Required: add this website's domain in Dashboard → API keys → Allowed domains -->
HTML],
        'php' => ['PHP', <<<PHP
<?php
// Server-side with a 60-second file cache (recommended: visitors don't use extra hits)
// Required: whitelist this server's IP in Dashboard → API keys (find it: curl {$base}/api/v1/myip)
function goldrates(): ?array {
    \$cache = __DIR__ . '/goldrates-cache.json';
    if (is_file(\$cache) && time() - filemtime(\$cache) < 60) {
        return json_decode(file_get_contents(\$cache), true);
    }
    \$ch = curl_init('{$ep}');
    curl_setopt_array(\$ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 8,
        CURLOPT_HTTPHEADER => ['X-API-Key: {$key}'],
    ]);
    \$res = json_decode((string) curl_exec(\$ch), true);
    curl_close(\$ch);
    if (!empty(\$res['success'])) {
        file_put_contents(\$cache, json_encode(\$res['data']));
        return \$res['data'];
    }
    return is_file(\$cache) ? json_decode(file_get_contents(\$cache), true) : null;
}

\$r = goldrates();
if (\$r) {
    echo 'Gold 24K: ₹' . number_format(\$r['gold']['24k']) . ' / 10 g<br>';
    echo 'Gold 22K: ₹' . number_format(\$r['gold']['22k']) . ' / 10 g<br>';
    echo 'Silver: ₹'   . number_format(\$r['silver']['rate']) . ' / kg';
}
PHP],
        'js' => ['JavaScript', <<<JS
// Browser: whitelist your domain. Node 18+ on a server: whitelist the server IP.
async function getGoldRates() {
  const res = await fetch('{$ep}', {
    headers: { 'X-API-Key': '{$key}' }
  });
  const json = await res.json();
  if (!json.success) throw new Error(json.message);
  return json.data;
}

getGoldRates().then(r => {
  console.log('24K per 10 g:', r.gold['24k']);
  console.log('22K per 10 g:', r.gold['22k']);
  console.log('Silver per kg:', r.silver.rate);
});
JS],
        'curl' => ['cURL', <<<SH
curl "{$ep}" \\
  -H "X-API-Key: {$key}"
SH],
        'python' => ['Python', <<<PY
import requests

r = requests.get(
    "{$ep}",
    headers={"X-API-Key": "{$key}"},
    timeout=8,
).json()

if r["success"]:
    d = r["data"]
    print("24K / 10 g:", d["gold"]["24k"])
    print("22K / 10 g:", d["gold"]["22k"])
    print("Silver / kg:", d["silver"]["rate"])
PY],
        'flutter' => ['Flutter', <<<DART
// pubspec.yaml: http: ^1.2.0
// Production apps: point this URL to YOUR backend, which calls GoldRateAPI from a whitelisted server IP.
import 'dart:convert';
import 'package:http/http.dart' as http;

Future<Map<String, dynamic>> getGoldRates() async {
  final res = await http.get(
    Uri.parse('{$ep}'),
    headers: {'X-API-Key': '{$key}'},
  );
  final json = jsonDecode(res.body) as Map<String, dynamic>;
  if (json['success'] != true) throw Exception(json['message']);
  return json['data'] as Map<String, dynamic>;
}

// final r = await getGoldRates();
// print(r['gold']['24k']); // per 10 g
DART],
    ];
}

function snippet_box(string $key, string $type, string $idPrefix = 'sn'): void
{
    $sn = code_snippets($key, $type);
    echo '<div data-tabs><div class="tabs">';
    $i = 0;
    foreach ($sn as $lang => [$label]) {
        echo '<button type="button" data-t="' . $lang . '" class="' . ($i++ === 0 ? 'on' : '') . '">' . e($label) . '</button>';
    }
    echo '</div>';
    $i = 0;
    foreach ($sn as $lang => [$label, $code]) {
        $id = $idPrefix . '-' . $lang;
        echo '<div class="tab-panel ' . ($i++ === 0 ? 'on' : '') . '" data-p="' . $lang . '"><div class="code">'
            . '<div class="code-head"><span>' . e($label) . '</span><button type="button" class="copy-btn" data-copy="#' . $id . '">Copy</button></div>'
            . '<pre id="' . $id . '">' . e($code) . '</pre></div></div>';
    }
    echo '</div>';
}
