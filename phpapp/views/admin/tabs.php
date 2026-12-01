<?php
/** @var array $rest     Restoran satırı */
/** @var array $tables   Tüm masalar */
/** @var array $openTabs table_id => ['count', 'total', 'items' => ad => adet] */
$pageTitle = 'Adisyon';
$pageSub = 'Restoran';
require VIEW_DIR . '/panel/_head.php';
$cur = $rest['currency'];
// Açık hesabı olan masalar (masa sırasına göre) ve olmayanlar
$acik = array_values(array_filter($tables, fn($t) => isset($openTabs[(int)$t['id']])));
$bos = array_values(array_filter($tables, fn($t) => !isset($openTabs[(int)$t['id']])));
?>

<!-- Başlık -->
<div class="flex items-end justify-between gap-4 flex-wrap mb-5">
  <div>
    <h1 class="text-2xl font-bold text-app-dark dark:text-white">Adisyon <span class="text-secondary dark:text-darkSecondary font-semibold text-lg">(<?= count($acik) ?> açık hesap)</span></h1>
    <p class="text-secondary dark:text-darkSecondary text-sm">Masaların kapatılmamış tüm siparişleri (servis edilenler dahil) tek hesapta toplanır.</p>
  </div>
  <?php if (!empty($tables) && !empty($products)): ?>
  <button type="button" id="msBtn" class="lift btn-primary h-11 px-5 rounded-app text-white font-semibold text-sm inline-flex items-center gap-2 flex-shrink-0">
    <i data-lucide="plus" class="w-4 h-4"></i> Manuel Sipariş
  </button>
  <?php endif; ?>
</div>

<?php if (($_GET['meklendi'] ?? '') === '1'): ?>
<div class="mb-5 px-4 py-3 rounded-xl bg-success/10 text-success text-sm flex items-center gap-2"><i data-lucide="check-circle" class="w-4 h-4 flex-shrink-0"></i> Manuel sipariş eklendi, masanın adisyonuna işlendi.</div>
<?php elseif (($_GET['msorun'] ?? '') === '1'): ?>
<div class="mb-5 px-4 py-3 rounded-xl bg-warning/10 text-warning text-sm flex items-center gap-2"><i data-lucide="alert-triangle" class="w-4 h-4 flex-shrink-0"></i> Sipariş eklenemedi — masa ve en az bir ürün seçtiğinizden emin olun.</div>
<?php endif; ?>

<?php if (!$acik): ?>
<!-- Boş durum -->
<div class="glass-card rounded-app text-center py-14 px-6 mb-6">
  <div class="w-14 h-14 rounded-2xl bg-primary/10 grid place-items-center mx-auto mb-3"><i data-lucide="wallet" class="w-7 h-7 text-primary"></i></div>
  <p class="font-semibold text-app-dark dark:text-white mb-1">Açık hesap yok</p>
  <p class="text-sm text-secondary dark:text-darkSecondary">Masalardan sipariş geldikçe açık hesaplar burada birikir; "Hesabı Kapat" ile adisyon kapanır.</p>
</div>
<?php else: ?>
<!-- Açık adisyon kartları -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
  <?php foreach ($acik as $t): $tab = $openTabs[(int)$t['id']]; ?>
  <div class="lift glass-card rounded-app p-4 flex flex-col gap-3">
    <div class="flex items-center justify-between gap-2">
      <span class="font-bold text-app-dark dark:text-white truncate inline-flex items-center gap-2">
        <span class="w-8 h-8 rounded-lg bg-primary/10 grid place-items-center flex-shrink-0"><i data-lucide="armchair" class="w-4 h-4 text-primary"></i></span>
        <?= e($t['name']) ?>
      </span>
      <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-primary/10 text-primary flex-shrink-0"><?= (int)$tab['count'] ?> sipariş</span>
    </div>

    <ul class="text-sm text-app-dark dark:text-white space-y-1 flex-1">
      <?php foreach ($tab['items'] as $ad => $adet): ?>
      <li class="flex justify-between gap-2">
        <span class="min-w-0 truncate"><?= e((string)$ad) ?></span>
        <span class="flex-shrink-0 text-secondary dark:text-darkSecondary">× <?= (int)$adet ?></span>
      </li>
      <?php endforeach; ?>
    </ul>

    <div class="pt-3 flex items-center justify-between gap-2 border-t border-primary/[.07]">
      <span>
        <span class="block text-[10px] font-bold uppercase tracking-wider text-secondary dark:text-darkSecondary">Toplam</span>
        <span class="text-xl font-bold text-primary"><?= e(tl((float)$tab['total'])) ?> <?= e($cur) ?></span>
      </span>
      <div class="flex items-center gap-2">
        <a href="/panel/adisyon/<?= (int)$t['id'] ?>/fis" target="_blank" rel="noopener"
           class="lift btn-ghost h-10 px-3 inline-flex items-center gap-1.5 rounded-xl text-sm font-semibold" title="Tek hesap fişi yazdır">
          <i data-lucide="receipt" class="w-4 h-4"></i> Fiş
        </a>
        <form method="post" action="/panel/adisyon/<?= (int)$t['id'] ?>/kapat"
              onsubmit="return confirm('<?= e($t['name']) ?> hesabı kapatılsın mı? Toplam: <?= e(tl((float)$tab['total'])) ?> <?= e($cur) ?>')"><?= csrf_field() ?>
          <button type="submit" class="lift btn-primary h-10 px-4 inline-flex items-center gap-1.5 rounded-xl text-white text-sm font-semibold">
            <i data-lucide="wallet" class="w-4 h-4"></i> Hesabı Kapat
          </button>
        </form>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<?php if ($bos): ?>
<!-- Açık hesabı olmayan masalar -->
<h2 class="text-[11px] font-bold uppercase tracking-wider text-secondary/70 dark:text-darkSecondary/70 mb-2">Diğer masalar</h2>
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 pb-5">
  <?php foreach ($bos as $t): ?>
  <div class="glass-card rounded-app p-3 flex items-center justify-between gap-2 opacity-50">
    <span class="text-sm font-semibold text-app-dark dark:text-white truncate"><?= e($t['name']) ?></span>
    <span class="text-[11px] text-secondary dark:text-darkSecondary flex-shrink-0">açık hesap yok</span>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<?php if (!empty($tables) && !empty($products)):
  $cur2 = $rest['currency'];
  $byCat = [];
  foreach ($products as $p) $byCat[(int)$p['category_id']][] = $p;
  $pfmt = fn($v) => rtrim(rtrim(number_format((float)$v, 2, '.', ''), '0'), '.');
?>
<style>
  .ms-overlay { position: fixed; inset: 0; z-index: 300; background: rgba(28,25,23,.5); backdrop-filter: blur(3px); display: flex; align-items: flex-end; justify-content: center; padding: 0; }
  @media (min-width: 640px) { .ms-overlay { align-items: center; padding: 20px; } }
  .ms-overlay.hidden { display: none; }
  .ms-modal { background: var(--surface,#fff); width: 100%; max-width: 560px; max-height: 90vh; display: flex; flex-direction: column; border-radius: 20px 20px 0 0; overflow: hidden; box-shadow: 0 -10px 50px -12px rgba(0,0,0,.35); }
  @media (min-width: 640px) { .ms-modal { border-radius: 20px; } }
  html.dark .ms-modal { background: #26231f; }
  .ms-head { display: flex; align-items: center; justify-content: space-between; padding: 15px 18px; border-bottom: 1px solid rgb(194 65 12 / .1); flex-shrink: 0; }
  .ms-head b { font-size: 16px; color: var(--ink,#1c1917); } html.dark .ms-head b { color: #fff; }
  .ms-x { width: 34px; height: 34px; border: 0; background: rgb(194 65 12 / .08); color: #c2410c; border-radius: 10px; cursor: pointer; font-size: 20px; line-height: 1; }
  .ms-sel { margin: 14px 18px 6px; }
  .ms-sel select { width: 100%; height: 46px; border-radius: 12px; border: 1px solid rgb(194 65 12 / .22); background: rgba(255,255,255,.7); padding: 0 14px; font-family: inherit; font-size: 15px; color: var(--ink,#1c1917); outline: none; }
  html.dark .ms-sel select { background: rgba(255,255,255,.06); color: #fff; }
  .ms-products { flex: 1; overflow-y: auto; padding: 6px 18px; }
  .ms-cat { font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: .04em; color: #c2410c; margin: 12px 0 6px; }
  .ms-row { display: flex; align-items: center; gap: 10px; padding: 9px 0; border-bottom: 1px solid rgb(194 65 12 / .06); }
  .ms-row .nm { flex: 1; min-width: 0; }
  .ms-row .nm b { display: block; font-size: 14px; font-weight: 600; color: var(--ink,#1c1917); } html.dark .ms-row .nm b { color: #fff; }
  .ms-row .nm span { font-size: 12.5px; color: var(--secondary,#78716c); }
  .ms-step { display: inline-flex; align-items: center; gap: 4px; flex-shrink: 0; }
  .ms-step button { width: 32px; height: 32px; border-radius: 9px; border: 1px solid rgb(194 65 12 / .25); background: rgb(194 65 12 / .06); color: #c2410c; font-size: 18px; line-height: 1; cursor: pointer; font-family: inherit; }
  .ms-step .q { width: 30px; text-align: center; font-weight: 700; font-size: 15px; color: var(--ink,#1c1917); } html.dark .ms-step .q { color: #fff; }
  .ms-foot { flex-shrink: 0; padding: 14px 18px calc(14px + env(safe-area-inset-bottom)); border-top: 1px solid rgb(194 65 12 / .1); display: flex; align-items: center; gap: 12px; }
  .ms-foot .tot { font-size: 15px; color: var(--ink,#1c1917); } html.dark .ms-foot .tot { color: #fff; }
  .ms-foot button[type=submit] { margin-left: auto; height: 46px; padding: 0 22px; border-radius: 12px; border: 0; background: linear-gradient(135deg,#c2410c,#9a3412); color: #fff; font-weight: 700; font-size: 15px; cursor: pointer; font-family: inherit; }
  .ms-foot button[type=submit]:disabled { opacity: .5; cursor: default; }
</style>
<div id="msOverlay" class="ms-overlay hidden">
  <div class="ms-modal">
    <div class="ms-head"><b>Manuel Sipariş</b><button type="button" class="ms-x" id="msClose" aria-label="Kapat">×</button></div>
    <form method="post" action="/panel/adisyon/manuel-siparis" id="msForm"><?= csrf_field() ?>
      <div class="ms-sel">
        <select name="table_id" id="msTable" required>
          <option value="">Masa seçin…</option>
          <?php foreach ($tables as $t): ?><option value="<?= (int)$t['id'] ?>"><?= e($t['name']) ?><?= isset($openTabs[(int)$t['id']]) ? ' (açık hesap)' : '' ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="ms-products">
        <?php foreach ($categories as $c): if (empty($byCat[(int)$c['id']])) continue; ?>
          <div class="ms-cat"><?= e($c['name']) ?></div>
          <?php foreach ($byCat[(int)$c['id']] as $p): ?>
          <div class="ms-row" data-price="<?= (float)$p['price'] ?>">
            <span class="nm"><b><?= e($p['name']) ?></b><span><?= $pfmt($p['price']) ?> <?= e($cur2) ?></span></span>
            <span class="ms-step">
              <button type="button" data-dec>−</button>
              <span class="q" data-q>0</span>
              <input type="hidden" name="qty[<?= (int)$p['id'] ?>]" value="0">
              <button type="button" data-inc>+</button>
            </span>
          </div>
          <?php endforeach; ?>
        <?php endforeach; ?>
      </div>
      <div class="ms-foot">
        <span class="tot">Toplam: <b id="msTotal">0 <?= e($cur2) ?></b></span>
        <button type="submit" id="msSubmit" disabled>Siparişi Ekle</button>
      </div>
    </form>
  </div>
</div>
<script>
(function () {
  var btn = document.getElementById('msBtn'), ov = document.getElementById('msOverlay');
  if (!btn || !ov) return;
  var CUR = <?= json_encode($cur2, JSON_UNESCAPED_UNICODE) ?>;
  var total = document.getElementById('msTotal'), submit = document.getElementById('msSubmit');
  function open() { ov.classList.remove('hidden'); }
  function close() { ov.classList.add('hidden'); }
  btn.addEventListener('click', open);
  document.getElementById('msClose').addEventListener('click', close);
  ov.addEventListener('click', function (e) { if (e.target === ov) close(); });
  function fmt(v) { var s = (Math.round(v * 100) / 100).toFixed(2).replace('.', ','); return s.replace(/,00$/, '').replace(/(,\d)0$/, '$1'); }
  function recalc() {
    var sum = 0, any = false;
    ov.querySelectorAll('.ms-row').forEach(function (r) {
      var q = parseInt(r.querySelector('[data-q]').textContent, 10) || 0;
      if (q > 0) any = true;
      sum += q * parseFloat(r.getAttribute('data-price') || 0);
    });
    total.textContent = fmt(sum) + ' ' + CUR;
    submit.disabled = !any;
  }
  ov.querySelectorAll('.ms-row').forEach(function (r) {
    var q = r.querySelector('[data-q]'), inp = r.querySelector('input');
    r.querySelector('[data-inc]').addEventListener('click', function () { var v = Math.min(99, (parseInt(q.textContent, 10) || 0) + 1); q.textContent = v; inp.value = v; recalc(); });
    r.querySelector('[data-dec]').addEventListener('click', function () { var v = Math.max(0, (parseInt(q.textContent, 10) || 0) - 1); q.textContent = v; inp.value = v; recalc(); });
  });
})();
</script>
<?php endif; ?>

<?php require VIEW_DIR . '/panel/_foot.php'; ?>
