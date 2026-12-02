<?php
declare(strict_types=1);

function dash_open(array $u, string $active, string $title): void
{
    $plan = user_plan($u);
    page_head(['title' => $title . ' | GoldRateAPI Dashboard', 'path' => 'dashboard', 'noindex' => true]);
    $links = [
        'home' => ['/dashboard', 'Overview'],
        'keys' => ['/dashboard/keys', 'API keys'],
        'code' => ['/dashboard/code', 'Get code'],
        'billing' => ['/dashboard/billing', 'Plan & billing'],
        'profile' => ['/dashboard/profile', 'Profile'],
    ];
    echo '<div class="dash"><aside class="dash-side">';
    foreach ($links as $k => [$href, $label]) {
        echo '<a href="' . $href . '" class="' . ($active === $k ? 'on' : '') . '">' . e($label) . '</a>';
    }
    echo '<a href="/docs">Docs</a><a href="/logout">Log out</a>';
    echo '<div class="side-plan"><strong>' . e($plan['name']) . ' plan</strong><br>' . inr($plan['monthly_hits']) . ' hits / month'
        . ($plan['code'] !== 'free' && $u['plan_expires'] ? '<br>Valid till ' . e(date('j M Y', strtotime($u['plan_expires']))) : '')
        . '</div></aside><div class="dash-main">' . flashes();
}

function dash_close(): void
{
    echo '</div></div>';
    page_foot();
}
