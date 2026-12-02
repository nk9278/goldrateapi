<?php
declare(strict_types=1);

define('ROOT', dirname(__DIR__));

if (!is_file(ROOT . '/config.php')) {
    http_response_code(500);
    exit('Setup needed: copy config.sample.php to config.php and fill in your settings.');
}
$GLOBALS['CFG'] = require ROOT . '/config.php';

date_default_timezone_set(cfg('timezone', 'Asia/Kolkata'));
error_reporting(E_ALL);
ini_set('display_errors', cfg('debug') ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', ROOT . '/storage/logs/php-error.log');

require ROOT . '/includes/helpers.php';
require ROOT . '/includes/rates.php';
require ROOT . '/includes/auth.php';
require ROOT . '/includes/layout.php';
require ROOT . '/includes/snippets.php';
require ROOT . '/includes/dash.php';
require ROOT . '/includes/payments.php';
require ROOT . '/includes/landing.php';
require ROOT . '/includes/blog.php';
require ROOT . '/includes/site-pages.php';
require ROOT . '/includes/security.php';

sec_enforce();

function cfg(string $path, $default = null)
{
    $v = $GLOBALS['CFG'];
    foreach (explode('.', $path) as $p) {
        if (!is_array($v) || !array_key_exists($p, $v)) return $default;
        $v = $v[$p];
    }
    return $v;
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $d = cfg('db');
        $pdo = new PDO(
            "mysql:host={$d['host']};dbname={$d['name']};charset=utf8mb4",
            $d['user'], $d['pass'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
        $pdo->exec("SET time_zone = '+05:30'");
    }
    return $pdo;
}

function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_name('gra_sess');
    session_set_cookie_params([
        'lifetime' => 0, 'path' => '/', 'secure' => $secure,
        'httponly' => true, 'samesite' => 'Lax',
    ]);
    session_start();
}
