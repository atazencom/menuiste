<?php $pageTitle = 'Kategoriler'; $pageSub = 'Menü'; require VIEW_DIR . '/panel/_head.php'; ?>
<style>
  /* Mutfak/Bar istasyon segment seçici */
  .seg-station{display:inline-flex;align-items:stretch;border:1px solid rgba(194,65,12,.18);border-radius:10px;overflow:hidden;flex-shrink:0}
  .seg-station label{cursor:pointer;display:inline-flex}
  .seg-station input{position:absolute;width:1px;height:1px;opacity:0;pointer-events:none}
  .seg-station span{display:inline-flex;align-items:center;gap:5px;padding:7px 11px;font-size:11.5px;font-weight:700;color:#78716c;transition:background .15s,color .15s}
  html.dark .seg-station span{color:#a8a29e}
  .seg-station input:checked + span{background:rgb(194,65,12);color:#fff}
  .seg-station svg{width:13px;height:13px}
</style>

<!-- Başlık -->
<div class="flex items-end justify-between gap-4 flex-wrap mb-6">
  <div>
    <h1 class="text-2xl font-bold text-app-dark dark:text-white">Kategoriler <span class="text-secondary dark:text-darkSecondary font-semibold text-lg">(<?= count($cats) ?>)</span></h1>
    <p class="text-secondary dark:text-darkSecondary text-sm">Menünüzün bölümlerini oluşturun ve sıralayın.</p>
  </div>
  <a href="/panel/products" class="lift btn-primary h-10 px-4 rounded-app text-white font-semibold text-sm inline-flex items-center gap-2"><i data-lucide="utensils" class="w-4 h-4"></i> Ürünlere Git</a>
</div>

<!-- Yeni kategori -->
<div class="glass-solid rounded-app p-5 sm:p-6 mb-6">
  <h2 class="font-semibold text-app-dark dark:text-white mb-3 flex items-center gap-2"><i data-lucide="plus-circle" class="w-4 h-4 text-primary"></i> Yeni Kategori</h2>
  <form method="post" action="/panel/categories" autocomplete="off"><?= csrf_field() ?>
    <div class="flex flex-wrap items-center gap-3">
      <div class="field-wrap flex-1" style="min-width:220px">
        <i data-lucide="tag" class="ic"></i>
        <input type="text" name="name" id="cat-new-name" class="float-input" placeholder=" " required>
        <label for="cat-new-name">Kategori adı</label>
      </div>
      <div class="field-wrap" style="width:130px">
        <i data-lucide="arrow-up-down" class="ic"></i>
        <input type="number" name="sort" id="cat-new-sort" class="float-input" placeholder=" " value="0">
        <label for="cat-new-sort">Sıra</label>
      </div>
      <button type="submit" class="lift btn-primary h-[42px] px-5 rounded-app text-white font-semibold text-sm inline-flex items-center gap-2 flex-shrink-0"><i data-lucide="plus" class="w-4 h-4"></i> Ekle</button>
    </div>
  </form>
</div>

<?php if (!$cats): ?>
  <!-- Boş durum -->
  <div class="glass-solid rounded-app text-center py-14 px-6">
    <div class="w-14 h-14 rounded-2xl bg-primary/10 grid place-items-center mx-auto mb-3"><i data-lucide="tags" class="w-7 h-7 text-primary"></i></div>
    <p class="text-sm text-secondary dark:text-darkSecondary">Henüz kategori yok.<br>Yukarıdaki formla ilk kategorinizi ekleyin — örneğin <b class="text-app-dark dark:text-white">"Çorbalar"</b> ya da <b class="text-app-dark dark:text-white">"İçecekler"</b>.</p>
  </div>
<?php else: ?>
  <div class="glass-solid rounded-app divide-y divide-primary/[.07] overflow-hidden">
    <?php foreach ($cats as $c): ?>
    <form method="post" action="/panel/categories/<?= (int)$c['id'] ?>" class="p-4 sm:p-5 hover:bg-primary/[.03] transition"><?= csrf_field() ?>
      <div class="flex flex-wrap items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-primary/10 grid place-items-center flex-shrink-0"><i data-lucide="tag" class="w-4 h-4 text-primary"></i></div>
        <input type="text" name="name" value="<?= e($c['name']) ?>" required class="zinput flex-1" style="min-width:170px" aria-label="Kategori adı">
        <input type="number" name="sort" value="<?= e((string)$c['sort']) ?>" class="zinput flex-shrink-0" style="width:90px" aria-label="Sıra" title="Sıra">
        <div class="flex items-center gap-1.5 flex-shrink-0" title="Sunum saatleri: bu saatler dışında kategori menüde soluk görünür ve ürünler sepete eklenemez. Boş bırakılırsa her zaman sunulur.">
          <i data-lucide="clock" class="w-4 h-4 text-secondary dark:text-darkSecondary"></i>
          <input type="time" name="time_from" value="<?= e((string)($c['time_from'] ?? '')) ?>" class="zinput" style="width:112px" aria-label="Görünürlük başlangıç saati">
          <span class="text-xs text-secondary dark:text-darkSecondary">–</span>
          <input type="time" name="time_to" value="<?= e((string)($c['time_to'] ?? '')) ?>" class="zinput" style="width:112px" aria-label="Görünürlük bitiş saati">
        </div>
        <?php $st = ($c['station'] ?? 'mutfak') === 'bar' ? 'bar' : 'mutfak'; ?>
        <div class="seg-station" title="Sipariş panosunda bu kategorinin kalemleri hangi istasyona düşer?" role="radiogroup" aria-label="İstasyon">
          <label>
            <input type="radio" name="station" value="mutfak" <?= $st === 'mutfak' ? 'checked' : '' ?>>
            <span><i data-lucide="chef-hat" class="w-3.5 h-3.5"></i> Mutfak</span>
          </label>
          <label>
            <input type="radio" name="station" value="bar" <?= $st === 'bar' ? 'checked' : '' ?>>
            <span><i data-lucide="coffee" class="w-3.5 h-3.5"></i> Bar</span>
          </label>
        </div>
        <label class="flex items-center gap-2 cursor-pointer flex-shrink-0" title="Menüde göster/gizle">
          <span class="toggle"><input type="checkbox" name="active" <?= (int)$c['active'] ? 'checked' : '' ?>><span class="slider"></span></span>
          <span class="text-xs font-semibold text-secondary dark:text-darkSecondary">Aktif</span>
        </label>
        <div class="flex items-center gap-2 flex-shrink-0">
          <button type="submit" class="lift btn-primary h-10 px-4 rounded-app text-white font-semibold text-sm inline-flex items-center gap-2"><i data-lucide="save" class="w-4 h-4"></i> <span class="hidden sm:inline">Kaydet</span></button>
          <button type="submit" name="_action" value="delete" onclick="return confirm('Bu kategori ve içindeki tüm ürünler silinecek. Emin misiniz?')" class="btn-outline h-10 px-3 rounded-app font-semibold text-sm inline-flex items-center gap-2 text-danger" title="Sil"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
        </div>
      </div>
      <?php if (!empty($extraLangs)): $ctr = $catTr[(int)$c['id']] ?? []; ?>
      <div class="flex flex-wrap items-center gap-2 mt-3 pl-5">
        <span class="text-[11px] font-bold uppercase tracking-wider text-secondary/70 dark:text-darkSecondary/70 flex items-center gap-1 flex-shrink-0"><i data-lucide="languages" class="w-3.5 h-3.5"></i> Çeviriler</span>
        <?php foreach ($extraLangs as $lng): ?>
        <input type="text" name="tr_name_<?= e($lng) ?>" value="<?= e($ctr[$lng]['name'] ?? '') ?>"
               class="zinput flex-1" style="min-width:150px;max-width:260px;padding:8px 12px;font-size:13px"
               placeholder="<?= e(LANGS[$lng][1] . ' ' . ($langNames[$lng] ?? LANGS[$lng][0]) . ' adı') ?>"
               aria-label="<?= e(($langNames[$lng] ?? LANGS[$lng][0]) . ' adı') ?>">
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </form>
    <?php endforeach; ?>
  </div>
  <p class="text-xs text-secondary dark:text-darkSecondary mt-3 flex items-center gap-1.5"><i data-lucide="info" class="w-3.5 h-3.5"></i> Değişiklikler satırdaki "Kaydet" butonuyla kaydedilir. Küçük sıra numarası menüde daha önce görünür.</p>
  <p class="text-xs text-secondary dark:text-darkSecondary mt-1.5 flex items-center gap-1.5"><i data-lucide="chef-hat" class="w-3.5 h-3.5"></i> <b class="text-app-dark dark:text-white">Mutfak/Bar</b> seçimi sipariş panosundaki istasyon filtresini besler: kalemler kategorinin istasyonuna göre etiketlenir.</p>
  <p class="text-xs text-secondary dark:text-darkSecondary mt-1.5 flex items-center gap-1.5"><i data-lucide="clock" class="w-3.5 h-3.5"></i> <b class="text-app-dark dark:text-white">Sunum saatleri:</b> aralık verilen kategori bu saatlerde normal görünür; saat dışında menüde <b class="text-app-dark dark:text-white">soluk</b> görünür, "şu saatte sunulur" etiketi taşır ve ürünleri sepete <b class="text-app-dark dark:text-white">eklenemez</b> (örn. Kahvaltı 06:00–11:00). Gece taşması desteklenir (22:00–02:00). Boş bırakın; her zaman sunulsun.</p>
<?php endif; ?>

<?php require VIEW_DIR . '/panel/_foot.php'; ?>
