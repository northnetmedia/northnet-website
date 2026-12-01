<header class="admin-head">
  <h1>Subscribers</h1>
  <a class="btn btn-ghost" href="/admin/subscribers/export">Export active subscribers (CSV)</a>
</header>
<p class="muted">Consent wording, source page and time are recorded for each subscriber (CASL). Import the CSV into your email platform to send Northnet Insights.</p>
<section class="panel">
<?php if ($rows): ?>
  <table class="table">
    <thead><tr><th>Email</th><th>Name</th><th>Source</th><th>Subscribed</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= e($r['email']) ?></td>
        <td><?= e($r['name']) ?></td>
        <td><small><?= e($r['source_page']) ?></small></td>
        <td><small><?= e(format_date($r['created_at'], 'M j, Y')) ?></small></td>
        <td><?= $r['unsubscribed_at'] ? '<span class="status status-closed">Unsubscribed</span>' : '<span class="status status-qualified">Active</span>' ?></td>
      </tr>
    <?php endforeach ?>
    </tbody>
  </table>
<?php else: ?><p class="empty">No subscribers yet.</p><?php endif ?>
</section>
