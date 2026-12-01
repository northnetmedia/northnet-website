<?php /** @var array $post @var array $related */ ?>
<?php if ($post['status'] !== 'published'): ?>
  <div class="draft-banner" role="status">Draft preview — only visible to signed-in admins.</div>
<?php endif ?>
<article class="article">
  <header class="article-header">
    <div class="container narrow">
      <p class="meta">
        <a class="tag" href="/insights?topic=<?= e($post['topic']) ?>"><?= e(topic_label($post['topic'])) ?></a>
        <time datetime="<?= e(date('Y-m-d', strtotime($post['published_at'] ?? $post['created_at']))) ?>"><?= e(format_date($post['published_at'] ?? $post['created_at'])) ?></time>
        <span>· <?= reading_time($post['body']) ?> min read</span>
      </p>
      <h1><?= e($post['title']) ?></h1>
      <?php
        // Skip the summary when it simply repeats the article's opening paragraph (common for migrated posts)
        $opening = mb_substr(trim(html_entity_decode(strip_tags((string) $post['body']), ENT_QUOTES | ENT_HTML5, 'UTF-8')), 0, 400);
        $showLead = $post['excerpt'] && !str_contains($opening, mb_substr(rtrim((string) $post['excerpt'], '…'), 0, 60));
      ?>
      <?php if ($showLead): ?><p class="lead"><?= e($post['excerpt']) ?></p><?php endif ?>
      <p class="byline">By <?= e($post['author'] ?: 'The Northnet Team') ?></p>
    </div>
  </header>

  <?php if ($img = image_url($post['featured_image'])): ?>
    <figure class="container article-hero">
      <img src="<?= e($img) ?>" alt="<?= e($post['image_alt'] ?: '') ?>" width="1200" height="630" fetchpriority="high">
    </figure>
  <?php endif ?>

  <div class="container narrow">
    <div class="prose article-body">
      <?= $post['body'] /* Trusted: authored by admins / sanitized on import */ ?>
    </div>

    <aside class="article-cta" aria-labelledby="article-cta-title">
      <h2 id="article-cta-title">Want help applying this to your organization?</h2>
      <p>A short conversation with a Northnet modernization expert can help you see what matters most and where to focus next.</p>
      <a class="btn btn-primary" href="/contact"><?= e(config('company.primary_cta')) ?></a>
    </aside>
  </div>
</article>

<?php if ($related): ?>
<section class="section" aria-labelledby="related-title">
  <div class="container">
    <div class="section-head split">
      <h2 id="related-title">Keep reading</h2>
      <a class="link-arrow" href="/insights">All insights <?= icon('arrow', 18) ?></a>
    </div>
    <div class="post-grid"><?php foreach ($related as $p) partial('post-card', ['post' => $p]) ?></div>
  </div>
</section>
<?php endif ?>

<section class="section newsletter-band" aria-labelledby="nl-title">
  <div class="container narrow center">
    <h2 id="nl-title">Get new insights by email</h2>
    <?php partial('newsletter-form') ?>
  </div>
</section>
