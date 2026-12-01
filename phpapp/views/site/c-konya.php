<?php /* Konya QR menü — $L, $isEn, $nav, $faq, $demoUrl, $t scope'ta */
$cards = $isEn ? [
    ['pizza', 'Etli ekmek by size', 'Show Konya\'s signature etli ekmek by half/full with a photo; a long, tempting shot lifts orders.'],
    ['flame', 'Oven kebab, served hot', 'List fırın kebabı by portion; when it leaves the oven, staff deliver it to the right table fast.'],
    ['landmark', 'Mevlana tourism', 'Offer the menu in 5 languages for the many visitors during Şeb-i Arus and shrine season.'],
    ['shopping-cart', 'Table ordering', 'Guests scan and order; the order reaches the kitchen with the table number, cutting mix-ups.'],
] : [
    ['pizza', 'Boyuna göre etli ekmek', 'Konya\'nın imzası etli ekmeği yarım/tam fotoğrafla gösterin; uzun ve iştah açan kare siparişi artırır.'],
    ['flame', 'Sıcak servis fırın kebabı', 'Fırın kebabını porsiyonla listeleyin; fırından çıkınca personel doğru masaya hızlı ulaştırsın.'],
    ['landmark', 'Mevlana turizmi', 'Şeb-i Arus ve türbe sezonundaki çok sayıda ziyaretçi için menüyü 5 dilde sunun.'],
    ['shopping-cart', 'Masadan sipariş', 'Müşteri okutur, sipariş verir; sipariş masa numarasıyla mutfağa ulaşır, karışıklık azalır.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Yerel · Konya','Local · Konya') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Konya için <span class="d">QR menü</span> sistemi','<span class="d">QR menu</span> system for Konya') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Konya mutfağı; tandırdan çıkan uzun etli ekmeği, sıcak servis fırın kebabı ve tatlı sofrasındaki Mevlana şekeriyle bilinir. menüiste ile bu lezzetleri fotoğrafla öne çıkarır, Mevlana Türbesi\'ni ziyaret eden turiste menüyü 5 dilde sunar ve kalabalık lokantalarda masadan sipariş alırsınız.',
        'Konya\'s cuisine is known for its long etli ekmek from the tandır, hot oven kebab and Mevlana candy on the dessert table. With menüiste you feature these with photos, offer the menu in 5 languages to visitors of the Mevlana Shrine, and take table orders in busy eateries.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('Konya işletmelerine özel faydalar','Benefits for Konya venues') ?></h2>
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
      <h2>Why Konya restaurants choose a QR menu</h2>
      <p>Etli ekmek and oven kebab are best sold with a photo and a clear size; a tempting shot of the long etli ekmek does more than a paper line. And with Mevlana visitors arriving year-round, a menu that opens in the guest's own language turns curiosity into an order.</p>
      <h2>Made for signature dishes and tourism</h2>
      <ul>
        <li><strong>Size and portion.</strong> Show half/full etli ekmek and kebab portions with clear prices.</li>
        <li><strong>5-language menu.</strong> Şeb-i Arus and shrine visitors read the menu in their own language.</li>
        <li><strong>Hot service.</strong> Table-numbered orders reach the kitchen so oven kebab is delivered right.</li>
      </ul>
      <p>See <a href="/en/menu-with-photos">a menu with photos</a> or browse <a href="/en/restaurant-menu-examples">restaurant menu examples</a>.</p>
    <?php else: ?>
      <h2>Konya lokantaları neden QR menü seçiyor?</h2>
      <p>Etli ekmek ve fırın kebabı, fotoğraf ve net boyla en iyi satar; uzun etli ekmeğin iştah açan bir karesi, kağıttaki bir satırdan fazlasını yapar. Üstelik Mevlana ziyaretçileri yıl boyu geldiği için, müşterinin kendi dilinde açılan menü merakı siparişe çevirir.</p>
      <h2>İmza yemekler ve turizm için</h2>
      <ul>
        <li><strong>Boy ve porsiyon.</strong> Yarım/tam etli ekmeği ve kebap porsiyonlarını net fiyatla gösterin.</li>
        <li><strong>5 dilde menü.</strong> Şeb-i Arus ve türbe ziyaretçisi menüyü kendi dilinde okusun.</li>
        <li><strong>Sıcak servis.</strong> Masa numaralı siparişler mutfağa ulaşır; fırın kebabı doğru servis edilir.</li>
      </ul>
      <p><a href="/gorselli-menu">Görselli menü</a> sayfasına bakın ya da <a href="/restoran-menu-ornekleri">restoran menü örnekleri</a> sayfasını inceleyin.</p>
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
