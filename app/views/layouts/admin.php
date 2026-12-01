<?php /** @var string $content @var ?array $user @var ?array $flash */
$newCount = (int) DB::value("SELECT COUNT(*) FROM submissions WHERE status = 'new'");
$links = [
    '/admin' => 'Dashboard',
    '/admin/submissions' => 'Submissions',
    '/admin/insights' => 'Insights',
    '/admin/work' => 'Case studies',
    '/admin/testimonials' => 'Testimonials',
    '/admin/subscribers' => 'Subscribers',
    '/admin/redirects' => 'Redirects',
    '/admin/users' => 'Users',
];
$current = request_path();
?><!doctype html>
<html lang="en-CA">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<meta name="csrf-token" content="<?= e(Auth::csrfToken()) ?>">
<title>Northnet Admin</title>
<link rel="icon" href="/assets/img/favicon-32.png" type="image/png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>
<body class="admin">
<div class="admin-shell">
  <aside class="admin-side">
    <a class="admin-brand" href="/admin"><img src="/assets/img/logo-light.png" alt="Northnet" width="140" height="30"><span>Admin</span></a>
    <nav aria-label="Admin">
      <ul>
        <?php foreach ($links as $url => $label):
            $active = $url === '/admin' ? $current === '/admin' : str_starts_with($current, $url); ?>
          <li><a href="<?= e($url) ?>"<?= $active ? ' aria-current="page"' : '' ?>><?= e($label) ?><?php if ($url === '/admin/submissions' && $newCount): ?><span class="badge"><?= $newCount ?></span><?php endif ?></a></li>
        <?php endforeach ?>
      </ul>
    </nav>
    <div class="admin-side-foot">
      <a href="/" target="_blank" rel="noopener">View website ↗</a>
      <form action="/admin/logout" method="post">
        <input type="hidden" name="_csrf" value="<?= e(Auth::csrfToken()) ?>">
        <button type="submit" class="linkish">Sign out <?= e($user['name'] ?? '') ?></button>
      </form>
    </div>
  </aside>
  <main class="admin-main">
    <?php if ($flash): ?><div class="flash flash-<?= e($flash['type']) ?>" role="status"><?= e($flash['msg']) ?></div><?php endif ?>
    <?= $content ?>
  </main>
</div>
<script src="<?= asset('js/admin.js') ?>" defer></script>
</body>
</html>
