<?php /* İletişim & Başvuru — $lang, $t, $L, $nav, $demoUrl, $isEn scope'ta */
$talep = $_GET['talep'] ?? '';
?>
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
<section class="sec" style="padding-bottom:24px">
  <div class="wrap" style="max-width:760px">
    <span class="kicker-line two"><?= $L('İletişim & Başvuru', 'Contact & Sign Up') ?></span>
    <h1 class="h1" style="margin-top:14px"><?= $L('İşletmenizi <span class="d">dijital menüye</span> taşıyalım', 'Let\'s bring your business to a <span class="d">digital menu</span>') ?></h1>
    <p class="lead" style="margin-top:16px"><?= $L('Formu doldurun; ekibimiz aynı gün içinde sizinle iletişime geçsin. Başvuru ücretsizdir ve herhangi bir yükümlülük doğurmaz.', 'Fill in the form and our team will reach out the same day. Applying is free and creates no obligation.') ?></p>
  </div>
</section>

<section class="sec" style="padding-top:8px">
  <div class="wrap">
    <div class="ct-grid">
      <!-- SOL: İLETİŞİM BİLGİSİ -->
      <div>
        <h2 style="font-size:22px;font-weight:800;letter-spacing:-.02em;color:#2b2a30" class="ct-h2"><?= $L('Bize ulaşın', 'Reach us') ?></h2>
        <a href="mailto:info@menuiste.com.tr" class="ct-info">
          <span class="ct-ic"><i data-lucide="mail" style="width:19px;height:19px"></i></span>
          <span>
            <b><?= $L('E-posta', 'Email') ?></b>
            <span>info@menuiste.com.tr</span>
          </span>
        </a>
        <a href="<?= $demoUrl ?>" class="ct-info">
          <span class="ct-ic"><i data-lucide="scan-line" style="width:19px;height:19px"></i></span>
          <span>
            <b><?= $L('Canlı demo', 'Live demo') ?></b>
            <span><?= $L('Örnek restoranı inceleyin', 'Explore the sample restaurant') ?></span>
          </span>
        </a>

        <h3 style="font-size:16px;font-weight:700;margin:28px 0 12px;color:#2b2a30" class="ct-h2"><?= $L('Neden başvurmalısınız?', 'Why apply?') ?></h3>
        <div style="display:flex;flex-direction:column;gap:12px">
          <?php foreach ([
            [$L('Aynı gün dönüş', 'Same-day response'), $L('Başvurunuzu aldığımız gün sizinle iletişime geçeriz.', 'We contact you the same day we receive your request.')],
            [$L('Kurulum desteği', 'Setup support'), $L('Menü aktarımı ve masa kartlarında ekibimiz yanınızda.', 'Our team helps with menu import and table cards.')],
            [$L('Ücretsiz deneme', 'Free trial'), $L('Önce görün: karar vermeden demo üzerinde deneyin.', 'See it first: try it on the demo before deciding.')],
          ] as [$h, $p]): ?>
          <div class="trust-item" style="align-items:flex-start;font-size:15px">
            <span class="check"><i data-lucide="check"></i></span>
            <span><b style="color:#2b2a30" class="ct-strong"><?= e($h) ?></b> — <?= e($p) ?></span>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- SAĞ: KAYIT TALEP FORMU -->
      <div class="ct-card" id="kayit">
        <?php if ($talep === 'ok'): ?>
          <div class="ct-alert ok"><i data-lucide="check-circle" style="width:17px;height:17px"></i> <?= $L('Talebiniz alındı. En kısa sürede sizinle iletişime geçeceğiz.', 'Your request has been received. We will get in touch shortly.') ?></div>
        <?php elseif ($talep === 'robot'): ?>
          <div class="ct-alert err"><i data-lucide="alert-circle" style="width:17px;height:17px"></i> <?= $L('Robot doğrulaması tamamlanamadı. Lütfen kutucuğu işaretleyip tekrar deneyin.', 'Bot verification failed. Please tick the box and try again.') ?></div>
        <?php elseif ($talep === 'eksik'): ?>
          <div class="ct-alert err"><i data-lucide="alert-circle" style="width:17px;height:17px"></i> <?= $L('Lütfen ad, restoran adı ve telefon alanlarını doldurun.', 'Please fill in the name, restaurant name and phone fields.') ?></div>
        <?php endif; ?>
        <h2 style="font-size:20px;font-weight:800;letter-spacing:-.02em;color:#2b2a30;margin-bottom:18px" class="ct-h2"><?= $L('Kayıt talep formu', 'Sign-up request form') ?></h2>
        <form method="post" action="/kayit-talebi" class="ct-form">
          <input type="hidden" name="from" value="<?= $isEn ? '/en/contact' : '/iletisim' ?>">
          <input type="text" name="website" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px" aria-hidden="true">
          <div class="ct-field">
            <label for="ktName"><?= $L('Ad Soyad', 'Full name') ?> <span class="req">*</span></label>
            <input type="text" name="name" id="ktName" required autocomplete="name">
          </div>
          <div class="ct-field">
            <label for="ktRest"><?= $L('Restoran adı', 'Restaurant name') ?> <span class="req">*</span></label>
            <input type="text" name="restaurant_name" id="ktRest" required>
          </div>
          <div class="ct-field">
            <label for="ktPhone"><?= $L('Telefon', 'Phone') ?> <span class="req">*</span></label>
            <input type="tel" name="phone" id="ktPhone" required autocomplete="tel">
          </div>
          <div class="ct-field">
            <label for="ktMail"><?= $L('E-posta', 'Email') ?></label>
            <input type="email" name="email" id="ktMail" autocomplete="email">
          </div>
          <div class="ct-field ct-full">
            <label><?= $L('Paket tercihi', 'Plan preference') ?></label>
            <div class="ct-pakets">
              <?php foreach ([['standart', $L('Standart', 'Standard'), '699'], ['profesyonel', $L('Profesyonel', 'Professional'), '999']] as [$pv, $pl, $pf]): ?>
              <label class="ct-paket">
                <input type="radio" name="package" value="<?= $pv ?>" <?= $pv === 'profesyonel' ? 'checked' : '' ?>>
                <span class="ct-pname"><?= e($pl) ?></span>
                <span class="ct-pprice"><?= $pf ?> ₺/<?= $L('ay', 'mo') ?></span>
              </label>
              <?php endforeach; ?>
            </div>
          </div>
          <div class="ct-field ct-full">
            <label for="ktMsg"><?= $L('Eklemek istedikleriniz', 'Anything to add') ?></label>
            <textarea name="message" id="ktMsg" rows="3"></textarea>
          </div>
          <label class="ct-kvkk ct-full">
            <input type="checkbox" name="kvkk_onay" value="1" required>
            <span><?= $L('Kişisel verilerimin işlenmesine ilişkin', 'I have read and accept the') ?> <a href="/kvkk" target="_blank"><?= $L('KVKK Aydınlatma Metni', 'Privacy (KVKK) Notice') ?></a><?= $L('\'ni okudum, kabul ediyorum.', '.') ?></span>
          </label>
          <div class="cf-turnstile" data-sitekey="<?= TURNSTILE_SITE_KEY ?>" data-theme="auto" style="margin:4px 0"></div>
          <button type="submit" class="lift btn-primary ct-submit ct-full"><?= $L('Kayıt Talebi Gönder', 'Send Request') ?> <i data-lucide="send" style="width:16px;height:16px"></i></button>
        </form>
      </div>
    </div>
  </div>
</section>

<style>
  .ct-grid{display:grid;grid-template-columns:.9fr 1.1fr;gap:36px;align-items:start}
  html.dark .ct-h2,html.dark .ct-strong{color:#fff!important}
  .ct-info{display:flex;align-items:center;gap:14px;padding:14px 16px;margin-top:14px;background:#fff;border:1px solid #e7e5e1;border-radius:14px;text-decoration:none;transition:border-color .18s}
  html.dark .ct-info{background:#1e1b19;border-color:#2e2a27}
  .ct-info:hover{border-color:rgba(194,65,12,.45)}
  .ct-ic{width:42px;height:42px;border-radius:12px;background:rgba(194,65,12,.1);color:#c2410c;display:grid;place-items:center;flex-shrink:0}
  .ct-info>span:last-child{display:flex;flex-direction:column}
  .ct-info b{font-size:15px;color:#2b2a30}
  html.dark .ct-info b{color:#fff}
  .ct-info span span,.ct-info>span>span{font-size:14px;color:#57534e}
  html.dark .ct-info>span>span{color:#b8b2ac}
  .ct-card{background:#fff;border:1px solid #e7e5e1;border-radius:20px;padding:26px;box-shadow:0 8px 26px rgba(28,25,23,.07)}
  html.dark .ct-card{background:#1e1b19;border-color:#2e2a27}
  .ct-alert{display:flex;align-items:center;gap:8px;padding:12px 14px;border-radius:12px;font-size:14px;font-weight:600;margin-bottom:16px}
  .ct-alert.ok{background:rgba(194,65,12,.1);color:#c2410c}
  .ct-alert.err{background:rgba(220,38,38,.1);color:#dc2626}
  .ct-form{display:grid;grid-template-columns:1fr 1fr;gap:14px}
  .ct-full{grid-column:1/-1}
  .ct-field{display:flex;flex-direction:column;gap:6px}
  .ct-field label{font-size:13px;font-weight:600;color:#57534e}
  html.dark .ct-field label{color:#b8b2ac}
  .ct-field .req{color:#c2410c}
  .ct-field input,.ct-field textarea{width:100%;font-family:inherit;font-size:15px;color:#2b2a30;background:#faf9f7;border:1px solid #e7e5e1;border-radius:11px;padding:11px 13px;transition:border-color .15s,box-shadow .15s;box-sizing:border-box}
  html.dark .ct-field input,html.dark .ct-field textarea{background:#26221f;border-color:#3a352f;color:#fff}
  .ct-field input:focus,.ct-field textarea:focus{outline:none;border-color:#c2410c;box-shadow:0 0 0 3px rgba(194,65,12,.14)}
  .ct-field textarea{resize:vertical;min-height:74px}
  .ct-pakets{display:grid;grid-template-columns:1fr 1fr;gap:10px}
  .ct-paket{display:flex;flex-direction:column;align-items:center;gap:2px;padding:11px;border:1px solid #e7e5e1;border-radius:12px;background:#faf9f7;cursor:pointer;text-align:center;transition:border-color .15s,background .15s}
  html.dark .ct-paket{background:#26221f;border-color:#3a352f}
  .ct-paket input{position:absolute;opacity:0;pointer-events:none}
  .ct-paket:has(input:checked){border-color:#c2410c;background:rgba(194,65,12,.08);box-shadow:0 0 0 2px rgba(194,65,12,.12)}
  .ct-pname{font-size:14.5px;font-weight:700;color:#2b2a30}
  html.dark .ct-pname{color:#fff}
  .ct-pprice{font-size:12px;color:#57534e}
  html.dark .ct-pprice{color:#b8b2ac}
  .ct-kvkk{display:flex;align-items:flex-start;gap:10px;font-size:13px;line-height:1.6;color:#57534e;cursor:pointer}
  html.dark .ct-kvkk{color:#b8b2ac}
  .ct-kvkk input{margin-top:2px;width:16px;height:16px;flex-shrink:0;accent-color:#c2410c}
  .ct-kvkk a{color:#c2410c;font-weight:600}
  .ct-submit{height:48px;border-radius:12px;display:inline-flex;align-items:center;justify-content:center;gap:8px;font-weight:600;font-size:15px;border:none;cursor:pointer}
  @media(max-width:820px){.ct-grid{grid-template-columns:1fr}.ct-form{grid-template-columns:1fr}}
</style>
