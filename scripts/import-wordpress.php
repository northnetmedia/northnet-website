<?php
/**
 * Imports blog posts from the current WordPress site (public REST API) into the Insights table.
 *
 *   php scripts/import-wordpress.php                       # import/refresh all published posts
 *   php scripts/import-wordpress.php --download-images     # also copy images into public/wp-content/uploads
 *   php scripts/import-wordpress.php --source=https://old.example.com
 *
 * - Safe to re-run: posts are matched on their WordPress ID and updated.
 * - Old permalinks (/{slug}) automatically 301 to /insights/{slug} (see public/index.php).
 * - With --download-images, images keep their original /wp-content/uploads/... paths, so any
 *   old image links elsewhere on the web keep working after the switch.
 * - Run this BEFORE switching DNS/replacing WordPress, while the old site is still online.
 */
declare(strict_types=1);
require dirname(__DIR__) . '/app/bootstrap.php';

$opts = getopt('', ['download-images', 'source::']);
$source = rtrim($opts['source'] ?? 'https://northnetmedia.com', '/');
$downloadImages = isset($opts['download-images']);
$sourceHost = parse_url($source, PHP_URL_HOST);

// WordPress category slug => Insights topic (first match wins)
$topicMap = ['ai' => 'ai-automation', 'seo' => 'seo-search', 'web-design' => 'websites', 'online-marketing' => 'digital-marketing'];
$draftCategories = ['support-docs']; // client help docs: imported as drafts for review

function http_get(string $url): ?string
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => 60,
        CURLOPT_USERAGENT => 'NorthnetSiteMigration/1.0',
    ]);
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ($code === 200 && is_string($body)) ? $body : null;
}

/** Download an image from the old site into public/<same path>; returns the local path or null. */
function localize_image(string $url, string $sourceHost): ?string
{
    $parts = parse_url($url);
    if (($parts['host'] ?? '') !== $sourceHost || !str_starts_with($parts['path'] ?? '', '/wp-content/uploads/')) {
        return null;
    }
    $path = $parts['path'];
    $decoded = rawurldecode($path);
    if (str_contains($decoded, '..') || str_contains($decoded, "\0") || !mb_check_encoding($decoded, 'UTF-8')) {
        return null;
    }
    $dest = PUBLIC_PATH . $decoded;
    if (!is_file($dest)) {
        // Re-encode each path segment so the request is valid regardless of how WordPress emitted it
        $fetchUrl = $parts['scheme'] . '://' . $parts['host'] . implode('/', array_map('rawurlencode', explode('/', $decoded)));
        $data = http_get($fetchUrl);
        if ($data === null) {
            return null;
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->buffer($data);
        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml'], true)) {
            return null;
        }
        @mkdir(dirname($dest), 0755, true);
        file_put_contents($dest, $data);
    }
    optimize_image($dest);
    return implode('/', array_map('rawurlencode', explode('/', $decoded)));
}

/** Downscale oversized raster images (max 1600px wide) so migrated articles stay fast. */
function optimize_image(string $file): void
{
    $info = @getimagesize($file);
    if (!$info || $info[0] <= 1600 || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
        return;
    }
    $src = match ($info[2]) {
        IMAGETYPE_JPEG => @imagecreatefromjpeg($file),
        IMAGETYPE_PNG => @imagecreatefrompng($file),
        IMAGETYPE_WEBP => @imagecreatefromwebp($file),
    };
    if (!$src) {
        return;
    }
    $h = (int) round($info[1] * 1600 / $info[0]);
    $dst = imagecreatetruecolor(1600, $h);
    imagealphablending($dst, false);
    imagesavealpha($dst, true);
    imagecopyresampled($dst, $src, 0, 0, 0, 0, 1600, $h, $info[0], $info[1]);
    match ($info[2]) {
        IMAGETYPE_JPEG => imagejpeg($dst, $file, 82),
        IMAGETYPE_PNG => imagepng($dst, $file, 9),
        IMAGETYPE_WEBP => imagewebp($dst, $file, 80),
    };
}

/** Keep clean semantic HTML: strip builder wrappers, inline styles, scripts and the duplicate H1. */
function clean_html(string $html, callable $imageRewriter): string
{
    $allowed = ['p', 'h2', 'h3', 'h4', 'h5', 'ul', 'ol', 'li', 'a', 'strong', 'b', 'em', 'i', 'blockquote', 'img', 'figure', 'figcaption',
        'table', 'thead', 'tbody', 'tr', 'th', 'td', 'br', 'hr', 'code', 'pre', 'iframe', 'sup', 'sub'];
    $allowedAttrs = ['href', 'src', 'alt', 'title', 'colspan', 'rowspan', 'width', 'height', 'allowfullscreen', 'frameborder', 'allow'];

    $doc = new DOMDocument();
    libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="utf-8"?><div id="root">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    libxml_clear_errors();
    $root = $doc->getElementById('root');

    // Remove the first H1 (the template renders the title) and demote any other H1s
    $h1s = iterator_to_array($root->getElementsByTagName('h1'));
    foreach ($h1s as $i => $h1) {
        if ($i === 0) {
            $h1->parentNode->removeChild($h1);
            continue;
        }
        $h2 = $doc->createElement('h2');
        while ($h1->firstChild) {
            $h2->appendChild($h1->firstChild);
        }
        $h1->parentNode->replaceChild($h2, $h1);
    }

    $walk = function (DOMNode $node) use (&$walk, $allowed, $allowedAttrs, $doc, $imageRewriter) {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child instanceof DOMComment) {
                $node->removeChild($child);
                continue;
            }
            if (!$child instanceof DOMElement) {
                continue;
            }
            $tag = strtolower($child->tagName);
            if (in_array($tag, ['script', 'style', 'noscript', 'form', 'input', 'button', 'svg'], true)) {
                $node->removeChild($child);
                continue;
            }
            $walk($child);
            if (!in_array($tag, $allowed, true)) {
                // Unwrap (div, span, section…): keep children
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
                continue;
            }
            foreach (iterator_to_array($child->attributes) as $attr) {
                if (!in_array($attr->name, $allowedAttrs, true)) {
                    $child->removeAttribute($attr->name);
                }
            }
            if ($tag === 'iframe' && !preg_match('#^https://(www\.)?(youtube\.com|youtube-nocookie\.com|player\.vimeo\.com)/#', $child->getAttribute('src'))) {
                $node->removeChild($child);
                continue;
            }
            if ($tag === 'img') {
                $child->removeAttribute('width');
                $child->removeAttribute('height');
                $child->setAttribute('loading', 'lazy');
                $child->setAttribute('src', $imageRewriter($child->getAttribute('src')));
                if (!$child->hasAttribute('alt')) {
                    $child->setAttribute('alt', '');
                }
            }
            if ($tag === 'a') {
                $href = $child->getAttribute('href');
                if (preg_match('#^javascript:#i', $href)) {
                    $child->removeAttribute('href');
                }
                // Internal absolute links -> relative so they follow redirects on the new site
                $child->setAttribute('href', preg_replace('#^https?://(www\.)?northnetmedia\.com#', '', $child->getAttribute('href')) ?: '/');
            }
            if (in_array($tag, ['p', 'li', 'h2', 'h3', 'h4'], true) && trim($child->textContent, " \t\n\r\0\x0B\xC2\xA0") === '' && !$child->getElementsByTagName('img')->length && !$child->getElementsByTagName('iframe')->length) {
                $node->removeChild($child);
            }
        }
    };
    $walk($root);

    $out = '';
    foreach ($root->childNodes as $child) {
        $out .= $doc->saveHTML($child);
    }
    return trim(preg_replace("/\n{3,}/", "\n\n", $out));
}

// --- Fetch categories -----------------------------------------------------------
$cats = [];
$json = http_get("$source/wp-json/wp/v2/categories?per_page=100&_fields=id,slug");
foreach (json_decode((string) $json, true) ?: [] as $c) {
    $cats[$c['id']] = $c['slug'];
}

// --- Fetch posts ----------------------------------------------------------------
$page = 1;
$imported = 0;
do {
    $json = http_get("$source/wp-json/wp/v2/posts?per_page=50&page=$page&_embed=1&status=publish");
    $posts = $json ? json_decode($json, true) : [];
    if (!is_array($posts) || isset($posts['code'])) {
        break;
    }
    foreach ($posts as $p) {
        $slugs = array_map(fn($id) => $cats[$id] ?? '', $p['categories'] ?? []);
        $topic = 'modernization';
        foreach ($topicMap as $wp => $t) {
            if (in_array($wp, $slugs, true)) {
                $topic = $t;
                break;
            }
        }
        $isDraft = (bool) array_intersect($slugs, $draftCategories);

        $rewrite = fn(string $src) => $downloadImages ? (localize_image($src, $sourceHost) ?? $src) : $src;
        $body = clean_html((string) ($p['content']['rendered'] ?? ''), $rewrite);

        $media = $p['_embedded']['wp:featuredmedia'][0] ?? null;
        $featured = $media['source_url'] ?? null;
        if ($featured) {
            $featured = $rewrite($featured);
        }

        $yoast = $p['yoast_head_json'] ?? [];
        $metaTitle = isset($yoast['title']) ? trim(preg_replace('/\s*[-|–]\s*Northnet Media\s*$/i', '', html_entity_decode($yoast['title'], ENT_QUOTES))) : null;
        $title = html_entity_decode(strip_tags($p['title']['rendered']), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $author = $p['_embedded']['author'][0]['name'] ?? null;
        if ($author && !preg_match('/\s/', $author)) {
            $author = null; // usernames like "thunder39" -> "The Northnet Team"
        }

        $row = [
            'wp_id' => (int) $p['id'],
            'slug' => $p['slug'],
            'title' => $title,
            'excerpt' => trim(html_entity_decode(strip_tags((string) ($p['excerpt']['rendered'] ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?: null,
            'body' => $body,
            'topic' => $topic,
            'author' => $author,
            'featured_image' => $featured,
            'image_alt' => ($media['alt_text'] ?? '') !== '' ? mb_substr($media['alt_text'], 0, 255) : null,
            'meta_title' => $metaTitle && $metaTitle !== $title ? mb_substr($metaTitle, 0, 255) : null,
            'meta_description' => isset($yoast['description']) ? mb_substr(html_entity_decode($yoast['description'], ENT_QUOTES), 0, 320) : null,
            'status' => $isDraft ? 'draft' : 'published',
            'published_at' => date('Y-m-d H:i:s', strtotime($p['date'])),
        ];
        // WordPress auto-excerpts often start with the in-content H1 (= title) and end in "[…]".
        // Rebuild from the cleaned body's first paragraph in that case.
        $ex = (string) $row['excerpt'];
        if ($ex === '' || str_starts_with(mb_strtolower($ex), mb_strtolower(mb_substr($title, 0, 30))) || preg_match('/\[(…|&hellip;|\.\.\.)\]\s*$/u', $ex)) {
            $firstPara = preg_match('#<p>(.*?)</p>#s', $body, $m) ? html_entity_decode(strip_tags($m[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8') : '';
            $row['excerpt'] = $firstPara !== '' ? excerpt($firstPara, 40) : null;
        }

        $existing = DB::value('SELECT id FROM posts WHERE wp_id = ?', [$row['wp_id']]);
        if ($existing) {
            DB::update('posts', $row, (int) $existing);
        } else {
            // Avoid slug clashes with manually created posts
            if (DB::value('SELECT id FROM posts WHERE slug = ?', [$row['slug']])) {
                $row['slug'] .= '-' . $row['wp_id'];
            }
            DB::insert('posts', $row);
        }
        $imported++;
        printf("  [%s] %s%s\n", $topic, $title, $isDraft ? ' (draft: support doc)' : '');
    }
    $page++;
} while (count($posts) === 50);

echo "\nImported/updated $imported posts" . ($downloadImages ? ' (images copied locally)' : '') . ".\n";
if (!$downloadImages) {
    echo "NOTE: images still point to the old site. Re-run with --download-images before retiring WordPress.\n";
}
