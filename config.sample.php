<?php
/**
 * GoldRateAPI.in configuration.
 * Copy this file to config.php and fill in the real values.
 * config.php is ignored by git, so secrets never go to GitHub.
 */

return [
    // ---- Site ----
    'site_name'    => 'GoldRateAPI',
    'site_url'     => 'https://goldrateapi.in',   // no trailing slash
    'support_email'=> 'support@goldrateapi.in',
    'support_phone'=> '+91 90260 45054',
    'whatsapp'     => '919026045054',
    'company'      => '2nd Code',                 // shown in footer / legal pages
    'company_url'  => 'https://2ndcode.com',
    'founder_name' => 'Nityanand',
    'founder_linkedin' => 'https://www.linkedin.com/in/nityanand-2ndcode',
    'legal_line'   => 'T&C apply. Rates are indicative, exclude GST, making charges and jeweller margin, and are for information only – not investment advice.',

    // ---- Analytics (each switches on only when filled) ----
    'analytics' => [
        'ga4_id'           => '',   // e.g. G-XXXXXXXXXX
        'gsc_verification' => '',   // only the content="..." value of the Search Console meta tag
    ],

    // ---- Real public profiles (sameAs + footer). Leave empty until they exist. ----
    'profiles' => [
        // 'linkedin'  => 'https://www.linkedin.com/company/...',
        // 'instagram' => 'https://www.instagram.com/...',
    ],
    'timezone'     => 'Asia/Kolkata',
    'debug'        => false,                      // true only on local machine

    // ---- Database (MySQL / MariaDB) ----
    'db' => [
        'host' => 'localhost',
        'name' => 'goldrateapi',
        'user' => 'goldrateapi',
        'pass' => 'CHANGE_ME',
    ],

    // ---- Upstream rate source (api.2ndcode.com master) ----
    // Two client keys registered in the master admin panel:
    //   spot = Lalji switch ON  (local bullion market based rate)
    //   mcx  = Lalji switch OFF (MCX exchange rate)
    'upstream' => [
        'url'       => 'https://api.2ndcode.com/metal-rate/api/latest.php',
        'key_spot'  => 'PUT_SPOT_KEY_HERE',
        'key_mcx'   => 'PUT_MCX_KEY_HERE',
        'domain'    => 'goldrateapi.in', // domain registered for these keys in the master admin (sent as Origin/Referer)
        'cache_sec' => 5,      // master is called at most once every N seconds per rate type
        'timeout'   => 6,
    ],

    // ---- OTP / SMS ----
    // provider: 'msg91' | 'http' | 'log'
    //   msg91 -> MSG91 OTP API (authkey + template_id)
    //   http  -> any GET/POST SMS URL, e.g. sms.2ndcode.com. Use {mobile} {otp} placeholders.
    //   log   -> no SMS, OTP is written to storage/logs/otp.log (LOCAL TESTING ONLY)
    'sms' => [
        'provider'         => 'msg91',
        'msg91_authkey'    => '',
        'msg91_template_id'=> '',
        'http_url'         => 'https://sms.2ndcode.com/api/send?mobile={mobile}&otp={otp}&key=YOUR_KEY',
        'http_method'      => 'GET',
    ],

    // ---- Razorpay (leave blank until gateway is approved) ----
    'razorpay' => [
        'key_id'         => '',
        'key_secret'     => '',
        'webhook_secret' => '',
    ],

    // ---- Security ----
    'security' => [
        'require_whitelist' => true,   // API keys work only from whitelisted server IPs / domains
        'watch_minutes'     => 45,     // block an IP that takes website rates continuously this long (30–60)
        'gap_minutes'       => 10,     // a pause longer than this starts a new streak
        'min_active_ratio'  => 0.6,    // share of minutes in the streak with activity
        'bot_minutes'       => 10,     // automated browsers are blocked sooner
        'copy_limit'        => 40,     // rate copies in one streak
        'print_limit'       => 25,     // print-screen key presses in one streak
        'never_block_ips'   => [],     // e.g. your office / shop IPs
    ],

    // ---- Admin panel (/admin) ----
    // Generate a hash with:  php -r "echo password_hash('your-password', PASSWORD_DEFAULT);"
    'admin' => [
        'username'      => 'admin',
        'password_hash' => '',
    ],
];
