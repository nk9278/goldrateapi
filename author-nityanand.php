<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
$crumbs = [['About', 'about'], ['Nityanand', 'author/nityanand']];
$posts = blog_posts();
page_head([
    'title' => 'Nityanand – Founder of GoldRateAPI & 2nd Code (Author)',
    'description' => 'Nityanand, founder of GoldRateAPI and 2nd Code, is a Lucknow web developer since 2019 building jewellery websites, billing tools and live gold rate systems.',
    'path' => 'author/nityanand', 'crumbs' => $crumbs, 'page_type' => 'ProfilePage', 'with_person' => true,
]);
?>
<section class="page-head"><div class="wrap narrow"><?= crumbs_html($crumbs) ?><h1><span class="hl">Nityanand</span></h1>
<p>Founder of GoldRateAPI and 2nd Code · Web developer · Lucknow, India</p></div></section>
<section style="padding-bottom:80px"><div class="wrap narrow prose">
  <p>Nityanand founded 2nd Code in 2019 and has since built 250+ websites for Indian businesses – jewellery and e-commerce stores, property portals, booking systems and custom admin panels. Much of his recent work is in the jewellery sector: online stores with live gold-rate pricing, shop billing software and the rate engine that now powers GoldRateAPI.</p>
  <h2>Experience</h2>
  <ul>
    <li>Founder, <a href="https://2ndcode.com" target="_blank" rel="noopener">2nd Code</a> – website, app and SEO development (2019–present)</li>
    <li>Built and runs the live gold and silver rate engine behind GoldRateAPI</li>
    <li>Core PHP, MySQL, REST APIs, Flutter apps, payment and SMS/OTP integrations</li>
    <li>Google Analytics certified; works on technical SEO for client websites</li>
  </ul>
  <h2>What he writes about</h2>
  <p>Gold rate APIs, showing live rates on jewellery websites, rate types and purity, and jewellery pricing. Every guide follows our <a href="/editorial-policy">editorial policy</a>.</p>
  <p><a href="<?= e(cfg('founder_linkedin', 'https://www.linkedin.com/in/nityanand-2ndcode')) ?>" target="_blank" rel="noopener">LinkedIn profile</a></p>
  <h2>Guides by Nityanand</h2>
  <div class="grid g2"><?php foreach ($posts as $p) echo post_card($p); ?></div>
</div></section>
<?php page_foot();
