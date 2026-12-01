<?php
$interests = array_map(fn($i) => FormController::INTERESTS[$i] ?? $i, array_filter(explode(',', (string) $s['interests'])));
$fields = [
    'Email' => '<a href="mailto:' . e($s['email']) . '">' . e($s['email']) . '</a>',
    'Phone' => $s['phone'] ? '<a href="tel:' . e(preg_replace('/[^0-9+]/', '', $s['phone'])) . '">' . e($s['phone']) . '</a>' : '',
    'Organization' => e($s['organization']),
    'Role' => e($s['role_title']),
    'Website' => $s['website'] ? '<a href="' . e($s['website']) . '" target="_blank" rel="noopener noreferrer">' . e($s['website']) . '</a>' : '',
    'Organization size' => e(FormController::ORG_SIZES[$s['org_size']] ?? ''),
    'Interested in' => e(implode(', ', $interests)),
    'Timeline' => e(FormController::TIMELINES[$s['timeline']] ?? ''),
    'Investment range' => e(FormController::INVESTMENT[$s['investment']] ?? ''),
    'Newsletter consent' => $s['marketing_consent'] ? 'Yes' : 'No',
];
?>
<header class="admin-head">
  <div>
    <p class="crumb"><a href="/admin/submissions">← Submissions</a></p>
    <h1><?= e($s['name']) ?></h1>
    <p class="muted">Received <?= e(format_date($s['created_at'], 'l, F j, Y \a\t g:i a')) ?><?= $s['email_sent'] ? ' · Team notified by email' : ' · <strong>Email notification not sent</strong>' ?></p>
  </div>
  <a class="btn" href="mailto:<?= e($s['email']) ?>?subject=<?= rawurlencode('Re: your enquiry to Northnet') ?>">Reply by email</a>
</header>

<div class="grid-2">
  <section class="panel">
    <h2>What they want to improve</h2>
    <p class="message"><?= nl2br(e($s['message'])) ?></p>
    <dl class="details">
      <?php foreach ($fields as $k => $v): if ($v === '') continue; ?>
        <div><dt><?= e($k) ?></dt><dd><?= $v ?></dd></div>
      <?php endforeach ?>
    </dl>
  </section>

  <div>
    <form class="panel" method="post">
      <input type="hidden" name="_csrf" value="<?= e(Auth::csrfToken()) ?>">
      <h2>Follow-up</h2>
      <label for="status">Status</label>
      <select id="status" name="status">
        <?php foreach (AdminController::STATUSES as $k => $label): ?><option value="<?= e($k) ?>"<?= $s['status'] === $k ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach ?>
      </select>
      <label for="notes">Internal notes</label>
      <textarea id="notes" name="notes" rows="8"><?= e($s['notes']) ?></textarea>
      <button class="btn" type="submit">Save</button>
    </form>
    <section class="panel">
      <h2>Source</h2>
      <dl class="details small">
        <div><dt>Form page</dt><dd><?= e($s['source_page']) ?></dd></div>
        <div><dt>Referrer / landing</dt><dd><?= e($s['referrer'] ?: '—') ?></dd></div>
        <div><dt>Campaign (UTM)</dt><dd><?= e($s['utm'] ?: '—') ?></dd></div>
        <div><dt>IP address</dt><dd><?= e($s['ip_address']) ?></dd></div>
      </dl>
    </section>
  </div>
</div>
