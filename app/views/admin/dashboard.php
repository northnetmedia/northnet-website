<header class="admin-head"><h1>Welcome back<?= $user ? ', ' . e(explode(' ', $user['name'])[0]) : '' ?></h1></header>

<div class="kpis">
  <a class="kpi" href="/admin/submissions?status=new"><span>New leads</span><strong><?= $counts['new'] ?></strong></a>
  <a class="kpi" href="/admin/submissions"><span>Leads this month</span><strong><?= $counts['month'] ?></strong></a>
  <a class="kpi" href="/admin/subscribers"><span>Subscribers</span><strong><?= $counts['subscribers'] ?></strong></a>
  <a class="kpi" href="/admin/insights"><span>Published insights</span><strong><?= $counts['posts'] ?></strong></a>
</div>

<section class="panel">
  <div class="panel-head"><h2>Recent submissions</h2><a href="/admin/submissions">View all</a></div>
  <?php if ($recent): ?>
  <table class="table">
    <thead><tr><th>Name</th><th>Organization</th><th>Status</th><th>Received</th></tr></thead>
    <tbody>
      <?php foreach ($recent as $r): ?>
        <tr>
          <td><a href="/admin/submissions/<?= (int) $r['id'] ?>"><?= e($r['name']) ?></a><br><small><?= e($r['email']) ?></small></td>
          <td><?= e($r['organization']) ?></td>
          <td><span class="status status-<?= e($r['status']) ?>"><?= e(AdminController::STATUSES[$r['status']]) ?></span></td>
          <td><?= e(format_date($r['created_at'], 'M j, g:i a')) ?></td>
        </tr>
      <?php endforeach ?>
    </tbody>
  </table>
  <?php else: ?><p class="empty">No submissions yet.</p><?php endif ?>
</section>

<?php if ($drafts): ?>
<section class="panel">
  <div class="panel-head"><h2>Case studies waiting to be finished</h2></div>
  <ul class="plain">
    <?php foreach ($drafts as $d): ?><li><a href="/admin/work/<?= (int) $d['id'] ?>"><?= e($d['client_name']) ?></a> <span class="status status-draft">Draft</span></li><?php endforeach ?>
  </ul>
</section>
<?php endif ?>
