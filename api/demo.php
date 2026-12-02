<?php
/**
 * Live rates for this website's OWN pages only (no API key). Not a public endpoint.
 * Anti-scraping: needs a page session + per-page token, same-origin browser request,
 * per-session and per-IP limits, blocks script user-agents, and returns display text only
 * (not the clean JSON that paid customers get).
 */
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');

function demo_deny(int $code): void
{
    http_response_code($code);
    exit(json_encode(['success' => false, 'message' => 'Use the API with your own free key: ' . url('signup')]));
}

start_session();
$ua = strtolower((string)($_SERVER['HTTP_USER_AGENT'] ?? ''));
$token = (string)($_SERVER['HTTP_X_GRA_TOKEN'] ?? '');
$sameSite = ($_SERVER['HTTP_SEC_FETCH_SITE'] ?? '') === 'same-origin';

if (empty($_SESSION['demo_ok']) || empty($_SESSION['demo_token']) || !hash_equals($_SESSION['demo_token'], $token)) demo_deny(403);
if (!$sameSite) demo_deny(403);
if ($ua === '' || preg_match('~curl|wget|python|httpclient|okhttp|java/|go-http|axios|node-fetch|postman|insomnia|scrapy|headless|phantom|selenium|puppeteer|playwright~', $ua)) demo_deny(403);

// Per-session: 8 requests / minute (page polls every 15 s)
$now = time();
$_SESSION['demo_hits'] = array_values(array_filter($_SESSION['demo_hits'] ?? [], fn($t) => $t > $now - 60));
if (count($_SESSION['demo_hits']) >= 8) demo_deny(429);
$_SESSION['demo_hits'][] = $now;
session_write_close();

// Per-IP: 30 requests / minute across all sessions
$dir = ROOT . '/storage/cache/ip';
if (!is_dir($dir)) @mkdir($dir, 0755, true);
$f = $dir . '/' . hash('sha256', client_ip() . date('YmdHi')) . '.cnt';
$n = (int)@file_get_contents($f) + 1;
@file_put_contents($f, (string)$n, LOCK_EX);
if (random_int(1, 50) === 1) foreach (glob("$dir/*.cnt") ?: [] as $old) if (filemtime($old) < $now - 180) @unlink($old);
if ($n > 30) demo_deny(429);

sec_record('poll');

/** Display text only – formatted strings, no raw numbers. */
$fmt = static fn($v) => $v ? '₹' . inr($v) : '—';
$out = ['success' => true];
foreach (['spot', 'mcx'] as $t) {
    $r = get_rates($t);
    if (!$r) { $out[$t] = null; continue; }
    $out[$t] = [
        'gold.24k' => $fmt($r['gold']['24k']), 'gold.22k' => $fmt($r['gold']['22k']), 'gold.18k' => $fmt($r['gold']['18k']),
        'silver.rate' => $fmt($r['silver']['rate']),
        'platinum.rate' => isset($r['platinum']) ? $fmt($r['platinum']['rate']) : null,
        'time' => date('h:i:s A', strtotime($r['updated_at'])),
    ];
}
echo json_encode($out, JSON_UNESCAPED_UNICODE);
