<?php
declare(strict_types=1);

final class AdminController
{
    /** Content type definitions drive the generic list + edit screens. */
    private static function types(): array
    {
        $topics = Config::get('topics');
        $status = ['type' => 'select', 'label' => 'Status', 'options' => ['draft' => 'Draft', 'published' => 'Published']];
        return [
            'insights' => [
                'table' => 'posts', 'label' => 'Insights', 'singular' => 'insight', 'title_field' => 'title',
                'public' => fn($r) => '/insights/' . $r['slug'],
                'order' => 'COALESCE(published_at, created_at) DESC',
                'columns' => ['title' => 'Title', 'topic' => 'Topic', 'status' => 'Status', 'published_at' => 'Published'],
                'search' => ['title', 'body'],
                'fields' => [
                    'title' => ['type' => 'text', 'label' => 'Title', 'required' => true],
                    'slug' => ['type' => 'slug', 'label' => 'URL slug', 'hint' => 'Lowercase words separated by hyphens. Leave blank to generate from the title. Changing it on a published article breaks existing links — add a redirect.'],
                    'topic' => ['type' => 'select', 'label' => 'Topic', 'options' => $topics],
                    'author' => ['type' => 'text', 'label' => 'Author', 'hint' => 'Leave blank for “The Northnet Team”.'],
                    'excerpt' => ['type' => 'textarea', 'label' => 'Summary', 'rows' => 3, 'hint' => 'One or two sentences shown on cards and under the title.'],
                    'body' => ['type' => 'richtext', 'label' => 'Article'],
                    'featured_image' => ['type' => 'image', 'label' => 'Featured image'],
                    'image_alt' => ['type' => 'text', 'label' => 'Image description (alt text)', 'hint' => 'Describe the image for people using screen readers.'],
                    'meta_title' => ['type' => 'text', 'label' => 'SEO title', 'hint' => 'Optional. Defaults to the title. ~60 characters.'],
                    'meta_description' => ['type' => 'textarea', 'label' => 'SEO description', 'rows' => 2, 'hint' => 'Optional. ~155 characters. Defaults to the summary.'],
                    'status' => $status,
                    'published_at' => ['type' => 'datetime', 'label' => 'Publish date', 'hint' => 'Future dates schedule the article.'],
                ],
            ],
            'work' => [
                'table' => 'case_studies', 'label' => 'Case studies', 'singular' => 'case study', 'title_field' => 'client_name',
                'public' => fn($r) => '/work/' . $r['slug'],
                'order' => 'sort_order, id',
                'columns' => ['client_name' => 'Client', 'title' => 'Headline', 'status' => 'Status', 'sort_order' => 'Order'],
                'search' => ['client_name', 'title'],
                'fields' => [
                    'client_name' => ['type' => 'text', 'label' => 'Client name', 'required' => true],
                    'title' => ['type' => 'text', 'label' => 'Headline', 'required' => true, 'hint' => 'Lead with the business outcome, e.g. “Giving a regional construction leader…”.'],
                    'slug' => ['type' => 'slug', 'label' => 'URL slug'],
                    'sector' => ['type' => 'text', 'label' => 'Sector'],
                    'services' => ['type' => 'text', 'label' => 'Services provided', 'hint' => 'Comma separated.'],
                    'summary' => ['type' => 'textarea', 'label' => 'Summary', 'rows' => 3],
                    'context' => ['type' => 'textarea', 'label' => 'Client context', 'rows' => 4],
                    'challenge' => ['type' => 'textarea', 'label' => 'Business challenge', 'rows' => 4],
                    'approach' => ['type' => 'textarea', 'label' => 'Northnet\'s strategic approach', 'rows' => 4],
                    'solutions' => ['type' => 'textarea', 'label' => 'Solutions implemented', 'rows' => 4],
                    'results' => ['type' => 'textarea', 'label' => 'Business value created', 'rows' => 4, 'hint' => 'Only verified outcomes.'],
                    'relationship' => ['type' => 'textarea', 'label' => 'Ongoing relationship', 'rows' => 3],
                    'quote' => ['type' => 'textarea', 'label' => 'Client quote', 'rows' => 3],
                    'quote_author' => ['type' => 'text', 'label' => 'Quote attribution', 'hint' => 'Name, title, organization'],
                    'featured_image' => ['type' => 'image', 'label' => 'Featured image'],
                    'website_url' => ['type' => 'text', 'label' => 'Client website URL'],
                    'meta_description' => ['type' => 'textarea', 'label' => 'SEO description', 'rows' => 2],
                    'status' => $status,
                    'sort_order' => ['type' => 'number', 'label' => 'Sort order', 'hint' => 'Lower numbers appear first.'],
                ],
            ],
            'testimonials' => [
                'table' => 'testimonials', 'label' => 'Testimonials', 'singular' => 'testimonial', 'title_field' => 'organization',
                'public' => null,
                'order' => 'featured DESC, sort_order, id',
                'columns' => ['organization' => 'Organization', 'author' => 'Person', 'featured' => 'Featured', 'status' => 'Status'],
                'search' => ['organization', 'author', 'quote'],
                'fields' => [
                    'headline' => ['type' => 'text', 'label' => 'Headline'],
                    'quote' => ['type' => 'textarea', 'label' => 'Quote', 'rows' => 6, 'required' => true],
                    'author' => ['type' => 'text', 'label' => 'Person'],
                    'organization' => ['type' => 'text', 'label' => 'Organization', 'required' => true],
                    'sector' => ['type' => 'text', 'label' => 'Sector'],
                    'featured' => ['type' => 'checkbox', 'label' => 'Feature on homepage and service pages'],
                    'status' => $status,
                    'sort_order' => ['type' => 'number', 'label' => 'Sort order'],
                ],
            ],
        ];
    }

    private static function render(string $view, array $data = []): string
    {
        header('X-Robots-Tag: noindex, nofollow');
        header('Cache-Control: no-store');
        return view('admin/' . $view, $data + ['user' => Auth::user(), 'flash' => Auth::takeFlash()], 'layouts/admin');
    }

    // --- Auth ------------------------------------------------------------------

    public static function loginForm(?string $error = null): string
    {
        if (Auth::user()) {
            redirect('/admin');
        }
        header('X-Robots-Tag: noindex, nofollow');
        return view('admin/login', ['error' => $error], 'layouts/admin-bare');
    }

    public static function login(): string
    {
        Auth::checkCsrf();
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $bucket = 'login:' . client_ip();
        if (!RateLimiter::attempt($bucket, 8, 900)) {
            http_response_code(429);
            return self::loginForm('Too many attempts. Please wait 15 minutes and try again.');
        }
        if (!Auth::attempt($email, (string) ($_POST['password'] ?? ''))) {
            http_response_code(422);
            return self::loginForm('That email and password combination didn\'t work.');
        }
        RateLimiter::clear($bucket);
        redirect('/admin');
    }

    public static function logout(): string
    {
        Auth::checkCsrf();
        Auth::logout();
        redirect('/admin/login');
    }

    // --- Dashboard -------------------------------------------------------------

    public static function dashboard(): string
    {
        Auth::require();
        return self::render('dashboard', [
            'counts' => [
                'new' => (int) DB::value("SELECT COUNT(*) FROM submissions WHERE status = 'new'"),
                'month' => (int) DB::value("SELECT COUNT(*) FROM submissions WHERE status <> 'spam' AND created_at >= DATE_FORMAT(NOW(), '%Y-%m-01')"),
                'subscribers' => (int) DB::value('SELECT COUNT(*) FROM subscribers WHERE unsubscribed_at IS NULL'),
                'posts' => (int) DB::value("SELECT COUNT(*) FROM posts WHERE status = 'published'"),
            ],
            'recent' => DB::all("SELECT id, name, organization, email, status, created_at FROM submissions WHERE status <> 'spam' ORDER BY created_at DESC LIMIT 8"),
            'drafts' => DB::all("SELECT id, client_name FROM case_studies WHERE status = 'draft' ORDER BY sort_order"),
        ]);
    }

    // --- Submissions -----------------------------------------------------------

    public const STATUSES = ['new' => 'New', 'contacted' => 'Contacted', 'qualified' => 'Qualified', 'not_a_fit' => 'Not a fit', 'closed' => 'Closed', 'spam' => 'Spam'];

    public static function submissions(): string
    {
        Auth::require();
        [$where, $params] = self::submissionFilter();
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $total = (int) DB::value("SELECT COUNT(*) FROM submissions WHERE $where", $params);
        $rows = DB::all("SELECT * FROM submissions WHERE $where ORDER BY created_at DESC LIMIT 50 OFFSET " . (($page - 1) * 50), $params);
        return self::render('submissions', ['rows' => $rows, 'total' => $total, 'page' => $page, 'pages' => max(1, (int) ceil($total / 50))]);
    }

    private static function submissionFilter(): array
    {
        $where = '1=1';
        $params = [];
        $status = $_GET['status'] ?? '';
        if ($status === '') {
            $where .= " AND status <> 'spam'";
        } elseif (isset(self::STATUSES[$status])) {
            $where .= ' AND status = ?';
            $params[] = $status;
        }
        if (($q = trim((string) ($_GET['q'] ?? ''))) !== '') {
            $where .= ' AND (name LIKE ? OR email LIKE ? OR organization LIKE ? OR message LIKE ?)';
            array_push($params, "%$q%", "%$q%", "%$q%", "%$q%");
        }
        return [$where, $params];
    }

    public static function submission(string $id): string
    {
        Auth::require();
        $row = DB::one('SELECT * FROM submissions WHERE id = ?', [(int) $id]);
        if (!$row) {
            return not_found();
        }
        return self::render('submission', ['s' => $row]);
    }

    public static function updateSubmission(string $id): string
    {
        Auth::require();
        Auth::checkCsrf();
        $status = $_POST['status'] ?? 'new';
        DB::update('submissions', [
            'status' => isset(self::STATUSES[$status]) ? $status : 'new',
            'notes' => mb_substr(trim((string) ($_POST['notes'] ?? '')), 0, 10000),
        ], (int) $id);
        Auth::flash('Submission updated.');
        redirect('/admin/submissions/' . (int) $id);
    }

    public static function exportSubmissions(): string
    {
        Auth::require();
        [$where, $params] = self::submissionFilter();
        $rows = DB::all("SELECT id, created_at, status, name, email, phone, organization, role_title, website, org_size, interests, timeline, investment, message, marketing_consent, source_page, referrer, utm, notes FROM submissions WHERE $where ORDER BY created_at DESC", $params);
        self::csv('northnet-submissions-' . date('Y-m-d') . '.csv', $rows);
    }

    // --- Subscribers -----------------------------------------------------------

    public static function subscribers(): string
    {
        Auth::require();
        $rows = DB::all('SELECT * FROM subscribers ORDER BY created_at DESC LIMIT 500');
        return self::render('subscribers', ['rows' => $rows]);
    }

    public static function exportSubscribers(): string
    {
        Auth::require();
        $rows = DB::all('SELECT email, name, created_at AS subscribed_at, source_page, consent_text FROM subscribers WHERE unsubscribed_at IS NULL ORDER BY created_at');
        self::csv('northnet-subscribers-' . date('Y-m-d') . '.csv', $rows);
    }

    private static function csv(string $filename, array $rows): never
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: no-store');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF"); // BOM so Excel reads UTF-8
        if ($rows) {
            fputcsv($out, array_keys($rows[0]), ',', '"', '\\');
            foreach ($rows as $r) {
                // Neutralize spreadsheet formula injection
                $r = array_map(fn($v) => is_string($v) && preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v, $r);
                fputcsv($out, $r, ',', '"', '\\');
            }
        }
        fclose($out);
        exit;
    }

    // --- Generic content CRUD --------------------------------------------------

    public static function contentList(string $type): string
    {
        Auth::require();
        $t = self::types()[$type];
        $where = '1=1';
        $params = [];
        if (($q = trim((string) ($_GET['q'] ?? ''))) !== '') {
            $where = '(' . implode(' OR ', array_map(fn($c) => "`$c` LIKE ?", $t['search'])) . ')';
            $params = array_fill(0, count($t['search']), "%$q%");
        }
        $rows = DB::all("SELECT * FROM `{$t['table']}` WHERE $where ORDER BY {$t['order']} LIMIT 500", $params);
        return self::render('content-list', ['type' => $type, 't' => $t, 'rows' => $rows]);
    }

    public static function contentForm(string $type, ?int $id, array $errors = [], ?array $row = null): string
    {
        Auth::require();
        $t = self::types()[$type];
        if ($row === null && $id) {
            $row = DB::one("SELECT * FROM `{$t['table']}` WHERE id = ?", [$id]);
            if (!$row) {
                return not_found();
            }
        }
        $row ??= ['status' => 'draft', 'topic' => 'modernization', 'sort_order' => 0, 'featured' => 0];
        return self::render('content-form', ['type' => $type, 't' => $t, 'row' => $row, 'id' => $id, 'errors' => $errors]);
    }

    public static function contentSave(string $type, ?int $id): string
    {
        Auth::require();
        Auth::checkCsrf();
        $t = self::types()[$type];
        $data = [];
        $errors = [];

        foreach ($t['fields'] as $name => $f) {
            $raw = $_POST[$name] ?? null;
            $data[$name] = match ($f['type']) {
                'checkbox' => empty($raw) ? 0 : 1,
                'number' => (int) $raw,
                'datetime' => $raw ? date('Y-m-d H:i:s', strtotime((string) $raw)) : null,
                'select' => isset($f['options'][$raw]) ? $raw : array_key_first($f['options']),
                'richtext' => (string) $raw,
                default => trim((string) $raw),
            };
            if ($f['type'] === 'image') {
                $upload = self::handleUpload($_FILES[$name . '_file'] ?? null, $err);
                if ($err) {
                    $errors[$name] = $err;
                }
                if ($upload) {
                    $data[$name] = $upload;
                }
                if (!empty($_POST[$name . '_remove'])) {
                    $data[$name] = '';
                }
            }
            if (!empty($f['required']) && ($data[$name] === '' || $data[$name] === null)) {
                $errors[$name] = $f['label'] . ' is required.';
            }
            if (is_string($data[$name]) && $data[$name] === '' && in_array($f['type'], ['text', 'textarea', 'image', 'slug'], true) && empty($f['required'])) {
                $data[$name] = null;
            }
        }

        // Slug: generate, normalize and keep unique
        if (array_key_exists('slug', $t['fields'])) {
            $slug = slugify((string) ($data['slug'] ?: $data[$t['title_field'] === 'client_name' ? 'client_name' : 'title']));
            $base = $slug;
            $n = 2;
            while (DB::value("SELECT id FROM `{$t['table']}` WHERE slug = ? AND id <> ?", [$slug, $id ?? 0])) {
                $slug = $base . '-' . $n++;
            }
            $data['slug'] = $slug;
        }
        if ($type === 'insights' && $data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = date('Y-m-d H:i:s');
        }

        if ($errors) {
            http_response_code(422);
            return self::contentForm($type, $id, $errors, $data + ['id' => $id]);
        }

        if ($id) {
            DB::update($t['table'], $data, $id);
        } else {
            $id = DB::insert($t['table'], $data);
        }
        Auth::flash(ucfirst($t['singular']) . ' saved.');
        redirect("/admin/$type/$id");
    }

    public static function contentDelete(string $type, int $id): string
    {
        Auth::require();
        Auth::checkCsrf();
        $t = self::types()[$type];
        DB::query("DELETE FROM `{$t['table']}` WHERE id = ?", [$id]);
        Auth::flash(ucfirst($t['singular']) . ' deleted.');
        redirect("/admin/$type");
    }

    // --- Uploads ---------------------------------------------------------------

    /** Validates and stores an uploaded image; returns its public path or null. */
    private static function handleUpload(?array $file, ?string &$error = null): ?string
    {
        $error = null;
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            $error = 'The upload failed. Please try again (maximum 10 MB).';
            return null;
        }
        if ($file['size'] > 10 * 1024 * 1024) {
            $error = 'Images must be 10 MB or smaller.';
            return null;
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'][$mime] ?? null;
        if (!$ext || !@getimagesize($file['tmp_name'])) {
            $error = 'Please upload a JPG, PNG, WebP or GIF image.';
            return null;
        }
        $dir = 'uploads/' . date('Y/m');
        if (!is_dir(PUBLIC_PATH . '/' . $dir)) {
            mkdir(PUBLIC_PATH . '/' . $dir, 0755, true);
        }
        $name = slugify(pathinfo($file['name'], PATHINFO_FILENAME)) . '-' . bin2hex(random_bytes(3)) . '.' . $ext;
        $dest = PUBLIC_PATH . '/' . $dir . '/' . $name;
        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            $error = 'Could not save the image.';
            return null;
        }
        self::downscale($dest, $mime);
        return $dir . '/' . $name;
    }

    /** Keep large photos web-friendly (max 1920px wide). */
    private static function downscale(string $path, string $mime): void
    {
        if (!function_exists('imagecreatefromjpeg') || $mime === 'image/gif') {
            return;
        }
        [$w, $h] = getimagesize($path);
        if ($w <= 1920) {
            return;
        }
        $src = match ($mime) {
            'image/jpeg' => imagecreatefromjpeg($path),
            'image/png' => imagecreatefrompng($path),
            'image/webp' => imagecreatefromwebp($path),
        };
        $nh = (int) round($h * 1920 / $w);
        $dst = imagecreatetruecolor(1920, $nh);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, 1920, $nh, $w, $h);
        match ($mime) {
            'image/jpeg' => imagejpeg($dst, $path, 82),
            'image/png' => imagepng($dst, $path, 8),
            'image/webp' => imagewebp($dst, $path, 82),
        };
    }

    /** TinyMCE image upload endpoint. */
    public static function upload(): string
    {
        Auth::require();
        Auth::checkCsrf();
        header('Content-Type: application/json');
        $path = self::handleUpload($_FILES['file'] ?? null, $err);
        if (!$path) {
            http_response_code(422);
            return json_encode(['error' => ['message' => $err ?? 'No file uploaded.']]);
        }
        return json_encode(['location' => '/' . $path]);
    }

    // --- Redirects -------------------------------------------------------------

    public static function redirects(): string
    {
        Auth::require();
        return self::render('redirects', ['rows' => DB::all('SELECT * FROM redirects ORDER BY source_path')]);
    }

    public static function saveRedirect(): string
    {
        Auth::require();
        Auth::checkCsrf();
        $source = '/' . trim(strtolower(parse_url(trim((string) ($_POST['source_path'] ?? '')), PHP_URL_PATH) ?? ''), '/');
        $target = trim((string) ($_POST['target'] ?? ''));
        if ($source === '/' || $target === '' || !preg_match('#^(/|https?://)#', $target)) {
            Auth::flash('Enter an old path (e.g. /old-page) and a new path or full URL.', 'error');
        } else {
            DB::query('INSERT INTO redirects (source_path, target) VALUES (?, ?) ON DUPLICATE KEY UPDATE target = VALUES(target)', [$source, $target]);
            Auth::flash('Redirect saved.');
        }
        redirect('/admin/redirects');
    }

    public static function deleteRedirect(string $id): string
    {
        Auth::require();
        Auth::checkCsrf();
        DB::query('DELETE FROM redirects WHERE id = ?', [(int) $id]);
        Auth::flash('Redirect deleted.');
        redirect('/admin/redirects');
    }

    // --- Users -----------------------------------------------------------------

    public static function users(): string
    {
        Auth::require();
        return self::render('users', ['rows' => DB::all('SELECT id, name, email, last_login_at, created_at FROM admin_users ORDER BY name')]);
    }

    public static function saveUser(): string
    {
        $me = Auth::require();
        Auth::checkCsrf();
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($password) < 12) {
            Auth::flash('Enter a name, a valid email and a password of at least 12 characters.', 'error');
            redirect('/admin/users');
        }
        $existing = DB::one('SELECT id FROM admin_users WHERE email = ?', [$email]);
        if ($existing) {
            DB::update('admin_users', ['name' => $name, 'password_hash' => password_hash($password, PASSWORD_DEFAULT)], (int) $existing['id']);
            Auth::flash($existing['id'] == $me['id'] ? 'Your password was updated.' : 'User updated.');
        } else {
            DB::insert('admin_users', ['name' => $name, 'email' => $email, 'password_hash' => password_hash($password, PASSWORD_DEFAULT)]);
            Auth::flash('User added.');
        }
        redirect('/admin/users');
    }

    public static function deleteUser(string $id): string
    {
        $me = Auth::require();
        Auth::checkCsrf();
        if ((int) $id === (int) $me['id']) {
            Auth::flash('You can\'t delete your own account.', 'error');
        } else {
            DB::query('DELETE FROM admin_users WHERE id = ?', [(int) $id]);
            Auth::flash('User removed.');
        }
        redirect('/admin/users');
    }
}
