<?php
/** @var array $page @var string $content */
$page += ['title' => 'Northnet', 'description' => '', 'canonical' => request_path(), 'schema' => [], 'noindex' => false, 'og_image' => null, 'og_type' => 'website', 'body_class' => ''];
$canonical = url($page['canonical']);
$ogImage = url($page['og_image'] ?: '/assets/img/og-default.png');
$ga = config('analytics.ga4');
$noindex = $page['noindex'] || config('app.env') !== 'production';
?><!doctype html>
<html lang="en-CA">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page['title']) ?></title>
<?php if ($page['description']): ?><meta name="description" content="<?= e($page['description']) ?>"><?php endif ?>
<link rel="canonical" href="<?= e($canonical) ?>">
<?php if ($noindex): ?><meta name="robots" content="noindex, follow"><?php else: ?><meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1"><?php endif ?>
<?php if (!empty($page['prev'])): ?><link rel="prev" href="<?= e(url('/insights?page=' . $page['prev'])) ?>"><?php endif ?>
<?php if (!empty($page['next'])): ?><link rel="next" href="<?= e(url('/insights?page=' . $page['next'])) ?>"><?php endif ?>

<meta property="og:site_name" content="Northnet">
<meta property="og:locale" content="en_CA">
<meta property="og:type" content="<?= e($page['og_type']) ?>">
<meta property="og:title" content="<?= e($page['title']) ?>">
<?php if ($page['description']): ?><meta property="og:description" content="<?= e($page['description']) ?>"><?php endif ?>
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta name="twitter:card" content="summary_large_image">

<link rel="icon" href="/assets/img/favicon-32.png" sizes="32x32" type="image/png">
<link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.png">
<meta name="theme-color" content="#172B50">
<link rel="alternate" type="application/rss+xml" title="Northnet Insights" href="/insights/feed.xml">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display+SC:wght@400&display=swap">
<link rel="stylesheet" href="<?= asset('css/site.css') ?>">

<?= json_ld(Schema::graph([Schema::organization(), Schema::website(), ...$page['schema']])) ?>

<?php if ($ga): ?>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('consent', 'default', {analytics_storage: 'denied', ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied'});
  try { if (localStorage.getItem('nn_consent') === 'granted') gtag('consent', 'update', {analytics_storage: 'granted'}); } catch (e) {}
  gtag('js', new Date());
  gtag('config', '<?= e($ga) ?>');
</script>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($ga) ?>"></script>
<?php endif ?>
</head>
<body class="<?= e($page['body_class']) ?>">
<a class="skip-link" href="#main">Skip to main content</a>
<?php partial('header') ?>
<main id="main" tabindex="-1">
<?php if (!empty($page['breadcrumbs'])) partial('breadcrumbs', ['crumbs' => $page['breadcrumbs']]) ?>
<?= $content ?>
</main>
<?php partial('footer') ?>
<?php if ($ga) partial('consent') ?>
<script src="<?= asset('js/site.js') ?>" defer></script>
</body>
</html>
