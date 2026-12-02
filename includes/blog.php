<?php
declare(strict_types=1);

/** Topic clusters. 'pillar' = slug of the pillar guide (if published). */
function blog_clusters(): array
{
    return [
        'gold-rate-api' => ['title' => 'Gold Rate API Guides – How It Works & How to Choose', 'name' => 'Gold rate API', 'desc' => 'What a gold rate API is, how it works and how to choose one.', 'pillar' => 'gold-rate-api-india-guide', 'money' => ['/', '/pricing', '/docs']],
        'jewellery-website' => ['title' => 'Jewellery Website Guides – Live Gold Rates & Prices', 'name' => 'Jewellery websites', 'desc' => 'Showing live rates and prices on jewellery websites and apps.', 'pillar' => 'show-live-gold-rate-on-jewellery-website', 'money' => ['/for/jewellers', '/gold-rate-widget', '/integrations']],
        'rates-explained' => ['title' => 'Gold Rates Explained – MCX, Spot Rate & Gold Purity', 'name' => 'Gold rates explained', 'desc' => 'How gold rates are set in India, purity, MCX and spot rates.', 'pillar' => 'mcx-rate-vs-bullion-spot-rate', 'money' => ['/live-gold-rate', '/mcx-gold-rate-api', '/bullion-spot-rate-api']],
        'pricing-gst' => ['title' => 'Jewellery Pricing & GST Guides – Making Charges Explained', 'name' => 'Jewellery pricing & GST', 'desc' => 'Making charges, GST and how a jewellery bill is calculated.', 'pillar' => null, 'money' => ['/tools/gold-price-calculator', '/for/jewellers']],
        'silver-platinum' => ['title' => 'Silver & Platinum Guides – How Prices Are Set in India', 'name' => 'Silver & platinum', 'desc' => 'Silver and platinum prices in India.', 'pillar' => null, 'money' => ['/silver-rate-api', '/live-gold-rate']],
        'integrations' => ['title' => 'Gold Rate API Integration Guides – PHP, WordPress, Apps', 'name' => 'Integrations', 'desc' => 'Code guides for PHP, WordPress, Flutter and more.', 'pillar' => null, 'money' => ['/integrations', '/docs']],
    ];
}

/** All posts that are published (published date <= today), newest first. */
function blog_posts(): array
{
    static $posts = null;
    if ($posts === null) {
        $posts = [];
        foreach (glob(ROOT . '/content/posts/*.php') ?: [] as $f) {
            $p = require $f;
            if (!is_array($p) || ($p['status'] ?? 'published') !== 'published') continue;
            if (strtotime($p['published']) > time()) continue; // future-dated posts stay hidden
            $p['_file'] = $f;
            $p['url'] = '/blog/' . $p['slug'];
            $p['words'] = str_word_count(strip_tags($p['answer'] . ' ' . $p['body']));
            $p['read_min'] = max(3, (int)round($p['words'] / 200));
            $posts[$p['slug']] = $p;
        }
        uasort($posts, fn($a, $b) => strcmp($b['published'], $a['published']));
    }
    return $posts;
}

function blog_post(string $slug): ?array
{
    return blog_posts()[$slug] ?? null;
}

function blog_toc(string $html): array
{
    preg_match_all('~<h2 id="([a-z0-9-]+)">(.*?)</h2>~', $html, $m, PREG_SET_ORDER);
    return array_map(fn($x) => [$x[1], strip_tags($x[2])], $m);
}

function post_card(array $p): string
{
    $c = blog_clusters()[$p['cluster']]['name'] ?? '';
    return '<a class="post-card" href="' . e($p['url']) . '"><span class="cat">' . e($c) . '</span><h3>' . e($p['h1']) . '</h3><p>' . e($p['description']) . '</p><span class="date">' . e(date('j M Y', strtotime($p['published']))) . ' · ' . (int)$p['read_min'] . ' min read</span></a>';
}
