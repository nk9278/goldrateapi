<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$posts = blog_posts();
$clusters = blog_clusters();
$latest = $posts ? max(array_map(fn($p) => strtotime($p['updated']), $posts)) : page_mtime();

page_head([
    'title' => 'Gold Rate Guides – API, Jewellery Pricing & GST Blog',
    'description' => 'Guides on gold rate APIs, live rates on jewellery websites, MCX vs spot rates, 24K vs 22K gold, silver prices and jewellery GST – written for India.',
    'path' => 'blog', 'nav' => 'blog', 'page_type' => 'CollectionPage', 'modified' => $latest,
    'crumbs' => [['Blog', 'blog']],
    'graph' => [[
        '@type' => 'ItemList', 'itemListElement' => array_values(array_map(fn($p, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'url' => url(ltrim($p['url'], '/')), 'name' => $p['h1']], $posts, array_keys(array_values($posts)))),
    ]],
]);
?>
<section class="page-head">
  <div class="wrap">
    <?= crumbs_html([['Blog', 'blog']]) ?>
    <h1>Gold <span class="hl">rate guides</span></h1>
    <p>Practical guides on gold rate APIs, jewellery websites, rate types, purity and GST – written for Indian jewellers and developers.</p>
  </div>
</section>
<section style="padding-bottom:80px">
  <div class="wrap">
    <nav class="cat-pills" aria-label="Blog categories">
      <a class="on" href="/blog">All</a>
      <?php foreach ($clusters as $slug => $c): if (!array_filter($posts, fn($p) => $p['cluster'] === $slug)) continue; ?>
        <a href="/blog/category/<?= e($slug) ?>"><?= e($c['name']) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="grid g3"><?php foreach ($posts as $p) echo post_card($p); ?></div>
    <div class="mt3"><?php related_block([
        ['/tools/gold-price-calculator', 'Gold price calculator', 'Weight × rate + making charges + GST'],
        ['/live-gold-rate', 'Live gold rate today', 'MCX and bullion spot rates'],
        ['/docs', 'API documentation', 'Endpoint, examples and limits'],
    ], 'Tools and references'); ?></div>
  </div>
</section>
<?php page_foot();
