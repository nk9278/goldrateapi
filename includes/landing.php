<?php
declare(strict_types=1);

/**
 * Renders a content/landing page from includes/landing-pages.php.
 * Page keys: path, title, description, crumbs, h1, lead, answer[q,a,facts], board(bool), sections[[h2, html]],
 *            snippet (spot|mcx|both|null), faqs, related, resources, service(bool), cta[h,p]
 */
function render_landing(string $id): void
{
    $pages = require ROOT . '/includes/landing-pages.php';
    $p = $pages[$id] ?? null;
    if (!$p) { http_response_code(404); require ROOT . '/404.php'; exit; }

    $graph = [];
    if (!empty($p['faqs'])) $graph[] = faq_schema($p['faqs']);
    if (!empty($p['service'])) {
        $graph[] = [
            '@type' => 'Service', '@id' => url($p['path']) . '#service', 'name' => $p['h1'],
            'serviceType' => $p['service_type'] ?? 'Market data API', 'description' => $p['description'],
            'provider' => ['@id' => url('#org')], 'areaServed' => ['@type' => 'Country', 'name' => 'India'],
            'url' => url($p['path']),
            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'INR', 'description' => 'Free plan with 1,000 hits per month', 'url' => url('pricing')],
        ];
    }
    page_head([
        'title' => $p['title'], 'description' => $p['description'], 'path' => $p['path'],
        'crumbs' => $p['crumbs'], 'graph' => $graph, 'nav' => $p['nav'] ?? '',
        'modified' => page_mtime(ROOT . '/includes/landing-pages.php'),
    ]);
    ?>
<section class="page-head<?= !empty($p['board']) ? ' hero' : '' ?>" style="padding-bottom:<?= !empty($p['board']) ? '40px' : '20px' ?>">
  <div class="wrap <?= !empty($p['board']) ? 'hero-grid' : 'narrow' ?>">
    <div>
      <?= crumbs_html($p['crumbs']) ?>
      <h1><?= e($p['h1']) ?></h1>
      <p class="lead"><?= $p['lead'] ?></p>
      <div class="hero-cta"><a class="btn btn-gold" href="/signup" data-ev="cta_click" data-ev-label="<?= e($id) ?>_hero">Get free API key →</a><a class="btn btn-ghost" href="/docs">Read the docs</a></div>
    </div>
    <?php if (!empty($p['board'])): ?><div><?php rate_board(); ?></div><?php endif; ?>
  </div>
</section>
<section style="padding:10px 0 80px">
  <div class="wrap narrow prose">
    <?php if (!empty($p['answer'])) answer_block($p['answer'][0], $p['answer'][1], $p['answer'][2] ?? []); ?>
    <?php foreach ($p['sections'] as [$h2, $html]): ?>
      <h2><?= e($h2) ?></h2>
      <?= $html ?>
    <?php endforeach; ?>
    <?php if (!empty($p['snippet'])): ?>
      <h2>Copy-paste code</h2>
      <p>Replace <code>YOUR_API_KEY</code> with your key. Logged-in users get code with their own key on the <a href="/dashboard/code">Get code</a> page.</p>
      <?php snippet_box('YOUR_API_KEY', $p['snippet'], 'lp-' . preg_replace('/\W/', '', $id)); ?>
    <?php endif; ?>
    <?php if (!empty($p['faqs'])): ?><h2>Frequently asked questions</h2><?php faq_block($p['faqs']); ?><?php endif; ?>
    <?php if (!empty($p['resources'])) resources_block($p['resources']); ?>
    <?php if (!empty($p['related'])) related_block($p['related']); ?>
  </div>
</section>
<section class="section" style="padding-top:0">
  <div class="wrap">
    <div class="cta-band">
      <div><h2><?= e($p['cta'][0] ?? 'Start with 1,000 free hits') ?></h2><p><?= e($p['cta'][1] ?? 'OTP sign-up, instant API key, no card needed.') ?></p></div>
      <a class="btn btn-gold" href="/signup" data-ev="cta_click" data-ev-label="<?= e($id) ?>_band">Get free API key →</a>
    </div>
  </div>
</section>
<?php
    page_foot();
}
