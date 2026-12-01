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
        return $services ??= require APP_PATH . '/data/services.php';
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
        $faqs = [
            ['q' => 'What does Northnet do?', 'a' => 'Northnet is a business modernization partner. We help Ontario organizations improve how they attract customers, operate internally, serve clients and adopt practical technology — through strategy, websites, digital marketing, automation, AI and long-term support.'],
            ['q' => 'Is Northnet the same company as Northnet Media?', 'a' => 'Yes. Northnet Media has helped organizations online since 1998. Northnet is how we present ourselves today, reflecting a broader role that goes beyond websites and marketing.'],
            ['q' => 'Where is Northnet located and who do you work with?', 'a' => 'We are based in Brockville, Ontario, and work with growth-minded organizations across Ontario, with the capability to support teams across Canada.'],
            ['q' => 'How do we get started?', 'a' => 'Start with a conversation. Tell us about your goals and challenges, and a Northnet modernization expert will help you understand what matters most and where to focus next.'],
        ];
        return view('pages/home', [
            'page' => [
                'title' => 'Northnet | Business Modernization Partner for Ontario Organizations',
                'description' => 'Northnet helps Ontario organizations modernize with smarter websites, systems, automation and AI. Strategy, implementation and long-term support since 1998.',
                'canonical' => '/',
                'schema' => [Schema::faq($faqs)],
                'body_class' => 'page-home',
            ],
            'site' => self::site(),
            'services' => self::services(),
            'testimonials' => self::testimonials(true, 6),
            'posts' => self::latestPosts(3),
            'faqs' => $faqs,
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
            ['q' => 'Do we have to start with an assessment?', 'a' => 'For organizations with several connected needs, we strongly recommend it — it\'s the fastest way to avoid spending money on the wrong things. If you already know exactly what you need, such as a defined website project or support plan, we can scope that directly.'],
            ['q' => 'How involved does our team need to be?', 'a' => 'Leadership participation in discovery is important; nobody understands your organization better than you. During implementation we ask for a single decision-maker, timely feedback and access to the information we need — we handle the rest.'],
            ['q' => 'How do you measure success?', 'a' => 'We agree on success measures during planning — such as enquiry quality, time saved, response times or ease of management — and review them after implementation.'],
        ];
        return view('pages/process', [
            'page' => [
                'title' => 'Our Process: Assess, Prioritize, Plan, Implement, Optimize | Northnet',
                'description' => 'Northnet\'s five-step modernization process helps organizations understand where they are, decide what matters most, build a practical roadmap, implement high-value work and keep improving.',
                'canonical' => '/our-process',
                'schema' => [Schema::breadcrumbs([['Our Process', '/our-process']]), Schema::faq($faqs), [
                    '@type' => 'HowTo',
                    'name' => 'The Northnet modernization process',
                    'description' => 'A practical five-step process for meaningful digital improvement.',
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
            'testimonial' => DB::one("SELECT * FROM testimonials WHERE status='published' AND featured=1 ORDER BY RAND() LIMIT 1"),
        ]);
    }

    public static function about(): string
    {
        $site = self::site();
        return view('pages/about', [
            'page' => [
                'title' => 'About Northnet | Trusted Digital Partner Since 1998',
                'description' => 'Since 1998, Northnet (formerly presented as Northnet Media) has helped Ontario organizations with websites, marketing, hosting and custom development. Today we help them modernize with confidence.',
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
            'testimonials' => self::testimonials(false, 6),
        ]);
    }

    public static function work(): string
    {
        $cases = DB::all("SELECT * FROM case_studies WHERE status = 'published' ORDER BY sort_order, id");
        return view('pages/work', [
            'page' => [
                'title' => 'Our Work & Client Results | Northnet',
                'description' => 'See how Northnet helps Ontario businesses, municipalities, associations and tourism organizations improve credibility, visibility, operations and customer experience.',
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
