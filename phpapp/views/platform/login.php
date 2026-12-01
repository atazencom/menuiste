<?php /* Platform yönetim girişi — Zetan tasarımı, terracotta. Değişken: $error */ ?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Platform Girişi — Menü İste</title>
<meta name="robots" content="noindex,nofollow">
<meta name="theme-color" content="#c2410c">
<link rel="icon" type="image/svg+xml" href="/favicon.svg">
<link rel="shortcut icon" href="/favicon.ico">
<?php require VIEW_DIR . '/_zetan.php'; ?>
<style>
  .center { position: relative; z-index: 10; min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 24px; }
  .box { width: 100%; max-width: 430px; }
  .brand { display: inline-flex; align-items: center; gap: 8px; text-decoration: none; color: inherit; }
  .brand b { font-size: 26px; font-weight: 800; }
  .brand b span { color: rgb(var(--p)); }
  .card { padding: 34px; margin-top: 24px; }
  .card h2 { font-size: 24px; font-weight: 700; margin-bottom: 6px; }
  .card .sub { font-size: 14px; margin-bottom: 24px; }
</style>
</head>
<body>
<div class="backdrop-mesh"><div class="b3"></div></div>
<div class="center">
  <div class="box animate-slide-up" style="text-align: center;">
    <a href="/" class="brand" style="display:inline-flex;align-items:center;gap:9px"><?= brand_mark(30) ?><b class="brand-wm">menü<span class="d">iste.</span></b><span class="beta-pill">PLATFORM</span></a>
    <div class="glass-card card" style="text-align: start;">
      <h2>Platform Yönetimi</h2>
      <p class="sub muted">Restoranları buradan yönetirsiniz.</p>
      <?php if (!empty($error)): ?><div class="err-box"><?= e($error) ?></div><?php endif; ?>
      <form method="post" action="/admin/login" style="display: flex; flex-direction: column; gap: 14px;" novalidate><?= csrf_field() ?>
        <div class="field-wrap">
          <i data-lucide="user-round" class="ic"></i>
          <input class="float-input" type="text" name="username" id="username" placeholder=" " required autofocus autocapitalize="none" autocorrect="off" autocomplete="username" value="<?= e($_POST['username'] ?? '') ?>">
          <label for="username">Kullanıcı adı</label>
        </div>
        <div class="field-wrap">
          <i data-lucide="shield" class="ic"></i>
          <input class="float-input" type="password" name="password" id="password" placeholder=" " required autocomplete="current-password">
          <label for="password">Yönetici şifresi</label>
          <button type="button" class="eye-btn" onclick="var p=document.getElementById('password');p.type=p.type==='password'?'text':'password'" aria-label="Şifreyi göster/gizle"><i data-lucide="eye"></i></button>
        </div>
        <button class="lift btn-primary" style="width: 100%; height: 50px; border-radius: 1rem; font-weight: 600; font-size: 16px; display: flex; align-items: center; justify-content: center; gap: 8px;" type="submit">
          Giriş yap <i data-lucide="arrow-right" style="width: 16px; height: 16px;"></i>
        </button>
      </form>
    </div>
    <p class="muted" style="font-size: 13px; margin-top: 18px;"><span class="brand-wm">menü<span class="d">iste.</span></span> © <?= date('Y') ?></p>
  </div>
</div>
</body>
</html>
