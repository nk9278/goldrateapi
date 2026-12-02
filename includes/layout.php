<?php
declare(strict_types=1);

/**
 * $m keys: title, description, path, schema (array of JSON-LD arrays), noindex (bool), body_class
 */
function page_head(array $m): void
{
    $site = cfg('site_name');
    $title = $m['title'] ?? $site;
    $desc = $m['description'] ?? 'Live gold, silver and platinum rate API for India. MCX exchange and bullion spot rates as JSON, excluding GST. Free 1,000 hits every month.';
    $canonical = url($m['path'] ?? '');
    $schema = $m['schema'] ?? [];
    $schema[] = [
        '@context' => 'https://schema.org', '@type' => 'Organization',
        '@id' => url('#org'), 'name' => $site, 'url' => url(),
        'logo' => url('assets/img/logo.svg'),
        'email' => cfg('support_email'),
        'contactPoint' => ['@type' => 'ContactPoint', 'telephone' => cfg('support_phone'), 'contactType' => 'customer support', 'areaServed' => 'IN', 'availableLanguage' => ['en', 'hi']],
    ];
    $u = current_user();
    $active = $m['nav'] ?? '';
    ?><!doctype html>
<html lang="en-IN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<?php if (!empty($m['noindex'])): ?><meta name="robots" content="noindex, nofollow"><?php else: ?><meta name="robots" content="index, follow, max-image-preview:large"><?php endif; ?>
<meta name="theme-color" content="#17130d">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e($site) ?>">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e(url('assets/img/og.png')) ?>">
<meta property="og:locale" content="en_IN">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="/assets/img/logo.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/app.css?v=1">
<?php foreach ($schema as $s): ?>
<script type="application/ld+json"><?= json_encode($s, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php endforeach; ?>
</head>
<body class="<?= e($m['body_class'] ?? '') ?>">
<a class="skip" href="#main">Skip to content</a>
<header class="site-header">
  <div class="wrap nav">
    <a class="brand" href="/" aria-label="<?= e($site) ?> home">
      <img src="/assets/img/logo.svg" width="34" height="34" alt="">
      <span>GoldRate<b>API</b></span>
    </a>
    <button class="nav-toggle" aria-label="Open menu" aria-expanded="false" onclick="document.body.classList.toggle('nav-open');this.setAttribute('aria-expanded',document.body.classList.contains('nav-open'))"><span></span><span></span><span></span></button>
    <nav class="nav-links" aria-label="Main">
      <a href="/live-gold-rate" class="<?= $active === 'live' ? 'on' : '' ?>">Live Rates</a>
      <a href="/pricing" class="<?= $active === 'pricing' ? 'on' : '' ?>">Pricing</a>
      <a href="/docs" class="<?= $active === 'docs' ? 'on' : '' ?>">Docs</a>
      <a href="/contact" class="<?= $active === 'contact' ? 'on' : '' ?>">Contact</a>
      <?php if ($u): ?>
        <a class="btn btn-gold btn-sm" href="/dashboard">Dashboard</a>
      <?php else: ?>
        <a href="/login" class="<?= $active === 'login' ? 'on' : '' ?>">Log in</a>
        <a class="btn btn-gold btn-sm" href="/signup">Get free API key</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main id="main">
<?php
}

function page_foot(): void
{
    $y = date('Y');
    ?>
</main>
<footer class="site-footer">
  <div class="wrap foot-grid">
    <div>
      <a class="brand brand-light" href="/"><img src="/assets/img/logo.svg" width="30" height="30" alt=""><span>GoldRate<b>API</b></span></a>
      <p class="muted">Live gold, silver and platinum rates for Indian jewellery websites and apps. All rates are excluding GST.</p>
    </div>
    <div>
      <h3>Product</h3>
      <a href="/live-gold-rate">Live gold rate today</a>
      <a href="/pricing">Pricing</a>
      <a href="/docs">API documentation</a>
      <a href="/signup">Get free API key</a>
    </div>
    <div>
      <h3>Company</h3>
      <a href="/contact">Contact &amp; support</a>
      <a href="/terms">Terms of service</a>
      <a href="/privacy">Privacy policy</a>
      <a href="/refund">Refund &amp; cancellation</a>
    </div>
    <div>
      <h3>Support</h3>
      <a href="mailto:<?= e(cfg('support_email')) ?>"><?= e(cfg('support_email')) ?></a>
      <a href="https://wa.me/<?= e(cfg('whatsapp')) ?>" rel="noopener" target="_blank">WhatsApp <?= e(cfg('support_phone')) ?></a>
    </div>
  </div>
  <div class="wrap foot-bottom">
    <span>© <?= $y ?> <?= e(cfg('site_name')) ?> · A product by <?= e(cfg('company')) ?></span>
    <span>Rates are indicative and exclude GST, making charges and jeweller margins.</span>
  </div>
</footer>
<script src="/assets/js/app.js?v=1" defer></script>
</body>
</html>
<?php
}

function faq_schema(array $faqs): array
{
    return [
        '@context' => 'https://schema.org', '@type' => 'FAQPage',
        'mainEntity' => array_map(fn($f) => [
            '@type' => 'Question', 'name' => $f[0],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($f[1])],
        ], $faqs),
    ];
}

function faq_block(array $faqs): void
{
    echo '<div class="faq">';
    foreach ($faqs as $f) {
        echo '<details><summary>' . e($f[0]) . '</summary><div class="faq-a">' . $f[1] . '</div></details>';
    }
    echo '</div>';
}

function breadcrumb_schema(array $items): array
{
    $list = [];
    foreach ($items as $i => [$name, $path]) {
        $list[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $name, 'item' => url($path)];
    }
    return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $list];
}

/** Server-side rendered rate board (used on home + live rate page). JS keeps it live. */
function rate_board(bool $withTabs = true): void
{
    start_session();
    $_SESSION['demo_ok'] = 1;
    $sets = ['spot' => get_rates('spot'), 'mcx' => get_rates('mcx')];
    ?>
<div class="board" data-board>
  <div class="board-top">
    <div class="board-tabs" role="tablist">
      <?php foreach (RATE_TYPES as $t => $info): ?>
        <button role="tab" type="button" class="<?= $t === 'spot' ? 'on' : '' ?>" data-tab="<?= $t ?>" aria-selected="<?= $t === 'spot' ? 'true' : 'false' ?>"><?= e($info['label']) ?></button>
      <?php endforeach; ?>
    </div>
    <span class="live-pill"><i></i>Live</span>
  </div>
  <?php foreach ($sets as $t => $r): ?>
  <div class="board-body <?= $t === 'spot' ? 'on' : '' ?>" data-panel="<?= $t ?>">
    <p class="board-desc"><?= e(RATE_TYPES[$t]['desc']) ?></p>
    <?php
    $rows = [
        ['Gold 24K (999)', $r['gold']['24k'] ?? null, 'per 10 g', "gold.24k"],
        ['Gold 22K (916)', $r['gold']['22k'] ?? null, 'per 10 g', "gold.22k"],
        ['Gold 18K (750)', $r['gold']['18k'] ?? null, 'per 10 g', "gold.18k"],
        ['Silver (999)', $r['silver']['rate'] ?? null, 'per kg', "silver.rate"],
    ];
    if (!empty($r['platinum'])) $rows[] = ['Platinum', $r['platinum']['rate'], 'per 10 g', 'platinum.rate'];
    foreach ($rows as [$label, $val, $unit, $path]): ?>
      <div class="rate-row">
        <span class="rate-name"><?= e($label) ?><small><?= e($unit) ?></small></span>
        <span class="rate-val" data-path="<?= e($path) ?>"><?= $val ? '₹' . inr($val) : '—' ?></span>
      </div>
    <?php endforeach; ?>
  </div>
  <?php endforeach; ?>
  <div class="board-foot">
    <span>All rates exclude GST</span>
    <span>Updated <time data-updated><?= e(isset($sets['spot']['updated_at']) ? date('h:i:s A', strtotime($sets['spot']['updated_at'])) : '—') ?></time></span>
  </div>
</div>
<?php
}
