<?php $code = $code ?? 404; $page = ($page ?? []) + ['title' => $code === 404 ? 'Page not found | Northnet' : 'Something went wrong | Northnet', 'noindex' => true, 'canonical' => request_path()]; ?>
<section class="page-hero error-page">
  <div class="container narrow center">
    <p class="eyebrow">Error <?= (int) $code ?></p>
    <?php if ($code === 404): ?>
      <h1>We couldn't find that page.</h1>
      <p class="lead">It may have moved when we updated our website. Here are some good places to start:</p>
    <?php else: ?>
      <h1>Something went wrong on our end.</h1>
      <p class="lead">Please try again in a moment, or contact us at <a href="<?= e(phone_link()) ?>"><?= e(config('company.phone')) ?></a>.</p>
    <?php endif ?>
    <ul class="error-links">
      <li><a href="/">Home</a></li>
      <li><a href="/how-we-help">How We Help</a></li>
      <li><a href="/insights">Insights</a></li>
      <li><a href="/support">Client support</a></li>
      <li><a href="/contact">Contact</a></li>
    </ul>
  </div>
</section>
