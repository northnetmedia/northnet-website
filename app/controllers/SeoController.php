<?php
declare(strict_types=1);

final class SeoController
{
    public static function sitemap(): string
    {
        header('Content-Type: application/xml; charset=utf-8');
        $static = ['/', '/how-we-help', '/our-process', '/about', '/work', '/insights', '/contact', '/support', '/privacy', '/terms', '/accessibility'];
        foreach (array_keys(PublicController::services()) as $slug) {
            $static[] = '/' . $slug;
        }
        $urls = array_map(fn($p) => ['loc' => url($p), 'lastmod' => null], $static);

        foreach (DB::all("SELECT slug, COALESCE(updated_at, published_at) AS m FROM posts WHERE status='published' AND published_at <= NOW() ORDER BY published_at DESC") as $p) {
            $urls[] = ['loc' => url('/insights/' . $p['slug']), 'lastmod' => $p['m']];
        }
        foreach (DB::all("SELECT slug, COALESCE(updated_at, created_at) AS m FROM case_studies WHERE status='published'") as $c) {
            $urls[] = ['loc' => url('/work/' . $c['slug']), 'lastmod' => $c['m']];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= '  <url><loc>' . e($u['loc']) . '</loc>' . ($u['lastmod'] ? '<lastmod>' . date('Y-m-d', strtotime($u['lastmod'])) . '</lastmod>' : '') . "</url>\n";
        }
        return $xml . '</urlset>';
    }

    public static function robots(): string
    {
        header('Content-Type: text/plain; charset=utf-8');
        if (config('app.env') !== 'production') {
            return "User-agent: *\nDisallow: /\n";
        }
        // Search engines and AI assistants are explicitly welcome; admin is not.
        $agents = ['*', 'Googlebot', 'Bingbot', 'GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'ClaudeBot', 'Claude-SearchBot', 'Claude-User', 'PerplexityBot', 'Perplexity-User', 'Google-Extended', 'Applebot-Extended'];
        $out = '';
        foreach ($agents as $a) {
            $out .= "User-agent: $a\nAllow: /\nDisallow: /admin\n\n";
        }
        return $out . 'Sitemap: ' . url('/sitemap.xml') . "\n";
    }

    /** llms.txt — a concise, Markdown overview of the site for AI systems (https://llmstxt.org). */
    public static function llms(): string
    {
        header('Content-Type: text/plain; charset=utf-8');
        $c = config('company');
        $services = PublicController::services();
        $site = PublicController::site();

        $out = "# Northnet\n\n";
        $out .= "> Northnet (legal name Northnet Media) is a business modernization partner based in Brockville, Ontario, Canada. It has built websites for Ontario organizations since 1998, and helps them decide where their website, marketing and internal systems need work, then builds and supports the websites, integrations, automated workflows and AI tools to fix them.\n\n";
        $out .= "Organizations with several connected needs can start with a paid discovery engagement (current-state summary, priorities, initial recommendations); a detailed roadmap and any implementation are scoped separately. Organizations with a defined need, such as a website or support plan, can go straight to scoping. Larger engagements follow five stages: Assess, Prioritize, Plan, Implement, Optimize. Northnet does not publish pricing.\n\n";
        $out .= "- Contact: {$c['email']}, {$c['phone']}\n- Location: {$c['city']}, Ontario, Canada (serves Ontario and Canada)\n- Ideal clients: small and mid-sized businesses, associations and member organizations, tourism and hospitality, professional service firms, manufacturers, construction and trades, municipalities and community organizations\n\n";

        $out .= "## Services\n\n";
        foreach ($services as $slug => $s) {
            $out .= "- [{$s['name']}](" . url("/$slug") . "): {$s['short']} Offers include: " . implode('; ', array_column($s['offers'], 'name')) . ".\n";
        }
        $out .= "\n## Company\n\n";
        $out .= '- [How We Help](' . url('/how-we-help') . "): Overview of solution categories and where organizations fit\n";
        $out .= '- [Our Process](' . url('/our-process') . "): " . implode(' → ', array_column($site['process'], 'step')) . "\n";
        $out .= '- [About Northnet](' . url('/about') . "): History since 1998, how we work and the team\n";
        $out .= '- [Work](' . url('/work') . "): Client testimonials and sectors served\n";
        $out .= '- [Contact](' . url('/contact') . "): Speak with a modernization expert\n";

        $posts = DB::all("SELECT slug, title, excerpt, body FROM posts WHERE status='published' AND published_at <= NOW() ORDER BY published_at DESC LIMIT 40");
        if ($posts) {
            $out .= "\n## Insights\n\n";
            foreach ($posts as $p) {
                $out .= "- [{$p['title']}](" . url('/insights/' . $p['slug']) . '): ' . post_summary($p, 25) . "\n";
            }
        }
        $out .= "\n## Optional\n\n- [Sitemap](" . url('/sitemap.xml') . ")\n- [Insights RSS feed](" . url('/insights/feed.xml') . ")\n- [Privacy Policy](" . url('/privacy') . ")\n";
        return $out;
    }

    public static function feed(): string
    {
        header('Content-Type: application/rss+xml; charset=utf-8');
        $posts = DB::all("SELECT slug, title, excerpt, body, published_at, topic FROM posts WHERE status='published' AND published_at <= NOW() ORDER BY published_at DESC LIMIT 20");
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n<rss version=\"2.0\" xmlns:atom=\"http://www.w3.org/2005/Atom\"><channel>"
            . '<title>Northnet Insights</title><link>' . e(url('/insights')) . '</link>'
            . '<atom:link href="' . e(url('/insights/feed.xml')) . '" rel="self" type="application/rss+xml"/>'
            . '<description>Practical insights on business modernization, AI, automation, websites and digital growth.</description><language>en-ca</language>';
        foreach ($posts as $p) {
            $link = url('/insights/' . $p['slug']);
            $xml .= '<item><title>' . e($p['title']) . '</title><link>' . e($link) . '</link><guid>' . e($link) . '</guid>'
                . '<pubDate>' . date(DATE_RSS, strtotime($p['published_at'])) . '</pubDate>'
                . '<category>' . e(topic_label($p['topic'])) . '</category>'
                . '<description>' . e(excerpt($p['excerpt'] ?: $p['body'], 50)) . '</description></item>';
        }
        return $xml . '</channel></rss>';
    }
}
