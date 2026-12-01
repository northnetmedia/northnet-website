<section class="page-hero compact">
  <div class="container narrow">
    <p class="eyebrow">Our process</p>
    <h1>Five stages, each agreed separately</h1>
    <p class="lead">Larger engagements follow the same order: understand the current situation, rank the options, plan, build, then review. You decide at the end of each stage whether to continue, and with whom.</p>
  </div>
  <div class="container">
    <ol class="process-rail" aria-label="Jump to a stage">
      <?php foreach ($site['process'] as $i => $s): ?>
        <li><a href="#step-<?= $i + 1 ?>"><span><?= $i + 1 ?></span><?= e($s['step']) ?></a></li>
      <?php endforeach ?>
    </ol>
  </div>
</section>

<section class="section process-detail first">
  <div class="container">
    <?php foreach ($site['process'] as $i => $s): ?>
      <article class="process-row" id="step-<?= $i + 1 ?>">
        <div class="process-row-num" aria-hidden="true"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></div>
        <div class="process-row-main">
          <h2><span class="visually-hidden">Stage <?= $i + 1 ?>: </span><?= e($s['step']) ?></h2>
          <p class="process-q"><?= e($s['question']) ?></p>
          <p><?= e($s['text']) ?></p>
          <p class="process-eng"><strong>Covered by:</strong> <?= e($s['engagement']) ?></p>
        </div>
        <div class="process-row-out">
          <h3 class="small-title">Typical outputs</h3>
          <ul class="check-list compact">
            <?php foreach ($s['outputs'] as $o): ?><li><?= icon('check', 16) ?><?= e($o) ?></li><?php endforeach ?>
          </ul>
        </div>
      </article>
    <?php endforeach ?>
    <p class="note">Have a defined project, such as a website or a support plan? You can skip straight to scoping. See <a href="/how-we-help">the two ways to work with us</a>.</p>
  </div>
</section>

<?php partial('faq', ['faqs' => $faqs]) ?>
<?php partial('cta') ?>
