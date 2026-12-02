<?php
declare(strict_types=1);

function e($s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    return rtrim(cfg('site_url'), '/') . '/' . ltrim($path, '/');
}

function redirect(string $path): void
{
    header('Location: ' . (preg_match('~^https?://~', $path) ? $path : '/' . ltrim($path, '/')));
    exit;
}

function inr($n, int $dec = 0): string
{
    // Indian number format: 1,23,456.78
    $n = (float)$n;
    $neg = $n < 0; $n = abs($n);
    $whole = (string)floor($n);
    $frac = $dec > 0 ? '.' . str_pad((string)round(($n - floor($n)) * (10 ** $dec)), $dec, '0', STR_PAD_LEFT) : '';
    if (strlen($whole) > 3) {
        $last3 = substr($whole, -3);
        $rest = substr($whole, 0, -3);
        $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
        $whole = $rest . ',' . $last3;
    }
    return ($neg ? '-' : '') . $whole . $frac;
}

function csrf_token(): string
{
    start_session();
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    start_session();
    $t = $_POST['csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (!is_string($t) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $t)) {
        http_response_code(403);
        exit('Session expired. Please go back and try again.');
    }
}

function flash(string $type, string $msg): void
{
    start_session();
    $_SESSION['flash'][] = [$type, $msg];
}

function flashes(): string
{
    start_session();
    $out = '';
    foreach ($_SESSION['flash'] ?? [] as [$t, $m]) {
        $out .= '<div class="alert alert-' . e($t) . '">' . e($m) . '</div>';
    }
    unset($_SESSION['flash']);
    return $out;
}

function client_ip(): string
{
    return substr($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0', 0, 45);
}

function normalize_mobile(string $m): ?string
{
    $m = preg_replace('/\D+/', '', $m);
    if (strlen($m) === 12 && str_starts_with($m, '91')) $m = substr($m, 2);
    if (strlen($m) === 11 && $m[0] === '0') $m = substr($m, 1);
    return preg_match('/^[6-9]\d{9}$/', $m) ? $m : null;
}

function new_api_key(): string
{
    return 'gra_' . bin2hex(random_bytes(18)); // 40 chars
}

function mask_key(string $k): string
{
    return substr($k, 0, 8) . str_repeat('•', 20) . substr($k, -6);
}

function plan(string $code): ?array
{
    static $cache = [];
    if (!isset($cache[$code])) {
        $st = db()->prepare('SELECT * FROM plans WHERE code = ?');
        $st->execute([$code]);
        $cache[$code] = $st->fetch() ?: null;
    }
    return $cache[$code];
}

function all_plans(): array
{
    return db()->query('SELECT * FROM plans WHERE is_active = 1 ORDER BY sort_order')->fetchAll();
}

/** Effective plan: falls back to free when a paid plan has expired. */
function user_plan(array $user): array
{
    $code = $user['plan_code'];
    if ($code !== 'free' && $user['plan_expires'] && strtotime($user['plan_expires']) < time()) {
        $code = 'free';
    }
    return plan($code) ?? plan('free');
}

function month_hits(int $userId, ?string $ym = null): int
{
    $st = db()->prepare('SELECT hits FROM usage_monthly WHERE user_id = ? AND ym = ?');
    $st->execute([$userId, $ym ?? date('Y-m')]);
    return (int)($st->fetchColumn() ?: 0);
}

function create_key_for(int $userId, string $label = 'Default'): string
{
    $k = new_api_key();
    db()->prepare('INSERT INTO api_keys (user_id, label, api_key) VALUES (?,?,?)')->execute([$userId, $label, $k]);
    return $k;
}

function log_line(string $file, string $line): void
{
    @file_put_contents(ROOT . '/storage/logs/' . $file, date('c') . ' ' . $line . "\n", FILE_APPEND | LOCK_EX);
}

/** Safe scalar input: arrays are dropped, value trimmed and length-limited. */
function input(string $key, int $max = 500, string $src = 'post'): string
{
    $arr = $src === 'get' ? $_GET : $_POST;
    $v = $arr[$key] ?? '';
    if (!is_scalar($v)) return '';
    return mb_substr(trim((string)$v), 0, $max);
}

/** Only allow redirects to this site's own paths. */
function safe_next(string $next): string
{
    return (preg_match('~^/[a-z0-9/_\-?=&.]*$~i', $next) && !str_starts_with($next, '//') && !str_contains($next, '\\')) ? $next : '';
}
