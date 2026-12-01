<?php
/** @var array $rest       Restoran satırı */
/** @var array $counts     Kategori/ürün sayıları */
/** @var array $eksikler   Profil eksik alan etiketleri */
/** @var int   $profilYuzde Profil doluluk yüzdesi */
/** @var array $liveOrders İlk yükleme siparişleri (items dahil) */
/** @var array $liveCalls  Bekleyen çağrılar */
/** @var array $liveTabs   Açık adisyonlar (table_id, table_name, count, total) */
$pageTitle = 'Pano';
$pageSub = 'Restoran';
$isPro = plan_is_pro($rest); // Standart pakette sipariş/adisyon/AI panosu gizlenir
require VIEW_DIR . '/panel/_head.php';
?>
<style>
  /* Canlı nabız noktası (orders.php ile aynı dil) */
  .live-dot{position:relative;width:9px;height:9px;border-radius:50%;background:#22c55e;display:inline-block;flex-shrink:0}
  .live-dot::after{content:'';position:absolute;inset:0;border-radius:50%;background:#22c55e;animation:livePing 1.8s cubic-bezier(0,0,.2,1) infinite}
  @keyframes livePing{0%{transform:scale(1);opacity:.7}80%,100%{transform:scale(2.6);opacity:0}}
  /* Yeşil "servis edildi" vurgusu (palette success turuncuya eşlendiğinden ayrık tanım) */
  .btn-ok{background:linear-gradient(135deg,#16a34a 0%,#15803d 100%);color:#fff;box-shadow:rgba(22,163,74,.35) 0 10px 30px -8px,inset 0 1px 0 rgba(255,255,255,.18)}
  .btn-ok:hover{box-shadow:rgba(22,163,74,.45) 0 16px 40px -8px,inset 0 1px 0 rgba(255,255,255,.18)}
  .text-ok{color:#16a34a}
  /* Kısayol şeridi: geniş ekranda 6 sütun (tw derlemesinde lg:grid-cols-6 yok) */
  @media (min-width:1024px){.dash-shortcuts{grid-template-columns:repeat(6,minmax(0,1fr))}}
</style>

<!-- Karşılama -->
<div class="flex items-end justify-between gap-4 flex-wrap mb-5">
  <div>
    <h1 class="text-2xl font-bold text-app-dark dark:text-white">Hoş geldiniz, <?= e($rest['name']) ?></h1>
    <p class="text-secondary dark:text-darkSecondary text-sm">Operasyon merkeziniz: canlı siparişler, çağrılar ve açık hesaplar tek ekranda.</p>
  </div>
  <?php if ($isPro): ?>
  <span class="glass-solid rounded-full h-9 px-4 inline-flex items-center gap-2 text-xs font-semibold text-ok">
    <span class="live-dot"></span> Canlı — 6 sn'de bir güncellenir
  </span>
  <?php endif; ?>
</div>

<?php if (!empty($eksikler)): ?>
<!-- Profil tamamlama uyarısı -->
<div class="glass-card rounded-app p-5 mb-5" style="border-color:rgb(245 165 75 / .45)">
  <div class="flex flex-wrap items-center gap-4">
    <div class="w-11 h-11 rounded-xl bg-warning/15 grid place-items-center flex-shrink-0"><i data-lucide="circle-alert" class="w-5 h-5 text-warning"></i></div>
    <div class="flex-1" style="min-width:220px">
      <div class="flex items-center gap-3 flex-wrap">
        <b class="text-app-dark dark:text-white">Profilinizi tamamlayın</b>
        <span class="text-xs font-bold text-warning">%<?= (int)$profilYuzde ?></span>
      </div>
      <div class="mt-1.5 h-1.5 rounded-full bg-warning/15 overflow-hidden" style="max-width:260px"><div class="h-full rounded-full bg-warning" style="width:<?= (int)$profilYuzde ?>%"></div></div>
      <p class="mt-2 text-sm text-secondary dark:text-darkSecondary">Eksik: <?= e(implode(', ', $eksikler)) ?>. Dolu profil, menünüzü çok daha davetkâr gösterir.</p>
    </div>
    <a href="/panel/settings" class="lift btn-primary h-10 px-4 rounded-app inline-flex items-center gap-2 text-sm font-semibold flex-shrink-0">Tamamla <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
  </div>
</div>
<?php endif; ?>

<!-- Kısayol şeridi -->
<div class="dash-shortcuts grid grid-cols-2 sm:grid-cols-3 gap-3 mb-6">
  <?php
  $kisayollar = [
      ['/panel/products/new', 'plus', 'Yeni Ürün', false],
  ];
  if ($isPro) $kisayollar[] = ['/panel/ai-menu', 'sparkles', 'AI ile Menü Aktar', false];
  $kisayollar[] = ['/panel/masalar', 'armchair', 'Masa Kartları', false];
  $kisayollar[] = ['/panel/settings#duyuru', 'megaphone', 'Duyuru Düzenle', false];
  if ($isPro) $kisayollar[] = ['/panel/siparisler', 'bell-ring', 'Canlı Pano', false];
  $kisayollar[] = [$publicUrl, 'external-link', 'Menüyü Gör', true];
  foreach ($kisayollar as [$href, $ikon, $etiket, $yeniSekme]): ?>
  <a href="<?= e($href) ?>"<?= $yeniSekme ? ' target="_blank"' : '' ?> class="lift glass-solid rounded-app p-3.5 flex flex-col items-center justify-center gap-2 text-center">
    <span class="w-10 h-10 rounded-xl bg-primary/15 grid place-items-center"><i data-lucide="<?= e($ikon) ?>" class="w-5 h-5 text-primary"></i></span>
    <span class="text-xs font-semibold text-app-dark dark:text-white leading-tight"><?= e($etiket) ?></span>
  </a>
  <?php endforeach; ?>
</div>

<?php if ($isPro): ?>
<!-- Canlı operasyon bölgesi (yalnız Profesyonel) -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6 items-start">

  <!-- SOL: Aktif siparişler -->
  <div class="glass-card rounded-app overflow-hidden" style="border-top:3px solid rgb(194,65,12)">
    <div class="py-3 px-4 flex items-center justify-between border-b border-primary/[.07]">
      <h2 class="font-bold text-sm text-app-dark dark:text-white inline-flex items-center gap-2">
        <i data-lucide="flame" class="w-4 h-4 text-primary"></i> Aktif Siparişler
      </h2>
      <span class="inline-flex items-center gap-2">
        <span id="cnt-active" class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-primary/15 text-primary">0</span>
        <a href="/panel/siparisler" class="text-[11px] font-semibold text-primary hover:underline">Canlı pano →</a>
      </span>
    </div>
    <div id="dash-orders" class="p-3 space-y-2.5"></div>
  </div>

  <!-- SAĞ: Çağrılar + açık adisyonlar -->
  <div class="space-y-4">
    <div class="glass-card rounded-app overflow-hidden">
      <div class="py-3 px-4 flex items-center justify-between border-b border-primary/[.07]">
        <h2 class="font-bold text-sm text-app-dark dark:text-white inline-flex items-center gap-2">
          <i data-lucide="concierge-bell" class="w-4 h-4 text-warning"></i> Çağrılar
        </h2>
        <span id="cnt-calls" class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-warning/15 text-warning">0</span>
      </div>
      <div id="dash-calls" class="p-3 space-y-2"></div>
    </div>

    <div class="glass-card rounded-app overflow-hidden">
      <div class="py-3 px-4 flex items-center justify-between border-b border-primary/[.07]">
        <h2 class="font-bold text-sm text-app-dark dark:text-white inline-flex items-center gap-2">
          <i data-lucide="wallet" class="w-4 h-4 text-primary"></i> Açık Adisyonlar
        </h2>
        <span class="inline-flex items-center gap-2">
          <span id="cnt-tabs" class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-primary/15 text-primary">0</span>
          <a href="/panel/adisyon" class="text-[11px] font-semibold text-primary hover:underline">Tümü →</a>
        </span>
      </div>
      <div id="dash-tabs" class="p-3 space-y-2"></div>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- İstatistik kartları (kompakt) -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-6">
  <div class="glass-solid rounded-app p-4 flex items-center gap-3">
    <span class="w-9 h-9 rounded-xl bg-primary/15 grid place-items-center flex-shrink-0"><i data-lucide="tags" class="w-4 h-4 text-primary"></i></span>
    <span class="min-w-0">
      <span class="block text-xl font-bold stat-num leading-tight"><?= e((string)$counts['categories']) ?></span>
      <span class="block text-[11px] text-secondary dark:text-darkSecondary truncate">Kategori</span>
    </span>
  </div>
  <div class="glass-solid rounded-app p-4 flex items-center gap-3">
    <span class="w-9 h-9 rounded-xl bg-app-dark/10 dark:bg-white/10 grid place-items-center flex-shrink-0"><i data-lucide="utensils" class="w-4 h-4 text-app-dark dark:text-white"></i></span>
    <span class="min-w-0">
      <span class="block text-xl font-bold text-app-dark dark:text-white leading-tight"><?= e((string)$counts['products']) ?></span>
      <span class="block text-[11px] text-secondary dark:text-darkSecondary truncate">Toplam ürün</span>
    </span>
  </div>
  <div class="glass-solid rounded-app p-4 flex items-center gap-3">
    <span class="w-9 h-9 rounded-xl bg-success/15 grid place-items-center flex-shrink-0"><i data-lucide="eye" class="w-4 h-4 text-success"></i></span>
    <span class="min-w-0">
      <span class="block text-xl font-bold text-app-dark dark:text-white leading-tight"><?= e((string)$counts['activeProducts']) ?></span>
      <span class="block text-[11px] text-secondary dark:text-darkSecondary truncate">Menüde görünen</span>
    </span>
  </div>
</div>

<?php if ((int)$counts['products'] === 0): ?>
<!-- Hızlı başlangıç (yalnız hiç ürün yokken) -->
<div class="glass-solid rounded-app overflow-hidden mb-6">
  <div class="p-5 sm:p-6 pb-3 border-b border-primary/[.07]">
    <h2 class="font-bold text-app-dark dark:text-white mb-1 flex items-center gap-2"><i data-lucide="rocket" class="w-4 h-4 text-primary"></i> Hızlı Başlangıç</h2>
    <p class="text-xs text-secondary dark:text-darkSecondary">Üç adımda menünüz masalarda.</p>
  </div>
  <div class="divide-y divide-primary/[.07]">
    <a href="/panel/categories" class="flex items-center gap-3 px-5 sm:px-6 py-3.5 hover:bg-primary/[.03] transition">
      <span class="w-9 h-9 rounded-xl bg-primary/10 grid place-items-center text-primary font-bold text-sm flex-shrink-0">1</span>
      <span class="flex-1 min-w-0">
        <span class="block font-semibold text-sm text-app-dark dark:text-white">Kategorilerinizi oluşturun</span>
        <span class="block text-xs text-secondary dark:text-darkSecondary">Çorbalar, ana yemekler, içecekler…</span>
      </span>
      <i data-lucide="chevron-right" class="w-4 h-4 text-secondary flex-shrink-0"></i>
    </a>
    <a href="/panel/products/new" class="flex items-center gap-3 px-5 sm:px-6 py-3.5 hover:bg-primary/[.03] transition">
      <span class="w-9 h-9 rounded-xl bg-primary/10 grid place-items-center text-primary font-bold text-sm flex-shrink-0">2</span>
      <span class="flex-1 min-w-0">
        <span class="block font-semibold text-sm text-app-dark dark:text-white">Ürünlerinizi ekleyin</span>
        <span class="block text-xs text-secondary dark:text-darkSecondary">Fotoğraf, fiyat ve açıklamalarıyla birlikte.</span>
      </span>
      <i data-lucide="chevron-right" class="w-4 h-4 text-secondary flex-shrink-0"></i>
    </a>
    <a href="/panel/qr" class="flex items-center gap-3 px-5 sm:px-6 py-3.5 hover:bg-primary/[.03] transition">
      <span class="w-9 h-9 rounded-xl bg-primary/10 grid place-items-center text-primary font-bold text-sm flex-shrink-0">3</span>
      <span class="flex-1 min-w-0">
        <span class="block font-semibold text-sm text-app-dark dark:text-white">QR kodu yazdırın</span>
        <span class="block text-xs text-secondary dark:text-darkSecondary">Masalara koyun, müşteriler kamerayla okusun.</span>
      </span>
      <i data-lucide="chevron-right" class="w-4 h-4 text-secondary flex-shrink-0"></i>
    </a>
  </div>
</div>
<?php endif; ?>

<!-- Menünüzü paylaşın -->
<div class="glass-solid rounded-app p-5 sm:p-6 mb-4">
  <h2 class="font-bold text-app-dark dark:text-white mb-1 flex items-center gap-2"><i data-lucide="share-2" class="w-4 h-4 text-primary"></i> Menünüzü Paylaşın</h2>
  <p class="text-xs text-secondary dark:text-darkSecondary mb-4">Bu bağlantıyı okutan ya da tıklayan herkes menünüzü görür.</p>
  <div class="flex items-center gap-2 mb-3">
    <input id="dash-public-url" type="text" readonly value="<?= e($publicUrl) ?>" class="zinput font-mono" aria-label="Menü bağlantısı" onclick="this.select()">
    <button id="dash-copy" type="button" class="btn-ghost h-11 px-3 rounded-xl inline-flex items-center gap-2 text-sm font-semibold flex-shrink-0" title="Bağlantıyı kopyala">
      <i data-lucide="copy" class="w-4 h-4"></i><span class="hidden sm:inline" data-copy-label>Kopyala</span>
    </button>
  </div>
  <div class="flex flex-wrap items-center gap-2">
    <a href="<?= e($publicUrl) ?>" target="_blank" class="lift btn-primary h-10 px-4 rounded-app text-white font-semibold text-sm inline-flex items-center gap-2"><i data-lucide="external-link" class="w-4 h-4"></i> Menüyü Gör</a>
    <a href="/panel/qr.png" class="btn-outline h-10 px-4 rounded-app font-semibold text-sm inline-flex items-center gap-2"><i data-lucide="download" class="w-4 h-4"></i> QR Kodu İndir</a>
  </div>
</div>

<script>
(function () {
  const LIVE = !!document.getElementById('dash-orders'); // Standart pakette canlı bölge yok
  const CURRENCY = <?= json_encode($rest['currency'], JSON_UNESCAPED_UNICODE) ?>;
  let orders = <?= json_encode($liveOrders, JSON_UNESCAPED_UNICODE) ?> || [];
  let calls = <?= json_encode($liveCalls, JSON_UNESCAPED_UNICODE) ?> || [];
  let openTabs = <?= json_encode($liveTabs, JSON_UNESCAPED_UNICODE) ?> || [];

  const esc = s => String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[m]));

  // tl() ile aynı biçim: 1.250,50 / 1.250
  function tlFmt(v) {
    const f = (+v || 0).toFixed(2).replace('.', ',');
    let [i, d] = f.split(',');
    i = i.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    return d === '00' ? i : i + ',' + d;
  }

  function hhmm(s) {
    if (!s) return '';
    const d = new Date(String(s).replace(' ', 'T') + 'Z'); // SQLite UTC
    return isNaN(d) ? String(s).slice(11, 16) : d.toLocaleTimeString('tr-TR', { hour: '2-digit', minute: '2-digit' });
  }

  const emptyBox = (txt, ok) => `<p class="py-6 text-center text-sm text-secondary dark:text-darkSecondary opacity-80 inline-flex w-full items-center justify-center gap-2">${ok ? '<span class="live-dot"></span>' : ''}${txt}</p>`;

  // Kompakt sipariş kartı: #id, masa, kalemler tek satır, toplam, tek durum butonu
  function orderRow(o) {
    const itemsLine = (o.items || []).map(it => `${esc(it.name)}${(it.options || '').trim() ? ' (' + esc(it.options) + ')' : ''} ×${esc(it.qty)}`).join(', ');
    const btn = o.status === 'new'
      ? `<button type="button" data-id="${o.id}" data-status="preparing" class="lift btn-primary h-8 px-3 inline-flex items-center gap-1.5 text-xs font-semibold rounded-lg text-white flex-shrink-0">Hazırlanıyor →</button>`
      : `<button type="button" data-id="${o.id}" data-status="done" class="lift btn-ok h-8 px-3 inline-flex items-center gap-1.5 text-xs font-semibold rounded-lg text-white flex-shrink-0">Servis Edildi ✓</button>`;
    const chip = o.status === 'new'
      ? '<span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-primary/15 text-primary flex-shrink-0">YENİ</span>'
      : '<span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-info/15 text-info flex-shrink-0">HAZIRLANIYOR</span>';
    return `<div class="glass-card rounded-xl p-3 flex flex-col gap-1.5">
      <div class="flex items-center justify-between gap-2">
        <span class="inline-flex items-center gap-1.5 min-w-0">
          <span class="text-sm font-bold text-app-dark dark:text-white flex-shrink-0">#${esc(o.id)}</span>
          <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-primary/10 text-primary truncate">${esc(o.table_name || 'Masa —')}</span>
          ${chip}
        </span>
        <span class="text-xs text-secondary dark:text-darkSecondary inline-flex items-center gap-1 flex-shrink-0"><i data-lucide="clock" class="w-3 h-3"></i>${hhmm(o.created_at)}</span>
      </div>
      <p class="text-xs text-app-dark dark:text-white truncate" title="${esc(itemsLine)}">${esc(itemsLine)}</p>
      <div class="flex items-center justify-between gap-2">
        <span class="text-sm font-bold text-primary">${tlFmt(o.total)} ${esc(CURRENCY)}</span>
        ${btn}
      </div>
    </div>`;
  }

  function callRow(c) {
    const waiter = c.type === 'waiter';
    const tone = waiter
      ? ['bg-warning/15 text-warning', 'concierge-bell', 'garson çağırıyor']
      : ['bg-danger/15 text-danger', 'receipt-text', 'hesap istiyor'];
    return `<div class="glass-card rounded-xl p-2.5 flex items-center justify-between gap-2">
      <span class="flex items-center gap-2 min-w-0">
        <span class="w-8 h-8 rounded-lg ${tone[0]} grid place-items-center flex-shrink-0"><i data-lucide="${tone[1]}" class="w-4 h-4"></i></span>
        <span class="text-sm text-app-dark dark:text-white min-w-0 truncate"><b>${esc(c.table_name || 'Masa —')}</b> ${tone[2]} <span class="text-xs text-secondary dark:text-darkSecondary">· ${hhmm(c.created_at)}</span></span>
      </span>
      <button type="button" data-resolve="${c.id}" class="lift btn-primary h-8 px-3 inline-flex items-center gap-1 rounded-lg text-white text-xs font-semibold flex-shrink-0"><i data-lucide="check" class="w-3.5 h-3.5"></i> Tamam</button>
    </div>`;
  }

  function tabRow(t) {
    return `<div class="glass-card rounded-xl p-2.5 flex items-center justify-between gap-2">
      <span class="flex items-center gap-2 min-w-0">
        <span class="w-8 h-8 rounded-lg bg-primary/10 grid place-items-center flex-shrink-0"><i data-lucide="armchair" class="w-4 h-4 text-primary"></i></span>
        <span class="min-w-0">
          <span class="block text-sm font-semibold text-app-dark dark:text-white truncate">${esc(t.table_name || 'Masa —')}</span>
          <span class="block text-xs text-secondary dark:text-darkSecondary">${esc(t.count)} sipariş · <b class="text-primary">${tlFmt(t.total)} ${esc(CURRENCY)}</b></span>
        </span>
      </span>
      <button type="button" data-close-tab="${t.table_id}" data-tname="${esc(t.table_name || 'Masa')}" data-ttotal="${tlFmt(t.total)}" class="lift btn-ok h-8 px-3 inline-flex items-center gap-1 rounded-lg text-white text-xs font-semibold flex-shrink-0"><i data-lucide="wallet" class="w-3.5 h-3.5"></i> Hesabı Kapat</button>
    </div>`;
  }

  function render() {
    const active = orders.filter(o => o.status === 'new' || o.status === 'preparing');
    document.getElementById('dash-orders').innerHTML = active.length
      ? active.map(orderRow).join('')
      : emptyBox('Bekleyen sipariş yok', true);
    document.getElementById('cnt-active').textContent = active.length;

    document.getElementById('dash-calls').innerHTML = calls.length
      ? calls.map(callRow).join('')
      : emptyBox('Bekleyen çağrı yok', false);
    document.getElementById('cnt-calls').textContent = calls.length;

    document.getElementById('dash-tabs').innerHTML = openTabs.length
      ? openTabs.map(tabRow).join('')
      : emptyBox('Açık adisyon yok', false);
    document.getElementById('cnt-tabs').textContent = openTabs.length;

    if (window.lucide) lucide.createIcons(); // dinamik DOM'a ikonları tekrar bas
  }

  // 6 sn poll — ses YOK (ses canlı panoda)
  async function poll() {
    try {
      const r = await fetch('/panel/siparisler.json', { cache: 'no-store' });
      if (!r.ok) return;
      const j = await r.json();
      orders = j.orders || [];
      calls = j.calls || [];
      openTabs = j.openTabs || [];
      render();
    } catch (e) { /* ağ hatasında bir sonraki turu bekle */ }
  }
  if (LIVE) setInterval(poll, 6000);

  // ---- Aksiyonlar (fetch POST, sayfa yenilenmez) ----
  if (LIVE) document.addEventListener('click', async e => {
    const sb = e.target.closest('[data-status]');
    if (sb) {
      sb.disabled = true;
      try {
        const r = await fetch('/panel/siparisler/' + sb.dataset.id + '/durum', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-CSRF': (document.querySelector('meta[name="csrf"]') || {}).content || '' },
          body: 'status=' + encodeURIComponent(sb.dataset.status),
        });
        const j = await r.json();
        if (j.ok) {
          const o = orders.find(o => +o.id === +sb.dataset.id);
          if (o) o.status = sb.dataset.status;
          render();
        } else sb.disabled = false;
      } catch (err) { sb.disabled = false; }
      return;
    }
    const rb = e.target.closest('[data-resolve]');
    if (rb) {
      rb.disabled = true;
      try {
        const r = await fetch('/panel/cagri/' + rb.dataset.resolve + '/tamam', { method: 'POST', headers: { 'X-CSRF': (document.querySelector('meta[name="csrf"]') || {}).content || '' } });
        const j = await r.json();
        if (j.ok) { calls = calls.filter(c => +c.id !== +rb.dataset.resolve); render(); }
        else rb.disabled = false;
      } catch (err) { rb.disabled = false; }
      return;
    }
    const cb = e.target.closest('[data-close-tab]');
    if (cb) {
      if (!confirm(cb.dataset.tname + ' hesabı kapatılsın mı? Toplam: ' + cb.dataset.ttotal + ' ' + CURRENCY)) return;
      cb.disabled = true;
      try {
        const r = await fetch('/panel/adisyon/' + cb.dataset.closeTab + '/kapat', {
          method: 'POST',
          headers: { 'Accept': 'application/json', 'X-CSRF': (document.querySelector('meta[name="csrf"]') || {}).content || '' },
        });
        const j = await r.json();
        if (j.ok) { openTabs = openTabs.filter(t => +t.table_id !== +cb.dataset.closeTab); render(); }
        else cb.disabled = false;
      } catch (err) { cb.disabled = false; }
    }
  });

  // Bağlantı kopyalama
  document.addEventListener('DOMContentLoaded', function () {
    var btn = document.getElementById('dash-copy');
    if (!btn) return;
    btn.addEventListener('click', function () {
      var input = document.getElementById('dash-public-url');
      navigator.clipboard.writeText(input.value).then(function () {
        var lbl = btn.querySelector('[data-copy-label]');
        var old = lbl ? lbl.textContent : '';
        if (lbl) lbl.textContent = 'Kopyalandı';
        btn.classList.add('text-success');
        setTimeout(function () {
          if (lbl) lbl.textContent = old;
          btn.classList.remove('text-success');
        }, 1600);
      });
    });
  });

  if (LIVE) render();
})();
</script>
<?php require VIEW_DIR . '/panel/_foot.php'; ?>
