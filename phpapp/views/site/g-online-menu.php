<?php /* Rehber: online menü oluşturma (HowTo) — $L, $isEn, $nav, $faq, $demoUrl scope'ta */
$steps = $isEn ? [
    ['Sign up online', 'Apply at menuiste.com.tr and open your panel in minutes. Try the panel free with a 20-minute live demo — no setup, no hardware.'],
    ['Add your menu online', 'Enter categories and items manually, or upload a photo of your paper menu and let AI extract items and prices automatically.'],
    ['Add photos, languages and info', 'Add item photos, translate the menu into up to 5 languages and fill regulation-ready calorie/allergen info with AI help.'],
    ['Publish via QR and link', 'Your menu is ready as a web link and QR cards for tables; share the link and print the cards.'],
    ['Keep it current', 'Change items, prices and photos anytime; the online menu and every table update instantly.'],
] : [
    ['İnternetten kaydolun', 'menuiste.com.tr üzerinden başvurun ve panelinizi dakikalar içinde açın. Paneli 20 dakikalık canlı demoyla ücretsiz deneyin — kurulum ve cihaz yok.'],
    ['Menünüzü çevrimiçi ekleyin', 'Kategori ve ürünleri elle girin ya da kağıt menünüzün fotoğrafını yükleyip yapay zekânın ürün ve fiyatları otomatik çıkarmasını sağlayın.'],
    ['Fotoğraf, dil ve bilgileri ekleyin', 'Ürün fotoğrafları ekleyin, menüyü 5 dile kadar çevirin ve yönetmeliğe uygun kalori/alerjen bilgilerini yapay zekâ yardımıyla doldurun.'],
    ['QR ve bağlantı ile yayınlayın', 'Menünüz bir web bağlantısı ve masalar için QR kart olarak hazır olur; bağlantıyı paylaşın, kartları bastırın.'],
    ['Güncel tutun', 'Ürün, fiyat ve fotoğrafları istediğiniz zaman değiştirin; online menü ve tüm masalar anında güncellenir.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Rehber','Guide') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Online menü <span class="d">oluşturma</span>','<span class="d">Create</span> an online menu') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Online menü oluşturmak için program kurmanıza ya da cihaz almanıza gerek yok. İnternetten kaydolur, menünüzü ekler (yapay zekâ fotoğraftan okur) ve QR kod ya da bağlantı olarak paylaşırsınız. Çoğu işletme menüsünü 15–30 dakikada internette yayına alır. İşte 5 adımda.',
        'To create an online menu you do not install software or buy hardware. You sign up online, add your menu (AI reads it from a photo) and share it as a QR code or link. Most businesses publish online in 15–30 minutes. Here it is in 5 steps.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('5 adımda online menü','An online menu in 5 steps') ?></h2>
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
      <h2>Sharing your online menu</h2>
      <p>Your menu lives on a web link and a QR code per table. Share the link on Instagram, your Google business profile or in messages, and place the QR cards on tables so guests reach the same menu in the room. There is nothing to download for you or your guests.</p>
      <h2>Why online beats a static PDF</h2>
      <ul>
        <li><strong>Always current.</strong> Edit once; the online menu and every table update instantly.</li>
        <li><strong>Ordering built in.</strong> Guests can order from the table, not just look.</li>
        <li><strong>5 languages.</strong> The menu opens in the guest's own language on scan.</li>
      </ul>
      <p>Read <a href="/en/create-a-price-list-menu">how to create a price list</a> or <a href="/en/how-to-make-a-qr-menu">how to make a QR menu</a>.</p>
    <?php else: ?>
      <h2>Online menünüzü paylaşmak</h2>
      <p>Menünüz bir web bağlantısında ve her masa için bir QR kodda yaşar. Bağlantıyı Instagram'da, Google işletme profilinizde ya da mesajla paylaşın; QR kartları masalara koyun ki konuklar mekânda da aynı menüye ulaşsın. Ne sizin ne de müşterinin indireceği bir şey vardır.</p>
      <h2>Online, statik PDF'i neden geçer?</h2>
      <ul>
        <li><strong>Her zaman güncel.</strong> Bir kez düzenlersiniz; online menü ve tüm masalar anında güncellenir.</li>
        <li><strong>Sipariş dahili.</strong> Müşteri yalnızca bakmakla kalmaz, masadan sipariş verebilir.</li>
        <li><strong>5 dil.</strong> Menü, okutunca müşterinin kendi dilinde açılır.</li>
      </ul>
      <p><a href="/menu-fiyat-listesi-olusturma">Fiyat listesi oluşturma</a> ya da <a href="/qr-menu-nasil-yapilir">QR menü nasıl yapılır</a> yazısını okuyun.</p>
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
