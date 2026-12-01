<?php /* Ana sayfa — $lang, $t, $L, $nav, $demoUrl, $isEn scope'ta */ ?>
<section class="sec" style="padding-top:52px">
  <div class="wrap hero-grid" style="display:grid;grid-template-columns:1.1fr .9fr;gap:40px;align-items:center">
    <div class="animate-slide-up">
      <span class="beta-pill" style="font-size:11px"><?= $L('2026 gıda yönetmeliğine hazır: kalori & alerjen','Ready for Türkiye\'s 2026 food regulation: calorie & allergen') ?></span>
      <h1 class="h1" style="margin-top:16px"><?= $L('QR kod ile dijital menü ve <span class="d">sipariş yönetimi</span>','Digital menu & <span class="d">order management</span> via QR') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L('Restoran ve kafeler için: müşterileriniz masadaki QR kodu okutarak menünüze ulaşır ve siparişini doğrudan iletir. Siparişler, masa bilgisiyle birlikte canlı panonuza anlık düşer — kurulum, cihaz ya da komisyon yok.','For restaurants and cafés: guests scan the table QR to reach your menu and send their order directly. Orders drop into your live board with the table number — no setup, hardware or commission.') ?></p>
      <div style="margin-top:26px;display:flex;gap:12px;flex-wrap:wrap">
        <a class="lift btn-primary" href="<?= $nav['demo'] ?>" style="height:50px;padding:0 24px;border-radius:14px;display:inline-flex;align-items:center;gap:8px;font-weight:600;text-decoration:none"><i data-lucide="monitor-play" style="width:18px;height:18px"></i> <?= $L('Ücretsiz Dene','Try for Free') ?></a>
        <a class="lift btn-ghost" href="<?= $nav['contact'] ?>" style="height:50px;padding:0 22px;border-radius:14px;display:inline-flex;align-items:center;font-weight:600;text-decoration:none"><?= e($t('nav_start')) ?></a>
      </div>
      <div style="margin-top:20px;display:flex;flex-wrap:wrap;gap:8px 18px">
        <?php foreach ([$L('Kurulum gerekmez','No setup'), $L('5 dilde menü','5-language menu'), $L('Canlı sipariş panosu','Live order board'), $L('Komisyon yok','No commission')] as $tp): ?>
          <span class="trust-item"><span class="check"><i data-lucide="check"></i></span> <?= e($tp) ?></span>
        <?php endforeach; ?>
      </div>
    </div>
    <div style="display:flex;justify-content:center">
      <div style="width:280px;border-radius:34px;background:#fff;border:1px solid #e7e5e1;box-shadow:0 18px 50px rgba(28,25,23,.14);padding:10px">
        <div style="border-radius:26px;overflow:hidden;border:1px solid #e7e5e1;background:#faf9f7">
          <div style="text-align:center;padding:16px 12px;background:#fff;border-bottom:1px solid #eee">
            <div style="width:44px;height:44px;border-radius:50%;background:#c2410c;color:#fff;display:inline-flex;align-items:center;justify-content:center;font-family:Sora;font-weight:800;font-size:18px">m</div>
            <div style="font-family:Sora;font-weight:800;margin-top:6px;font-size:15px">Demo Restoran</div>
          </div>
          <?php foreach ([['/uploads/ornek-mercimek.jpg','Mercimek Çorbası','85 ₺'],['/uploads/ornek-kofte.jpg','Izgara Köfte','260 ₺'],['/uploads/ornek-ayran.jpg','Ayran','30 ₺']] as $it): ?>
          <div style="display:flex;gap:9px;margin:8px 10px;padding:8px;background:#fff;border:1px solid #eee;border-radius:12px;align-items:center">
            <img src="<?= $it[0] ?>" alt="" style="width:42px;height:42px;border-radius:8px;object-fit:cover" loading="lazy">
            <div style="flex:1"><b style="font-size:12px"><?= $it[1] ?></b></div>
            <span style="font-size:12px;font-weight:700;color:#c2410c"><?= $it[2] ?></span>
          </div>
          <?php endforeach; ?>
          <div style="margin:10px;padding:11px;border-radius:12px;background:#c2410c;color:#fff;text-align:center;font-size:12.5px;font-weight:600"><?= $L('Sipariş Ver · 375 ₺','Place Order · 375 ₺') ?></div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="sec" style="padding-top:20px">
  <div class="wrap">
    <div style="text-align:center;max-width:640px;margin:0 auto 34px">
      <span class="kicker-line two"><?= e($t('nav_features')) ?></span>
      <h2 style="font-size:clamp(26px,3.6vw,34px);font-weight:800;letter-spacing:-.02em;margin-top:12px"><?= $L('Menünün ötesinde, eksiksiz bir sistem','Beyond a menu — a complete system') ?></h2>
    </div>
    <div class="grid-feat">
      <?php
      $feats = [
        ['qr-code', $L('QR ile Sipariş','QR Ordering'), $L('Masaya özel kod; sipariş masa bilgisiyle panele düşer.','Table-specific code; orders reach the board with the table.'), $isEn?'/en/features/qr-menu':'/ozellikler/qr-menu'],
        ['bell-ring', $L('Canlı Sipariş Panosu','Live Order Board'), $L('Yeni → Hazırlanıyor → Servis; sesli bildirimle.','New → Preparing → Served; with sound alerts.'), $isEn?'/en/features/table-ordering':'/ozellikler/masadan-siparis'],
        ['sparkles', $L('Yapay Zekâ ile Menü','AI Menu Setup'), $L('Kağıt menünüzün fotoğrafından menü oluşturun.','Build your menu from a photo of the paper one.'), $isEn?'/en/features/ai-menu':'/ozellikler/yapay-zeka-menu'],
        ['languages', $L('5 Dilde Menü','5-Language Menu'), $L('Turist menüyü telefonunun dilinde görür.','Guests see the menu in their phone\'s language.'), $isEn?'/en/features/multilingual':'/ozellikler/coklu-dil'],
        ['leaf', $L('Kalori & Alerjen','Calorie & Allergen'), $L('Yönetmeliğe uygun besin ve alerjen bilgisi.','Compliant nutrition and allergen info.'), $isEn?'/en/features/calorie-allergen':'/ozellikler/kalori-alerjen'],
        ['printer', $L('Masa QR Kartları','Table QR Cards'), $L('Tam düzenlenebilir, baskıya hazır kartlar.','Fully editable, print-ready cards.'), $isEn?'/en/features/table-cards':'/ozellikler/masa-kartlari'],
        ['bot', $L('Yapay Zekâ Asistan','AI Assistant'), $L('Menünüzü sohbetle yönetin: "Ayran 60 TL yap" — sesli komut dahil.','Manage your menu by chat: "make Ayran 60₺" — voice included.'), $nav['features']],
        ['layout-grid', $L('Seçilebilir Menü Tasarımı','Choosable Menu Themes'), $L('Izgara, vitrin veya klasik düzen; tek tıkla değiştirin.','Grid, showcase or classic layout; switch in one click.'), $nav['features']],
        ['image', $L('Otomatik Ürün Görseli','Automatic Product Photos'), $L('Görseli olmayan ürüne yapay zekâ ya da stok fotoğraf.','AI or stock photos for items without an image.'), $nav['features']],
      ];
      foreach ($feats as $f): ?>
        <a class="fcard" href="<?= $f[3] ?>">
          <span class="ic"><i data-lucide="<?= $f[0] ?>" style="width:21px;height:21px"></i></span>
          <h3><?= e($f[1]) ?></h3>
          <p><?= e($f[2]) ?></p>
        </a>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:26px">
      <a class="lift btn-ghost" href="<?= $nav['features'] ?>" style="height:44px;padding:0 20px;border-radius:12px;display:inline-flex;align-items:center;gap:6px;font-weight:600;text-decoration:none"><?= $L('Tüm özellikler','All features') ?> <i data-lucide="arrow-right" style="width:15px;height:15px"></i></a>
    </div>
  </div>
</section>

<?php if (!empty($faq)): ?>
<!-- SSS — hem kullanıcı hem SEO (FAQ zengin sonuç) için -->
<section class="sec" id="sss" style="padding-top:20px">
  <div class="wrap" style="max-width:820px">
    <div style="text-align:center;max-width:640px;margin:0 auto 30px">
      <span class="kicker-line two"><?= $L('Sık Sorulan Sorular','FAQ') ?></span>
      <h2 style="font-size:clamp(26px,3.6vw,34px);font-weight:800;letter-spacing:-.02em;margin-top:12px"><?= $L('Merak edilenler','Common questions') ?></h2>
    </div>
    <div style="display:flex;flex-direction:column;gap:12px">
      <?php foreach ($faq as $i => [$q, $a]): ?>
      <details class="faq-item"<?= $i === 0 ? ' open' : '' ?>>
        <summary><?= e($q) ?><i data-lucide="chevron-down" class="faq-ic"></i></summary>
        <div class="faq-a"><?= e($a) ?></div>
      </details>
      <?php endforeach; ?>
    </div>
    <p style="text-align:center;margin-top:24px;font-size:15px;color:#78716c">
      <?= $L('Başka sorunuz mu var?','Have another question?') ?>
      <a href="<?= $nav['contact'] ?>" style="color:#c2410c;font-weight:600;text-decoration:none"><?= $L('Bize ulaşın','Contact us') ?></a>
    </p>
  </div>
</section>
<?php endif; ?>
