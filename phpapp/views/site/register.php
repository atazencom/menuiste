<?php /* Restoran Kaydı / Başvuru — $lang, $t, $L, $nav, $demoUrl, $isEn scope'ta.
   Form contact.php ile aynı çalışan uca (POST /kayit-talebi) gönderir. */
$talep = $_GET['talep'] ?? '';
$fromPath = $isEn ? '/en/register' : '/kayit';
?>
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
<section class="sec" style="padding-bottom:20px">
  <div class="wrap" style="max-width:760px">
    <span class="kicker-line two"><?= $L('Restoran & Kafe Başvurusu', 'Restaurant & Café Sign-Up') ?></span>
    <h1 class="h1" style="margin-top:14px"><?= $L('İşletmenizi <span class="d">dijital menüye</span> taşıyın', 'Bring your business to a <span class="d">digital menu</span>') ?></h1>
    <p class="lead" style="margin-top:16px"><?= $L('Formu doldurun; ekibimiz sizi arayıp ödeme (IBAN) ve kurulum bilgilerini paylaşsın. Başvuru ücretsizdir ve herhangi bir yükümlülük doğurmaz.', 'Fill in the form; our team will call you and share payment (IBAN) and setup details. Applying is free and creates no obligation.') ?></p>
  </div>
</section>

<!-- CANLI DEMO PANELİ -->
<section class="sec" id="demo" style="padding-top:6px;padding-bottom:6px">
  <div class="wrap" style="max-width:760px">
    <div class="demo-live">
      <div class="demo-live-top">
        <span class="demo-live-ic"><i data-lucide="monitor-play" style="width:22px;height:22px"></i></span>
        <div class="demo-live-txt">
          <b><?= $L('Paneli Canlı Dene (20 dk)', 'Try the Live Panel (20 min)') ?></b>
          <span><?= $L('Gerçek restoran panelini 20 dakika deneyin; değişiklikleriniz sonra sıfırlanır.', 'Use the real restaurant panel for 20 minutes; your changes are reset afterwards.') ?></span>
        </div>
      </div>
      <?php if (($_GET['demo'] ?? '') === 'robot'): ?>
        <div class="demo-live-err"><i data-lucide="alert-circle" style="width:16px;height:16px"></i> <?= $L('Robot doğrulaması tamamlanamadı. Lütfen kutucuğu işaretleyip tekrar deneyin.', 'Bot verification failed. Please tick the box and try again.') ?></div>
      <?php elseif (($_GET['demo'] ?? '') === 'eksik'): ?>
        <div class="demo-live-err"><i data-lucide="alert-circle" style="width:16px;height:16px"></i> <?= $L('Lütfen telefon ve e-posta girin.', 'Please enter your phone and email.') ?></div>
      <?php endif; ?>
      <form method="post" action="/demo-basla" class="demo-live-form">
        <input type="hidden" name="from" value="<?= e($fromPath) ?>">
        <input type="text" name="website" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px" aria-hidden="true">
        <input type="tel" name="phone" required placeholder="<?= $L('Telefon', 'Phone') ?>" autocomplete="tel" aria-label="<?= $L('Telefon', 'Phone') ?>">
        <input type="email" name="email" required placeholder="<?= $L('E-posta', 'Email') ?>" autocomplete="email" aria-label="<?= $L('E-posta', 'Email') ?>">
        <div class="cf-turnstile" data-sitekey="<?= TURNSTILE_SITE_KEY ?>" data-theme="auto" style="margin:0"></div>
        <label class="demo-live-consent">
          <input type="checkbox" name="kvkk_onay" value="1" required>
          <span><?= $L('Telefon ve e-posta bilgilerimin işlenmesine ilişkin', 'I have read and accept the') ?> <a href="/kvkk" target="_blank" rel="noopener"><?= $L('KVKK Aydınlatma Metni', 'Privacy (KVKK) Notice') ?></a><?= $L('\'ni okudum, kabul ediyorum.', ' regarding my phone and email.') ?></span>
        </label>
        <button type="submit" class="lift btn-primary demo-live-btn"><?= $L('Panele Gir', 'Enter Panel') ?> <i data-lucide="arrow-right" style="width:16px;height:16px"></i></button>
      </form>
    </div>
  </div>
</section>

<section class="sec" style="padding-top:8px">
  <div class="wrap">
    <div class="rg-grid">
      <!-- SOL: NASIL İŞLER / NEDEN BAŞVURMALI -->
      <div>
        <h2 style="font-size:22px;font-weight:800;letter-spacing:-.02em;color:#2b2a30" class="rg-h2"><?= $L('Nasıl işler?', 'How it works') ?></h2>
        <div class="rg-steps">
          <?php foreach ([
            ['send', $L('Başvurun', 'Apply'), $L('Formu doldurun — 1 dakika sürer.', 'Fill in the form — it takes a minute.')],
            ['phone-call', $L('Ekip sizi arar', 'Our team calls you'), $L('İhtiyacınızı dinler, paketinizi netleştiririz.', 'We listen to your needs and confirm your plan.')],
            ['landmark', $L('Ödeme & kurulum', 'Payment & setup'), $L('IBAN bilgilerini paylaşır, menünüzü biz kurarız.', 'We share the IBAN and set up your menu for you.')],
            ['rocket', $L('Yayında', 'Live'), $L('Panelinizi aynı gün teslim ederiz.', 'We deliver your panel the same day.')],
          ] as $ix => [$ic, $h, $p]): ?>
          <div class="rg-step">
            <span class="rg-step-ic"><i data-lucide="<?= $ic ?>" style="width:18px;height:18px"></i></span>
            <div>
              <b class="rg-strong"><?= (int)$ix + 1 ?>. <?= e($h) ?></b>
              <span><?= e($p) ?></span>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <div class="rg-price">
          <div class="rg-price-h"><i data-lucide="tag" style="width:16px;height:16px"></i> <?= $L('Aylık paketler', 'Monthly plans') ?></div>
          <div class="rg-price-row"><span><?= $L('Standart', 'Standard') ?></span><b>699 ₺/<?= $L('ay', 'mo') ?></b></div>
          <div class="rg-price-row"><span><?= $L('Profesyonel', 'Professional') ?></span><b>999 ₺/<?= $L('ay', 'mo') ?></b></div>
          <p class="rg-price-note"><?= $L('Komisyon yok, kurulum ücreti yok, dilediğiniz zaman iptal.', 'No commission, no setup fee, cancel anytime.') ?></p>
        </div>

        <a href="<?= $demoUrl ?>" class="rg-info">
          <span class="rg-ic"><i data-lucide="scan-line" style="width:19px;height:19px"></i></span>
          <span>
            <b><?= $L('Önce demoyu inceleyin', 'See the demo first') ?></b>
            <span><?= $L('Karar vermeden örnek restoranı deneyin', 'Try the sample restaurant before deciding') ?></span>
          </span>
        </a>
      </div>

      <!-- SAĞ: BAŞVURU FORMU -->
      <div class="rg-card" id="kayit">
        <?php if ($talep === 'ok'): ?>
          <div class="rg-success">
            <span class="rg-success-ic"><i data-lucide="check-circle" style="width:26px;height:26px"></i></span>
            <h2><?= $L('Başvurunuz alındı!', 'Your request has been received!') ?></h2>
            <p><?= $L('Ekibimiz en kısa sürede sizinle iletişime geçip ödeme (IBAN) ve kurulum bilgilerini paylaşacak.', 'Our team will get in touch shortly to share payment (IBAN) and setup details.') ?></p>
            <a href="<?= $demoUrl ?>" class="lift btn-primary rg-submit" style="margin-top:6px;text-decoration:none"><?= $L('Demoyu İncele', 'View Demo') ?> <i data-lucide="arrow-right" style="width:16px;height:16px"></i></a>
          </div>
        <?php else: ?>
          <?php if ($talep === 'robot'): ?>
            <div class="rg-alert err"><i data-lucide="alert-circle" style="width:17px;height:17px"></i> <?= $L('Robot doğrulaması tamamlanamadı. Lütfen kutucuğu işaretleyip tekrar deneyin.', 'Bot verification failed. Please tick the box and try again.') ?></div>
          <?php elseif ($talep === 'eksik'): ?>
            <div class="rg-alert err"><i data-lucide="alert-circle" style="width:17px;height:17px"></i> <?= $L('Lütfen ad, restoran adı ve telefon alanlarını doldurun.', 'Please fill in the name, restaurant name and phone fields.') ?></div>
          <?php endif; ?>
          <h2 style="font-size:20px;font-weight:800;letter-spacing:-.02em;color:#2b2a30;margin-bottom:18px" class="rg-h2"><?= $L('Başvuru formu', 'Sign-up form') ?></h2>
          <form method="post" action="/kayit-talebi" class="rg-form">
            <input type="hidden" name="from" value="<?= e($fromPath) ?>">
            <input type="text" name="website" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px" aria-hidden="true">
            <div class="rg-field">
              <label for="ktName"><?= $L('Ad Soyad', 'Full name') ?> <span class="req">*</span></label>
              <input type="text" name="name" id="ktName" required autocomplete="name">
            </div>
            <div class="rg-field">
              <label for="ktRest"><?= $L('Restoran adı', 'Restaurant name') ?> <span class="req">*</span></label>
              <input type="text" name="restaurant_name" id="ktRest" required>
            </div>
            <div class="rg-field">
              <label for="ktPhone"><?= $L('Telefon', 'Phone') ?> <span class="req">*</span></label>
              <input type="tel" name="phone" id="ktPhone" required autocomplete="tel">
            </div>
            <div class="rg-field">
              <label for="ktMail"><?= $L('E-posta', 'Email') ?></label>
              <input type="email" name="email" id="ktMail" autocomplete="email">
            </div>
            <div class="rg-field rg-full">
              <label><?= $L('Paket tercihi', 'Plan preference') ?></label>
              <div class="rg-pakets">
                <?php foreach ([['standart', $L('Standart', 'Standard'), '699'], ['profesyonel', $L('Profesyonel', 'Professional'), '999']] as [$pv, $pl, $pf]): ?>
                <label class="rg-paket">
                  <input type="radio" name="package" value="<?= $pv ?>" <?= $pv === 'profesyonel' ? 'checked' : '' ?>>
                  <span class="rg-pname"><?= e($pl) ?></span>
                  <span class="rg-pprice"><?= $pf ?> ₺/<?= $L('ay', 'mo') ?></span>
                </label>
                <?php endforeach; ?>
              </div>
            </div>
            <div class="rg-field rg-full">
              <label for="ktMsg"><?= $L('Eklemek istedikleriniz', 'Anything to add') ?></label>
              <textarea name="message" id="ktMsg" rows="3"></textarea>
            </div>
            <label class="rg-kvkk rg-full">
              <input type="checkbox" name="kvkk_onay" value="1" required>
              <span><?= $L('Kişisel verilerimin işlenmesine ilişkin', 'I have read and accept the') ?> <a href="/kvkk" target="_blank"><?= $L('KVKK Aydınlatma Metni', 'Privacy (KVKK) Notice') ?></a><?= $L('\'ni okudum, kabul ediyorum.', '.') ?></span>
            </label>
            <div class="cf-turnstile" data-sitekey="<?= TURNSTILE_SITE_KEY ?>" data-theme="auto" style="margin:4px 0"></div>
            <button type="submit" class="lift btn-primary rg-submit rg-full"><?= $L('Başvuruyu Gönder', 'Send Request') ?> <i data-lucide="send" style="width:16px;height:16px"></i></button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<style>
  .rg-grid{display:grid;grid-template-columns:.9fr 1.1fr;gap:36px;align-items:start}
  html.dark .rg-h2,html.dark .rg-strong{color:#fff!important}
  .rg-steps{display:flex;flex-direction:column;gap:14px;margin-top:16px}
  .rg-step{display:flex;align-items:flex-start;gap:13px}
  .rg-step-ic{width:38px;height:38px;border-radius:11px;background:rgba(194,65,12,.1);color:#c2410c;display:grid;place-items:center;flex-shrink:0}
  .rg-step>div{display:flex;flex-direction:column}
  .rg-step b{font-size:15px;color:#2b2a30}
  html.dark .rg-step b{color:#fff}
  .rg-step span{font-size:14px;color:#57534e}
  html.dark .rg-step span{color:#b8b2ac}
  .rg-price{margin-top:24px;background:#fff;border:1px solid #e7e5e1;border-radius:16px;padding:16px 18px}
  html.dark .rg-price{background:#1e1b19;border-color:#2e2a27}
  .rg-price-h{display:flex;align-items:center;gap:7px;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#c2410c;margin-bottom:10px}
  .rg-price-row{display:flex;align-items:center;justify-content:space-between;font-size:15px;color:#57534e;padding:5px 0}
  html.dark .rg-price-row{color:#b8b2ac}
  .rg-price-row b{color:#2b2a30;font-weight:700}
  html.dark .rg-price-row b{color:#fff}
  .rg-price-note{font-size:13px;color:#a8a29e;margin-top:8px}
  .rg-info{display:flex;align-items:center;gap:14px;padding:14px 16px;margin-top:16px;background:#fff;border:1px solid #e7e5e1;border-radius:14px;text-decoration:none;transition:border-color .18s}
  html.dark .rg-info{background:#1e1b19;border-color:#2e2a27}
  .rg-info:hover{border-color:rgba(194,65,12,.45)}
  .rg-ic{width:42px;height:42px;border-radius:12px;background:rgba(194,65,12,.1);color:#c2410c;display:grid;place-items:center;flex-shrink:0}
  .rg-info>span:last-child{display:flex;flex-direction:column}
  .rg-info b{font-size:15px;color:#2b2a30}
  html.dark .rg-info b{color:#fff}
  .rg-info>span>span{font-size:14px;color:#57534e}
  html.dark .rg-info>span>span{color:#b8b2ac}
  .rg-card{background:#fff;border:1px solid #e7e5e1;border-radius:20px;padding:26px;box-shadow:0 8px 26px rgba(28,25,23,.07)}
  html.dark .rg-card{background:#1e1b19;border-color:#2e2a27}
  .rg-alert{display:flex;align-items:center;gap:8px;padding:12px 14px;border-radius:12px;font-size:14px;font-weight:600;margin-bottom:16px}
  .rg-alert.err{background:rgba(220,38,38,.1);color:#dc2626}
  .rg-success{text-align:center;padding:14px 6px}
  .rg-success-ic{width:56px;height:56px;border-radius:16px;background:rgba(194,65,12,.1);color:#c2410c;display:grid;place-items:center;margin:0 auto 14px}
  .rg-success h2{font-size:22px;font-weight:800;letter-spacing:-.02em;color:#2b2a30;margin-bottom:8px}
  html.dark .rg-success h2{color:#fff}
  .rg-success p{font-size:15px;line-height:1.6;color:#57534e;max-width:380px;margin:0 auto 18px}
  html.dark .rg-success p{color:#b8b2ac}
  .rg-form{display:grid;grid-template-columns:1fr 1fr;gap:14px}
  .rg-full{grid-column:1/-1}
  .rg-field{display:flex;flex-direction:column;gap:6px}
  .rg-field label{font-size:13px;font-weight:600;color:#57534e}
  html.dark .rg-field label{color:#b8b2ac}
  .rg-field .req{color:#c2410c}
  .rg-field input,.rg-field textarea{width:100%;font-family:inherit;font-size:15px;color:#2b2a30;background:#faf9f7;border:1px solid #e7e5e1;border-radius:11px;padding:11px 13px;transition:border-color .15s,box-shadow .15s;box-sizing:border-box}
  html.dark .rg-field input,html.dark .rg-field textarea{background:#26221f;border-color:#3a352f;color:#fff}
  .rg-field input:focus,.rg-field textarea:focus{outline:none;border-color:#c2410c;box-shadow:0 0 0 3px rgba(194,65,12,.14)}
  .rg-field textarea{resize:vertical;min-height:74px}
  .rg-pakets{display:grid;grid-template-columns:1fr 1fr;gap:10px}
  .rg-paket{display:flex;flex-direction:column;align-items:center;gap:2px;padding:11px;border:1px solid #e7e5e1;border-radius:12px;background:#faf9f7;cursor:pointer;text-align:center;transition:border-color .15s,background .15s}
  html.dark .rg-paket{background:#26221f;border-color:#3a352f}
  .rg-paket input{position:absolute;opacity:0;pointer-events:none}
  .rg-paket:has(input:checked){border-color:#c2410c;background:rgba(194,65,12,.08);box-shadow:0 0 0 2px rgba(194,65,12,.12)}
  .rg-pname{font-size:14.5px;font-weight:700;color:#2b2a30}
  html.dark .rg-pname{color:#fff}
  .rg-pprice{font-size:12px;color:#57534e}
  html.dark .rg-pprice{color:#b8b2ac}
  .rg-kvkk{display:flex;align-items:flex-start;gap:10px;font-size:13px;line-height:1.6;color:#57534e;cursor:pointer}
  html.dark .rg-kvkk{color:#b8b2ac}
  .rg-kvkk input{margin-top:2px;width:16px;height:16px;flex-shrink:0;accent-color:#c2410c}
  .rg-kvkk a{color:#c2410c;font-weight:600}
  .rg-submit{height:48px;padding:0 22px;border-radius:12px;display:inline-flex;align-items:center;justify-content:center;gap:8px;font-weight:600;font-size:15px;border:none;cursor:pointer}
  @media(max-width:820px){.rg-grid{grid-template-columns:1fr}.rg-form{grid-template-columns:1fr}}
  /* Canlı demo kutusu */
  .demo-live{background:linear-gradient(135deg,rgba(194,65,12,.08),rgba(194,65,12,.03));border:1px solid rgba(194,65,12,.28);border-radius:18px;padding:20px 22px;box-shadow:0 8px 26px rgba(28,25,23,.06)}
  html.dark .demo-live{background:linear-gradient(135deg,rgba(194,65,12,.16),rgba(194,65,12,.05));border-color:rgba(194,65,12,.4)}
  .demo-live-top{display:flex;align-items:center;gap:14px;margin-bottom:14px}
  .demo-live-ic{width:46px;height:46px;border-radius:13px;background:#c2410c;color:#fff;display:grid;place-items:center;flex-shrink:0}
  .demo-live-txt{display:flex;flex-direction:column}
  .demo-live-txt b{font-size:16px;font-weight:800;letter-spacing:-.01em;color:#2b2a30}
  html.dark .demo-live-txt b{color:#fff}
  .demo-live-txt span{font-size:14px;line-height:1.5;color:#57534e}
  html.dark .demo-live-txt span{color:#b8b2ac}
  .demo-live-form{display:flex;gap:10px;flex-wrap:wrap;position:relative}
  .demo-live-form input{flex:1 1 180px;font-family:inherit;font-size:15px;color:#2b2a30;background:#fff;border:1px solid #e7e5e1;border-radius:11px;padding:11px 13px;transition:border-color .15s,box-shadow .15s;box-sizing:border-box}
  html.dark .demo-live-form input{background:#26221f;border-color:#3a352f;color:#fff}
  .demo-live-form input:focus{outline:none;border-color:#c2410c;box-shadow:0 0 0 3px rgba(194,65,12,.14)}
  .demo-live-btn{flex:1 1 100%;height:46px;padding:0 22px;border-radius:12px;display:inline-flex;align-items:center;justify-content:center;gap:8px;font-weight:700;font-size:15px;border:none;cursor:pointer;white-space:nowrap}
  .demo-live-err{display:flex;align-items:center;gap:7px;font-size:14px;font-weight:600;color:#dc2626;margin-bottom:12px}
  .demo-live-consent{flex:1 1 100%;display:flex;align-items:flex-start;gap:9px;font-size:12.5px;line-height:1.55;color:#57534e;cursor:pointer;margin:0}
  html.dark .demo-live-consent{color:#b8b2ac}
  .demo-live-consent input{margin-top:2px;width:16px;height:16px;flex:0 0 16px;accent-color:#c2410c;padding:0;border-radius:0}
  .demo-live-consent span{flex:1 1 auto}
  .demo-live-consent a{color:#c2410c;font-weight:600}
  .demo-live-form .cf-turnstile{flex:1 1 100%;min-height:65px}
  @media(max-width:520px){.demo-live-form>input,.demo-live-btn{flex:1 1 100%}.demo-live-consent input{flex:0 0 16px}}
</style>
