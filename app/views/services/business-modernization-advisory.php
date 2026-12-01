<?php /** @var array $s  Buying task: understand what each engagement produces and what follows it. */ ?>
<section class="section" aria-labelledby="stages-title">
  <div class="container">
    <div class="section-head">
      <h2 id="stages-title">Three separate engagements</h2>
      <p>Each one is scoped and agreed on its own. You can stop after any of them, and none of them includes implementation.</p>
    </div>
    <ol class="stage-list">
      <?php foreach ($s['stages'] as $i => $st): ?>
        <li class="stage">
          <div class="stage-num" aria-hidden="true"><?= $i + 1 ?></div>
          <div class="stage-main">
            <h3><?= e($st['name']) ?></h3>
            <p class="offer-length"><?= e($st['length']) ?></p>
            <p><?= e($st['text']) ?></p>
            <p class="stage-next"><strong>What follows:</strong> <?= e($st['next']) ?></p>
          </div>
          <div class="stage-out">
            <h4 class="small-title">You receive</h4>
            <ul class="check-list compact">
              <?php foreach ($st['gets'] as $g): ?><li><?= icon('check', 16) ?><?= e($g) ?></li><?php endforeach ?>
            </ul>
          </div>
        </li>
      <?php endforeach ?>
    </ol>
    <p class="note">Durations are typical ranges, not fixed dates. They depend on the size of your organization and how quickly people are available. We agree scope and investment before work starts.</p>
  </div>
</section>

<section class="section soft-band" aria-labelledby="smaller-title">
  <div class="container">
    <div class="section-head">
      <h2 id="smaller-title">Other ways in</h2>
      <p>Not ready for discovery? These shorter pieces of work answer a narrower question. If you only need advice now and then, a <strong>Quarterly Growth Review</strong> gives you a performance check and next-quarter priorities four times a year.</p>
    </div>
    <?php partial('offer-group', ['g' => $s['offer_groups'][1]]) ?>
    <p class="note">Already know what you need, such as a new website or a support plan? <a href="/contact">Describe the project</a> and we’ll scope it directly.</p>
  </div>
</section>
