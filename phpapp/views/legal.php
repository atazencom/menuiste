<?php
/* Hukuk sayfaları şablonu — Zetan tasarım sistemi (landing'in sade hali).
   Değişkenler: $title, $content (HTML), $subtitle (opsiyonel) */
$siteBase = rtrim(PUBLIC_URL, '/');
$pageTitle = $title . ' — Menü İste';
?><!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="Menü İste — <?= e($title) ?>">
<meta name="theme-color" content="#c2410c">
<meta name="robots" content="index,follow">
<link rel="icon" type="image/svg+xml" href="/favicon.svg">
<link rel="shortcut icon" href="/favicon.ico">
<script>(function(){try{if(localStorage.theme==='dark')document.documentElement.classList.add('dark')}catch(e){}})();</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@700;800&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/zetan-tw.css?v=<?= @filemtime(PUBLIC_DIR . '/assets/css/zetan-tw.css') ?>">
<link rel="stylesheet" href="/assets/css/zetan-theme.css?v=<?= @filemtime(PUBLIC_DIR . '/assets/css/zetan-theme.css') ?>">
<script defer src="https://unpkg.com/lucide@0.462.0/dist/umd/lucide.min.js"></script>
<style>
  /* Hukuk sayfası tipografisi (Zetan sınıflarının üzerine) */
  .legal-body section + section{margin-top:28px}
  .legal-body h2{font-size:20px;font-weight:700;margin-bottom:8px}
  .legal-body p{font-size:15px;line-height:1.75}
  .legal-body ul{list-style:disc;padding-left:20px;display:flex;flex-direction:column;gap:6px;font-size:15px;line-height:1.7}
  .legal-body a{color:rgb(194 65 12);font-weight:600}
  .legal-body a:hover{text-decoration:underline}
  .legal-body b{font-weight:700}
  .legal-body h2,.legal-body b{color:rgb(50 49 58)}
  .dark .legal-body h2,.dark .legal-body b{color:#fff}
</style>
</head>
<body class="font-outfit">
<div class="backdrop-mesh"><div class="b3"></div></div>

<!-- NAV (sade) -->
<header id="nav" class="nav-bar fixed top-0 inset-x-0 z-40">
  <div class="max-w-6xl mx-auto px-5 sm:px-8 h-16 flex items-center justify-between">
    <a href="/" class="flex items-center gap-2"><span class="brand-wm text-xl font-extrabold text-app-dark dark:text-white">menü<span class="d text-primary">iste.</span></span><span class="beta-pill hidden sm:inline-flex" style="white-space:nowrap">QR MENÜ</span></a>
    <div class="flex items-center gap-2">
      <button data-theme-toggle class="w-10 h-10 grid place-items-center rounded-full glass text-secondary dark:text-darkSecondary hover:text-primary transition" aria-label="Tema değiştir"><i data-lucide="moon" class="w-4 h-4"></i></button>
      <a href="/" class="lift btn-primary h-10 px-4 rounded-full inline-flex items-center gap-1.5 text-sm font-semibold">Ana Sayfa <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
    </div>
  </div>
</header>

<main class="relative z-10 pt-28 sm:pt-32 pb-16">
  <article class="max-w-3xl mx-auto px-5 sm:px-8">
    <a href="/" class="inline-flex items-center gap-1.5 text-sm text-secondary dark:text-darkSecondary hover:text-primary mb-6"><i data-lucide="arrow-left" class="w-4 h-4"></i> Ana sayfa</a>
    <h1 class="text-3xl sm:text-4xl font-bold text-app-dark dark:text-white mb-3"><?= e($title) ?></h1>
    <p class="text-secondary dark:text-darkSecondary mb-10"><?= e($subtitle ?? '') ?><?= isset($subtitle) && $subtitle !== '' ? ' · ' : '' ?>Son güncelleme: <?= date('d.m.Y') ?></p>

    <div class="legal-body glass-card rounded-3xl p-6 sm:p-9 text-app-dark dark:text-darkSecondary leading-relaxed">
      <?= $content ?>
    </div>
  </article>
</main>

<!-- FOOTER -->
<footer class="relative z-10 border-t border-primary/10 py-8">
  <div class="max-w-6xl mx-auto px-5 sm:px-8 flex items-center justify-between gap-4 flex-wrap text-sm text-secondary dark:text-darkSecondary">
    <div>© <?= date('Y') ?> <b class="brand-wm text-app-dark dark:text-white">menü<span class="d text-primary">iste.</span></b> · QR Menü &amp; Sipariş Platformu</div>
    <div class="flex gap-5 flex-wrap">
      <a href="/gizlilik" class="hover:text-primary">Gizlilik</a>
      <a href="/kvkk" class="hover:text-primary">KVKK</a>
      <a href="/kosullar" class="hover:text-primary">Koşullar</a>
    </div>
  </div>
</footer>

<script>
  document.addEventListener('DOMContentLoaded', function(){ if(window.lucide) lucide.createIcons(); });
  var nav=document.getElementById('nav');
  window.addEventListener('scroll',function(){ nav.classList.toggle('scrolled', window.scrollY>20); });
  document.querySelectorAll('[data-theme-toggle]').forEach(function(btn){
    btn.addEventListener('click', function(){
      var dark = document.documentElement.classList.toggle('dark');
      try{ localStorage.theme = dark ? 'dark':'light'; }catch(e){}
      this.innerHTML = '<i data-lucide="'+(dark?'sun':'moon')+'" class="w-4 h-4"></i>';
      if(window.lucide) lucide.createIcons();
    });
  });
</script>
</body>
</html>
