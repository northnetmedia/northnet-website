<?php /** @var string $type @var array $t @var array $row @var ?int $id @var array $errors */
$val = fn($k) => $row[$k] ?? '';
$hasRich = (bool) array_filter($t['fields'], fn($f) => $f['type'] === 'richtext');
?>
<header class="admin-head">
  <div>
    <p class="crumb"><a href="/admin/<?= e($type) ?>">← <?= e($t['label']) ?></a></p>
    <h1><?= $id ? 'Edit ' . e($t['singular']) : 'New ' . e($t['singular']) ?></h1>
  </div>
  <?php if ($id && $t['public'] && !empty($row['slug'])): ?>
    <a class="btn btn-ghost" href="<?= e(($t['public'])($row)) ?>" target="_blank" rel="noopener"><?= ($row['status'] ?? '') === 'published' ? 'View on site ↗' : 'Preview ↗' ?></a>
  <?php endif ?>
</header>

<?php if ($errors): ?><div class="flash flash-error" role="alert">Please fix the highlighted fields.</div><?php endif ?>

<form class="content-form" method="post" enctype="multipart/form-data">
  <input type="hidden" name="_csrf" value="<?= e(Auth::csrfToken()) ?>">
  <div class="form-main panel">
    <?php foreach ($t['fields'] as $name => $f): if (in_array($name, ['status', 'published_at', 'sort_order', 'featured', 'topic', 'featured_image', 'image_alt', 'slug'], true)) continue; ?>
      <?php include __DIR__ . '/_field.php' ?>
    <?php endforeach ?>
  </div>

  <aside class="form-side">
    <div class="panel">
      <?php foreach (['status', 'published_at', 'topic', 'featured', 'sort_order', 'slug'] as $name): if (!isset($t['fields'][$name])) continue; $f = $t['fields'][$name]; ?>
        <?php include __DIR__ . '/_field.php' ?>
      <?php endforeach ?>
      <button class="btn btn-block" type="submit">Save</button>
    </div>
    <?php if (isset($t['fields']['featured_image'])): ?>
      <div class="panel">
        <?php foreach (['featured_image', 'image_alt'] as $name): if (!isset($t['fields'][$name])) continue; $f = $t['fields'][$name]; ?>
          <?php include __DIR__ . '/_field.php' ?>
        <?php endforeach ?>
      </div>
    <?php endif ?>
  </aside>
</form>

<?php if ($id): ?>
<form class="danger-zone" method="post" action="/admin/<?= e($type) ?>/<?= (int) $id ?>/delete" data-confirm="Delete this <?= e($t['singular']) ?> permanently? This can't be undone.">
  <input type="hidden" name="_csrf" value="<?= e(Auth::csrfToken()) ?>">
  <button class="btn btn-danger" type="submit">Delete <?= e($t['singular']) ?></button>
</form>
<?php endif ?>

<?php if ($hasRich): ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.3/tinymce.min.js" referrerpolicy="origin"></script>
<?php endif ?>
