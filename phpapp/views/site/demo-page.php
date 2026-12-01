<?php /* Demo sayfası — $L, $isEn, $nav, $demoUrl scope'ta */
$fromPath = $isEn ? '/en/demo' : '/demo';
$demoErr = $_GET['demo'] ?? '';
?>
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap" style="max-width:820px;text-align:center">
    <span class="kicker-line two" style="justify-content:center"><?= $L('Ücretsiz Demo', 'Free Demo') ?></span>
    <h1 class="h1" style="margin-top:14px"><?= $L('menüiste\'yi <span class="d">ücretsiz deneyin</span>', 'Try menüiste <span class="d">for free</span>') ?></h1>
    <p class="lead" style="margin-top:16px;margin-left:auto;margin-right:auto"><?= $L(
      'İki şekilde deneyebilirsiniz: gerçek restoran panelini 20 dakika canlı kullanın ya da menüyü tıpkı müşterileriniz gibi telefonunuzda inceleyin. Kredi kartı, kurulum ve taahhüt yok.',
      'Two ways to try it: use the real restaurant panel live for 20 minutes, or explore the menu on your phone just like your guests. No credit card, no setup, no commitment.'
    ) ?></p>
  </div>
</section>

<section class="sec" style="padding-top:6px">
  <div class="wrap" style="max-width:960px">
    <div class="demo-grid">

      <!-- 1) PANELİ CANLI DENE -->
      <div class="demo-panel demo-panel--primary" id="demo">
        <span class="demo-badge"><?= $L('EN POPÜLER', 'MOST POPULAR') ?></span>
        <span class="demo-ic"><i data-lucide="monitor-play" style="width:24px;height:24px"></i></span>
        <h2><?= $L('Paneli 20 dk canlı dene', 'Try the live panel for 20 min') ?></h2>
        <p><?= $L('Telefon ve e-postanızı girin; gerçek restoran paneline anında girin. Ürün ekleyin, QR kartı tasarlayın, sipariş akışını görün. Değişiklikleriniz 20 dakika sonra sıfırlanır.', 'Enter your phone and email to jump straight into the real restaurant panel. Add items, design a QR card, see the order flow. Your changes reset after 20 minutes.') ?></p>
        <?php if ($demoErr === 'robot'): ?><div class="demo-err"><i data-lucide="alert-circle" style="width:16px;height:16px"></i> <?= $L('Robot doğrulaması tamamlanamadı. Lütfen kutucuğu işaretleyip tekrar deneyin.', 'Bot verification failed. Please tick the box and try again.') ?></div>
        <?php elseif ($demoErr === 'eksik'): ?><div class="demo-err"><i data-lucide="alert-circle" style="width:16px;height:16px"></i> <?= $L('Lütfen telefon ve e-posta girin.', 'Please enter your phone and email.') ?></div><?php endif; ?>
        <form method="post" action="/demo-basla" class="demo-form">
          <input type="hidden" name="from" value="<?= e($fromPath) ?>">
          <input type="text" name="website" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px" aria-hidden="true">
          <input type="tel" name="phone" required placeholder="<?= $L('Telefon', 'Phone') ?>" autocomplete="tel" aria-label="<?= $L('Telefon', 'Phone') ?>">
          <input type="email" name="email" required placeholder="<?= $L('E-posta', 'Email') ?>" autocomplete="email" aria-label="<?= $L('E-posta', 'Email') ?>">
          <label class="demo-consent">
            <input type="checkbox" name="kvkk_onay" value="1" required>
            <span><?= $L('Telefon ve e-posta bilgilerimin işlenmesine ilişkin', 'I have read and accept the') ?> <a href="/kvkk" target="_blank" rel="noopener"><?= $L('KVKK Aydınlatma Metni', 'Privacy (KVKK) Notice') ?></a><?= $L('\'ni okudum, kabul ediyorum.', ' regarding my phone and email.') ?></span>
          </label>
          <div class="cf-turnstile" data-sitekey="<?= TURNSTILE_SITE_KEY ?>" data-theme="auto" data-language="<?= $isEn ? 'en' : 'tr' ?>" style="min-height:65px"></div>
          <button type="submit" class="lift btn-primary demo-btn"><?= $L('Panele Gir', 'Enter Panel') ?> <i data-lucide="arrow-right" style="width:16px;height:16px"></i></button>
        </form>
        <p class="demo-mini"><?= $L('Yalnızca panele erişim için; sizinle iletişim kurabilmemiz içindir.', 'Only for panel access; so we can reach out to you.') ?></p>
      </div>

      <!-- 2) MENÜYÜ MÜŞTERİ GÖZÜNDEN GÖR -->
      <div class="demo-panel">
        <span class="demo-ic demo-ic--ghost"><i data-lucide="scan-line" style="width:24px;height:24px"></i></span>
        <h2><?= $L('Menüyü müşteri gözünden gör', 'See the menu as a guest') ?></h2>
        <p><?= $L('Örnek restoranın QR menüsünü tıpkı bir müşteri gibi açın: kategoriler, fotoğraflar, çoklu dil, masadan sipariş ve puanlama akışı.', 'Open the sample restaurant\'s QR menu just like a guest: categories, photos, multi-language, table ordering and the rating flow.') ?></p>
        <a href="<?= $demoUrl ?>" target="_blank" rel="noopener" class="lift btn-ghost demo-btn demo-btn--ghost"><?= $L('Örnek Menüyü Aç', 'Open Sample Menu') ?> <i data-lucide="external-link" style="width:16px;height:16px"></i></a>
        <p class="demo-mini"><?= $L('Yeni sekmede açılır; telefonunuzda da deneyebilirsiniz.', 'Opens in a new tab; try it on your phone too.') ?></p>
      </div>

    </div>

    <!-- Panelde neler var -->
    <div style="margin-top:34px">
      <h2 style="font-size:22px;font-weight:800;letter-spacing:-.02em;text-align:center;margin-bottom:18px"><?= $L('Demoda neleri deneyebilirsiniz?', 'What can you try in the demo?') ?></h2>
      <div class="grid-feat">
        <?php foreach ([
          ['utensils', $L('Menü yönetimi', 'Menu management'), $L('Kategori, ürün, fiyat ve fotoğraf ekleyip düzenleyin.', 'Add and edit categories, items, prices and photos.')],
          ['bell-ring', $L('Canlı sipariş panosu', 'Live order board'), $L('Masadan gelen siparişleri sesli bildirimle takip edin.', 'Track table orders with sound alerts.')],
          ['printer', $L('QR kart tasarımı', 'QR card designer'), $L('Hazır şablonlarla masa kartlarını tasarlayıp yazdırın.', 'Design and print table cards from ready templates.')],
        ] as [$ic, $h, $p]): ?>
        <div class="fcard" style="cursor:default">
          <span class="ic"><i data-lucide="<?= $ic ?>" style="width:21px;height:21px"></i></span>
          <h3><?= e($h) ?></h3>
          <p><?= e($p) ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div style="text-align:center;margin-top:30px">
      <p style="font-size:15px;color:#78716c"><?= $L('Beğendiniz mi? İşletmenizi aynı gün yayına alalım.', 'Like what you see? Let\'s launch your business the same day.') ?></p>
      <a href="<?= $nav['contact'] ?>" class="lift btn-primary" style="margin-top:14px;height:48px;padding:0 24px;border-radius:14px;display:inline-flex;align-items:center;gap:8px;font-weight:600;text-decoration:none"><i data-lucide="rocket" style="width:17px;height:17px"></i> <?= e($t('nav_start')) ?></a>
    </div>
  </div>
</section>

<style>
  .demo-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:stretch}
  @media(max-width:820px){.demo-grid{grid-template-columns:1fr}}
  .demo-panel{position:relative;background:#fff;border:1px solid #e7e5e1;border-radius:20px;padding:26px 24px;box-shadow:0 8px 26px rgba(28,25,23,.06);display:flex;flex-direction:column}
  html.dark .demo-panel{background:#1e1b19;border-color:#2e2a27}
  .demo-panel--primary{border-color:rgba(194,65,12,.4);box-shadow:0 12px 34px rgba(194,65,12,.12)}
  .demo-badge{position:absolute;top:-11px;left:24px;background:#c2410c;color:#fff;font-size:11px;font-weight:800;letter-spacing:.06em;padding:4px 10px;border-radius:999px}
  .demo-ic{width:52px;height:52px;border-radius:15px;background:#c2410c;color:#fff;display:grid;place-items:center;margin-bottom:14px}
  .demo-ic--ghost{background:rgba(194,65,12,.1);color:#c2410c}
  .demo-panel h2{font-size:20px;font-weight:800;letter-spacing:-.02em;color:#2b2a30;margin-bottom:8px}
  html.dark .demo-panel h2{color:#fff}
  .demo-panel p{font-size:14.5px;line-height:1.6;color:#57534e}
  html.dark .demo-panel p{color:#b8b2ac}
  .demo-form{display:flex;flex-direction:column;gap:10px;margin-top:16px;position:relative}
  .demo-form input{width:100%;font-family:inherit;font-size:15px;color:#2b2a30;background:#faf9f7;border:1px solid #e7e5e1;border-radius:11px;padding:12px 13px;box-sizing:border-box;transition:border-color .15s,box-shadow .15s}
  html.dark .demo-form input{background:#26221f;border-color:#3a352f;color:#fff}
  .demo-form input:focus{outline:none;border-color:#c2410c;box-shadow:0 0 0 3px rgba(194,65,12,.14)}
  .demo-btn{height:48px;padding:0 20px;border-radius:12px;display:inline-flex;align-items:center;justify-content:center;gap:8px;font-weight:700;font-size:15px;border:none;cursor:pointer;margin-top:16px;text-decoration:none}
  .demo-form .demo-btn{margin-top:2px}
  .demo-btn--ghost{margin-top:auto}
  .demo-mini{font-size:12.5px;color:#a8a29e;margin-top:10px}
  .demo-err{display:flex;align-items:center;gap:7px;font-size:14px;font-weight:600;color:#dc2626;margin-top:12px}
  .demo-consent{display:flex;align-items:flex-start;gap:9px;font-size:12.5px;line-height:1.55;color:#57534e;cursor:pointer;margin-top:2px}
  html.dark .demo-consent{color:#b8b2ac}
  .demo-consent input{margin-top:2px;width:16px;height:16px;flex-shrink:0;accent-color:#c2410c}
  .demo-consent a{color:#c2410c;font-weight:600}
</style>
