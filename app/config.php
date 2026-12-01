<?php
// Central configuration. Secrets come from .env; everything else lives here.

$env = static fn(string $k, $default = null) => ($v = getenv($k)) === false || $v === '' ? $default : $v;
$bool = static fn($v) => in_array(strtolower((string) $v), ['1', 'true', 'yes', 'on'], true);

return [
    'app' => [
        'env'   => $env('APP_ENV', 'production'),
        'url'   => rtrim($env('APP_URL', 'https://northnetmedia.com'), '/'),
        'key'   => $env('APP_KEY', ''),
        'debug' => $bool($env('APP_DEBUG', 'false')),
        'asset_version' => '20261201qa4', // bump after CSS/JS changes to bust browser caches
    ],
    'db' => [
        'host' => $env('DB_HOST', 'localhost'),
        'port' => (int) $env('DB_PORT', 3306),
        'name' => $env('DB_NAME', 'northnet'),
        'user' => $env('DB_USER', 'root'),
        'pass' => $env('DB_PASS', ''),
    ],
    'mail' => [
        'driver'            => $env('MAIL_DRIVER', 'log'),
        'smtp2go_key'       => $env('SMTP2GO_API_KEY', ''),
        'from'              => $env('MAIL_FROM', 'info@northnetmedia.com'),
        'from_name'         => $env('MAIL_FROM_NAME', 'Northnet'),
        'notify_to'         => array_filter(array_map('trim', explode(',', $env('MAIL_NOTIFY_TO', 'info@northnetmedia.com')))),
        'send_confirmation' => $bool($env('MAIL_SEND_CONFIRMATION', 'true')),
    ],
    'analytics' => [
        'ga4' => $env('GA4_MEASUREMENT_ID', ''),
    ],

    // Public business details (used in copy, footer and structured data)
    'company' => [
        'name'        => 'Northnet',
        'legal_name'  => 'Northnet Media',
        'tagline'     => 'Business modernization partner for Ontario organizations',
        'founded'     => '1998',
        'email'       => 'info@northnetmedia.com',
        'phone'       => '613-342-1697',
        'phone_e164'  => '+16133421697',
        'city'        => 'Brockville',
        'region'      => 'ON',
        'region_name' => 'Ontario',
        'country'     => 'CA',
        'area_served' => ['Ontario', 'Canada'],
        'social' => [
            'facebook' => 'https://www.facebook.com/NorthnetMedia',
            'linkedin' => 'https://www.linkedin.com/company/76265434',
        ],
        'primary_cta' => 'Speak With a Modernization Expert',
        // ClickUp "Support & Update Request" form (same form as the old /support page)
        'support_form_url' => 'https://forms.clickup.com/8489087/f/8323z-5411/BMQ65ZSX9A33ENC8YP',
    ],

    // Insights topics (slug => label). Legacy WordPress categories map onto these.
    'topics' => [
        'modernization'     => 'Modernization & Strategy',
        'ai-automation'     => 'AI & Automation',
        'websites'          => 'Websites',
        'seo-search'        => 'SEO & Search',
        'digital-marketing' => 'Digital Marketing',
    ],
];
