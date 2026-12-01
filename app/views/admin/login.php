<main class="login-wrap">
  <form class="login-card" action="/admin/login" method="post">
    <img src="/assets/img/logo.png" alt="Northnet" width="170" height="37">
    <h1>Sign in to admin</h1>
    <?php if ($error): ?><div class="flash flash-error" role="alert"><?= e($error) ?></div><?php endif ?>
    <input type="hidden" name="_csrf" value="<?= e(Auth::csrfToken()) ?>">
    <label for="email">Email</label>
    <input id="email" name="email" type="email" autocomplete="username" required autofocus value="<?= e($_POST['email'] ?? '') ?>">
    <label for="password">Password</label>
    <input id="password" name="password" type="password" autocomplete="current-password" required>
    <button class="btn" type="submit">Sign in</button>
  </form>
</main>
