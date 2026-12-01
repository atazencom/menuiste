<?php /* Rehber: karekod menü — $L, $isEn, $nav, $faq, $demoUrl scope'ta */
$steps = $isEn ? [
    ['Sign up', 'Open your panel in minutes with your business details; try it free with a 20-minute live demo.'],
    ['Add your menu', 'Enter items manually or upload a photo of your paper menu — AI extracts categories, items and prices.'],
    ['Download the code card', 'Get a print-ready QR (karekod) card for each table and print it at 10×15 cm.'],
    ['Guests scan & order', 'Guests scan the code, see the menu in their own language and can order from the table.'],
] : [
    ['Kaydolun', 'İşletme bilgilerinizle panelinizi dakikalar içinde açın; 20 dakikalık canlı demoyla ücretsiz deneyin.'],
    ['Menünüzü ekleyin', 'Ürünleri elle girin ya da kağıt menünüzün fotoğrafını yükleyin — yapay zekâ kategori, ürün ve fiyatları çıkarsın.'],
    ['Karekod kartını indirin', 'Her masa için baskıya hazır karekod kartını alın, 10×15 cm bastırın.'],
    ['Müşteri okutup sipariş versin', 'Müşteriler karekodu okutur, menüyü kendi dilinde görür ve masadan sipariş verebilir.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Rehber','Guide') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Karekod menü <span class="d">nedir, nasıl yapılır?</span>','What is a <span class="d">QR code menu?</span>') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Karekod menü, “QR menü” ile aynı şeydir: müşteriler masadaki karekodu telefonuyla okutarak dijital menüye ulaşır. Karekod, QR kodun Türkçe karşılığıdır. Menü tarayıcıda açılır, uygulama gerekmez. Aşağıda karekod menünün ne olduğunu ve dakikalar içinde nasıl yapılacağını anlattık.',
        'A QR code menu (in Turkish “karekod menü”) is a digital menu guests reach by scanning the code at the table with their phone. “Karekod” is the Turkish word for QR code. The menu opens in the browser; no app is needed. Below is what it is and how to make one in minutes.'
      ) ?></p>
      <div style="margin-top:24px;display:flex;gap:12px;flex-wrap:wrap">
        <a class="lift btn-primary" href="<?= $nav['contact'] ?>" style="height:48px;padding:0 22px;border-radius:14px;display:inline-flex;align-items:center;gap:8px;font-weight:600;text-decoration:none"><i data-lucide="rocket" style="width:17px;height:17px"></i> <?= $L('Ücretsiz başlayın','Start free') ?></a>
        <a class="lift btn-ghost" href="<?= $demoUrl ?>" style="height:48px;padding:0 22px;border-radius:14px;display:inline-flex;align-items:center;gap:8px;font-weight:600;text-decoration:none"><i data-lucide="scan-line" style="width:17px;height:17px"></i> <?= $L('Demoyu incele','View demo') ?></a>
      </div>
    </div>
  </div>
</section>

<section class="sec" style="padding-top:8px">
  <div class="wrap" style="max-width:820px">
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('4 adımda karekod menü','A QR code menu in 4 steps') ?></h2>
    <div style="display:flex;flex-direction:column;gap:14px">
      <?php foreach ($steps as $i => [$sh, $sp]): ?>
      <div style="display:flex;gap:16px;align-items:flex-start;background:#fff;border:1px solid #e7e5e1;border-radius:16px;padding:18px 20px;box-shadow:0 3px 12px rgba(28,25,23,.04)">
        <span style="flex:none;width:38px;height:38px;border-radius:11px;background:rgba(194,65,12,.1);color:#c2410c;display:grid;place-items:center;font-family:Sora,sans-serif;font-weight:800;font-size:17px"><?= $i + 1 ?></span>
        <div>
          <h3 style="font-size:17.5px;font-weight:700;color:#2b2a30;margin-bottom:5px"><?= e($sh) ?></h3>
          <p style="font-size:15px;line-height:1.65;color:#57534e"><?= e($sp) ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sec" style="padding-top:6px">
  <div class="wrap prose">
    <?php if ($isEn): ?>
      <h2>Karekod, QR code — same thing</h2>
      <p>“Karekod” is simply the Turkish term for a QR code, so a karekod menu and a QR menu are identical: the same two-dimensional code and the same digital menu experience. If you searched for “karekod menü,” you are in the right place — menüiste turns your paper menu into a scannable karekod menu with photos, 5 languages and table ordering.</p>
      <h2>What you get beyond the code</h2>
      <p>A karekod menu is more than a link to a PDF. With menüiste the menu updates instantly, opens in the guest's own language, shows calorie and allergen info, and lets guests order from the table — all with no app for the guest and no reprinting when prices change.</p>
      <p>Read <a href="/en/how-to-make-a-qr-menu">how to make a QR menu</a> or see <a href="/en/features/qr-menu">the QR menu feature</a>.</p>
    <?php else: ?>
      <h2>Karekod ve QR kod — aynı şey</h2>
      <p>“Karekod”, QR kodun Türkçe karşılığıdır; dolayısıyla karekod menü ile QR menü aynıdır: aynı iki boyutlu kod, aynı dijital menü deneyimi. “Karekod menü” aradıysanız doğru yerdesiniz — menüiste kağıt menünüzü fotoğraflı, 5 dilli ve masadan siparişli okutulabilir bir karekod menüye çevirir.</p>
      <h2>Kodun ötesinde ne kazanırsınız?</h2>
      <p>Karekod menü, bir PDF'e giden bağlantıdan fazlasıdır. menüiste ile menü anında güncellenir, müşterinin kendi dilinde açılır, kalori ve alerjen bilgisi gösterir ve müşteri masadan sipariş verebilir — üstelik müşteriye uygulama gerekmez, fiyat değişince yeniden baskı yapmazsınız.</p>
      <p><a href="/qr-menu-nasil-yapilir">QR menü nasıl yapılır</a> yazısını okuyun ya da <a href="/ozellikler/qr-menu">QR menü özelliğini</a> görün.</p>
    <?php endif; ?>
  </div>
</section>

<?php if (!empty($faq)): ?>
<section class="sec" id="sss" style="padding-top:6px">
  <div class="wrap" style="max-width:820px">
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:22px"><?= $L('Sık sorulan sorular','FAQ') ?></h2>
    <div style="display:flex;flex-direction:column;gap:12px">
      <?php foreach ($faq as $i => [$q, $a]): ?>
      <details class="faq-item"<?= $i === 0 ? ' open' : '' ?>>
        <summary><?= e($q) ?><i data-lucide="chevron-down" class="faq-ic"></i></summary>
        <div class="faq-a"><?= e($a) ?></div>
      </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
