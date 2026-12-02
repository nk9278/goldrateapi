<?php
declare(strict_types=1);

/** Every indexable page (for sitemaps and the HTML site map). [path, label, source file, group] */
function site_pages(): array
{
    $r = ROOT;
    $lp = "$r/includes/landing-pages.php";
    $pages = [
        ['', 'Home – Gold rate API', "$r/index.php", 'Main'],
        ['live-gold-rate', 'Live gold rate today', "$r/live-gold-rate.php", 'Main'],
        ['pricing', 'Pricing', "$r/pricing.php", 'Main'],
        ['docs', 'API documentation', "$r/docs.php", 'Main'],
        ['signup', 'Get a free API key', "$r/login.php", 'Main'],
        ['mcx-gold-rate-api', 'MCX gold rate API', $lp, 'Rate APIs'],
        ['bullion-spot-rate-api', 'Bullion spot rate API', $lp, 'Rate APIs'],
        ['silver-rate-api', 'Silver rate API', $lp, 'Rate APIs'],
        ['gold-rate-widget', 'Gold rate widget', $lp, 'Rate APIs'],
        ['integrations', 'Integrations', $lp, 'Integrations'],
        ['integrations/php', 'PHP integration', $lp, 'Integrations'],
        ['integrations/wordpress', 'WordPress integration', $lp, 'Integrations'],
        ['integrations/flutter', 'Flutter integration', $lp, 'Integrations'],
        ['for/jewellers', 'For jewellers', $lp, 'Use cases'],
        ['for/developers', 'For developers & agencies', $lp, 'Use cases'],
        ['tools/gold-price-calculator', 'Gold price calculator', "$r/tools-gold-price-calculator.php", 'Tools'],
        ['tools/api-hits-calculator', 'API hits calculator', "$r/tools-api-hits-calculator.php", 'Tools'],
        ['blog', 'Blog – all guides', "$r/blog.php", 'Guides'],
        ['about', 'About GoldRateAPI', "$r/about.php", 'Company'],
        ['author/nityanand', 'Nityanand – founder', "$r/author-nityanand.php", 'Company'],
        ['contact', 'Contact & support', "$r/contact.php", 'Company'],
        ['editorial-policy', 'Editorial policy', "$r/editorial-policy.php", 'Company'],
        ['sitemap', 'Site map', "$r/sitemap.php", 'Company'],
        ['terms', 'Terms of service', "$r/terms.php", 'Legal'],
        ['privacy', 'Privacy policy', "$r/privacy.php", 'Legal'],
        ['refund', 'Refund & cancellation', "$r/refund.php", 'Legal'],
    ];
    $out = [];
    foreach ($pages as [$p, $l, $f, $g]) $out[] = ['path' => $p, 'label' => $l, 'lastmod' => is_file($f) ? filemtime($f) : time(), 'group' => $g];
    $clusters = blog_clusters();
    $posts = blog_posts();
    foreach ($clusters as $slug => $c) {
        $cp = array_filter($posts, fn($p) => $p['cluster'] === $slug);
        if ($cp) $out[] = ['path' => 'blog/category/' . $slug, 'label' => $c['name'] . ' guides', 'lastmod' => max(array_map(fn($p) => strtotime($p['updated']), $cp)), 'group' => 'Guides'];
    }
    foreach ($posts as $p) $out[] = ['path' => 'blog/' . $p['slug'], 'label' => $p['h1'], 'lastmod' => max(strtotime($p['updated']), (int)filemtime($p['_file'])), 'group' => 'Guides', 'blog' => true];
    return $out;
}
