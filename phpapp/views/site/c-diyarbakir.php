<?php /* Diyarbakır QR menü — $L, $isEn, $nav, $faq, $demoUrl, $t scope'ta */
$cards = $isEn ? [
    ['utensils', 'Kaburga dolması & içli köfte', 'Present stuffed ribs and içli köfte with photos and notes; flag dishes that need pre-ordering.'],
    ['flame', 'Liver at breakfast', 'Diyarbakır liver is famous in the morning; show skewers and portions with onion-parsley service.'],
    ['cake', 'Künefe & burma kadayıf', 'Feature cheese künefe and burma kadayıf in a "local desserts" category to catch the tourist eye.'],
    ['languages', 'Menu for the walls & Hevsel', 'Offer the menu in 5 languages for visitors touring the city walls and Hevsel gardens.'],
] : [
    ['utensils', 'Kaburga dolması & içli köfte', 'Kaburga dolması ve içli köfteyi fotoğraf ve açıklamayla sunun; önceden sipariş isteyenleri işaretleyin.'],
    ['flame', 'Kahvaltıda ciğer', 'Diyarbakır ciğeri sabah meşhurdur; ciğer şiş ve porsiyonu soğan-maydanoz sunumuyla gösterin.'],
    ['cake', 'Künefe & burma kadayıf', 'Peynirli künefe ve burma kadayıfı "yöresel tatlılar" kategorisinde öne çıkarıp turistin gözüne sokun.'],
    ['languages', 'Surlar & Hevsel için menü', 'Surları ve Hevsel bahçelerini gezen ziyaretçi için menüyü 5 dilde sunun.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Yerel · Diyarbakır','Local · Diyarbakır') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Diyarbakır için <span class="d">QR menü</span> sistemi','<span class="d">QR menu</span> system for Diyarbakır') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Diyarbakır mutfağı; emek isteyen kaburga dolması, kahvaltının meşhur ciğeri ve tatlı sofrasının peynirli künefesiyle künefe-kadayıf ustalığıyla anılır. menüiste ile bu yöresel lezzetleri fotoğraf ve açıklamayla tanıtır, surları gezen turiste menüyü 5 dilde sunar ve kalabalık salonlarda masadan sipariş alırsınız.',
        'Diyarbakır\'s cuisine is remembered for its labor-intensive kaburga dolması, the famous liver at breakfast, and the mastery of cheese künefe and burma kadayıf. With menüiste you introduce these local dishes with photos and notes, offer the menu in 5 languages to tourists touring the walls, and take table orders in busy halls.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('Diyarbakır işletmelerine özel faydalar','Benefits for Diyarbakır venues') ?></h2>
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
      <h2>Why Diyarbakır restaurants choose a QR menu</h2>
      <p>Many Diyarbakır signatures are unfamiliar to visitors — kaburga dolması often needs pre-ordering, and no one who hasn't tasted burma kadayıf knows to ask for it. A QR menu with a photo, a short note and a "local" tag turns curiosity into an order, in the guest's own language.</p>
      <h2>Made for local dishes and tourism</h2>
      <ul>
        <li><strong>Notes & tags.</strong> Explain kaburga dolması, içli köfte and meftune, and flag pre-order dishes.</li>
        <li><strong>5-language menu.</strong> Visitors to the walls and Hevsel gardens read the menu in their own language.</li>
        <li><strong>Table ordering.</strong> In the crowded breakfast rush, liver-house guests order from the table, cutting waiter load.</li>
      </ul>
      <p>See <a href="/en/breakfast-menu">breakfast menu examples</a> or browse <a href="/en/restaurant-menu-examples">restaurant menu examples</a>.</p>
    <?php else: ?>
      <h2>Diyarbakır restoranları neden QR menü seçiyor?</h2>
      <p>Diyarbakır\'ın pek çok imza lezzeti ziyaretçiye yabancıdır — kaburga dolması genelde önceden sipariş ister, burma kadayıfı tatmamış kimse sormayı bilmez. Fotoğraf, kısa açıklama ve "yöresel" etiketiyle bir QR menü, merakı — hem de müşterinin kendi dilinde — siparişe çevirir.</p>
      <h2>Yöresel yemekler ve turizm için</h2>
      <ul>
        <li><strong>Açıklama & etiket.</strong> Kaburga dolması, içli köfte ve meftuneyi anlatın; önceden sipariş isteyenleri işaretleyin.</li>
        <li><strong>5 dilde menü.</strong> Surları ve Hevsel bahçelerini gezen ziyaretçi menüyü kendi dilinde okusun.</li>
        <li><strong>Masadan sipariş.</strong> Kalabalık kahvaltı yoğunluğunda ciğerci müşterisi masadan sipariş verir; garson yükü azalır.</li>
      </ul>
      <p><a href="/kahvalti-menusu">Kahvaltı menüsü örnekleri</a> ya da <a href="/restoran-menu-ornekleri">restoran menü örnekleri</a> sayfasına bakın.</p>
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
