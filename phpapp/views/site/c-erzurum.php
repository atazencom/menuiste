<?php /* Erzurum QR menü — $L, $isEn, $nav, $faq, $demoUrl, $t scope'ta */
$cards = $isEn ? [
    ['flame', 'Cağ kebab, front and center', 'Feature Erzurum\'s signature cağ kebab with a photo and show per-skewer and portion prices clearly.'],
    ['cake', 'Kadayıf dolması & local sweets', 'Present kadayıf dolması, kete and other treats with short notes so tourists know what to order.'],
    ['snowflake', 'Ski-season ordering', 'When Palandöken fills halls, guests order extras from the table; it reaches the kitchen with the table number.'],
    ['languages', 'Menu for ski tourists', 'Offer the menu in 5 languages so visitors read it in their own language on scan.'],
] : [
    ['flame', 'Cağ kebabı öne çıksın', 'Erzurum\'un imzası cağ kebabını fotoğrafla öne çıkarın; şiş ve porsiyon fiyatını net gösterin.'],
    ['cake', 'Kadayıf dolması & yöresel tatlı', 'Kadayıf dolması, kete ve diğer lezzetleri kısa açıklamayla sunun ki turist ne söyleyeceğini bilsin.'],
    ['snowflake', 'Kayak sezonu siparişi', 'Palandöken salonları doldurunca müşteri ekstraları masadan ister; mutfağa masa numarasıyla ulaşır.'],
    ['languages', 'Kayak turistine menü', 'Menüyü 5 dilde sunun; ziyaretçi QR okutunca menüyü kendi dilinde görür.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Yerel · Erzurum','Local · Erzurum') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Erzurum için <span class="d">QR menü</span> sistemi','<span class="d">QR menu</span> system for Erzurum') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Erzurum mutfağı, şişte pişen cağ kebabı ve tatlı sofrasının başköşesindeki kadayıf dolmasıyla anılır. menüiste ile bu yöresel lezzetleri fotoğraf ve açıklamayla öne çıkarır, Palandöken kayak sezonunda dolan salonlarda masadan sipariş alıp menünüzü 5 dilde turiste sunarsınız.',
        'Erzurum\'s cuisine is defined by cağ kebab grilled on skewers and kadayıf dolması at the head of the dessert table. With menüiste you feature these local dishes with photos and notes, take table orders in halls that fill during the Palandöken ski season, and offer your menu to tourists in 5 languages.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('Erzurum işletmelerine özel faydalar','Benefits for Erzurum venues') ?></h2>
    <div style="display:flex;flex-direction:column;gap:14px">
      <?php foreach ($cards as [$ic, $h, $p]): ?>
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
      <h2>Why Erzurum kebab houses choose a QR menu</h2>
      <p>Cağ kebab is ordered by the skewer and served with lavash, onion and sumac — details a photo and a clear price explain far better than a paper line. Add short notes for kadayıf dolması and other local sweets, and ski tourists at Palandöken know exactly what to try.</p>
      <h2>Made for winter tourism</h2>
      <ul>
        <li><strong>Per-skewer pricing.</strong> Show cağ kebab by skewer and portion so the check is clear.</li>
        <li><strong>5-language menu.</strong> Visitors read the menu in their own language the moment they scan.</li>
        <li><strong>Table ordering.</strong> On busy evenings guests order extras from the table with a sound alert to the kitchen.</li>
      </ul>
      <p>See <a href="/en/features/multilingual">the 5-language menu</a> or read <a href="/en/how-to-make-a-qr-menu">how to make a QR menu</a>.</p>
    <?php else: ?>
      <h2>Erzurum kebap salonları neden QR menü seçiyor?</h2>
      <p>Cağ kebabı şişle sipariş edilir; yanında lavaş, soğan ve sumakla sunulur — bunu bir fotoğraf ve net fiyat, kağıttaki bir satırdan çok daha iyi anlatır. Kadayıf dolması ve diğer yöresel tatlılara kısa açıklama ekleyin; Palandöken\'e gelen kayak turisti tam olarak neyi deneyeceğini bilsin.</p>
      <h2>Kış turizmi için tasarlandı</h2>
      <ul>
        <li><strong>Şiş bazında fiyat.</strong> Cağ kebabını şiş ve porsiyonla gösterin; hesap net olsun.</li>
        <li><strong>5 dilde menü.</strong> Ziyaretçi QR okutur okutmaz menüyü kendi dilinde okur.</li>
        <li><strong>Masadan sipariş.</strong> Yoğun akşamlarda müşteri ekstraları masadan ister; mutfağa sesli bildirim düşer.</li>
      </ul>
      <p><a href="/ozellikler/coklu-dil">5 dilde menü</a> özelliğine bakın ya da <a href="/qr-menu-nasil-yapilir">QR menü nasıl yapılır</a> yazısını okuyun.</p>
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
