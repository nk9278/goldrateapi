<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
header('Content-Type: application/xml; charset=utf-8');

$part = input('part', 10, 'get');
$all = site_pages();
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";

if ($part === '') {
    // sitemap index
    $last = fn(bool $blog) => max(array_map(fn($p) => $p['lastmod'], array_filter($all, fn($p) => !empty($p['blog']) === $blog)) ?: [time()]);
    echo '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    echo '  <sitemap><loc>' . e(url('sitemap-pages.xml')) . '</loc><lastmod>' . date('c', $last(false)) . "</lastmod></sitemap>\n";
    echo '  <sitemap><loc>' . e(url('sitemap-blog.xml')) . '</loc><lastmod>' . date('c', $last(true)) . "</lastmod></sitemap>\n";
    echo '</sitemapindex>';
    exit;
}
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($all as $p) {
    if (($part === 'blog') !== !empty($p['blog'])) continue;
    echo '  <url><loc>' . e(url($p['path'])) . '</loc><lastmod>' . date('c', $p['lastmod']) . "</lastmod></url>\n";
}
echo '</urlset>';
