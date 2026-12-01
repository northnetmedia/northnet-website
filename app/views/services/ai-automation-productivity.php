<?php /** @var array $s  Buying task: compare approaches (learn / find / implement). */ ?>
<section class="section" aria-labelledby="approach-title">
  <div class="container">
    <div class="section-head">
      <h2 id="approach-title">Three ways to approach it</h2>
      <p>Most organizations move from left to right over time, but you can start wherever fits.</p>
    </div>
    <div class="approach-cols">
      <?php foreach ($s['offer_groups'] as $g) partial('offer-group', ['g' => $g]) ?>
    </div>
  </div>
</section>

<section class="section soft-band" aria-labelledby="examples-title">
  <div class="container">
    <div class="section-head">
      <h2 id="examples-title">Examples of workflows we build</h2>
      <p>These illustrate the kind of work involved. They are not client case studies.</p>
    </div>
    <dl class="example-list">
      <?php foreach ($s['examples'] as $ex): ?>
        <div><dt><?= e($ex['title']) ?></dt><dd><?= e($ex['text']) ?></dd></div>
      <?php endforeach ?>
    </dl>
  </div>
</section>

<section class="section" aria-labelledby="rules-title">
  <div class="container narrow">
    <h2 id="rules-title">How we handle AI responsibly</h2>
    <ul class="check-list">
      <?php foreach ($s['principles'] as $p): ?><li><?= icon('check', 18) ?><?= e($p) ?></li><?php endforeach ?>
    </ul>
  </div>
</section>
