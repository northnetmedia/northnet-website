<?php /** @var array $cases @var array $testimonials @var array $site */ ?>
<section class="page-hero compact">
  <div class="container narrow">
    <p class="eyebrow">Our work</p>
    <h1>Who we work with, in their words</h1>
    <p class="lead">Since 1998 we have worked with municipalities, associations, tourism and hospitality businesses, clinics, trades and professional firms. Below, clients describe working with our team, mostly on websites, hosting, SEO and marketing.</p>
  </div>
</section>

<?php if ($cases): /* Published case studies appear here automatically once approved in Admin › Case studies */ ?>
<section class="section first" aria-labelledby="cases-title">
  <div class="container">
    <h2 id="cases-title">Case studies</h2>
    <div class="case-grid">
      <?php foreach ($cases as $c): ?>
        <a class="case-card" href="/work/<?= e($c['slug']) ?>">
          <?php if ($img = image_url($c['featured_image'])): ?>
            <div class="case-media"><img src="<?= e($img) ?>" alt="" loading="lazy" width="800" height="500"></div>
          <?php endif ?>
          <div class="case-body">
            <p class="meta"><span class="tag"><?= e($c['sector']) ?></span></p>
            <h3><?= e($c['client_name']) ?></h3>
            <p><?= e($c['title']) ?></p>
            <span class="link-arrow">Read the case study <?= icon('arrow', 18) ?></span>
          </div>
        </a>
      <?php endforeach ?>
    </div>
  </div>
</section>
<?php endif ?>

<?php if ($testimonials): ?>
<section class="section<?= $cases ? '' : ' first' ?>" aria-labelledby="t-title">
  <div class="container">
    <h2 id="t-title" class="visually-hidden">Client comments</h2>
    <div class="testimonial-masonry">
      <?php foreach ($testimonials as $t) partial('testimonial', ['t' => $t]) ?>
    </div>
  </div>
</section>
<?php endif ?>

<section class="section soft-band" aria-labelledby="sectors-title">
  <div class="container sectors-grid">
    <div>
      <h2 id="sectors-title">Sectors we know well</h2>
      <p>Most of our clients are in Ontario. Many have worked with us for years, across several websites and support plans.</p>
    </div>
    <ul class="sector-list">
      <?php foreach ($site['sectors'] as $s): ?><li><strong><?= e($s['title']) ?></strong><span><?= e($s['text']) ?></span></li><?php endforeach ?>
    </ul>
  </div>
</section>

<?php partial('cta') ?>
