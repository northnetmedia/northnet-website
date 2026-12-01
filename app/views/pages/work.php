<?php /** @var array $cases @var array $testimonials @var array $site */ ?>
<section class="page-hero">
  <div class="container narrow">
    <p class="eyebrow">Our work</p>
    <h1>Real organizations. Practical improvement. Long-term partnerships.</h1>
    <p class="lead">We measure our work by what changes for our clients — credibility, visibility, better enquiries, time saved and systems that are easier to manage. Here's a look at who we work with and what they say.</p>
  </div>
</section>

<?php if ($cases): ?>
<section class="section" aria-labelledby="cases-title">
  <div class="container">
    <h2 id="cases-title" class="visually-hidden">Case studies</h2>
    <div class="case-grid">
      <?php foreach ($cases as $c): ?>
        <a class="case-card" href="/work/<?= e($c['slug']) ?>">
          <div class="case-media">
            <?php if ($img = image_url($c['featured_image'])): ?>
              <img src="<?= e($img) ?>" alt="" loading="lazy" width="800" height="500">
            <?php else: ?>
              <span class="photo-placeholder"><span><?= e($c['client_name']) ?></span></span>
            <?php endif ?>
          </div>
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
<?php else: ?>
<section class="section">
  <div class="container narrow center">
    <p class="note">Detailed case studies are on the way. In the meantime, here's what our clients say about working with us.</p>
  </div>
</section>
<?php endif ?>

<section class="section sectors-section" aria-labelledby="experience-title">
  <div class="container sectors-grid">
    <div>
      <p class="eyebrow">Experience</p>
      <h2 id="experience-title">Trusted across sectors</h2>
      <p>Municipalities, associations, tourism and hospitality, professional services, health clinics, construction and trades, marine, real estate and ecommerce — we've helped organizations of many kinds move forward.</p>
    </div>
    <ul class="sector-list">
      <?php foreach ($site['sectors'] as $s): ?><li><strong><?= e($s['title']) ?></strong><span><?= e($s['text']) ?></span></li><?php endforeach ?>
    </ul>
  </div>
</section>

<?php if ($testimonials): ?>
<section class="section" aria-labelledby="t-title">
  <div class="container">
    <div class="section-head">
      <p class="eyebrow">What clients say</p>
      <h2 id="t-title">In our clients' words</h2>
    </div>
    <div class="testimonial-masonry">
      <?php foreach ($testimonials as $t) partial('testimonial', ['t' => $t]) ?>
    </div>
  </div>
</section>
<?php endif ?>

<?php partial('cta', ['title' => 'Let\'s talk about what you want to improve.']) ?>
