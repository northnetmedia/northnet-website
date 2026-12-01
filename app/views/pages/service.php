<?php /** @var string $slug @var array $s @var array $posts @var ?array $testimonial @var array $services @var array $site */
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
    <aside class="signs" aria-labelledby="signs-title">
      <h2 id="signs-title" class="small-title"><?= e($s['signs_title']) ?></h2>
      <ul class="check-list">
        <?php foreach ($s['signs'] as $sign): ?><li><?= icon('check', 18) ?><?= e($sign) ?></li><?php endforeach ?>
      </ul>
    </aside>
  </div>
</section>

<?php partial('../services/' . $slug, ['s' => $s, 'site' => $site, 'slug' => $slug]) ?>

<?php if ($testimonial): ?>
<section class="section quote-section" aria-label="Client comment">
  <div class="container narrow"><?php partial('testimonial', ['t' => $testimonial]) ?></div>
</section>
<?php endif ?>

<?php partial('faq', ['faqs' => $s['faqs']]) ?>

<section class="section related-strip" aria-labelledby="more-title">
  <div class="container related-grid">
    <div>
      <h2 id="more-title" class="small-title">How engagements run</h2>
      <p class="muted"><?php foreach ($site['process'] as $i => $p): ?><?= $i ? ' → ' : '' ?><?= e($p['step']) ?><?php endforeach ?>. <a href="/our-process">See what happens at each stage</a>.</p>
    </div>
    <div>
      <h2 class="small-title">Other ways we help</h2>
      <ul class="plain-links">
        <?php foreach ($services as $os => $o): if ($os === $slug) continue; ?>
          <li><a href="/<?= e($os) ?>"><?= e($o['name']) ?></a></li>
        <?php endforeach ?>
      </ul>
    </div>
    <?php if ($posts): ?>
    <div>
      <h2 class="small-title">Related reading</h2>
      <ul class="plain-links">
        <?php foreach ($posts as $post): ?><li><a href="/insights/<?= e($post['slug']) ?>"><?= e($post['title']) ?></a></li><?php endforeach ?>
      </ul>
    </div>
    <?php endif ?>
  </div>
</section>

<?php partial('cta', ['interest' => $interestMap[$slug]]) ?>
