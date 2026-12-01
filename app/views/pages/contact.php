<?php /** @var array $errors @var array $old */
$v = fn(string $k) => e($old[$k] ?? '');
$err = function (string $k) use ($errors): string {
    return isset($errors[$k]) ? '<p class="field-error" id="err-' . $k . '">' . e($errors[$k]) . '</p>' : '';
};
$inv = fn(string $k) => isset($errors[$k]) ? ' aria-invalid="true" aria-describedby="err-' . $k . '"' : '';
$sel = fn(string $k, string $val) => (($old[$k] ?? '') === $val) ? ' selected' : '';
$interests = $old['interests'] ?? [];
// Keep the optional section open if the visitor already filled anything in it (e.g. after a validation error)
$optionalOpen = array_filter(array_intersect_key($old, array_flip(['role_title', 'phone', 'website', 'org_size', 'timeline', 'investment'])));
?>
<section class="page-hero compact contact-hero">
  <div class="container narrow">
    <p class="eyebrow">Contact</p>
    <h1>Speak with a modernization expert</h1>
    <p class="lead">Tell us briefly what you’d like to improve. Sending this form doesn’t commit you to anything: we’ll reply to arrange a conversation at a time that suits you.</p>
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

      <p class="form-intro">Fields marked <span class="req" aria-hidden="true">*</span><span class="visually-hidden">with an asterisk</span> are required. Everything else is optional.</p>

      <div class="field-row">
        <div class="field">
          <label for="name">Your name <span class="req" aria-hidden="true">*</span></label>
          <input id="name" name="name" type="text" required autocomplete="name" value="<?= $v('name') ?>"<?= $inv('name') ?>>
          <?= $err('name') ?>
        </div>
        <div class="field">
          <label for="email">Email <span class="req" aria-hidden="true">*</span></label>
          <input id="email" name="email" type="email" required autocomplete="email" value="<?= $v('email') ?>"<?= $inv('email') ?>>
          <?= $err('email') ?>
        </div>
      </div>
      <div class="field">
        <label for="organization">Organization <span class="req" aria-hidden="true">*</span></label>
        <input id="organization" name="organization" type="text" required autocomplete="organization" value="<?= $v('organization') ?>"<?= $inv('organization') ?>>
        <?= $err('organization') ?>
      </div>
      <div class="field">
        <label for="message">What would you like to improve? <span class="req" aria-hidden="true">*</span></label>
        <p class="hint" id="message-hint">A few sentences is plenty: what isn’t working, or what you’re planning.</p>
        <textarea id="message" name="message" rows="5" required aria-describedby="message-hint<?= isset($errors['message']) ? ' err-message' : '' ?>"<?= isset($errors['message']) ? ' aria-invalid="true"' : '' ?>><?= $v('message') ?></textarea>
        <?= $err('message') ?>
      </div>

      <fieldset class="optional-set">
        <legend>What is it mainly about? <span class="opt">(optional)</span></legend>
        <div class="check-grid">
          <?php foreach (FormController::INTERESTS as $k => $label): ?>
            <label class="check"><input type="checkbox" name="interests[]" value="<?= e($k) ?>"<?= in_array($k, $interests, true) ? ' checked' : '' ?>><span><?= e($label) ?></span></label>
          <?php endforeach ?>
        </div>
      </fieldset>

      <details class="optional-details"<?= $optionalOpen ? ' open' : '' ?>>
        <summary>Add more details <span class="opt">(optional)</span></summary>
        <div class="optional-body">
          <div class="field-row">
            <div class="field">
              <label for="role_title">Your role</label>
              <input id="role_title" name="role_title" type="text" autocomplete="organization-title" value="<?= $v('role_title') ?>">
            </div>
            <div class="field">
              <label for="phone">Phone</label>
              <input id="phone" name="phone" type="tel" autocomplete="tel" value="<?= $v('phone') ?>">
            </div>
          </div>
          <div class="field-row">
            <div class="field">
              <label for="website">Website</label>
              <input id="website" name="website" type="text" inputmode="url" autocomplete="url" value="<?= $v('website') ?>" placeholder="yourorganization.ca">
            </div>
            <div class="field">
              <label for="org_size">Organization size</label>
              <select id="org_size" name="org_size">
                <option value="">Select…</option>
                <?php foreach (FormController::ORG_SIZES as $k => $label): ?><option value="<?= e($k) ?>"<?= $sel('org_size', $k) ?>><?= e($label) ?></option><?php endforeach ?>
              </select>
            </div>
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
              <label for="investment">Budget range, if known</label>
              <select id="investment" name="investment">
                <option value="">Select…</option>
                <?php foreach (FormController::INVESTMENT as $k => $label): ?><option value="<?= e($k) ?>"<?= $sel('investment', $k) ?>><?= e($label) ?></option><?php endforeach ?>
              </select>
            </div>
          </div>
        </div>
      </details>

      <label class="check consent-check">
        <input type="checkbox" name="marketing_consent" value="1"<?= !empty($old['marketing_consent']) ? ' checked' : '' ?>>
        <span>Also send me Northnet Insights by email. I can unsubscribe at any time. <span class="opt">(optional, separate from your enquiry)</span></span>
      </label>

      <button class="btn btn-primary btn-lg btn-block" type="submit">Send enquiry</button>
      <p class="form-privacy">We use your information only to respond to your enquiry. See our <a href="/privacy">privacy policy</a>.</p>
    </form>

    <aside class="contact-aside">
      <div class="card">
        <h2 class="small-title">What happens next</h2>
        <ol class="next-steps">
          <li><strong>We read your message</strong><span>A member of our team reviews every enquiry.</span></li>
          <li><strong>We get in touch to arrange a conversation</strong><span>By email, or by phone if you include a number.</span></li>
          <li><strong>We suggest a first step</strong><span>Discovery, a focused assessment, or scoping a defined project, depending on what you need.</span></li>
        </ol>
      </div>
      <div class="card contact-direct">
        <h2 class="small-title">Prefer to call or email?</h2>
        <p><?= icon('phone', 20) ?> <a href="<?= e(phone_link()) ?>"><?= e(config('company.phone')) ?></a></p>
        <p><?= icon('mail', 20) ?> <a href="mailto:<?= e(config('company.email')) ?>"><?= e(config('company.email')) ?></a></p>
        <p><?= icon('pin', 20) ?> Brockville, Ontario, working with organizations across Ontario and Canada</p>
      </div>
      <div class="card subtle">
        <p><strong>Existing client?</strong> Use <a href="/support">client support</a> for update requests and technical issues.</p>
      </div>
    </aside>
  </div>
</section>
