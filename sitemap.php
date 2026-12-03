<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
$groups = [];
foreach (site_pages() as $p) $groups[$p['group']][] = $p;
$crumbs = [['Site map', 'sitemap']];
page_head([
    'title' => 'Site Map – All GoldRateAPI Pages, Guides and Tools',
    'description' => 'Every page on GoldRateAPI in one place: live gold rates, rate APIs, integrations, use cases, calculators, guides, company and legal pages.',
    'path' => 'sitemap', 'crumbs' => $crumbs,
]);
?>
<section class="page-head"><div class="wrap"><?= crumbs_html($crumbs) ?><h1>Site <span class="hl">map</span></h1><p>All pages on GoldRateAPI. The XML version for search engines is at <a href="/sitemap.xml">/sitemap.xml</a>.</p></div></section>
<section style="padding-bottom:80px"><div class="wrap grid g3" style="align-items:start">
<?php foreach ($groups as $g => $items): ?>
  <div class="card"><h2 style="font-size:1.2rem"><?= e($g) ?></h2><ul style="padding-left:18px;margin:0">
  <?php foreach ($items as $p): ?><li><a href="/<?= e($p['path']) ?>"><?= e($p['label']) ?></a></li><?php endforeach; ?>
  </ul></div>
<?php endforeach; ?>
</div></section>
<?php page_foot();
