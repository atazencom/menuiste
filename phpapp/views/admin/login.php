<?php /* Firma paneli girişi — Zetan tasarımı (Teklifcim), terracotta. Değişkenler: $s, $error */ ?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Firma Girişi — Menü İste</title>
<meta name="robots" content="noindex,nofollow">
<meta name="theme-color" content="#c2410c">
<link rel="icon" type="image/svg+xml" href="/favicon.svg">
<link rel="shortcut icon" href="/favicon.ico">
<?php require VIEW_DIR . '/_zetan.php'; ?>
<style>
  .split { position: relative; z-index: 10; min-height: 100vh; display: flex; flex-direction: column; }
  @media (min-width: 1024px) { .split { flex-direction: row; } }
  .promo { display: none; }
  @media (min-width: 1024px) {
    .promo { display: flex; width: 55%; position: relative; align-items: center; justify-content: center; padding: 64px; overflow: hidden; }
  }
  .promo-inner { position: relative; max-width: 520px; width: 100%; }
  .brand { display: inline-flex; align-items: center; gap: 8px; text-decoration: none; color: inherit; margin-bottom: 32px; }
  .brand b { font-size: 26px; font-weight: 800; }
  .brand b span { color: rgb(var(--p)); }
  .promo h1 { font-size: clamp(34px, 3.6vw, 46px); font-weight: 700; line-height: 1.15; margin-bottom: 20px; }
  .promo p { font-size: 17px; line-height: 1.6; }
  .promo .trusts { margin-top: 32px; display: flex; flex-wrap: wrap; gap: 10px 20px; }
  .form-side { flex: 1; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 24px; }
  .form-box { width: 100%; max-width: 430px; }
  .form-card { padding: 34px; }
  .form-card h2 { font-size: 26px; font-weight: 700; margin-bottom: 6px; }
  .form-card .sub { font-size: 14px; margin-bottom: 24px; }
  .mob-brand { text-align: center; margin-bottom: 24px; }
  @media (min-width: 1024px) { .mob-brand { display: none; } }
</style>
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
</head>
<body>
<div class="backdrop-mesh"><div class="b3"></div></div>
<div class="split">

  <div class="promo">
    <div class="deco-ring" style="width: 420px; height: 420px; top: 22%; left: 22%; opacity: .5;"></div>
    <div class="promo-inner animate-slide-up">
      <a href="/" class="brand" style="display:inline-flex;align-items:center;gap:9px"><?= brand_mark(30) ?><b class="brand-wm">menü<span class="d">iste.</span></b><span class="beta-pill">QR MENÜ</span></a>
      <h1>Masadaki karekod,<br>restoranınızın <span class="hand-accent">yeni garsonu</span>.</h1>
      <p class="muted">Menünüzü yönetin, canlı siparişleri karşılayın, masa kartlarınızı yazdırın — hepsi tek panelde.</p>
      <div class="trusts">
        <span class="trust-item"><span class="check"><i data-lucide="check"></i></span> Canlı sipariş panosu</span>
        <span class="trust-item"><span class="check"><i data-lucide="check"></i></span> 5 dilde menü</span>
        <span class="trust-item"><span class="check"><i data-lucide="check"></i></span> Masaya özel QR</span>
      </div>
    </div>
  </div>

  <div class="form-side">
    <div class="form-box animate-slide-up" style="animation-delay: .1s;">
      <div class="mob-brand"><a href="/" class="brand" style="margin: 0;display:inline-flex;align-items:center;gap:8px"><?= brand_mark(26) ?><b class="brand-wm">menü<span class="d">iste.</span></b></a></div>
      <div class="glass-card form-card">
        <h2>Tekrar hoş geldiniz</h2>
        <p class="sub muted">Restoran panelinize giriş yapın.</p>
        <?php if (!empty($error)): ?><div class="err-box"><?= e($error) ?></div><?php endif; ?>
        <form method="post" action="/panel/login" style="display: flex; flex-direction: column; gap: 14px;" novalidate><?= csrf_field() ?>
          <div class="field-wrap">
            <i data-lucide="store" class="ic"></i>
            <input class="float-input" type="text" name="slug" id="slug" placeholder=" " value="<?= e($_POST['slug'] ?? ($_GET['slug'] ?? '')) ?>" autocapitalize="none" autocorrect="off" required>
            <label for="slug">Restoran kodu</label>
          </div>
          <div class="field-wrap">
            <i data-lucide="lock" class="ic"></i>
            <input class="float-input" type="password" name="password" id="password" placeholder=" " required>
            <label for="password">Şifre</label>
            <button type="button" class="eye-btn" onclick="var p=document.getElementById('password');p.type=p.type==='password'?'text':'password'" aria-label="Şifreyi göster/gizle"><i data-lucide="eye"></i></button>
          </div>
          <div class="cf-turnstile" data-sitekey="<?= TURNSTILE_SITE_KEY ?>" data-theme="auto" style="min-height:65px"></div>
          <button class="lift btn-primary" style="width: 100%; height: 50px; border-radius: 1rem; font-weight: 600; font-size: 16px; display: flex; align-items: center; justify-content: center; gap: 8px;" type="submit">
            Giriş yap <i data-lucide="arrow-right" style="width: 16px; height: 16px;"></i>
          </button>
        </form>
      </div>
      <p class="muted" style="text-align: center; font-size: 14px; margin-top: 20px;">
        Hesabınız yok mu? <a href="/kayit" style="color: rgb(var(--p)); font-weight: 600; text-decoration: none;">Hemen başvurun</a>
      </p>
    </div>
  </div>
</div>
<script>
  if (window.matchMedia('(min-width: 820px)').matches) {
    var f = document.querySelector('.float-input');
    if (f && !f.value) f.focus();
  }
</script>
</body>
</html>
