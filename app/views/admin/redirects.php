<header class="admin-head"><h1>Redirects <small><?= count($rows) ?></small></h1></header>
<p class="muted">Old addresses that permanently (301) forward to new pages. Keeps search rankings and old links working after the migration.</p>

<form class="panel inline-form" method="post">
  <input type="hidden" name="_csrf" value="<?= e(Auth::csrfToken()) ?>">
  <div><label for="src">Old path</label><input id="src" name="source_path" placeholder="/old-page" required></div>
  <div><label for="tgt">Redirect to</label><input id="tgt" name="target" placeholder="/new-page or https://…" required></div>
  <button class="btn" type="submit">Add redirect</button>
</form>

<section class="panel">
  <table class="table">
    <thead><tr><th>Old path</th><th>Redirects to</th><th>Hits</th><th>Last used</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><code><?= e($r['source_path']) ?></code></td>
        <td><a href="<?= e($r['target']) ?>" target="_blank" rel="noopener"><?= e($r['target']) ?></a></td>
        <td><?= (int) $r['hits'] ?></td>
        <td><small><?= e($r['last_hit_at'] ? format_date($r['last_hit_at'], 'M j, Y') : '—') ?></small></td>
        <td>
          <form method="post" action="/admin/redirects/<?= (int) $r['id'] ?>/delete" data-confirm="Delete this redirect?">
            <input type="hidden" name="_csrf" value="<?= e(Auth::csrfToken()) ?>">
            <button class="linkish danger" type="submit">Delete</button>
          </form>
        </td>
      </tr>
    <?php endforeach ?>
    </tbody>
  </table>
</section>
