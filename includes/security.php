<?php
declare(strict_types=1);

/**
 * Anti-scraping monitor + permanent IP blocks.
 *
 * Every time an IP receives live rates from the WEBSITE (page with rate board, live-board refresh,
 * copy / print-screen / bot signals from the browser) we record it. If the same IP keeps taking
 * rates continuously for longer than security.watch_minutes (default 45, choose 30–60), it is
 * blocked permanently. Paying API customers are not affected (API uses keys + whitelist).
 */

function sec_cfg(string $k, $default)
{
    return cfg('security.' . $k, $default);
}

/** Creates the security tables / columns once (no manual SQL needed). */
function sec_migrate(): void
{
    $flag = ROOT . '/storage/cache/.sec_migrated_v1';
    if (is_file($flag)) return;
    $pdo = db();
    $pdo->exec("CREATE TABLE IF NOT EXISTS ip_watch (
        ip VARCHAR(45) NOT NULL PRIMARY KEY,
        streak_start INT UNSIGNED NOT NULL, last_seen INT UNSIGNED NOT NULL,
        active_minutes INT UNSIGNED NOT NULL DEFAULT 1, last_minute INT UNSIGNED NOT NULL,
        events INT UNSIGNED NOT NULL DEFAULT 1, copies INT UNSIGNED NOT NULL DEFAULT 0,
        prints INT UNSIGNED NOT NULL DEFAULT 0, bot TINYINT(1) NOT NULL DEFAULT 0,
        ua VARCHAR(255) NULL, last_path VARCHAR(200) NULL,
        INDEX (last_seen)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS ip_blocks (
        ip VARCHAR(45) NOT NULL PRIMARY KEY,
        reason VARCHAR(255) NOT NULL, ua VARCHAR(255) NULL,
        auto TINYINT(1) NOT NULL DEFAULT 1, created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $col = $pdo->query("SHOW COLUMNS FROM api_keys LIKE 'allowed_ips'")->fetch();
    if (!$col) $pdo->exec("ALTER TABLE api_keys ADD COLUMN allowed_ips VARCHAR(500) NULL AFTER allowed_domains");
    @file_put_contents($flag, date('c'));
}

function ip_is_blocked(string $ip): ?array
{
    static $cache = [];
    if (!array_key_exists($ip, $cache)) {
        $st = db()->prepare('SELECT * FROM ip_blocks WHERE ip = ?');
        $st->execute([$ip]);
        $cache[$ip] = $st->fetch() ?: null;
    }
    return $cache[$ip];
}

/** Called on every website request (not admin, not API key calls). Shows a block page for blocked IPs. */
function sec_enforce(): void
{
    if (PHP_SAPI === 'cli') return;
    $path = (string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if (preg_match('~^/(admin|api/v1/|api/pay/)~', $path)) return;
    try { sec_migrate(); $b = ip_is_blocked(client_ip()); } catch (Throwable $e) { return; }
    if (!$b) return;
    http_response_code(403);
    header('Cache-Control: no-store');
    header('X-Robots-Tag: noindex');
    if (str_starts_with($path, '/api/')) { header('Content-Type: application/json'); exit('{"success":false,"error":"blocked"}'); }
    $mail = e(cfg('support_email'));
    exit('<!doctype html><meta name="viewport" content="width=device-width,initial-scale=1"><title>Access blocked</title><body style="font:16px system-ui;max-width:560px;margin:80px auto;padding:0 20px;color:#17130d"><h1>Access blocked</h1><p>Your network was blocked because it collected rates from this website automatically for a long time. Website rates are for personal viewing only.</p><p>To use our rates in your product, use the <strong>GoldRateAPI</strong> with your own key. If you think this is a mistake, email <a href="mailto:' . $mail . '">' . $mail . '</a> with this code: <code>' . e(substr(hash('sha256', client_ip()), 0, 10)) . '</code></p></body>');
}

function sec_never_block(string $ip): bool
{
    if (in_array($ip, (array)sec_cfg('never_block_ips', []), true)) return true;
    if (in_array($ip, ['127.0.0.1', '::1'], true) && !cfg('debug')) return true;
    start_session();
    if (!empty($_SESSION['is_admin']) || !empty($_SESSION['uid'])) return true; // logged-in customers and admin
    return false;
}

/** Real search-engine crawler? (verified by reverse + forward DNS, only checked before blocking) */
function sec_is_search_bot(string $ip, string $ua): bool
{
    if (!preg_match('~googlebot|bingbot|applebot|duckduckbot|yandex|baiduspider|gptbot|claudebot|perplexitybot~i', $ua)) return false;
    $host = @gethostbyaddr($ip);
    if (!$host || $host === $ip) return false;
    if (!preg_match('~\.(googlebot\.com|google\.com|search\.msn\.com|applebot\.apple\.com|openai\.com|anthropic\.com|perplexity\.ai|yandex\.(ru|net|com)|crawl\.baidu\.com)$~i', $host)) return false;
    return in_array($ip, (array)@gethostbynamel($host), true);
}

function sec_block(string $ip, string $reason, string $ua = '', bool $auto = true): void
{
    db()->prepare('INSERT IGNORE INTO ip_blocks (ip, reason, ua, auto) VALUES (?,?,?,?)')->execute([$ip, mb_substr($reason, 0, 255), mb_substr($ua, 0, 255), $auto ? 1 : 0]);
    log_line('security.log', "BLOCK $ip | $reason | $ua");
}

/**
 * Record one "rate taken from the website" event.
 * $kind: view (page with rates) | poll (live board refresh) | copy | print | bot
 */
function sec_record(string $kind): void
{
    if (PHP_SAPI === 'cli') return;
    try {
        sec_migrate();
        $ip = client_ip();
        if (sec_never_block($ip)) return;
        $ua = mb_substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255);
        $path = mb_substr((string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), 0, 200);
        $now = time(); $minute = intdiv($now, 60);
        $gap = (int)sec_cfg('gap_minutes', 10) * 60;
        $pdo = db();

        $st = $pdo->prepare('SELECT * FROM ip_watch WHERE ip = ?');
        $st->execute([$ip]);
        $w = $st->fetch();
        $isCopy = $kind === 'copy' ? 1 : 0; $isPrint = $kind === 'print' ? 1 : 0; $isBot = $kind === 'bot' ? 1 : 0;

        if (!$w || $now - (int)$w['last_seen'] > $gap) {
            // new streak
            $pdo->prepare('REPLACE INTO ip_watch (ip, streak_start, last_seen, active_minutes, last_minute, events, copies, prints, bot, ua, last_path) VALUES (?,?,?,?,?,?,?,?,?,?,?)')
                ->execute([$ip, $now, $now, 1, $minute, 1, $isCopy, $isPrint, $isBot, $ua, $path]);
            return;
        }
        $active = (int)$w['active_minutes'] + ($minute !== (int)$w['last_minute'] ? 1 : 0);
        $pdo->prepare('UPDATE ip_watch SET last_seen = ?, active_minutes = ?, last_minute = ?, events = events + 1, copies = copies + ?, prints = prints + ?, bot = GREATEST(bot, ?), ua = ?, last_path = ? WHERE ip = ?')
            ->execute([$now, $active, $minute, $isCopy, $isPrint, $isBot, $ua, $path, $ip]);

        // ---- Decision ----
        $durMin = max(1, intdiv($now - (int)$w['streak_start'], 60));
        $ratio = $active / $durMin;
        $copies = (int)$w['copies'] + $isCopy; $prints = (int)$w['prints'] + $isPrint; $bot = (int)$w['bot'] || $isBot;
        $reason = null;
        if ($durMin >= (int)sec_cfg('watch_minutes', 45) && $ratio >= (float)sec_cfg('min_active_ratio', 0.6)) {
            $reason = "Continuous rate collection for $durMin min ($active active minutes)";
        } elseif ($bot && $durMin >= (int)sec_cfg('bot_minutes', 10) && $active >= 5) {
            $reason = "Automated browser collecting rates for $durMin min";
        } elseif ($copies >= (int)sec_cfg('copy_limit', 40)) {
            $reason = "Copied rates $copies times in $durMin min";
        } elseif ($prints >= (int)sec_cfg('print_limit', 25)) {
            $reason = "Print-screen $prints times in $durMin min";
        }
        if ($reason && !sec_is_search_bot($ip, $ua)) sec_block($ip, $reason, $ua);
    } catch (Throwable $e) {
        log_line('security.log', 'ERR ' . $e->getMessage());
    }
}

/* ---------------- API key whitelist ---------------- */

function clean_ip_list(string $raw): string
{
    $out = [];
    foreach (preg_split('/[\s,]+/', trim($raw)) as $ip) {
        if ($ip !== '' && filter_var($ip, FILTER_VALIDATE_IP)) $out[$ip] = true;
    }
    return implode(',', array_slice(array_keys($out), 0, 10));
}

function ip_in_list(string $ip, ?string $list): bool
{
    foreach (array_filter(explode(',', (string)$list)) as $x) if (trim($x) === $ip) return true;
    return false;
}
