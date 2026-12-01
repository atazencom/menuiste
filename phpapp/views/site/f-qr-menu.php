<?php /* QR/karekod dijital menü — $L, $isEn, $nav vs. scope'ta */
$lnkNutrition = $isEn ? '/en/features/calorie-allergen' : '/ozellikler/kalori-alerjen';
$lnkLang = $isEn ? '/en/features/multilingual' : '/ozellikler/coklu-dil';
$lnkOrder = $isEn ? '/en/features/table-ordering' : '/ozellikler/masadan-siparis';
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:720px">
      <span class="kicker-line"><?= $L('QR menü','QR menu') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('QR kod ile <span class="d">dijital menü</span>','A <span class="d">digital menu</span> via QR code') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Masadaki karekodu okutan müşteri, saniyeler içinde güncel menünüze ulaşır. Uygulama indirmeden, her telefonda çalışan; fiyat değiştiğinde anında güncellenen bir dijital menü.',
        'Guests scan the QR at the table and reach your up-to-date menu in seconds. A digital menu that works on any phone with no app, and updates instantly when a price changes.'
      ) ?></p>
    </div>
  </div>
</section>

<section class="sec" style="padding-top:8px">
  <div class="wrap prose">
    <?php if ($isEn): ?>
      <h2>What is a QR menu?</h2>
      <p>A QR menu (also called a contactless or digital menu) is your restaurant's menu, published on the web and reached through a QR code. Instead of a printed booklet, each table carries a small code. The guest points their phone camera at it, and the menu opens right in the browser — with photos, categories, current prices and, if you like, calorie and allergen details.</p>
      <p>There is nothing to download and nothing to configure on the guest's side. Modern iPhone and Android cameras read QR codes natively, so the experience is the same for everyone: scan, browse, decide.</p>

      <h2>How it works in three steps</h2>
      <h3>1. Scan the code</h3>
      <p>The guest opens the phone camera and points it at the QR code on the table card or sticker. A link appears; one tap opens your menu.</p>
      <h3>2. Browse the menu</h3>
      <p>Your menu loads instantly in the browser, organised by categories with photos and prices. The guest can switch language, read ingredients, and see what's popular — all without waiting for a waiter.</p>
      <h3>3. Order or call (optional)</h3>
      <p>If you enable ordering, the guest adds items to the cart and sends the order straight to your live board. They can also call a waiter or ask for the bill from the same screen.</p>

      <h2>Why restaurants choose a QR menu</h2>
      <ul>
        <li><strong>No app required.</strong> The menu runs in the browser; guests install nothing and sign up for nothing.</li>
        <li><strong>Works on every phone.</strong> Any modern iPhone or Android reads the code with the built-in camera.</li>
        <li><strong>Instant updates.</strong> Change a price, hide a sold-out item or launch a promo from the panel — the menu reflects it immediately, with no reprints.</li>
        <li><strong>Always clean.</strong> No greasy, torn or outdated menu cards. Your brand looks sharp at every table.</li>
        <li><strong>Lower cost.</strong> You print QR cards once instead of reprinting menus every season.</li>
        <li><strong>Richer content.</strong> Photos, descriptions, multiple languages and nutrition info fit where a paper menu can't.</li>
      </ul>

      <h2>Beyond the basics</h2>
      <p>Because the menu lives online, it can carry far more than a paper card. Guests can view the menu in their own language, and you can display regulation-ready nutrition and allergen details for each dish without cluttering the layout. Everything is managed from one panel and updated in real time.</p>
      <p>A QR menu is also the foundation for table-side ordering: once the guest is already looking at your menu on their phone, letting them order from it is a natural next step that speeds up service and reduces mistakes.</p>
    <?php else: ?>
      <h2>QR menü nedir?</h2>
      <p>QR menü (temassız ya da dijital menü olarak da anılır), restoranınızın internet üzerinde yayımlanan ve bir karekod aracılığıyla ulaşılan menüsüdür. Basılı bir kitapçık yerine her masada küçük bir kod bulunur. Müşteri telefonunun kamerasını koda tutar, menü doğrudan tarayıcıda açılır — fotoğraflar, kategoriler, güncel fiyatlar ve isterseniz kalori ile alerjen bilgileriyle.</p>
      <p>Müşteri tarafında indirilecek bir şey ya da ayar yoktur. Güncel iPhone ve Android kameraları karekodu doğrudan okur; deneyim herkes için aynıdır: okut, incele, karar ver.</p>

      <h2>Üç adımda nasıl çalışır?</h2>
      <h3>1. Kodu okut</h3>
      <p>Müşteri telefon kamerasını açar ve masa kartındaki ya da etiketteki karekoda tutar. Bir bağlantı belirir; tek dokunuşla menünüz açılır.</p>
      <h3>2. Menüyü incele</h3>
      <p>Menünüz tarayıcıda anında yüklenir; kategorilere ayrılmış, fotoğraflı ve fiyatlı bir düzende. Müşteri dili değiştirebilir, içindekileri okuyabilir ve öne çıkan ürünleri görebilir — garson beklemeden.</p>
      <h3>3. Sipariş ver ya da çağır (isteğe bağlı)</h3>
      <p>Sipariş özelliğini açtıysanız müşteri ürünleri sepete ekler ve siparişi doğrudan canlı panonuza gönderir. Aynı ekrandan garson çağırabilir veya hesap isteyebilir.</p>

      <h2>Restoranlar neden QR menü seçiyor?</h2>
      <ul>
        <li><strong>Uygulama gerekmez.</strong> Menü tarayıcıda çalışır; müşteri hiçbir şey indirmez, üyelik açmaz.</li>
        <li><strong>Her telefonda çalışır.</strong> Güncel her iPhone ve Android, kodu yerleşik kamerayla okur.</li>
        <li><strong>Anında güncelleme.</strong> Fiyatı değiştirin, tükenen ürünü gizleyin ya da kampanya başlatın — menü anında yansıtır, yeniden baskı yok.</li>
        <li><strong>Her zaman temiz.</strong> Yağlı, yırtık ya da güncelliğini yitirmiş menü kartı yok. Markanız her masada özenli görünür.</li>
        <li><strong>Daha düşük maliyet.</strong> Menüyü her sezon yeniden basmak yerine QR kartlarını bir kez bastırırsınız.</li>
        <li><strong>Zengin içerik.</strong> Fotoğraflar, açıklamalar, birden çok dil ve besin bilgisi, kağıt menünün sığdıramadığı yere sığar.</li>
      </ul>

      <h2>Temelin ötesinde</h2>
      <p>Menü çevrimiçi olduğundan, kağıt bir karttan çok daha fazlasını taşıyabilir. Müşteriler menüyü kendi dillerinde görebilir; her yemek için yönetmeliğe uygun besin ve alerjen bilgisini düzeni kalabalıklaştırmadan gösterebilirsiniz. Her şey tek panelden yönetilir ve gerçek zamanlı güncellenir.</p>
      <p>QR menü aynı zamanda masadan siparişin temelidir: müşteri zaten menünüzü telefonunda incelerken, oradan sipariş vermesi doğal bir sonraki adımdır — servisi hızlandırır, hataları azaltır.</p>
    <?php endif; ?>
  </div>
</section>

<section class="sec" style="padding-top:10px">
  <div class="wrap">
    <h2 style="font-size:22px;font-weight:800;letter-spacing:-.02em;margin-bottom:16px"><?= $L('İlgili özellikler','Related features') ?></h2>
    <div class="grid-feat">
      <a class="fcard" href="<?= $lnkNutrition ?>">
        <span class="ic"><i data-lucide="leaf" style="width:21px;height:21px"></i></span>
        <h3><?= $L('Kalori & alerjen','Calorie & allergen') ?></h3>
        <p><?= $L('QR menü üzerinden yönetmeliğe uygun besin ve alerjen gösterimi.','Regulation-ready nutrition and allergen display through the QR menu.') ?></p>
      </a>
      <a class="fcard" href="<?= $lnkLang ?>">
        <span class="ic"><i data-lucide="languages" style="width:21px;height:21px"></i></span>
        <h3><?= $L('5 dilde menü','Menu in 5 languages') ?></h3>
        <p><?= $L('Turist QR okuttuğunda menü kendi dilinde açılır.','Guests get the menu in their own language on scan.') ?></p>
      </a>
      <a class="fcard" href="<?= $lnkOrder ?>">
        <span class="ic"><i data-lucide="bell-ring" style="width:21px;height:21px"></i></span>
        <h3><?= $L('Masadan sipariş','Table ordering') ?></h3>
        <p><?= $L('Aynı QR menüden sipariş canlı panoya düşer.','Orders from the same QR menu reach the live board.') ?></p>
      </a>
    </div>
  </div>
</section>
