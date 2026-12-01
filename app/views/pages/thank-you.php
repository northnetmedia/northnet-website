<section class="page-hero">
  <div class="container narrow center">
    <span class="success-mark" aria-hidden="true"><?= icon('check', 36) ?></span>
    <h1>Thank you — we've received your message.</h1>
    <p class="lead">A member of the Northnet team will be in touch to arrange a conversation. If you’d rather talk sooner, call us at <a href="<?= e(phone_link()) ?>"><?= e(config('company.phone')) ?></a>.</p>
    <p><a class="btn btn-secondary" href="/our-process">See how our process works</a></p>
  </div>
</section>
<?php if ($posts): ?>
<section class="section">
  <div class="container">
    <h2 class="small-title">While you wait, a few practical reads</h2>
    <div class="post-grid"><?php foreach ($posts as $post) partial('post-card', ['post' => $post]) ?></div>
  </div>
</section>
<?php endif ?>
<script>if (typeof gtag === 'function') { gtag('event', 'generate_lead', {form_name: 'contact'}); }</script>
