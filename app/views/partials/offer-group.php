<?php /** @var array $g  One offer group: title, optional id/intro, offers[] (name, text, optional length/gets/note/url) */ ?>
<div class="offer-group"<?= !empty($g['id']) ? ' id="' . e($g['id']) . '"' : '' ?>>
  <h3 class="offer-group-title"><?= e($g['title']) ?></h3>
  <?php if (!empty($g['intro'])): ?><p class="muted"><?= e($g['intro']) ?></p><?php endif ?>
  <ul class="offer-rows">
    <?php foreach ($g['offers'] as $o): ?>
      <li class="offer-row">
        <div class="offer-row-head">
          <h4><?php if (!empty($o['url'])): ?><a href="<?= e($o['url']) ?>"><?= e($o['name']) ?></a><?php else: ?><?= e($o['name']) ?><?php endif ?></h4>
          <?php if (!empty($o['length'])): ?><span class="offer-length"><?= e($o['length']) ?></span><?php endif ?>
        </div>
        <p><?= e($o['text']) ?></p>
        <?php if (!empty($o['gets'])): ?>
          <ul class="inline-list"><?php foreach ($o['gets'] as $item): ?><li><?= e($item) ?></li><?php endforeach ?></ul>
        <?php endif ?>
        <?php if (!empty($o['note'])): ?><p class="offer-note"><?= e($o['note']) ?></p><?php endif ?>
      </li>
    <?php endforeach ?>
  </ul>
</div>
