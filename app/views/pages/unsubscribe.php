<section class="page-hero">
  <div class="container narrow center">
    <?php if ($done): ?>
      <h1>You've been unsubscribed.</h1>
      <p class="lead">You won't receive Northnet Insights emails anymore. Changed your mind? You can subscribe again anytime from the footer.</p>
    <?php else: ?>
      <h1>We couldn't process that link.</h1>
      <p class="lead">Please email <a href="mailto:<?= e(config('company.email')) ?>"><?= e(config('company.email')) ?></a> and we'll unsubscribe you right away.</p>
    <?php endif ?>
  </div>
</section>
