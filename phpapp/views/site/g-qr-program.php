<?php /* QR menü programı / yazılımı (HowTo) — $L, $isEn, $nav, $faq, $demoUrl scope'ta */
$steps = $isEn ? [
    ['Sign up to the software', 'Apply at menuiste.com.tr and access the cloud-based QR menu software — no download or install. Try free with a 20-minute live demo.'],
    ['Upload the menu', 'Add items manually or upload a photo of your paper menu and let AI extract categories, items and prices automatically.'],
    ['Enrich the menu', 'Add photos, translations in 5 languages and regulation-ready calorie/allergen info; highlight items with tags and a promo banner.'],
    ['Generate QR cards', 'Download and print the print-ready QR card for each table; the guest scans and the menu opens on their phone.'],
    ['Manage from the panel', 'Manage prices, items and orders from the browser; changes show on every table instantly.'],
] : [
    ['Programa kaydolun', 'menuiste.com.tr üzerinden başvurup bulut tabanlı QR menü programına erişin — indirme ya da kurulum yok. 20 dakikalık canlı demoyla ücretsiz deneyin.'],
    ['Menüyü yükleyin', 'Ürünleri elle ekleyin ya da kağıt menünüzün fotoğrafını yükleyip yapay zekânın kategori, ürün ve fiyatları otomatik çıkarmasını sağlayın.'],
    ['Menüyü zenginleştirin', 'Fotoğraf, 5 dilde çeviri ve yönetmeliğe uygun kalori/alerjen bilgisi ekleyin; etiket ve kampanya bandıyla öne çıkarın.'],
    ['QR kartlarını üretin', 'Her masa için baskıya hazır QR kartını indirip bastırın; müşteri okutur, menü telefonunda açılır.'],
    ['Panelden yönetin', 'Fiyat, ürün ve siparişleri tarayıcıdan yönetin; değişiklikler tüm masalarda anında görünür.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Rehber','Guide') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('QR menü <span class="d">programı</span>','QR menu <span class="d">software</span>') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'QR menü programı, menünüzü dijitalleştirip masaya özel QR kodla sunan bir yazılımdır. menüiste bulut tabanlıdır: bilgisayara program kurmaz, tarayıcıdan yönetirsiniz. Kağıt menünüzün fotoğrafını yükleyip yapay zekânın menüyü otomatik kurmasını sağlayabilirsiniz. İşte 5 adımda.',
        'QR menu software digitizes your menu and serves it via a table-specific QR code. menüiste is cloud-based: no install, managed from the browser. Upload a photo of your paper menu and let AI set it up automatically. Here it is in 5 steps.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('5 adımda QR menü programı','QR menu software in 5 steps') ?></h2>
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
      <h2>Cloud software vs. installed program</h2>
      <p>An installed program ties you to one device, needs updates and can break. Cloud-based QR menu software runs in any browser, updates itself and is backed up for you. You log in from a phone, tablet or computer and your menu is always the current one.</p>
      <h2>More than a menu viewer</h2>
      <ul>
        <li><strong>Ordering built in.</strong> Guests order from the table; orders reach your live board with the table number.</li>
        <li><strong>AI setup.</strong> A photo of your paper menu becomes a full digital menu in minutes.</li>
        <li><strong>No hardware.</strong> Nothing to buy, install or maintain.</li>
      </ul>
      <p>Learn <a href="/en/how-to-make-a-qr-menu">how to make a QR menu</a> or see <a href="/en/qr-menu-pricing">QR menu pricing</a>.</p>
    <?php else: ?>
      <h2>Bulut yazılımı, kurulan program karşısında</h2>
      <p>Kurulan bir program sizi tek cihaza bağlar, güncelleme ister ve bozulabilir. Bulut tabanlı QR menü yazılımı her tarayıcıda çalışır, kendini günceller ve sizin için yedeklenir. Telefon, tablet ya da bilgisayardan giriş yaparsınız; menünüz her zaman güncel olandır.</p>
      <h2>Menü görüntüleyiciden fazlası</h2>
      <ul>
        <li><strong>Sipariş dahili.</strong> Müşteri masadan sipariş verir; sipariş masa numarasıyla canlı panonuza ulaşır.</li>
        <li><strong>Yapay zekâ kurulumu.</strong> Kağıt menünüzün fotoğrafı dakikalar içinde tam bir dijital menüye dönüşür.</li>
        <li><strong>Cihaz yok.</strong> Alınacak, kurulacak ya da bakımı yapılacak bir şey yok.</li>
      </ul>
      <p><a href="/qr-menu-nasil-yapilir">QR menü nasıl yapılır</a> yazısını okuyun ya da <a href="/qr-menu-fiyatlari">QR menü fiyatlarını</a> görün.</p>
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
