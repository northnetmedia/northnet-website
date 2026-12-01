<?php $formUrl = config('company.support_form_url'); ?>
<section class="page-hero compact">
  <div class="container narrow">
    <p class="eyebrow">Client support</p>
    <h1>Support &amp; update requests</h1>
    <p class="lead">For existing Northnet clients: request a website update, report a problem, or ask for help with hosting or email. The form sends your request straight to our team’s task list.</p>
  </div>
</section>

<section class="section support-section">
  <div class="container support-layout">
    <div class="support-form card" id="request">
      <h2 class="small-title">Submit a request</h2>
      <p class="form-fallback top">Form not showing? <a href="<?= e($formUrl) ?>" target="_blank" rel="noopener">Open it in a new tab<span class="visually-hidden"> (opens in a new tab)</span></a> or email <a href="mailto:<?= e(config('company.email')) ?>?subject=Support%20request"><?= e(config('company.email')) ?></a>.</p>
      <iframe class="clickup-embed clickup-dynamic-height" src="<?= e($formUrl) ?>" title="Northnet support and update request form" width="100%" height="1100"></iframe>
      <noscript><p>Can't see the form? <a href="<?= e($formUrl) ?>" target="_blank" rel="noopener">Open the support request form in a new tab</a>.</p></noscript>
    </div>

    <aside class="support-aside">
      <div class="card">
        <h2 class="small-title">Response times</h2>
        <p>Requests are typically handled within 24 hours of submission during business hours, Monday to Friday, 9:00 am to 5:00 pm.</p>
        <p class="muted">If you mention a deadline, we’ll tell you whether it’s achievable. A requested date isn’t confirmed until we reply. Larger changes may need a quote first.</p>
      </div>
      <div class="card">
        <h2 class="small-title">Include if you can</h2>
        <ul class="check-list compact">
          <li><?= icon('check', 16) ?>Your organization and website address</li>
          <li><?= icon('check', 16) ?>The page, service or email account affected</li>
          <li><?= icon('check', 16) ?>What you’d like changed, or what you expected and what happened instead</li>
          <li><?= icon('check', 16) ?>Screenshots, files or new content</li>
        </ul>
      </div>
      <div class="card contact-direct">
        <h2 class="small-title">Site down or email not working?</h2>
        <p>Call us during business hours so we can look at it straight away.</p>
        <p><?= icon('phone', 20) ?> <a href="<?= e(phone_link()) ?>"><?= e(config('company.phone')) ?></a></p>
        <p><?= icon('mail', 20) ?> <a href="mailto:<?= e(config('company.email')) ?>?subject=Support%20request"><?= e(config('company.email')) ?></a></p>
      </div>
      <div class="card subtle">
        <p><strong>Not a client yet?</strong> <a href="/contact">Speak with a modernization expert</a> about your website, marketing, automation or AI plans.</p>
      </div>
    </aside>
  </div>
</section>
<script async src="https://app-cdn.clickup.com/assets/js/forms-embed/v1.js"></script>
