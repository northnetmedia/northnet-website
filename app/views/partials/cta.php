<?php
$title = $title ?? 'Not sure what needs to change first? That\'s where we start.';
$text = $text ?? 'Speak with a Northnet modernization expert about your goals, challenges and opportunities. We\'ll help you understand what matters most and where to focus next.';
?>
<section class="cta-band" aria-labelledby="cta-title">
  <div class="container cta-inner">
    <div>
      <h2 id="cta-title"><?= e($title) ?></h2>
      <p><?= e($text) ?></p>
    </div>
    <div class="cta-actions">
      <a class="btn btn-primary btn-lg" href="/contact<?= isset($interest) ? '?interest=' . e($interest) : '' ?>"><?= e(config('company.primary_cta')) ?></a>
      <p class="cta-alt">Or call <a href="<?= e(phone_link()) ?>"><?= e(config('company.phone')) ?></a></p>
    </div>
  </div>
</section>
