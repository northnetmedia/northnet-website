<?php /** @var string $slug @var array $s @var array $posts @var ?array $testimonial @var array $services */
$interestMap = ['business-modernization-advisory' => 'advisory', 'websites-digital-growth' => 'websites', 'ai-automation-productivity' => 'ai', 'ongoing-optimization-support' => 'support'];
?>
<section class="page-hero service-hero">
  <div class="container hero-split">
    <div>
      <p class="eyebrow"><?= e($s['eyebrow']) ?></p>
      <h1><?= e($s['headline']) ?></h1>
      <p class="lead"><?= e($s['lead']) ?></p>
      <div class="hero-actions">
        <a class="btn btn-primary btn-lg" href="/contact?interest=<?= e($interestMap[$slug]) ?>"><?= e(config('company.primary_cta')) ?></a>
      </div>
    </div>
    <aside class="signs-card" aria-labelledby="signs-title">
      <h2 id="signs-title" class="small-title"><?= e($s['signs_title']) ?></h2>
      <ul class="check-list">
        <?php foreach ($s['signs'] as $sign): ?><li><?= icon('check', 18) ?><?= e($sign) ?></li><?php endforeach ?>
      </ul>
    </aside>
  </div>
</section>

<section class="section" aria-labelledby="outcomes-title">
  <div class="container">
    <div class="section-head">
      <h2 id="outcomes-title"><?= e($s['outcomes_title']) ?></h2>
    </div>
    <div class="outcomes">
      <?php foreach ($s['outcomes'] as $o): ?>
        <div class="outcome"><h3><?= e($o['title']) ?></h3><p><?= e($o['text']) ?></p></div>
      <?php endforeach ?>
    </div>
  </div>
</section>

<section class="section offers-section" aria-labelledby="offers-title">
  <div class="container">
    <div class="section-head">
      <p class="eyebrow">Engagements</p>
      <h2 id="offers-title"><?= e($s['offers_title']) ?></h2>
    </div>
    <div class="offers">
      <?php foreach ($s['offers'] as $o): ?>
        <article class="offer">
          <h3><?= e($o['name']) ?></h3>
          <p><?= e($o['text']) ?></p>
          <ul class="check-list compact">
            <?php foreach ($o['gets'] as $g): ?><li><?= icon('check', 16) ?><?= e($g) ?></li><?php endforeach ?>
          </ul>
        </article>
      <?php endforeach ?>
    </div>
    <p class="note">Every engagement is scoped to your organization. We discuss investment after an initial conversation, once we understand what you need.</p>
  </div>
</section>

<section class="section" aria-labelledby="caps-title">
  <div class="container">
    <div class="section-head">
      <h2 id="caps-title"><?= e($s['capabilities_title']) ?></h2>
    </div>
    <div class="capabilities">
      <?php foreach ($s['capabilities'] as $cap): ?>
        <div class="capability">
          <h3><?= e($cap['title']) ?></h3>
          <ul><?php foreach ($cap['items'] as $it): ?><li><?= e($it) ?></li><?php endforeach ?></ul>
        </div>
      <?php endforeach ?>
    </div>
  </div>
</section>

<section class="section process-mini" aria-labelledby="pm-title">
  <div class="container">
    <h2 id="pm-title" class="small-title on-dark">How every engagement works</h2>
    <ol class="process-inline">
      <?php foreach ($site['process'] as $i => $p): ?><li><span><?= $i + 1 ?></span><?= e($p['step']) ?></li><?php endforeach ?>
    </ol>
    <a class="link-arrow on-dark" href="/our-process">About our process <?= icon('arrow', 18) ?></a>
  </div>
</section>

<?php if ($testimonial): ?>
<section class="section quote-section">
  <div class="container narrow"><?php partial('testimonial', ['t' => $testimonial]) ?></div>
</section>
<?php endif ?>

<?php partial('faq', ['faqs' => $s['faqs']]) ?>

<?php if ($posts): ?>
<section class="section" aria-labelledby="rel-title">
  <div class="container">
    <div class="section-head split">
      <h2 id="rel-title">Related insights</h2>
      <a class="link-arrow" href="/insights">All insights <?= icon('arrow', 18) ?></a>
    </div>
    <div class="post-grid"><?php foreach ($posts as $post) partial('post-card', ['post' => $post]) ?></div>
  </div>
</section>
<?php endif ?>

<section class="section other-services" aria-labelledby="other-title">
  <div class="container">
    <h2 id="other-title" class="small-title">Explore other ways we help</h2>
    <div class="other-links">
      <?php foreach ($services as $os => $o): if ($os === $slug) continue; ?>
        <a href="/<?= e($os) ?>"><?= service_icon($os) ?><span><?= e($o['name']) ?></span></a>
      <?php endforeach ?>
    </div>
  </div>
</section>

<?php partial('cta', ['interest' => $interestMap[$slug]]) ?>
