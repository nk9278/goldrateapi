<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';
require __DIR__ . '/_layout.php';
require_admin();
$rows = db()->query('SELECT * FROM contact_messages ORDER BY id DESC LIMIT 300')->fetchAll();
admin_open('Leads & messages', 'messages');
?>
<div class="flex between"><h1 class="mb0">Leads &amp; messages</h1><a class="btn btn-dark btn-sm" href="/admin/leads-csv">Download leads CSV</a></div>
<div class="table-wrap"><table>
  <thead><tr><th>Date</th><th>From</th><th>Message</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $m): ?>
    <tr><td style="white-space:nowrap"><?= e(date('j M Y, h:i A', strtotime($m['created_at']))) ?></td>
      <td><strong><?= e($m['name']) ?></strong><br><a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a><?= $m['mobile'] ? '<br>' . e($m['mobile']) : '' ?></td>
      <td><?= nl2br(e($m['message'])) ?></td></tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="3" class="muted">No messages yet.</td></tr><?php endif; ?>
  </tbody>
</table></div>
<?php admin_close();
