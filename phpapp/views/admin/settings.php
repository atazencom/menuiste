<?php $pageTitle = 'Ayarlar'; $pageSub = 'Hesap'; require VIEW_DIR . '/panel/_head.php'; ?>
<style>
  .tpl-opt{display:flex;flex-direction:column;align-items:center;gap:2px;text-align:center;padding:12px 8px;border:1.5px solid rgba(194,65,12,.18);border-radius:14px;cursor:pointer;background:rgba(255,255,255,.5);transition:border-color .15s,background .15s,box-shadow .15s}
  .tpl-opt svg{color:#9a8478;margin-bottom:2px}
  .tpl-opt b{font-size:13px;color:#1c1917}
  .tpl-opt span{font-size:10.5px;color:#78716c;line-height:1.2}
  .tpl-opt.on{border-color:#c2410c;background:rgba(194,65,12,.06);box-shadow:0 0 0 3px rgba(194,65,12,.1)}
  .tpl-opt.on svg,.tpl-opt.on b{color:#c2410c}
  html.dark .tpl-opt{background:rgba(255,255,255,.04);border-color:rgba(255,255,255,.1)}
  html.dark .tpl-opt b{color:#fff}
  html.dark .tpl-opt.on{border-color:#c2410c;background:rgba(194,65,12,.14)}
</style>

<!-- Başlık -->
<div class="mb-6">
  <h1 class="text-2xl font-bold text-app-dark dark:text-white">Ayarlar</h1>
  <p class="text-secondary dark:text-darkSecondary text-sm">İşletme bilgilerinizi ve menü deneyiminizi yönetin.</p>
</div>

<?php if ($saved): ?>
<div class="mb-5 px-4 py-3 rounded-xl bg-success/10 text-success text-sm flex items-center gap-2 animate-slide-up"><i data-lucide="check-circle" class="w-4 h-4 flex-shrink-0"></i> Ayarlarınız kaydedildi.</div>
<?php endif; ?>

<form method="post" action="/panel/settings" enctype="multipart/form-data" class="space-y-4 max-w-3xl"><?= csrf_field() ?>

  <!-- İşletme Bilgileri -->
  <div class="glass-solid rounded-app p-5 sm:p-6">
    <h2 class="font-bold text-app-dark dark:text-white mb-1 flex items-center gap-2"><i data-lucide="store" class="w-4 h-4 text-primary"></i> İşletme Bilgileri</h2>
    <p class="text-xs text-secondary dark:text-darkSecondary mb-5">Bu bilgiler menünüzün üst kısmında müşterilerinize gösterilir.</p>

    <!-- Logo -->
    <div class="flex items-center gap-4 mb-5">
      <?php if ($s['logo']): ?>
        <img id="set-logo-preview" src="<?= e($s['logo']) ?>" alt="<?= e($s['restaurant_name']) ?>" class="w-14 h-14 rounded-2xl flex-shrink-0" style="object-fit:cover">
      <?php else: ?>
        <img id="set-logo-preview" src="" alt="" class="w-14 h-14 rounded-2xl flex-shrink-0 hidden" style="object-fit:cover">
        <span id="set-logo-fallback" class="w-14 h-14 rounded-2xl btn-primary grid place-items-center text-white font-bold text-xl flex-shrink-0"><?= e(mb_strtoupper(mb_substr($s['restaurant_name'] ?: 'M', 0, 1), 'UTF-8')) ?></span>
      <?php endif; ?>
      <div class="min-w-0">
        <label for="set-logo" class="btn-ghost h-10 px-4 rounded-xl inline-flex items-center gap-2 text-sm font-semibold cursor-pointer"><i data-lucide="image-up" class="w-4 h-4"></i> Logo Yükle</label>
        <input id="set-logo" type="file" name="logo" accept="image/*" class="sr-only">
        <p id="set-logo-name" class="text-[11px] text-secondary dark:text-darkSecondary mt-1 truncate">PNG/JPG, kare önerilir.</p>
      </div>
    </div>

    <div class="grid sm:grid-cols-2 gap-3">
      <div><label class="zlbl" for="set-name">İşletme Adı *</label><input class="zinput" id="set-name" name="restaurant_name" type="text" required value="<?= e($s['restaurant_name']) ?>" placeholder="Lezzet Durağı"></div>
      <div><label class="zlbl" for="set-tagline">Slogan</label><input class="zinput" id="set-tagline" name="tagline" type="text" value="<?= e($s['tagline']) ?>" placeholder="1990'dan beri aynı lezzet"></div>
      <div><label class="zlbl" for="set-currency">Para Birimi</label><input class="zinput" id="set-currency" name="currency" type="text" value="<?= e($s['currency']) ?>" placeholder="₺"></div>
      <div><label class="zlbl" for="set-phone">Telefon</label><input class="zinput" id="set-phone" name="phone" type="text" value="<?= e($s['phone']) ?>" placeholder="0 (5xx) xxx xx xx"></div>
      <div class="sm:col-span-2"><label class="zlbl" for="set-address">Adres</label><input class="zinput" id="set-address" name="address" type="text" value="<?= e($s['address']) ?>" placeholder="Mahalle, cadde, no…"></div>
      <div><label class="zlbl" for="set-instagram">Instagram</label>
        <div class="relative">
          <span class="absolute left-3 top-1/2 text-secondary dark:text-darkSecondary text-sm" style="transform:translateY(-50%)">@</span>
          <input class="zinput" id="set-instagram" name="instagram" type="text" value="<?= e($s['instagram']) ?>" placeholder="kullaniciadi" style="padding-left:30px">
        </div>
      </div>
      <div><label class="zlbl" for="set-wifi">Wi-Fi Şifresi</label><input class="zinput" id="set-wifi" name="wifi" type="text" value="<?= e($s['wifi']) ?>" placeholder="Müşterilerinizle paylaşılır"></div>
    </div>
  </div>

  <!-- İşletme Profili -->
  <?php $wh = working_hours_parse($rest['working_hours'] ?? null); ?>
  <div class="glass-solid rounded-app p-5 sm:p-6">
    <h2 class="font-bold text-app-dark dark:text-white mb-1 flex items-center gap-2"><i data-lucide="badge-info" class="w-4 h-4 text-primary"></i> İşletme Profili</h2>
    <p class="text-xs text-secondary dark:text-darkSecondary mb-5">Hikâyeniz, çalışma saatleriniz ve iletişim bilgileriniz menü sayfanızda müşterilerinize gösterilir.</p>

    <div class="space-y-4">
      <div>
        <label class="zlbl" for="set-about">Hakkımızda</label>
        <textarea class="zinput" id="set-about" name="about" rows="4" maxlength="2000" placeholder="İşletmenizin hikâyesini, uzmanlığınızı ve müşterilerinize sunduğunuz deneyimi kısaca anlatın."><?= e($rest['about'] ?? '') ?></textarea>
        <p class="text-[11px] text-secondary dark:text-darkSecondary mt-1">Menü sayfanızdaki "Hakkımızda" bölümünde görünür; boş = gizli.</p>
      </div>

      <div>
        <div class="zlbl">Çalışma Saatleri</div>
        <div class="space-y-2">
          <?php foreach (wh_days() as $dKey => $dName): $open = $wh[$dKey]; $isClosed = $open === null; ?>
          <div class="wh-row flex items-center gap-2 sm:gap-3 flex-wrap" data-day="<?= e($dKey) ?>">
            <span class="text-sm font-medium text-app-dark dark:text-white" style="width:88px;flex-shrink:0"><?= e($dName) ?></span>
            <input class="zinput wh-time" type="time" name="wh_<?= e($dKey) ?>_from" value="<?= e($open[0] ?? '') ?>" style="width:120px" <?= $isClosed ? 'disabled' : '' ?>>
            <span class="text-secondary dark:text-darkSecondary text-sm">–</span>
            <input class="zinput wh-time" type="time" name="wh_<?= e($dKey) ?>_to" value="<?= e($open[1] ?? '') ?>" style="width:120px" <?= $isClosed ? 'disabled' : '' ?>>
            <label class="flex items-center gap-2 cursor-pointer text-sm text-app-dark dark:text-white ml-auto sm:ml-2">
              <input type="checkbox" name="wh_<?= e($dKey) ?>_closed" class="wh-closed sr-only" <?= $isClosed ? 'checked' : '' ?>>
              <span class="check-box"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>
              Kapalı
            </label>
          </div>
          <?php endforeach; ?>
        </div>
        <p class="text-[11px] text-secondary dark:text-darkSecondary mt-1.5">"Kapalı" işaretli günler menüde kapalı olarak gösterilir.</p>
      </div>

      <div class="grid sm:grid-cols-2 gap-3">
        <div><label class="zlbl" for="set-iban">IBAN</label><input class="zinput" id="set-iban" name="iban" type="text" maxlength="40" value="<?= e($rest['iban'] ?? '') ?>" placeholder="TR__ ____ ____ ____ ____ ____ __"></div>
        <div><label class="zlbl" for="set-iban-name">Hesap Sahibi</label><input class="zinput" id="set-iban-name" name="iban_name" type="text" maxlength="120" value="<?= e($rest['iban_name'] ?? '') ?>" placeholder="Ad Soyad / Ünvan"></div>
        <div class="sm:col-span-2"><label class="zlbl" for="set-whatsapp">WhatsApp</label><input class="zinput" id="set-whatsapp" name="whatsapp" type="text" maxlength="30" value="<?= e($rest['whatsapp'] ?? '') ?>" placeholder="Boşsa telefon numarası kullanılır"></div>
      </div>
    </div>
  </div>

  <!-- Menü Deneyimi -->
  <div class="glass-solid rounded-app p-5 sm:p-6">
    <h2 class="font-bold text-app-dark dark:text-white mb-1 flex items-center gap-2"><i data-lucide="sparkles" class="w-4 h-4 text-primary"></i> Menü Deneyimi</h2>
    <p class="text-xs text-secondary dark:text-darkSecondary mb-5">Müşterilerinizin gördüğü menünün dilini ve görünümünü belirleyin.</p>

    <div class="space-y-4">
      <div>
        <label class="zlbl" for="set-welcome">Karşılama Mesajı</label>
        <textarea class="zinput" id="set-welcome" name="welcome_message" rows="3" placeholder="Menü açılışında gösterilecek kısa mesaj"><?= e($rest['welcome_message']) ?></textarea>
      </div>

      <div>
        <label class="zlbl" for="duyuru">Duyuru Bandı</label>
        <input class="zinput" id="duyuru" name="announcement" type="text" maxlength="200" value="<?= e($rest['announcement'] ?? '') ?>" placeholder="Örn. Hafta içi 12:00-15:00 çorba + ana yemek menüsü 199 ₺">
        <p class="text-[11px] text-secondary dark:text-darkSecondary mt-1">Menü üstünde kayan/sabit duyuru; boş = gizli.</p>
      </div>

      <div>
        <label class="zlbl" for="set-google-review">Google yorum bağlantısı</label>
        <input class="zinput" id="set-google-review" name="google_review_url" type="url" value="<?= e($rest['google_review_url'] ?? '') ?>" placeholder="https://g.page/r/.../review">
        <p class="text-[11px] text-secondary dark:text-darkSecondary mt-1">4-5 yıldız veren müşteriler bu bağlantıya yönlendirilir.</p>
      </div>


      <div class="flex items-center gap-3">
        <input id="set-theme-color" name="theme_color" type="color" value="<?= e($rest['theme_color'] ?: '#14532d') ?>" class="cursor-pointer flex-shrink-0" style="width:56px;height:40px;padding:3px;border:1px solid rgba(194,65,12,.16);border-radius:12px;background:transparent" title="Tema rengini seçin">
        <div>
          <div class="zlbl m-0">Tema Rengi</div>
          <p class="text-[11px] text-secondary dark:text-darkSecondary">Menünüzün ana rengi.</p>
        </div>
      </div>

      <div>
        <div class="zlbl">Menü Dilleri</div>
        <?php $restLangs = restaurant_langs($rest); ?>
        <div class="flex flex-wrap gap-x-4 gap-y-2">
          <?php foreach (LANGS as $lng => $meta): ?>
          <label class="flex items-center gap-2 cursor-pointer text-sm text-app-dark dark:text-white">
            <input type="checkbox" name="languages[]" value="<?= e($lng) ?>" <?= in_array($lng, $restLangs, true) ? 'checked' : '' ?> class="sr-only">
            <span class="check-box"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>
            <?= e($meta[1] . ' ' . ($langNames[$lng] ?? $meta[0])) ?>
          </label>
          <?php endforeach; ?>
        </div>
      </div>

      <div>
        <div class="zlbl">Menü Tasarımı</div>
        <?php $mt = in_array($rest['menu_template'] ?? 'list', ['list', 'grid', 'showcase'], true) ? ($rest['menu_template'] ?? 'list') : 'list'; ?>
        <div class="grid grid-cols-3 gap-2" style="max-width:560px">
          <?php foreach ([
              ['list', 'Klasik', 'Sekmeli liste', 'M4 6h16M4 12h16M4 18h10'],
              ['grid', 'Izgara', 'Kategori kartları', 'M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z'],
              ['showcase', 'Vitrin', 'Büyük görseller', 'M4 4h16v9H4zM4 16h16v4H4z'],
          ] as [$val, $lbl, $desc, $ic]): ?>
          <label class="tpl-opt<?= $mt === $val ? ' on' : '' ?>">
            <input type="radio" name="menu_template" value="<?= $val ?>" <?= $mt === $val ? 'checked' : '' ?> class="sr-only" onchange="document.querySelectorAll('.tpl-opt').forEach(function(o){o.classList.remove('on')});this.closest('.tpl-opt').classList.add('on')">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="<?= $ic ?>"/></svg>
            <b><?= $lbl ?></b>
            <span><?= $desc ?></span>
          </label>
          <?php endforeach; ?>
        </div>
        <p class="text-[11px] text-secondary dark:text-darkSecondary mt-1.5">Menünüzün müşteriye görünen düzenini seçin. İstediğiniz zaman değiştirebilirsiniz.</p>
      </div>

      <div class="grid sm:grid-cols-2 gap-3 items-end">
        <div>
          <label class="zlbl" for="set-default-lang">Varsayılan Dil</label>
          <select class="zselect" id="set-default-lang" name="default_lang">
            <?php foreach (LANGS as $lng => $meta): ?>
            <option value="<?= e($lng) ?>" <?= $rest['default_lang'] === $lng ? 'selected' : '' ?>><?= e($meta[1] . ' ' . ($langNames[$lng] ?? $meta[0])) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <?php if (plan_is_pro($rest)): ?>
        <label class="flex items-center gap-3 cursor-pointer py-2">
          <span class="toggle"><input type="checkbox" name="ordering_enabled" <?= (int)$rest['ordering_enabled'] ? 'checked' : '' ?>><span class="slider"></span></span>
          <span>
            <span class="block text-sm font-semibold text-app-dark dark:text-white">Sipariş almayı aç</span>
            <span class="block text-[11px] text-secondary dark:text-darkSecondary">Müşteriler masadan sipariş verebilir.</span>
          </span>
        </label>
        <?php else: ?>
        <div class="flex items-center gap-2.5 py-2 px-3 rounded-app bg-primary/[.06]">
          <i data-lucide="lock" class="w-4 h-4 text-primary flex-shrink-0"></i>
          <span class="text-[11px] text-secondary dark:text-darkSecondary leading-snug">Masadan sipariş <b class="text-app-dark dark:text-white">Profesyonel</b> pakete özeldir. <a href="/iletisim" class="text-primary font-semibold hover:underline">Yükselt →</a></span>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Güvenlik -->
  <div class="glass-solid rounded-app p-5 sm:p-6">
    <h2 class="font-bold text-app-dark dark:text-white mb-1 flex items-center gap-2"><i data-lucide="shield" class="w-4 h-4 text-primary"></i> Güvenlik</h2>
    <p class="text-xs text-secondary dark:text-darkSecondary mb-5">Panel giriş şifrenizi buradan güncelleyebilirsiniz.</p>
    <div class="grid sm:grid-cols-2 gap-3">
      <div>
        <label class="zlbl" for="set-password">Yeni Şifre</label>
        <input class="zinput" id="set-password" name="new_password" type="password" autocomplete="new-password" placeholder="Değiştirmek istemiyorsanız boş bırakın">
      </div>
    </div>
  </div>

  <div class="flex items-center gap-3">
    <button type="submit" class="lift btn-primary h-11 px-6 rounded-app text-white font-semibold inline-flex items-center gap-2"><i data-lucide="save" class="w-4 h-4"></i> Kaydet</button>
    <span class="text-xs text-secondary dark:text-darkSecondary">Tüm bölümler birlikte kaydedilir.</span>
  </div>
</form>

<?php
  $subExp = trim((string)($rest['expires_at'] ?? ''));
  $subExpired = function_exists('subscription_expired') && subscription_expired($rest);
  $odemeFlash = $_GET['odeme'] ?? '';
?>
<?php
  $planPro   = function_exists('plan_is_pro') && plan_is_pro($rest);
  $planFiyat = $planPro ? '999 ₺' : '699 ₺';
  $payCode   = (string)($payCode ?? '');
  $ibanVar   = trim((string)($payIban ?? '')) !== '';
?>
<!-- Abonelik & Ödeme -->
<div id="abonelik" class="glass-solid rounded-app p-5 sm:p-6 mt-4">
  <h2 class="font-bold text-app-dark dark:text-white mb-1 flex items-center gap-2"><i data-lucide="credit-card" class="w-4 h-4 text-primary"></i> Abonelik &amp; Ödeme</h2>
  <p class="text-xs text-secondary dark:text-darkSecondary mb-4">Havale/EFT açıklamasına <b>referans kodunuzu</b> yazın, dekontu yükleyin — sistem kodu okur ve <b>ödemenizi otomatik onaylar</b>.</p>

  <?php if ($odemeFlash === 'auto'): ?>
  <div class="rounded-app p-3 mb-4 text-sm flex items-start gap-2" style="background:rgb(22 163 74 / .12);color:#15803d">
    <i data-lucide="badge-check" class="w-4 h-4 mt-0.5 flex-shrink-0"></i>
    <span><b>Ödemeniz otomatik onaylandı!</b> Dekonttaki referans kodu doğrulandı ve aboneliğiniz 30 gün uzatıldı. Teşekkürler.</span>
  </div>
  <?php elseif ($odemeFlash === 'review'): ?>
  <div class="rounded-app p-3 mb-4 text-sm flex items-start gap-2" style="background:rgb(245 165 75 / .12);color:#b45309">
    <i data-lucide="search-check" class="w-4 h-4 mt-0.5 flex-shrink-0"></i>
    <span>Dekontunuz alındı fakat referans kodu okunamadı; <b>manuel incelemeye</b> aldık. Açıklamaya kodu yazdığınızdan emin olun — onaylanınca haber vereceğiz.</span>
  </div>
  <?php elseif ($odemeFlash === 'ok'): ?>
  <div class="rounded-app p-3 mb-4 text-sm flex items-start gap-2" style="background:rgb(22 163 74 / .1);color:#15803d">
    <i data-lucide="check-circle" class="w-4 h-4 mt-0.5 flex-shrink-0"></i>
    <span>Ödeme bildiriminiz alındı. Ekibimiz kontrol edip onayladığında aboneliğiniz uzatılacak ve size bilgi verilecek.</span>
  </div>
  <?php elseif ($odemeFlash === 'zaten'): ?>
  <div class="rounded-app p-3 mb-4 text-sm flex items-start gap-2" style="background:rgb(245 165 75 / .12);color:#b45309">
    <i data-lucide="clock" class="w-4 h-4 mt-0.5 flex-shrink-0"></i>
    <span>Zaten inceleme bekleyen bir ödeme bildiriminiz var. Onaylanınca haberdar olacaksınız.</span>
  </div>
  <?php endif; ?>

  <div class="flex flex-wrap items-center gap-x-6 gap-y-2 mb-4 text-sm">
    <div class="flex items-center gap-2"><span class="text-secondary dark:text-darkSecondary">Paketiniz:</span><span class="font-semibold text-app-dark dark:text-white"><?= $planPro ? 'Profesyonel' : 'Standart' ?> · <?= e($planFiyat) ?>/ay</span></div>
    <?php if ($subExp !== ''): ?>
    <div class="flex items-center gap-2">
      <span class="text-secondary dark:text-darkSecondary">Abonelik bitişi:</span>
      <span class="font-semibold <?= $subExpired ? 'text-danger' : 'text-app-dark dark:text-white' ?>"><?= e($subExp) ?></span>
      <?php if ($subExpired): ?><span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-danger/10 text-danger">Süresi doldu</span><?php endif; ?>
    </div>
    <?php endif; ?>
  </div>

  <!-- Ödeme bilgileri + referans kodu -->
  <div class="rounded-app p-4 mb-4" style="background:rgb(194 65 12 / .05);border:1px solid rgb(194 65 12 / .12)">
    <div class="grid sm:grid-cols-2 gap-4">
      <div>
        <div class="text-[11px] font-bold uppercase tracking-wide text-secondary dark:text-darkSecondary mb-1.5">Havale / EFT bilgileri</div>
        <?php if ($ibanVar): ?>
        <div class="text-sm space-y-0.5">
          <?php if (!empty($payBank)): ?><div><span class="text-secondary dark:text-darkSecondary">Banka:</span> <b><?= e($payBank) ?></b></div><?php endif; ?>
          <?php if (!empty($payName)): ?><div><span class="text-secondary dark:text-darkSecondary">Ad:</span> <b><?= e($payName) ?></b></div><?php endif; ?>
          <div class="flex items-center gap-2 flex-wrap">
            <span class="font-mono font-semibold select-all" id="pay-iban-val"><?= e($payIban) ?></span>
            <button type="button" class="text-xs text-primary font-semibold inline-flex items-center gap-1" onclick="navigator.clipboard&&navigator.clipboard.writeText('<?= e(preg_replace('/\s+/', '', (string)$payIban)) ?>');this.querySelector('span').textContent='Kopyalandı'"><i data-lucide="copy" class="w-3 h-3"></i> <span>Kopyala</span></button>
          </div>
          <?php if (!empty($payNote)): ?><div class="text-xs text-secondary dark:text-darkSecondary mt-1"><?= e($payNote) ?></div><?php endif; ?>
        </div>
        <?php else: ?>
        <div class="text-sm text-secondary dark:text-darkSecondary">Ödeme bilgileri için bizimle iletişime geçin.</div>
        <?php endif; ?>
      </div>
      <div>
        <div class="text-[11px] font-bold uppercase tracking-wide text-secondary dark:text-darkSecondary mb-1.5">Açıklamaya yazın (referans kodu)</div>
        <div class="flex items-center gap-2">
          <code class="text-lg font-extrabold tracking-widest text-primary select-all" id="pay-code-val"><?= e($payCode) ?></code>
          <button type="button" class="text-xs text-primary font-semibold inline-flex items-center gap-1 border border-primary/20 rounded-lg px-2 py-1" onclick="navigator.clipboard&&navigator.clipboard.writeText('<?= e($payCode) ?>');this.querySelector('span').textContent='Kopyalandı'"><i data-lucide="copy" class="w-3 h-3"></i> <span>Kopyala</span></button>
        </div>
        <p class="text-xs text-secondary dark:text-darkSecondary mt-1.5">Bu kodu havale <b>açıklama/açıklama</b> alanına birebir yazın. Dekontu yükleyince otomatik eşleşir.</p>
      </div>
    </div>
  </div>

  <form method="post" action="/panel/odeme-bildir" enctype="multipart/form-data" class="grid sm:grid-cols-2 gap-3 items-end" id="odeme-form"><?= csrf_field() ?>
    <div class="sm:col-span-2">
      <label class="zlbl" for="odeme-receipt">Dekont (görsel: JPG / PNG)</label>
      <label for="odeme-receipt" class="flex items-center gap-3 rounded-app p-3 cursor-pointer border-2 border-dashed border-primary/25 hover:border-primary/50 transition" style="background:rgb(255 255 255 / .4)">
        <span class="w-10 h-10 rounded-xl bg-primary/10 grid place-items-center flex-shrink-0"><i data-lucide="receipt" class="w-5 h-5 text-primary"></i></span>
        <span class="text-sm">
          <span class="font-semibold text-app-dark dark:text-white" id="receipt-name">Dekont görselini seçin</span>
          <span class="block text-xs text-secondary dark:text-darkSecondary">Fotoğraf veya ekran görüntüsü · en fazla 8 MB</span>
        </span>
      </label>
      <input class="hidden" id="odeme-receipt" name="receipt" type="file" accept="image/jpeg,image/png,image/webp">
    </div>
    <div>
      <label class="zlbl" for="odeme-amount">Yatırdığınız tutar (isteğe bağlı)</label>
      <input class="zinput" id="odeme-amount" name="amount" type="text" maxlength="30" placeholder="Örn. <?= e($planFiyat) ?>">
    </div>
    <div>
      <label class="zlbl" for="odeme-note">Not (isteğe bağlı)</label>
      <input class="zinput" id="odeme-note" name="note" type="text" maxlength="300" placeholder="Ek açıklama…">
    </div>
    <div class="sm:col-span-2">
      <button type="submit" class="lift btn-primary h-11 px-5 rounded-app text-white font-semibold inline-flex items-center gap-2" id="odeme-submit"><i data-lucide="send-horizontal" class="w-4 h-4"></i> Dekontu yükle ve doğrula</button>
      <span class="text-xs text-secondary dark:text-darkSecondary ml-2">Dekont eklemezseniz bildirim manuel incelenir.</span>
    </div>
  </form>
  <script>
  (function(){
    var inp=document.getElementById('odeme-receipt'), nm=document.getElementById('receipt-name'),
        f=document.getElementById('odeme-form'), btn=document.getElementById('odeme-submit');
    if(inp) inp.addEventListener('change',function(){ if(inp.files&&inp.files[0]) nm.textContent=inp.files[0].name; });
    if(f) f.addEventListener('submit',function(){ if(inp&&inp.files&&inp.files[0]){ btn.disabled=true; btn.innerHTML='Dekont okunuyor…'; } });
  })();
  </script>
</div>

<?php $extraFoot = <<<'HTML'
<script>
document.addEventListener('DOMContentLoaded', function () {
  var input = document.getElementById('set-logo');
  if (!input) return;
  input.addEventListener('change', function () {
    var f = input.files && input.files[0];
    if (!f) return;
    var nameEl = document.getElementById('set-logo-name');
    if (nameEl) nameEl.textContent = f.name;
    var img = document.getElementById('set-logo-preview');
    var fb = document.getElementById('set-logo-fallback');
    var r = new FileReader();
    r.onload = function () {
      if (img) { img.src = r.result; img.classList.remove('hidden'); }
      if (fb) fb.classList.add('hidden');
    };
    r.readAsDataURL(f);
  });
});
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.wh-row').forEach(function (row) {
    var cb = row.querySelector('.wh-closed');
    var times = row.querySelectorAll('.wh-time');
    if (!cb) return;
    var sync = function () {
      times.forEach(function (t) {
        t.disabled = cb.checked;
        t.style.opacity = cb.checked ? '.45' : '';
      });
    };
    cb.addEventListener('change', sync);
    sync();
  });
});
</script>
HTML;
require VIEW_DIR . '/panel/_foot.php'; ?>
