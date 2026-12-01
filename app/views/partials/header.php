<?php $nav = PublicController::site()['nav']; ?>
<header class="site-header" data-header>
  <div class="container header-inner">
    <a class="brand" href="/" aria-label="Northnet home">
      <img src="/assets/img/logo.png" alt="Northnet" width="180" height="39">
    </a>

    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" data-nav-toggle>
      <span class="nav-toggle-bars" aria-hidden="true"></span>
      <span class="visually-hidden">Menu</span>
    </button>

    <nav id="site-nav" class="site-nav" aria-label="Main" data-nav>
      <ul class="nav-list">
        <?php foreach ($nav as $i => $item): ?>
          <?php if (!empty($item['children'])): ?>
            <li class="nav-item has-sub">
              <a href="<?= e($item['url']) ?>" class="nav-link<?= is_active($item['url']) ? ' is-active' : '' ?>"<?= is_active($item['url']) ? ' aria-current="page"' : '' ?>><?= e($item['label']) ?></a>
              <button class="sub-toggle" type="button" aria-expanded="false" aria-controls="sub-<?= $i ?>" data-sub-toggle>
                <span class="visually-hidden">Show <?= e($item['label']) ?> submenu</span>
                <svg width="12" height="12" viewBox="0 0 12 12" aria-hidden="true"><path d="M2 4l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
              </button>
              <ul class="sub-menu" id="sub-<?= $i ?>">
                <?php foreach ($item['children'] as $child): ?>
                  <li><a href="<?= e($child['url']) ?>"<?= is_active($child['url']) ? ' aria-current="page"' : '' ?>>
                    <strong><?= e($child['label']) ?></strong><span><?= e($child['desc']) ?></span>
                  </a></li>
                <?php endforeach ?>
              </ul>
            </li>
          <?php else: ?>
            <li class="nav-item"><a href="<?= e($item['url']) ?>" class="nav-link<?= is_active($item['url']) ? ' is-active' : '' ?>"<?= is_active($item['url']) ? ' aria-current="page"' : '' ?>><?= e($item['label']) ?></a></li>
          <?php endif ?>
        <?php endforeach ?>
      </ul>
      <a class="nav-utility<?= is_active('/support') ? ' is-active' : '' ?>" href="/support"<?= is_active('/support') ? ' aria-current="page"' : '' ?>>Client support</a>
      <a class="btn btn-primary nav-cta" href="/contact"><?= e(config('company.primary_cta')) ?></a>
    </nav>
  </div>
</header>
