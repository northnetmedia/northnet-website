<nav class="breadcrumbs container" aria-label="Breadcrumb">
  <ol>
    <li><a href="/">Home</a></li>
    <?php foreach ($crumbs as $i => [$label, $url]): ?>
      <?php if ($i === array_key_last($crumbs)): ?>
        <li><span aria-current="page"><?= e($label) ?></span></li>
      <?php else: ?>
        <li><a href="<?= e($url) ?>"><?= e($label) ?></a></li>
      <?php endif ?>
    <?php endforeach ?>
  </ol>
</nav>
