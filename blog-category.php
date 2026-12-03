<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$slug = input('c', 60, 'get');
$clusters = blog_clusters();
$posts = array_filter(blog_posts(), fn($p) => $p['cluster'] === $slug);
if (!isset($clusters[$slug]) || !$posts) { http_response_code(404); require __DIR__ . '/404.php'; exit; }
$c = $clusters[$slug];
$crumbs = [['Blog', 'blog'], [$c['name'], 'blog/category/' . $slug]];
$moneyLabels = [
    '/' => 'Gold rate API', '/pricing' => 'Pricing', '/docs' => 'API documentation', '/for/jewellers' => 'For jewellers',
    '/gold-rate-widget' => 'Gold rate widget', '/integrations' => 'Integrations', '/live-gold-rate' => 'Live gold rate today',
    '/mcx-gold-rate-api' => 'MCX gold rate API', '/bullion-spot-rate-api' => 'Bullion spot rate API',
    '/tools/gold-price-calculator' => 'Gold price calculator', '/silver-rate-api' => 'Silver rate API',
];

page_head([
    'title' => $c['title'],
    'description' => $c['desc'] . ' Practical guides for Indian jewellers and developers from the GoldRateAPI team.',
    'path' => 'blog/category/' . $slug, 'nav' => 'blog', 'page_type' => 'CollectionPage', 'crumbs' => $crumbs,
    'modified' => max(array_map(fn($p) => strtotime($p['updated']), $posts)),
]);
?>
<section class="page-head">
  <div class="wrap">
    <?= crumbs_html($crumbs) ?>
    <h1><?= e($c['name']) ?> <span class="hl">guides</span></h1>
    <p><?= e($c['desc']) ?></p>
  </div>
</section>
<section style="padding-bottom:80px">
  <div class="wrap">
    <div class="grid g3"><?php foreach ($posts as $p) echo post_card($p); ?></div>
    <div class="mt3"><?php related_block(array_map(fn($h) => [$h, $moneyLabels[$h] ?? $h, ''], $c['money']), 'Related pages'); ?></div>
  </div>
</section>
<?php page_foot();
