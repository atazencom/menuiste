<?php /* Rehber: menü fiyat listesi oluşturma (HowTo) — $L, $isEn, $nav, $faq, $demoUrl scope'ta */
$steps = $isEn ? [
    ['Create a free account', 'Apply with your business details and open your panel in minutes. Try the panel free with a 20-minute live demo — no credit card.'],
    ['Add items and prices', 'Sort items into categories and enter prices, or upload a photo of your paper price list and let AI extract items and prices automatically.'],
    ['Set currency and languages', 'Choose the currency and translate your price list into up to 5 languages; prices stay consistent across all of them.'],
    ['Publish as a QR card', 'Download the print-ready QR card for each table; guests scan and see your current price list in their own language.'],
    ['Keep prices current', 'On an increase or discount, edit the price once; the menu updates instantly on every table with no reprinting.'],
] : [
    ['Ücretsiz hesap açın', 'İşletme bilgilerinizle başvurun, panelinizi dakikalar içinde açın. Paneli 20 dakikalık canlı demoyla ücretsiz deneyin — kredi kartı gerekmez.'],
    ['Ürünleri ve fiyatları ekleyin', 'Ürünleri kategorilere ayırıp fiyatlarını girin ya da kağıt fiyat listenizin fotoğrafını yükleyip yapay zekânın ürün ve fiyatları otomatik çıkarmasını sağlayın.'],
    ['Para birimi ve dilleri ayarlayın', 'Para birimini seçin ve fiyat listenizi 5 dile kadar çevirin; fiyatlar tüm dillerde tutarlı görünür.'],
    ['QR kart olarak yayınlayın', 'Her masa için baskıya hazır QR kartını indirin; müşteriler okutup güncel fiyat listenizi kendi dilinde görür.'],
    ['Fiyatları güncel tutun', 'Zam ya da indirimde fiyatı bir kez düzenleyin; menü tüm masalarda anında güncellenir, yeniden baskı yok.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Rehber','Guide') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Menü fiyat listesi <span class="d">oluşturma</span>','<span class="d">Create</span> a price list menu') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Menü fiyat listesi oluşturmak sandığınızdan basit. Ürünleri ve fiyatları ekler, para birimini ve dilleri seçer ve baskıya hazır QR kartını dakikalar içinde indirirsiniz. En güzeli: zam ya da indirimde fiyatı bir kez düzenlersiniz, yeniden baskı gerekmez. İşte 5 adımda.',
        'Creating a price list menu is simpler than you think. Add items and prices, pick the currency and languages and download a print-ready QR card in minutes. Best of all: on a change you edit a price once, with no reprinting. Here it is in 5 steps.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('5 adımda fiyat listesi','A price list in 5 steps') ?></h2>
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
      <h2>Paper price list vs a digital one</h2>
      <p>A paper price list has to be re-designed and reprinted on every increase — and it is often out of date the moment it is printed. A digital price list on a QR menu stays current: you edit a price once and every table sees it in seconds. There is no print cost and no wear.</p>
      <h2>Getting the price list right</h2>
      <ul>
        <li><strong>One source of truth.</strong> Edit the price in the panel; it reflects everywhere instantly.</li>
        <li><strong>Clean display.</strong> Themes place prices in a balanced way so attention stays on the item.</li>
        <li><strong>Multi-language, consistent prices.</strong> The currency and figures stay the same across 5 languages.</li>
      </ul>
      <p>See <a href="/en/menu-template">menu templates</a> or read <a href="/en/create-online-menu">how to create an online menu</a>.</p>
    <?php else: ?>
      <h2>Kağıt fiyat listesi mi, dijital mi?</h2>
      <p>Kağıt fiyat listesi her zamda yeniden tasarlanıp bastırılmalıdır — üstelik çoğu zaman basıldığı an güncelliğini yitirir. QR menüdeki dijital fiyat listesi güncel kalır: fiyatı bir kez düzenlersiniz, tüm masalar saniyeler içinde görür. Baskı maliyeti ve yıpranma yoktur.</p>
      <h2>Fiyat listesini doğru kurmak</h2>
      <ul>
        <li><strong>Tek doğru kaynak.</strong> Fiyatı panelde düzenleyin; her yerde anında yansır.</li>
        <li><strong>Sade gösterim.</strong> Temalar fiyatları dengeli yerleştirir; dikkat üründe kalır.</li>
        <li><strong>Çok dil, tutarlı fiyat.</strong> Para birimi ve rakamlar 5 dilde aynı kalır.</li>
      </ul>
      <p><a href="/menu-sablonu">Menü şablonlarına</a> bakın ya da <a href="/online-menu-olusturma">online menü oluşturma</a> yazısını okuyun.</p>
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
