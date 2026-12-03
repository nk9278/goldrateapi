<?php
declare(strict_types=1);

const JSON_LD_FLAGS = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;

/** Main entry script of the request, used for real dateModified / lastmod. */
function page_mtime(?string $file = null): int
{
    $file = $file ?? ($_SERVER['SCRIPT_FILENAME'] ?? __FILE__);
    return is_file($file) ? (int)filemtime($file) : time();
}

function org_node(): array
{
    $profiles = array_values(array_filter((array)cfg('profiles', [])));
    $n = [
        '@type' => 'Organization', '@id' => url('#org'), 'name' => cfg('site_name'), 'url' => url(),
        'logo' => ['@type' => 'ImageObject', 'url' => url('assets/img/logo.png'), 'width' => 512, 'height' => 512],
        'email' => cfg('support_email'),
        'parentOrganization' => ['@type' => 'Organization', 'name' => cfg('company'), 'url' => cfg('company_url', 'https://2ndcode.com')],
        'founder' => ['@id' => url('author/nityanand#person')],
        'areaServed' => ['@type' => 'Country', 'name' => 'India'],
        'knowsAbout' => ['Gold rate API', 'Silver rate API', 'MCX gold price', 'Bullion spot rate', 'Jewellery website development'],
        'contactPoint' => ['@type' => 'ContactPoint', 'telephone' => cfg('support_phone'), 'email' => cfg('support_email'), 'contactType' => 'customer support', 'areaServed' => 'IN', 'availableLanguage' => ['en', 'hi']],
    ];
    if ($profiles) $n['sameAs'] = $profiles;
    return $n;
}

function person_node(): array
{
    return [
        '@type' => 'Person', '@id' => url('author/nityanand#person'), 'name' => cfg('founder_name', 'Nityanand'),
        'url' => url('author/nityanand'), 'jobTitle' => 'Founder & Developer',
        'worksFor' => ['@id' => url('#org')],
        'sameAs' => array_values(array_filter([cfg('founder_linkedin', 'https://www.linkedin.com/in/nityanand-2ndcode')])),
        'knowsAbout' => ['PHP', 'REST APIs', 'Jewellery website development', 'Gold rate integration', 'Technical SEO'],
    ];
}

/**
 * $m keys: title, description, path, nav, noindex, crumbs [[name,path],...], schema (legacy JSON-LD arrays),
 *          graph (extra nodes), page_type (WebPage|AboutPage|ContactPage|CollectionPage|ProfilePage|FAQPage...),
 *          image (OG image url), og_type, body_class
 */
function page_head(array $m): void
{
    $site = cfg('site_name');
    $title = $m['title'] ?? $site;
    $desc = $m['description'] ?? 'Live gold, silver and platinum rate API for India. MCX exchange and bullion spot rates as JSON, excluding GST. Free 1,000 hits every month.';
    $canonical = url($m['path'] ?? '');
    $image = $m['image'] ?? url('assets/img/og.png');
    $crumbs = $m['crumbs'] ?? [];

    // ---------- JSON-LD @graph ----------
    $graph = [org_node(), [
        '@type' => 'WebSite', '@id' => url('#website'), 'url' => url(), 'name' => $site,
        'publisher' => ['@id' => url('#org')], 'inLanguage' => 'en-IN',
    ]];
    $webpage = [
        '@type' => $m['page_type'] ?? 'WebPage', '@id' => $canonical . '#webpage', 'url' => $canonical,
        'name' => $title, 'description' => $desc, 'isPartOf' => ['@id' => url('#website')],
        'inLanguage' => 'en-IN', 'dateModified' => date('c', $m['modified'] ?? page_mtime()),
        'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $image],
    ];
    if ($crumbs) {
        $webpage['breadcrumb'] = ['@id' => $canonical . '#breadcrumb'];
        $items = [['Home', '']];
        foreach ($crumbs as $c) $items[] = $c;
        $graph[] = [
            '@type' => 'BreadcrumbList', '@id' => $canonical . '#breadcrumb',
            'itemListElement' => array_map(fn($i, $c) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => url($c[1])], array_keys($items), $items),
        ];
    }
    $graph[] = $webpage;
    if (!empty($m['with_person'])) $graph[] = person_node();
    foreach (array_merge($m['schema'] ?? [], $m['graph'] ?? []) as $node) {
        unset($node['@context']);
        if (($node['@type'] ?? '') === 'BreadcrumbList') continue; // breadcrumbs come from 'crumbs'
        $graph[] = $node;
    }
    $ld = ['@context' => 'https://schema.org', '@graph' => $graph];

    $u = current_user();
    $active = $m['nav'] ?? '';
    $ga = trim((string)cfg('analytics.ga4_id', ''));
    $gsc = trim((string)cfg('analytics.gsc_verification', ''));
    ?><!doctype html>
<html lang="en-IN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<meta name="robots" content="<?= !empty($m['noindex']) ? 'noindex, follow' : 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1' ?>">
<?php if ($gsc !== ''): ?><meta name="google-site-verification" content="<?= e($gsc) ?>">
<?php endif; ?>
<meta name="theme-color" content="#1f1c4d">
<meta property="og:type" content="<?= e($m['og_type'] ?? 'website') ?>">
<meta property="og:site_name" content="<?= e($site) ?>">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e($image) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:locale" content="en_IN">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($title) ?>">
<meta name="twitter:description" content="<?= e($desc) ?>">
<meta name="twitter:image" content="<?= e($image) ?>">
<link rel="icon" href="/assets/img/logo.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/assets/img/logo.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@700;800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;700&display=swap">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@700;800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/app.css?v=<?= (int)@filemtime(ROOT . '/assets/css/app.css') ?>">
<script type="application/ld+json"><?= json_encode($ld, JSON_LD_FLAGS) ?></script>
<?php if ($ga !== ''): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($ga) ?>"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config',<?= json_encode($ga) ?>);</script>
<?php endif; ?>
</head>
<body class="<?= e($m['body_class'] ?? '') ?>">
<a class="skip" href="#main">Skip to content</a>
<header class="site-header">
  <div class="wrap nav">
    <a class="brand" href="/" aria-label="<?= e($site) ?> home">
      <img src="/assets/img/logo.svg" width="34" height="34" alt="">
      <span>GoldRate<b>API</b></span>
    </a>
    <button class="nav-toggle" type="button" aria-label="Open menu" aria-expanded="false" onclick="document.body.classList.toggle('nav-open');this.setAttribute('aria-expanded',document.body.classList.contains('nav-open'))"><span></span><span></span><span></span></button>
    <nav class="nav-links" aria-label="Main">
      <a href="/live-gold-rate" class="<?= $active === 'live' ? 'on' : '' ?>">Live Rates</a>
      <a href="/pricing" class="<?= $active === 'pricing' ? 'on' : '' ?>">Pricing</a>
      <a href="/docs" class="<?= $active === 'docs' ? 'on' : '' ?>">Docs</a>
      <a href="/blog" class="<?= $active === 'blog' ? 'on' : '' ?>">Blog</a>
      <a href="/tools/gold-price-calculator" class="<?= $active === 'tools' ? 'on' : '' ?>">Calculator</a>
      <?php if ($u): ?>
        <a class="btn btn-gold btn-sm" href="/dashboard">Dashboard</a>
      <?php else: ?>
        <a href="/login" class="<?= $active === 'login' ? 'on' : '' ?>">Log in</a>
        <a class="btn btn-gold btn-sm" href="/signup" data-ev="cta_click" data-ev-label="header_signup">Get free API key</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main id="main">
<?php
}

/** Escapes a heading and puts a highlighter marker behind its last $n words. */
function hl(string $text, int $n = 2): string
{
    $w = preg_split('/\s+/', trim($text));
    if (count($w) <= $n) return '<span class="hl">' . e($text) . '</span>';
    $tail = array_splice($w, -$n);
    return e(implode(' ', $w)) . ' <span class="hl">' . e(implode(' ', $tail)) . '</span>';
}

/** Visible breadcrumb trail (schema is added by page_head from the same 'crumbs'). */
function crumbs_html(array $crumbs): string
{
    $h = '<nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a>';
    $last = count($crumbs) - 1;
    foreach ($crumbs as $i => [$name, $path]) {
        $h .= ' <span aria-hidden="true">/</span> ' . ($i === $last ? '<span aria-current="page">' . e($name) . '</span>' : '<a href="/' . e(ltrim($path, '/')) . '">' . e($name) . '</a>');
    }
    return $h . '</nav>';
}

function footer_columns(): array
{
    return [
        'Product' => [['/live-gold-rate', 'Live gold rate today'], ['/pricing', 'Pricing'], ['/docs', 'API documentation'], ['/signup', 'Get free API key'], ['/gold-rate-widget', 'Gold rate widget']],
        'Rate APIs' => [['/mcx-gold-rate-api', 'MCX gold rate API'], ['/bullion-spot-rate-api', 'Bullion spot rate API'], ['/silver-rate-api', 'Silver rate API'], ['/integrations', 'Integrations'], ['/integrations/php', 'PHP'], ['/integrations/wordpress', 'WordPress'], ['/integrations/flutter', 'Flutter']],
        'Use cases' => [['/for/jewellers', 'For jewellers'], ['/for/developers', 'For developers & agencies'], ['/tools/gold-price-calculator', 'Gold price calculator'], ['/tools/api-hits-calculator', 'API hits calculator']],
        'Guides' => [['/blog', 'All guides'], ['/blog/gold-rate-api-india-guide', 'Gold rate API guide'], ['/blog/show-live-gold-rate-on-jewellery-website', 'Live rate on a website'], ['/blog/mcx-rate-vs-bullion-spot-rate', 'MCX vs spot rate'], ['/blog/jewellery-price-calculation-gst-making-charges', 'Jewellery price & GST']],
        'Company' => [['/about', 'About'], ['/author/nityanand', 'Founder'], ['/contact', 'Contact & support'], ['/editorial-policy', 'Editorial policy'], ['/sitemap', 'Site map'], ['/terms', 'Terms'], ['/privacy', 'Privacy'], ['/refund', 'Refund policy']],
    ];
}

function page_foot(): void
{
    $y = date('Y');
    $wa = 'https://wa.me/' . cfg('whatsapp') . '?text=' . rawurlencode('Hi, I have a question about GoldRateAPI.');
    $tel = 'tel:' . preg_replace('/[^\d+]/', '', (string)cfg('support_phone'));
    $profiles = array_filter((array)cfg('profiles', []));
    ?>
</main>
<footer class="site-footer">
  <div class="wrap">
    <div class="foot-top">
      <div>
        <a class="brand brand-light" href="/"><img src="/assets/img/logo.svg" width="30" height="30" alt=""><span>GoldRate<b>API</b></span></a>
        <p class="foot-tag">Today's gold rate, live on every <span>website and app.</span></p>
        <p class="muted">Live gold and silver rates for Indian jewellery websites and apps. MCX exchange and bullion spot rates, excluding GST.</p>
        <p class="foot-contact"><a href="mailto:<?= e(cfg('support_email')) ?>"><?= e(cfg('support_email')) ?></a> · <a href="<?= e($wa) ?>" target="_blank" rel="noopener" data-ev="whatsapp_click" data-ev-label="footer">WhatsApp <?= e(cfg('support_phone')) ?></a></p>
        <a class="btn btn-gold mt1" href="/signup" data-ev="cta_click" data-ev-label="footer">Get free API key →</a>
        <?php if ($profiles): ?><p class="foot-social"><?php foreach ($profiles as $name => $href): ?><a href="<?= e($href) ?>" target="_blank" rel="noopener" aria-label="<?= e(ucfirst((string)$name)) ?>"><?= e(ucfirst((string)$name)) ?></a><?php endforeach; ?></p><?php endif; ?>
      </div>
    </div>
    <div class="foot-grid">
      <?php foreach (footer_columns() as $head => $links): ?>
        <div><h2 class="foot-h"><?= e($head) ?></h2><?php foreach ($links as [$h, $l]): ?><a href="<?= e($h) ?>"><?= e($l) ?></a><?php endforeach; ?></div>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="wrap foot-bottom">
    <span>© <?= $y ?> <?= e(cfg('site_name')) ?> · A product by <a href="<?= e(cfg('company_url', 'https://2ndcode.com')) ?>" target="_blank" rel="noopener"><?= e(cfg('company')) ?></a></span>
    <span><?= e(cfg('legal_line', 'T&C apply. Rates are indicative, exclude GST, making charges and jeweller margin, and are for information only – not investment advice.')) ?></span>
  </div>
</footer>
<div class="mobile-bar" role="navigation" aria-label="Quick contact">
  <a href="<?= e($tel) ?>" data-ev="call_click" data-ev-label="mobile_bar">Call</a>
  <a href="<?= e($wa) ?>" target="_blank" rel="noopener" data-ev="whatsapp_click" data-ev-label="mobile_bar">WhatsApp</a>
  <a href="/signup" class="mb-cta" data-ev="cta_click" data-ev-label="mobile_bar">Free API key</a>
</div>
<script src="/assets/js/app.js?v=<?= (int)@filemtime(ROOT . '/assets/js/app.js') ?>" defer></script>
</body>
</html>
<?php
}

function faq_schema(array $faqs): array
{
    return [
        '@type' => 'FAQPage',
        'mainEntity' => array_map(fn($f) => [
            '@type' => 'Question', 'name' => html_entity_decode(strip_tags($f[0]), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(html_entity_decode(strip_tags($f[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'))],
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

/** Kept for older pages: breadcrumbs now come from page_head 'crumbs'. */
function breadcrumb_schema(array $items): array
{
    return ['@type' => 'BreadcrumbList'];
}

/** AEO answer block: question + 40–60 word answer + key facts. */
function answer_block(string $q, string $a, array $facts = []): void
{
    echo '<div class="answer"><p class="answer-q">' . e($q) . '</p><p class="answer-a">' . $a . '</p>';
    if ($facts) {
        echo '<ul class="answer-facts">';
        foreach ($facts as $f) echo '<li>' . $f . '</li>';
        echo '</ul>';
    }
    echo '</div>';
}

function resources_block(array $links, string $title = 'Official resources'): void
{
    echo '<div class="resources"><h2>' . e($title) . '</h2><ul>';
    foreach ($links as [$href, $label, $note]) {
        echo '<li><a href="' . e($href) . '" target="_blank" rel="noopener">' . e($label) . '</a>' . ($note ? ' – <span class="muted">' . e($note) . '</span>' : '') . '</li>';
    }
    echo '</ul></div>';
}

function related_block(array $links, string $title = 'Related'): void
{
    echo '<div class="related">' . ($title !== '' ? '<h2>' . e($title) . '</h2>' : '') . '<div class="related-grid">';
    foreach ($links as [$href, $label, $desc]) {
        echo '<a class="related-card" href="' . e($href) . '"><strong>' . e($label) . '</strong>' . ($desc ? '<span>' . e($desc) . '</span>' : '') . '</a>';
    }
    echo '</div></div>';
}

function official_sources(): array
{
    return [
        'mcx' => ['https://www.mcxindia.com/', 'MCX – Multi Commodity Exchange of India', 'exchange where gold and silver futures trade'],
        'ibja' => ['https://ibja.co/', 'India Bullion and Jewellers Association (IBJA)', 'publishes daily benchmark rates'],
        'bis' => ['https://www.bis.gov.in/', 'Bureau of Indian Standards (BIS)', 'hallmarking and HUID rules'],
        'gst' => ['https://cbic-gst.gov.in/', 'CBIC – GST portal', 'official GST rates and notifications'],
        'rbi' => ['https://www.rbi.org.in/', 'Reserve Bank of India', 'reference exchange rates'],
        'gsearch' => ['https://developers.google.com/search/docs', 'Google Search Central', 'official SEO documentation'],
        'mdn' => ['https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API', 'MDN – Fetch API', 'browser HTTP requests'],
        'php' => ['https://www.php.net/manual/en/book.curl.php', 'PHP manual – cURL', 'server-side HTTP requests'],
        'flutter' => ['https://docs.flutter.dev/cookbook/networking/fetch-data', 'Flutter docs – Fetch data from the internet', 'official networking guide'],
        'wp' => ['https://developer.wordpress.org/apis/making-http-requests/', 'WordPress – HTTP API', 'official guide to remote requests'],
        'owasp' => ['https://owasp.org/www-project-api-security/', 'OWASP API Security Project', 'API security best practices'],
    ];
}

function src(string ...$keys): array
{
    $all = official_sources();
    return array_values(array_map(fn($k) => $all[$k], array_filter($keys, fn($k) => isset($all[$k]))));
}

/** Server-side rendered rate board (used on home + live rate page). JS keeps it live. */
function rate_board(): void
{
    start_session();
    $_SESSION['demo_ok'] = 1;
    if (empty($_SESSION['demo_token'])) $_SESSION['demo_token'] = bin2hex(random_bytes(16));
    sec_record('view');
    $sets = ['spot' => get_rates('spot'), 'mcx' => get_rates('mcx')];
    ?>
<div class="board" data-board data-t="<?= e($_SESSION['demo_token']) ?>">
  <div class="board-top">
    <div class="board-tabs" role="tablist" aria-label="Rate type">
      <?php foreach (RATE_TYPES as $t => $info): ?>
        <button role="tab" type="button" class="<?= $t === 'spot' ? 'on' : '' ?>" data-tab="<?= $t ?>" aria-selected="<?= $t === 'spot' ? 'true' : 'false' ?>"><?= e($info['label']) ?></button>
      <?php endforeach; ?>
    </div>
    <span class="live-pill"><i></i>Live</span>
  </div>
  <?php foreach ($sets as $t => $r): ?>
  <div class="board-body <?= $t === 'spot' ? 'on' : '' ?>" data-panel="<?= $t ?>" role="tabpanel">
    <p class="board-desc"><?= e(RATE_TYPES[$t]['desc']) ?></p>
    <?php
    $rows = [
        ['Gold 24K (999)', $r['gold']['24k'] ?? null, 'per 10 g', 'gold.24k'],
        ['Gold 22K (916)', $r['gold']['22k'] ?? null, 'per 10 g', 'gold.22k'],
        ['Gold 18K (750)', $r['gold']['18k'] ?? null, 'per 10 g', 'gold.18k'],
        ['Silver (999)', $r['silver']['rate'] ?? null, 'per kg', 'silver.rate'],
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
