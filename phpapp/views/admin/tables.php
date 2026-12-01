<?php
/** @var array $rest   Restoran satırı */
/** @var array $tables Masa listesi */
$pageTitle = 'Masalar';
$pageSub = 'Restoran';
require VIEW_DIR . '/panel/_head.php';
?>
<style>
  .chip-ok{background:rgba(22,163,74,.13);color:#16a34a}
  /* Masa kartı — sade, net hiyerarşi */
  .tcard{ display:flex; flex-direction:column; }
  .tcard-top{ display:flex; align-items:center; gap:8px; }
  .tcard-name{ font-size:17px; font-weight:800; color:var(--ink,#1c1917); letter-spacing:-.01em; }
  html.dark .tcard-name{ color:#fff; }
  .tcard-dot{ width:8px; height:8px; border-radius:50%; flex:none; }
  .tcard-dot.on{ background:#16a34a; box-shadow:0 0 0 3px rgba(22,163,74,.15); }
  .tcard-dot.off{ background:#a8a29e; }
  .tcard-st{ font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.04em; }
  .tcard-st.on{ color:#16a34a; } .tcard-st.off{ color:#a8a29e; }
  .tcard-qr{ background:#fff; border:1px solid rgba(194,65,12,.08); border-radius:14px; padding:8px; }
  /* Gerçek masa görseli (üstten: masa + sandalyeler, ortada numara) */
  .tcard-table{ position:relative; display:grid; place-items:center; padding:4px 0 2px; }
  .tcard-table svg{ width:142px; height:144px; }
  .tcard.off .tcard-table svg{ filter:grayscale(.92) brightness(1.05); opacity:.7; }
  /* Masanın üstünde duran küçük QR standı (yükseklik gölgesiyle) */
  .tcard-qrcard{ position:absolute; top:47%; left:50%; transform:translate(-50%,-50%) rotate(-5deg);
    background:#fff; border-radius:8px; padding:5px 5px 4px;
    box-shadow:0 9px 18px -4px rgba(58,26,12,.55), 0 2px 5px rgba(0,0,0,.22);
    display:flex; flex-direction:column; align-items:center; gap:2px; }
  .tcard-qrcard img{ width:46px; height:46px; image-rendering:pixelated; display:block; border-radius:2px; }
  .tcard-qrcard span{ font-size:8px; font-weight:800; color:#c2410c; line-height:1; letter-spacing:.03em; }
  .tcard.off .tcard-qrcard{ filter:grayscale(.5); opacity:.9; }
  .tcard-link{ display:flex; align-items:center; gap:6px; background:rgba(194,65,12,.05); border-radius:10px; padding:7px 10px; }
  .tcard-link input{ flex:1; min-width:0; border:0; background:transparent; font-size:11.5px; color:var(--secondary,#78716c); outline:none; font-family:inherit; }
  .tcard-link button{ flex:none; border:0; background:transparent; color:#c2410c; cursor:pointer; display:inline-flex; padding:2px; }
  .tcard-act{ height:38px; border:1px solid rgba(194,65,12,.15); background:rgba(255,255,255,.5); border-radius:10px; display:inline-flex; align-items:center; justify-content:center; gap:6px; font-size:12.5px; font-weight:600; color:var(--ink,#1c1917); text-decoration:none; cursor:pointer; font-family:inherit; transition:background .15s; }
  html.dark .tcard-act{ background:rgba(255,255,255,.05); color:#fff; border-color:rgba(255,255,255,.1); }
  .tcard-act:hover{ background:rgba(194,65,12,.08); }
  .tcard-act.danger{ color:#dc2626; border-color:rgba(220,38,38,.2); }
  .tcard-act.danger:hover{ background:rgba(220,38,38,.08); }
  .tcard-edit{ margin-top:10px; padding-top:12px; border-top:1px dashed rgba(194,65,12,.15); }
  .tcard-edit.hidden{ display:none; }
</style>
<!-- Başlık -->
<div class="flex items-end justify-between gap-4 flex-wrap mb-5">
  <div>
    <h1 class="text-2xl font-bold text-app-dark dark:text-white">Masalar <span class="text-secondary dark:text-darkSecondary font-semibold text-lg">(<?= count($tables) ?>)</span></h1>
    <p class="text-secondary dark:text-darkSecondary text-sm">Her masa için özel QR kodu otomatik oluşturulur.</p>
  </div>
  <a href="/panel/kart-tasarim" class="lift btn-ghost h-10 px-4 inline-flex items-center gap-1.5 rounded-xl text-sm font-semibold">
    <i data-lucide="paintbrush" class="w-4 h-4 text-primary"></i> Kart Tasarımını Özelleştir
  </a>
</div>

<!-- Ekleme formları -->
<div class="glass-card rounded-app p-4 sm:p-5 mb-6">
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <!-- Tekil ekle -->
    <form method="post" action="/panel/masalar"><?= csrf_field() ?>
      <label class="zlbl flex items-center gap-1.5"><i data-lucide="plus-circle" class="w-3.5 h-3.5 text-primary"></i> Masa ekle</label>
      <div class="flex items-center gap-2">
        <input type="text" name="name" required maxlength="60" class="zinput flex-1 min-w-0" placeholder="Masa adı (örn. Masa 6)">
        <input type="number" name="sort" value="0" class="zinput flex-shrink-0" style="width:82px" placeholder="Sıra" aria-label="Sıra">
        <button type="submit" class="lift btn-primary h-11 px-4 inline-flex items-center gap-1.5 rounded-xl text-white font-semibold text-sm flex-shrink-0">
          <i data-lucide="plus" class="w-4 h-4"></i> Ekle
        </button>
      </div>
    </form>

    <!-- Toplu ekle -->
    <form method="post" action="/panel/masalar"><?= csrf_field() ?>
      <label for="bulk-count" class="zlbl flex items-center gap-1.5"><i data-lucide="layers" class="w-3.5 h-3.5 text-primary"></i> Toplu ekle</label>
      <div class="flex items-center gap-2 flex-wrap">
        <input type="number" id="bulk-count" name="bulk" min="1" max="100" required class="zinput flex-shrink-0" style="width:82px" placeholder="Adet">
        <button type="submit" class="lift btn-ghost h-11 px-4 inline-flex items-center gap-1.5 rounded-xl font-semibold text-sm flex-shrink-0">
          <i data-lucide="copy-plus" class="w-4 h-4 text-primary"></i> Toplu Ekle
        </button>
        <p class="text-xs text-secondary dark:text-darkSecondary flex-1 min-w-0">Girilen adet kadar "Masa {n}" arka arkaya oluşturulur.</p>
      </div>
    </form>
  </div>
</div>

<?php if (count($tables) === 0): ?>
<!-- Boş durum -->
<div class="glass-card rounded-app text-center py-14 px-6">
  <div class="w-14 h-14 rounded-2xl bg-primary/10 grid place-items-center mx-auto mb-3"><i data-lucide="armchair" class="w-7 h-7 text-primary"></i></div>
  <p class="font-semibold text-app-dark dark:text-white mb-1">Henüz masa yok</p>
  <p class="text-sm text-secondary dark:text-darkSecondary">Yukarıdaki formla ilk masanızı ekleyin; her masa için özel QR kodu otomatik oluşturulur.</p>
</div>
<?php else: ?>

<!-- Bilgi şeridi: masaların ne işe yaradığı -->
<div class="flex items-start gap-2.5 mb-4 px-4 py-3 rounded-app bg-primary/[.05] text-sm text-secondary dark:text-darkSecondary">
  <i data-lucide="info" class="w-4 h-4 text-primary flex-shrink-0 mt-0.5"></i>
  <span>Her masaya kendi <b class="text-app-dark dark:text-white">QR kodu</b> oluşturulur. Bu kodu masaya koyun; müşteri okutunca sipariş <b class="text-app-dark dark:text-white">o masa</b> adına düşer. QR'ı indirip yazdırabilir ya da hazır masa kartı bastırabilirsiniz.</span>
</div>

<!-- Masa görseli için gradyan/filtre tanımları (bir kez) -->
<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>
  <radialGradient id="ttop" cx="42%" cy="34%" r="72%">
    <stop offset="0" stop-color="#e0692e"/><stop offset="55%" stop-color="#c2410c"/><stop offset="100%" stop-color="#9a3412"/>
  </radialGradient>
  <linearGradient id="tedge" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#7c2d12"/><stop offset="1" stop-color="#5f2410"/></linearGradient>
  <linearGradient id="chairg" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#f3d9c8"/><stop offset="1" stop-color="#e6bfa4"/></linearGradient>
  <linearGradient id="chairo" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#e9c3ac"/><stop offset="1" stop-color="#d8a888"/></linearGradient>
  <filter id="tsoft" x="-30%" y="-30%" width="160%" height="160%"><feDropShadow dx="0" dy="4" stdDeviation="4" flood-color="#5f2410" flood-opacity="0.28"/></filter>
</defs></svg>

<!-- Masa kartları -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 pb-5">
  <?php foreach ($tables as $t): $turl = table_url($rest, $t); $on = (int)$t['active']; $tid = (int)$t['id'];
    $no = preg_match('/(\d+)/', (string)$t['name'], $mm) ? $mm[1] : mb_strtoupper(mb_substr(preg_replace('/\s+/', '', (string)$t['name']) ?: '?', 0, 2), 'UTF-8');
  ?>
  <div class="glass-card rounded-app p-4 tcard<?= $on ? '' : ' off opacity-75' ?>">
    <div class="tcard-table">
      <svg viewBox="0 0 120 122" aria-hidden="true">
        <!-- zemin gölgesi -->
        <ellipse cx="60" cy="86" rx="46" ry="34" fill="#3a1a0c" opacity="0.07"/>
        <!-- sandalyeler (üstten, yumuşak) -->
        <rect x="45" y="6"  width="30" height="16" rx="7" fill="url(#chairg)"/>
        <rect x="45" y="98" width="30" height="16" rx="7" fill="url(#chairo)"/>
        <rect x="6"  y="45" width="16" height="30" rx="7" fill="url(#chairg)"/>
        <rect x="98" y="45" width="16" height="30" rx="7" fill="url(#chairg)"/>
        <!-- masa kalınlığı (derinlik) -->
        <rect x="26" y="31" width="68" height="68" rx="18" fill="url(#tedge)"/>
        <!-- masa üst yüzeyi -->
        <rect x="26" y="26" width="68" height="68" rx="18" fill="url(#ttop)" filter="url(#tsoft)"/>
        <!-- üst ışık parıltısı -->
        <ellipse cx="48" cy="45" rx="21" ry="11" fill="#ffffff" opacity="0.13"/>
      </svg>
      <div class="tcard-qrcard" title="Masaya konulacak QR kartı">
        <img src="<?= qr_data_url($turl, 4) ?>" alt="<?= e($t['name']) ?> QR">
        <span><?= e(mb_strlen($no) <= 3 ? 'MASA ' . $no : $no) ?></span>
      </div>
    </div>

    <div class="tcard-top mb-3" style="justify-content:center">
      <span class="tcard-dot <?= $on ? 'on' : 'off' ?>"></span>
      <span class="tcard-name min-w-0 truncate"><?= e($t['name']) ?></span>
      <span class="tcard-st <?= $on ? 'on' : 'off' ?>"><?= $on ? 'Aktif' : 'Pasif' ?></span>
    </div>

    <div class="tcard-link mb-2.5">
      <input type="text" readonly value="<?= e($turl) ?>" onclick="this.select()" aria-label="Masa linki">
      <button type="button" data-copy="<?= e($turl) ?>" title="Bağlantıyı kopyala"><i data-lucide="copy" class="w-4 h-4"></i></button>
    </div>

    <div class="grid grid-cols-3 gap-2">
      <a href="/panel/masalar/<?= $tid ?>/qr.png" class="tcard-act" title="QR görselini indir"><i data-lucide="download" class="w-4 h-4"></i> QR İndir</a>
      <a href="/panel/masalar/<?= $tid ?>/kart" target="_blank" class="tcard-act" title="Baskıya hazır masa kartı"><i data-lucide="printer" class="w-4 h-4"></i> Yazdır</a>
      <button type="button" class="tcard-act" data-edit-toggle="<?= $tid ?>"><i data-lucide="pencil" class="w-4 h-4"></i> Düzenle</button>
    </div>

    <form method="post" action="/panel/masalar/<?= $tid ?>" class="tcard-edit hidden" id="edit-<?= $tid ?>"><?= csrf_field() ?>
      <div class="flex items-center gap-2 flex-wrap">
        <input type="text" name="name" value="<?= e($t['name']) ?>" required maxlength="60" class="zinput flex-1 min-w-0 text-sm" style="padding:8px 10px" placeholder="Masa adı" aria-label="Masa adı">
        <input type="number" name="sort" value="<?= (int)$t['sort'] ?>" class="zinput flex-shrink-0 text-sm" style="width:64px;padding:8px 10px" title="Sıra" aria-label="Sıra">
        <label class="toggle" title="Menüde aktif">
          <input type="checkbox" name="active" <?= $on ? 'checked' : '' ?>>
          <span class="slider"></span>
        </label>
      </div>
      <div class="flex items-center justify-between gap-2 mt-3">
        <button type="submit" class="btn-primary h-9 px-4 inline-flex items-center rounded-lg text-white text-sm font-semibold">Kaydet</button>
        <button type="submit" name="_action" value="delete" onclick="return confirm('<?= e($t['name']) ?> silinecek; QR kodu geçersiz olur. Emin misiniz?')" class="tcard-act danger" style="width:auto;padding:0 14px;height:36px"><i data-lucide="trash-2" class="w-4 h-4"></i> Sil</button>
      </div>
    </form>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<script>
// "Düzenle" → kartın düzenleme formunu aç/kapat
document.addEventListener('click', function (e) {
  var et = e.target.closest('[data-edit-toggle]');
  if (!et) return;
  var f = document.getElementById('edit-' + et.getAttribute('data-edit-toggle'));
  if (f) { f.classList.toggle('hidden'); if (!f.classList.contains('hidden')) f.querySelector('input[name=name]').focus(); }
});
// Link kopyalama (panoya kopyala; güvenli bağlam yoksa seç-kopyala geri dönüşü)
document.addEventListener('click', async function (e) {
  const b = e.target.closest('[data-copy]');
  if (!b) return;
  const text = b.dataset.copy;
  let ok = false;
  try {
    if (navigator.clipboard && window.isSecureContext) { await navigator.clipboard.writeText(text); ok = true; }
  } catch (err) { /* aşağıdaki geri dönüşe düş */ }
  if (!ok) {
    const ta = document.createElement('textarea');
    ta.value = text;
    ta.style.position = 'fixed'; ta.style.opacity = '0';
    document.body.appendChild(ta);
    ta.select();
    try { ok = document.execCommand('copy'); } catch (err) {}
    ta.remove();
  }
  const old = b.textContent;
  b.textContent = ok ? 'Kopyalandı ✓' : 'Kopyalanamadı';
  setTimeout(() => { b.textContent = old; }, 1500);
});
</script>
<?php require VIEW_DIR . '/panel/_foot.php'; ?>
