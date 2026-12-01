<?php /* Rehber: QR kod menü oluşturma — $L, $isEn, $nav, $faq, $demoUrl scope'ta */
$steps = $isEn ? [
    ['Create a free account', 'Apply with your business details and open your panel in minutes. Try the real panel free with a 20-minute live demo — no credit card.'],
    ['Add your menu', 'Enter categories and items manually, or upload a photo of your paper menu and let AI extract items and prices automatically.'],
    ['Generate the QR code', 'menüiste auto-generates a fixed QR code per table. Update content anytime; the code never changes, so you never reprint.'],
    ['Design the QR card', 'Pick a ready template, edit colors, fonts and text, then download the 10×15 cm print-ready card.'],
    ['Place & go live', 'Put the cards on tables. Guests scan, see the menu in their language and can order from the table.'],
] : [
    ['Ücretsiz hesap açın', 'İşletme bilgilerinizle başvurun, panelinizi dakikalar içinde açın. Gerçek paneli 20 dakikalık canlı demoyla ücretsiz deneyin — kredi kartı gerekmez.'],
    ['Menünüzü ekleyin', 'Kategori ve ürünleri elle girin ya da kağıt menünüzün fotoğrafını yükleyip yapay zekânın ürün ve fiyatları otomatik çıkarmasını sağlayın.'],
    ['QR kodunu üretin', 'menüiste her masa için sabit bir QR kod otomatik üretir. İçeriği istediğiniz zaman güncelleyin; kod değişmez, yeniden basmazsınız.'],
    ['QR kartını tasarlayın', 'Hazır şablon seçin; renk, yazı tipi ve metinleri düzenleyip 10×15 cm baskıya hazır kartı indirin.'],
    ['Masalara koyun, yayına geçin', 'Kartları masalara yerleştirin. Müşteriler okutur, menüyü kendi dilinde görür ve isterse masadan sipariş verir.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Rehber','Guide') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('QR kod menü <span class="d">oluşturma</span>','<span class="d">Create</span> a QR code menu') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'QR kod menü oluşturmak sandığınızdan basit. Kod ya da tasarım bilgisi gerekmeden menünüzü ekler, her masa için sabit bir QR kod üretir ve baskıya hazır kartları dakikalar içinde indirirsiniz. İşte 5 adımda tamamı — ücretsiz deneyebilirsiniz.',
        'Creating a QR code menu is simpler than you think. With no coding or design skills, you add your menu, generate a fixed QR code per table and download print-ready cards in minutes. Here it is in 5 steps — and you can try it free.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('5 adımda QR kod menü','A QR code menu in 5 steps') ?></h2>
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
      <h2>Free generator vs a real QR code menu</h2>
      <p>A free QR code generator makes a code that points to a static PDF — it never updates and offers no ordering, languages or compliance. A real QR code menu like menüiste stays fixed while the content behind it changes anytime, so you edit a price once and every table sees it. You only print the cards once.</p>
      <h2>Getting the QR code right</h2>
      <ul>
        <li><strong>One code per table.</strong> Use a table-specific code so orders arrive with the correct table number.</li>
        <li><strong>10×15 cm print.</strong> This size scans comfortably from any phone camera.</li>
        <li><strong>Don't reprint on updates.</strong> The code is fixed; only the menu behind it changes.</li>
      </ul>
      <p>Want it in more detail? Read <a href="/en/how-to-make-a-qr-menu">how to make a QR menu</a> or see <a href="/en/free-qr-menu">whether a free QR menu is really free</a>.</p>
    <?php else: ?>
      <h2>Ücretsiz jeneratör mü, gerçek QR kod menü mü?</h2>
      <p>Ücretsiz bir QR kod üreticisi, statik bir PDF'e giden kod oluşturur — güncellenmez, sipariş, dil ya da uyum sunmaz. menüiste gibi gerçek bir QR kod menüde kod sabit kalır, arkasındaki içerik istediğiniz zaman değişir; fiyatı bir kez düzenlersiniz, tüm masalar görür. Kartları yalnızca bir kez basarsınız.</p>
      <h2>QR kodu doğru kurmak</h2>
      <ul>
        <li><strong>Her masaya bir kod.</strong> Masaya özel kod kullanın ki siparişler doğru masa numarasıyla gelsin.</li>
        <li><strong>10×15 cm baskı.</strong> Bu boyut her telefon kamerasından rahat okutulur.</li>
        <li><strong>Güncellemede baskı yok.</strong> Kod sabittir; yalnızca arkasındaki menü değişir.</li>
      </ul>
      <p>Daha ayrıntılı ister misiniz? <a href="/qr-menu-nasil-yapilir">QR menü nasıl yapılır</a> yazısını okuyun ya da <a href="/ucretsiz-qr-menu">ücretsiz QR menü gerçekten bedava mı</a> bakın.</p>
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
