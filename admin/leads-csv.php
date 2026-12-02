<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();
$f = ROOT . '/storage/leads/leads.csv';
if (!is_file($f)) { flash('info', 'No leads saved yet.'); redirect('admin/messages'); }
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="goldrateapi-leads-' . date('Y-m-d') . '.csv"');
header('X-Robots-Tag: noindex');
readfile($f);
