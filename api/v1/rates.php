<?php
/**
 * GET /api/v1/rates?type=spot|mcx|both
 * Auth: header "X-API-Key: gra_xxx"  (or "Authorization: Bearer gra_xxx", or ?api_key=gra_xxx)
 * All rates are in INR and EXCLUDE GST.
 */
declare(strict_types=1);
require dirname(__DIR__, 2) . '/includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

function api_out(int $code, array $body): void
{
    http_response_code($code);
    echo json_encode($body, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

function api_err(int $code, string $error, string $message, array $extra = []): void
{
    api_out($code, ['success' => false, 'error' => $error, 'message' => $message] + $extra);
}

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin !== '') {
    header('Access-Control-Allow-Origin: ' . $origin);
    header('Vary: Origin');
    header('Access-Control-Allow-Headers: X-API-Key, Authorization, Content-Type');
    header('Access-Control-Allow-Methods: GET, OPTIONS');
    header('Access-Control-Expose-Headers: X-RateLimit-Limit, X-Hits-Remaining, X-Plan');
}
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') { http_response_code(204); exit; }
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') api_err(405, 'method_not_allowed', 'Use GET.');

/* ---- API key ---- */
$key = $_SERVER['HTTP_X_API_KEY'] ?? '';
if ($key === '' && preg_match('/Bearer\s+(\S+)/i', $_SERVER['HTTP_AUTHORIZATION'] ?? '', $m)) $key = $m[1];
if ($key === '') $key = input('api_key', 500, 'get');
$key = trim($key);
if (!preg_match('/^gra_[a-f0-9]{36}$/', $key)) {
    api_err(401, 'invalid_api_key', 'Missing or invalid API key. Get a free key at ' . url('signup'));
}

$pdo = db();
sec_migrate();
$st = $pdo->prepare('SELECT k.id AS key_id, k.status AS key_status, k.allowed_domains, k.allowed_ips, u.*
                     FROM api_keys k JOIN users u ON u.id = k.user_id WHERE k.api_key = ?');
$st->execute([$key]);
$row = $st->fetch();
if (!$row || $row['key_status'] !== 'active') api_err(401, 'invalid_api_key', 'This API key is not valid or has been revoked.');
if ($row['status'] !== 'active') api_err(403, 'account_blocked', 'This account is blocked. Please contact support.');

/* ---- Whitelist: browser calls need an allowed DOMAIN, server calls need an allowed IP ---- */
$requireWl = (bool)cfg('security.require_whitelist', true);
$callerIp = client_ip();
if ($origin !== '') {
    $host = strtolower((string)parse_url($origin, PHP_URL_HOST));
    $domains = array_filter(array_map('trim', explode(',', strtolower((string)$row['allowed_domains']))));
    if (!$domains && $requireWl) {
        api_err(403, 'domain_not_whitelisted', "Add $host under Dashboard → API keys → Allowed domains to use this key in a browser.");
    }
    if ($domains) {
        $ok = false;
        foreach ($domains as $d) {
            $d = preg_replace('/^www\./', '', preg_replace('~^https?://|/.*$~', '', $d));
            if ($host === $d || $host === "www.$d" || str_ends_with($host, ".$d")) { $ok = true; break; }
        }
        if (!$ok) api_err(403, 'domain_not_allowed', "This key is not allowed on $host. Add the domain in your dashboard.");
    }
} else {
    $ips = trim((string)$row['allowed_ips']);
    if ($ips === '' && $requireWl) {
        api_err(403, 'ip_not_whitelisted', "Server calls need a whitelisted IP. Add $callerIp under Dashboard → API keys → Allowed server IPs.", ['your_ip' => $callerIp]);
    }
    if ($ips !== '' && !ip_in_list($callerIp, $ips)) {
        api_err(403, 'ip_not_allowed', "IP $callerIp is not whitelisted for this key. Add it in your dashboard.", ['your_ip' => $callerIp]);
    }
}

/* ---- Params ---- */
$type = strtolower(input('type', 10, 'get') ?: 'spot');
if (!in_array($type, ['spot', 'mcx', 'both'], true)) api_err(400, 'invalid_type', 'type must be spot, mcx or both.');

/* ---- Limits ---- */
$plan = user_plan($row);
$uid = (int)$row['id'];
$ym = date('Y-m');
$used = month_hits($uid, $ym);
$limit = (int)$plan['monthly_hits'];

header('X-RateLimit-Limit: ' . $limit);
header('X-Plan: ' . $plan['code']);

if ($used >= $limit) {
    header('X-Hits-Remaining: 0');
    api_err(429, 'monthly_limit_reached',
        "You have used all {$limit} hits of the {$plan['name']} plan this month. Upgrade at " . url('pricing'),
        ['upgrade_url' => url('pricing'), 'resets_on' => date('Y-m-01', strtotime('first day of next month'))]);
}

$bucket = intdiv(time(), 60);
$pdo->prepare('INSERT INTO rate_minute (user_id, bucket, hits) VALUES (?,?,1) ON DUPLICATE KEY UPDATE hits = hits + 1')
    ->execute([$uid, $bucket]);
$st = $pdo->prepare('SELECT hits FROM rate_minute WHERE user_id = ? AND bucket = ?');
$st->execute([$uid, $bucket]);
if ((int)$st->fetchColumn() > (int)$plan['per_minute']) {
    header('Retry-After: ' . (60 - time() % 60));
    api_err(429, 'too_many_requests', "Per-minute limit of {$plan['per_minute']} requests reached. Please slow down.");
}

/* ---- Rates ---- */

if ($type === 'both') {
    $spot = get_rates('spot'); $mcx = get_rates('mcx');
    if (!$spot || !$mcx) api_err(503, 'rates_unavailable', 'Rates are temporarily unavailable. Please retry in a few seconds.');
    $data = ['spot' => $spot, 'mcx' => $mcx];
} else {
    $data = get_rates($type);
    if (!$data) api_err(503, 'rates_unavailable', 'Rates are temporarily unavailable. Please retry in a few seconds.');
}

/* ---- Count the hit (only successful responses are counted) ---- */
$pdo->prepare('INSERT INTO usage_monthly (user_id, ym, hits) VALUES (?,?,1) ON DUPLICATE KEY UPDATE hits = hits + 1')->execute([$uid, $ym]);
$pdo->prepare('INSERT INTO usage_daily (user_id, day, hits) VALUES (?,CURDATE(),1) ON DUPLICATE KEY UPDATE hits = hits + 1')->execute([$uid]);
$pdo->prepare('UPDATE api_keys SET last_used = NOW() WHERE id = ?')->execute([$row['key_id']]);
if (random_int(1, 200) === 1) $pdo->prepare('DELETE FROM rate_minute WHERE bucket < ?')->execute([$bucket - 10]);

header('X-Hits-Remaining: ' . max(0, $limit - $used - 1));

api_out(200, ['success' => true, 'data' => $data, 'usage' => [
    'plan' => $plan['code'], 'monthly_limit' => $limit, 'used' => $used + 1, 'remaining' => max(0, $limit - $used - 1),
]]);
