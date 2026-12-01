<?php /* Rehber: QR menü nasıl yapılır — $L, $isEn, $nav, $faq, $demoUrl scope'ta */
$steps = $isEn ? [
    ['Create a free account', 'Apply with your business details and open your panel in minutes. You can try the real panel free with a 20-minute live demo — no credit card.'],
    ['Add your menu', 'Add categories and items manually, or upload a photo of your paper menu and let AI extract items and prices automatically.'],
    ['Languages, photos & nutrition', 'Translate into up to 5 languages, add item photos, and fill regulation-ready calorie and allergen info with AI help.'],
    ['Design & print QR cards', 'Pick a ready template for each table, edit colors, fonts and layout, then download the 10×15 cm print-ready card and print it.'],
    ['Place & manage orders', 'Put the cards on tables. Guests open the menu via QR and can order from the table; orders reach your live board with the table number.'],
] : [
    ['Ücretsiz hesap açın', 'İşletme bilgilerinizle başvurun, panelinizi dakikalar içinde açın. Gerçek paneli 20 dakikalık canlı demoyla ücretsiz deneyebilirsiniz — kredi kartı gerekmez.'],
    ['Menünüzü ekleyin', 'Kategori ve ürünleri elle ekleyin ya da kağıt menünüzün fotoğrafını yükleyip yapay zekânın ürün ve fiyatları otomatik çıkarmasını sağlayın.'],
    ['Dil, fotoğraf ve besin bilgisi', 'Menünüzü 5 dile çevirin, ürün fotoğrafları ekleyin, yönetmeliğe uygun kalori ve alerjen bilgisini yapay zekâ yardımıyla doldurun.'],
    ['QR kartlarını tasarlayıp yazdırın', 'Her masa için hazır şablon seçin; renk, yazı ve yerleşimi düzenleyip 10×15 cm baskıya hazır kartı indirin ve bastırın.'],
    ['Masalara koyun, siparişleri yönetin', 'Kartları masalara yerleştirin. Müşteriler QR ile menüyü açar; isterse masadan sipariş verir, sipariş masa numarasıyla canlı panonuza düşer.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Rehber','Guide') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('QR menü <span class="d">nasıl yapılır?</span>','<span class="d">How to make</span> a QR menu?') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'QR menü oluşturmak sandığınızdan kolay. Kod ya da tasarım bilgisi gerekmeden, kağıt menünüzü dakikalar içinde dijitale taşıyıp masalarınıza baskıya hazır QR kartları koyabilirsiniz. İşte 5 adımda tamamı.',
        'Making a QR menu is easier than you think. With no coding or design skills, you can move your paper menu to digital in minutes and put print-ready QR cards on your tables. Here is the whole thing in 5 steps.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('5 adımda QR menü','A QR menu in 5 steps') ?></h2>
    <div style="display:flex;flex-direction:column;gap:14px">
      <?php foreach ($steps as $i => [$sh, $sp]): ?>
      <div style="display:flex;gap:16px;align-items:flex-start;background:#fff;border:1px solid #e7e5e1;border-radius:16px;padding:18px 20px;box-shadow:0 3px 12px rgba(28,25,23,.04)" class="fcard-step">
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
      <h2>How much does it cost and how long does it take?</h2>
      <p>Going live typically takes 15–30 minutes; using the AI photo import cuts the menu-entry part to a few minutes. menüiste costs ₺699/mo (Standard) or ₺999/mo (Professional) — no setup fee and no order commission, and you can cancel anytime. You only print the QR cards once; the code never changes when you update prices.</p>
      <h2>What to get right from the start</h2>
      <ul>
        <li><strong>Good photos.</strong> Clear item photos noticeably lift orders — add them where you can.</li>
        <li><strong>Languages.</strong> If you serve tourists, enable English and other languages so the menu opens in the guest's own language.</li>
        <li><strong>Calorie &amp; allergen info.</strong> Fill it in once (AI helps) to stay compliant and build trust.</li>
        <li><strong>Table-specific QR.</strong> Use a unique code per table so orders arrive with the correct table number.</li>
      </ul>
      <p>Want the details on each capability? See <a href="/en/features/qr-menu">the QR menu</a>, <a href="/en/features/table-ordering">table ordering</a> and <a href="/en/pricing">pricing</a>.</p>
    <?php else: ?>
      <h2>Ne kadar sürer, ne kadara mal olur?</h2>
      <p>Yayına almak genelde 15–30 dakikadır; yapay zekâ ile fotoğraftan menü aktarımı, ürün girişini birkaç dakikaya indirir. menüiste Standart 699 ₺/ay, Profesyonel 999 ₺/ay\'dır — kurulum ücreti ve sipariş komisyonu yoktur, dilediğiniz zaman iptal edebilirsiniz. QR kartlarını bir kez bastırırsınız; fiyat güncellediğinizde kod değişmez.</p>
      <h2>Baştan doğru yapılması gerekenler</h2>
      <ul>
        <li><strong>İyi fotoğraflar.</strong> Net ürün fotoğrafları siparişi belirgin biçimde artırır — mümkün olan her yere ekleyin.</li>
        <li><strong>Diller.</strong> Turist ağırlıyorsanız İngilizce ve diğer dilleri açın; menü müşterinin kendi dilinde açılsın.</li>
        <li><strong>Kalori &amp; alerjen bilgisi.</strong> Bir kez doldurun (yapay zekâ yardımcı olur); hem yönetmeliğe uyun hem güven verin.</li>
        <li><strong>Masaya özel QR.</strong> Her masaya ayrı kod kullanın ki siparişler doğru masa numarasıyla gelsin.</li>
      </ul>
      <p>Her özelliğin ayrıntısı için: <a href="/ozellikler/qr-menu">QR menü</a>, <a href="/ozellikler/masadan-siparis">masadan sipariş</a> ve <a href="/fiyatlandirma">fiyatlandırma</a>.</p>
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
