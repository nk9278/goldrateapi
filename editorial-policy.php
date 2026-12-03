<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
$crumbs = [['Editorial policy', 'editorial-policy']];
page_head([
    'title' => 'Editorial Policy – How GoldRateAPI Writes Its Guides',
    'description' => 'How GoldRateAPI researches, writes, fact-checks and updates its guides on gold rates, jewellery pricing and APIs – sources, examples and corrections.',
    'path' => 'editorial-policy', 'crumbs' => $crumbs,
]);
?>
<section class="page-head"><div class="wrap narrow"><?= crumbs_html($crumbs) ?><h1>Editorial <span class="hl">policy</span></h1><p>How we research, write and update our guides.</p></div></section>
<section style="padding-bottom:80px"><div class="wrap narrow prose">
  <h2>Who writes our guides</h2>
  <p>Guides are written by <a href="/author/nityanand">Nityanand</a>, founder of GoldRateAPI and 2nd Code, based on hands-on work building jewellery websites and gold-rate systems.</p>
  <h2>Sources</h2>
  <p>For facts about markets, tax and standards we rely on official sources – exchanges, regulators and standards bodies such as MCX, BIS, the GST portal and the Reserve Bank of India – and link them at the end of each guide. We do not link to competitors as sources.</p>
  <h2>Numbers and examples</h2>
  <ul>
    <li>Example rates and prices are marked <em>illustrative</em>. Live rates are only shown where they come from our API.</li>
    <li>Tax rules are explained as generally applied; businesses should confirm their own case with a tax adviser.</li>
    <li>We do not publish invented testimonials, reviews, ratings or results.</li>
  </ul>
  <h2>Updates and corrections</h2>
  <p>Each guide shows its published and last-updated date. When rules or rates change, we update the guide and the date. Found a mistake? Tell us through the <a href="/contact">contact page</a> and we will correct it.</p>
  <h2>Independence</h2>
  <p>GoldRateAPI is our own product, and our guides mention it where it is relevant. We aim to explain topics fully and fairly even when the answer does not involve our product.</p>
  <h2>Not financial advice</h2>
  <p>Our content is for information and education only. It is not investment, trading, tax or legal advice.</p>
</div></section>
<?php page_foot();
