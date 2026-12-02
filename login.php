<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

start_session();
$mode = $mode ?? 'login';
if (current_user()) redirect('dashboard');

// Where to go after login (only local paths)
$next = (input('next', 500, 'get') ?: input('next'));
$next = safe_next($next);
$plan = preg_replace('/[^a-z]/', '', (input('plan', 500, 'get') ?: input('plan')));
if (!$next && $plan && plan($plan)) $next = '/dashboard/billing?plan=' . $plan;

$error = null;
$step = isset($_SESSION['otp_mobile']) ? 'otp' : 'mobile';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = input('action', 20);

    if ($action === 'change') {
        unset($_SESSION['otp_mobile']);
        $step = 'mobile';
    } elseif ($action === 'send' || $action === 'resend') {
        $mobile = $action === 'resend' ? ($_SESSION['otp_mobile'] ?? null) : normalize_mobile(input('mobile'));
        if (!$mobile) {
            $error = 'Please enter a valid 10-digit Indian mobile number.';
            $step = 'mobile';
        } elseif ($mode === 'signup' && empty($_POST['agree']) && $action === 'send') {
            $error = 'Please accept the Terms of Service to continue.';
            $step = 'mobile';
        } else {
            $error = otp_send($mobile);
            if (!$error) {
                $_SESSION['otp_mobile'] = $mobile;
                $step = 'otp';
                flash('success', 'OTP sent to +91 ' . $mobile . '. It is valid for 5 minutes.');
            } else {
                $step = $action === 'resend' ? 'otp' : 'mobile';
            }
        }
    } elseif ($action === 'verify') {
        $mobile = $_SESSION['otp_mobile'] ?? null;
        $otp = preg_replace('/\D/', '', input('otp'));
        if (!$mobile) {
            $step = 'mobile';
        } elseif (strlen($otp) !== 6) {
            $error = 'Please enter the 6-digit OTP.';
        } else {
            $error = otp_verify($mobile, $otp);
            if (!$error) {
                unset($_SESSION['otp_mobile']);
                $pdo = db();
                $st = $pdo->prepare('SELECT * FROM users WHERE mobile = ?');
                $st->execute([$mobile]);
                $user = $st->fetch();
                if ($user && $user['status'] !== 'active') {
                    $error = 'This account is blocked. Please contact support.';
                    $step = 'mobile';
                } else {
                    if (!$user) {
                        $pdo->beginTransaction();
                        $pdo->prepare('INSERT INTO users (mobile) VALUES (?)')->execute([$mobile]);
                        $uid = (int)$pdo->lastInsertId();
                        create_key_for($uid, 'Default');
                        $pdo->commit();
                        login_user($uid);
                        flash('success', 'Welcome! Your free API key is ready – 1,000 hits every month.');
                        redirect('dashboard/profile?welcome=1' . ($next ? '&next=' . rawurlencode($next) : ''));
                    }
                    login_user((int)$user['id']);
                    redirect($next ?: 'dashboard');
                }
            }
        }
    }
}

$isSignup = $mode === 'signup';
page_head([
    'title' => $isSignup ? 'Get a Free Gold Rate API Key – Sign Up | GoldRateAPI' : 'Log in | GoldRateAPI',
    'description' => $isSignup
        ? 'Create your free GoldRateAPI account with mobile OTP and get an instant API key with 1,000 free hits every month.'
        : 'Log in to your GoldRateAPI dashboard with mobile OTP.',
    'path' => $isSignup ? 'signup' : 'login',
    'nav' => 'login',
    'noindex' => !$isSignup,
    'crumbs' => [[$isSignup ? 'Get a free API key' : 'Log in', $isSignup ? 'signup' : 'login']],
]);
?>
<section class="section" style="padding-top:30px">
  <div class="wrap">
    <div style="max-width:460px;margin:0 auto 14px"><?= crumbs_html([[$isSignup ? 'Get a free API key' : 'Log in', $isSignup ? 'signup' : 'login']]) ?></div>
    <div class="form-card">
      <div class="center" style="margin-bottom:24px">
        <img src="/assets/img/logo.svg" width="48" height="48" alt="">
        <h1 style="font-size:1.8rem;margin:12px 0 6px"><?= $step === 'otp' ? 'Enter OTP' : ($isSignup ? 'Get your free API key' : 'Log in') ?></h1>
        <p class="muted mb0"><?= $step === 'otp'
            ? 'We sent a 6-digit code to +91 ' . e($_SESSION['otp_mobile'] ?? '')
            : ($isSignup ? '1,000 free hits every month. No card needed.' : 'Log in with your mobile number. No password needed.') ?></p>
      </div>
      <?= flashes() ?>
      <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

      <?php if ($step === 'mobile'): ?>
        <form method="post" novalidate>
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="send">
          <input type="hidden" name="next" value="<?= e($next) ?>">
          <input type="hidden" name="plan" value="<?= e($plan) ?>">
          <div class="field">
            <label for="mobile">Mobile number</label>
            <div class="input-prefix"><span>+91</span><input id="mobile" name="mobile" type="tel" inputmode="numeric" maxlength="10" autocomplete="tel-national" placeholder="98765 43210" required autofocus value="<?= e(input('mobile', 15)) ?>"></div>
          </div>
          <?php if ($isSignup): ?>
            <div class="field" style="display:flex;gap:10px;align-items:flex-start;font-size:14px">
              <input type="checkbox" id="agree" name="agree" value="1" style="margin-top:4px" <?= !empty($_POST['agree']) ? 'checked' : '' ?>>
              <label for="agree" style="font-weight:400;margin:0">I agree to the <a href="/terms" target="_blank">Terms of Service</a> and <a href="/privacy" target="_blank">Privacy Policy</a>.</label>
            </div>
          <?php endif; ?>
          <button class="btn btn-gold btn-block" type="submit">Send OTP</button>
        </form>
        <p class="center hint mt2"><?= $isSignup ? 'Already have an account? <a href="/login">Log in</a>' : 'New here? <a href="/signup">Get a free API key</a>' ?></p>
      <?php else: ?>
        <form method="post" novalidate>
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="verify">
          <input type="hidden" name="next" value="<?= e($next) ?>">
          <input type="hidden" name="plan" value="<?= e($plan) ?>">
          <div class="field">
            <label for="otp">6-digit OTP</label>
            <input id="otp" class="otp-input" name="otp" type="text" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="\d{6}" required autofocus>
          </div>
          <button class="btn btn-gold btn-block" type="submit">Verify &amp; continue</button>
        </form>
        <div class="flex between mt2" style="font-size:14px">
          <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="change"><button class="btn btn-ghost btn-sm" type="submit">Change number</button></form>
          <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="resend"><button class="btn btn-ghost btn-sm" type="submit">Resend OTP</button></form>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php page_foot();
