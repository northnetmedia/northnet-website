<?php /** @var array $c */
$sections = [
    'context' => 'Client context',
    'challenge' => 'The business challenge',
    'approach' => 'Our strategic approach',
    'solutions' => 'Solutions implemented',
    'results' => 'Business value created',
    'relationship' => 'Ongoing relationship',
];
?>
<?php if ($c['status'] !== 'published'): ?>
  <div class="draft-banner" role="status">Draft preview — only visible to signed-in admins.</div>
<?php endif ?>
<article>
  <header class="page-hero">
    <div class="container narrow">
      <p class="eyebrow">Case study · <?= e($c['sector']) ?></p>
      <h1><?= e($c['title']) ?></h1>
      <p class="lead"><?= e($c['summary']) ?></p>
      <dl class="case-facts">
        <div><dt>Client</dt><dd><?= e($c['client_name']) ?></dd></div>
        <?php if ($c['services']): ?><div><dt>Services</dt><dd><?= e($c['services']) ?></dd></div><?php endif ?>
        <?php if ($c['website_url']): ?><div><dt>Website</dt><dd><a href="<?= e($c['website_url']) ?>" rel="noopener" target="_blank"><?= e(preg_replace('#^https?://(www\.)?#', '', $c['website_url'])) ?></a></dd></div><?php endif ?>
      </dl>
    </div>
  </header>

  <?php if ($img = image_url($c['featured_image'])): ?>
    <div class="container"><img class="case-hero-img" src="<?= e($img) ?>" alt="<?= e($c['client_name']) ?> project" width="1200" height="675"></div>
  <?php endif ?>

  <div class="section">
    <div class="container narrow prose case-body-text">
      <?php foreach ($sections as $field => $label): if (trim((string) $c[$field]) === '') continue; ?>
        <h2><?= e($label) ?></h2>
        <?= nl2br(e($c[$field])) ?>
      <?php endforeach ?>

      <?php if ($c['quote']): ?>
        <figure class="testimonial large">
          <blockquote><p><?= e($c['quote']) ?></p></blockquote>
          <?php if ($c['quote_author']): ?><figcaption><strong><?= e($c['quote_author']) ?></strong></figcaption><?php endif ?>
        </figure>
      <?php endif ?>
    </div>
  </div>
</article>
<?php partial('cta', ['title' => 'Facing a similar challenge?']) ?>
