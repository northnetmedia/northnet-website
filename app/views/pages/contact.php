<?php /** @var array $errors @var array $old */
$v = fn(string $k) => e($old[$k] ?? '');
$err = function (string $k) use ($errors): string {
    return isset($errors[$k]) ? '<p class="field-error" id="err-' . $k . '">' . e($errors[$k]) . '</p>' : '';
};
$inv = fn(string $k) => isset($errors[$k]) ? ' aria-invalid="true" aria-describedby="err-' . $k . '"' : '';
$sel = fn(string $k, string $val) => (($old[$k] ?? '') === $val) ? ' selected' : '';
$interests = $old['interests'] ?? [];
?>
<section class="page-hero contact-hero">
  <div class="container narrow">
    <p class="eyebrow">Start a modernization conversation</p>
    <h1>Speak with a modernization expert.</h1>
    <p class="lead">Tell us about your goals, challenges and what you'd like to improve. We'll come back to you with honest perspective on what matters most and where to focus next.</p>
  </div>
</section>

<section class="section contact-section">
  <div class="container contact-grid">
    <form class="form card" action="/contact" method="post" novalidate data-track-form>
      <?php if (isset($errors['form'])): ?><div class="alert is-error" role="alert"><?= e($errors['form']) ?></div><?php endif ?>
      <?php if ($errors && !isset($errors['form'])): ?><div class="alert is-error" role="alert" tabindex="-1" data-focus>Please check the highlighted fields below.</div><?php endif ?>

      <input type="hidden" name="_token" value="<?= e(form_token()) ?>">
      <input type="hidden" name="source_page" value="/contact">
      <input type="hidden" name="referrer" value="" data-referrer>
      <input type="hidden" name="utm" value="" data-utm>
      <div class="hp" aria-hidden="true"><label>Leave this field empty <input type="text" name="company_url" tabindex="-1" autocomplete="off"></label></div>

      <fieldset>
        <legend>About you</legend>
        <div class="field-row">
          <div class="field">
            <label for="name">Your name <span class="req" aria-hidden="true">*</span></label>
            <input id="name" name="name" type="text" required autocomplete="name" value="<?= $v('name') ?>"<?= $inv('name') ?>>
            <?= $err('name') ?>
          </div>
          <div class="field">
            <label for="role_title">Your role</label>
            <input id="role_title" name="role_title" type="text" autocomplete="organization-title" value="<?= $v('role_title') ?>" placeholder="e.g. Owner, General Manager">
          </div>
        </div>
        <div class="field-row">
          <div class="field">
            <label for="email">Email <span class="req" aria-hidden="true">*</span></label>
            <input id="email" name="email" type="email" required autocomplete="email" value="<?= $v('email') ?>"<?= $inv('email') ?>>
            <?= $err('email') ?>
          </div>
          <div class="field">
            <label for="phone">Phone</label>
            <input id="phone" name="phone" type="tel" autocomplete="tel" value="<?= $v('phone') ?>">
          </div>
        </div>
      </fieldset>

      <fieldset>
        <legend>About your organization</legend>
        <div class="field-row">
          <div class="field">
            <label for="organization">Organization <span class="req" aria-hidden="true">*</span></label>
            <input id="organization" name="organization" type="text" required autocomplete="organization" value="<?= $v('organization') ?>"<?= $inv('organization') ?>>
            <?= $err('organization') ?>
          </div>
          <div class="field">
            <label for="website">Website</label>
            <input id="website" name="website" type="text" inputmode="url" autocomplete="url" value="<?= $v('website') ?>" placeholder="yourorganization.ca">
          </div>
        </div>
        <div class="field">
          <label for="org_size">Organization size</label>
          <select id="org_size" name="org_size">
            <option value="">Select…</option>
            <?php foreach (FormController::ORG_SIZES as $k => $label): ?><option value="<?= e($k) ?>"<?= $sel('org_size', $k) ?>><?= e($label) ?></option><?php endforeach ?>
          </select>
        </div>
      </fieldset>

      <fieldset>
        <legend>What would you like help with?</legend>
        <div class="check-grid">
          <?php foreach (FormController::INTERESTS as $k => $label): ?>
            <label class="check"><input type="checkbox" name="interests[]" value="<?= e($k) ?>"<?= in_array($k, $interests, true) ? ' checked' : '' ?>><span><?= e($label) ?></span></label>
          <?php endforeach ?>
        </div>
        <div class="field">
          <label for="message">What would you like to improve? <span class="req" aria-hidden="true">*</span></label>
          <p class="hint" id="message-hint">Your goals, challenges, or what isn't working today. A few sentences is plenty.</p>
          <textarea id="message" name="message" rows="6" required aria-describedby="message-hint<?= isset($errors['message']) ? ' err-message' : '' ?>"<?= isset($errors['message']) ? ' aria-invalid="true"' : '' ?>><?= $v('message') ?></textarea>
          <?= $err('message') ?>
        </div>
        <div class="field-row">
          <div class="field">
            <label for="timeline">Timeline</label>
            <select id="timeline" name="timeline">
              <option value="">Select…</option>
              <?php foreach (FormController::TIMELINES as $k => $label): ?><option value="<?= e($k) ?>"<?= $sel('timeline', $k) ?>><?= e($label) ?></option><?php endforeach ?>
            </select>
          </div>
          <div class="field">
            <label for="investment">Anticipated investment</label>
            <select id="investment" name="investment" aria-describedby="investment-hint">
              <option value="">Select…</option>
              <?php foreach (FormController::INVESTMENT as $k => $label): ?><option value="<?= e($k) ?>"<?= $sel('investment', $k) ?>><?= e($label) ?></option><?php endforeach ?>
            </select>
            <p class="hint" id="investment-hint">Helps us recommend the right starting point.</p>
          </div>
        </div>
      </fieldset>

      <label class="check">
        <input type="checkbox" name="marketing_consent" value="1"<?= !empty($old['marketing_consent']) ? ' checked' : '' ?>>
        <span>Also send me Northnet Insights by email. I can unsubscribe at any time.</span>
      </label>

      <button class="btn btn-primary btn-lg btn-block" type="submit">Start the conversation</button>
      <p class="form-privacy">We use your information only to respond to your enquiry. See our <a href="/privacy">privacy policy</a>.</p>
    </form>

    <aside class="contact-aside">
      <div class="card">
        <h2 class="small-title">What happens next</h2>
        <ol class="next-steps">
          <li><strong>We review your message</strong><span>A member of our team reads every enquiry personally.</span></li>
          <li><strong>We reach out within one business day</strong><span>To learn more and arrange a conversation at a time that suits you.</span></li>
          <li><strong>We recommend a sensible first step</strong><span>Whether that's a focused assessment, a discovery engagement or a defined project.</span></li>
        </ol>
      </div>
      <div class="card contact-direct">
        <h2 class="small-title">Prefer to talk now?</h2>
        <p><?= icon('phone', 20) ?> <a href="<?= e(phone_link()) ?>"><?= e(config('company.phone')) ?></a></p>
        <p><?= icon('mail', 20) ?> <a href="mailto:<?= e(config('company.email')) ?>"><?= e(config('company.email')) ?></a></p>
        <p><?= icon('pin', 20) ?> Brockville, Ontario — serving organizations across Ontario and Canada</p>
      </div>
      <div class="card subtle">
        <p><strong>Existing client needing help?</strong> Visit <a href="/support">client support</a> for the fastest response.</p>
      </div>
    </aside>
  </div>
</section>
