<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
http_response_code(404);
page_head(['title' => 'Page not found | GoldRateAPI', 'path' => '', 'noindex' => true]);
?>
<section class="section center"><div class="wrap narrow">
  <span class="kicker">404</span><h1>This page is <span class="hl">not here</span></h1>
  <p class="muted">The page you are looking for may have moved. Try one of these instead.</p>
  <div class="hero-cta" style="justify-content:center"><a class="btn btn-gold" href="/">Home</a><a class="btn btn-ghost" href="/live-gold-rate">Live gold rate</a><a class="btn btn-ghost" href="/docs">Docs</a></div>
</div></section>
<?php page_foot();
