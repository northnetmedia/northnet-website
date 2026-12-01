<?php $status = $_GET['subscribed'] ?? null; ?>
<?php if ($status === '1'): ?>
  <p class="form-note is-success" role="status">Thanks — you're subscribed to Northnet Insights.</p>
<?php elseif ($status === '0'): ?>
  <p class="form-note is-error" role="alert">We couldn't subscribe you. Please check your email address and the consent box, then try again.</p>
<?php endif ?>
<form class="newsletter-form" action="/subscribe" method="post">
  <input type="hidden" name="_token" value="<?= e(form_token()) ?>">
  <input type="hidden" name="source_page" value="<?= e(request_path()) ?>">
  <div class="hp" aria-hidden="true"><label>Leave blank <input type="text" name="company_url" tabindex="-1" autocomplete="off"></label></div>
  <label class="visually-hidden" for="nl-email-<?= $u = substr(md5((string) mt_rand()), 0, 6) ?>">Email address</label>
  <div class="newsletter-row">
    <input id="nl-email-<?= $u ?>" type="email" name="email" required autocomplete="email" placeholder="you@organization.ca">
    <button class="btn btn-primary" type="submit">Subscribe</button>
  </div>
  <label class="check small">
    <input type="checkbox" name="consent" value="1" required>
    <span>I agree to receive Northnet Insights by email. Unsubscribe anytime.</span>
  </label>
</form>
