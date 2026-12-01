<?php
/* Platform yönetim paneli — mobil uyumlu sidebar + bölümler.
   Değişkenler: $flash, $totalRestaurants, $activeRestaurants, $totalOrders, $todayOrders,
   $rows, $leads, $newLeads, $pendingPayments, $activity, $mailLog, $failToday, $loginToday,
   $demoRest, $demoReset, $platformUsername, $telegramChatId, $adminPhone, $newMemberSmsPhone, $unsplashKey,
   $paymentBank, $paymentName, $paymentIban, $paymentNote */

// Aktivite olayları → etiket + ikon + renk
$EVMETA = [
  'login'                => ['Panel girişi', 'log-in', 'success'],
  'login_fail'           => ['Başarısız giriş', 'shield-alert', 'danger'],
  'platform_login'       => ['Platform girişi', 'shield-check', 'primary'],
  'platform_login_fail'  => ['Başarısız platform girişi', 'shield-alert', 'danger'],
  'restaurant_create'    => ['Restoran açıldı', 'store', 'primary'],
  'restaurant_toggle'    => ['Aktif/Pasif', 'power', 'secondary'],
  'password_reset'       => ['Şifre sıfırlandı', 'key-round', 'warning'],
  'impersonate'          => ['Yönetici panele girdi', 'user-check', 'warning'],
  'restaurant_delete'    => ['Restoran silindi', 'trash-2', 'danger'],
  'subscription'         => ['Abonelik güncellendi', 'credit-card', 'primary'],
  'payment_approve'      => ['Ödeme onaylandı', 'badge-check', 'success'],
  'payment_auto_approve' => ['Ödeme otomatik onaylandı (dekont)', 'badge-check', 'success'],
  'payment_receipt'      => ['Dekont yüklendi', 'receipt', 'primary'],
  'payment_reject'       => ['Ödeme reddedildi', 'x-circle', 'danger'],
  'demo_create'          => ['Müşteri demosu oluşturuldu', 'sparkles', 'primary'],
  'account_update'       => ['Hesap güncellendi', 'user-cog', 'primary'],
  'order_new'            => ['Yeni sipariş', 'shopping-bag', 'success'],
  'order_status'         => ['Sipariş durumu', 'refresh-cw', 'secondary'],
  'product_add'          => ['Ürün eklendi', 'plus-circle', 'primary'],
  'product_delete'       => ['Ürün silindi', 'minus-circle', 'danger'],
  'category_add'         => ['Kategori eklendi', 'folder-plus', 'primary'],
  'category_delete'      => ['Kategori silindi', 'folder-minus', 'danger'],
];
$evmeta = function (string $ev) use ($EVMETA): array {
  return $EVMETA[$ev] ?? [$ev, 'dot', 'secondary'];
};
$fmtDt = function (?string $s): string {
  if (!$s) return '';
  $t = strtotime($s . ' UTC');
  return $t ? date('d.m.Y H:i', $t) : (string)$s;
};
$actorLabel = ['platform' => 'Yönetici', 'restaurant' => 'Restoran', 'customer' => 'Müşteri', 'system' => 'Sistem'];
$paketAd = ['baslangic' => 'Başlangıç (eski)', 'standart' => 'Standart · 699 ₺/ay', 'profesyonel' => 'Profesyonel · 999 ₺/ay'];
$ibanReady = trim((string)($paymentIban ?? '')) !== '';
$demoResetTxt = $demoReset ? date('d.m.Y H:i', (int)$demoReset) : '—';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Yönetim — menüiste Platform</title>
<meta name="robots" content="noindex,nofollow">
<meta name="theme-color" content="#c2410c">
<link rel="icon" type="image/svg+xml" href="/favicon.svg">
<link rel="shortcut icon" href="/favicon.ico">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@700;800&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/zetan-tw.css">
<link rel="stylesheet" href="/assets/css/zetan-theme.css">
<script defer src="https://unpkg.com/lucide@0.462.0/dist/umd/lucide.min.js" onload="lucide.createIcons()"></script>
<script>(function(){try{if(localStorage.theme==='dark')document.documentElement.classList.add('dark')}catch(e){}})();</script>
<style>
  :root{ --pa-side:264px; }
  body{ background:transparent; }
  .brand b{ font-size:19px; font-weight:800; }
  .brand b span{ color:rgb(194,65,12); }

  /* ---- Kabuk ---- */
  .pa-shell{ min-height:100vh; }
  .pa-side{
    position:fixed; inset:0 auto 0 0; width:var(--pa-side); z-index:60;
    display:flex; flex-direction:column; padding:18px 14px; gap:6px;
    background:rgba(255,255,255,.82); backdrop-filter:blur(18px);
    border-right:1px solid rgba(194,65,12,.12);
    transform:translateX(-100%); transition:transform .28s cubic-bezier(.4,0,.2,1);
    overflow-y:auto;
  }
  html.dark .pa-side{ background:rgba(20,16,14,.9); border-right-color:rgba(255,255,255,.07); }
  .pa-side.open{ transform:translateX(0); }
  .pa-overlay{ position:fixed; inset:0; background:rgba(20,12,6,.4); backdrop-filter:blur(2px); z-index:55; opacity:0; visibility:hidden; transition:.25s; }
  .pa-overlay.show{ opacity:1; visibility:visible; }
  .pa-main{ min-height:100vh; display:flex; flex-direction:column; }

  .pa-brand{ display:flex; align-items:center; gap:9px; text-decoration:none; color:inherit; padding:6px 8px 14px; }
  .pa-nav{ display:flex; flex-direction:column; gap:3px; }
  .pa-nav a{
    display:flex; align-items:center; gap:11px; padding:11px 13px; border-radius:13px;
    color:rgb(107,90,80); font-weight:600; font-size:14.5px; text-decoration:none; cursor:pointer;
    transition:background .15s,color .15s; position:relative;
  }
  html.dark .pa-nav a{ color:#b9a99f; }
  .pa-nav a:hover{ background:rgba(194,65,12,.07); color:rgb(194,65,12); }
  .pa-nav a.active{ background:rgba(194,65,12,.12); color:rgb(194,65,12); }
  .pa-nav a i{ width:19px; height:19px; flex-shrink:0; }
  .pa-nav .pa-badge{ margin-left:auto; font-size:11px; font-weight:800; min-width:20px; height:20px; padding:0 6px;
    display:inline-flex; align-items:center; justify-content:center; border-radius:999px; background:rgb(220,38,38); color:#fff; }
  .pa-nav .pa-badge.warn{ background:rgb(217,119,6); }
  .pa-side-foot{ margin-top:auto; padding-top:12px; }

  /* ---- Üst çubuk ---- */
  .pa-top{
    position:sticky; top:0; z-index:40; height:60px; display:flex; align-items:center; gap:12px; padding:0 16px;
    background:rgba(255,255,255,.8); backdrop-filter:blur(14px); border-bottom:1px solid rgba(194,65,12,.1);
  }
  html.dark .pa-top{ background:rgba(20,16,14,.82); border-bottom-color:rgba(255,255,255,.06); }
  .pa-burger{ width:42px; height:42px; border-radius:12px; border:1px solid rgba(194,65,12,.15); background:rgba(255,255,255,.6);
    display:inline-flex; align-items:center; justify-content:center; cursor:pointer; color:rgb(194,65,12); flex-shrink:0; }
  html.dark .pa-burger{ background:rgba(255,255,255,.05); border-color:rgba(255,255,255,.1); }
  .pa-title{ font-weight:800; font-size:17px; letter-spacing:-.01em; }
  .pa-content{ flex:1; padding:20px 16px 40px; max-width:1180px; width:100%; margin:0 auto; }

  .pa-sec{ display:none; }
  .pa-sec.pa-on{ display:block; animation:paFade .28s ease; }
  @keyframes paFade{ from{opacity:0; transform:translateY(6px);} to{opacity:1; transform:none;} }
  .pa-h{ font-size:20px; font-weight:800; letter-spacing:-.02em; margin-bottom:2px; display:flex; align-items:center; gap:9px; }
  .pa-h i{ width:22px; height:22px; color:rgb(194,65,12); }
  .pa-sub{ font-size:13.5px; color:rgb(120,105,96); margin-bottom:18px; }
  html.dark .pa-sub{ color:#a1928a; }

  /* ---- İstatistik kartları ---- */
  .pa-stats{ display:grid; grid-template-columns:repeat(2,1fr); gap:12px; margin-bottom:22px; }
  @media(min-width:640px){ .pa-stats{ grid-template-columns:repeat(3,1fr); } }
  @media(min-width:1000px){ .pa-stats{ grid-template-columns:repeat(6,1fr); } }
  .pa-stat{ padding:16px; border-radius:18px; }
  .pa-stat .ic{ width:38px; height:38px; border-radius:11px; display:grid; place-items:center; margin-bottom:10px; }
  .pa-stat .n{ font-size:24px; font-weight:800; line-height:1; }
  .pa-stat .l{ font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.03em; color:rgb(120,105,96); margin-top:5px; }
  html.dark .pa-stat .l{ color:#a1928a; }

  /* ---- Restoran kartları ---- */
  .pa-rgrid{ display:grid; grid-template-columns:1fr; gap:12px; }
  @media(min-width:720px){ .pa-rgrid{ grid-template-columns:repeat(2,1fr); } }
  @media(min-width:1080px){ .pa-rgrid{ grid-template-columns:repeat(3,1fr); } }
  .pa-rcard{ padding:16px; border-radius:18px; display:flex; flex-direction:column; gap:11px; }
  .pa-rcard .top{ display:flex; align-items:flex-start; gap:11px; }
  .pa-rav{ width:44px; height:44px; border-radius:13px; display:grid; place-items:center; flex-shrink:0; }
  .pa-chips{ display:flex; flex-wrap:wrap; gap:6px; }
  .pa-chip{ font-size:11px; font-weight:700; padding:3px 9px; border-radius:999px; white-space:nowrap; }
  .pa-acts{ display:flex; flex-wrap:wrap; gap:6px; margin-top:auto; padding-top:4px; }
  .pa-ib{ width:36px; height:36px; border-radius:10px; display:grid; place-items:center; cursor:pointer; background:transparent;
    border:1px solid rgba(194,65,12,.14); color:rgb(120,105,96); transition:.15s; font-family:inherit; }
  html.dark .pa-ib{ border-color:rgba(255,255,255,.1); color:#b9a99f; }
  .pa-ib:hover{ background:rgba(194,65,12,.1); color:rgb(194,65,12); }
  .pa-ib.danger:hover{ background:rgba(220,38,38,.1); color:rgb(220,38,38); border-color:rgba(220,38,38,.3); }
  .pa-ib i{ width:17px; height:17px; }

  /* ---- Log akışı ---- */
  .pa-filters{ display:flex; flex-wrap:wrap; gap:9px; margin-bottom:14px; }
  .pa-logrow{ display:flex; align-items:flex-start; gap:12px; padding:12px 4px; border-top:1px solid rgba(194,65,12,.08); }
  html.dark .pa-logrow{ border-top-color:rgba(255,255,255,.06); }
  .pa-logrow:first-child{ border-top:none; }
  .pa-logic{ width:34px; height:34px; border-radius:10px; display:grid; place-items:center; flex-shrink:0; }
  .pa-logic i{ width:16px; height:16px; }
  .pa-logmeta{ font-size:12px; color:rgb(130,115,106); margin-top:2px; display:flex; flex-wrap:wrap; gap:8px; align-items:center; }
  html.dark .pa-logmeta{ color:#9a8b82; }
  .pa-tag{ font-size:10.5px; font-weight:700; padding:2px 7px; border-radius:6px; background:rgba(194,65,12,.09); color:rgb(194,65,12); }

  .pa-tabs{ display:inline-flex; gap:4px; padding:4px; border-radius:13px; background:rgba(194,65,12,.07); margin-bottom:16px; }
  .pa-tab{ padding:8px 16px; border-radius:10px; font-weight:700; font-size:13.5px; cursor:pointer; border:none; background:transparent; color:rgb(120,105,96); font-family:inherit; }
  .pa-tab.active{ background:#fff; color:rgb(194,65,12); box-shadow:0 1px 4px rgba(0,0,0,.06); }
  html.dark .pa-tab.active{ background:rgba(255,255,255,.1); }
  .pa-panel{ display:none; } .pa-panel.pa-on{ display:block; }

  /* renk yardımcıları (var(--tint)) */
  .t-primary{ --c:194,65,12; } .t-success{ --c:22,163,74; } .t-danger{ --c:220,38,38; }
  .t-warning{ --c:217,119,6; } .t-secondary{ --c:120,105,96; }
  .bx{ background:rgba(var(--c),.12); } .fg{ color:rgb(var(--c)); }
  .chip-c{ background:rgba(var(--c),.12); color:rgb(var(--c)); }

  @media(min-width:640px){ .pa-form2{ grid-template-columns:1fr 1fr !important; } }
  .pa-empty{ text-align:center; padding:40px 20px; color:rgb(120,105,96); }
  html.dark .pa-empty{ color:#a1928a; }
  .pa-empty i{ width:34px; height:34px; margin:0 auto 10px; color:rgb(194,65,12); opacity:.7; }

  @media(min-width:1024px){
    .pa-side{ transform:none; }
    .pa-overlay{ display:none; }
    .pa-main{ margin-left:var(--pa-side); }
    .pa-burger{ display:none; }
  }
</style>
</head>
<body>
<div class="backdrop-mesh"><div class="b3"></div></div>

<div class="pa-shell">
  <!-- ==================== SIDEBAR ==================== -->
  <aside class="pa-side" id="paSide">
    <a href="/admin" class="pa-brand">
      <?= brand_mark(34) ?><b class="brand-wm">menü<span class="d">iste.</span></b>
      <span class="beta-pill">PANEL</span>
    </a>
    <nav class="pa-nav" id="paNav">
      <a data-sec="genel" class="active"><i data-lucide="layout-dashboard"></i> Genel Bakış</a>
      <a data-sec="restoranlar"><i data-lucide="store"></i> Restoranlar
        <span class="pa-badge warn"><?= (int)$totalRestaurants ?></span></a>
      <a data-sec="talepler"><i data-lucide="inbox"></i> Kayıt Talepleri
        <?php if (!empty($newLeads)): ?><span class="pa-badge"><?= (int)$newLeads ?></span><?php endif; ?></a>
      <a data-sec="odemeler"><i data-lucide="badge-dollar-sign"></i> Ödemeler
        <?php if (!empty($pendingPayments)): ?><span class="pa-badge"><?= count($pendingPayments) ?></span><?php endif; ?></a>
      <a data-sec="loglar"><i data-lucide="scroll-text"></i> Loglar</a>
      <a data-sec="demo"><i data-lucide="sparkles"></i> Demo</a>
      <a data-sec="ayarlar"><i data-lucide="settings"></i> Ayarlar</a>
    </nav>
    <div class="pa-side-foot">
      <form method="post" action="/admin/logout"><?= csrf_field() ?>
        <button type="submit" class="lift glass-solid" style="width:100%;height:44px;border-radius:13px;font-weight:700;font-size:14px;display:inline-flex;align-items:center;justify-content:center;gap:8px;cursor:pointer;font-family:inherit;color:rgb(220,38,38)">
          <i data-lucide="log-out" style="width:17px;height:17px"></i> Çıkış Yap
        </button>
      </form>
    </div>
  </aside>
  <div class="pa-overlay" id="paOverlay"></div>

  <!-- ==================== MAIN ==================== -->
  <div class="pa-main">
    <header class="pa-top">
      <button class="pa-burger" id="paBurger" aria-label="Menü"><i data-lucide="menu"></i></button>
      <span class="pa-title" id="paTitle">Genel Bakış</span>
      <span style="margin-left:auto;display:inline-flex;align-items:center;gap:8px;font-size:13px;color:rgb(120,105,96)">
        <i data-lucide="user-circle" style="width:18px;height:18px"></i><b><?= e($platformUsername) ?></b>
      </span>
    </header>

    <main class="pa-content">
      <?php if (!empty($flash)): ?>
        <?php
          $ft = $flash['type'] !== 'success' ? 'danger' : (mb_stripos($flash['msg'], 'şifresi:') !== false ? 'warning' : 'success');
          $fi = $ft === 'danger' ? 'alert-circle' : ($ft === 'warning' ? 'key-round' : 'check-circle');
        ?>
        <div class="glass-card t-<?= $ft ?>" style="margin-bottom:18px;padding:13px 15px;border-radius:14px;display:flex;align-items:flex-start;gap:10px;border:1px solid rgba(var(--c),.25)">
          <i data-lucide="<?= $fi ?>" class="fg" style="width:18px;height:18px;flex-shrink:0;margin-top:1px"></i>
          <span class="fg" style="font-size:14px;font-weight:600<?= $ft==='warning'?';user-select:all':'' ?>"><?= e($flash['msg']) ?></span>
        </div>
      <?php endif; ?>

      <!-- ========== GENEL BAKIŞ ========== -->
      <section class="pa-sec pa-on" data-sec="genel">
        <div class="pa-stats">
          <?php
            $stats = [
              ['store','primary',$totalRestaurants,'Restoran'],
              ['activity','success',$activeRestaurants,'Aktif'],
              ['shopping-bag','primary',$totalOrders,'Toplam Sipariş'],
              ['calendar-days','warning',$todayOrders,'Bugün Sipariş'],
              ['log-in','success',$loginToday,'Bugün Giriş'],
              ['shield-alert','danger',$failToday,'Başarısız Giriş'],
            ];
            foreach ($stats as [$ic,$c,$n,$l]): ?>
            <div class="glass-card pa-stat t-<?= $c ?>">
              <div class="ic bx"><i data-lucide="<?= $ic ?>" class="fg" style="width:19px;height:19px"></i></div>
              <div class="n"><?= (int)$n ?></div><div class="l"><?= e($l) ?></div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="pa-h"><i data-lucide="history"></i> Son Hareketler</div>
        <p class="pa-sub">Sistemdeki en son 12 olay. Tümü için Loglar bölümüne geçin.</p>
        <div class="glass-card" style="padding:6px 16px;border-radius:16px">
          <?php if (empty($activity)): ?>
            <div class="pa-empty"><i data-lucide="inbox"></i><p>Henüz hareket kaydı yok.</p></div>
          <?php else: foreach (array_slice($activity, 0, 12) as $a):
            [$lbl,$ic,$c] = $evmeta($a['event']); ?>
            <div class="pa-logrow">
              <div class="pa-logic bx t-<?= $c ?>"><i data-lucide="<?= $ic ?>" class="fg"></i></div>
              <div style="flex:1;min-width:0">
                <div style="font-weight:600;font-size:14px"><?= e($lbl) ?><?php if (!empty($a['detail'])): ?> <span style="font-weight:400;color:rgb(120,105,96)">— <?= e($a['detail']) ?></span><?php endif; ?></div>
                <div class="pa-logmeta">
                  <span class="pa-tag"><?= e($actorLabel[$a['actor']] ?? $a['actor']) ?></span>
                  <?php if (!empty($a['rest_name'])): ?><span><i data-lucide="store" style="width:12px;height:12px;display:inline"></i> <?= e($a['rest_name']) ?></span><?php endif; ?>
                  <span><?= e($fmtDt($a['created_at'])) ?></span>
                </div>
              </div>
            </div>
          <?php endforeach; endif; ?>
        </div>
      </section>

      <!-- ========== RESTORANLAR ========== -->
      <section class="pa-sec" data-sec="restoranlar">
        <div class="pa-h"><i data-lucide="store"></i> Restoranlar</div>
        <p class="pa-sub"><?= (int)$totalRestaurants ?> kayıt · <?= (int)$activeRestaurants ?> aktif. Yeni restoran açın veya mevcutları yönetin.</p>

        <!-- Yeni restoran -->
        <details class="glass-card" style="padding:18px;border-radius:18px;margin-bottom:20px" open>
          <summary style="cursor:pointer;font-weight:800;font-size:15px;display:flex;align-items:center;gap:8px;list-style:none">
            <i data-lucide="plus-circle" class="fg t-primary" style="width:19px;height:19px"></i> Yeni Restoran Aç
          </summary>
          <p class="pa-sub" style="margin:10px 0 16px">Şifreyi boş bırakırsanız otomatik üretilir ve bir defalık gösterilir.</p>
          <form method="post" action="/admin/restoran" style="display:grid;grid-template-columns:1fr;gap:12px" class="pa-form2"><?= csrf_field() ?>
            <div class="field-wrap"><i data-lucide="store" class="ic"></i>
              <input class="float-input" type="text" name="name" id="nr-name" placeholder=" " required autocomplete="off">
              <label for="nr-name">Restoran adı</label></div>
            <div class="field-wrap"><i data-lucide="link" class="ic"></i>
              <input class="float-input" type="text" name="slug" id="nr-slug" placeholder=" " required autocomplete="off" pattern="[a-z0-9]+(-[a-z0-9]+)*" title="Küçük harf, rakam ve tire">
              <label for="nr-slug">Kod / slug (/r/…)</label></div>
            <div class="field-wrap"><i data-lucide="key-round" class="ic"></i>
              <input class="float-input" type="text" name="password" id="nr-pass" placeholder=" " autocomplete="off">
              <label for="nr-pass">Şifre (boş = otomatik)</label></div>
            <div class="field-wrap"><i data-lucide="mail" class="ic"></i>
              <input class="float-input" type="email" name="email" id="nr-email" placeholder=" " autocomplete="off">
              <label for="nr-email">E-posta (hoşgeldiniz)</label></div>
            <div class="field-wrap"><i data-lucide="phone" class="ic"></i>
              <input class="float-input" type="tel" name="phone" id="nr-phone" placeholder=" " autocomplete="off">
              <label for="nr-phone">Telefon (SMS)</label></div>
            <div><label class="zlbl" for="nr-plan">Paket</label>
              <select class="zselect" name="plan" id="nr-plan"><option value="profesyonel">Profesyonel</option><option value="standart">Standart</option></select></div>
            <div><label class="zlbl" for="nr-expires">Abonelik bitişi (boş = süresiz)</label>
              <input class="zinput" type="date" name="expires_at" id="nr-expires" value="<?= e(date('Y-m-d', strtotime('+30 days'))) ?>"></div>
            <div>
              <button type="submit" class="lift btn-primary" style="height:46px;padding:0 22px;border-radius:13px;font-weight:700;font-size:14px;display:inline-flex;align-items:center;gap:8px">
                <i data-lucide="plus" style="width:17px;height:17px"></i> Restoran Aç</button>
            </div>
          </form>
        </details>

        <?php if (empty($rows)): ?>
          <div class="glass-card pa-empty" style="border-radius:18px"><i data-lucide="store"></i><p>Henüz restoran yok. Yukarıdaki formdan ilk restoranı açın.</p></div>
        <?php else: ?>
        <div class="pa-rgrid">
          <?php foreach ($rows as $row): $r = $row['r']; $isActive = (int)$r['active'] === 1; $rid = (int)$r['id'];
            $exp = trim((string)($r['expires_at'] ?? ''));
            $expDays = $exp !== '' ? (int)floor((strtotime($exp) - strtotime(date('Y-m-d'))) / 86400) : null;
            $planStd = ($r['plan'] ?? 'profesyonel') === 'standart';
            $lastLogin = trim((string)($r['last_login'] ?? ''));
          ?>
          <div class="glass-card pa-rcard">
            <div class="top">
              <div class="pa-rav bx t-<?= $isActive ? 'primary' : 'secondary' ?>"><i data-lucide="utensils" class="fg" style="width:18px;height:18px"></i></div>
              <div style="flex:1;min-width:0">
                <div style="font-weight:800;font-size:15px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= e($r['name']) ?></div>
                <div style="font-size:12px;color:rgb(120,105,96);font-family:monospace">/r/<?= e($r['slug']) ?></div>
              </div>
              <span class="pa-chip chip-c t-<?= $isActive ? 'success' : 'secondary' ?>"><?= $isActive ? 'Aktif' : 'Pasif' ?></span>
            </div>
            <div class="pa-chips">
              <?php if ((int)($r['is_demo'] ?? 0) === 1): ?><span class="pa-chip chip-c t-primary"><i data-lucide="sparkles" style="width:11px;height:11px;display:inline;vertical-align:-1px"></i> Demo</span><?php endif; ?>
              <span class="pa-chip chip-c t-primary"><?= (int)$row['products'] ?> ürün</span>
              <span class="pa-chip chip-c t-secondary"><?= (int)$row['tables'] ?> masa</span>
              <span class="pa-chip chip-c t-success"><?= (int)$row['orders'] ?> sipariş</span>
              <span class="pa-chip chip-c t-<?= $planStd ? 'secondary' : 'primary' ?>"><?= $planStd ? 'Standart' : 'Profesyonel' ?></span>
              <?php if ($expDays === null): ?>
                <span class="pa-chip chip-c t-success">Süresiz</span>
              <?php elseif ($expDays < 0): ?>
                <span class="pa-chip chip-c t-danger">Doldu <?= e(date('d.m.y', strtotime($exp))) ?></span>
              <?php elseif ($expDays <= 7): ?>
                <span class="pa-chip chip-c t-warning">Bitiş <?= e(date('d.m.y', strtotime($exp))) ?></span>
              <?php else: ?>
                <span class="pa-chip chip-c t-secondary">Bitiş <?= e(date('d.m.y', strtotime($exp))) ?></span>
              <?php endif; ?>
            </div>
            <div style="font-size:12px;color:rgb(120,105,96);display:flex;align-items:center;gap:6px">
              <i data-lucide="log-in" style="width:13px;height:13px"></i>
              Son giriş: <b><?= $lastLogin !== '' ? e($fmtDt($lastLogin)) : 'hiç' ?></b>
            </div>
            <div class="pa-acts">
              <a href="/r/<?= e($r['slug']) ?>" target="_blank" rel="noopener" class="pa-ib" title="Menüyü aç"><i data-lucide="external-link"></i></a>
              <form method="post" action="/admin/restoran/<?= $rid ?>" target="_blank" style="display:inline"><?= csrf_field() ?><input type="hidden" name="_action" value="gir">
                <button type="submit" class="pa-ib" title="Panele gir (şifresiz)"><i data-lucide="log-in"></i></button></form>
              <button type="button" class="pa-ib" title="Bu restoranın logları" onclick="paShowLogs('<?= e($r['slug']) ?>')"><i data-lucide="scroll-text"></i></button>
              <button type="button" class="pa-ib" title="Abonelik" onclick="var f=document.getElementById('sub-<?= $rid ?>');f.style.display=f.style.display==='none'?'block':'none'"><i data-lucide="credit-card"></i></button>
              <form method="post" action="/admin/restoran/<?= $rid ?>" style="display:inline"><?= csrf_field() ?><input type="hidden" name="_action" value="toggle">
                <button type="submit" class="pa-ib" title="<?= $isActive ? 'Pasifleştir' : 'Aktifleştir' ?>"><i data-lucide="<?= $isActive ? 'pause' : 'play' ?>"></i></button></form>
              <form method="post" action="/admin/restoran/<?= $rid ?>" style="display:inline" onsubmit="return confirm('<?= e($r['name']) ?> için yeni panel şifresi üretilecek. Devam?')"><?= csrf_field() ?><input type="hidden" name="_action" value="reset">
                <button type="submit" class="pa-ib" title="Şifre sıfırla"><i data-lucide="key-round"></i></button></form>
              <form method="post" action="/admin/restoran/<?= $rid ?>" style="display:inline" onsubmit="return confirm('<?= e($r['name']) ?> ve TÜM verileri kalıcı silinecek. Emin misiniz?')"><?= csrf_field() ?><input type="hidden" name="_action" value="delete">
                <button type="submit" class="pa-ib danger" title="Sil"><i data-lucide="trash-2"></i></button></form>
            </div>
            <div id="sub-<?= $rid ?>" style="display:none">
              <form method="post" action="/admin/restoran/<?= $rid ?>" style="display:flex;flex-wrap:wrap;align-items:flex-end;gap:10px;background:rgba(194,65,12,.05);padding:12px;border-radius:13px"><?= csrf_field() ?>
                <input type="hidden" name="_action" value="abonelik">
                <div><label class="zlbl" for="sp-<?= $rid ?>">Paket</label>
                  <select class="zselect" name="plan" id="sp-<?= $rid ?>" style="min-width:140px"><option value="profesyonel" <?= !$planStd?'selected':'' ?>>Profesyonel</option><option value="standart" <?= $planStd?'selected':'' ?>>Standart</option></select></div>
                <div><label class="zlbl" for="se-<?= $rid ?>">Bitiş (boş = süresiz)</label>
                  <input class="zinput" type="date" name="expires_at" id="se-<?= $rid ?>" value="<?= e($exp) ?>"></div>
                <button type="submit" class="lift btn-primary" style="height:44px;padding:0 18px;border-radius:12px;font-weight:700;font-size:13px;display:inline-flex;align-items:center;gap:6px"><i data-lucide="save" style="width:15px;height:15px"></i> Kaydet</button>
              </form>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </section>

      <!-- ========== KAYIT TALEPLERİ ========== -->
      <section class="pa-sec" data-sec="talepler">
        <div class="pa-h"><i data-lucide="inbox"></i> Kayıt Talepleri
          <?php if (!empty($newLeads)): ?><span class="pa-chip chip-c t-danger" style="font-size:12px"><?= (int)$newLeads ?> yeni</span><?php endif; ?></div>
        <p class="pa-sub">Landing / kayıt formundan gelen başvurular.</p>
        <?php if (empty($leads)): ?>
          <div class="glass-card pa-empty" style="border-radius:18px"><i data-lucide="inbox"></i><p>Henüz kayıt talebi yok.</p></div>
        <?php else:
          $buildMsg = function (array $l) use ($paketAd, $paymentBank, $paymentName, $paymentIban, $paymentNote): string {
              $pkt = $l['package'] ? ($paketAd[$l['package']] ?? $l['package']) : 'paketiniz';
              $lines = ["Merhaba {$l['restaurant_name']}, menüiste başvurunuz için teşekkürler.","Seçtiğiniz paket: {$pkt}.",
                "Ödeme: Banka: " . ($paymentBank ?: '-') . ", Hesap: " . ($paymentName ?: '-') . ", IBAN: " . ($paymentIban ?: '-') . "."];
              if (trim((string)$paymentNote) !== '') $lines[] = (string)$paymentNote;
              $lines[] = "Ödemeniz ulaşınca panelinizi aynı gün teslim ediyoruz.";
              return implode("\n", $lines);
          }; ?>
        <div class="glass-card" style="padding:6px 16px;border-radius:18px">
          <?php foreach ($leads as $i => $l): $waNum = wa_number((string)$l['phone']); $msg = $buildMsg($l); ?>
          <div class="pa-logrow" style="<?= $l['status']==='done'?'opacity:.6':'' ?>">
            <div class="pa-logic bx t-<?= $l['status']==='new'?'danger':'primary' ?>"><i data-lucide="<?= $l['status']==='new'?'bell-dot':'check' ?>" class="fg"></i></div>
            <div style="flex:1;min-width:0">
              <div style="display:flex;flex-wrap:wrap;align-items:center;gap:7px">
                <b style="font-size:14.5px"><?= e($l['restaurant_name']) ?></b>
                <span style="font-size:13px;color:rgb(120,105,96)"><?= e($l['name']) ?></span>
                <?php if ($l['package']): ?><span class="pa-tag"><?= e($paketAd[$l['package']] ?? $l['package']) ?></span><?php endif; ?>
              </div>
              <div style="margin-top:5px;display:flex;flex-wrap:wrap;gap:12px;font-size:13px">
                <a href="tel:<?= e(str_replace(' ','',$l['phone'])) ?>" class="fg t-primary" style="display:inline-flex;align-items:center;gap:5px;font-weight:600"><i data-lucide="phone" style="width:13px;height:13px"></i> <?= e($l['phone']) ?></a>
                <?php if ($l['email']): ?><a href="mailto:<?= e($l['email']) ?>" style="display:inline-flex;align-items:center;gap:5px;color:rgb(120,105,96)"><i data-lucide="mail" style="width:13px;height:13px"></i> <?= e($l['email']) ?></a><?php endif; ?>
                <span style="color:rgb(120,105,96)"><?= e($fmtDt($l['created_at'])) ?></span>
              </div>
              <?php if ($l['message']): ?><p style="margin-top:6px;font-size:13px;color:rgb(120,105,96)"><?= e($l['message']) ?></p><?php endif; ?>
              <div style="margin-top:9px;display:flex;flex-wrap:wrap;gap:7px;align-items:center">
                <?php if ($ibanReady): ?>
                  <?php if ($waNum !== ''): ?><a href="https://wa.me/<?= e($waNum) ?>?text=<?= e(rawurlencode($msg)) ?>" target="_blank" rel="noopener" class="lift pa-chip chip-c t-success" style="padding:6px 11px;display:inline-flex;align-items:center;gap:5px"><i data-lucide="message-circle" style="width:13px;height:13px"></i> WhatsApp</a><?php endif; ?>
                  <?php if ($l['email']): ?><a href="mailto:<?= e($l['email']) ?>?subject=<?= e(rawurlencode('menüiste — Ödeme ve Kurulum')) ?>&body=<?= e(rawurlencode($msg)) ?>" class="lift pa-chip chip-c t-primary" style="padding:6px 11px;display:inline-flex;align-items:center;gap:5px"><i data-lucide="mail" style="width:13px;height:13px"></i> E-posta</a><?php endif; ?>
                <?php else: ?>
                  <a onclick="paGo('ayarlar')" class="pa-chip chip-c t-warning" style="cursor:pointer;padding:6px 11px;display:inline-flex;align-items:center;gap:5px"><i data-lucide="alert-triangle" style="width:13px;height:13px"></i> Önce IBAN tanımlayın</a>
                <?php endif; ?>
              </div>
            </div>
            <div style="display:flex;gap:6px;flex-shrink:0">
              <?php if ($l['status'] === 'new'): ?>
                <form method="post" action="/admin/talep/<?= (int)$l['id'] ?>"><?= csrf_field() ?><button name="_action" value="done" class="pa-ib" title="Görüşüldü"><i data-lucide="check"></i></button></form>
              <?php else: ?>
                <form method="post" action="/admin/talep/<?= (int)$l['id'] ?>"><?= csrf_field() ?><button name="_action" value="new" class="pa-ib" title="Yeniden aç"><i data-lucide="rotate-ccw"></i></button></form>
              <?php endif; ?>
              <form method="post" action="/admin/talep/<?= (int)$l['id'] ?>" onsubmit="return confirm('Talep silinsin mi?')"><?= csrf_field() ?><button name="_action" value="delete" class="pa-ib danger" title="Sil"><i data-lucide="trash-2"></i></button></form>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </section>

      <!-- ========== ÖDEMELER ========== -->
      <section class="pa-sec" data-sec="odemeler">
        <div class="pa-h"><i data-lucide="badge-dollar-sign"></i> Ödemeler</div>
        <p class="pa-sub">Bekleyen ödeme bildirimleri ve gönderilecek IBAN bilgileri.</p>

        <?php if (!empty($pendingPayments)): ?>
        <div class="glass-card" style="padding:16px;border-radius:18px;margin-bottom:20px;border:1px solid rgba(22,163,74,.3)">
          <div style="font-weight:800;font-size:15px;display:flex;align-items:center;gap:8px;margin-bottom:4px"><i data-lucide="bell-ring" class="fg t-success" style="width:18px;height:18px"></i> Bekleyen Bildirimler <span class="pa-chip chip-c t-success"><?= count($pendingPayments) ?></span></div>
          <p class="pa-sub" style="margin-bottom:14px">Onaylarsanız abonelik <b>30 gün</b> uzar ve restorana otomatik bilgi verilir.</p>
          <?php foreach ($pendingPayments as $p): ?>
          <div class="glass-solid" style="padding:14px;border-radius:13px;display:flex;flex-wrap:wrap;align-items:center;gap:12px;margin-bottom:8px">
            <div style="flex:1;min-width:200px">
              <div style="display:flex;flex-wrap:wrap;align-items:center;gap:7px"><b><?= e($p['rest_name']) ?></b><span style="font-size:11px;color:rgb(120,105,96);font-family:monospace">/r/<?= e($p['rest_slug']) ?></span><?php if (!empty($p['amount'])): ?><span class="pa-chip chip-c t-primary"><?= e($p['amount']) ?></span><?php endif; ?></div>
              <div style="font-size:12px;color:rgb(120,105,96);margin-top:3px">Bildirim: <?= e($fmtDt($p['created_at'])) ?><?php if (!empty($p['rest_expires'])): ?> · Mevcut bitiş: <b><?= e(substr((string)$p['rest_expires'],0,10)) ?></b><?php endif; ?></div>
              <?php if (!empty($p['note'])): ?><div style="font-size:12.5px;margin-top:3px">“<?= e($p['note']) ?>”</div><?php endif; ?>
              <?php if (!empty($p['receipt'])): ?>
              <div style="margin-top:7px;display:flex;flex-wrap:wrap;align-items:center;gap:7px">
                <a href="/admin/dekont/<?= (int)$p['id'] ?>" target="_blank" rel="noopener" class="pa-chip chip-c t-primary" style="padding:5px 10px;display:inline-flex;align-items:center;gap:5px"><i data-lucide="receipt" style="width:13px;height:13px"></i> Dekontu gör</a>
                <?php if ((int)($p['ocr_matched'] ?? 0) === 1): ?>
                  <span class="pa-chip chip-c t-success" style="padding:5px 9px"><i data-lucide="badge-check" style="width:12px;height:12px;display:inline"></i> Kod eşleşti</span>
                <?php else: ?>
                  <span class="pa-chip chip-c t-warning" style="padding:5px 9px">Kod okunamadı — kontrol edin</span>
                <?php endif; ?>
                <?php if (!empty($p['ocr_amount'])): ?><span class="pa-tag">OCR tutar: <?= e($p['ocr_amount']) ?></span><?php endif; ?>
              </div>
              <?php if (!empty($p['ocr_raw'])): ?><div style="font-size:11.5px;color:rgb(120,105,96);margin-top:4px"><i data-lucide="scan-line" style="width:12px;height:12px;display:inline;vertical-align:-2px"></i> <?= e($p['ocr_raw']) ?></div><?php endif; ?>
              <?php endif; ?>
            </div>
            <div style="display:flex;gap:8px;flex-shrink:0">
              <form method="post" action="/admin/odeme-bildir/<?= (int)$p['id'] ?>/onayla" onsubmit="this.querySelector('button').disabled=true"><?= csrf_field() ?><button type="submit" class="lift" style="height:38px;padding:0 15px;border-radius:11px;color:#fff;font-weight:700;font-size:12.5px;background:#16a34a;border:none;cursor:pointer;display:inline-flex;align-items:center;gap:6px"><i data-lucide="check" style="width:14px;height:14px"></i> Onayla (+30g)</button></form>
              <form method="post" action="/admin/odeme-bildir/<?= (int)$p['id'] ?>/reddet" onsubmit="return confirm('Reddedilsin mi?')"><?= csrf_field() ?><button type="submit" class="pa-ib danger" title="Reddet"><i data-lucide="x"></i></button></form>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="glass-card" style="padding:18px;border-radius:18px">
          <div style="font-weight:800;font-size:15px;display:flex;align-items:center;gap:8px;margin-bottom:4px"><i data-lucide="landmark" class="fg t-primary" style="width:18px;height:18px"></i> Ödeme Bilgileri (IBAN)</div>
          <p class="pa-sub" style="margin-bottom:16px">Onayladığınız başvuru sahiplerine bu bilgiler gönderilir.</p>
          <form method="post" action="/admin/odeme" style="display:grid;grid-template-columns:1fr;gap:12px" class="pa-form2"><?= csrf_field() ?>
            <div class="field-wrap"><i data-lucide="building-2" class="ic"></i><input class="float-input" type="text" name="payment_bank" id="pay-bank" placeholder=" " value="<?= e($paymentBank ?? '') ?>" autocomplete="off"><label for="pay-bank">Banka adı</label></div>
            <div class="field-wrap"><i data-lucide="user-round" class="ic"></i><input class="float-input" type="text" name="payment_name" id="pay-name" placeholder=" " value="<?= e($paymentName ?? '') ?>" autocomplete="off"><label for="pay-name">Hesap sahibi</label></div>
            <div class="field-wrap" style="grid-column:1/-1"><i data-lucide="credit-card" class="ic"></i><input class="float-input" type="text" name="payment_iban" id="pay-iban" placeholder=" " value="<?= e($paymentIban ?? '') ?>" autocomplete="off" style="text-transform:uppercase"><label for="pay-iban">IBAN (TR…)</label></div>
            <div class="field-wrap" style="grid-column:1/-1"><i data-lucide="pencil" class="ic"></i><input class="float-input" type="text" name="payment_note" id="pay-note" placeholder=" " value="<?= e($paymentNote ?? '') ?>" autocomplete="off"><label for="pay-note">Açıklama (opsiyonel)</label></div>
            <div style="grid-column:1/-1"><button type="submit" class="lift btn-primary" style="height:46px;padding:0 22px;border-radius:13px;font-weight:700;font-size:14px;display:inline-flex;align-items:center;gap:8px"><i data-lucide="save" style="width:17px;height:17px"></i> Kaydet</button></div>
          </form>
        </div>
      </section>

      <!-- ========== LOGLAR ========== -->
      <section class="pa-sec" data-sec="loglar">
        <div class="pa-h"><i data-lucide="scroll-text"></i> Loglar</div>
        <p class="pa-sub">Giriş kayıtları, yönetici işlemleri, restoran hareketleri ve e-posta/SMS geçmişi.</p>

        <div class="pa-tabs">
          <button class="pa-tab active" data-tab="aktivite" onclick="paLogTab('aktivite')">Aktivite</button>
          <button class="pa-tab" data-tab="mail" onclick="paLogTab('mail')">E-posta / SMS</button>
        </div>

        <!-- Aktivite -->
        <div class="pa-panel pa-on" data-tab="aktivite">
          <div class="pa-filters">
            <select class="zselect" id="logRest" style="min-width:170px" onchange="paFilterLogs()">
              <option value="">Tüm restoranlar</option>
              <?php foreach ($rows as $row): $r = $row['r']; ?><option value="<?= e($r['slug']) ?>"><?= e($r['name']) ?></option><?php endforeach; ?>
            </select>
            <select class="zselect" id="logType" style="min-width:160px" onchange="paFilterLogs()">
              <option value="">Tüm olaylar</option>
              <option value="login">Girişler</option>
              <option value="fail">Başarısız girişler</option>
              <option value="order">Siparişler</option>
              <option value="product">Ürün/Kategori</option>
              <option value="payment">Ödemeler</option>
              <option value="platform">Yönetici işlemleri</option>
            </select>
            <input class="zinput" id="logSearch" placeholder="Ara…" style="min-width:150px;flex:1" oninput="paFilterLogs()">
          </div>
          <div class="glass-card" style="padding:6px 16px;border-radius:18px" id="logList">
            <?php if (empty($activity)): ?>
              <div class="pa-empty"><i data-lucide="inbox"></i><p>Henüz hareket kaydı yok.</p></div>
            <?php else: foreach ($activity as $a): [$lbl,$ic,$c] = $evmeta($a['event']); ?>
              <div class="pa-logrow" data-slug="<?= e($a['rest_slug'] ?? '') ?>" data-event="<?= e($a['event']) ?>" data-text="<?= e(mb_strtolower($lbl.' '.($a['detail']??'').' '.($a['rest_name']??''))) ?>">
                <div class="pa-logic bx t-<?= $c ?>"><i data-lucide="<?= $ic ?>" class="fg"></i></div>
                <div style="flex:1;min-width:0">
                  <div style="font-weight:600;font-size:14px"><?= e($lbl) ?><?php if (!empty($a['detail'])): ?> <span style="font-weight:400;color:rgb(120,105,96)">— <?= e($a['detail']) ?></span><?php endif; ?></div>
                  <div class="pa-logmeta">
                    <span class="pa-tag"><?= e($actorLabel[$a['actor']] ?? $a['actor']) ?></span>
                    <?php if (!empty($a['rest_name'])): ?><span><i data-lucide="store" style="width:12px;height:12px;display:inline"></i> <?= e($a['rest_name']) ?></span><?php endif; ?>
                    <?php if (!empty($a['ip'])): ?><span style="font-family:monospace;font-size:11px"><?= e($a['ip']) ?></span><?php endif; ?>
                    <span><?= e($fmtDt($a['created_at'])) ?></span>
                  </div>
                </div>
              </div>
            <?php endforeach; endif; ?>
          </div>
          <p class="pa-sub" id="logEmpty" style="display:none;text-align:center;margin-top:14px">Filtreye uyan kayıt yok.</p>
        </div>

        <!-- Mail / SMS -->
        <div class="pa-panel" data-tab="mail">
          <div class="glass-card" style="padding:6px 16px;border-radius:18px">
            <?php if (empty($mailLog)): ?>
              <div class="pa-empty"><i data-lucide="mail"></i><p>Henüz e-posta/SMS kaydı yok.</p></div>
            <?php else: foreach ($mailLog as $ml): $ok = (int)$ml['ok']===1; $isSms = ($ml['channel']??'mail')==='sms'; ?>
              <div class="pa-logrow">
                <div class="pa-logic bx t-<?= $ok?'success':'danger' ?>"><i data-lucide="<?= $isSms?'message-square':'mail' ?>" class="fg"></i></div>
                <div style="flex:1;min-width:0">
                  <div style="font-weight:600;font-size:14px"><?= e($ml['subject'] ?: ($isSms?'SMS':'E-posta')) ?> <span style="font-weight:400;color:rgb(120,105,96)">→ <?= e($ml['recipient']) ?></span></div>
                  <div class="pa-logmeta">
                    <span class="pa-tag" style="background:rgba(var(--c),.12)"><?= $isSms?'SMS':'E-posta' ?></span>
                    <span class="fg t-<?= $ok?'success':'danger' ?>" style="font-weight:700"><?= $ok?'Gönderildi':'Hata' ?></span>
                    <?php if (!$ok && !empty($ml['error'])): ?><span style="color:rgb(220,38,38)"><?= e($ml['error']) ?></span><?php endif; ?>
                    <span><?= e($fmtDt($ml['created_at'])) ?></span>
                  </div>
                </div>
              </div>
            <?php endforeach; endif; ?>
          </div>
        </div>
      </section>

      <!-- ========== DEMO ========== -->
      <section class="pa-sec" data-sec="demo">
        <div class="pa-h"><i data-lucide="sparkles"></i> Demo Yönetimi</div>
        <p class="pa-sub">Sitedeki public demo (20 dk'da bir sıfırlanır) ve müşterilerinize özel açtığınız kalıcı demolar.</p>

        <!-- Ana public demo -->
        <div class="glass-card" style="padding:20px;border-radius:18px;margin-bottom:18px">
          <?php if ($demoRest): ?>
          <div style="display:flex;flex-wrap:wrap;align-items:center;gap:14px;margin-bottom:16px">
            <div class="pa-rav bx t-primary" style="width:52px;height:52px"><i data-lucide="sparkles" class="fg" style="width:22px;height:22px"></i></div>
            <div style="flex:1;min-width:180px">
              <div style="font-weight:800;font-size:16px;display:flex;align-items:center;gap:8px"><?= e($demoRest['name']) ?> <span class="pa-chip chip-c t-primary">Ana public demo</span></div>
              <div style="font-size:12.5px;color:rgb(120,105,96);font-family:monospace">/r/<?= e($demoRest['slug']) ?></div>
            </div>
            <span class="pa-chip chip-c t-secondary">Son sıfırlama: <?= e($demoResetTxt) ?></span>
          </div>
          <div style="display:flex;flex-wrap:wrap;gap:10px">
            <a href="/r/<?= e($demoRest['slug']) ?>" target="_blank" rel="noopener" class="lift glass-solid" style="height:42px;padding:0 16px;border-radius:12px;font-weight:700;font-size:13px;display:inline-flex;align-items:center;gap:7px;color:rgb(194,65,12)"><i data-lucide="external-link" style="width:15px;height:15px"></i> Aç</a>
            <form method="post" action="/admin/restoran/<?= (int)$demoRest['id'] ?>" target="_blank"><?= csrf_field() ?><input type="hidden" name="_action" value="gir">
              <button type="submit" class="lift glass-solid" style="height:42px;padding:0 16px;border-radius:12px;font-weight:700;font-size:13px;display:inline-flex;align-items:center;gap:7px;color:rgb(194,65,12);cursor:pointer;font-family:inherit"><i data-lucide="log-in" style="width:15px;height:15px"></i> Panel</button></form>
            <form method="post" action="/admin/demo-yenile" onsubmit="this.querySelector('button').disabled=true;this.querySelector('button').innerHTML='Çevriliyor…'"><?= csrf_field() ?>
              <button type="submit" class="lift btn-primary" style="height:42px;padding:0 18px;border-radius:12px;font-weight:700;font-size:13px;display:inline-flex;align-items:center;gap:7px"><i data-lucide="languages" style="width:15px;height:15px"></i> 5 Dile Çevir & Yenile</button></form>
          </div>
          <?php else: ?>
          <div class="pa-empty"><i data-lucide="alert-triangle"></i><p>Ana demo (<code><?= e(DEMO_SLUG) ?></code>) bulunamadı.</p></div>
          <?php endif; ?>
        </div>

        <!-- Yeni müşteri demosu -->
        <details class="glass-card" style="padding:18px;border-radius:18px;margin-bottom:18px" open>
          <summary style="cursor:pointer;font-weight:800;font-size:15px;display:flex;align-items:center;gap:8px;list-style:none">
            <i data-lucide="plus-circle" class="fg t-primary" style="width:19px;height:19px"></i> Müşteriye Özel Demo Oluştur
          </summary>
          <p class="pa-sub" style="margin:10px 0 16px">Kalıcı bir demo açar (otomatik sıfırlanmaz). İsterseniz ana demo menüsünü kopyalar; panele girip müşteriye göre düzenler, /r/slug linkini paylaşırsınız.</p>
          <form method="post" action="/admin/demo-ekle" style="display:grid;grid-template-columns:1fr;gap:12px" class="pa-form2"><?= csrf_field() ?>
            <div class="field-wrap"><i data-lucide="store" class="ic"></i>
              <input class="float-input" type="text" name="name" id="dm-name" placeholder=" " required autocomplete="off">
              <label for="dm-name">Demo adı (ör. Kebapçı Demo)</label></div>
            <div class="field-wrap"><i data-lucide="link" class="ic"></i>
              <input class="float-input" type="text" name="slug" id="dm-slug" placeholder=" " required autocomplete="off" pattern="[a-z0-9]+(-[a-z0-9]+)*" title="Küçük harf, rakam ve tire">
              <label for="dm-slug">Slug (/r/…)</label></div>
            <label style="grid-column:1/-1;display:flex;align-items:center;gap:9px;font-size:14px;cursor:pointer;font-weight:600">
              <input type="checkbox" name="clone" value="1" checked style="width:17px;height:17px;accent-color:#c2410c"> Ana demo menüsünü kopyala (boş demo yerine hazır menü)
            </label>
            <div style="grid-column:1/-1">
              <button type="submit" class="lift btn-primary" style="height:46px;padding:0 22px;border-radius:13px;font-weight:700;font-size:14px;display:inline-flex;align-items:center;gap:8px"><i data-lucide="sparkles" style="width:17px;height:17px"></i> Demo Oluştur</button>
            </div>
          </form>
        </details>

        <!-- Müşteri demoları listesi -->
        <?php
          $custDemos = array_values(array_filter($demos ?? [], fn($d) => ($d['slug'] ?? '') !== DEMO_SLUG));
        ?>
        <div class="pa-h" style="font-size:16px"><i data-lucide="users"></i> Müşteri Demoları
          <span class="pa-chip chip-c t-primary" style="font-size:12px"><?= count($custDemos) ?></span></div>
        <p class="pa-sub">Açtığınız kalıcı demolar. Her birinin kendi linki vardır; müşterinizle paylaşabilirsiniz.</p>
        <?php if (empty($custDemos)): ?>
          <div class="glass-card pa-empty" style="border-radius:18px"><i data-lucide="sparkles"></i><p>Henüz müşteri demosu yok. Yukarıdan oluşturun.</p></div>
        <?php else: ?>
        <div class="pa-rgrid">
          <?php foreach ($custDemos as $d): $did = (int)$d['id']; ?>
          <div class="glass-card pa-rcard">
            <div class="top">
              <div class="pa-rav bx t-primary"><i data-lucide="sparkles" class="fg" style="width:18px;height:18px"></i></div>
              <div style="flex:1;min-width:0">
                <div style="font-weight:800;font-size:15px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= e($d['name']) ?></div>
                <div style="font-size:12px;color:rgb(120,105,96);font-family:monospace">/r/<?= e($d['slug']) ?></div>
              </div>
              <span class="pa-chip chip-c t-<?= (int)$d['active'] ? 'success' : 'secondary' ?>"><?= (int)$d['active'] ? 'Aktif' : 'Pasif' ?></span>
            </div>
            <div class="pa-acts">
              <a href="/r/<?= e($d['slug']) ?>" target="_blank" rel="noopener" class="pa-ib" title="Demoyu aç"><i data-lucide="external-link"></i></a>
              <form method="post" action="/admin/restoran/<?= $did ?>" target="_blank" style="display:inline"><?= csrf_field() ?><input type="hidden" name="_action" value="gir">
                <button type="submit" class="pa-ib" title="Panele gir / düzenle"><i data-lucide="pencil"></i></button></form>
              <button type="button" class="pa-ib" title="Linki kopyala" onclick="navigator.clipboard&&navigator.clipboard.writeText(location.origin+'/r/<?= e($d['slug']) ?>');this.classList.add('fg');this.setAttribute('title','Kopyalandı')"><i data-lucide="copy"></i></button>
              <form method="post" action="/admin/restoran/<?= $did ?>" style="display:inline"><?= csrf_field() ?><input type="hidden" name="_action" value="toggle">
                <button type="submit" class="pa-ib" title="<?= (int)$d['active'] ? 'Pasifleştir' : 'Aktifleştir' ?>"><i data-lucide="<?= (int)$d['active'] ? 'pause' : 'play' ?>"></i></button></form>
              <form method="post" action="/admin/restoran/<?= $did ?>" style="display:inline" onsubmit="return confirm('<?= e($d['name']) ?> demosu ve tüm menüsü silinecek. Emin misiniz?')"><?= csrf_field() ?><input type="hidden" name="_action" value="delete">
                <button type="submit" class="pa-ib danger" title="Sil"><i data-lucide="trash-2"></i></button></form>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </section>

      <!-- ========== AYARLAR ========== -->
      <section class="pa-sec" data-sec="ayarlar">
        <div class="pa-h"><i data-lucide="settings"></i> Ayarlar</div>
        <p class="pa-sub">Yönetici hesabı, bildirimler ve entegrasyonlar.</p>

        <!-- Hesap -->
        <div class="glass-card" style="padding:18px;border-radius:18px;margin-bottom:18px">
          <div style="font-weight:800;font-size:15px;display:flex;align-items:center;gap:8px;margin-bottom:4px"><i data-lucide="user-cog" class="fg t-primary" style="width:18px;height:18px"></i> Yönetici Hesabı</div>
          <p class="pa-sub" style="margin-bottom:16px">Giriş kullanıcı adı: <b><?= e($platformUsername) ?></b>. Değiştirmek istediğiniz alanları doldurun.</p>
          <form method="post" action="/admin/hesap" style="display:grid;grid-template-columns:1fr;gap:12px" class="pa-form2" autocomplete="off"><?= csrf_field() ?>
            <div class="field-wrap"><i data-lucide="user-round" class="ic"></i><input class="float-input" type="text" name="username" id="ac-user" placeholder=" " value="<?= e($platformUsername) ?>" autocomplete="off" pattern="[a-zA-Z0-9._-]{3,32}"><label for="ac-user">Kullanıcı adı</label></div>
            <div></div>
            <div class="field-wrap"><i data-lucide="lock" class="ic"></i><input class="float-input" type="password" name="password" id="ac-pass" placeholder=" " autocomplete="new-password"><label for="ac-pass">Yeni şifre (boş = değişmez)</label></div>
            <div class="field-wrap"><i data-lucide="lock-keyhole" class="ic"></i><input class="float-input" type="password" name="password2" id="ac-pass2" placeholder=" " autocomplete="new-password"><label for="ac-pass2">Yeni şifre (tekrar)</label></div>
            <div style="grid-column:1/-1"><button type="submit" class="lift btn-primary" style="height:46px;padding:0 22px;border-radius:13px;font-weight:700;font-size:14px;display:inline-flex;align-items:center;gap:8px"><i data-lucide="save" style="width:17px;height:17px"></i> Hesabı Güncelle</button></div>
          </form>
        </div>

        <!-- Bildirimler -->
        <div class="glass-card" style="padding:18px;border-radius:18px;margin-bottom:18px">
          <div style="font-weight:800;font-size:15px;display:flex;align-items:center;gap:8px;margin-bottom:4px"><i data-lucide="send" class="fg t-primary" style="width:18px;height:18px"></i> Bildirimler & Entegrasyonlar</div>
          <p class="pa-sub" style="margin-bottom:16px">Yeni talep/açılışta Telegram bildirimi. @userinfobot ile chat ID öğrenin.</p>
          <form method="post" action="/admin/bildirim" style="display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end"><?= csrf_field() ?>
            <input class="zinput" style="min-width:180px;flex:1" type="text" name="telegram_chat_id" placeholder="Telegram chat ID" value="<?= e($telegramChatId ?? '') ?>" autocomplete="off">
            <input class="zinput" style="min-width:170px;flex:1" type="tel" name="admin_phone" placeholder="Admin telefonu (SMS)" value="<?= e($adminPhone ?? '') ?>" autocomplete="off">
            <input class="zinput" style="min-width:210px;flex:1" type="tel" name="new_member_sms_phone" placeholder="Yeni üye SMS telefonu" value="<?= e($newMemberSmsPhone ?? '') ?>" autocomplete="tel">
            <input class="zinput" style="min-width:230px;flex:1" type="text" name="unsplash_key" placeholder="Unsplash Access Key" value="<?= e($unsplashKey ?? '') ?>" autocomplete="off">
            <button type="submit" class="lift btn-primary" style="height:46px;padding:0 20px;border-radius:12px;font-weight:700;font-size:14px;display:inline-flex;align-items:center;gap:7px"><i data-lucide="save" style="width:16px;height:16px"></i> Kaydet</button>
          </form>
          <div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:12px">
            <form method="post" action="/admin/bildirim/test"><?= csrf_field() ?><button type="submit" class="lift glass-solid" style="height:42px;padding:0 16px;border-radius:11px;font-weight:700;font-size:13px;display:inline-flex;align-items:center;gap:7px;color:rgb(194,65,12);cursor:pointer;font-family:inherit"><i data-lucide="send-horizontal" style="width:15px;height:15px"></i> Telegram testi</button></form>
          </div>
          <div style="margin-top:16px;padding-top:16px;border-top:1px solid rgba(194,65,12,.1)">
            <div style="font-weight:700;font-size:13.5px;display:flex;align-items:center;gap:7px;margin-bottom:10px"><i data-lucide="mail-check" class="fg t-primary" style="width:15px;height:15px"></i> E-posta & SMS testi</div>
            <form method="post" action="/admin/mail-test" style="display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end"><?= csrf_field() ?>
              <input class="zinput" style="min-width:200px;flex:1" type="email" name="test_email" placeholder="test@e-posta.com" autocomplete="off">
              <input class="zinput" style="min-width:160px;flex:1" type="tel" name="test_phone" placeholder="05XX XXX XX XX" autocomplete="off">
              <button type="submit" class="lift btn-primary" style="height:44px;padding:0 18px;border-radius:12px;font-weight:700;font-size:13.5px;display:inline-flex;align-items:center;gap:7px"><i data-lucide="send-horizontal" style="width:15px;height:15px"></i> Test gönder</button>
            </form>
          </div>
        </div>
      </section>

      <p style="text-align:center;font-size:12px;color:rgb(120,105,96);margin-top:26px"><span class="brand-wm">menü<span class="d">iste.</span></span> Platform © <?= date('Y') ?></p>
    </main>
  </div>
</div>

<script>
(function(){
  var side=document.getElementById('paSide'), ov=document.getElementById('paOverlay'),
      burger=document.getElementById('paBurger'), title=document.getElementById('paTitle'),
      nav=document.getElementById('paNav');
  var titles={genel:'Genel Bakış',restoranlar:'Restoranlar',talepler:'Kayıt Talepleri',odemeler:'Ödemeler',loglar:'Loglar',demo:'Demo',ayarlar:'Ayarlar'};

  function openDrawer(){ side.classList.add('open'); ov.classList.add('show'); }
  function closeDrawer(){ side.classList.remove('open'); ov.classList.remove('show'); }
  burger.addEventListener('click', openDrawer);
  ov.addEventListener('click', closeDrawer);

  window.paGo=function(sec){
    if(!titles[sec]) sec='genel';
    document.querySelectorAll('.pa-sec').forEach(function(s){ s.classList.toggle('pa-on', s.getAttribute('data-sec')===sec); });
    document.querySelectorAll('#paNav a').forEach(function(a){ a.classList.toggle('active', a.getAttribute('data-sec')===sec); });
    title.textContent=titles[sec];
    if(history.replaceState) history.replaceState(null,'','#'+sec); else location.hash=sec;
    window.scrollTo(0,0);
    closeDrawer();
    if(window.lucide) lucide.createIcons();
  };
  nav.addEventListener('click', function(e){
    var a=e.target.closest('a[data-sec]'); if(!a) return;
    e.preventDefault(); paGo(a.getAttribute('data-sec'));
  });

  // Log sekmeleri
  window.paLogTab=function(t){
    document.querySelectorAll('.pa-tab').forEach(function(b){ b.classList.toggle('active', b.getAttribute('data-tab')===t); });
    document.querySelectorAll('.pa-panel').forEach(function(p){ p.classList.toggle('pa-on', p.getAttribute('data-tab')===t); });
    if(window.lucide) lucide.createIcons();
  };

  // Log filtresi
  var typeMap={ login:['login','platform_login'], fail:['login_fail','platform_login_fail'],
    order:['order_new','order_status'], product:['product_add','product_delete','category_add','category_delete'],
    payment:['payment_approve','payment_reject'],
    platform:['restaurant_create','restaurant_toggle','password_reset','impersonate','restaurant_delete','subscription','account_update'] };
  window.paFilterLogs=function(){
    var rest=document.getElementById('logRest').value,
        type=document.getElementById('logType').value,
        q=(document.getElementById('logSearch').value||'').toLowerCase().trim();
    var evs=type?typeMap[type]:null, shown=0;
    document.querySelectorAll('#logList .pa-logrow').forEach(function(row){
      var ok=true;
      if(rest && row.getAttribute('data-slug')!==rest) ok=false;
      if(ok && evs && evs.indexOf(row.getAttribute('data-event'))<0) ok=false;
      if(ok && q && (row.getAttribute('data-text')||'').indexOf(q)<0) ok=false;
      row.style.display=ok?'':'none'; if(ok) shown++;
    });
    var em=document.getElementById('logEmpty'); if(em) em.style.display=shown?'none':'block';
  };
  window.paShowLogs=function(slug){
    paGo('loglar'); paLogTab('aktivite');
    var sel=document.getElementById('logRest'); if(sel){ sel.value=slug; paFilterLogs(); }
  };

  // Tarayıcı ileri/geri veya dış #bağlantı — bölümü senkronla
  window.addEventListener('hashchange', function(){
    var hh=(location.hash||'').replace('#',''); if(titles[hh]) paGo(hh);
  });

  // İlk yükleme: hash'e göre
  var h=(location.hash||'').replace('#','');
  paGo(titles[h]?h:'genel');
})();
</script>
</body>
</html>
