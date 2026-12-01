<?php $status = $_GET['status'] ?? ''; $q = $_GET['q'] ?? ''; ?>
<header class="admin-head">
  <h1>Submissions <small><?= (int) $total ?></small></h1>
  <a class="btn btn-ghost" href="/admin/submissions/export?<?= e(http_build_query(['status' => $status, 'q' => $q])) ?>">Export CSV</a>
</header>

<form class="toolbar" method="get">
  <label class="visually-hidden" for="f-status">Status</label>
  <select id="f-status" name="status" onchange="this.form.submit()">
    <option value="">All (excluding spam)</option>
    <?php foreach (AdminController::STATUSES as $k => $label): ?><option value="<?= e($k) ?>"<?= $status === $k ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach ?>
  </select>
  <label class="visually-hidden" for="f-q">Search</label>
  <input id="f-q" type="search" name="q" value="<?= e($q) ?>" placeholder="Search name, email, organization, message">
  <button class="btn btn-ghost" type="submit">Filter</button>
</form>

<section class="panel">
<?php if ($rows): ?>
  <table class="table">
    <thead><tr><th>Name</th><th>Organization</th><th>Interests</th><th>Investment</th><th>Status</th><th>Received</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><a href="/admin/submissions/<?= (int) $r['id'] ?>"><strong><?= e($r['name']) ?></strong></a><br><small><?= e($r['email']) ?></small></td>
        <td><?= e($r['organization']) ?><?php if ($r['org_size']): ?><br><small><?= e(FormController::ORG_SIZES[$r['org_size']] ?? '') ?></small><?php endif ?></td>
        <td><small><?= e(implode(', ', array_map(fn($i) => FormController::INTERESTS[$i] ?? $i, array_filter(explode(',', (string) $r['interests']))))) ?></small></td>
        <td><small><?= e(FormController::INVESTMENT[$r['investment']] ?? '') ?></small></td>
        <td><span class="status status-<?= e($r['status']) ?>"><?= e(AdminController::STATUSES[$r['status']]) ?></span></td>
        <td><small><?= e(format_date($r['created_at'], 'M j, Y g:i a')) ?></small></td>
      </tr>
    <?php endforeach ?>
    </tbody>
  </table>
  <?php if ($pages > 1): ?>
    <nav class="pager">
      <?php for ($i = 1; $i <= $pages; $i++): ?>
        <a href="?<?= e(http_build_query(['status' => $status, 'q' => $q, 'page' => $i])) ?>"<?= $i === $page ? ' aria-current="page"' : '' ?>><?= $i ?></a>
      <?php endfor ?>
    </nav>
  <?php endif ?>
<?php else: ?>
  <p class="empty">No submissions match.</p>
<?php endif ?>
</section>
