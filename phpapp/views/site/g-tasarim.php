<?php /* Rehber: restoran menü tasarımı — $L, $isEn, $nav, $faq, $demoUrl scope'ta */
$tips = $isEn ? [
    ['list-tree', 'Clear categories', 'Group items into obvious sections and order them by the flow of a meal, starters to desserts.'],
    ['star', 'Highlight the profitable', 'Feature high-margin and signature dishes at the top; guests read the first items most.'],
    ['image', 'Appetizing photos', 'Quality photos make choosing easier and lift orders, especially for desserts and mains.'],
    ['type', 'Readable typography', 'Simple fonts, clear prices and enough spacing keep attention on the food, not the clutter.'],
] : [
    ['list-tree', 'Net kategoriler', 'Ürünleri belirgin bölümlere ayırın; başlangıçtan tatlıya, yemeğin akışına göre sıralayın.'],
    ['star', 'Kârlıyı öne çıkarın', 'Kârlı ve imza ürünleri üstte gösterin; müşteri en çok ilk ürünleri okur.'],
    ['image', 'İştah açan fotoğraflar', 'Kaliteli fotoğraf seçimi kolaylaştırır ve siparişi artırır — özellikle tatlı ve ana yemekte.'],
    ['type', 'Okunur tipografi', 'Sade yazı tipi, net fiyat ve yeterli boşluk; dikkat karmaşaya değil yemeğe kalsın.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Rehber','Guide') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Restoran menü <span class="d">tasarımı</span>','Restaurant menu <span class="d">design</span>') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'İyi bir restoran menü tasarımı; net kategoriler, okunur tipografi, kârlı ürünleri öne çıkarma ve iştah açıcı fotoğraflarla satışı destekler. Aşağıda pratik menü tasarım fikirlerini ve bu ilkeleri otomatik uygulayan şık QR menü temalarını bulacaksınız.',
        'Good restaurant menu design supports sales with clear categories, readable typography, highlighting profitable items and appetizing photos. Below are practical menu design ideas and the elegant QR menu themes that apply these principles automatically.'
      ) ?></p>
      <div style="margin-top:24px;display:flex;gap:12px;flex-wrap:wrap">
        <a class="lift btn-primary" href="<?= $nav['contact'] ?>" style="height:48px;padding:0 22px;border-radius:14px;display:inline-flex;align-items:center;gap:8px;font-weight:600;text-decoration:none"><i data-lucide="rocket" style="width:17px;height:17px"></i> <?= $L('Ücretsiz başlayın','Start free') ?></a>
        <a class="lift btn-ghost" href="<?= $demoUrl ?>" style="height:48px;padding:0 22px;border-radius:14px;display:inline-flex;align-items:center;gap:8px;font-weight:600;text-decoration:none"><i data-lucide="scan-line" style="width:17px;height:17px"></i> <?= $L('Demoyu incele','View demo') ?></a>
      </div>
    </div>
  </div>
</section>

<section class="sec" style="padding-top:8px;padding-bottom:24px">
  <div class="wrap">
    <div class="grid-feat">
      <?php foreach ($tips as [$ic, $h, $p]): ?>
      <div class="fcard" style="cursor:default">
        <span class="ic"><i data-lucide="<?= $ic ?>" style="width:21px;height:21px"></i></span>
        <h3><?= e($h) ?></h3>
        <p><?= e($p) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sec" style="padding-top:6px">
  <div class="wrap prose">
    <?php if ($isEn): ?>
      <h2>Design once, change anytime</h2>
      <p>The biggest limit of a printed menu is that a good design is frozen: any change means a reprint. On a digital QR menu you pick an elegant, mobile-friendly theme and adjust the order, photos and prices whenever you like — at no reprint cost. menüiste ships ready themes so your menu looks polished without a designer.</p>
      <h2>Price psychology and photos</h2>
      <p>Simplifying the currency symbol and not lining prices up in a rigid column keeps the guest's eye on the dish rather than the cheapest number. Add a photo to your signatures and high-margin items — you can even generate item images with AI — and put seasonal specials on the promo banner at the top.</p>
      <p>See <a href="/en/features/table-cards">table QR cards</a> for card design, or read <a href="/en/restaurant-menu-examples">restaurant menu examples</a>.</p>
    <?php else: ?>
      <h2>Bir kez tasarlayın, dilediğinizde değiştirin</h2>
      <p>Basılı menünün en büyük sınırı, iyi bir tasarımın donması: her değişiklik yeniden baskı demektir. Dijital QR menüde şık, mobil uyumlu bir tema seçer; sıralamayı, fotoğrafları ve fiyatları istediğiniz zaman düzenlersiniz — yeniden baskı maliyeti olmadan. menüiste hazır temalarla gelir; menünüz tasarımcı olmadan da şık görünür.</p>
      <h2>Fiyat psikolojisi ve fotoğraflar</h2>
      <p>Para birimi simgesini sadeleştirmek ve fiyatları katı bir sütunda hizalamamak, müşterinin gözünü en ucuz rakama değil yemeğe tutar. İmza ve kârlı ürünlerinize fotoğraf ekleyin — ürün görselini yapay zekâ ile bile üretebilirsiniz — ve mevsim spesiyallerini üstteki kampanya bandına koyun.</p>
      <p>Kart tasarımı için <a href="/ozellikler/masa-kartlari">masa QR kartlarına</a> bakın ya da <a href="/restoran-menu-ornekleri">restoran menü örneklerini</a> okuyun.</p>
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
