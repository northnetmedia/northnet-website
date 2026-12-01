<?php
$title = $title ?? 'Tell us what you’d like to improve.';
$text = $text ?? 'Send a short description of the situation. We’ll follow up to arrange a conversation, and suggest whether discovery, an assessment or a defined project makes sense.';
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
