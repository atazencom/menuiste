<?php
/* Ürün formu (yeni / düzenle) — Zetan panel. */
$isEdit = !empty($item['id']);
$pageTitle = $isEdit ? 'Ürün Düzenle' : 'Yeni Ürün';
require VIEW_DIR . '/panel/_head.php';
$translations = $translations ?? [];
$extraLangs = $extraLangs ?? [];
$langNames = $langNames ?? [];
$sel = $item['category_id'] ?: ($cats[0]['id'] ?? null);
$formAction = $item['id'] ? '/panel/products/' . (int)$item['id'] : '/panel/products';
?>

<div class="flex items-center gap-3 mb-6">
  <a href="/panel/products" class="lift w-10 h-10 grid place-items-center rounded-xl glass-solid text-secondary dark:text-darkSecondary hover:text-primary flex-shrink-0" title="Ürünlere dön">
    <i data-lucide="arrow-left" class="w-4 h-4"></i>
  </a>
  <div class="min-w-0">
    <h1 class="text-2xl font-bold text-app-dark dark:text-white truncate"><?= $isEdit ? 'Ürün Düzenle' : 'Yeni Ürün' ?></h1>
    <p class="text-secondary dark:text-darkSecondary text-sm truncate"><?= $isEdit ? e($item['name']) : 'Menünüze yeni bir ürün ekleyin.' ?></p>
  </div>
</div>

<?php if (!$cats): ?>
  <div class="glass-solid rounded-app p-3.5 mb-4 text-sm flex items-center gap-2 border border-warning/30 text-app-dark dark:text-white">
    <i data-lucide="info" class="w-4 h-4 text-warning flex-shrink-0"></i>
    <span>Ürün kaydedebilmek için önce bir kategori oluşturmalısınız. <a href="/panel/categories" class="text-primary font-semibold">Kategoriler sayfasına gidin</a>.</span>
  </div>
<?php endif; ?>

<style>
  /* Seçenek grubu tür segmenti (Tek seçim / Çoklu) */
  .opt-seg{height:28px;padding:0 11px;border-radius:999px;font-size:11px;font-weight:700;display:inline-flex;align-items:center;color:#78716c;transition:background .15s,color .15s;cursor:pointer;border:none;background:transparent;white-space:nowrap}
  html.dark .opt-seg{color:#a8a29e}
  .opt-seg.active{background:rgb(194,65,12);color:#fff}
</style>

<form method="post" action="<?= e($formAction) ?>" enctype="multipart/form-data"><?= csrf_field() ?>
  <div class="grid lg:grid-cols-3 gap-6 items-start">

    <!-- SOL -->
    <div class="lg:col-span-2 grid gap-6">

      <!-- Ürün bilgileri -->
      <div class="glass-card rounded-app p-5 sm:p-6">
        <h2 class="font-semibold text-app-dark dark:text-white mb-4 flex items-center gap-2"><i data-lucide="utensils" class="w-4 h-4 text-primary"></i> Ürün Bilgileri</h2>
        <div class="grid gap-4">
          <div class="field-wrap">
            <i data-lucide="tag" class="ic"></i>
            <input class="float-input" id="f_name" name="name" type="text" required placeholder=" " maxlength="200" value="<?= e($item['name'] ?? '') ?>">
            <label for="f_name">Ürün adı *</label>
          </div>
          <div>
            <label class="zlbl" for="f_desc">Açıklama</label>
            <textarea class="zinput" id="f_desc" name="description" rows="4" placeholder="Ürün açıklaması…"><?= e($item['description'] ?? '') ?></textarea>
          </div>
        </div>
      </div>

      <!-- Görsel -->
      <div class="glass-card rounded-app p-5 sm:p-6">
        <div class="flex items-center justify-between gap-3 mb-4">
          <h2 class="font-semibold text-app-dark dark:text-white flex items-center gap-2"><i data-lucide="image" class="w-4 h-4 text-primary"></i> Görsel</h2>
          <?php if (plan_is_pro($rest)): ?>
          <button type="button" id="autoImgBtn" class="btn-ghost h-9 px-3 rounded-app font-semibold text-xs inline-flex items-center gap-1.5 flex-shrink-0" title="Ürün adına göre internetten uygun görsel bulur, yoksa yapay zekâ ile üretir">
            <i data-lucide="wand-sparkles" class="w-3.5 h-3.5"></i> <span id="autoImgText">Otomatik görsel bul</span>
          </button>
          <?php endif; ?>
        </div>
        <label id="imgDrop" class="block border-2 border-dashed border-primary/30 rounded-app p-6 text-center cursor-pointer transition hover:bg-primary/5">
          <input id="imgInput" type="file" name="image" accept="image/*" class="sr-only">
          <input type="hidden" name="auto_image" id="autoImage" value="">
          <img id="imgPrev" src="<?= e($item['image'] ?? '') ?>" alt="Önizleme" class="<?= !empty($item['image']) ? '' : 'hidden' ?> mx-auto mb-3 rounded-xl" style="max-height:220px;object-fit:contain">
          <div class="w-12 h-12 rounded-2xl bg-primary/10 grid place-items-center mx-auto mb-2"><i data-lucide="image-plus" class="w-5 h-5 text-primary"></i></div>
          <div id="imgHint" class="text-sm font-semibold text-app-dark dark:text-white"><?= !empty($item['image']) ? 'Görseli değiştirmek için tıklayın veya sürükleyip bırakın' : 'Görsel seçin veya sürükleyip bırakın' ?></div>
          <div class="text-xs text-secondary dark:text-darkSecondary mt-1">PNG, JPG, WEBP veya GIF — en fazla 8 MB</div>
        </label>
        <?php if (plan_is_pro($rest)): ?>
        <p id="autoImgMsg" class="hidden text-xs mt-2"></p>
        <?php endif; ?>
      </div>

      <!-- Besin değerleri & içerik (1 Temmuz 2026 gıda yönetmeliği) -->
      <?php
        // REAL değerleri sade göster: 9.0 → "9", 8.5 → "8.5"
        $nfmt = fn($v) => ($v === null || $v === '') ? '' : rtrim(rtrim(number_format((float)$v, 1, '.', ''), '0'), '.');
        $selAlg = allergens_parse($item['allergens'] ?? '');
      ?>
      <div class="glass-card rounded-app p-5 sm:p-6">
        <div class="flex items-center justify-between gap-3 mb-1">
          <h2 class="font-semibold text-app-dark dark:text-white flex items-center gap-2"><i data-lucide="flame" class="w-4 h-4 text-primary"></i> Besin Değerleri &amp; İçerik</h2>
          <?php if (plan_is_pro($rest)): ?>
          <button type="button" id="aiFillBtn" class="btn-ghost h-9 px-3 rounded-app font-semibold text-xs inline-flex items-center gap-1.5 flex-shrink-0" title="Ürün adına göre besin değerlerini AI ile tahmin et">
            <i data-lucide="sparkles" class="w-3.5 h-3.5"></i> <span id="aiFillText">AI ile doldur</span>
          </button>
          <?php endif; ?>
        </div>
        <p class="text-xs text-secondary dark:text-darkSecondary mb-2">Tüm alanlar isteğe bağlıdır; boş bırakılanlar menüde gösterilmez.</p>
        <p id="aiFillError" class="hidden text-xs font-semibold text-danger mb-2"></p>
        <p id="aiFillNote" class="hidden text-xs text-warning mb-2">AI tahminidir — yayınlamadan önce kontrol edin.</p>
        <div class="grid gap-4">
          <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <div>
              <label class="zlbl" for="f_cal">Kalori (kcal)</label>
              <input class="zinput" id="f_cal" name="calories" type="number" min="0" step="1" inputmode="numeric" placeholder="310" value="<?= e($item['calories'] === null ? '' : (string)(int)$item['calories']) ?>">
            </div>
            <div>
              <label class="zlbl" for="f_protein">Protein (g)</label>
              <input class="zinput" id="f_protein" name="protein" type="number" min="0" step=".1" inputmode="decimal" placeholder="12" value="<?= e($nfmt($item['protein'])) ?>">
            </div>
            <div>
              <label class="zlbl" for="f_carbs">Karbonhidrat (g)</label>
              <input class="zinput" id="f_carbs" name="carbs" type="number" min="0" step=".1" inputmode="decimal" placeholder="24" value="<?= e($nfmt($item['carbs'])) ?>">
            </div>
            <div>
              <label class="zlbl" for="f_fat">Yağ (g)</label>
              <input class="zinput" id="f_fat" name="fat" type="number" min="0" step=".1" inputmode="decimal" placeholder="8" value="<?= e($nfmt($item['fat'])) ?>">
            </div>
          </div>
          <div>
            <label class="zlbl" for="f_ing">Malzemeler</label>
            <textarea class="zinput" id="f_ing" name="ingredients" rows="2" placeholder="Domates, soğan, kıyma…"><?= e($item['ingredients'] ?? '') ?></textarea>
            <p class="text-[11px] text-secondary dark:text-darkSecondary mt-1.5">Yönetmelik gereği içindekiler menüde gösterilir.</p>
          </div>
          <div>
            <div class="zlbl">Alerjenler — "İçerir:"</div>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-1.5">
              <?php foreach (ALLERGENS as $ak): ?>
              <label class="flex items-center gap-2 cursor-pointer text-sm text-app-dark dark:text-white">
                <input type="checkbox" name="allergens[]" value="<?= e($ak) ?>" <?= in_array($ak, $selAlg, true) ? 'checked' : '' ?> class="sr-only">
                <span class="check-box"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>
                <span><?= e(allergen_label($ak, 'tr')) ?></span>
              </label>
              <?php endforeach; ?>
            </div>
            <p class="text-[11px] text-secondary dark:text-darkSecondary mt-1.5">Menüde ürün detayında "İçerir: …" uyarısı olarak gösterilir.</p>
          </div>
        </div>
      </div>

      <?php if ($extraLangs): ?>
      <!-- Çeviriler -->
      <div class="glass-card rounded-app p-5 sm:p-6">
        <div class="flex items-start justify-between gap-3 mb-1 flex-wrap">
          <h2 class="font-semibold text-app-dark dark:text-white flex items-center gap-2"><i data-lucide="languages" class="w-4 h-4 text-primary"></i> Çeviriler</h2>
          <button type="button" id="autoTrBtn" class="btn-primary h-9 px-3 rounded-app font-semibold text-xs inline-flex items-center gap-1.5 flex-shrink-0" title="Türkçe ad, açıklama ve içindekileri yapay zekâ ile diğer dillere çevirir">
            <i data-lucide="sparkles" class="w-3.5 h-3.5"></i> <span id="autoTrText">AI ile Otomatik Çevir</span>
          </button>
        </div>
        <p class="text-xs text-secondary dark:text-darkSecondary mb-1">Boş bırakılan alanlar menüde varsayılan dildeki metinle gösterilir.</p>
        <p id="autoTrMsg" class="hidden text-xs mb-3"></p>
        <div class="grid gap-5">
          <?php foreach ($extraLangs as $lng): $lngLabel = $langNames[$lng] ?? LANGS[$lng][0]; ?>
          <div>
            <div class="text-[11px] font-bold uppercase tracking-wider text-primary mb-2"><?= e((LANGS[$lng][1] ?? '') . ' ' . $lngLabel) ?></div>
            <div class="grid gap-2">
              <input class="zinput" type="text" name="tr_name_<?= e($lng) ?>" placeholder="<?= e($lngLabel . ' adı') ?>" value="<?= e($translations[$lng]['name'] ?? '') ?>">
              <textarea class="zinput" name="tr_desc_<?= e($lng) ?>" rows="2" placeholder="<?= e($lngLabel . ' açıklaması') ?>"><?= e($translations[$lng]['description'] ?? '') ?></textarea>
              <textarea class="zinput" name="tr_ing_<?= e($lng) ?>" rows="2" placeholder="<?= e($lngLabel . ' içindekiler') ?>"><?= e($translations[$lng]['ingredients'] ?? '') ?></textarea>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>

    <!-- SAĞ -->
    <div>
      <div class="sticky top-0 grid gap-6">

        <!-- Fiyatlandırma -->
        <div class="glass-card rounded-app p-5 sm:p-6">
          <h2 class="font-semibold text-app-dark dark:text-white mb-4 flex items-center gap-2"><i data-lucide="coins" class="w-4 h-4 text-primary"></i> Fiyatlandırma</h2>
          <div class="grid gap-4">
            <div>
              <label class="zlbl" for="f_price">Fiyat</label>
              <div class="flex items-center gap-2">
                <input class="zinput" id="f_price" name="price" type="text" inputmode="decimal" placeholder="0,00" value="<?= e((string)$item['price']) ?>">
                <span class="h-11 px-3 rounded-xl bg-primary/10 text-primary font-bold text-sm grid place-items-center flex-shrink-0"><?= e($s['currency']) ?></span>
              </div>
            </div>
            <div class="flex items-center justify-between gap-3">
              <div class="min-w-0">
                <div class="text-sm font-semibold text-app-dark dark:text-white">Menüde göster</div>
                <div class="text-xs text-secondary dark:text-darkSecondary">Kapalıyken ürün müşterilere görünmez.</div>
              </div>
              <label class="toggle">
                <input type="checkbox" name="active" <?= !empty($item['active']) ? 'checked' : '' ?>>
                <span class="slider"></span>
              </label>
            </div>
            <div>
              <label class="zlbl" for="f_sort">Sıra</label>
              <input class="zinput" id="f_sort" name="sort" type="number" value="<?= e((string)$item['sort']) ?>">
            </div>

            <!-- Etiketler (alerjen / diyet) -->
            <div>
              <div class="zlbl">Etiketler</div>
              <div class="grid gap-1.5">
                <?php $selTags = product_tags_parse($item['tags'] ?? ''); ?>
                <?php foreach (PRODUCT_TAGS as $tg): ?>
                <label class="flex items-center gap-2 cursor-pointer text-sm text-app-dark dark:text-white">
                  <input type="checkbox" name="tags[]" value="<?= e($tg) ?>" <?= in_array($tg, $selTags, true) ? 'checked' : '' ?> class="sr-only">
                  <span class="check-box"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>
                  <span style="display:inline-flex;align-items:center;gap:5px"><?= tag_icon($tg) ?> <?= e(tag_label($tg, 'tr')) ?></span>
                </label>
                <?php endforeach; ?>
              </div>
              <p class="text-[11px] text-secondary dark:text-darkSecondary mt-1.5">Menüde ürün adının altında küçük simgelerle gösterilir.</p>
            </div>

            <!-- Rozet -->
            <div>
              <label class="zlbl" for="f_badge">Rozet</label>
              <select class="zselect" id="f_badge" name="badge">
                <option value="" <?= ($item['badge'] ?? '') === '' ? 'selected' : '' ?>>Yok</option>
                <?php foreach (BADGE_LABELS as $bk => $bl): ?>
                  <option value="<?= e($bk) ?>" <?= ($item['badge'] ?? '') === $bk ? 'selected' : '' ?>><?= e($bl['tr']) ?></option>
                <?php endforeach; ?>
              </select>
              <p class="text-[11px] text-secondary dark:text-darkSecondary mt-1.5">Menü kartının köşesinde vurgu rozeti olarak görünür.</p>
            </div>
          </div>
        </div>

        <!-- Kategori -->
        <div class="glass-card rounded-app p-5 sm:p-6">
          <h2 class="font-semibold text-app-dark dark:text-white mb-4 flex items-center gap-2"><i data-lucide="tags" class="w-4 h-4 text-primary"></i> Kategori</h2>
          <?php if ($cats): ?>
            <select class="zselect" name="category_id">
              <?php foreach ($cats as $c): ?>
                <option value="<?= (int)$c['id'] ?>" <?= $sel == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
              <?php endforeach; ?>
            </select>
          <?php else: ?>
            <p class="text-sm text-secondary dark:text-darkSecondary">Henüz kategori yok. <a href="/panel/categories" class="text-primary font-semibold">Kategori ekleyin</a>.</p>
          <?php endif; ?>
        </div>

        <!-- Seçenekler (porsiyon varyantları / ekstralar) -->
        <div class="glass-card rounded-app p-5 sm:p-6">
          <h2 class="font-semibold text-app-dark dark:text-white mb-1 flex items-center gap-2"><i data-lucide="list-plus" class="w-4 h-4 text-primary"></i> Seçenekler</h2>
          <p class="text-xs text-secondary dark:text-darkSecondary mb-3">Porsiyon gibi tek seçimli varyantlar veya ekstra malzemeler tanımlayın. Fiyat farkı birim fiyata eklenir (tek seçimde negatif olabilir). En fazla <?= PRODUCT_OPT_MAX_GROUPS ?> grup, grup başına <?= PRODUCT_OPT_MAX_ITEMS ?> seçenek.</p>
          <input type="hidden" name="options_json" id="optionsJson" value="">
          <div id="optGroups" class="grid gap-3"></div>
          <button type="button" id="optAddGroup" class="btn-ghost mt-3 h-9 px-3 rounded-app font-semibold text-xs inline-flex items-center gap-1.5">
            <i data-lucide="plus" class="w-3.5 h-3.5"></i> Grup Ekle
          </button>
        </div>

        <!-- Yanında İyi Gider -->
        <div class="glass-card rounded-app p-5 sm:p-6">
          <h2 class="font-semibold text-app-dark dark:text-white mb-1 flex items-center gap-2"><i data-lucide="link-2" class="w-4 h-4 text-primary"></i> Yanında İyi Gider</h2>
          <p class="text-xs text-secondary dark:text-darkSecondary mb-3">Bu ürün sepete eklenince seçtikleriniz önerilir. En fazla 3 ürün seçebilirsiniz.</p>
          <?php
            $selPairs = pair_ids_parse($item['pair_ids'] ?? '');
            $pairChoices = array_values(array_filter($pairChoices ?? [], fn($pc) => (int)$pc['id'] !== (int)($item['id'] ?? 0)));
          ?>
          <?php if ($pairChoices): ?>
            <div id="pairList" class="grid gap-1.5 overflow-y-auto pr-1" style="max-height:230px">
              <?php foreach ($pairChoices as $pc): ?>
              <label class="flex items-center gap-2 cursor-pointer text-sm text-app-dark dark:text-white">
                <input type="checkbox" name="pair_ids[]" value="<?= (int)$pc['id'] ?>" <?= in_array((int)$pc['id'], $selPairs, true) ? 'checked' : '' ?> class="sr-only">
                <span class="check-box"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>
                <span class="min-w-0 truncate"><?= e($pc['name']) ?></span>
                <span class="ml-auto flex-shrink-0 text-xs font-semibold text-secondary dark:text-darkSecondary"><?= e(tl((float)$pc['price'])) ?> <?= e($s['currency']) ?></span>
              </label>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <p class="text-sm text-secondary dark:text-darkSecondary">Önerilebilecek başka ürün yok. Önce başka ürünler ekleyin.</p>
          <?php endif; ?>
        </div>

        <!-- Kaydet -->
        <div class="glass-card rounded-app p-4 flex items-center gap-3">
          <button type="submit" class="lift btn-primary flex-1 h-11 rounded-app text-white font-semibold text-sm inline-flex items-center justify-center gap-2">
            <i data-lucide="save" class="w-4 h-4"></i> <?= $isEdit ? 'Kaydet' : 'Ekle' ?>
          </button>
          <a href="/panel/products" class="btn-ghost h-11 px-4 rounded-app font-semibold text-sm inline-flex items-center justify-center">Vazgeç</a>
        </div>
      </div>
    </div>
  </div>
</form>

<script>
  // Mevcut ürün seçenekleri (normalize edilmiş) — editör açılışta bundan kurulur
  var OPT_INIT = <?= json_encode(product_options_parse($item['options'] ?? ''), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
  var OPT_MAX_GROUPS = <?= (int)PRODUCT_OPT_MAX_GROUPS ?>;
  var OPT_MAX_ITEMS = <?= (int)PRODUCT_OPT_MAX_ITEMS ?>;
  document.addEventListener('DOMContentLoaded', function () {
    var drop = document.getElementById('imgDrop');
    var input = document.getElementById('imgInput');
    var prev = document.getElementById('imgPrev');
    var hint = document.getElementById('imgHint');

    function show(file) {
      if (!file || !file.type || file.type.indexOf('image/') !== 0) return;
      var r = new FileReader();
      r.onload = function (e) {
        prev.src = e.target.result;
        prev.classList.remove('hidden');
        hint.textContent = 'Görseli değiştirmek için tıklayın veya sürükleyip bırakın';
      };
      r.readAsDataURL(file);
    }

    // Elle dosya seçildiğinde otomatik-görsel seçimini iptal et (yükleme önceliklidir)
    var autoImage = document.getElementById('autoImage');
    input.addEventListener('change', function () { if (autoImage) autoImage.value = ''; show(input.files[0]); });

    // --- Otomatik görsel bul (internet → yoksa AI) ---
    var autoBtn = document.getElementById('autoImgBtn');
    if (autoBtn) {
      var autoText = document.getElementById('autoImgText');
      var autoMsg = document.getElementById('autoImgMsg');
      function autoMsgShow(txt, kind) {
        if (!autoMsg) return;
        autoMsg.textContent = txt;
        autoMsg.className = 'text-xs mt-2 ' + (kind === 'err' ? 'text-danger' : (kind === 'ok' ? 'text-success' : 'text-secondary dark:text-darkSecondary'));
        autoMsg.classList.remove('hidden');
      }
      autoBtn.addEventListener('click', function () {
        var name = (document.getElementById('f_name').value || '').trim();
        if (!name) { autoMsgShow('Önce yukarıya ürün adını yazın.', 'err'); return; }
        autoBtn.disabled = true;
        autoBtn.classList.add('opacity-60', 'pointer-events-none');
        if (autoText) autoText.textContent = 'Aranıyor…';
        autoMsgShow('Uygun görsel aranıyor, bu 10–30 saniye sürebilir…', 'info');
        fetch('/panel/urun-gorsel-bul', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-CSRF': (document.querySelector('meta[name="csrf"]') || {}).content || '' },
          body: JSON.stringify({ name: name })
        })
          .then(function (r) { return r.json(); })
          .then(function (j) {
            if (j && j.ok) {
              prev.src = j.url + '?t=' + Date.now();
              prev.classList.remove('hidden');
              hint.textContent = 'Görsel bulundu — beğenmezseniz elle yükleyebilirsiniz';
              if (autoImage) autoImage.value = j.file;
              if (input) input.value = '';
              autoMsgShow(j.source === 'ai' ? 'Yapay zekâ ile üretildi. Kaydetmeyi unutmayın.' : 'İnternetten bulundu (telifsiz). Kaydetmeyi unutmayın.', 'ok');
            } else {
              autoMsgShow((j && j.error) ? j.error : 'Görsel bulunamadı.', 'err');
            }
          })
          .catch(function () { autoMsgShow('Bağlantı hatası. Tekrar deneyin.', 'err'); })
          .finally(function () {
            autoBtn.disabled = false;
            autoBtn.classList.remove('opacity-60', 'pointer-events-none');
            if (autoText) autoText.textContent = 'Otomatik görsel bul';
            if (window.lucide) lucide.createIcons();
          });
      });
    }

    ['dragover', 'dragenter'].forEach(function (ev) {
      drop.addEventListener(ev, function (e) {
        e.preventDefault();
        drop.classList.add('border-primary', 'bg-primary/5');
      });
    });
    ['dragleave', 'drop'].forEach(function (ev) {
      drop.addEventListener(ev, function (e) {
        e.preventDefault();
        drop.classList.remove('border-primary', 'bg-primary/5');
      });
    });
    drop.addEventListener('drop', function (e) {
      if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length) {
        input.files = e.dataTransfer.files;
        show(input.files[0]);
      }
    });

    // --- "Yanında iyi gider": en fazla 3 seçim ---
    var pairList = document.getElementById('pairList');
    if (pairList) pairList.addEventListener('change', function (e) {
      var checked = pairList.querySelectorAll('input[name="pair_ids[]"]:checked');
      if (checked.length > 3 && e.target.checked) e.target.checked = false;
    });

    // --- Seçenekler: dinamik grup editörü ---
    // Veri yalnız submit anında tek hidden inputa (options_json) serileştirilir.
    (function () {
      var wrap = document.getElementById('optGroups');
      var addGroupBtn = document.getElementById('optAddGroup');
      var hidden = document.getElementById('optionsJson');
      if (!wrap || !addGroupBtn || !hidden) return;

      function el(tag, cls, html) {
        var n = document.createElement(tag);
        if (cls) n.className = cls;
        if (html !== undefined) n.innerHTML = html;
        return n;
      }
      function refreshIcons() { if (window.lucide) lucide.createIcons(); }
      function syncAddGroup() {
        addGroupBtn.style.display = wrap.children.length >= OPT_MAX_GROUPS ? 'none' : '';
      }

      // Seçenek satırı: ad + fiyat farkı + sil
      function addItemRow(box, item) {
        var list = box.querySelector('[data-opt-items]');
        if (list.children.length >= OPT_MAX_ITEMS) return;
        var row = el('div', 'flex items-center gap-2');
        row.setAttribute('data-opt-item', '');
        var name = el('input', 'zinput flex-1 min-w-0');
        name.type = 'text'; name.maxLength = 40; name.placeholder = 'Seçenek adı (örn. Kaşar)';
        name.value = (item && item.name) || '';
        var diff = el('input', 'zinput flex-shrink-0');
        diff.type = 'number'; diff.step = '0.01'; diff.inputMode = 'decimal';
        diff.placeholder = '0'; diff.title = 'Fiyat farkı (₺)'; diff.style.width = '96px';
        diff.setAttribute('data-opt-diff', '');
        diff.value = item && +item.diff !== 0 ? item.diff : (item ? item.diff : '');
        var del = el('button', 'btn-ghost w-9 h-9 rounded-xl grid place-items-center text-secondary dark:text-darkSecondary hover:text-danger flex-shrink-0',
          '<i data-lucide="x" class="w-3.5 h-3.5"></i>');
        del.type = 'button'; del.title = 'Seçeneği sil';
        del.addEventListener('click', function () { row.remove(); });
        row.appendChild(name); row.appendChild(diff); row.appendChild(del);
        list.appendChild(row);
      }

      // Grup kutusu: ad + tür segmenti (Tek seçim / Çoklu) + sil + seçenek satırları
      function addGroupBox(group) {
        if (wrap.children.length >= OPT_MAX_GROUPS) return null;
        var box = el('div', 'rounded-app border border-primary/15 p-3 grid gap-2');
        box.setAttribute('data-opt-group', '');
        box.dataset.type = group && group.type === 'multi' ? 'multi' : 'single';

        var head = el('div', 'flex items-center gap-2');
        var gname = el('input', 'zinput flex-1 min-w-0');
        gname.type = 'text'; gname.maxLength = 40; gname.placeholder = 'Grup adı (örn. Porsiyon)';
        gname.setAttribute('data-opt-gname', '');
        gname.value = (group && group.group) || '';
        var seg = el('div', 'glass-solid rounded-full h-9 px-1 inline-flex items-center gap-0.5 flex-shrink-0');
        seg.innerHTML = '<button type="button" data-type="single" class="opt-seg">Tek seçim</button>'
          + '<button type="button" data-type="multi" class="opt-seg">Çoklu</button>';
        function paintSeg() {
          seg.querySelectorAll('.opt-seg').forEach(function (b) {
            b.classList.toggle('active', b.dataset.type === box.dataset.type);
          });
        }
        seg.addEventListener('click', function (e) {
          var b = e.target.closest('.opt-seg');
          if (!b) return;
          box.dataset.type = b.dataset.type;
          paintSeg();
        });
        var gdel = el('button', 'btn-ghost w-9 h-9 rounded-xl grid place-items-center text-secondary dark:text-darkSecondary hover:text-danger flex-shrink-0',
          '<i data-lucide="trash-2" class="w-4 h-4"></i>');
        gdel.type = 'button'; gdel.title = 'Grubu sil';
        gdel.addEventListener('click', function () { box.remove(); syncAddGroup(); });
        head.appendChild(gname); head.appendChild(seg); head.appendChild(gdel);

        var list = el('div', 'grid gap-2');
        list.setAttribute('data-opt-items', '');
        var addItem = el('button', 'btn-ghost h-8 px-2.5 rounded-app font-semibold text-xs inline-flex items-center gap-1.5 justify-self-start',
          '<i data-lucide="plus" class="w-3 h-3"></i> Seçenek Ekle');
        addItem.type = 'button';
        addItem.addEventListener('click', function () { addItemRow(box); refreshIcons(); });

        box.appendChild(head); box.appendChild(list); box.appendChild(addItem);
        wrap.appendChild(box);
        paintSeg();
        ((group && group.items) || []).forEach(function (it) { addItemRow(box, it); });
        syncAddGroup();
        return box;
      }

      addGroupBtn.addEventListener('click', function () {
        var box = addGroupBox(null);
        if (box) { addItemRow(box); refreshIcons(); box.querySelector('[data-opt-gname]').focus(); }
      });

      // Açılışta mevcut JSON'dan kur (boşsa hiç grup yok)
      (OPT_INIT || []).forEach(addGroupBox);
      refreshIcons();

      // Submit'te DOM → JSON (boş adlı grup/seçenek atlanır)
      hidden.form.addEventListener('submit', function () {
        var out = [];
        wrap.querySelectorAll('[data-opt-group]').forEach(function (box) {
          var gname = (box.querySelector('[data-opt-gname]').value || '').trim();
          if (!gname) return;
          var items = [];
          box.querySelectorAll('[data-opt-item]').forEach(function (row) {
            var n = (row.querySelector('input[type="text"]').value || '').trim();
            if (!n) return;
            var d = parseFloat(String(row.querySelector('[data-opt-diff]').value || '0').replace(',', '.'));
            items.push({ name: n, diff: isFinite(d) ? d : 0 });
          });
          if (items.length) out.push({ group: gname, type: box.dataset.type === 'multi' ? 'multi' : 'single', items: items });
        });
        hidden.value = out.length ? JSON.stringify(out) : '';
      });
    })();

    // --- AI ile besin değeri / alerjen doldurma ---
    var aiBtn = document.getElementById('aiFillBtn');
    var aiText = document.getElementById('aiFillText');
    var aiErr = document.getElementById('aiFillError');
    var aiNote = document.getElementById('aiFillNote');

    function aiError(msg) {
      aiErr.textContent = msg;
      aiErr.classList.remove('hidden');
    }
    // Yalnız BOŞ alanı doldur; dolu alanın üzerine yazma
    function fillIfEmpty(id, value) {
      var el = document.getElementById(id);
      if (!el || value === undefined || value === null || value === '' || value === 0) return;
      if (el.value.trim() === '') el.value = value;
    }

    if (aiBtn) aiBtn.addEventListener('click', function () {
      var name = (document.getElementById('f_name').value || '').trim();
      aiErr.classList.add('hidden');
      if (!name) { aiError('Önce yukarıya ürün adını yazın.'); return; }
      aiBtn.disabled = true;
      aiBtn.classList.add('opacity-60', 'pointer-events-none');
      aiText.textContent = 'AI düşünüyor…';
      fetch('/panel/ai-besin', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF': (document.querySelector('meta[name="csrf"]') || {}).content || '' },
        body: JSON.stringify({ name: name, description: (document.getElementById('f_desc').value || '').trim() })
      })
        .then(function (r) { return r.json(); })
        .then(function (j) {
          if (!j.ok) { aiError(j.error || 'AI şu anda yanıt veremedi, lütfen tekrar deneyin.'); return; }
          fillIfEmpty('f_cal', j.calories);
          fillIfEmpty('f_protein', j.protein);
          fillIfEmpty('f_carbs', j.carbs);
          fillIfEmpty('f_fat', j.fat);
          fillIfEmpty('f_ing', j.ingredients);
          fillIfEmpty('f_desc', j.description);
          (j.allergens || []).forEach(function (a) {
            var cb = document.querySelector('input[name="allergens[]"][value="' + a + '"]');
            if (cb) cb.checked = true;
          });
          aiNote.classList.remove('hidden');
        })
        .catch(function () { aiError('AI şu anda yanıt veremedi, lütfen tekrar deneyin.'); })
        .finally(function () {
          aiBtn.disabled = false;
          aiBtn.classList.remove('opacity-60', 'pointer-events-none');
          aiText.textContent = 'AI ile doldur';
        });
    });
  });
</script>

<script>
  // AI ile Otomatik Çevir — Türkçe alanları diğer dillere anlık çevirir, çeviri alanlarını doldurur
  (function () {
    var btn = document.getElementById('autoTrBtn'), txt = document.getElementById('autoTrText'), msg = document.getElementById('autoTrMsg');
    if (!btn) return;
    function showMsg(m, ok) { if (!msg) return; msg.textContent = m; msg.className = 'text-xs mb-3 ' + (ok ? 'text-green-600' : 'text-danger'); }
    function setVal(name, val) { if (!val) return; var el = document.querySelector('[name="' + name + '"]'); if (el) el.value = val; }
    btn.addEventListener('click', function () {
      var name = (document.getElementById('f_name') || {}).value || '';
      if (!name.trim()) { showMsg('Önce Türkçe ürün adını girin.', false); return; }
      var desc = (document.getElementById('f_desc') || {}).value || '';
      var ing  = (document.getElementById('f_ing') || {}).value || '';
      btn.disabled = true; var orig = txt.textContent; txt.textContent = 'Çevriliyor…'; showMsg('', true); msg.classList.remove('hidden');
      var body = new URLSearchParams(); body.set('name', name); body.set('description', desc); body.set('ingredients', ing);
      fetch('/panel/ai-cevir', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-CSRF': (document.querySelector('meta[name="csrf"]') || {}).content || '' },
        body: body.toString()
      }).then(function (r) { return r.json(); }).then(function (j) {
        if (!j || !j.ok) { showMsg((j && j.error) || 'Çeviri başarısız.', false); return; }
        var n = 0;
        Object.keys(j.tr || {}).forEach(function (lng) {
          var t = j.tr[lng] || {};
          setVal('tr_name_' + lng, t.name); setVal('tr_desc_' + lng, t.description); setVal('tr_ing_' + lng, t.ingredients);
          n++;
        });
        showMsg('✓ ' + n + ' dile çevrildi. Kontrol edip Kaydet\'e basın.', true);
      }).catch(function () { showMsg('Bağlantı hatası, tekrar deneyin.', false); })
        .finally(function () { btn.disabled = false; txt.textContent = orig; });
    });
  })();
</script>

<?php require VIEW_DIR . '/panel/_foot.php'; ?>
