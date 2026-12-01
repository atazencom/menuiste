<?php
/* Ürünler — Zetan panel: listeleme + istemci tarafı arama filtresi. */
$pageTitle = 'Ürünler';
$products = $items; // _head.php'deki nav döngüsü $items'ı eziyor — önce kopyala
$total = count($products);
require VIEW_DIR . '/panel/_head.php';
?>

<div class="flex items-end justify-between gap-4 flex-wrap mb-6">
  <div>
    <h1 class="text-2xl font-bold text-app-dark dark:text-white">Ürünler</h1>
    <p class="text-secondary dark:text-darkSecondary text-sm">Menünüzdeki ürünleri ekleyin, düzenleyin ve yönetin.</p>
  </div>
  <div class="flex items-center gap-2 flex-wrap">
    <?php if (plan_is_pro($rest)): ?>
    <a href="/panel/ai-menu" class="lift btn-ghost h-10 px-4 rounded-app font-semibold text-sm inline-flex items-center gap-2" title="Basılı menü fotoğrafından toplu ürün ekleyin">
      <i data-lucide="sparkles" class="w-4 h-4"></i> AI ile Menü Aktar
    </a>
    <?php endif; ?>
    <a href="/panel/products/new" class="lift btn-primary h-10 px-4 rounded-app text-white font-semibold text-sm inline-flex items-center gap-2">
      <i data-lucide="plus" class="w-4 h-4"></i> Yeni Ürün
    </a>
  </div>
</div>

<?php if (!$products): ?>

  <!-- Boş durum -->
  <div class="glass-solid rounded-app text-center py-14 px-6">
    <div class="w-14 h-14 rounded-2xl bg-primary/10 grid place-items-center mx-auto mb-3"><i data-lucide="utensils" class="w-7 h-7 text-primary"></i></div>
    <p class="font-semibold text-app-dark dark:text-white mb-1">Henüz ürün yok</p>
    <p class="text-sm text-secondary dark:text-darkSecondary mb-5">İlk ürününüzü ekleyin; menünüz anında müşterilerinize açılsın.</p>
    <a href="/panel/products/new" class="lift btn-primary h-10 px-5 rounded-app text-white font-semibold text-sm inline-flex items-center gap-2">
      <i data-lucide="plus" class="w-4 h-4"></i> Yeni Ürün
    </a>
  </div>

<?php else: ?>

  <!-- Arama -->
  <div class="mb-4">
    <div class="field-wrap w-full sm:w-64">
      <i data-lucide="search" class="ic"></i>
      <input id="prodSearch" class="float-input" type="text" placeholder=" " autocomplete="off">
      <label for="prodSearch">Ürün ara…</label>
    </div>
  </div>

  <!-- Liste -->
  <div id="prodList" class="glass-solid rounded-app divide-y divide-primary/[.07]">
    <?php foreach ($products as $p): $soldOut = (int)($p['sold_out'] ?? 0); ?>
    <div class="prod-row flex items-center gap-3 px-4 sm:px-5 py-3.5 hover:bg-primary/[.03] <?= $soldOut ? 'opacity-60' : '' ?>"
         data-search="<?= e($p['name'] . ' ' . $p['description'] . ' ' . $p['category_name']) ?>">
      <?php if (!empty($p['image'])): ?>
        <img src="<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>" class="w-12 h-12 rounded-xl flex-shrink-0" style="object-fit:cover">
      <?php else: ?>
        <div class="w-12 h-12 rounded-xl bg-primary/10 grid place-items-center flex-shrink-0"><i data-lucide="utensils" class="w-5 h-5 text-primary"></i></div>
      <?php endif; ?>

      <div class="flex-1 min-w-0">
        <div class="flex items-center gap-2 min-w-0">
          <span class="font-semibold text-sm text-app-dark dark:text-white truncate"><?= e($p['name']) ?></span>
          <span class="hidden sm:inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-primary/10 text-primary whitespace-nowrap flex-shrink-0"><?= e($p['category_name']) ?></span>
        </div>
        <?php if ((string)$p['description'] !== ''): ?>
          <div class="text-xs text-secondary dark:text-darkSecondary truncate"><?= e(mb_strimwidth($p['description'], 0, 110, '…', 'UTF-8')) ?></div>
        <?php endif; ?>
      </div>

      <div class="text-right flex-shrink-0">
        <div class="text-primary font-bold text-sm whitespace-nowrap"><?= number_format((float)$p['price'], 2, ',', '.') ?> <?= e($s['currency']) ?></div>
        <span data-soldout-badge class="<?= $soldOut ? '' : 'hidden ' ?>inline-flex items-center gap-1 text-[10px] font-bold px-1.5 py-0.5 rounded bg-danger/10 text-danger"><i data-lucide="circle-slash" class="w-3 h-3"></i> Tükendi</span>
        <?php if ((int)$p['active']): ?>
          <span class="inline-flex items-center gap-1 text-[10px] font-bold px-1.5 py-0.5 rounded bg-success/10 text-success"><i data-lucide="eye" class="w-3 h-3"></i> Menüde</span>
        <?php else: ?>
          <span class="inline-flex items-center gap-1 text-[10px] font-bold px-1.5 py-0.5 rounded bg-danger/10 text-danger"><i data-lucide="eye-off" class="w-3 h-3"></i> Gizli</span>
        <?php endif; ?>
      </div>

      <div class="flex items-center gap-1.5 flex-shrink-0">
        <button type="button" data-soldout-toggle="<?= (int)$p['id'] ?>" data-sold="<?= $soldOut ?>"
                class="h-9 px-3 grid place-items-center rounded-xl text-xs font-bold transition whitespace-nowrap <?= $soldOut ? 'bg-danger/10 text-danger' : 'text-secondary dark:text-darkSecondary hover:bg-warning/10 hover:text-warning' ?>"
                title="Tükendi / Satışta durumunu değiştir">
          <?= $soldOut ? 'Tükendi' : 'Satışta' ?>
        </button>
        <a href="/panel/products/<?= (int)$p['id'] ?>/edit" class="w-9 h-9 grid place-items-center rounded-xl text-secondary dark:text-darkSecondary hover:bg-primary/10 hover:text-primary transition" title="Düzenle">
          <i data-lucide="pencil" class="w-4 h-4"></i>
        </a>
        <form method="post" action="/panel/products/<?= (int)$p['id'] ?>" onsubmit="return confirm('Bu ürün silinsin mi?');"><?= csrf_field() ?>
          <input type="hidden" name="_action" value="delete">
          <button type="submit" class="w-9 h-9 grid place-items-center rounded-xl text-secondary dark:text-darkSecondary hover:bg-danger/10 hover:text-danger transition" title="Sil">
            <i data-lucide="trash-2" class="w-4 h-4"></i>
          </button>
        </form>
      </div>
    </div>
    <?php endforeach; ?>

    <!-- Arama sonucu boş -->
    <div id="prodNoResult" class="hidden px-6 py-14 text-center">
      <div class="w-12 h-12 rounded-2xl bg-primary/10 grid place-items-center mx-auto mb-2"><i data-lucide="search-x" class="w-5 h-5 text-primary"></i></div>
      <p class="text-sm text-secondary dark:text-darkSecondary">Aramanızla eşleşen ürün bulunamadı.</p>
    </div>
  </div>

  <div class="mt-3 text-xs text-secondary dark:text-darkSecondary">Toplam <?= $total ?> ürün</div>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var input = document.getElementById('prodSearch');
      var rows = Array.prototype.slice.call(document.querySelectorAll('#prodList .prod-row'));
      var empty = document.getElementById('prodNoResult');
      if (!input) return;
      input.addEventListener('input', function () {
        var q = input.value.trim().toLocaleLowerCase('tr');
        var visible = 0;
        rows.forEach(function (row) {
          var hit = q === '' || (row.getAttribute('data-search') || '').toLocaleLowerCase('tr').indexOf(q) !== -1;
          row.style.display = hit ? '' : 'none';
          if (hit) visible++;
        });
        empty.classList.toggle('hidden', visible > 0);
      });

      // Tek dokunuş Tükendi / Satışta
      Array.prototype.slice.call(document.querySelectorAll('[data-soldout-toggle]')).forEach(function (btn) {
        btn.addEventListener('click', function () {
          if (btn.disabled) return;
          btn.disabled = true;
          fetch('/panel/products/' + btn.getAttribute('data-soldout-toggle') + '/tukendi', { method: 'POST', headers: { 'X-CSRF': (document.querySelector('meta[name="csrf"]') || {}).content || '' } })
            .then(function (r) { return r.json(); })
            .then(function (j) {
              btn.disabled = false;
              if (!j.ok) return;
              var sold = j.sold_out === 1;
              btn.setAttribute('data-sold', sold ? '1' : '0');
              btn.textContent = sold ? 'Tükendi' : 'Satışta';
              btn.className = 'h-9 px-3 grid place-items-center rounded-xl text-xs font-bold transition whitespace-nowrap ' +
                (sold ? 'bg-danger/10 text-danger' : 'text-secondary dark:text-darkSecondary hover:bg-warning/10 hover:text-warning');
              var row = btn.closest('.prod-row');
              if (row) {
                row.classList.toggle('opacity-60', sold);
                var badge = row.querySelector('[data-soldout-badge]');
                if (badge) badge.classList.toggle('hidden', !sold);
              }
            })
            .catch(function () { btn.disabled = false; });
        });
      });
    });
  </script>

<?php endif; ?>

<?php require VIEW_DIR . '/panel/_foot.php'; ?>
