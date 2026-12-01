<?php
/* AI ile fotoğraftan menü aktarma — Zetan panel. Beklenen: $step (upload|preview|done), ops: $error, $aiCats, $addedCats, $addedProds */
$pageTitle = 'AI ile Menü Aktar';
$pageSub = 'Menü';
require VIEW_DIR . '/panel/_head.php';
$step = $step ?? 'upload';
?>

<div class="flex items-center gap-3 mb-6">
  <a href="/panel/products" class="lift w-10 h-10 grid place-items-center rounded-xl glass-solid text-secondary dark:text-darkSecondary hover:text-primary flex-shrink-0" title="Ürünlere dön">
    <i data-lucide="arrow-left" class="w-4 h-4"></i>
  </a>
  <div class="min-w-0">
    <h1 class="text-2xl font-bold text-app-dark dark:text-white truncate"><i data-lucide="sparkles" class="w-5 h-5 text-primary" style="display:inline-block;vertical-align:-3px"></i> AI ile Menü Aktar</h1>
    <p class="text-secondary dark:text-darkSecondary text-sm truncate">Basılı menünüzün fotoğrafını yükleyin; ürünler saniyeler içinde panele aktarılsın.</p>
  </div>
</div>

<?php if ($step === 'done'): ?>

  <!-- ADIM 3: sonuç -->
  <div class="glass-solid rounded-app text-center py-14 px-6 max-w-xl mx-auto">
    <div class="w-14 h-14 rounded-2xl bg-success/10 grid place-items-center mx-auto mb-3"><i data-lucide="check-check" class="w-7 h-7 text-success"></i></div>
    <p class="font-bold text-xl text-app-dark dark:text-white mb-1">Menü aktarıldı!</p>
    <p class="text-sm text-secondary dark:text-darkSecondary mb-6">
      <strong class="text-app-dark dark:text-white"><?= (int)($addedCats ?? 0) ?> kategori</strong> ve
      <strong class="text-app-dark dark:text-white"><?= (int)($addedProds ?? 0) ?> ürün</strong> menünüze eklendi.
      Fiyat ve açıklamaları kontrol etmeyi unutmayın.
    </p>
    <div class="flex items-center justify-center gap-3 flex-wrap">
      <a href="/panel/products" class="lift btn-primary h-11 px-5 rounded-app text-white font-semibold text-sm inline-flex items-center gap-2">
        <i data-lucide="utensils" class="w-4 h-4"></i> Ürünlere Git
      </a>
      <a href="/panel/ai-menu" class="btn-ghost h-11 px-5 rounded-app font-semibold text-sm inline-flex items-center gap-2">
        <i data-lucide="image-plus" class="w-4 h-4"></i> Yeni Fotoğraf Aktar
      </a>
    </div>
  </div>

<?php elseif ($step === 'preview'): ?>

  <!-- ADIM 2: düzenlenebilir önizleme -->
  <?php $totalItems = array_sum(array_map(fn($c) => count($c['items']), $aiCats)); ?>
  <div class="glass-solid rounded-app p-3.5 mb-4 text-sm flex items-center gap-2 border border-warning/30 text-app-dark dark:text-white">
    <i data-lucide="sparkles" class="w-4 h-4 text-warning flex-shrink-0"></i>
    <span>AI fotoğraf(lar)dan <strong><?= count($aiCats) ?> kategori, <?= (int)$totalItems ?> ürün</strong> okudu. Bunlar <strong>tahmindir</strong> — eklemeden önce adları ve fiyatları kontrol edip düzeltin.</span>
  </div>

  <style>
    .ai-fields { display: grid; gap: 8px; }
    .ai-fields .zinput { height: 40px; }
    @media (min-width: 640px) { .ai-fields { grid-template-columns: 1fr 1.2fr 130px; } }
  </style>
  <form method="post" action="/panel/ai-menu"><?= csrf_field() ?>
    <input type="hidden" name="_stage" value="confirm">
    <div class="glass-card rounded-app overflow-hidden">
      <div class="px-4 sm:px-5 py-3 border-b border-primary/[.08] flex items-center justify-between gap-3">
        <label class="flex items-center gap-2 cursor-pointer text-sm font-semibold text-app-dark dark:text-white">
          <input type="checkbox" id="aiSelectAll" checked class="sr-only">
          <span class="check-box"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>
          <span>Tümünü seç / bırak</span>
        </label>
        <span class="text-xs text-secondary dark:text-darkSecondary"><span id="aiSelCount"><?= (int)$totalItems ?></span> ürün seçili</span>
      </div>

      <?php $k = 0; foreach ($aiCats as $cat): ?>
        <div class="px-4 sm:px-5 py-2.5 bg-primary/[.05] border-b border-primary/[.08] flex items-center gap-2">
          <i data-lucide="tags" class="w-4 h-4 text-primary flex-shrink-0"></i>
          <span class="font-bold text-sm text-app-dark dark:text-white"><?= e($cat['name']) ?></span>
          <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-primary/10 text-primary"><?= count($cat['items']) ?> ürün</span>
        </div>
        <div class="divide-y divide-primary/[.06]">
          <?php foreach ($cat['items'] as $it): ?>
          <div class="ai-row flex items-center gap-2 sm:gap-3 px-3 sm:px-5 py-2.5">
            <label class="flex items-center cursor-pointer flex-shrink-0" title="Bu ürünü ekle">
              <input type="checkbox" class="ai-check sr-only" name="items[<?= $k ?>][selected]" value="1" checked>
              <span class="check-box"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>
            </label>
            <input type="hidden" name="items[<?= $k ?>][cat]" value="<?= e($cat['name']) ?>">
            <div class="flex-1 ai-fields min-w-0">
              <input class="zinput" type="text" name="items[<?= $k ?>][name]" value="<?= e($it['name']) ?>" placeholder="Ürün adı" maxlength="200" required>
              <input class="zinput" type="text" name="items[<?= $k ?>][desc]" value="<?= e($it['description']) ?>" placeholder="Açıklama (isteğe bağlı)" maxlength="500">
              <div class="flex items-center gap-1.5">
                <input class="zinput text-right" type="text" inputmode="decimal" name="items[<?= $k ?>][price]" value="<?= e($it['price'] == (int)$it['price'] ? (string)(int)$it['price'] : number_format((float)$it['price'], 2, '.', '')) ?>" placeholder="0">
                <span class="text-xs font-bold text-primary flex-shrink-0"><?= e($s['currency']) ?></span>
              </div>
            </div>
          </div>
          <?php $k++; endforeach; ?>
        </div>
      <?php endforeach; ?>

      <div class="px-4 sm:px-5 py-4 border-t border-primary/[.08] flex items-center gap-3 flex-wrap">
        <button type="submit" class="lift btn-primary h-11 px-5 rounded-app text-white font-semibold text-sm inline-flex items-center gap-2">
          <i data-lucide="check" class="w-4 h-4"></i> Seçilenleri Menüye Ekle
        </button>
        <a href="/panel/ai-menu" class="btn-ghost h-11 px-4 rounded-app font-semibold text-sm inline-flex items-center justify-center">Vazgeç</a>
        <span class="text-xs text-secondary dark:text-darkSecondary">Aynı adlı kategori zaten varsa ürünler o kategoriye eklenir.</span>
      </div>
    </div>
  </form>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var all = document.getElementById('aiSelectAll');
      var checks = Array.prototype.slice.call(document.querySelectorAll('.ai-check'));
      var count = document.getElementById('aiSelCount');
      function refresh() {
        var n = 0;
        checks.forEach(function (c) {
          n += c.checked ? 1 : 0;
          var row = c.closest('.ai-row');
          if (row) row.classList.toggle('opacity-50', !c.checked);
        });
        if (count) count.textContent = n;
      }
      if (all) all.addEventListener('change', function () { checks.forEach(function (c) { c.checked = all.checked; }); refresh(); });
      checks.forEach(function (c) { c.addEventListener('change', refresh); });
      refresh();
    });
  </script>

<?php else: ?>

  <!-- ADIM 1: fotoğraf yükleme -->
  <?php if (!empty($error)): ?>
    <div class="glass-solid rounded-app p-3.5 mb-4 text-sm flex items-center gap-2 border border-danger/30 text-app-dark dark:text-white">
      <i data-lucide="alert-triangle" class="w-4 h-4 text-danger flex-shrink-0"></i>
      <span><?= e($error) ?></span>
    </div>
  <?php endif; ?>

  <div class="grid lg:grid-cols-3 gap-6 items-start">
    <div class="lg:col-span-2">
      <form id="aiForm" method="post" action="/panel/ai-menu" enctype="multipart/form-data"><?= csrf_field() ?>
        <div class="glass-card rounded-app p-5 sm:p-6">
          <h2 class="font-semibold text-app-dark dark:text-white mb-4 flex items-center gap-2"><i data-lucide="camera" class="w-4 h-4 text-primary"></i> Menü Fotoğrafları</h2>
          <label id="aiDrop" class="block border-2 border-dashed border-primary/30 rounded-app p-8 text-center cursor-pointer transition hover:bg-primary/5">
            <input id="aiInput" type="file" name="photos[]" accept="image/jpeg,image/png" multiple class="sr-only">
            <div class="w-12 h-12 rounded-2xl bg-primary/10 grid place-items-center mx-auto mb-2"><i data-lucide="image-plus" class="w-5 h-5 text-primary"></i></div>
            <div id="aiHint" class="text-sm font-semibold text-app-dark dark:text-white">Menü fotoğraf(lar)ını seçin veya sürükleyip bırakın</div>
            <div class="text-xs text-secondary dark:text-darkSecondary mt-1">JPG veya PNG — en fazla 3 fotoğraf, her biri 8 MB</div>
            <div id="aiPreviews" class="flex items-center justify-center gap-3 flex-wrap mt-4"></div>
          </label>
          <div class="mt-5 flex items-center gap-3">
            <button id="aiSubmit" type="submit" class="lift btn-primary h-11 px-5 rounded-app text-white font-semibold text-sm inline-flex items-center gap-2">
              <i data-lucide="sparkles" class="w-4 h-4"></i> <span id="aiSubmitText">Fotoğraftan Menü Oluştur</span>
            </button>
            <span id="aiWorking" class="hidden text-sm text-secondary dark:text-darkSecondary">AI menünüzü okuyor, bu 10-30 saniye sürebilir…</span>
          </div>
        </div>
      </form>
    </div>

    <div class="grid gap-6">
      <div class="glass-card rounded-app p-5 sm:p-6">
        <h2 class="font-semibold text-app-dark dark:text-white mb-4 flex items-center gap-2"><i data-lucide="wand-2" class="w-4 h-4 text-primary"></i> Nasıl çalışır?</h2>
        <ol class="grid gap-3 text-sm text-app-dark dark:text-white">
          <li class="flex gap-3"><span class="w-6 h-6 rounded-full bg-primary/10 text-primary font-bold text-xs grid place-items-center flex-shrink-0">1</span><span>Basılı menünüzün net bir fotoğrafını çekin ve yükleyin (en fazla 3 sayfa).</span></li>
          <li class="flex gap-3"><span class="w-6 h-6 rounded-full bg-primary/10 text-primary font-bold text-xs grid place-items-center flex-shrink-0">2</span><span>AI kategori, ürün, açıklama ve fiyatları okuyup düzenlenebilir bir liste hazırlar.</span></li>
          <li class="flex gap-3"><span class="w-6 h-6 rounded-full bg-primary/10 text-primary font-bold text-xs grid place-items-center flex-shrink-0">3</span><span>Listeyi kontrol edip düzeltin; seçtiğiniz ürünler tek tıkla menünüze eklenir.</span></li>
        </ol>
      </div>
      <div class="glass-solid rounded-app p-4 text-xs flex items-start gap-2 border border-warning/30 text-app-dark dark:text-white">
        <i data-lucide="alert-triangle" class="w-4 h-4 text-warning flex-shrink-0 mt-0.5"></i>
        <span><strong>AI tahminleri kontrol edin.</strong> Özellikle fiyatlar ve ürün adları fotoğraf kalitesine göre hatalı okunabilir; yayınlamadan önce mutlaka gözden geçirin.</span>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var form = document.getElementById('aiForm');
      var drop = document.getElementById('aiDrop');
      var input = document.getElementById('aiInput');
      var hint = document.getElementById('aiHint');
      var previews = document.getElementById('aiPreviews');
      var btn = document.getElementById('aiSubmit');
      var btnText = document.getElementById('aiSubmitText');
      var working = document.getElementById('aiWorking');

      function show() {
        previews.innerHTML = '';
        var files = Array.prototype.slice.call(input.files || []).slice(0, 3);
        files.forEach(function (f) {
          if (!f.type || f.type.indexOf('image/') !== 0) return;
          var r = new FileReader();
          r.onload = function (e) {
            var img = document.createElement('img');
            img.src = e.target.result;
            img.className = 'rounded-xl';
            img.style.cssText = 'max-height:110px;object-fit:cover';
            previews.appendChild(img);
          };
          r.readAsDataURL(f);
        });
        if (files.length) hint.textContent = files.length + ' fotoğraf seçildi — değiştirmek için tıklayın';
      }
      input.addEventListener('change', show);

      ['dragover', 'dragenter'].forEach(function (ev) {
        drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.add('border-primary', 'bg-primary/5'); });
      });
      ['dragleave', 'drop'].forEach(function (ev) {
        drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.remove('border-primary', 'bg-primary/5'); });
      });
      drop.addEventListener('drop', function (e) {
        if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length) { input.files = e.dataTransfer.files; show(); }
      });

      form.addEventListener('submit', function (e) {
        if (!input.files || !input.files.length) {
          e.preventDefault();
          hint.textContent = 'Önce en az bir menü fotoğrafı seçin.';
          drop.classList.add('border-danger');
          return;
        }
        btn.disabled = true;
        btn.classList.add('opacity-60', 'pointer-events-none');
        btnText.textContent = 'AI menüyü okuyor…';
        working.classList.remove('hidden');
      });
    });
  </script>

<?php endif; ?>

<?php require VIEW_DIR . '/panel/_foot.php'; ?>
