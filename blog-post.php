<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$p = blog_post(input('slug', 120, 'get'));
if (!$p) { http_response_code(404); require __DIR__ . '/404.php'; exit; }

$clusters = blog_clusters();
$c = $clusters[$p['cluster']];
$crumbs = [['Blog', 'blog'], [$c['name'], 'blog/category/' . $p['cluster']], [$p['h1'], 'blog/' . $p['slug']]];
$toc = blog_toc($p['body']);
$all = blog_posts();
$sameCluster = array_filter($all, fn($x) => $x['cluster'] === $p['cluster'] && $x['slug'] !== $p['slug']);
$relatedPosts = array_filter(array_map(fn($s) => $all[$s] ?? null, $p['related_posts'] ?? []));
$shown = array_slice(array_keys($sameCluster), 0, 4);
$relatedPosts = array_filter($relatedPosts, fn($x) => !in_array($x['slug'], $shown, true));
$pillar = ($c['pillar'] && $c['pillar'] !== $p['slug'] && isset($all[$c['pillar']])) ? $all[$c['pillar']] : null;

$graph = [[
    '@type' => 'BlogPosting', '@id' => url('blog/' . $p['slug']) . '#article',
    'headline' => $p['h1'], 'description' => $p['description'],
    'datePublished' => date('c', strtotime($p['published'])), 'dateModified' => date('c', strtotime($p['updated'])),
    'author' => ['@id' => url('author/nityanand#person')], 'publisher' => ['@id' => url('#org')],
    'mainEntityOfPage' => ['@id' => url('blog/' . $p['slug']) . '#webpage'],
    'image' => url('assets/img/og.png'), 'inLanguage' => 'en-IN', 'wordCount' => $p['words'],
    'articleSection' => $c['name'], 'keywords' => implode(', ', $p['keywords'] ?? []),
]];
if (!empty($p['faqs'])) $graph[] = faq_schema($p['faqs']);

page_head([
    'title' => $p['title'], 'description' => $p['description'], 'path' => 'blog/' . $p['slug'], 'nav' => 'blog',
    'crumbs' => $crumbs, 'graph' => $graph, 'og_type' => 'article', 'with_person' => true,
    'modified' => strtotime($p['updated']),
]);
?>
<article>
<section class="page-head" style="padding-bottom:10px">
  <div class="wrap narrow">
    <?= crumbs_html($crumbs) ?>
    <h1><?= hl($p['h1']) ?></h1>
    <div class="post-meta">
      <span>By <a href="/author/nityanand" rel="author"><?= e(cfg('founder_name', 'Nityanand')) ?></a></span>
      <span>Published <time datetime="<?= e($p['published']) ?>"><?= e(date('j M Y', strtotime($p['published']))) ?></time></span>
      <?php if ($p['updated'] !== $p['published']): ?><span>Updated <time datetime="<?= e($p['updated']) ?>"><?= e(date('j M Y', strtotime($p['updated']))) ?></time></span><?php endif; ?>
      <span><?= (int)$p['read_min'] ?> min read</span>
      <span><a href="/blog/category/<?= e($p['cluster']) ?>"><?= e($c['name']) ?></a></span>
    </div>
  </div>
</section>
<section style="padding:10px 0 70px">
  <div class="wrap narrow prose">
    <p class="lead-para"><?= $p['answer'] ?></p>
    <?php if ($pillar): ?><p class="hint">Part of our guide: <a href="<?= e($pillar['url']) ?>"><?= e($pillar['h1']) ?></a></p><?php endif; ?>
    <?php if ($toc): ?>
      <nav class="toc" aria-label="Table of contents"><strong>In this guide</strong><ol>
        <?php foreach ($toc as [$id, $t]): ?><li><a href="#<?= e($id) ?>"><?= e($t) ?></a></li><?php endforeach; ?>
        <?php if (!empty($p['faqs'])): ?><li><a href="#faq">FAQ</a></li><?php endif; ?>
      </ol></nav>
    <?php endif; ?>

    <?= $p['body'] ?>

    <?php if (!empty($p['faqs'])): ?><h2 id="faq">Frequently asked questions</h2><?php faq_block($p['faqs']); ?><?php endif; ?>

    <?php if (!empty($p['sources'])): $srcs = src(...$p['sources']); ?>
      <h2 id="sources">Sources</h2>
      <div class="table-wrap"><table><thead><tr><th>Source</th><th>What it covers</th></tr></thead><tbody>
        <?php foreach ($srcs as [$h, $l, $n]): ?><tr><td><a href="<?= e($h) ?>" target="_blank" rel="noopener"><?= e($l) ?></a></td><td><?= e($n) ?></td></tr><?php endforeach; ?>
      </tbody></table></div>
    <?php endif; ?>

    <div class="author-box">
      <div class="av" aria-hidden="true">N</div>
      <div><strong><a href="/author/nityanand"><?= e(cfg('founder_name', 'Nityanand')) ?></a></strong> – Founder of GoldRateAPI and <a href="https://2ndcode.com" target="_blank" rel="noopener">2nd Code</a>. Web developer since 2019 who builds jewellery websites, billing tools and live gold rate systems for Indian businesses. <a href="/editorial-policy">How we write our guides</a>.</div>
    </div>

    <?php related_block($p['related_pages'] ?? [], 'Related pages'); ?>
    <?php if ($sameCluster): ?><div class="related"><h2>More in <?= e($c['name']) ?></h2><div class="grid g2"><?php foreach (array_slice($sameCluster, 0, 4) as $x) echo post_card($x); ?></div></div><?php endif; ?>
    <?php if ($relatedPosts): ?><div class="related"><h2>You may also like</h2><div class="grid g2"><?php foreach (array_slice($relatedPosts, 0, 3) as $x) echo post_card($x); ?></div></div><?php endif; ?>
  </div>
</section>
</article>
<section class="section" style="padding-top:0">
  <div class="wrap"><div class="cta-band"><div><h2>Show live gold rates on your site</h2><p>1,000 free hits every month. OTP sign-up, instant key.</p></div><a class="btn btn-gold" href="/signup" data-ev="cta_click" data-ev-label="blog_band">Get free API key →</a></div></div>
</section>
<?php page_foot();
