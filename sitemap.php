<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
header('Content-Type: application/xml; charset=utf-8');
$pages = [['', '1.0', 'daily'], ['live-gold-rate', '0.9', 'always'], ['pricing', '0.8', 'weekly'], ['docs', '0.8', 'weekly'],
          ['signup', '0.6', 'monthly'], ['contact', '0.5', 'monthly'], ['terms', '0.3', 'yearly'], ['privacy', '0.3', 'yearly'], ['refund', '0.3', 'yearly']];
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($pages as [$p, $pr, $f]) {
    echo '  <url><loc>' . e(url($p)) . '</loc><lastmod>' . ($p === 'live-gold-rate' || $p === '' ? date('Y-m-d') : '2026-12-02') . '</lastmod><changefreq>' . $f . '</changefreq><priority>' . $pr . "</priority></url>\n";
}
echo '</urlset>';
