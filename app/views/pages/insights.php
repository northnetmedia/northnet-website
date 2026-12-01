<?php /** @var array $posts @var array $topics @var ?string $topic @var string $q @var int $pageNum @var int $pages @var int $total */
$qs = fn(array $extra) => '/insights?' . http_build_query(array_filter(['topic' => $topic, 'q' => $q !== '' ? $q : null] + $extra));
?>
<section class="page-hero">
  <div class="container narrow">
    <p class="eyebrow">Insights</p>
    <h1><?= $topic ? e(topic_label($topic)) : 'Practical thinking for business leaders' ?></h1>
    <p class="lead">Plain-language ideas on modernization, AI adoption, automation, websites, search and digital growth — written for people running organizations, not technologists.</p>
  </div>
</section>

<section class="section insights-list">
  <div class="container">
    <div class="filters">
      <nav aria-label="Insight topics">
        <ul class="topic-pills">
          <li><a href="/insights"<?= !$topic ? ' aria-current="page"' : '' ?>>All</a></li>
          <?php foreach ($topics as $slug => $label): ?>
            <li><a href="/insights?topic=<?= e($slug) ?>"<?= $topic === $slug ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
          <?php endforeach ?>
        </ul>
      </nav>
      <form class="search-form" action="/insights" method="get" role="search">
        <?php if ($topic): ?><input type="hidden" name="topic" value="<?= e($topic) ?>"><?php endif ?>
        <label class="visually-hidden" for="insight-search">Search insights</label>
        <input id="insight-search" type="search" name="q" value="<?= e($q) ?>" placeholder="Search insights">
        <button class="btn btn-secondary btn-sm" type="submit">Search</button>
      </form>
    </div>

    <?php if ($q !== ''): ?><p class="results-note"><?= $total ?> result<?= $total === 1 ? '' : 's' ?> for “<?= e($q) ?>”. <a href="<?= e($topic ? '/insights?topic=' . $topic : '/insights') ?>">Clear search</a></p><?php endif ?>

    <?php if ($posts): ?>
      <div class="post-grid">
        <?php foreach ($posts as $post) partial('post-card', ['post' => $post]) ?>
      </div>
    <?php else: ?>
      <p class="note">No insights found. <a href="/insights">See all insights</a>.</p>
    <?php endif ?>

    <?php if ($pages > 1): ?>
      <nav class="pagination" aria-label="Pagination">
        <?php if ($pageNum > 1): ?><a href="<?= e($qs(['page' => $pageNum - 1 > 1 ? $pageNum - 1 : null])) ?>" rel="prev">← Newer</a><?php endif ?>
        <span>Page <?= $pageNum ?> of <?= $pages ?></span>
        <?php if ($pageNum < $pages): ?><a href="<?= e($qs(['page' => $pageNum + 1])) ?>" rel="next">Older →</a><?php endif ?>
      </nav>
    <?php endif ?>
  </div>
</section>

<section class="section newsletter-band" aria-labelledby="nl-title">
  <div class="container narrow center">
    <h2 id="nl-title">Get new insights by email</h2>
    <p>Occasional, practical and never spammy.</p>
    <?php partial('newsletter-form') ?>
  </div>
</section>
