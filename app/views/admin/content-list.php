<?php /** @var string $type @var array $t @var array $rows */ ?>
<header class="admin-head">
  <h1><?= e($t['label']) ?> <small><?= count($rows) ?></small></h1>
  <a class="btn" href="/admin/<?= e($type) ?>/new">Add <?= e($t['singular']) ?></a>
</header>
<form class="toolbar" method="get">
  <label class="visually-hidden" for="q">Search</label>
  <input id="q" type="search" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Search <?= e(strtolower($t['label'])) ?>">
  <button class="btn btn-ghost" type="submit">Search</button>
</form>
<section class="panel">
<?php if ($rows): ?>
  <table class="table">
    <thead><tr><?php foreach ($t['columns'] as $label): ?><th><?= e($label) ?></th><?php endforeach ?><th></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <?php $first = true; foreach ($t['columns'] as $col => $label):
            $val = $r[$col];
            $out = match (true) {
                $col === 'status' => '<span class="status status-' . e($val) . '">' . e(ucfirst((string) $val)) . '</span>',
                $col === 'featured' => $val ? '★ Yes' : '—',
                $col === 'topic' => e(topic_label($val)),
                $col === 'published_at' => e($val ? format_date($val, 'M j, Y') : '—'),
                default => e(mb_strimwidth((string) $val, 0, 90, '…')),
            };
        ?>
          <td><?= $first ? '<a href="/admin/' . e($type) . '/' . (int) $r['id'] . '"><strong>' . $out . '</strong></a>' : $out ?></td>
        <?php $first = false; endforeach ?>
        <td class="actions">
          <a href="/admin/<?= e($type) ?>/<?= (int) $r['id'] ?>">Edit</a>
          <?php if ($t['public']): ?> · <a href="<?= e(($t['public'])($r)) ?>" target="_blank" rel="noopener"><?= $r['status'] === 'published' ? 'View' : 'Preview' ?></a><?php endif ?>
        </td>
      </tr>
    <?php endforeach ?>
    </tbody>
  </table>
<?php else: ?><p class="empty">Nothing here yet.</p><?php endif ?>
</section>
