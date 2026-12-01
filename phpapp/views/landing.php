<?php
/* Platform tanıtım sayfası — Zetan tasarım sistemi (Teklifcim yapısal dili, terracotta).
   Değişkenler: $demoSlug, $demoName */
$demoUrl  = '/r/' . e($demoSlug);
$talep = $_GET['talep'] ?? '';
$siteBase = rtrim(PUBLIC_URL, '/');
$pageTitle = 'Menü İste — QR Menü & Sipariş Sistemi | Restoranlar için Dijital Menü';
$metaDesc  = 'Menü İste, restoranlar için dijital menü ve sipariş yönetim platformudur. Masaya özel QR kod ile sipariş alma, canlı sipariş takibi, 5 dilde menü ve baskıya hazır masa kartları. Kurulum gerektirmez.';

/* --- SSS verisi (ekranda + FAQPage JSON-LD'de) --- */
$sss = [
  ['Menü İste nedir, nasıl çalışır?',
   'Menü İste, restoranlar için QR menü ve sipariş platformudur. Her masaya özel QR kod yerleştirirsiniz; müşteriniz kodu okutur, karşılama ekranıyla menünüze girer ve masasından sipariş verir. Sipariş, masa numarasıyla birlikte canlı sipariş panonuza sesli bildirimle düşer.'],
  ['Kurulum veya ek cihaz gerekiyor mu?',
   'Hayır. Menü İste tamamen web tabanlıdır; uygulama indirmek, POS cihazı ya da özel donanım almak gerekmez. Panele tarayıcıdan girer, menünüzü oluşturur, sistemin hazırladığı masa kartlarını yazdırıp masalara koyarsınız. Müşteri tarafında da uygulama gerekmez, her telefonda çalışır.'],
  ['Mevcut POS / adisyon sistemimle çakışır mı?',
   'Çakışmaz. Menü İste siparişi masadan alıp mutfağa ileten katmandır; kasanızı ve adisyon düzeninizi değiştirmez. Siparişleri canlı panodan takip eder, ödemeyi her zamanki gibi kendi yönteminizle alırsınız. Komisyon ya da ciro payı yoktur.'],
  ['Menü kaç dilde gösterilebilir?',
   'Menünüz Türkçe, İngilizce, Almanca, Rusça ve Arapça olmak üzere 5 dilde yayınlanabilir. Çevirileri panelden girersiniz; müşteri karşılama ekranında dilini seçer ve tüm menüyü kendi dilinde görür.'],
  ['Kalori ve alerjen zorunluluğunu karşılıyor mu?',
   'Dijital menü kullanımı hızla yaygınlaşıyor ve masada QR menü artık müşterinin beklediği bir standart haline geldi. Menü İste ile geçiş dakikalar sürer: menünüzü kurar, kartları yazdırır, aynı gün siparişleri karşılamaya başlarsınız. Önce demo restoranı inceleyip karar verebilirsiniz.'],
];

/* --- JSON-LD: Organization + WebSite + FAQPage --- */
$_ldFlags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE;
$jsonld = [
  [
    '@context' => 'https://schema.org',
    '@type'    => 'Organization',
    'name'     => 'Menü İste',
    'url'      => $siteBase . '/',
    'logo'     => $siteBase . '/favicon.ico',
    'description' => 'Restoranlar için QR menü ve sipariş platformu.',
  ],
  [
    '@context' => 'https://schema.org',
    '@type'    => 'WebSite',
    'name'     => 'Menü İste',
    'url'      => $siteBase . '/',
    'inLanguage' => 'tr-TR',
  ],
  [
    '@context' => 'https://schema.org',
    '@type'    => 'FAQPage',
    'mainEntity' => array_map(fn($q) => [
      '@type' => 'Question',
      'name'  => $q[0],
      'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q[1]],
    ], $sss),
  ],
];
?><!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($metaDesc) ?>">
<meta name="theme-color" content="#c2410c">
<meta name="robots" content="index,follow">
<link rel="canonical" href="<?= e($siteBase) ?>/">
<meta property="og:type" content="website">
<meta property="og:locale" content="tr_TR">
<meta property="og:site_name" content="Menü İste">
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:description" content="<?= e($metaDesc) ?>">
<meta property="og:url" content="<?= e($siteBase) ?>/">
<meta property="og:image" content="<?= e($siteBase) ?>/uploads/ornek-kofte.jpg">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($pageTitle) ?>">
<meta name="twitter:description" content="<?= e($metaDesc) ?>">
<link rel="icon" type="image/svg+xml" href="/favicon.svg">
<link rel="shortcut icon" href="/favicon.ico">
<script>(function(){try{if(localStorage.theme==='dark')document.documentElement.classList.add('dark')}catch(e){}})();</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@700;800&family=Outfit:wght@300;400;500;600;700;800&family=Caveat:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/zetan-tw.css?v=<?= @filemtime(PUBLIC_DIR . '/assets/css/zetan-tw.css') ?>">
<link rel="stylesheet" href="/assets/css/zetan-theme.css?v=<?= @filemtime(PUBLIC_DIR . '/assets/css/zetan-theme.css') ?>">
<script defer src="https://unpkg.com/lucide@0.462.0/dist/umd/lucide.min.js"></script>
<script type="application/ld+json"><?= json_encode($jsonld, $_ldFlags) ?></script>
<style>
  /* Sayfa-özel dokunuşlar (Zetan sınıflarının üzerine) */
  summary::-webkit-details-marker{display:none}
  .reveal{opacity:0;transform:translateY(14px);transition:opacity .5s cubic-bezier(.16,1,.3,1),transform .5s cubic-bezier(.16,1,.3,1)}
  .reveal.vis{opacity:1;transform:none}
  .phone-tilt{transform:rotate(1.6deg)}
  @media (prefers-reduced-motion: reduce){.reveal{opacity:1;transform:none}}
  @media (max-width:639px){.nav-demo-full{display:none}}
  @media (min-width:640px){.nav-login-mob{display:none}}
  .paket-kutu:has(input:checked){border-color:rgb(194 65 12);background:rgb(194 65 12 / .08);box-shadow:0 0 0 3px rgb(194 65 12 / .1)}
  @media (min-width:640px){.nav-demo-short{display:none}}
</style>
</head>
<body class="font-outfit">
<div class="backdrop-mesh"><div class="b3"></div></div>

<!-- NAV -->
<header id="nav" class="nav-bar fixed top-0 inset-x-0 z-40">
  <div class="max-w-6xl mx-auto px-5 sm:px-8 h-16 flex items-center justify-between">
    <a href="/" class="flex items-center gap-2"><span class="brand-wm text-xl font-extrabold text-app-dark dark:text-white">menü<span class="d text-primary">iste.</span></span><span class="beta-pill hidden sm:inline-flex" style="white-space:nowrap">QR MENÜ</span></a>
    <nav class="hidden lg:flex items-center gap-8 text-sm">
      <a href="#ozellikler" class="nav-link">Özellikler</a>
      <a href="#nasil" class="nav-link">Nasıl Çalışır</a>
      <a href="#fiyatlar" class="nav-link">Fiyatlar</a>
      <a href="#sss" class="nav-link">SSS</a>
      <a href="<?= $demoUrl ?>" class="nav-link">Demo</a>
    </nav>
    <div class="flex items-center gap-2">
      <button data-theme-toggle class="w-10 h-10 grid place-items-center rounded-full glass text-secondary dark:text-darkSecondary hover:text-primary transition" aria-label="Tema değiştir"><i data-lucide="moon" class="w-4 h-4"></i></button>
      <a href="/panel/login" class="hidden sm:inline-flex items-center h-10 px-4 rounded-full btn-ghost text-sm font-semibold">Firma Girişi</a>
      <a href="/panel/login" class="nav-login-mob w-10 h-10 grid place-items-center rounded-full glass text-secondary dark:text-darkSecondary" title="Firma Girişi" aria-label="Firma Girişi"><i data-lucide="log-in" class="w-4 h-4"></i></a>
      <a href="<?= $demoUrl ?>" class="lift btn-primary h-10 px-4 rounded-full inline-flex items-center gap-1.5 text-sm font-semibold" style="white-space:nowrap"><span class="nav-demo-full">Demoyu İncele</span><span class="nav-demo-short">Demo</span> <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
    </div>
  </div>
</header>

<!-- HERO -->
<section class="relative z-10 pt-28 sm:pt-32 pb-16 lg:pb-24 overflow-hidden">
  <div class="deco-ring" style="width:420px;height:420px;top:10%;right:-140px;opacity:.5"></div>
  <div class="deco-ring" style="width:260px;height:260px;bottom:-60px;left:-90px;opacity:.35;animation-delay:2s"></div>
  <div class="max-w-6xl mx-auto px-5 sm:px-8 grid md:grid-cols-2 gap-12 items-center">
    <div class="animate-slide-up">
      <span class="tag-pill mb-6"><span class="inline-flex w-5 h-5 rounded-full bg-primary/15 items-center justify-center"><i data-lucide="qr-code" class="w-3 h-3 text-primary"></i></span> Yeni gıda yönetmeliğine hazır: kalori &amp; alerjen bilgisi</span>
      <h1 class="text-app-dark dark:text-white font-bold leading-[1.08] tracking-tight text-[38px] sm:text-5xl lg:text-6xl">QR kod ile dijital menü ve <span class="hand-accent">sipariş yönetimi</span><span class="text-primary">.</span></h1>
      <p class="mt-6 text-base sm:text-lg leading-relaxed text-secondary dark:text-darkSecondary max-w-xl">Müşterileriniz masadaki QR kodu okutarak menünüze ulaşır ve <b class="text-app-dark dark:text-white">siparişini doğrudan iletir</b>. Siparişler, masa bilgisiyle birlikte <b class="text-app-dark dark:text-white">canlı sipariş panonuza</b> anlık olarak düşer.</p>
      <div class="mt-8 flex flex-col sm:flex-row sm:items-center gap-3">
        <a href="<?= $demoUrl ?>" class="lift btn-primary rounded-2xl px-7 inline-flex items-center justify-center gap-2 font-semibold" style="height:54px"><i data-lucide="scan-line" class="w-5 h-5"></i> Demoyu İncele</a>
        <a href="/panel/login" class="btn-ghost lift rounded-2xl px-7 inline-flex items-center justify-center gap-1.5 font-semibold text-sm" style="height:54px">Firma Girişi <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
      </div>
      <div class="mt-7 flex flex-wrap gap-x-5 gap-y-2.5">
        <span class="trust-item"><span class="check"><i data-lucide="check" class="w-3 h-3"></i></span> Kurulum gerekmez</span>
        <span class="trust-item"><span class="check"><i data-lucide="check" class="w-3 h-3"></i></span> 5 dilde menü</span>
        <span class="trust-item"><span class="check"><i data-lucide="check" class="w-3 h-3"></i></span> Canlı sipariş panosu</span>
        <span class="trust-item"><span class="check"><i data-lucide="check" class="w-3 h-3"></i></span> Her telefonda çalışır</span>
      </div>
    </div>
    <div class="animate-slide-up flex justify-center" style="animation-delay:.12s">
      <div class="glass-card rounded-3xl shadow-app-xl phone-tilt overflow-hidden w-full" style="max-width:300px;padding:10px" aria-hidden="true">
        <div class="rounded-2xl overflow-hidden border border-primary/10">
          <div class="text-center py-4 px-4 glass-solid border-b border-primary/10">
            <span class="inline-flex w-11 h-11 rounded-full btn-primary items-center justify-center text-white font-extrabold text-lg"><?= e(mb_substr($demoName, 0, 1, 'UTF-8')) ?></span>
            <div class="mt-1 font-bold text-app-dark dark:text-white text-base"><?= e($demoName) ?></div>
            <div class="text-xs text-secondary dark:text-darkSecondary">Masa 4 · Hoş geldiniz</div>
          </div>
          <div class="flex gap-1.5 p-3 overflow-hidden">
            <span class="text-[11px] font-bold text-white btn-primary px-3 py-1 rounded-full whitespace-nowrap">Çorbalar</span>
            <span class="text-[11px] font-semibold text-secondary dark:text-darkSecondary glass px-3 py-1 rounded-full whitespace-nowrap">Ana Yemekler</span>
            <span class="text-[11px] font-semibold text-secondary dark:text-darkSecondary glass px-3 py-1 rounded-full whitespace-nowrap">İçecekler</span>
          </div>
          <?php foreach ([
            ['ornek-mercimek.jpg', 'Mercimek Çorbası', 'Tereyağlı, limon eşliğinde', '85 ₺'],
            ['ornek-kofte.jpg', 'Izgara Köfte', 'Pilav ve közlenmiş biber ile', '260 ₺'],
            ['ornek-ayran.jpg', 'Ayran', 'Açık, köpüklü', '30 ₺'],
          ] as [$img, $ad, $alt, $fiyat]): ?>
          <div class="flex items-center gap-2.5 glass-solid rounded-xl p-2 mb-2" style="margin-left:10px;margin-right:10px">
            <img src="/uploads/<?= $img ?>" alt="" loading="lazy" class="w-11 h-11 rounded-lg" style="object-fit:cover">
            <div class="flex-1"><b class="block text-xs text-app-dark dark:text-white"><?= $ad ?></b><small class="block text-[10px] text-secondary dark:text-darkSecondary mt-0.5"><?= $alt ?></small></div>
            <span class="text-xs font-bold text-primary whitespace-nowrap"><?= $fiyat ?></span>
          </div>
          <?php endforeach; ?>
          <div class="btn-primary text-white text-center text-xs font-semibold rounded-xl py-2.5 mb-3" style="margin-left:10px;margin-right:10px">Sipariş Ver · 375 ₺</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ÖZELLİKLER -->
<section id="ozellikler" class="relative z-10 py-16 sm:py-24 glass border-y border-primary/10">
  <div class="max-w-6xl mx-auto px-5 sm:px-8">
    <div class="text-center max-w-2xl mx-auto mb-12">
      <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[.18em] text-primary uppercase"><span class="w-6 h-px bg-primary/40"></span> Özellikler <span class="w-6 h-px bg-primary/40"></span></span>
      <h2 class="mt-4 text-app-dark dark:text-white font-bold text-[30px] sm:text-4xl tracking-tight">Menünün ötesinde, <span class="hand-accent">eksiksiz bir sistem</span></h2>
      <p class="mt-4 text-secondary dark:text-darkSecondary">Menü İste yalnızca menü görüntülemez; sipariş alma, mutfağa iletim ve servis taleplerini tek platformda yönetir.</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php foreach ([
        ['qr-code','Masaya özel QR ile sipariş','Her masa için ayrı QR kod oluşturulur. Siparişler, masa bilgisiyle birlikte doğrudan panele iletilir.'],
        ['bell-ring','Canlı sipariş panosu','Siparişler Yeni, Hazırlanıyor ve Servis Edildi aşamalarıyla takip edilir. Sesli bildirim desteklidir; müşteri de sipariş durumunu telefonundan izleyebilir.'],
        ['globe','5 dilde menü','Türkçe, İngilizce, Almanca, Rusça ve Arapça desteklenir. Çeviriler panel üzerinden yönetilir; müşteri menüyü kendi dilinde görüntüler.'],
        ['concierge-bell','Garson & hesap çağırma','Müşteri tek dokunuşla garson çağırabilir veya hesap talep edebilir. Talep, masa bilgisiyle panele anında iletilir.'],
        ['palette','Markanıza uygun tema','Logonuzu, karşılama mesajınızı ve kurumsal renginizi tanımlayın; menü ve masa kartları markanızla uyumlu yayınlanır.'],
        ['printer','Baskıya hazır masa kartları','Sistem, her masa için baskıya hazır QR kartı üretir. Kartlar doğrudan panelden yazdırılabilir.'],
      ] as [$ic,$h,$p]): ?>
      <div class="glass-card rounded-app p-6 lift reveal">
        <div class="w-11 h-11 rounded-xl bg-primary/10 grid place-items-center mb-4"><i data-lucide="<?= $ic ?>" class="w-5 h-5 text-primary"></i></div>
        <h3 class="font-bold text-app-dark dark:text-white mb-1"><?= e($h) ?></h3>
        <p class="text-sm text-secondary dark:text-darkSecondary"><?= e($p) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- NASIL ÇALIŞIR -->
<section id="nasil" class="relative z-10 py-16 sm:py-24">
  <div class="max-w-6xl mx-auto px-5 sm:px-8">
    <div class="text-center max-w-2xl mx-auto mb-12">
      <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[.18em] text-primary uppercase"><span class="w-6 h-px bg-primary/40"></span> 3 Adım <span class="w-6 h-px bg-primary/40"></span></span>
      <h2 class="mt-4 text-app-dark dark:text-white font-bold text-[30px] sm:text-4xl tracking-tight">Üç adımda kullanıma hazır</h2>
      <p class="mt-4 text-secondary dark:text-darkSecondary">Teknik bilgi gerektirmez; kurulum üç adımda tamamlanır.</p>
    </div>
    <div class="grid md:grid-cols-3 gap-6">
      <?php foreach ([
        ['utensils','Menünüzü kurun','Kategori ve ürünlerinizi fotoğraflarıyla ekleyin; dilerseniz 5 dilde çevirilerini tanımlayın.'],
        ['printer','Kartları yazdırın','Sistem her masa için özel QR kartını hazırlar; yazdırıp masalara yerleştirmeniz yeterlidir.'],
        ['chef-hat','Siparişleri karşılayın','Müşterileriniz sipariş vermeye başlar; siparişleri canlı pano üzerinden yönetirsiniz.'],
      ] as $i=>[$ic,$h,$p]): ?>
      <div class="glass-solid rounded-app p-6 relative lift reveal">
        <div class="absolute -top-4 left-6 w-9 h-9 rounded-xl btn-primary grid place-items-center text-white font-bold"><?= $i+1 ?></div>
        <div class="mt-3 w-11 h-11 rounded-xl bg-primary/10 grid place-items-center mb-3"><i data-lucide="<?= $ic ?>" class="w-5 h-5 text-primary"></i></div>
        <h3 class="font-bold text-app-dark dark:text-white mb-1"><?= e($h) ?></h3>
        <p class="text-sm text-secondary dark:text-darkSecondary"><?= e($p) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- NEDEN MENUISTE -->
<section class="relative z-10 py-16 sm:py-24 glass border-y border-primary/10">
  <div class="max-w-6xl mx-auto px-5 sm:px-8">
    <div class="text-center max-w-2xl mx-auto mb-12">
      <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[.18em] text-primary uppercase"><span class="w-6 h-px bg-primary/40"></span> Neden Menü İste <span class="w-6 h-px bg-primary/40"></span></span>
      <h2 class="mt-4 text-app-dark dark:text-white font-bold text-[30px] sm:text-4xl tracking-tight">Restoranlar için tasarlandı</h2>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <?php foreach ([
        ['package','Tek pakette her şey','Dijital menü, sipariş yönetimi, servis çağrıları, masa kartları ve çok dilli yayın tek sistemde sunulur.'],
        ['percent','Komisyon yok','Ciro üzerinden komisyon alınmaz; siparişler işletmeniz ile müşteriniz arasında gerçekleşir.'],
        ['zap','Dakikalar içinde yayında','Ek cihaz veya entegrasyon gerektirmez; menünüz tanımlandığı gün kullanıma alınır.'],
        ['store','Kendi markanızla','Menü, tamamen işletmenizin kimliğiyle yayınlanır; logonuz, renkleriniz ve karşılama mesajınız esas alınır.'],
      ] as [$ic,$h,$p]): ?>
      <div class="glass-solid rounded-app p-6 lift reveal">
        <div class="w-11 h-11 rounded-xl bg-primary/10 grid place-items-center mb-4"><i data-lucide="<?= $ic ?>" class="w-5 h-5 text-primary"></i></div>
        <h3 class="font-bold text-app-dark dark:text-white mb-1"><?= e($h) ?></h3>
        <p class="text-sm text-secondary dark:text-darkSecondary"><?= e($p) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<!-- FİYATLANDIRMA -->
<section id="fiyatlar" class="relative z-10 py-16 lg:py-24 border-t border-primary/10">
  <div class="max-w-6xl mx-auto px-5 sm:px-8">
    <div class="text-center max-w-2xl mx-auto mb-12">
      <span class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-primary"><span class="w-6 h-px bg-primary/40"></span> Fiyatlandırma <span class="w-6 h-px bg-primary/40"></span></span>
      <h2 class="mt-4 text-app-dark dark:text-white font-bold text-[30px] sm:text-4xl tracking-tight">Aylık, <span class="hand-accent">net fiyatlar</span></h2>
      <p class="mt-4 text-secondary dark:text-darkSecondary">Gizli ücret ve komisyon yoktur; dilediğiniz zaman iptal edebilirsiniz.</p>
    </div>
    <div class="grid md:grid-cols-2 gap-6 items-stretch" style="max-width:760px;margin-inline:auto">
      <?php foreach ([
        ['standart', 'Standart', '699', false, 'Dijital menüye geçmek isteyen işletmeler için.', [
          'Dijital QR menü (5 dil)', 'Masaya özel QR kartları (4 şablon)', 'Marka teması ve karşılama ekranı', 'Sınırsız kategori ve ürün',
        ]],
        ['profesyonel', 'Profesyonel', '999', true, 'Siparişi masadan almak isteyen işletmeler için.', [
          'Standart paketteki her şey', 'Masadan sipariş + canlı pano (sesli)', 'Garson ve hesap çağırma', 'Sipariş geçmişi ve ciro raporu', 'Öncelikli destek',
        ]],
      ] as [$pk, $ad, $fiyat, $populer, $aciklama, $maddeler]): ?>
      <div class="relative <?= $populer ? 'glass-card' : 'glass-solid' ?> rounded-app p-7 lift reveal flex flex-col <?= $populer ? 'border-primary/40' : '' ?>" <?= $populer ? 'style="border-width:1.5px"' : '' ?>>
        <?php if ($populer): ?><span class="absolute -top-3.5 left-1/2 -translate-x-1/2 btn-primary text-[11px] font-bold uppercase tracking-wider px-3 py-1 rounded-full" style="white-space:nowrap">En Çok Tercih Edilen</span><?php endif; ?>
        <h3 class="font-bold text-app-dark dark:text-white text-lg"><?= e($ad) ?></h3>
        <p class="text-sm text-secondary dark:text-darkSecondary mt-1"><?= e($aciklama) ?></p>
        <div class="mt-5 flex items-baseline gap-1.5">
          <span class="text-4xl font-extrabold text-app-dark dark:text-white"><?= e($fiyat) ?> ₺</span>
          <span class="text-sm text-secondary dark:text-darkSecondary">/ ay</span>
        </div>
        <ul class="mt-6 flex-1 flex flex-col gap-2.5">
          <?php foreach ($maddeler as $md): ?>
          <li class="trust-item" style="font-size:14px"><span class="check"><i data-lucide="check" class="w-3 h-3"></i></span> <?= e($md) ?></li>
          <?php endforeach; ?>
        </ul>
        <a href="#kayit" data-paket="<?= e($pk) ?>" class="paket-sec lift mt-7 h-11 rounded-app inline-flex items-center justify-center gap-2 text-sm font-semibold <?= $populer ? 'btn-primary' : 'btn-ghost' ?>">Başvur <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
      </div>
      <?php endforeach; ?>
    </div>
    <p class="text-center text-xs text-secondary dark:text-darkSecondary mt-6">Fiyatlara KDV dahil değildir. Kurulum ücreti alınmaz.</p>
  </div>
</section>

<!-- SSS -->
<section id="sss" class="relative z-10 py-16 sm:py-24">
  <div class="max-w-3xl mx-auto px-5 sm:px-8">
    <div class="text-center max-w-2xl mx-auto mb-12">
      <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[.18em] text-primary uppercase"><span class="w-6 h-px bg-primary/40"></span> SSS <span class="w-6 h-px bg-primary/40"></span></span>
      <h2 class="mt-4 text-app-dark dark:text-white font-bold text-[30px] sm:text-4xl tracking-tight">Sık sorulan sorular</h2>
      <p class="mt-4 text-secondary dark:text-darkSecondary">QR menü, sipariş sistemi ve kurulum hakkında merak edilenler.</p>
    </div>
    <div class="space-y-4">
      <?php foreach ($sss as $i => [$soru, $cevap]): ?>
      <details class="glass-solid rounded-app p-5 sm:p-6 group" <?= $i===0?'open':'' ?>>
        <summary class="flex items-center justify-between gap-4 cursor-pointer list-none font-bold text-app-dark dark:text-white">
          <span><?= e($soru) ?></span>
          <i data-lucide="chevron-down" class="w-5 h-5 text-primary shrink-0 transition-transform group-open:rotate-180"></i>
        </summary>
        <p class="mt-3 text-sm leading-relaxed text-secondary dark:text-darkSecondary"><?= e($cevap) ?></p>
      </details>
      <?php endforeach; ?>
    </div>
    <div class="mt-8 text-center text-sm text-secondary dark:text-darkSecondary">
      Hemen görün: <a href="<?= $demoUrl ?>" class="text-primary font-semibold hover:underline">demo restoranı inceleyin</a> ·
      <a href="/panel/login" class="text-primary font-semibold hover:underline">firma girişi</a>
    </div>
  </div>
</section>


<!-- KAYIT TALEBİ -->
<section id="kayit" class="relative z-10 py-16 lg:py-24 border-t border-primary/10">
  <div class="max-w-6xl mx-auto px-5 sm:px-8 grid lg:grid-cols-2 gap-10 items-start">
    <div class="reveal">
      <span class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-primary"><span class="w-6 h-px bg-primary/40"></span> Kayıt Talebi</span>
      <h2 class="mt-4 text-app-dark dark:text-white font-bold text-[30px] sm:text-4xl tracking-tight">Restoranınız için <span class="hand-accent">başvurun</span></h2>
      <p class="mt-4 text-secondary dark:text-darkSecondary leading-relaxed">Formu doldurun; ekibimiz aynı gün içinde sizinle iletişime geçsin, restoranınızı birlikte açalım. Başvuru ücretsizdir ve herhangi bir yükümlülük doğurmaz.</p>
      <div class="mt-6 flex flex-col gap-3">
        <span class="trust-item"><span class="check"><i data-lucide="check" class="w-3 h-3"></i></span> Kurulum ve menü aktarımında destek</span>
        <span class="trust-item"><span class="check"><i data-lucide="check" class="w-3 h-3"></i></span> Aynı gün kullanıma hazır</span>
        <span class="trust-item"><span class="check"><i data-lucide="check" class="w-3 h-3"></i></span> Dilediğiniz an iptal hakkı</span>
      </div>
    </div>
    <div class="glass-card rounded-app p-7 reveal">
      <?php if ($talep === 'ok'): ?>
        <div class="mb-5 px-4 py-3 rounded-xl bg-primary/10 text-primary text-sm font-semibold flex items-center gap-2"><i data-lucide="check-circle" class="w-4 h-4"></i> Talebiniz alındı. En kısa sürede sizinle iletişime geçeceğiz.</div>
      <?php elseif ($talep === 'eksik'): ?>
        <div class="mb-5 px-4 py-3 rounded-xl bg-danger/10 text-danger text-sm font-semibold">Lütfen ad, restoran adı ve telefon alanlarını doldurun.</div>
      <?php endif; ?>
      <form method="post" action="/kayit-talebi" class="grid sm:grid-cols-2 gap-4">
        <input type="text" name="website" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px" aria-hidden="true">
        <div class="field-wrap"><i data-lucide="user" class="ic"></i><input class="float-input" type="text" name="name" id="ktName" placeholder=" " required><label for="ktName">Ad Soyad</label></div>
        <div class="field-wrap"><i data-lucide="store" class="ic"></i><input class="float-input" type="text" name="restaurant_name" id="ktRest" placeholder=" " required><label for="ktRest">Restoran adı</label></div>
        <div class="field-wrap"><i data-lucide="phone" class="ic"></i><input class="float-input" type="tel" name="phone" id="ktPhone" placeholder=" " required><label for="ktPhone">Telefon</label></div>
        <div class="field-wrap"><i data-lucide="mail" class="ic"></i><input class="float-input" type="email" name="email" id="ktMail" placeholder=" "><label for="ktMail">E-posta (isteğe bağlı)</label></div>
        <div class="sm:col-span-2">
          <label class="block text-xs font-semibold uppercase tracking-wider text-secondary dark:text-darkSecondary mb-2">Paket tercihi</label>
          <div class="grid gap-2" id="ktPaketler" style="grid-template-columns:repeat(2,1fr)">
            <?php foreach ([['standart','Standart','699 ₺'],['profesyonel','Profesyonel','999 ₺']] as [$pv,$pl,$pf]): ?>
            <label class="paket-kutu cursor-pointer rounded-app border border-primary/15 bg-white/60 dark:bg-white/5 px-3 py-2.5 text-center transition">
              <input type="radio" name="package" value="<?= $pv ?>" class="sr-only" <?= $pv === 'profesyonel' ? 'checked' : '' ?>>
              <span class="block text-sm font-semibold text-app-dark dark:text-white"><?= $pl ?></span>
              <span class="block text-[11px] text-secondary dark:text-darkSecondary"><?= $pf ?>/ay</span>
            </label>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="sm:col-span-2 field-wrap no-ic"><textarea class="float-input" name="message" id="ktMsg" placeholder=" " rows="2" style="padding-left:14px;resize:none"></textarea><label for="ktMsg" style="left:14px">Eklemek istedikleriniz (isteğe bağlı)</label></div>
        <label class="sm:col-span-2 flex items-start gap-2.5 cursor-pointer text-xs leading-relaxed text-secondary dark:text-darkSecondary">
          <input type="checkbox" name="kvkk_onay" value="1" required class="mt-0.5 w-4 h-4 shrink-0" style="accent-color:#c2410c">
          <span>Kişisel verilerimin işlenmesine ilişkin <a href="/kvkk" target="_blank" class="text-primary font-semibold hover:underline">KVKK Aydınlatma Metni</a>'ni okudum, kabul ediyorum.</span>
        </label>
        <button type="submit" class="sm:col-span-2 lift btn-primary h-12 rounded-app inline-flex items-center justify-center gap-2 font-semibold">Kayıt Talebi Gönder <i data-lucide="send" class="w-4 h-4"></i></button>
      </form>
    </div>
  </div>
</section>

<!-- CTA BANDI -->
<section class="relative z-10 border-t border-primary/10" aria-label="Demoyu inceleyin">
  <div class="max-w-6xl mx-auto px-5 sm:px-8 py-8">
    <div class="glass-solid rounded-3xl px-6 py-6 sm:px-8 sm:py-7 flex flex-col sm:flex-row items-center gap-5 sm:gap-6 text-center sm:text-left reveal">
      <div class="flex-1">
        <h2 class="text-xl sm:text-2xl font-bold text-app-dark dark:text-white mb-1.5">İşletmenizi dijital menüye taşıyın</h2>
        <div class="flex flex-wrap justify-center sm:justify-start gap-x-4 gap-y-1.5">
          <span class="trust-item"><span class="check"><i data-lucide="check" class="w-3 h-3"></i></span> Kurulum gerekmez</span>
          <span class="trust-item"><span class="check"><i data-lucide="check" class="w-3 h-3"></i></span> Komisyon yok</span>
          <span class="trust-item"><span class="check"><i data-lucide="check" class="w-3 h-3"></i></span> Dakikalar içinde yayında</span>
        </div>
      </div>
      <a href="<?= $demoUrl ?>" class="lift btn-primary h-12 px-7 rounded-2xl text-white font-semibold text-base inline-flex items-center justify-center gap-2 whitespace-nowrap shrink-0">Demoyu İncele <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="relative z-10 border-t border-primary/10 py-8">
  <div class="max-w-6xl mx-auto px-5 sm:px-8 flex items-center justify-between gap-4 flex-wrap text-sm text-secondary dark:text-darkSecondary">
    <div>© <?= date('Y') ?> <b class="brand-wm text-app-dark dark:text-white">menü<span class="d text-primary">iste.</span></b> · QR Menü &amp; Sipariş Platformu</div>
    <div class="flex gap-5 flex-wrap">
      <a href="<?= $demoUrl ?>" class="hover:text-primary">Demo</a>
      <a href="/panel/login" class="hover:text-primary">Firma Girişi</a>
      <a href="/gizlilik" class="hover:text-primary">Gizlilik</a>
      <a href="/kvkk" class="hover:text-primary">KVKK</a>
      <a href="/kosullar" class="hover:text-primary">Koşullar</a>
    </div>
  </div>
</footer>

<script>
  // lucide 'defer' ile yüklendiği için ilk çizimi DOM hazır olunca yap
  document.addEventListener('DOMContentLoaded', function(){ if(window.lucide) lucide.createIcons();
    // Fiyat kartındaki Başvur → ilgili paketi işaretle
    document.querySelectorAll('.paket-sec').forEach(function (a) {
      a.addEventListener('click', function () {
        var r = document.querySelector('#ktPaketler input[value="' + a.dataset.paket + '"]');
        if (r) r.checked = true;
      });
    }); });
  // Nav — scroll ile cam efekti
  var nav=document.getElementById('nav');
  window.addEventListener('scroll',function(){ nav.classList.toggle('scrolled', window.scrollY>20); });
  // Tema toggle (localStorage persist)
  document.querySelectorAll('[data-theme-toggle]').forEach(function(btn){
    btn.addEventListener('click', function(){
      var dark = document.documentElement.classList.toggle('dark');
      try{ localStorage.theme = dark ? 'dark':'light'; }catch(e){}
      this.innerHTML = '<i data-lucide="'+(dark?'sun':'moon')+'" class="w-4 h-4"></i>';
      if(window.lucide) lucide.createIcons();
    });
  });
  // Reveal — görünürlükte yumuşak giriş
  (function(){
    var els=document.querySelectorAll('.reveal');
    if(!('IntersectionObserver' in window)){ els.forEach(function(el){el.classList.add('vis');}); return; }
    var io=new IntersectionObserver(function(es){
      es.forEach(function(en){ if(en.isIntersecting){ en.target.classList.add('vis'); io.unobserve(en.target); } });
    },{rootMargin:'40px'});
    els.forEach(function(el){ io.observe(el); });
  })();
</script>
</body>
</html>
