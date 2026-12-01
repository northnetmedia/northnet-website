<?php
/** @var Router $router */

require_once APP_PATH . '/controllers/PublicController.php';
require_once APP_PATH . '/controllers/FormController.php';
require_once APP_PATH . '/controllers/SeoController.php';
require_once APP_PATH . '/controllers/AdminController.php';

// --- Public pages --------------------------------------------------------------
$router->get('/', [PublicController::class, 'home']);
$router->get('/how-we-help', [PublicController::class, 'howWeHelp']);
$router->get('/our-process', [PublicController::class, 'process']);
foreach (array_keys(require APP_PATH . '/data/services.php') as $slug) {
    $router->get('/' . $slug, fn() => PublicController::service($slug));
}
$router->get('/about', [PublicController::class, 'about']);
$router->get('/work', [PublicController::class, 'work']);
$router->get('/work/{slug}', [PublicController::class, 'caseStudy']);
$router->get('/insights', [PublicController::class, 'insights']);
$router->get('/insights/feed.xml', [SeoController::class, 'feed']);
$router->get('/insights/{slug}', [PublicController::class, 'insight']);
$router->get('/contact', [FormController::class, 'contactForm']);
$router->post('/contact', [FormController::class, 'contactSubmit']);
$router->get('/thank-you', [PublicController::class, 'thankYou']);
$router->post('/subscribe', [FormController::class, 'subscribe']);
$router->get('/unsubscribe', [FormController::class, 'unsubscribe']);
$router->get('/support', [PublicController::class, 'support']);
$router->get('/privacy', fn() => PublicController::legal('privacy'));
$router->get('/terms', fn() => PublicController::legal('terms'));
$router->get('/accessibility', fn() => PublicController::legal('accessibility'));

// --- Machine-readable ----------------------------------------------------------
$router->get('/sitemap.xml', [SeoController::class, 'sitemap']);
$router->get('/robots.txt', [SeoController::class, 'robots']);
$router->get('/llms.txt', [SeoController::class, 'llms']);

// --- Admin ---------------------------------------------------------------------
$router->get('/admin/login', [AdminController::class, 'loginForm']);
$router->post('/admin/login', [AdminController::class, 'login']);
$router->post('/admin/logout', [AdminController::class, 'logout']);
$router->get('/admin', [AdminController::class, 'dashboard']);

$router->get('/admin/submissions', [AdminController::class, 'submissions']);
$router->get('/admin/submissions/export', [AdminController::class, 'exportSubmissions']);
$router->get('/admin/submissions/{id}', [AdminController::class, 'submission']);
$router->post('/admin/submissions/{id}', [AdminController::class, 'updateSubmission']);

$router->get('/admin/subscribers', [AdminController::class, 'subscribers']);
$router->get('/admin/subscribers/export', [AdminController::class, 'exportSubscribers']);

// Generic content CRUD: insights, work, testimonials
foreach (['insights', 'work', 'testimonials'] as $type) {
    $router->get("/admin/$type", fn() => AdminController::contentList($type));
    $router->get("/admin/$type/new", fn() => AdminController::contentForm($type, null));
    $router->post("/admin/$type/new", fn() => AdminController::contentSave($type, null));
    $router->get("/admin/$type/{id}", fn($id) => AdminController::contentForm($type, (int) $id));
    $router->post("/admin/$type/{id}", fn($id) => AdminController::contentSave($type, (int) $id));
    $router->post("/admin/$type/{id}/delete", fn($id) => AdminController::contentDelete($type, (int) $id));
}

$router->get('/admin/redirects', [AdminController::class, 'redirects']);
$router->post('/admin/redirects', [AdminController::class, 'saveRedirect']);
$router->post('/admin/redirects/{id}/delete', [AdminController::class, 'deleteRedirect']);

$router->get('/admin/users', [AdminController::class, 'users']);
$router->post('/admin/users', [AdminController::class, 'saveUser']);
$router->post('/admin/users/{id}/delete', [AdminController::class, 'deleteUser']);

$router->post('/admin/upload', [AdminController::class, 'upload']);
