<?php
/* Pazarlama sitesi yönlendiricisi. index.php'den include; $path, $method scope'ta. Eşleşince exit. */

require_once dirname(__DIR__) . '/site.php';

if ($method !== 'GET') return;

$pages = site_pages();
$posts = blog_posts();
$base = rtrim(PUBLIC_URL, '/');
$demoSlug = (restaurants_all()[0]['slug'] ?? 'menuiste');

// EN yol → TR anahtar eşlemesi
$enToTr = [];
foreach ($pages as $tr => $p) $enToTr[$p['en_url']] = $tr;

// robots.txt
if ($path === '/robots.txt') {
    header('Content-Type: text/plain; charset=utf-8');
    echo "User-agent: *\nAllow: /\nDisallow: /panel/\nDisallow: /admin/\nDisallow: /r/\n\nSitemap: {$base}/sitemap.xml\n";
    exit;
}

// sitemap.xml (iki dil + blog + hreflang)
if ($path === '/sitemap.xml') {
    header('Content-Type: application/xml; charset=utf-8');
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
    $siteUpdated = defined('SITE_UPDATED') ? SITE_UPDATED : date('Y-m-d');
    $emit = function (string $loc, string $alt, string $prio, string $freq, string $hreflangSelf, string $hreflangAlt, string $lastmod) use ($base) {
        echo "<url><loc>{$base}{$loc}</loc>";
        echo "<lastmod>{$lastmod}</lastmod>";
        echo "<xhtml:link rel=\"alternate\" hreflang=\"{$hreflangSelf}\" href=\"{$base}{$loc}\"/>";
        echo "<xhtml:link rel=\"alternate\" hreflang=\"{$hreflangAlt}\" href=\"{$base}{$alt}\"/>";
        echo "<changefreq>{$freq}</changefreq><priority>{$prio}</priority></url>\n";
    };
    foreach ($pages as $tr => $p) {
        $emit($tr, $p['en_url'], $p['prio'], $p['freq'], 'tr', 'en', $siteUpdated);
        $emit($p['en_url'], $tr, $p['prio'], $p['freq'], 'en', 'tr', $siteUpdated);
    }
    foreach ($posts as $slug => $bp) {
        $emit("/blog/{$slug}", "/en/blog/{$bp['en_slug']}", '0.6', 'monthly', 'tr', 'en', $bp['date']);
        $emit("/en/blog/{$bp['en_slug']}", "/blog/{$slug}", '0.6', 'monthly', 'en', 'tr', $bp['date']);
    }
    echo '</urlset>';
    exit;
}

// Blog yazısı: /blog/{slug} veya /en/blog/{en_slug}
if (preg_match('#^/blog/([a-z0-9-]+)$#', $path, $m)) {
    $slug = $m[1];
    if (!isset($posts[$slug])) return; // 404'e düşer
    $bp = $posts[$slug];
    render_site($bp['view'], 'tr', [
        'title' => $bp['tr'][0] . ' | menüiste', 'desc' => $bp['tr'][1], 'type' => 'Article', 'date' => $bp['date'],
        'altUrl' => $base . "/en/blog/{$bp['en_slug']}",
        'breadcrumb' => [['menüiste', '/'], [SITE_UI['tr']['nav_blog'], '/blog'], [$bp['tr'][0], "/blog/{$slug}"]],
        'jsonld' => [['@context' => 'https://schema.org', '@type' => 'Article', 'headline' => $bp['tr'][0], 'description' => $bp['tr'][1], 'image' => [$base . '/assets/img-og.png'], 'datePublished' => $bp['date'], 'dateModified' => $bp['date'], 'inLanguage' => 'tr-TR', 'author' => ['@type' => 'Organization', 'name' => 'menüiste', 'url' => $base . '/'], 'publisher' => ['@type' => 'Organization', 'name' => 'menüiste', 'logo' => ['@type' => 'ImageObject', 'url' => $base . '/icon-512.png', 'width' => 512, 'height' => 512]], 'mainEntityOfPage' => $base . "/blog/{$slug}"]],
    ], ['post' => $bp, 'postSlug' => $slug, 'demoSlug' => $demoSlug]);
    exit;
}
if (preg_match('#^/en/blog/([a-z0-9-]+)$#', $path, $m)) {
    $enSlug = $m[1];
    foreach ($posts as $slug => $bp) if ($bp['en_slug'] === $enSlug) {
        render_site($bp['view'], 'en', [
            'title' => $bp['en'][0] . ' | menüiste', 'desc' => $bp['en'][1], 'type' => 'Article', 'date' => $bp['date'],
            'altUrl' => $base . "/blog/{$slug}",
            'breadcrumb' => [['menüiste', '/en'], [SITE_UI['en']['nav_blog'], '/en/blog'], [$bp['en'][0], "/en/blog/{$enSlug}"]],
            'jsonld' => [['@context' => 'https://schema.org', '@type' => 'Article', 'headline' => $bp['en'][0], 'description' => $bp['en'][1], 'image' => [$base . '/assets/img-og.png'], 'datePublished' => $bp['date'], 'dateModified' => $bp['date'], 'inLanguage' => 'en-US', 'author' => ['@type' => 'Organization', 'name' => 'menüiste', 'url' => $base . '/'], 'publisher' => ['@type' => 'Organization', 'name' => 'menüiste', 'logo' => ['@type' => 'ImageObject', 'url' => $base . '/icon-512.png', 'width' => 512, 'height' => 512]], 'mainEntityOfPage' => $base . "/en/blog/{$enSlug}"]],
        ], ['post' => $bp, 'postSlug' => $slug, 'demoSlug' => $demoSlug]);
        exit;
    }
    return;
}

// Statik sayfa (TR anahtar ya da EN yol)
$key = null; $lang = 'tr';
if (isset($pages[$path])) { $key = $path; $lang = 'tr'; }
elseif (isset($enToTr[$path])) { $key = $enToTr[$path]; $lang = 'en'; }
if ($key === null) return; // marketing dışı → sonraki router / 404

$p = $pages[$key];
$trUrl = $base . $key;
$enUrl = $base . $p['en_url'];
$title = $p[$lang][0]; $desc = $p[$lang][1];
$breadcrumb = [[$lang === 'en' ? 'menüiste' : 'menüiste', $lang === 'en' ? '/en' : '/']];
if ($key !== '/') $breadcrumb[] = [$title, $lang === 'en' ? $p['en_url'] : $key];

$jsonld = [];
if ($p['type'] === 'Product') {
    $jsonld[] = ['@context' => 'https://schema.org', '@type' => 'Product', 'name' => 'menüiste', 'description' => $desc,
        'offers' => [
            ['@type' => 'Offer', 'name' => $lang === 'en' ? 'Standard' : 'Standart', 'price' => '699', 'priceCurrency' => 'TRY'],
            ['@type' => 'Offer', 'name' => $lang === 'en' ? 'Professional' : 'Profesyonel', 'price' => '999', 'priceCurrency' => 'TRY'],
        ]];
}
if (!empty($p['howto'][$lang])) {
    $steps = [];
    foreach ($p['howto'][$lang] as $i => $st) $steps[] = ['@type' => 'HowToStep', 'position' => $i + 1, 'name' => $st[0], 'text' => $st[1]];
    $jsonld[] = ['@context' => 'https://schema.org', '@type' => 'HowTo', 'name' => $title, 'description' => $desc, 'step' => $steps];
}

$faq = $p['faq'][$lang] ?? null;
render_site($p['view'], $lang, [
    'title' => $title, 'desc' => $desc, 'type' => $p['type'],
    'canonical' => ($lang === 'en' ? $enUrl : $trUrl),
    'altUrl' => ($lang === 'en' ? $trUrl : $enUrl),
    'breadcrumb' => $breadcrumb, 'jsonld' => $jsonld, 'faq' => $faq,
], ['demoSlug' => $demoSlug, 'faq' => $faq]);
exit;
