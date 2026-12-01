<?php
/** @var array $rest   Restoran satırı */
/** @var array $orders İlk yükleme sipariş listesi (items dahil) */
/** @var array $calls  Bekleyen çağrılar */
$pageTitle = 'Canlı Sipariş Panosu';
$pageSub = 'Siparişler';
require VIEW_DIR . '/panel/_head.php';
?>
<style>
  /* Canlı nabız noktası (tw dosyasında animate-ping yok) */
  .live-dot{position:relative;width:9px;height:9px;border-radius:50%;background:#22c55e;display:inline-block;flex-shrink:0}
  .live-dot::after{content:'';position:absolute;inset:0;border-radius:50%;background:#22c55e;animation:livePing 1.8s cubic-bezier(0,0,.2,1) infinite}
  @keyframes livePing{0%{transform:scale(1);opacity:.7}80%,100%{transform:scale(2.6);opacity:0}}
  .col-dot{width:9px;height:9px;border-radius:50%;display:inline-block;flex-shrink:0}
  .col-accent{border-top:3px solid rgb(194,65,12)}
  /* Yeşil "tamamlandı" vurgusu (palette success turuncuya eşlendiğinden ayrık tanım) */
  .btn-ok{background:linear-gradient(135deg,#16a34a 0%,#15803d 100%);color:#fff;box-shadow:rgba(22,163,74,.35) 0 10px 30px -8px,inset 0 1px 0 rgba(255,255,255,.18)}
  .btn-ok:hover{box-shadow:rgba(22,163,74,.45) 0 16px 40px -8px,inset 0 1px 0 rgba(255,255,255,.18)}
  .text-ok{color:#16a34a}
  .chip-ok{background:rgba(22,163,74,.13);color:#16a34a}
  .dot-ok{background:#16a34a}
  /* İstasyon filtresi (Tümü / Mutfak / Bar) */
  .sf-btn{height:30px;padding:0 13px;border-radius:999px;font-size:12px;font-weight:700;display:inline-flex;align-items:center;gap:5px;color:#78716c;transition:background .15s,color .15s;cursor:pointer;border:none;background:transparent}
  html.dark .sf-btn{color:#a8a29e}
  .sf-btn.active{background:rgb(194,65,12);color:#fff}
  .sf-btn svg{width:13px;height:13px}
  /* Kalem istasyon etiketi */
  .st-tag{display:inline-flex;align-items:center;gap:3px;padding:1px 7px;border-radius:999px;font-size:10px;font-weight:700;flex-shrink:0}
  .st-tag svg{width:11px;height:11px}
  .st-mutfak{background:rgba(194,65,12,.1);color:#c2410c}
  html.dark .st-mutfak{background:rgba(194,65,12,.22);color:#fb923c}
  .st-bar{background:rgba(14,116,144,.12);color:#0e7490}
  html.dark .st-bar{background:rgba(14,116,144,.28);color:#22d3ee}
  .item-dim{opacity:.35}
</style>

<!-- Başlık -->
<div class="flex items-end justify-between gap-4 flex-wrap mb-5">
  <div>
    <h1 class="text-2xl font-bold text-app-dark dark:text-white">Canlı Sipariş Panosu</h1>
    <p class="text-secondary dark:text-darkSecondary text-sm">Yeni siparişler ve masa çağrıları anlık düşer.</p>
  </div>
  <div class="flex items-center gap-3 flex-wrap">
    <!-- İstasyon filtresi: tercih localStorage'da tutulur (mutfak tableti hep Mutfak'ı görür) -->
    <div id="station-filter" class="glass-solid rounded-full h-9 px-1 inline-flex items-center gap-0.5" role="group" aria-label="İstasyon filtresi">
      <button type="button" class="sf-btn" data-sf="">Tümü</button>
      <button type="button" class="sf-btn" data-sf="mutfak"><i data-lucide="chef-hat"></i> Mutfak</button>
      <button type="button" class="sf-btn" data-sf="bar"><i data-lucide="coffee"></i> Bar</button>
    </div>
    <span class="glass-solid rounded-full h-9 px-4 inline-flex items-center gap-2 text-xs font-semibold text-ok">
      <span class="live-dot"></span> Canlı — 6 sn'de bir güncellenir
    </span>
  </div>
</div>

<!-- Çağrı bandı (garson / hesap) -->
<div id="calls-band" class="space-y-2 mb-5 hidden"></div>

<!-- Pano: üç kolon -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 items-start pb-5">

  <!-- Kolon: Yeni -->
  <div class="glass-card rounded-app overflow-hidden col-accent">
    <div class="py-3 px-4 flex items-center justify-between border-b border-primary/[.07]">
      <h2 class="font-bold text-sm text-app-dark dark:text-white inline-flex items-center gap-2">
        <span class="col-dot bg-primary"></span> Yeni
      </h2>
      <span id="cnt-new" class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-primary/15 text-primary">0</span>
    </div>
    <div id="col-new" class="p-3 space-y-3"></div>
  </div>

  <!-- Kolon: Hazırlanıyor -->
  <div class="glass-card rounded-app overflow-hidden">
    <div class="py-3 px-4 flex items-center justify-between border-b border-primary/[.07]">
      <h2 class="font-bold text-sm text-app-dark dark:text-white inline-flex items-center gap-2">
        <span class="col-dot bg-info"></span> Hazırlanıyor
      </h2>
      <span id="cnt-preparing" class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-info/15 text-info">0</span>
    </div>
    <div id="col-preparing" class="p-3 space-y-3"></div>
  </div>

  <!-- Kolon: Tamamlanan -->
  <div class="glass-card rounded-app overflow-hidden">
    <div class="py-3 px-4 flex items-center justify-between border-b border-primary/[.07]">
      <h2 class="font-bold text-sm text-app-dark dark:text-white inline-flex items-center gap-2">
        <span class="col-dot dot-ok"></span> Tamamlanan <span class="font-medium text-secondary dark:text-darkSecondary text-xs">(son 20)</span>
      </h2>
      <span id="cnt-done" class="text-[11px] font-bold px-2 py-0.5 rounded-full chip-ok">0</span>
    </div>
    <div id="col-done" class="p-3 space-y-3"></div>
  </div>
</div>

<script>
(function () {
  const CURRENCY = <?= json_encode($rest['currency'], JSON_UNESCAPED_UNICODE) ?>;
  let orders = <?= json_encode($orders, JSON_UNESCAPED_UNICODE) ?> || [];
  let calls = <?= json_encode($calls, JSON_UNESCAPED_UNICODE) ?> || [];

  const knownOrders = new Set(orders.map(o => +o.id));
  const knownCalls = new Set(calls.map(c => +c.id));

  // İstasyon filtresi (Tümü '' / mutfak / bar) — tercih localStorage'da kalıcıdır
  let stationFilter = '';
  try { stationFilter = localStorage.getItem('menuiste_station_filter') || ''; } catch (e) {}
  if (!['', 'mutfak', 'bar'].includes(stationFilter)) stationFilter = '';
  const itemStation = it => (it.station === 'bar' ? 'bar' : 'mutfak');
  function paintStationBtns() {
    document.querySelectorAll('#station-filter .sf-btn').forEach(b => {
      b.classList.toggle('active', b.dataset.sf === stationFilter);
    });
  }
  const baseTitle = document.title;
  let unseen = 0;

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

  const btnBase = 'h-8 px-3 inline-flex items-center gap-1.5 text-xs font-semibold rounded-lg transition';

  function actionButtons(o) {
    const cancel = `<button type="button" data-id="${o.id}" data-status="cancelled" class="${btnBase} text-danger hover:bg-danger/10">İptal</button>`;
    if (o.status === 'new')
      return `<button type="button" data-id="${o.id}" data-status="preparing" class="${btnBase} lift btn-primary text-white">Hazırlanıyor →</button>` + cancel;
    if (o.status === 'preparing')
      return `<button type="button" data-id="${o.id}" data-status="done" class="${btnBase} lift btn-ok text-white">Servis Edildi ✓</button>` + cancel;
    return '';
  }

  function orderCard(o) {
    const items = (o.items || []).map(it => {
      const st = itemStation(it);
      const dim = stationFilter && st !== stationFilter ? ' item-dim' : '';
      const stTag = `<span class="st-tag st-${st}"><i data-lucide="${st === 'bar' ? 'coffee' : 'chef-hat'}"></i>${st === 'bar' ? 'Bar' : 'Mutfak'}</span>`;
      const opt = (it.options || '').trim()
        ? ` <span class="text-secondary dark:text-darkSecondary">(${esc(it.options)})</span>`
        : '';
      return `<li class="flex items-center justify-between gap-2${dim}"><span class="min-w-0 truncate">${esc(it.name)}${opt}</span><span class="flex-shrink-0 inline-flex items-center gap-1.5">${stTag}<span class="text-secondary dark:text-darkSecondary">× ${esc(it.qty)}</span></span></li>`;
    }).join('');
    const note = (o.note || '').trim()
      ? `<div class="p-2 text-xs rounded-lg bg-warning/10 border border-warning/20 text-app-dark dark:text-white flex items-center gap-1.5"><i data-lucide="sticky-note" class="w-3.5 h-3.5 text-warning flex-shrink-0"></i><span class="min-w-0">${esc(o.note)}</span></div>`
      : '';
    const btns = actionButtons(o);
    return `<div class="glass-card rounded-xl p-3.5 flex flex-col gap-2.5">
      <div class="flex items-center justify-between gap-2">
        <span class="inline-flex items-center gap-1.5 min-w-0">
          <span class="text-sm font-bold text-app-dark dark:text-white flex-shrink-0">#${esc(o.id)}</span>
          <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-primary/10 text-primary truncate">${esc(o.table_name || 'Masa —')}</span>
        </span>
        <span class="text-xs text-secondary dark:text-darkSecondary inline-flex items-center gap-1 flex-shrink-0"><i data-lucide="clock" class="w-3 h-3"></i>${hhmm(o.created_at)}</span>
      </div>
      <ul class="text-sm text-app-dark dark:text-white space-y-1">${items}</ul>
      ${note}
      <div class="pt-2 flex items-center justify-between gap-2 flex-wrap border-t border-primary/[.07]">
        <span class="text-sm font-bold text-primary">${tlFmt(o.total)} ${esc(CURRENCY)}</span>
        <div class="flex items-center gap-1.5">
          <a href="/panel/siparisler/${esc(o.id)}/fis" target="_blank" title="Mutfak fişi yazdır" class="${btnBase} btn-ghost w-8 !px-0 justify-center text-secondary dark:text-darkSecondary hover:text-primary"><i data-lucide="printer" class="w-4 h-4"></i></a>
          ${btns}
        </div>
      </div>
    </div>`;
  }

  const emptyCol = txt => `<p class="py-8 text-center text-sm text-secondary dark:text-darkSecondary opacity-70">${txt}</p>`;

  function render() {
    // Filtre seçiliyken yalnız o istasyonda kalemi olan siparişler görünür
    const visible = stationFilter
      ? orders.filter(o => (o.items || []).some(it => itemStation(it) === stationFilter))
      : orders;
    const groups = {
      new: visible.filter(o => o.status === 'new'),
      preparing: visible.filter(o => o.status === 'preparing'),
      done: visible.filter(o => o.status === 'done').slice(0, 20),
    };
    const empties = { new: 'Bekleyen sipariş yok', preparing: 'Hazırlanan sipariş yok', done: 'Henüz tamamlanan yok' };
    for (const k of ['new', 'preparing', 'done']) {
      document.getElementById('col-' + k).innerHTML = groups[k].length ? groups[k].map(orderCard).join('') : emptyCol(empties[k]);
      document.getElementById('cnt-' + k).textContent = groups[k].length;
    }
    renderCalls();
    syncCallAlarm(); // çağrı varsa alarmı sürdür, yoksa durdur
    paintStationBtns();
    if (window.lucide) lucide.createIcons(); // dinamik DOM'a ikonları tekrar bas
  }

  function renderCalls() {
    const el = document.getElementById('calls-band');
    if (!calls.length) { el.classList.add('hidden'); el.innerHTML = ''; return; }
    el.classList.remove('hidden');
    el.innerHTML = calls.map(c => {
      const waiter = c.type === 'waiter';
      const tone = waiter
        ? ['border-warning/30', 'bg-warning/15 text-warning', 'concierge-bell', 'garson çağırıyor']
        : ['border-danger/30', 'bg-danger/15 text-danger', 'receipt-text', 'hesap istiyor'];
      // Hesap çağrısında masanın açık adisyon toplamı da gösterilir
      const openTab = !waiter && +c.open_total > 0
        ? ` — Açık hesap: <b class="text-primary">${tlFmt(+c.open_total)} ${esc(CURRENCY)}</b>`
        : '';
      return `<div class="glass-solid rounded-app p-3 flex items-center justify-between gap-3 border-l-4 ${tone[0]} animate-slide-up">
        <span class="flex items-center gap-2.5 min-w-0">
          <span class="w-9 h-9 rounded-xl ${tone[1]} grid place-items-center flex-shrink-0"><i data-lucide="${tone[2]}" class="w-4 h-4"></i></span>
          <span class="text-sm text-app-dark dark:text-white min-w-0"><b>${esc(c.table_name || 'Masa —')}</b> ${tone[3]}${openTab} <span class="text-xs text-secondary dark:text-darkSecondary">· ${hhmm(c.created_at)}</span></span>
        </span>
        <button type="button" data-resolve="${c.id}" class="lift btn-primary h-9 px-4 inline-flex items-center gap-1.5 rounded-xl text-white text-xs font-semibold flex-shrink-0"><i data-lucide="check" class="w-3.5 h-3.5"></i> Tamam</button>
      </div>`;
    }).join('');
  }

  // ---- Ses: WebAudio ile iki tonlu bip (harici dosya yok) ----
  let actx = null;
  function beep() {
    try {
      actx = actx || new (window.AudioContext || window.webkitAudioContext)();
      if (actx.state === 'suspended') actx.resume();
      const t = actx.currentTime;
      [[880, 0], [1318.5, 0.18]].forEach(([freq, off]) => {
        const o = actx.createOscillator(), g = actx.createGain();
        o.type = 'sine'; o.frequency.value = freq;
        g.gain.setValueAtTime(0.0001, t + off);
        g.gain.exponentialRampToValueAtTime(0.3, t + off + 0.02);
        g.gain.exponentialRampToValueAtTime(0.0001, t + off + 0.16);
        o.connect(g); g.connect(actx.destination);
        o.start(t + off); o.stop(t + off + 0.18);
      });
    } catch (e) { /* ses desteklenmiyorsa sessiz geç */ }
  }

  // ---- Alarm: bekleyen çağrı VEYA onaylanmamış yeni sipariş oldukça sürekli öter ----
  // Çağrı "Tamam"a basılınca, sipariş "Hazırlanıyor"a alınınca (status new'den çıkınca) susar.
  let alarmTimer = null;
  function pendingCount() {
    var newOrders = orders.filter(function (o) { return o.status === 'new'; }).length;
    return calls.length + newOrders;
  }
  function syncCallAlarm() {
    if (pendingCount() > 0) {
      if (!alarmTimer) { beep(); alarmTimer = setInterval(beep, 2500); }
    } else if (alarmTimer) {
      clearInterval(alarmTimer); alarmTimer = null;
    }
  }
  // Ses kilidini ilk kullanıcı etkileşiminde aç (tarayıcı otomatik oynatma politikası)
  ['click', 'touchstart', 'keydown'].forEach(ev => document.addEventListener(ev, function unlock() {
    try { actx = actx || new (window.AudioContext || window.webkitAudioContext)(); if (actx.state === 'suspended') actx.resume(); } catch (e) {}
  }, { once: false, passive: true }));

  function updateTitle() {
    document.title = unseen > 0 ? '(' + unseen + ') ' + baseTitle : baseTitle;
  }
  window.addEventListener('focus', () => { unseen = 0; updateTitle(); });
  document.addEventListener('visibilitychange', () => { if (!document.hidden) { unseen = 0; updateTitle(); } });

  async function poll() {
    try {
      const r = await fetch('/panel/siparisler.json', { cache: 'no-store' });
      if (!r.ok) return;
      const j = await r.json();
      let freshOrders = 0, freshCalls = 0;
      (j.orders || []).forEach(o => { if (!knownOrders.has(+o.id)) { knownOrders.add(+o.id); freshOrders++; } });
      (j.calls || []).forEach(c => { if (!knownCalls.has(+c.id)) { knownCalls.add(+c.id); freshCalls++; } });
      orders = j.orders || [];
      calls = j.calls || [];
      unseen += freshOrders + freshCalls;
      updateTitle();
      render();                          // render() → syncCallAlarm(): çağrı/yeni sipariş oldukça alarm sürer
    } catch (e) { /* ağ hatasında bir sonraki turu bekle */ }
  }
  setInterval(poll, 6000);

  // ---- Aksiyonlar (fetch POST, sayfa yenilenmez) ----
  document.addEventListener('click', async e => {
    const sf = e.target.closest('[data-sf]');
    if (sf) {
      stationFilter = ['mutfak', 'bar'].includes(sf.dataset.sf) ? sf.dataset.sf : '';
      try { localStorage.setItem('menuiste_station_filter', stationFilter); } catch (err) {}
      render();
      return;
    }
    const sb = e.target.closest('[data-status]');
    if (sb) {
      if (sb.dataset.status === 'cancelled' && !confirm('#' + sb.dataset.id + ' numaralı sipariş iptal edilsin mi?')) return;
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
    }
  });

  render();
})();
</script>
<?php require VIEW_DIR . '/panel/_foot.php'; ?>
