<?php /* 404 — bulunamadı sayfası (markalı, kendi kendine yeten) */ ?><!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sayfa bulunamadı (404) — menüiste</title>
<meta name="robots" content="noindex,nofollow">
<meta name="theme-color" content="#c2410c">
<link rel="icon" type="image/svg+xml" href="/favicon.svg">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body {
    font-family: 'Outfit', system-ui, sans-serif;
    min-height: 100vh; background: #faf9f7; color: #1c1917;
    display: flex; align-items: center; justify-content: center; padding: 24px;
    background-image: radial-gradient(60% 55% at 50% 0%, rgba(194,65,12,.08), transparent 70%);
  }
  .wrap { max-width: 460px; text-align: center; }
  .brand { display: inline-flex; align-items: center; gap: 8px; text-decoration: none; margin-bottom: 34px; }
  .brand b { font-family: 'Sora', sans-serif; font-weight: 800; font-size: 22px; color: #1c1917; letter-spacing: -.01em; }
  .brand b .d { color: #c2410c; }
  .code {
    font-family: 'Sora', sans-serif; font-weight: 800; font-size: clamp(84px, 22vw, 140px);
    line-height: .9; letter-spacing: -.04em; color: #c2410c;
  }
  h1 { font-size: 22px; font-weight: 700; margin-top: 14px; letter-spacing: -.01em; }
  p { color: #78716c; font-size: 15px; line-height: 1.6; margin-top: 10px; }
  .actions { margin-top: 28px; display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
  .btn {
    height: 48px; padding: 0 22px; border-radius: 14px; display: inline-flex; align-items: center; gap: 8px;
    font-weight: 600; font-size: 15px; text-decoration: none; cursor: pointer; border: 1px solid transparent;
  }
  .btn-primary { background: #c2410c; color: #fff; }
  .btn-primary:hover { background: #a8380b; }
  .btn-ghost { background: #fff; color: #44403c; border-color: #e7e5e4; }
  .btn-ghost:hover { border-color: #c2410c; color: #c2410c; }
  .btn svg { width: 18px; height: 18px; }
</style>
</head>
<body>
  <div class="wrap">
    <a href="/" class="brand"><?= brand_mark(30) ?><b>menü<span class="d">iste.</span></b></a>
    <div class="code">404</div>
    <h1>Sayfa bulunamadı</h1>
    <p>Aradığınız sayfa taşınmış ya da hiç var olmamış olabilir. Menüyü QR kodu okutarak açabilir veya ana sayfaya dönebilirsiniz.</p>
    <div class="actions">
      <a href="/" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 22V12h6v10"/></svg>
        Ana sayfa
      </a>
      <a href="/panel/login" class="btn btn-ghost">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" x2="3" y1="12" y2="12"/></svg>
        Firma girişi
      </a>
    </div>
  </div>
</body>
</html>
