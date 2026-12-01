<?php
/* Zetan panel kabuğu — sidebar + topbar. Beklenen: $rest, $page, $pageTitle, ops: $pageSub, $ordersBadge */
$pageTitle = $pageTitle ?? 'Panel';
$ordersBadge = $ordersBadge ?? 0;
$restInitial = mb_strtoupper(mb_substr($rest['name'] ?: 'M', 0, 1), 'UTF-8');
$isPro = plan_is_pro($rest);
$restoranNav = [
    ['dashboard', '/panel', 'layout-dashboard', 'Pano'],
];
if ($isPro) {
    $restoranNav[] = ['orders', '/panel/siparisler', 'bell-ring', 'Siparişler'];
    $restoranNav[] = ['history', '/panel/gecmis', 'history', 'Sipariş Geçmişi'];
    $restoranNav[] = ['stats', '/panel/istatistik', 'chart-column', 'İstatistik'];
}
$restoranNav[] = ['feedbacks', '/panel/degerlendirmeler', 'star', 'Değerlendirmeler'];
$restoranNav[] = ['tables', '/panel/masalar', 'armchair', 'Masalar'];
if ($isPro) {
    $restoranNav[] = ['tabs', '/panel/adisyon', 'wallet', 'Adisyon'];
}
$menuNav = [
    ['categories', '/panel/categories', 'tags', 'Kategoriler'],
    ['products', '/panel/products', 'utensils', 'Ürünler'],
    ['qr', '/panel/qr', 'qr-code', 'QR Kod'],
];
if ($isPro) {
    $menuNav[] = ['ai-asistan', '/panel/ai-asistan', 'bot', 'AI Asistan'];
}
$nav = [
    ['Restoran', $restoranNav],
    ['Menü', $menuNav],
    ['Hesap', [
        ['settings', '/panel/settings', 'settings', 'Ayarlar'],
    ]],
];
?><!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?> — <?= e($rest['name']) ?> | Menü İste</title>
<meta name="robots" content="noindex,nofollow">
<meta name="theme-color" content="#c2410c">
<meta name="csrf" content="<?= e(csrf_token()) ?>">
<link rel="icon" type="image/svg+xml" href="/favicon.svg">
<link rel="shortcut icon" href="/favicon.ico">
<link rel="manifest" href="/manifest.webmanifest">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="apple-mobile-web-app-title" content="menüiste">
<script>(function(){try{if(localStorage.theme==='dark')document.documentElement.classList.add('dark')}catch(e){}})();</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@700;800&family=Outfit:wght@300;400;500;600;700;800&family=Caveat:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/zetan-tw.css?v=<?= @filemtime(PUBLIC_DIR . '/assets/css/zetan-tw.css') ?>">
<link rel="stylesheet" href="/assets/css/zetan-theme.css?v=<?= @filemtime(PUBLIC_DIR . '/assets/css/zetan-theme.css') ?>">
<script defer src="https://unpkg.com/lucide@0.462.0/dist/umd/lucide.min.js"></script>
<style>body{background:#faf9f7}html.dark body{background:#1f2128}</style>
</head>
<body class="font-outfit">
<div class="backdrop-mesh"><div class="b3"></div></div>
<div class="app-shell relative z-10 flex h-screen overflow-hidden">
  <div id="left-backdrop" class="drawer-backdrop lg:hidden"></div>

  <!-- SIDEBAR -->
  <aside id="left-sidebar" class="w-64 flex-shrink-0 flex flex-col glass-solid h-full">
    <a href="/panel" class="p-5 border-b border-primary/[.08] flex items-center gap-2.5">
      <?php if (!empty($rest['logo'])): ?>
        <img src="<?= e($rest['logo']) ?>" alt="" class="w-9 h-9 rounded-xl object-cover">
      <?php else: ?>
        <span class="w-9 h-9 rounded-xl btn-primary grid place-items-center text-white font-bold"><?= e($restInitial) ?></span>
      <?php endif; ?>
      <div class="min-w-0">
        <div class="font-extrabold text-app-dark dark:text-white leading-tight text-[16px] truncate"><?= e($rest['name']) ?></div>
        <div class="text-[10px] text-secondary dark:text-darkSecondary tracking-wider"><span class="brand-wm">menü<span class="d text-primary">iste.</span></span></div>
      </div>
    </a>
    <div class="p-3">
      <a href="/r/<?= e($rest['slug']) ?>" target="_blank" class="lift btn-primary w-full h-11 flex items-center justify-center gap-2 rounded-app text-white font-semibold text-sm">
        <i data-lucide="external-link" class="w-4 h-4"></i> Menüyü Gör
      </a>
    </div>
    <div class="flex-1 overflow-y-auto app-scroll px-3 pb-4">
      <?php foreach ($nav as [$grup, $items]): ?>
        <h6 class="px-3 mb-1.5 mt-2 text-[10px] font-bold uppercase tracking-wider text-secondary/70 dark:text-darkSecondary/70"><?= e($grup) ?></h6>
        <ul class="space-y-0.5 mb-2">
          <?php foreach ($items as [$key, $href, $icon, $label]): ?>
            <li><a href="<?= $href ?>" class="nav-item nav-ic <?= $page === $key ? 'active' : '' ?> flex items-center gap-3 px-3 py-2 text-sm rounded-app text-font-color dark:text-dark-font hover:text-primary hover:bg-primary/5">
              <i data-lucide="<?= $icon ?>" class="w-[18px] h-[18px] flex-shrink-0"></i>
              <span class="flex-1"><?= e($label) ?></span>
              <?php if ($key === 'orders' && $ordersBadge > 0): ?><span class="text-[10px] bg-danger/10 text-danger rounded px-1.5 py-0.5 font-bold"><?= (int)$ordersBadge ?></span><?php endif; ?>
            </a></li>
          <?php endforeach; ?>
        </ul>
      <?php endforeach; ?>
    </div>
    <div class="p-3 border-t border-primary/[.08]">
      <form method="post" action="/panel/logout"><?= csrf_field() ?>
        <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 text-sm rounded-app text-secondary dark:text-darkSecondary hover:bg-danger/10 hover:text-danger transition">
          <i data-lucide="log-out" class="w-4 h-4"></i> Çıkış Yap
        </button>
      </form>
    </div>
  </aside>

  <!-- MAIN -->
  <main class="app-main flex-1 flex flex-col min-w-0 relative">
    <header class="h-16 flex items-center justify-between gap-2 px-3 sm:px-6 border-b border-primary/[.06] glass-solid z-20 flex-shrink-0">
      <div class="flex items-center gap-2 sm:gap-3 min-w-0 flex-1">
        <button id="open-left" class="lg:hidden w-11 h-11 grid place-items-center rounded-xl bg-primary/10 text-primary"><i data-lucide="menu" class="w-5 h-5"></i></button>
        <div class="min-w-0 flex-1">
          <?php if (!empty($pageSub)): ?><div class="text-[11px] text-secondary dark:text-darkSecondary uppercase tracking-wider font-semibold hidden sm:block"><?= e($pageSub) ?></div><?php endif; ?>
          <div class="font-semibold text-app-dark dark:text-white text-[15px] truncate"><?= e($pageTitle) ?></div>
        </div>
      </div>
      <div class="flex items-center gap-1.5 sm:gap-2 flex-shrink-0">
        <?php if ($isPro): ?>
        <a href="/panel/siparisler" class="relative w-10 h-10 grid place-items-center rounded-xl hover:bg-primary/10 text-secondary dark:text-darkSecondary" title="Siparişler">
          <i data-lucide="bell" class="w-4 h-4"></i>
          <?php if ($ordersBadge > 0): ?><span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 grid place-items-center rounded-full bg-danger text-white text-[10px] font-bold"><?= (int)$ordersBadge ?></span><?php endif; ?>
        </a>
        <?php endif; ?>
        <button type="button" data-theme-toggle class="w-10 h-10 grid place-items-center rounded-xl hover:bg-primary/10 text-secondary dark:text-darkSecondary" title="Tema"><i data-lucide="moon" class="w-4 h-4"></i></button>
        <a href="/panel/settings" class="lift w-10 h-10 grid place-items-center rounded-xl glass-solid text-app-dark dark:text-white font-semibold text-sm" title="<?= e($rest['name']) ?>"><?= e($restInitial) ?></a>
      </div>
    </header>
    <?php
    // Standart paket bandı — Profesyonel özelliklerinin kilitli olduğunu belirtir
    if (!$isPro): ?>
    <div class="flex-shrink-0 flex items-center gap-x-2 gap-y-1 flex-wrap px-4 sm:px-6 py-2 text-[13px] font-medium bg-secondary/10 text-app-dark dark:text-white border-b border-primary/[.08]">
      <i data-lucide="lock" class="w-4 h-4 flex-shrink-0 text-secondary dark:text-darkSecondary"></i>
      <span><b>Standart paket.</b> Masadan sipariş, adisyon, sipariş geçmişi, istatistik ve yapay zekâ <b>Profesyonel</b> pakete özeldir.</span>
      <a href="/iletisim" class="ml-auto inline-flex items-center gap-1.5 rounded-lg bg-primary text-white px-3 py-1 text-[12.5px] font-bold whitespace-nowrap"><i data-lucide="rocket" class="w-3.5 h-3.5"></i> Profesyonel'e geç</a>
    </div>
    <?php endif;
    // Abonelik uyarı bandı — bitişe 7 günden az kaldıysa sarı, geçtiyse kırmızı
    $subExp = trim((string)($rest['expires_at'] ?? ''));
    if ($subExp !== ''):
        $subDays = (int)floor((strtotime($subExp) - strtotime(date('Y-m-d'))) / 86400);
        if ($subDays < 0): ?>
    <div class="flex-shrink-0 px-4 sm:px-6 py-2 text-[13px] font-semibold bg-danger/10 text-danger border-b border-danger/20 flex items-center gap-2">
      <i data-lucide="alert-octagon" class="w-4 h-4 flex-shrink-0"></i>
      <span>Aboneliğiniz sona erdi — siparişler durduruldu. Yenilemek için bize ulaşın.</span>
    </div>
        <?php elseif ($subDays <= 7): ?>
    <div class="flex-shrink-0 px-4 sm:px-6 py-2 text-[13px] font-semibold bg-warning/10 text-warning border-b border-warning/20 flex items-center gap-2">
      <i data-lucide="alert-triangle" class="w-4 h-4 flex-shrink-0"></i>
      <span>Aboneliğiniz <?= e(date('d.m.Y', strtotime($subExp))) ?> tarihinde sona eriyor.</span>
    </div>
        <?php endif; ?>
    <?php endif; ?>
    <?php
    // Platform yöneticisi impersonate bandı — hata müdahalesi/destek için
    if (!empty($_SESSION['admin_impersonate'])): ?>
    <div class="flex-shrink-0 px-4 sm:px-6 py-2 text-[13px] font-semibold bg-primary/10 text-primary border-b border-primary/20 flex items-center gap-x-2 gap-y-1 flex-wrap">
      <i data-lucide="shield-check" class="w-4 h-4 flex-shrink-0"></i>
      <span>Platform yöneticisi olarak <strong><?= e($rest['name']) ?></strong> panelini görüntülüyorsunuz.</span>
      <a href="/admin" class="ml-auto inline-flex items-center gap-1.5 rounded-lg bg-primary/15 hover:bg-primary/25 px-3 py-1 transition">
        <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Yönetime dön
      </a>
    </div>
    <?php endif; ?>
    <?php
    // Canlı demo bandı — YALNIZ demo oturumunda gösterilir (owner girişinde çıkmaz)
    if (!empty($_SESSION['is_demo'])):
        $demoLeft = demo_seconds_left();
    ?>
    <div id="demoBand" class="demoband" data-left="<?= (int)$demoLeft ?>" data-total="<?= (int)DEMO_RESET_SECONDS ?>">
      <span class="db-badge"><span class="demo-dot"></span><span class="db-lbl-full">Canlı Demo</span><span class="db-lbl-short">Demo</span></span>
      <span class="db-timer"><i data-lucide="timer"></i><span id="demoLeft">--:--</span></span>
      <span id="demoMsg" class="db-msg">sonra tüm değişiklikleriniz sıfırlanır.<span class="db-msg-extra"> · Yapay zekâ özellikleri demoda kapalıdır.</span></span>
      <a href="/kayit" class="db-cta"><i data-lucide="rocket"></i><span class="db-cta-full">Kendi panelini aç</span><span class="db-cta-short">Başvur</span></a>
      <div class="db-note">Yukarıdaki süre bitince demo verileriniz sıfırlanır.</div>
      <div id="demoProg" class="db-prog"></div>
    </div>
    <style>
      .demoband{position:relative;overflow:hidden;flex-shrink:0;display:flex;flex-wrap:wrap;align-items:center;gap:7px 8px;padding:9px 14px;border-bottom:1px solid rgba(194,65,12,.16);background:linear-gradient(90deg,color-mix(in srgb,#c2410c 13%,transparent),color-mix(in srgb,#f59e0b 9%,transparent) 55%,color-mix(in srgb,#c2410c 6%,transparent))}
      .db-badge{display:inline-flex;align-items:center;gap:6px;flex:none;background:#c2410c;color:#fff;font-size:10.5px;font-weight:800;text-transform:uppercase;letter-spacing:.04em;padding:5px 11px;border-radius:999px;box-shadow:0 1px 3px rgba(0,0,0,.12);line-height:1}
      .db-timer{display:inline-flex;align-items:center;gap:7px;flex:none;background:rgba(255,255,255,.75);border:1px solid rgba(194,65,12,.22);border-radius:10px;padding:5px 11px;line-height:1}
      html.dark .db-timer{background:rgba(255,255,255,.1)}
      .db-timer i,.db-timer svg{width:15px;height:15px;color:#c2410c;flex:none}
      .db-timer #demoLeft{font-variant-numeric:tabular-nums;font-weight:800;font-size:14.5px;color:#c2410c}
      .db-msg{display:none;font-size:13px;font-weight:500;color:#2b2a30}
      html.dark .db-msg{color:rgba(255,255,255,.9)}
      .db-msg-extra{display:none;color:#78716c}
      html.dark .db-msg-extra{color:#a8a29e}
      .db-cta{margin-left:auto;display:inline-flex;align-items:center;gap:7px;flex:none;background:#c2410c;color:#fff;font-weight:700;font-size:12.5px;height:32px;padding:0 15px;border-radius:10px;text-decoration:none;white-space:nowrap;transition:filter .15s}
      .db-cta:hover{filter:brightness(1.08)}
      .db-cta i,.db-cta svg{width:14px;height:14px;flex:none}
      .db-note{flex-basis:100%;width:100%;font-size:11px;line-height:1.35;color:rgba(43,42,48,.68);padding-left:2px}
      html.dark .db-note{color:rgba(255,255,255,.65)}
      .db-prog{position:absolute;left:0;bottom:0;height:3px;width:100%;background:rgba(194,65,12,.8);transition:width 1s linear}
      .db-lbl-short,.db-cta-short{display:none}
      @media(max-width:639px){
        .db-lbl-full,.db-cta-full{display:none}
        .db-lbl-short,.db-cta-short{display:inline}
      }
      @media(min-width:640px){
        .demoband{padding:11px 24px;gap:6px 11px}
        .db-msg{display:inline}
        .db-note{display:none}
      }
      @media(min-width:820px){ .db-msg-extra{display:inline} }
      .demo-dot{width:7px;height:7px;border-radius:50%;background:#fff;box-shadow:0 0 0 0 rgba(255,255,255,.7);animation:demopulse 1.6s ease-out infinite;flex:none}
      @keyframes demopulse{0%{box-shadow:0 0 0 0 rgba(255,255,255,.75)}70%{box-shadow:0 0 0 6px rgba(255,255,255,0)}100%{box-shadow:0 0 0 0 rgba(255,255,255,0)}}
    </style>
    <script>
    (function(){
      var band=document.getElementById('demoBand'); if(!band) return;
      var el=document.getElementById('demoLeft'), prog=document.getElementById('demoProg');
      var left=parseInt(band.getAttribute('data-left'),10); if(isNaN(left))left=0;
      var total=parseInt(band.getAttribute('data-total'),10)||1200;
      function fmt(s){var m=Math.floor(s/60),ss=s%60;return (m<10?'0':'')+m+':'+(ss<10?'0':'')+ss;}
      function tick(){
        if(prog) prog.style.width=Math.max(0,Math.min(100,left/total*100))+'%';
        if(left<=0){
          el.textContent='00:00';if(prog)prog.style.width='0%';
          var msg=document.getElementById('demoMsg');if(msg)msg.textContent='sıfırlanıyor…';
          var note=band.querySelector('.db-note');if(note)note.textContent='Sıfırlanıyor…';
          // Sonsuz yeniden yükleme koruması: en fazla 90 sn'de bir yenile
          var now=Date.now(),last=0;try{last=+(sessionStorage.getItem('demoReloadedAt')||0);}catch(e){}
          if(now-last>90000){try{sessionStorage.setItem('demoReloadedAt',String(now));}catch(e){}setTimeout(function(){location.reload();},2500);}
          return;
        }
        el.textContent=fmt(left);left--;setTimeout(tick,1000);
      }
      tick();
    })();
    </script>
    <?php endif; ?>
    <!-- PWA: service worker kaydı + push aboneliği -->
    <script>
    (function(){
      var VAPID='<?= VAPID_PUBLIC ?>';
      var btn=document.getElementById('pushBtn');
      if(!('serviceWorker' in navigator)||!('PushManager' in window)||!('Notification' in window)){return;}
      function csrf(){var m=document.querySelector('meta[name=csrf]');return m?m.getAttribute('content'):'';}
      function b64ToU8(s){var pad='='.repeat((4-s.length%4)%4);var b=(s+pad).replace(/-/g,'+').replace(/_/g,'/');var raw=atob(b);var a=new Uint8Array(raw.length);for(var i=0;i<raw.length;i++)a[i]=raw.charCodeAt(i);return a;}
      function setIcon(on){if(!btn)return;btn.classList.remove('hidden');btn.setAttribute('title',on?'Bildirimler açık':'Bildirimleri aç');btn.innerHTML='<i data-lucide="'+(on?'bell':'bell-off')+'" class="w-4 h-4"></i>';if(on)btn.classList.add('text-primary');else btn.classList.remove('text-primary');if(window.lucide)lucide.createIcons();}
      var reg=null;
      function toast(msg,ok){
        var t=document.createElement('div');
        t.textContent=msg;
        t.style.cssText='position:fixed;left:50%;bottom:22px;transform:translateX(-50%);z-index:100000;max-width:90vw;padding:11px 18px;border-radius:12px;font:600 13.5px Outfit,system-ui,sans-serif;color:#fff;box-shadow:0 8px 26px rgba(0,0,0,.28);background:'+(ok?'#16a34a':'#dc2626');
        document.body.appendChild(t);setTimeout(function(){t.style.transition='opacity .4s';t.style.opacity='0';setTimeout(function(){t.remove();},450);},3200);
      }
      function post(url,sub){return fetch(url,{method:'POST',headers:{'Content-Type':'application/json','X-CSRF':csrf()},body:sub?JSON.stringify(sub):'{}'});}
      function sendTest(){
        return post('/panel/push/test').then(function(r){return r.json();}).then(function(d){
          if(d&&d.sent>0){toast('Test bildirimi gönderildi — birazdan düşecek.',true);}
          else if(d&&d.subs===0){toast('Cihaz kaydı yok. Bildirimleri açıp tekrar deneyin.',false);}
          else{var c=(d&&d.results&&d.results[0])?d.results[0].code:'?';toast('Bildirim gönderilemedi (kod '+c+'). Uygulamayı ana ekrana ekleyip tekrar deneyin.',false);}
        }).catch(function(){toast('Test isteği başarısız.',false);});
      }
      function subscribe(sendAfter){
        if(!reg)return;
        reg.pushManager.getSubscription().then(function(existing){
          if(existing)return existing;
          return reg.pushManager.subscribe({userVisibleOnly:true,applicationServerKey:b64ToU8(VAPID)});
        }).then(function(sub){
          if(!sub)return;
          return post('/panel/push/subscribe',sub.toJSON()).then(function(){setIcon(true);if(sendAfter)sendTest();});
        }).catch(function(){setIcon(false);});
      }
      var nBanner=document.getElementById('notifBanner');
      var nBtn=document.getElementById('notifEnableBtn');
      var nClose=document.getElementById('notifBannerClose');
      function nDismissed(){try{return localStorage.getItem('notifBannerDismissed')==='1';}catch(e){return false;}}
      function showBanner(){if(nBanner&&Notification.permission!=='granted'&&!nDismissed()){nBanner.classList.remove('hidden');if(window.lucide)lucide.createIcons();}}
      function hideBanner(){if(nBanner)nBanner.classList.add('hidden');}
      // İzin isteyip abone ol + test gönder (hem banner hem zil buradan çağırır)
      function enable(){
        if(Notification.permission==='granted'){hideBanner();subscribe(true);return;}
        if(Notification.permission==='denied'){toast('Bildirim izni engellenmiş. Tarayıcı/uygulama ayarlarından açın.',false);return;}
        Notification.requestPermission().then(function(p){
          if(p==='granted'){hideBanner();subscribe(true);}
          else toast('Bildirim izni verilmedi.',false);
        });
      }
      navigator.serviceWorker.register('/sw.js',{scope:'/panel'}).then(function(r){
        reg=r;
        if(Notification.permission==='granted'){setIcon(true);hideBanner();subscribe(false);}
        else{setIcon(false);showBanner();}
      }).catch(function(){});
      if(btn)btn.addEventListener('click',function(e){e.preventDefault();enable();});
      if(nBtn)nBtn.addEventListener('click',function(e){e.preventDefault();enable();});
      if(nClose)nClose.addEventListener('click',function(){try{localStorage.setItem('notifBannerDismissed','1');}catch(e){}hideBanner();});
    })();
    </script>

    <style>
      .ibanner{position:relative;flex-shrink:0;display:flex;align-items:center;gap:12px;padding:10px 14px;border-bottom:1px solid rgba(194,65,12,.16)}
      @media(min-width:640px){.ibanner{padding:11px 24px}}
      .ibanner.hidden{display:none}
      .ibanner .ib-ic{width:38px;height:38px;border-radius:11px;display:grid;place-items:center;flex:none}
      .ibanner .ib-ic svg{width:18px;height:18px}
      .ibanner .ib-txt{min-width:0;flex:1}
      .ibanner .ib-title{display:block;font-size:13px;font-weight:700;line-height:1.25;color:#2b2a30}
      html.dark .ibanner .ib-title{color:#fff}
      .ibanner .ib-sub{display:block;font-size:11.5px;line-height:1.3;color:#78716c;margin-top:1px}
      html.dark .ibanner .ib-sub{color:#a8a29e}
      .ibanner .ib-btn{flex:none;height:34px;padding:0 15px;border-radius:10px;font-size:12.5px;font-weight:700;color:#fff;display:inline-flex;align-items:center;justify-content:center;gap:6px;white-space:nowrap;border:none;cursor:pointer;text-decoration:none;line-height:1;transition:filter .15s}
      .ibanner .ib-btn:hover{filter:brightness(1.08)}
      .ibanner .ib-btn svg{width:15px;height:15px;flex:none}
      .ibanner .ib-close{flex:none;width:32px;height:32px;display:grid;place-items:center;border-radius:9px;color:#78716c;background:none;border:none;cursor:pointer}
      .ibanner .ib-close svg{width:16px;height:16px}
      .ibanner .ib-close:hover{background:rgba(0,0,0,.06)}
      html.dark .ibanner .ib-close:hover{background:rgba(255,255,255,.08)}
      @media(max-width:380px){.ibanner .ib-ic{display:none}}
    </style>

    <?php if ($isPro): // Bildirim/PWA bantları yalnız Profesyonel'de anlamlı (sipariş bildirimi) ?>
    <!-- Bildirim aç uyarısı — net, tıklayınca izin ister -->
    <div id="notifBanner" class="ibanner hidden" style="background:color-mix(in srgb,#16a34a 9%,transparent)">
      <span class="ib-ic" style="background:color-mix(in srgb,#16a34a 16%,transparent);color:#16a34a"><i data-lucide="bell-ring"></i></span>
      <span class="ib-txt">
        <span class="ib-title">Sipariş bildirimlerini açın</span>
        <span class="ib-sub">Yeni sipariş geldiğinde telefonunuza anlık bildirim düşsün.</span>
      </span>
      <button type="button" id="notifEnableBtn" class="ib-btn" style="background:#16a34a"><i data-lucide="bell"></i> Bildirimleri Aç</button>
      <button type="button" id="notifBannerClose" class="ib-close" aria-label="Kapat"><i data-lucide="x"></i></button>
    </div>

    <!-- PWA yükleme uyarısı -->
    <div id="pwaBanner" class="ibanner hidden" style="background:color-mix(in srgb,#c2410c 7%,transparent)">
      <span class="ib-ic" style="background:color-mix(in srgb,#c2410c 15%,transparent);color:#c2410c"><i data-lucide="download"></i></span>
      <span class="ib-txt">
        <span class="ib-title">Uygulamayı yükleyin</span>
        <span class="ib-sub" id="pwaBannerSub">Ana ekranınıza ekleyin; yeni siparişlerde anlık bildirim alın.</span>
      </span>
      <button type="button" id="pwaInstallBtn" class="ib-btn" style="background:#c2410c"><i data-lucide="download"></i> Yükle</button>
      <button type="button" id="pwaBannerClose" class="ib-close" aria-label="Kapat"><i data-lucide="x"></i></button>
    </div>
    <?php endif; ?>
    <script>
    (function(){
      var banner=document.getElementById('pwaBanner');
      var installBtn=document.getElementById('pwaInstallBtn');
      var closeBtn=document.getElementById('pwaBannerClose');
      var sub=document.getElementById('pwaBannerSub');
      if(!banner) return;
      var KEY='pwaBannerDismissed';
      var standalone=window.matchMedia('(display-mode: standalone)').matches||window.navigator.standalone===true;
      var isIOS=/iphone|ipad|ipod/i.test(navigator.userAgent);
      var deferred=null;
      function dismissed(){try{return localStorage.getItem(KEY)==='1';}catch(e){return false;}}
      function show(){banner.classList.remove('hidden');if(window.lucide)lucide.createIcons();}
      function hide(){banner.classList.add('hidden');}
      if(standalone||dismissed()){ /* zaten kurulu ya da kapatılmış */ }
      else if(isIOS){
        // iOS'ta otomatik kurulum yok — Paylaş menüsünü tarif et
        installBtn.classList.add('hidden');
        sub.textContent='Safari\'de Paylaş ↑ → "Ana Ekrana Ekle" ile yükleyin, sonra bildirimlere izin verin.';
        show();
      }
      // Android/Chrome/Edge: kurulabilir olduğunda tarayıcı bu olayı tetikler
      window.addEventListener('beforeinstallprompt',function(e){
        e.preventDefault(); deferred=e;
        if(!dismissed()&&!standalone) show();
      });
      window.addEventListener('appinstalled',function(){hide();try{localStorage.setItem(KEY,'1');}catch(e){}});
      if(installBtn) installBtn.addEventListener('click',function(){
        if(!deferred) return;
        deferred.prompt();
        deferred.userChoice.then(function(){ deferred=null; hide(); });
      });
      if(closeBtn) closeBtn.addEventListener('click',function(){try{localStorage.setItem(KEY,'1');}catch(e){}hide();});
    })();
    </script>

    <div class="flex-1 overflow-y-auto app-scroll<?= ($page ?? '') === 'ai-asistan' ? ' ai-fullpage' : '' ?>">
      <div class="max-w-6xl mx-auto p-4 sm:p-6 pb-24">
