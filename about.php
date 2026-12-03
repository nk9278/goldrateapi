<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
$crumbs = [['About', 'about']];
page_head([
    'title' => 'About GoldRateAPI – Live Gold Rate API by 2nd Code',
    'description' => 'GoldRateAPI is a live gold and silver rate API for India, built by 2nd Code – a Lucknow web development team working since 2019 on jewellery websites and APIs.',
    'path' => 'about', 'crumbs' => $crumbs, 'page_type' => 'AboutPage', 'with_person' => true,
]);
?>
<section class="page-head"><div class="wrap narrow"><?= crumbs_html($crumbs) ?><h1>About <span class="hl">GoldRateAPI</span></h1>
<p>A simple, honest gold rate API for Indian jewellery websites and apps.</p></div></section>
<section style="padding-bottom:80px"><div class="wrap narrow prose">
  <?php answer_block('What is GoldRateAPI?', 'GoldRateAPI is a REST API that gives websites and apps the live gold and silver rate in India – 24K, 22K and 18K gold per 10 g and silver per kg – as either the MCX Exchange Rate or the Bullion Spot Rate, always excluding GST. It is built and run by 2nd Code, a web development team from Lucknow.', ['Launched: December 2026 (goldrateapi.in)', 'Built by: 2nd Code, working since 2019', 'Serving: businesses across India', 'Free plan: 1,000 hits / month']); ?>
  <h2>Why we built it</h2>
  <p>We have built jewellery websites, billing tools and gold-rate systems for Indian businesses. Every project needed the same thing: a reliable live rate in Indian units, with 22K and 18K already calculated, that keeps working when the market is closed. Existing options were either international feeds in dollars per ounce or expensive data contracts. So we built our own rate engine, ran it in production for a live jewellery e-commerce site, and are now opening it to everyone as GoldRateAPI.</p>
  <h2>Who is behind it</h2>
  <p>GoldRateAPI is a product of <a href="https://2ndcode.com" target="_blank" rel="noopener">2nd Code</a>, a website, app and SEO team with offices in Lucknow and Ghaziabad. 2nd Code has been working since 2019 (GST and Udyam/MSME registered) and has built 250+ websites, from e-commerce stores to property portals. The goldrateapi.in domain itself is new – launched in December 2026 – but the team and the rate engine behind it are not.</p>
  <p>The product is led by <a href="/author/nityanand">Nityanand</a>, founder of 2nd Code.</p>
  <h2>What we promise</h2>
  <ul>
    <li><strong>Clear labels:</strong> every rate says which type it is and that it excludes GST.</li>
    <li><strong>No surprise bills:</strong> when you reach a limit the API stops with a clear message; we never charge for overage automatically.</li>
    <li><strong>No dead boxes:</strong> if a refresh fails, you get the last good rate with its time.</li>
    <li><strong>Real support:</strong> email and WhatsApp from people who built the system.</li>
  </ul>
  <h2>What we are not</h2>
  <p>We are not a stock exchange, bullion dealer or financial adviser. Rates are indicative and for display and information purposes. Always verify before using a rate in a transaction. See our <a href="/terms">terms</a>.</p>
  <h2>Testimonials</h2>
  <div class="empty-slot">Customer testimonials will appear here once real customers share them. We do not publish invented reviews.</div>
  <?php related_block([
      ['/author/nityanand', 'Founder profile', 'Experience and background'],
      ['/editorial-policy', 'Editorial policy', 'How we write our guides'],
      ['/contact', 'Contact & support', 'Email and WhatsApp'],
  ]); ?>
</div></section>
<?php page_foot();
