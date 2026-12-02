<?php
declare(strict_types=1);

/**
 * Rate types offered to customers.
 *  spot = local bullion (spot) market based rate  -> master key with Lalji ON
 *  mcx  = MCX exchange rate                         -> master key with Lalji OFF
 * All rates are EXCLUDING GST.
 */
const RATE_TYPES = [
    'spot' => [
        'label' => 'Bullion Spot Rate',
        'short' => 'Spot',
        'desc'  => 'Physical bullion market (spot) rate, as traded by local bullion dealers.',
    ],
    'mcx' => [
        'label' => 'MCX Exchange Rate',
        'short' => 'MCX',
        'desc'  => 'Benchmark rate derived directly from the live MCX commodity exchange price.',
    ],
];

const RATE_UNITS = [
    'gold'     => ['unit' => '10 g',  'grams' => 10],
    'silver'   => ['unit' => '1 kg',  'grams' => 1000],
    'platinum' => ['unit' => '10 g',  'grams' => 10],
];

function rate_type(?string $t): string
{
    $t = strtolower(trim((string)$t));
    return isset(RATE_TYPES[$t]) ? $t : 'spot';
}

/**
 * Returns normalised rates for a type. Calls the master API at most once per cache window,
 * with a file lock so many visitors never cause many upstream calls.
 * If the master is down, the last good rates are returned with "stale" => true.
 */
function get_rates(string $type): ?array
{
    $type = rate_type($type);
    $dir = ROOT . '/storage/cache';
    $file = "$dir/rates_$type.json";
    $ttl = (int)cfg('upstream.cache_sec', 5);

    $cached = is_file($file) ? json_decode((string)file_get_contents($file), true) : null;
    if ($cached && (time() - (int)$cached['_fetched']) < $ttl) {
        return finalize_rates($cached, $type, false);
    }

    $lock = @fopen("$dir/rates_$type.lock", 'c');
    $haveLock = $lock && flock($lock, LOCK_EX | LOCK_NB);
    if ($lock && !$haveLock && $cached) {
        // another request is refreshing right now -> serve current copy
        fclose($lock);
        return finalize_rates($cached, $type, false);
    }
    // We hold the lock, OR the cache folder is not writable / nothing cached yet -> fetch directly.
    $fresh = fetch_upstream($type);
    if ($fresh) {
        $fresh['_fetched'] = time();
        if (@file_put_contents($file . '.tmp', json_encode($fresh)) !== false) @rename($file . '.tmp', $file);
    }
    if ($lock) { if ($haveLock) flock($lock, LOCK_UN); fclose($lock); }
    if ($fresh) return finalize_rates($fresh, $type, false);
    // upstream failed -> serve last good copy as stale
    return $cached ? finalize_rates($cached, $type, (time() - (int)$cached['_fetched']) > 120) : null;
}

/** Domain this site is registered with on the master API (sent as Origin / Referer). */
function upstream_domain(): string
{
    $d = trim((string)cfg('upstream.domain', ''));
    if ($d === '') $d = (string)parse_url((string)cfg('site_url'), PHP_URL_HOST);
    return preg_replace('~^https?://|/.*$~', '', $d);
}

function upstream_headers(string $key): array
{
    $d = upstream_domain();
    return [
        'X-API-Key: ' . $key, 'Accept: application/json',
        'Origin: https://' . $d, 'Referer: https://' . $d . '/',
    ];
}

function fetch_upstream(string $type): ?array
{
    $key = (string)cfg('upstream.key_' . $type);
    if ($key === '' || str_starts_with($key, 'PUT_')) { log_line('upstream.log', "$type key-missing (fill upstream.key_$type in config.php)"); return null; }
    $ch = curl_init(cfg('upstream.url'));
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => (int)cfg('upstream.timeout', 6),
        CURLOPT_CONNECTTIMEOUT => 4,
        CURLOPT_HTTPHEADER => upstream_headers($key),
        CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; GoldRateAPI/1.0; +https://goldrateapi.in)',
    ]);
    $body = curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $cerr = curl_error($ch);
    curl_close($ch);
    if ($body === false || $code !== 200) {
        log_line('upstream.log', "$type http=$code err=$cerr body=" . substr((string)$body, 0, 200));
        return null;
    }
    $d = json_decode((string)$body, true);
    if (!is_array($d) || empty($d['success'])) {
        log_line('upstream.log', "$type bad-body " . substr((string)$body, 0, 200));
        return null;
    }
    $num = static fn($v) => is_numeric($v) ? round((float)$v, 2) : null;
    $out = [
        'gold_24k' => $num($d['gold_24k'] ?? null),
        'gold_22k' => $num($d['gold_22k'] ?? null),
        'gold_18k' => $num($d['gold_18k'] ?? null),
        'silver'   => $num($d['silver'] ?? null),
        'platinum' => $num($d['platinum'] ?? null),
        'source_time' => $d['updated_at'] ?? ($d['timestamp'] ?? null),
    ];
    if (!$out['gold_24k']) return null; // never cache an empty/zero rate
    return $out;
}

function finalize_rates(array $r, string $type, bool $stale): array
{
    $per = static fn($v, $g) => $v ? round($v / $g, 2) : null;
    $out = [
        'type'       => $type,
        'type_label' => RATE_TYPES[$type]['label'],
        'currency'   => 'INR',
        'gst'        => 'excluded',
        'gold' => [
            'unit' => RATE_UNITS['gold']['unit'],
            '24k'  => $r['gold_24k'],
            '22k'  => $r['gold_22k'],
            '18k'  => $r['gold_18k'],
            'per_gram' => [
                '24k' => $per($r['gold_24k'], 10),
                '22k' => $per($r['gold_22k'], 10),
                '18k' => $per($r['gold_18k'], 10),
            ],
        ],
        'silver' => [
            'unit' => RATE_UNITS['silver']['unit'],
            'rate' => $r['silver'],
            'per_gram' => $per($r['silver'], 1000),
        ],
    ];
    if (!empty($r['platinum'])) {
        $out['platinum'] = ['unit' => RATE_UNITS['platinum']['unit'], 'rate' => $r['platinum'], 'per_gram' => $per($r['platinum'], 10)];
    }
    $out['updated_at'] = date('c', (int)$r['_fetched']);
    $out['stale'] = $stale;
    return $out;
}
