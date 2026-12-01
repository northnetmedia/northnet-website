<section class="page-hero">
  <div class="container narrow">
    <p class="eyebrow">Our process</p>
    <h1>Strategy before implementation.</h1>
    <p class="lead">We don't jump into execution without understanding the underlying business problem. Every engagement follows the same practical framework, so your investments are focused, connected and measurable.</p>
  </div>
  <div class="container">
    <ol class="process-rail" aria-label="Process overview">
      <?php foreach ($site['process'] as $i => $s): ?>
        <li><a href="#step-<?= $i + 1 ?>"><span><?= $i + 1 ?></span><?= e($s['step']) ?></a></li>
      <?php endforeach ?>
    </ol>
  </div>
</section>

<section class="section process-detail">
  <div class="container">
    <?php foreach ($site['process'] as $i => $s): ?>
      <article class="process-row" id="step-<?= $i + 1 ?>">
        <div class="process-row-num" aria-hidden="true"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></div>
        <div class="process-row-main">
          <h2><span class="visually-hidden">Step <?= $i + 1 ?>: </span><?= e($s['step']) ?></h2>
          <p class="process-q"><?= e($s['question']) ?></p>
          <p><?= e($s['text']) ?></p>
        </div>
        <div class="process-row-out">
          <h3 class="small-title">What you get</h3>
          <ul class="check-list">
            <?php foreach ($s['outputs'] as $o): ?><li><?= icon('check', 18) ?><?= e($o) ?></li><?php endforeach ?>
          </ul>
        </div>
      </article>
    <?php endforeach ?>
  </div>
</section>

<section class="section principles" aria-labelledby="principles-title">
  <div class="container">
    <div class="section-head">
      <p class="eyebrow">Principles we work by</p>
      <h2 id="principles-title">How we keep improvement practical</h2>
    </div>
    <div class="principle-grid">
      <div><h3>Lead with the business problem</h3><p>We start with your goal, challenge or opportunity — not with a tool or a task.</p></div>
      <div><h3>Diagnose before prescribing</h3><p>We avoid recommending major work until we understand enough to know it's the right work.</p></div>
      <div><h3>Make the next step obvious</h3><p>Every stage ends with clear recommendations, so you always know what comes next.</p></div>
      <div><h3>Sell progress, not perfection</h3><p>Phased plans create momentum early and reduce risk as you go.</p></div>
    </div>
  </div>
</section>

<?php partial('faq', ['faqs' => $faqs]) ?>
<?php partial('cta', ['title' => 'Ready to find out where you stand?', 'text' => 'Start with a conversation. We\'ll listen, ask good questions and recommend a sensible first step.']) ?>
