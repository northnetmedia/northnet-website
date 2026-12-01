<header class="admin-head"><h1>Users</h1></header>

<section class="panel">
  <table class="table">
    <thead><tr><th>Name</th><th>Email</th><th>Last sign-in</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= e($r['name']) ?></td>
        <td><?= e($r['email']) ?></td>
        <td><small><?= e($r['last_login_at'] ? format_date($r['last_login_at'], 'M j, Y g:i a') : 'Never') ?></small></td>
        <td>
          <?php if ((int) $r['id'] !== (int) $user['id']): ?>
          <form method="post" action="/admin/users/<?= (int) $r['id'] ?>/delete" data-confirm="Remove <?= e($r['name']) ?>'s admin access?">
            <input type="hidden" name="_csrf" value="<?= e(Auth::csrfToken()) ?>">
            <button class="linkish danger" type="submit">Remove</button>
          </form>
          <?php else: ?><small>You</small><?php endif ?>
        </td>
      </tr>
    <?php endforeach ?>
    </tbody>
  </table>
</section>

<form class="panel narrow-form" method="post" autocomplete="off">
  <input type="hidden" name="_csrf" value="<?= e(Auth::csrfToken()) ?>">
  <h2>Add a user or change a password</h2>
  <p class="muted">Enter an existing email to set a new password for that user.</p>
  <label for="u-name">Name</label><input id="u-name" name="name" required>
  <label for="u-email">Email</label><input id="u-email" name="email" type="email" required>
  <label for="u-pass">Password <small>(12+ characters)</small></label><input id="u-pass" name="password" type="password" minlength="12" required autocomplete="new-password">
  <button class="btn" type="submit">Save user</button>
</form>
