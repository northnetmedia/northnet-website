<article class="post-card">
  <a class="post-card-media" href="/insights/<?= e($post['slug']) ?>" tabindex="-1" aria-hidden="true">
    <?php if ($img = image_url($post['featured_image'])): ?>
      <img src="<?= e($img) ?>" alt="" loading="lazy" decoding="async" width="640" height="360">
    <?php else: ?>
      <span class="post-card-fallback topic-<?= e($post['topic']) ?>"><?= e(topic_label($post['topic'])) ?></span>
    <?php endif ?>
  </a>
  <div class="post-card-body">
    <p class="meta"><span class="tag"><?= e(topic_label($post['topic'])) ?></span> <time datetime="<?= e(date('Y-m-d', strtotime($post['published_at']))) ?>"><?= e(format_date($post['published_at'], 'M j, Y')) ?></time></p>
    <h3><a href="/insights/<?= e($post['slug']) ?>"><?= e($post['title']) ?></a></h3>
    <p><?= e(excerpt($post['excerpt'] ?: $post['body'], 24)) ?></p>
  </div>
</article>
