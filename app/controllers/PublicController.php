<?php
declare(strict_types=1);

final class PublicController
{
    public static function site(): array
    {
        static $site = null;
        return $site ??= require APP_PATH . '/data/site.php';
    }

    public static function services(): array
    {
        static $services = null;
        if ($services === null) {
            $services = require APP_PATH . '/data/services.php';
            // Flat offer list for structured data and llms.txt
            foreach ($services as &$s) {
                $s['offers'] = array_merge(...array_column($s['offer_groups'], 'offers'));
            }
            unset($s);
        }
        return $services;
    }

    /** Published testimonials from the named organizations, in the order given. */
    private static function testimonialsFrom(array $orgs): array
    {
        if (!$orgs) {
            return [];
        }
        $rows = DB::all(
            "SELECT * FROM testimonials WHERE status = 'published' AND organization IN (" . implode(',', array_fill(0, count($orgs), '?')) . ')',
            array_values($orgs)
        );
        usort($rows, fn($a, $b) => array_search($a['organization'], $orgs) <=> array_search($b['organization'], $orgs));
        return $rows;
    }

    private static function testimonials(bool $featuredOnly = false, int $limit = 50): array
    {
        $where = "status = 'published'" . ($featuredOnly ? ' AND featured = 1' : '');
        return DB::all("SELECT * FROM testimonials WHERE $where ORDER BY sort_order, id LIMIT " . (int) $limit);
    }

    private static function latestPosts(int $limit = 3, array $topics = [], ?int $excludeId = null): array
    {
        $sql = "SELECT id, slug, title, excerpt, body, topic, featured_image, image_alt, published_at FROM posts WHERE status = 'published' AND published_at <= NOW()";
        $params = [];
        if ($topics) {
            $sql .= ' AND topic IN (' . implode(',', array_fill(0, count($topics), '?')) . ')';
            $params = $topics;
        }
        if ($excludeId) {
            $sql .= ' AND id <> ?';
            $params[] = $excludeId;
        }
        return DB::all($sql . ' ORDER BY published_at DESC LIMIT ' . (int) $limit, $params);
    }

    // ---------------------------------------------------------------------------

    public static function home(): string
    {
        // Genuine client quotes chosen for what they actually describe:
        // a long municipal relationship (hero), website + SEO work, and repeat websites + support.
        $quotes = self::testimonialsFrom(['City of Brockville', 'Hucks Marine & Resort', '1000 Islands RV Centre, Happy Green Acres Campground, Canada Camping Club']);
        $heroQuote = ($quotes[0]['organization'] ?? '') === 'City of Brockville' ? array_shift($quotes) : null;
        return view('pages/home', [
            'page' => [
                'title' => 'Northnet | Business Modernization Partner for Ontario Organizations',
                'description' => 'Northnet helps Ontario organizations decide where their website, marketing and internal systems need work, then builds and supports the websites, workflows and AI tools to fix them. Since 1998.',
                'canonical' => '/',
                'body_class' => 'page-home',
            ],
            'site' => self::site(),
            'services' => self::services(),
            'heroQuote' => $heroQuote,
            'quotes' => $quotes,
        ]);
    }

    public static function howWeHelp(): string
    {
        return view('pages/how-we-help', [
            'page' => [
                'title' => 'How We Help | Northnet',
                'description' => 'From advisory and roadmaps to websites, digital growth, AI, automation and ongoing support — see how Northnet helps Ontario organizations modernize and where your organization fits.',
                'canonical' => '/how-we-help',
                'schema' => [Schema::breadcrumbs([['How We Help', '/how-we-help']])],
                'breadcrumbs' => [['How We Help', '/how-we-help']],
            ],
            'site' => self::site(),
            'services' => self::services(),
        ]);
    }

    public static function process(): string
    {
        $faqs = [
            ['q' => 'Do we have to go through every stage?', 'a' => 'No. If several needs are competing for budget, starting with discovery helps you avoid paying for the wrong project first. If you already know what you need, such as a website redesign or a support plan, we scope it directly.'],
            ['q' => 'How involved does our team need to be?', 'a' => 'Discovery needs time from leadership and the people who do the work day to day. During a project we ask for one decision-maker, feedback within agreed timeframes and access to the information and systems involved.'],
            ['q' => 'How do you measure results?', 'a' => 'During planning we agree a few measures that fit the work, such as enquiry volume and quality, hours spent on a task, response times or how easily staff can update the site, and review them after launch.'],
        ];
        return view('pages/process', [
            'page' => [
                'title' => 'Our Process: Assess, Prioritize, Plan, Implement, Optimize | Northnet',
                'description' => 'Northnet\'s five-stage process: assess the current situation, prioritize, plan a phased roadmap, implement projects and review results. Each stage is scoped and agreed separately.',
                'canonical' => '/our-process',
                'schema' => [Schema::breadcrumbs([['Our Process', '/our-process']]), Schema::faq($faqs), [
                    '@type' => 'HowTo',
                    'name' => 'The Northnet modernization process',
                    'description' => 'Assess, prioritize, plan, implement and optimize. Each stage is scoped and agreed separately.',
                    'step' => array_map(fn($s, $i) => [
                        '@type' => 'HowToStep', 'position' => $i + 1, 'name' => $s['step'], 'text' => $s['text'],
                    ], self::site()['process'], array_keys(self::site()['process'])),
                ]],
                'breadcrumbs' => [['Our Process', '/our-process']],
            ],
            'site' => self::site(),
            'faqs' => $faqs,
        ]);
    }

    public static function service(string $slug): string
    {
        $s = self::services()[$slug] ?? null;
        if (!$s) {
            return not_found();
        }
        return view('pages/service', [
            'page' => [
                'title' => $s['meta_title'] . ' | Northnet',
                'description' => $s['meta_description'],
                'canonical' => '/' . $slug,
                'schema' => [
                    Schema::breadcrumbs([['How We Help', '/how-we-help'], [$s['name'], '/' . $slug]]),
                    Schema::service($slug, $s),
                    Schema::faq($s['faqs']),
                ],
                'breadcrumbs' => [['How We Help', '/how-we-help'], [$s['name'], '/' . $slug]],
            ],
            'slug' => $slug,
            's' => $s,
            'site' => self::site(),
            'services' => self::services(),
            'posts' => self::latestPosts(3, $s['topics']),
            // Only a quote that speaks to this kind of work; none on pages it would not support.
            'testimonial' => $s['testimonial'] ? (self::testimonialsFrom([$s['testimonial']['org']])[0] ?? null) : null,
        ]);
    }

    public static function about(): string
    {
        $site = self::site();
        return view('pages/about', [
            'page' => [
                'title' => 'About Northnet | Trusted Digital Partner Since 1998',
                'description' => 'Northnet Media has built websites for Ontario organizations since 1998. Today Northnet also plans and builds connected marketing, workflow automation and AI tools.',
                'canonical' => '/about',
                'schema' => [
                    Schema::breadcrumbs([['About', '/about']]),
                    ['@type' => 'AboutPage', 'url' => url('/about'), 'about' => ['@id' => Schema::orgId()]],
                    ...array_map(fn($p) => [
                        '@type' => 'Person', 'name' => $p['name'], 'jobTitle' => $p['role'],
                        'worksFor' => ['@id' => Schema::orgId()],
                    ], $site['team']),
                ],
                'breadcrumbs' => [['About', '/about']],
            ],
            'site' => $site,
            'testimonials' => self::testimonialsFrom(['Silva Scapes Inc.', 'Lavallee Health Centre']),
        ]);
    }

    public static function work(): string
    {
        $cases = DB::all("SELECT * FROM case_studies WHERE status = 'published' ORDER BY sort_order, id");
        return view('pages/work', [
            'page' => [
                'title' => 'Our Work & Client Testimonials | Northnet',
                'description' => 'Municipalities, associations, tourism businesses, clinics, trades and professional firms describe working with Northnet on websites, hosting, SEO and marketing.',
                'canonical' => '/work',
                'schema' => [Schema::breadcrumbs([['Work', '/work']])],
                'breadcrumbs' => [['Work', '/work']],
            ],
            'cases' => $cases,
            'testimonials' => self::testimonials(false, 50),
            'site' => self::site(),
        ]);
    }

    public static function caseStudy(string $slug): string
    {
        $c = DB::one("SELECT * FROM case_studies WHERE slug = ? AND status = 'published'", [$slug]);
        // Allow logged-in admins to preview drafts
        if (!$c && isset($_COOKIE['nn_admin']) && Auth::user()) {
            $c = DB::one('SELECT * FROM case_studies WHERE slug = ?', [$slug]);
        }
        if (!$c) {
            return not_found();
        }
        return view('pages/case-study', [
            'page' => [
                'title' => $c['client_name'] . ' Case Study | Northnet',
                'description' => $c['meta_description'] ?: excerpt($c['summary'], 30),
                'canonical' => '/work/' . $c['slug'],
                'noindex' => $c['status'] !== 'published',
                'og_image' => image_url($c['featured_image']),
                'schema' => [
                    Schema::breadcrumbs([['Work', '/work'], [$c['client_name'], '/work/' . $c['slug']]]),
                    ['@type' => 'Article', 'headline' => $c['title'], 'about' => $c['client_name'], 'publisher' => ['@id' => Schema::orgId()], 'author' => ['@id' => Schema::orgId()]],
                ],
                'breadcrumbs' => [['Work', '/work'], [$c['client_name'], '/work/' . $c['slug']]],
            ],
            'c' => $c,
        ]);
    }

    public static function insights(): string
    {
        $topics = Config::get('topics');
        $topic = isset($_GET['topic']) && isset($topics[$_GET['topic']]) ? $_GET['topic'] : null;
        $q = trim((string) ($_GET['q'] ?? ''));
        $pageNum = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 12;

        $where = "status = 'published' AND published_at <= NOW()";
        $params = [];
        if ($topic) {
            $where .= ' AND topic = ?';
            $params[] = $topic;
        }
        if ($q !== '') {
            $where .= ' AND (title LIKE ? OR excerpt LIKE ? OR body LIKE ?)';
            $like = '%' . $q . '%';
            array_push($params, $like, $like, $like);
        }
        $total = (int) DB::value("SELECT COUNT(*) FROM posts WHERE $where", $params);
        $posts = DB::all(
            "SELECT id, slug, title, excerpt, body, topic, featured_image, image_alt, published_at FROM posts WHERE $where ORDER BY published_at DESC LIMIT $perPage OFFSET " . (($pageNum - 1) * $perPage),
            $params
        );
        $pages = max(1, (int) ceil($total / $perPage));

        $title = $topic ? topic_label($topic) . ' Insights' : 'Insights';
        $canonical = '/insights' . ($topic ? '?topic=' . $topic : '') . ($pageNum > 1 ? ($topic ? '&' : '?') . 'page=' . $pageNum : '');
        return view('pages/insights', [
            'page' => [
                'title' => $title . ($pageNum > 1 ? " (page $pageNum)" : '') . ' | Northnet',
                'description' => 'Practical insights on business modernization, AI adoption, automation, websites, SEO and digital marketing for Ontario business leaders.',
                'canonical' => $canonical,
                'noindex' => $q !== '',
                'schema' => [Schema::breadcrumbs([['Insights', '/insights']]), [
                    '@type' => 'Blog', '@id' => url('/insights#blog'), 'name' => 'Northnet Insights',
                    'url' => url('/insights'), 'publisher' => ['@id' => Schema::orgId()],
                ]],
                'breadcrumbs' => [['Insights', '/insights']],
                'prev' => $pageNum > 1 ? $pageNum - 1 : null,
                'next' => $pageNum < $pages ? $pageNum + 1 : null,
            ],
            'posts' => $posts,
            'topics' => $topics,
            'topic' => $topic,
            'q' => $q,
            'pageNum' => $pageNum,
            'pages' => $pages,
            'total' => $total,
        ]);
    }

    public static function insight(string $slug): string
    {
        $post = DB::one("SELECT * FROM posts WHERE slug = ? AND status = 'published' AND published_at <= NOW()", [$slug]);
        if (!$post && isset($_COOKIE['nn_admin']) && Auth::user()) {
            $post = DB::one('SELECT * FROM posts WHERE slug = ?', [$slug]); // admin preview
        }
        if (!$post) {
            return not_found();
        }
        return view('pages/insight', [
            'page' => [
                'title' => ($post['meta_title'] ?: $post['title']) . ' | Northnet',
                'description' => $post['meta_description'] ?: excerpt($post['excerpt'] ?: $post['body'], 30),
                'canonical' => '/insights/' . $post['slug'],
                'og_image' => image_url($post['featured_image']),
                'og_type' => 'article',
                'noindex' => $post['status'] !== 'published',
                'schema' => [
                    Schema::breadcrumbs([['Insights', '/insights'], [$post['title'], '/insights/' . $post['slug']]]),
                    Schema::article($post),
                ],
                'breadcrumbs' => [['Insights', '/insights'], [topic_label($post['topic']), '/insights?topic=' . $post['topic']]],
            ],
            'post' => $post,
            'related' => self::latestPosts(3, [$post['topic']], (int) $post['id']),
        ]);
    }

    public static function thankYou(): string
    {
        return view('pages/thank-you', [
            'page' => ['title' => 'Thank you | Northnet', 'description' => '', 'canonical' => '/thank-you', 'noindex' => true],
            'posts' => self::latestPosts(3),
        ]);
    }

    public static function support(): string
    {
        return view('pages/support', [
            'page' => [
                'title' => 'Client Support & Update Requests | Northnet',
                'description' => 'Existing Northnet clients: submit a website update or support request, or get help with hosting and email. Urgent issues: call 613-342-1697.',
                'canonical' => '/support',
                'schema' => [Schema::breadcrumbs([['Support', '/support']])],
                'breadcrumbs' => [['Support', '/support']],
            ],
        ]);
    }

    public static function legal(string $which): string
    {
        $titles = ['privacy' => 'Privacy Policy', 'terms' => 'Terms of Use', 'accessibility' => 'Accessibility Statement'];
        return view('pages/legal-' . $which, [
            'page' => [
                'title' => $titles[$which] . ' | Northnet',
                'description' => $titles[$which] . ' for northnetmedia.com.',
                'canonical' => '/' . $which,
                'breadcrumbs' => [[$titles[$which], '/' . $which]],
            ],
        ]);
    }
}
