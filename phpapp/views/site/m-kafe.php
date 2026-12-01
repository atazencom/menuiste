<?php /* Kafe menü örnekleri — $L, $isEn, $nav, $faq, $demoUrl, $t scope'ta */
$cats = $isEn ? [
    ['coffee', 'Hot coffees', 'Espresso, Americano, latte, cappuccino, flat white, mocha and Turkish coffee.'],
    ['glass-water', 'Cold coffees & drinks', 'Iced latte, cold brew, frappé, lemonade, iced tea and seasonal coolers.'],
    ['cake-slice', 'Desserts', 'Cheesecake, brownie, San Sebastián, tiramisu and cookies — the section photos sell best.'],
    ['sandwich', 'Snacks & light bites', 'Toasties, bagels, sandwiches, quiche and breakfast plates for the morning crowd.'],
] : [
    ['coffee', 'Sıcak kahveler', 'Espresso, americano, latte, cappuccino, flat white, mocha ve Türk kahvesi.'],
    ['glass-water', 'Soğuk kahve & içecekler', 'Ice latte, cold brew, frappe, limonata, ice tea ve mevsimlik serinleticiler.'],
    ['cake-slice', 'Tatlılar', 'Cheesecake, brownie, San Sebastian, tiramisu ve kurabiyeler — fotoğrafı en çok satan bölüm.'],
    ['sandwich', 'Atıştırmalıklar', 'Tostlar, bagel, sandviç, kiş ve sabah tabakları; kahvaltı akışını karşılar.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Menü örnekleri · Kafe','Menu examples · Café') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Kafe menü örnekleri ve <span class="d">fikirleri</span>','Café menu examples and <span class="d">ideas</span>') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'İyi bir kafe menüsü; kahveleri, tatlıları ve atıştırmalıkları net kategorilere ayırır, iştah açıcı fotoğraflarla destekler. Aşağıda örnek kategori düzenini ve bu menüyü dakikalar içinde güncellenebilir bir QR menüye nasıl taşıyacağınızı anlattık.',
        'A good café menu splits coffees, desserts and snacks into clear categories, backed by appetizing photos. Below is an example category layout and how to move it to an updatable QR menu in minutes.'
      ) ?></p>
      <div style="margin-top:24px;display:flex;gap:12px;flex-wrap:wrap">
        <a class="lift btn-primary" href="<?= $nav['contact'] ?>" style="height:48px;padding:0 22px;border-radius:14px;display:inline-flex;align-items:center;gap:8px;font-weight:600;text-decoration:none"><i data-lucide="rocket" style="width:17px;height:17px"></i> <?= e($t('nav_start')) ?></a>
        <a class="lift btn-ghost" href="<?= $demoUrl ?>" style="height:48px;padding:0 22px;border-radius:14px;display:inline-flex;align-items:center;gap:8px;font-weight:600;text-decoration:none"><i data-lucide="scan-line" style="width:17px;height:17px"></i> <?= $L('Demoyu incele','View demo') ?></a>
      </div>
    </div>
  </div>
</section>

<section class="sec" style="padding-top:8px">
  <div class="wrap" style="max-width:820px">
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('Örnek kafe menüsü kategorileri','Example café menu categories') ?></h2>
    <div style="display:flex;flex-direction:column;gap:14px">
      <?php foreach ($cats as [$ic, $h, $p]): ?>
      <div style="display:flex;gap:16px;align-items:flex-start;background:#fff;border:1px solid #e7e5e1;border-radius:16px;padding:18px 20px;box-shadow:0 3px 12px rgba(28,25,23,.04)">
        <span style="flex:none;width:40px;height:40px;border-radius:11px;background:rgba(194,65,12,.1);color:#c2410c;display:grid;place-items:center"><i data-lucide="<?= $ic ?>" style="width:20px;height:20px"></i></span>
        <div>
          <h3 style="font-size:17.5px;font-weight:700;color:#2b2a30;margin-bottom:5px"><?= e($h) ?></h3>
          <p style="font-size:15px;line-height:1.65;color:#57534e"><?= e($p) ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sec" style="padding-top:6px">
  <div class="wrap prose">
    <?php if ($isEn): ?>
      <h2>From a paper menu to a QR menu</h2>
      <p>You do not need to redesign anything from scratch. Upload a photo of your current café menu and menüiste's AI extracts the categories, items and prices; you review, add photos and you are live the same day. When you sell out a cake or change a price, you edit it once and the menu updates on every table — no reprinting.</p>
      <h2>What makes a café menu convert</h2>
      <ul>
        <li><strong>Photos on desserts and signature drinks.</strong> They noticeably lift orders where the choice is emotional.</li>
        <li><strong>A promo banner.</strong> Put the coffee of the day or a seasonal special at the very top so guests see it on scan.</li>
        <li><strong>Languages for tourists.</strong> The menu opens in the guest's own language across 5 languages.</li>
      </ul>
      <p>See how it works on <a href="/en/solutions/cafes">the café solution page</a>, or read <a href="/en/how-to-make-a-qr-menu">how to make a QR menu</a> step by step.</p>
    <?php else: ?>
      <h2>Kağıt menüden QR menüye</h2>
      <p>Hiçbir şeyi sıfırdan tasarlamanıza gerek yok. Mevcut kafe menünüzün fotoğrafını yükleyin; menüiste yapay zekâsı kategorileri, ürünleri ve fiyatları çıkarsın. Gözden geçirin, fotoğrafları ekleyin ve aynı gün yayına geçin. Bir tatlı tükendiğinde ya da fiyat değiştiğinde bir kez düzenlersiniz; menü tüm masalarda güncellenir, yeniden baskı yok.</p>
      <h2>Kafe menüsünü satışa çeviren detaylar</h2>
      <ul>
        <li><strong>Tatlı ve imza içeceklerde fotoğraf.</strong> Seçimin duygusal olduğu yerde siparişi belirgin artırır.</li>
        <li><strong>Kampanya bandı.</strong> Günün kahvesini ya da mevsim spesiyalini en üste koyun; müşteri QR okutur okutmaz görsün.</li>
        <li><strong>Turist için diller.</strong> Menü, 5 dil arasında müşterinin kendi dilinde açılır.</li>
      </ul>
      <p>Nasıl çalıştığını <a href="/cozumler/kafe">kafe çözüm sayfasında</a> görün ya da adım adım <a href="/qr-menu-nasil-yapilir">QR menü nasıl yapılır</a> yazısını okuyun.</p>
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
