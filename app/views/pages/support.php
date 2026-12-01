<?php $formUrl = config('company.support_form_url'); ?>
<section class="page-hero">
  <div class="container narrow">
    <p class="eyebrow">Client support</p>
    <h1>Support &amp; update requests</h1>
    <p class="lead">Existing Northnet clients can request website updates, report an issue or ask for help with hosting and email here. Your request goes straight into our team's workflow so nothing gets lost.</p>
  </div>
</section>

<section class="section support-section">
  <div class="container support-layout">
    <div class="support-form card" id="request">
      <h2 class="small-title">Submit a request</h2>
      <iframe class="clickup-embed clickup-dynamic-height" src="<?= e($formUrl) ?>" title="Northnet support and update request form" width="100%" height="1100"></iframe>
      <noscript><p>Can't see the form? <a href="<?= e($formUrl) ?>" target="_blank" rel="noopener">Open the support request form in a new tab</a>.</p></noscript>
      <p class="form-fallback">Form not loading? <a href="<?= e($formUrl) ?>" target="_blank" rel="noopener">Open it in a new tab</a> or email <a href="mailto:<?= e(config('company.email')) ?>?subject=Support%20request"><?= e(config('company.email')) ?></a>.</p>
    </div>

    <aside class="support-aside">
      <div class="card">
        <h2 class="small-title">Help us help you faster</h2>
        <ul class="check-list compact">
          <li><?= icon('check', 16) ?>Your organization and website address</li>
          <li><?= icon('check', 16) ?>The page, service or email account affected</li>
          <li><?= icon('check', 16) ?>What you'd like changed, or what you expected vs. what happened</li>
          <li><?= icon('check', 16) ?>Screenshots, files or new content to add</li>
          <li><?= icon('check', 16) ?>Any deadline we should know about</li>
        </ul>
      </div>
      <div class="card contact-direct">
        <h2 class="small-title">Urgent issue?</h2>
        <p>If your website is down or email isn't working, call us so we can respond right away.</p>
        <p><?= icon('phone', 20) ?> <a href="<?= e(phone_link()) ?>"><?= e(config('company.phone')) ?></a></p>
        <p><?= icon('mail', 20) ?> <a href="mailto:<?= e(config('company.email')) ?>?subject=Support%20request"><?= e(config('company.email')) ?></a></p>
      </div>
      <div class="card subtle">
        <p><strong>Not a client yet?</strong> <a href="/contact">Speak with a modernization expert</a> about your website, marketing, automation or AI goals.</p>
      </div>
    </aside>
  </div>
</section>

<?php partial('cta', ['title' => 'Looking for more than support?', 'text' => 'Ask us about a Quarterly Growth Review or ongoing advisory to keep improving your digital presence.']) ?>
<script async src="https://app-cdn.clickup.com/assets/js/forms-embed/v1.js"></script>
