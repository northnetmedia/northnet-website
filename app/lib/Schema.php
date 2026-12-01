<?php
declare(strict_types=1);

/** schema.org JSON-LD builders. Structured data helps search engines and AI systems understand the site. */
final class Schema
{
    public static function orgId(): string
    {
        return url('/#organization');
    }

    public static function organization(): array
    {
        $c = Config::get('company');
        return [
            '@type' => ['Organization', 'ProfessionalService'],
            '@id' => self::orgId(),
            'name' => $c['name'],
            'legalName' => $c['legal_name'],
            'alternateName' => ['Northnet Media'],
            'url' => url('/'),
            'logo' => url('/assets/img/logo.png'),
            'image' => url('/assets/img/og-default.png'),
            'description' => 'Northnet is a business modernization partner helping Ontario organizations grow, adapt and work smarter through strategy, websites, automation, AI and digital technology.',
            'slogan' => 'We help organizations modernize, improve and move forward with confidence.',
            'foundingDate' => $c['founded'],
            'email' => $c['email'],
            'telephone' => $c['phone_e164'],
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => $c['city'],
                'addressRegion' => $c['region'],
                'addressCountry' => $c['country'],
            ],
            'areaServed' => [
                ['@type' => 'State', 'name' => 'Ontario'],
                ['@type' => 'Country', 'name' => 'Canada'],
            ],
            'knowsAbout' => [
                'Business modernization', 'Digital strategy', 'Website design', 'WordPress development',
                'Search engine optimization', 'Digital marketing', 'Workflow automation',
                'AI adoption', 'AI training', 'Website hosting and maintenance',
            ],
            'contactPoint' => [[
                '@type' => 'ContactPoint',
                'contactType' => 'sales',
                'telephone' => $c['phone_e164'],
                'email' => $c['email'],
                'areaServed' => 'CA',
                'availableLanguage' => 'English',
            ]],
            'sameAs' => array_values($c['social']),
        ];
    }

    public static function website(): array
    {
        return [
            '@type' => 'WebSite',
            '@id' => url('/#website'),
            'url' => url('/'),
            'name' => 'Northnet',
            'publisher' => ['@id' => self::orgId()],
            'inLanguage' => 'en-CA',
        ];
    }

    /** @param array<array{0:string,1:string}> $crumbs [label, path] */
    public static function breadcrumbs(array $crumbs): array
    {
        $items = [['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')]];
        foreach ($crumbs as $i => [$label, $path]) {
            $items[] = ['@type' => 'ListItem', 'position' => $i + 2, 'name' => $label, 'item' => url($path)];
        }
        return ['@type' => 'BreadcrumbList', 'itemListElement' => $items];
    }

    public static function faq(array $faqs): array
    {
        return [
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn($f) => [
                '@type' => 'Question',
                'name' => $f['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
            ], $faqs),
        ];
    }

    public static function service(string $slug, array $s): array
    {
        return [
            '@type' => 'Service',
            '@id' => url("/$slug#service"),
            'name' => $s['name'],
            'serviceType' => $s['name'],
            'description' => $s['meta_description'],
            'provider' => ['@id' => self::orgId()],
            'areaServed' => [['@type' => 'State', 'name' => 'Ontario'], ['@type' => 'Country', 'name' => 'Canada']],
            'url' => url("/$slug"),
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => $s['name'],
                'itemListElement' => array_map(fn($o) => [
                    '@type' => 'Offer',
                    'itemOffered' => ['@type' => 'Service', 'name' => $o['name'], 'description' => $o['text']],
                ], $s['offers']),
            ],
        ];
    }

    public static function article(array $post): array
    {
        $img = image_url($post['featured_image']);
        return [
            '@type' => 'BlogPosting',
            '@id' => url('/insights/' . $post['slug'] . '#article'),
            'headline' => $post['title'],
            'description' => $post['meta_description'] ?: excerpt($post['excerpt'] ?: $post['body'], 40),
            'datePublished' => date('c', strtotime($post['published_at'] ?? $post['created_at'])),
            'dateModified' => date('c', strtotime($post['updated_at'] ?? $post['published_at'] ?? $post['created_at'])),
            'author' => $post['author']
                ? ['@type' => 'Person', 'name' => $post['author'], 'worksFor' => ['@id' => self::orgId()]]
                : ['@id' => self::orgId()],
            'publisher' => ['@id' => self::orgId()],
            'mainEntityOfPage' => url('/insights/' . $post['slug']),
            'image' => $img ? url($img) : url('/assets/img/og-default.png'),
            'articleSection' => topic_label($post['topic']),
            'inLanguage' => 'en-CA',
            'wordCount' => str_word_count(strip_tags((string) $post['body'])),
        ];
    }

    /** Wrap one or more nodes in a single @graph */
    public static function graph(array $nodes): array
    {
        return ['@context' => 'https://schema.org', '@graph' => array_values(array_filter($nodes))];
    }
}
