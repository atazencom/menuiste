<?php
/* Pazarlama SEO layout. Beklenen: $lang, $t(), $meta[title,desc,canonical,altUrl,type,jsonld?,breadcrumb?,ogImage?], $view, $content?
   İçerik: phpapp/views/site/{$view}.php dahil edilir; $lang ve $t oradadır. */
$base = rtrim(PUBLIC_URL, '/');
$path = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
$canonical = $meta['canonical'] ?? ($base . $path);
$altUrl = $meta['altUrl'] ?? null; // diğer dil mutlak URL
$ogImage = $meta['ogImage'] ?? ($base . '/assets/img-og.png');
$demoSlug = $demoSlug ?? 'menuiste';
$demoUrl = '/r/' . $demoSlug;
$isEn = $lang === 'en';
$L = fn(string $tr, string $en): string => $isEn ? $en : $tr;
// Nav yolları (dile göre)
$nav = $isEn ? [
    'features' => '/en/features', 'pricing' => '/en/pricing', 'solutions' => '/en/solutions/restaurants',
    'blog' => '/en/blog', 'about' => '/en/about', 'contact' => '/en/contact', 'home' => '/en', 'demo' => '/en/demo',
] : [
    'features' => '/ozellikler', 'pricing' => '/fiyatlandirma', 'solutions' => '/cozumler/restoran',
    'blog' => '/blog', 'about' => '/hakkimizda', 'contact' => '/iletisim', 'home' => '/', 'demo' => '/demo',
];
// JSON-LD paketi — zengin yapılandırılmış veri (kuruluş, site, yazılım, breadcrumb, SSS)
$ld = [];
$ld[] = [
    '@context' => 'https://schema.org', '@type' => 'Organization', '@id' => $base . '/#org',
    'name' => 'menüiste', 'alternateName' => 'Menü İste', 'url' => $base . '/',
    'logo' => ['@type' => 'ImageObject', 'url' => $base . '/icon-512.png', 'width' => 512, 'height' => 512],
    'image' => $ogImage, 'description' => $t('foot_tagline'), 'email' => 'info@menuiste.com.tr',
    'foundingDate' => '2025',
    'areaServed' => ['@type' => 'Country', 'name' => 'Türkiye'],
    'contactPoint' => ['@type' => 'ContactPoint', 'email' => 'info@menuiste.com.tr', 'contactType' => 'customer support', 'availableLanguage' => ['Turkish', 'English']],
    'sameAs' => [],
];
$ld[] = [
    '@context' => 'https://schema.org', '@type' => 'WebSite', '@id' => $base . '/#website',
    'name' => 'menüiste', 'alternateName' => 'Menü İste', 'url' => $base . '/',
    'inLanguage' => $isEn ? 'en-US' : 'tr-TR', 'publisher' => ['@id' => $base . '/#org'],
];
$ld[] = [
    '@context' => 'https://schema.org', '@type' => 'SoftwareApplication',
    'name' => 'menüiste', 'applicationCategory' => 'BusinessApplication', 'operatingSystem' => 'Web, iOS, Android',
    'url' => $base . '/', 'description' => $t('foot_tagline'), 'inLanguage' => ['tr', 'en', 'de', 'ru', 'ar'],
    'offers' => [
        ['@type' => 'Offer', 'name' => $L('Standart', 'Standard'), 'price' => '699', 'priceCurrency' => 'TRY'],
        ['@type' => 'Offer', 'name' => $L('Profesyonel', 'Professional'), 'price' => '999', 'priceCurrency' => 'TRY'],
    ],
    'publisher' => ['@id' => $base . '/#org'],
];
if (!empty($meta['breadcrumb'])) {
    $items = [];
    foreach ($meta['breadcrumb'] as $i => $b) $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $b[0], 'item' => $base . $b[1]];
    $ld[] = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items];
}
if (!empty($meta['faq'])) {
    $q = [];
    foreach ($meta['faq'] as $f) $q[] = ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]];
    $ld[] = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $q];
}
if (!empty($meta['jsonld'])) foreach ($meta['jsonld'] as $extra) $ld[] = $extra;
?><!DOCTYPE html>
<html lang="<?= $isEn ? 'en' : 'tr' ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($meta['title']) ?></title>
<meta name="description" content="<?= e($meta['desc']) ?>">
<meta name="robots" content="index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1">
<meta name="theme-color" content="#c2410c">
<meta name="author" content="menüiste">
<meta name="publisher" content="menüiste">
<link rel="canonical" href="<?= e($canonical) ?>">
<?php if ($altUrl): ?>
<link rel="alternate" hreflang="<?= $isEn ? 'tr' : 'en' ?>" href="<?= e($altUrl) ?>">
<link rel="alternate" hreflang="<?= $isEn ? 'en' : 'tr' ?>" href="<?= e($canonical) ?>">
<link rel="alternate" hreflang="x-default" href="<?= e($isEn ? $altUrl : $canonical) ?>">
<?php endif; ?>
<meta property="og:type" content="<?= $meta['type'] === 'Article' ? 'article' : 'website' ?>">
<meta property="og:locale" content="<?= $isEn ? 'en_US' : 'tr_TR' ?>">
<meta property="og:site_name" content="menüiste">
<meta property="og:title" content="<?= e($meta['title']) ?>">
<meta property="og:description" content="<?= e($meta['desc']) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="<?= e($L('menüiste — QR menü ve sipariş sistemi', 'menüiste — QR menu & ordering system')) ?>">
<?php if ($meta['type'] === 'Article'): ?>
<?php if (!empty($meta['date'])): ?><meta property="article:published_time" content="<?= e($meta['date']) ?>">
<meta property="article:modified_time" content="<?= e($meta['dateMod'] ?? $meta['date']) ?>"><?php endif; ?>
<meta property="article:publisher" content="<?= e($base) ?>/">
<?php endif; ?>
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($meta['title']) ?>">
<meta name="twitter:description" content="<?= e($meta['desc']) ?>">
<meta name="twitter:image" content="<?= e($ogImage) ?>">
<meta name="twitter:image:alt" content="<?= e($L('menüiste — QR menü ve sipariş sistemi', 'menüiste — QR menu & ordering system')) ?>">
<link rel="icon" type="image/svg+xml" href="/favicon.svg">
<link rel="shortcut icon" href="/favicon.ico">
<script>(function(){try{if(localStorage.theme==='dark')document.documentElement.classList.add('dark')}catch(e){}})();</script>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@700;800&family=Outfit:wght@300;400;500;600;700;800&family=Caveat:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/zetan-tw.css?v=<?= @filemtime(PUBLIC_DIR.'/assets/css/zetan-tw.css') ?>">
<link rel="stylesheet" href="/assets/css/zetan-theme.css?v=<?= @filemtime(PUBLIC_DIR.'/assets/css/zetan-theme.css') ?>">
<script defer src="https://unpkg.com/lucide@0.462.0/dist/umd/lucide.min.js"></script>
<?php foreach ($ld as $block): ?>
<script type="application/ld+json"><?= json_encode($block, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php endforeach; ?>
<style>
  .site-body{font-family:'Outfit',sans-serif}
  .sec{padding:64px 0;position:relative;z-index:1}
  .wrap{max-width:1100px;margin:0 auto;padding:0 20px}
  .prose{max-width:760px}
  .prose h2{font-size:26px;font-weight:800;letter-spacing:-.02em;margin:34px 0 12px;color:var(--tw-prose,#2b2a30)}
  html.dark .prose h2{color:#fff}
  .prose h3{font-size:19px;font-weight:700;margin:24px 0 8px}
  .prose p,.prose li{font-size:16px;line-height:1.75;color:#57534e}
  html.dark .prose p,html.dark .prose li{color:#b8b2ac}
  .prose ul{margin:10px 0 10px 4px;list-style:none}
  .prose ul li{padding-left:26px;position:relative;margin-bottom:8px}
  .prose ul li::before{content:'';position:absolute;left:0;top:9px;width:14px;height:2px;border-radius:2px;background:#c2410c}
  .prose a{color:#c2410c;font-weight:600;text-decoration:none}.prose a:hover{text-decoration:underline}
  .kicker-line{display:inline-flex;align-items:center;gap:8px;font-size:11px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:#c2410c}
  .kicker-line::before,.kicker-line.two::after{content:'';width:22px;height:1px;background:rgba(194,65,12,.4)}
  .brand-wm{font-family:'Sora',sans-serif;font-weight:800;letter-spacing:-.02em;line-height:1;display:inline-block}
  .brand-wm .d{color:#c2410c}
  .snav{position:sticky;top:0;z-index:40;background:color-mix(in srgb,#faf9f7 88%,transparent);backdrop-filter:blur(14px);border-bottom:1px solid rgba(194,65,12,.1)}
  html.dark .snav{background:color-mix(in srgb,#1f2128 88%,transparent);border-color:rgba(255,255,255,.06)}
  .snav-in{display:flex;align-items:center;justify-content:space-between;height:62px}
  .snav a.nl{font-size:14.5px;font-weight:500;color:#57534e;text-decoration:none;padding:8px 11px;border-radius:9px}
  html.dark .snav a.nl{color:#b8b2ac}
  .snav a.nl:hover{background:rgba(194,65,12,.07);color:#c2410c}
  .snav a.nlic{display:inline-flex;align-items:center;gap:6px}
  .snav a.nlic i{width:15px;height:15px;opacity:.75}
  .langsw{display:inline-flex;align-items:center;gap:6px;font-weight:700}
  .langsw svg{border-radius:3px;box-shadow:0 0 0 1px rgba(0,0,0,.08)}
  .mobmenu a svg{border-radius:3px}
  .atazen-badge{display:inline-flex;align-items:center;gap:7px;margin-top:16px;text-decoration:none;color:#57534e;opacity:.9;transition:opacity .2s;white-space:nowrap}
  html.dark .atazen-badge{color:#cbd5e1}
  .sfoot a.atazen-badge{display:inline-flex}
  .atazen-badge:hover{opacity:1}
  .atazen-badge .alogo{width:46px;height:18px;flex:none;display:block}
  html.dark .atazen-badge .alogo{filter:invert(1) brightness(1.7)}
  .btn-ghost{border:1px solid rgba(194,65,12,.2);background:#fff;color:#2b2a30}
  html.dark .btn-ghost{background:transparent;color:#fff;border-color:rgba(255,255,255,.14)}
  .grid-feat{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
  @media(max-width:820px){.grid-feat{grid-template-columns:1fr}.snav .desktop{display:none!important}.iconbtn{display:inline-flex!important}.hero-grid{grid-template-columns:1fr!important;gap:28px!important}.sfoot-grid{grid-template-columns:1fr 1fr!important;gap:24px!important}.sfoot-grid>div:first-child{grid-column:1/-1}}
  @media(max-width:480px){.sfoot-grid{grid-template-columns:1fr!important}}
  .iconbtn{display:none;width:40px;height:40px;align-items:center;justify-content:center;border:1px solid rgba(194,65,12,.2);background:#fff;border-radius:10px;color:#2b2a30;cursor:pointer;text-decoration:none}
  html.dark .iconbtn{background:transparent;color:#fff;border-color:rgba(255,255,255,.14)}
  .iconbtn:hover{border-color:#c2410c;color:#c2410c}
  .themesw .ic-sun,.mm-theme .ic-sun{display:none}
  html.dark .themesw .ic-moon,html.dark .mm-theme .ic-moon{display:none}
  html.dark .themesw .ic-sun{display:block}
  html.dark .mm-theme .ic-sun{display:inline-block}
  @media(max-width:820px){.themesw{display:none!important}}
  .mobmenu .mm-theme{display:flex;align-items:center;gap:10px;width:100%;padding:13px 10px;border:0;background:transparent;border-radius:11px;color:#57534e;font-weight:600;font-size:16px;font-family:inherit;cursor:pointer;text-align:left;margin-top:2px}
  html.dark .mobmenu .mm-theme{color:#b8b2ac}
  .mobmenu .mm-theme:hover{background:rgba(194,65,12,.07)}
  /* Sağdan kayan mobil çekmece */
  .mob-backdrop{position:fixed;inset:0;z-index:59;background:rgba(20,15,12,.42);opacity:0;pointer-events:none;transition:opacity .25s;backdrop-filter:blur(2px)}
  body.mobmenu-open .mob-backdrop{opacity:1;pointer-events:auto}
  .mobmenu{position:fixed;top:0;right:0;bottom:0;z-index:60;width:min(84vw,320px);background:#faf9f7;transform:translateX(100%);transition:transform .3s cubic-bezier(.32,.72,.25,1);box-shadow:-18px 0 50px rgba(0,0,0,.22);padding:14px 16px calc(20px + env(safe-area-inset-bottom));display:flex;flex-direction:column;gap:2px;overflow-y:auto;visibility:hidden}
  body.mobmenu-open{overflow:hidden}
  body.mobmenu-open .mobmenu{transform:none;visibility:visible}
  html.dark .mobmenu{background:#1f2128}
  .mobmenu-head{display:flex;align-items:center;justify-content:space-between;padding:6px 6px 14px;margin-bottom:6px;border-bottom:1px solid rgba(194,65,12,.1)}
  .mobmenu-close{width:40px;height:40px;display:grid;place-items:center;border:1px solid rgba(194,65,12,.18);background:#fff;border-radius:11px;color:#57534e;cursor:pointer}
  html.dark .mobmenu-close{background:transparent;color:#fff;border-color:rgba(255,255,255,.14)}
  .mobmenu-close:hover{border-color:#c2410c;color:#c2410c}
  .mobmenu a{display:block;font-size:16px;font-weight:600;color:#2b2a30;text-decoration:none;padding:13px 10px;border-radius:11px}
  html.dark .mobmenu a{color:#fff}
  .mobmenu a:hover{background:rgba(194,65,12,.08);color:#c2410c}
  .mobmenu .div{height:1px;background:rgba(194,65,12,.1);margin:10px 4px}
  .mobmenu .mm-cta{display:flex;align-items:center;justify-content:center;gap:8px;height:48px;border-radius:12px;font-weight:700;margin-top:8px}
  .mobmenu .mm-login{border:1px solid rgba(194,65,12,.24);color:#2b2a30}
  html.dark .mobmenu .mm-login{color:#fff;border-color:rgba(255,255,255,.16)}
  .mobmenu .mm-start{background:#c2410c;color:#fff}
  .mobmenu .mm-lang{display:flex;align-items:center;gap:10px;color:#57534e;font-weight:600;margin-top:6px}
  html.dark .mobmenu .mm-lang{color:#b8b2ac}
  .fcard{background:#fff;border:1px solid #e7e5e1;border-radius:16px;padding:22px;box-shadow:0 4px 16px rgba(28,25,23,.05);transition:transform .18s,border-color .18s;text-decoration:none;display:block}
  html.dark .fcard{background:#1e1b19;border-color:#2e2a27}
  .fcard:hover{transform:translateY(-3px);border-color:rgba(194,65,12,.45)}
  .fcard .ic{width:42px;height:42px;border-radius:12px;background:rgba(194,65,12,.1);color:#c2410c;display:grid;place-items:center;margin-bottom:12px}
  .fcard h3{font-size:16.5px;font-weight:700;color:#2b2a30}
  html.dark .fcard h3{color:#fff}
  .fcard p{font-size:14px;color:#57534e;margin-top:6px}
  html.dark .fcard p{color:#b8b2ac}
  .sfoot{border-top:1px solid rgba(194,65,12,.1);padding:44px 0 30px;background:#fff}
  html.dark .sfoot{background:#1a1715;border-color:rgba(255,255,255,.06)}
  .sfoot h4{font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#a8a29e;margin-bottom:12px}
  .sfoot a{display:block;font-size:14px;color:#57534e;text-decoration:none;margin-bottom:8px}
  html.dark .sfoot a{color:#b8b2ac}
  .sfoot a:hover{color:#c2410c}
  .h1{font-size:clamp(30px,5vw,46px);font-weight:800;letter-spacing:-.03em;line-height:1.1;color:#2b2a30}
  html.dark .h1{color:#fff}
  .h1 .d{color:#c2410c}
  .lead{font-size:18px;line-height:1.65;color:#57534e;max-width:620px}
  html.dark .lead{color:#b8b2ac}
  .cta-band{background:linear-gradient(135deg,#c2410c,#7c2d12);border-radius:26px;padding:44px 30px;text-align:center;color:#fff;position:relative;overflow:hidden}
  .cta-band::before{content:'';position:absolute;inset:0;background-image:radial-gradient(rgba(255,255,255,.13) 1px,transparent 1px);background-size:20px 20px}
  .cta-band>*{position:relative}
  .faq-item{background:#fff;border:1px solid #e7e5e1;border-radius:14px;padding:2px 20px;box-shadow:0 3px 12px rgba(28,25,23,.04)}
  html.dark .faq-item{background:#1e1b19;border-color:#2e2a27}
  .faq-item summary{list-style:none;cursor:pointer;display:flex;align-items:center;justify-content:space-between;gap:14px;padding:18px 0;font-size:16.5px;font-weight:700;color:#2b2a30}
  html.dark .faq-item summary{color:#fff}
  .faq-item summary::-webkit-details-marker{display:none}
  .faq-ic{width:18px;height:18px;flex:none;color:#c2410c;transition:transform .2s}
  .faq-item[open] .faq-ic{transform:rotate(180deg)}
  .faq-a{padding:0 0 20px;font-size:15.5px;line-height:1.7;color:#57534e}
  html.dark .faq-a{color:#b8b2ac}
  @media (prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
</style>
</head>
<body class="site-body" style="background:#faf9f7">
<div class="backdrop-mesh"><div class="b3"></div></div>
<a href="#main" style="position:absolute;left:-999px" onfocus="this.style.left='10px'"><?= e($t('skip')) ?></a>

<header class="snav">
  <div class="wrap snav-in">
    <a href="<?= $nav['home'] ?>" aria-label="menüiste" class="brand-wm" style="font-size:22px;display:inline-flex;align-items:center;gap:8px"><?= brand_mark(26) ?><span>menü<span class="d">iste.</span></span></a>
    <nav class="desktop" style="display:flex;align-items:center;gap:2px">
      <a class="nl" href="<?= $nav['features'] ?>"><?= e($t('nav_features')) ?></a>
      <a class="nl" href="<?= $nav['solutions'] ?>"><?= e($t('nav_solutions')) ?></a>
      <a class="nl" href="<?= $nav['pricing'] ?>"><?= e($t('nav_pricing')) ?></a>
      <a class="nl" href="<?= $nav['demo'] ?>"><?= $L('Demo', 'Demo') ?></a>
      <a class="nl" href="<?= $nav['blog'] ?>"><?= e($t('nav_blog')) ?></a>
    </nav>
    <div style="display:flex;align-items:center;gap:8px">
      <a class="nl langsw" href="<?= e($altUrl ?? $t('lang_href')) ?>" title="<?= $isEn ? 'Türkçe' : 'English' ?>" aria-label="<?= $isEn ? 'Türkçe' : 'English' ?>"><?= flag_svg($isEn ? 'tr' : 'en', 20) ?><span><?= e($t('lang_label')) ?></span></a>
      <button type="button" class="iconbtn themesw" id="themeSw" aria-label="Koyu / açık tema" title="<?= $isEn ? 'Toggle theme' : 'Tema değiştir' ?>" style="display:inline-flex" onclick="(function(){var d=document.documentElement.classList.toggle('dark');try{localStorage.theme=d?'dark':'light';}catch(e){}})()">
        <svg class="ic-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
        <svg class="ic-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
      </button>
      <a class="lift btn-ghost desktop" href="/panel/login" style="height:38px;padding:0 15px;border-radius:10px;display:inline-flex;align-items:center;gap:6px;font-size:14px;font-weight:600;text-decoration:none"><i data-lucide="log-in" style="width:15px;height:15px"></i> <?= e($t('nav_login')) ?></a>
      <a class="lift btn-primary desktop" href="<?= $nav['contact'] ?>" style="height:38px;padding:0 16px;border-radius:10px;display:inline-flex;align-items:center;gap:6px;font-size:14px;font-weight:600;text-decoration:none"><i data-lucide="rocket" style="width:15px;height:15px"></i> <?= e($t('nav_start')) ?></a>
      <a class="iconbtn" href="/panel/login" aria-label="<?= e($t('nav_login')) ?>" title="<?= e($t('nav_login')) ?>"><i data-lucide="user-round" style="width:19px;height:19px"></i></a>
      <button class="iconbtn" id="mobtoggle" aria-label="Menü" aria-expanded="false" onclick="document.body.classList.toggle('mobmenu-open');this.setAttribute('aria-expanded',document.body.classList.contains('mobmenu-open'))">
        <i data-lucide="menu" style="width:20px;height:20px"></i>
      </button>
    </div>
  </div>
</header>
<!-- Mobil çekmece — header DIŞINDA (snav'ın backdrop-filter'ı fixed konumu hapsetmesin) -->
<div class="mob-backdrop" onclick="document.body.classList.remove('mobmenu-open')"></div>
<nav class="mobmenu" id="mobmenu" aria-label="<?= e($t('nav_features')) ?>">
  <div class="mobmenu-head">
    <span class="brand-wm" style="font-size:19px;display:inline-flex;align-items:center;gap:7px"><?= brand_mark(24) ?><span>menü<span class="d">iste.</span></span></span>
    <button type="button" class="mobmenu-close" aria-label="Kapat" onclick="document.body.classList.remove('mobmenu-open')"><i data-lucide="x" style="width:20px;height:20px"></i></button>
  </div>
  <a href="<?= $nav['features'] ?>"><?= e($t('nav_features')) ?></a>
  <a href="<?= $nav['solutions'] ?>"><?= e($t('nav_solutions')) ?></a>
  <a href="<?= $nav['pricing'] ?>"><?= e($t('nav_pricing')) ?></a>
  <a href="<?= $nav['demo'] ?>"><?= $L('Demo', 'Demo') ?></a>
  <a href="<?= $nav['blog'] ?>"><?= e($t('nav_blog')) ?></a>
  <a href="<?= $nav['about'] ?>"><?= e($t('nav_about')) ?></a>
  <div class="div"></div>
  <a class="mm-cta mm-login" href="/panel/login"><?= e($t('nav_login')) ?></a>
  <a class="mm-cta mm-start" href="<?= $nav['contact'] ?>"><?= e($t('nav_start')) ?></a>
  <a class="mm-lang" href="<?= e($altUrl ?? $t('lang_href')) ?>"><?= flag_svg($isEn ? 'tr' : 'en', 20) ?> <?= $isEn ? 'Türkçe' : 'English' ?></a>
  <button type="button" class="mm-theme" onclick="(function(){var d=document.documentElement.classList.toggle('dark');try{localStorage.theme=d?'dark':'light';}catch(e){}})()">
    <svg class="ic-moon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
    <svg class="ic-sun" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
    <span><?= $isEn ? 'Dark / light theme' : 'Koyu / açık tema' ?></span>
  </button>
</nav>

<main id="main">
<?php require VIEW_DIR . '/site/' . $view . '.php'; ?>

<!-- Ortak CTA bandı -->
<section class="sec"><div class="wrap"><div class="cta-band">
  <h2 style="font-size:clamp(24px,3.4vw,32px);font-weight:800;letter-spacing:-.02em"><?= e($t('cta_title')) ?></h2>
  <p style="margin-top:10px;opacity:.9;font-size:16px"><?= e($t('cta_sub')) ?></p>
  <div style="margin-top:22px;display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
    <a class="lift" href="<?= $nav['demo'] ?>" style="background:#fff;color:#c2410c;height:48px;padding:0 24px;border-radius:14px;display:inline-flex;align-items:center;gap:8px;font-weight:700;text-decoration:none"><?= $L('Ücretsiz Dene','Try for Free') ?> <i data-lucide="arrow-right" style="width:16px;height:16px"></i></a>
    <a class="lift" href="<?= $nav['contact'] ?>" style="background:rgba(255,255,255,.16);color:#fff;height:48px;padding:0 24px;border-radius:14px;display:inline-flex;align-items:center;font-weight:700;text-decoration:none;border:1px solid rgba(255,255,255,.3)"><?= e($t('nav_start')) ?></a>
  </div>
</div></div></section>
</main>

<footer class="sfoot">
  <div class="wrap sfoot-grid" style="display:grid;grid-template-columns:1.4fr 1fr 1fr 1fr;gap:28px">
    <div>
      <a href="<?= $nav['home'] ?>" class="brand-wm" style="font-size:22px;display:inline-flex;align-items:center;gap:8px"><?= brand_mark(26) ?><span>menü<span class="d">iste.</span></span></a>
      <p style="font-size:14px;color:#57534e;margin-top:12px;max-width:280px"><?= e($t('foot_tagline')) ?></p>
      <p style="font-size:13px;color:#a8a29e;margin-top:14px">info@menuiste.com.tr</p>
      <a href="https://atazen.com.tr" target="_blank" rel="noopener" class="atazen-badge" title="Atazen">
        <span style="font-size:12px;color:#a8a29e"><?= $L('bir','an') ?></span>
        <img src="/assets/atazen.svg" alt="Atazen" width="46" height="18" class="alogo">
        <span style="font-size:12px;color:#a8a29e"><?= $L('markasıdır','brand') ?></span>
      </a>
    </div>
    <div>
      <h4><?= e($t('foot_product')) ?></h4>
      <a href="<?= $nav['features'] ?>"><?= e($t('nav_features')) ?></a>
      <a href="<?= $nav['pricing'] ?>"><?= e($t('nav_pricing')) ?></a>
      <a href="<?= $nav['solutions'] ?>"><?= e($t('nav_solutions')) ?></a>
      <a href="<?= $isEn ? '/en/how-to-make-a-qr-menu' : '/qr-menu-nasil-yapilir' ?>"><?= $L('QR Menü Nasıl Yapılır','How to Make a QR Menu') ?></a>
      <a href="<?= $isEn ? '/en/free-qr-menu' : '/ucretsiz-qr-menu' ?>"><?= $L('Ücretsiz QR Menü','Free QR Menu') ?></a>
      <a href="<?= $demoUrl ?>"><?= $L('Canlı Demo','Live Demo') ?></a>
    </div>
    <div>
      <h4><?= e($t('foot_company')) ?></h4>
      <a href="<?= $nav['about'] ?>"><?= e($t('nav_about')) ?></a>
      <a href="<?= $nav['blog'] ?>"><?= e($t('nav_blog')) ?></a>
      <a href="<?= $nav['contact'] ?>"><?= e($t('nav_contact')) ?></a>
      <a href="/panel/login"><?= e($t('nav_login')) ?></a>
    </div>
    <div>
      <h4><?= e($t('foot_legal')) ?></h4>
      <a href="/kvkk">KVKK</a>
      <a href="/gizlilik"><?= $L('Gizlilik','Privacy') ?></a>
      <a href="/kosullar"><?= $L('Koşullar','Terms') ?></a>
    </div>
  </div>
  <div class="wrap" style="margin-top:30px;padding-top:18px;border-top:1px solid rgba(194,65,12,.08);font-size:13px;color:#a8a29e">menüiste © <?= date('Y') ?> · <?= $L('Tüm hakları saklıdır.','All rights reserved.') ?></div>
</footer>
<script>window.lucide&&lucide.createIcons();document.addEventListener('DOMContentLoaded',function(){window.lucide&&lucide.createIcons()});</script>
</body>
</html>
