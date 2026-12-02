<?php
declare(strict_types=1);

function current_user(): ?array
{
    start_session();
    static $u = false;
    if ($u === false) {
        $u = null;
        if (!empty($_SESSION['uid'])) {
            $st = db()->prepare('SELECT * FROM users WHERE id = ? AND status = "active"');
            $st->execute([$_SESSION['uid']]);
            $u = $st->fetch() ?: null;
            if (!$u) unset($_SESSION['uid']);
        }
    }
    return $u;
}

function require_login(): array
{
    $u = current_user();
    if (!$u) {
        flash('info', 'Please log in to continue.');
        redirect('login?next=' . rawurlencode($_SERVER['REQUEST_URI'] ?? '/dashboard'));
    }
    return $u;
}

function login_user(int $id): void
{
    start_session();
    session_regenerate_id(true);
    $_SESSION['uid'] = $id;
    db()->prepare('UPDATE users SET last_login = NOW() WHERE id = ?')->execute([$id]);
}

function logout_user(): void
{
    start_session();
    $_SESSION = [];
    session_destroy();
}

/* ---------------- OTP ---------------- */

/** @return string|null error message, null on success */
function otp_send(string $mobile): ?string
{
    $pdo = db();
    $ip = client_ip();

    $st = $pdo->prepare('SELECT COUNT(*) FROM otp_codes WHERE mobile = ? AND created_at > NOW() - INTERVAL 10 MINUTE');
    $st->execute([$mobile]);
    if ((int)$st->fetchColumn() >= 3) return 'Too many OTP requests for this number. Please try again after 10 minutes.';

    $st = $pdo->prepare('SELECT COUNT(*) FROM otp_codes WHERE ip = ? AND created_at > NOW() - INTERVAL 1 HOUR');
    $st->execute([$ip]);
    if ((int)$st->fetchColumn() >= 10) return 'Too many OTP requests. Please try again later.';

    $st = $pdo->prepare('SELECT created_at FROM otp_codes WHERE mobile = ? ORDER BY id DESC LIMIT 1');
    $st->execute([$mobile]);
    $last = $st->fetchColumn();
    if ($last && time() - strtotime($last) < 30) return 'Please wait 30 seconds before requesting a new OTP.';

    $otp = (string)random_int(100000, 999999);
    $pdo->prepare('UPDATE otp_codes SET used = 1 WHERE mobile = ? AND used = 0')->execute([$mobile]);
    $pdo->prepare('INSERT INTO otp_codes (mobile, code_hash, ip, expires_at) VALUES (?,?,?, NOW() + INTERVAL 5 MINUTE)')
        ->execute([$mobile, password_hash($otp, PASSWORD_DEFAULT), $ip]);

    if (!sms_send_otp($mobile, $otp)) return 'Could not send OTP right now. Please try again in a minute.';
    return null;
}

/** @return string|null error message, null on success */
function otp_verify(string $mobile, string $otp): ?string
{
    $pdo = db();
    $st = $pdo->prepare('SELECT * FROM otp_codes WHERE mobile = ? AND used = 0 ORDER BY id DESC LIMIT 1');
    $st->execute([$mobile]);
    $row = $st->fetch();
    if (!$row || strtotime($row['expires_at']) < time()) return 'OTP expired. Please request a new one.';
    if ((int)$row['attempts'] >= 5) return 'Too many wrong attempts. Please request a new OTP.';
    if (!password_verify($otp, $row['code_hash'])) {
        $pdo->prepare('UPDATE otp_codes SET attempts = attempts + 1 WHERE id = ?')->execute([$row['id']]);
        return 'Incorrect OTP. Please check and try again.';
    }
    $pdo->prepare('UPDATE otp_codes SET used = 1 WHERE id = ?')->execute([$row['id']]);
    return null;
}

function sms_send_otp(string $mobile, string $otp): bool
{
    $provider = cfg('sms.provider', 'log');

    if ($provider === 'log') {
        // LOCAL TESTING ONLY - never use on the live site
        log_line('otp.log', "$mobile $otp");
        return true;
    }

    if ($provider === 'msg91') {
        $q = http_build_query([
            'template_id' => cfg('sms.msg91_template_id'),
            'mobile' => '91' . $mobile,
            'otp' => $otp,
        ]);
        $ch = curl_init('https://control.msg91.com/api/v5/otp?' . $q);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true, CURLOPT_POST => true, CURLOPT_TIMEOUT => 10,
            CURLOPT_POSTFIELDS => json_encode(['OTP' => $otp]),
            CURLOPT_HTTPHEADER => ['authkey: ' . cfg('sms.msg91_authkey'), 'Content-Type: application/json'],
        ]);
        $res = curl_exec($ch); curl_close($ch);
        $ok = $res && (json_decode((string)$res, true)['type'] ?? '') === 'success';
        if (!$ok) log_line('sms.log', "msg91 fail $mobile " . substr((string)$res, 0, 200));
        return $ok;
    }

    // generic HTTP SMS gateway (e.g. sms.2ndcode.com)
    $u = str_replace(['{mobile}', '{otp}'], [rawurlencode($mobile), rawurlencode($otp)], (string)cfg('sms.http_url'));
    $ch = curl_init($u);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10]);
    if (strtoupper((string)cfg('sms.http_method', 'GET')) === 'POST') curl_setopt($ch, CURLOPT_POST, true);
    $res = curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($res === false || $code >= 400) { log_line('sms.log', "http fail $mobile code=$code"); return false; }
    return true;
}

/* ---------------- Admin ---------------- */

function is_admin(): bool
{
    start_session();
    return !empty($_SESSION['is_admin']);
}

function require_admin(): void
{
    start_session();
    // 30-minute idle timeout for the admin panel
    if (is_admin() && (time() - (int)($_SESSION['admin_seen'] ?? 0)) > 1800) {
        unset($_SESSION['is_admin']);
        flash('info', 'Admin session expired. Please log in again.');
    }
    if (!is_admin()) redirect('admin/login');
    $_SESSION['admin_seen'] = time();
}
