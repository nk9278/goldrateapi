<?php
declare(strict_types=1);
function admin_open(string $title, string $active): void
{
    page_head(['title' => $title . ' | Admin', 'path' => 'admin', 'noindex' => true]);
    echo '<div class="dash"><aside class="dash-side">';
    foreach (['index' => ['/admin', 'Overview & users'], 'payments' => ['/admin/payments', 'Payments'], 'messages' => ['/admin/messages', 'Leads & messages'], 'security' => ['/admin/security', 'Security'], 'system' => ['/admin/system', 'System check']] as $k => [$h, $l]) {
        echo '<a href="' . $h . '" class="' . ($active === $k ? 'on' : '') . '">' . e($l) . '</a>';
    }
    echo '<a href="/admin/logout">Log out</a></aside><div class="dash-main">' . flashes();
}
function admin_close(): void { echo '</div></div>'; page_foot(); }
