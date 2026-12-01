<?php /* İstanbul QR menü — $L, $isEn, $nav, $faq, $demoUrl, $t scope'ta */
$cards = $isEn ? [
    ['languages', '5-language tourist menu', 'From Sultanahmet to Beyoğlu, guests scan and read the menu in Turkish, English, German, Russian or Arabic.'],
    ['fish', 'Fish houses & meyhanes', 'Show the catch of the day and mezes with photos; update seasonal prices in one tap, no reprinting.'],
    ['utensils', 'Kebab & world cuisine', 'From kebab spots to sushi and Italian, organize any concept into clear, photo-rich categories.'],
    ['shopping-cart', 'Table ordering in the rush', 'When Bosphorus terraces fill up, guests order from the table; it reaches the kitchen with the table number.'],
] : [
    ['languages', '5 dilde turist menüsü', 'Sultanahmet\'ten Beyoğlu\'na turist QR okutur, menüyü Türkçe, İngilizce, Almanca, Rusça ya da Arapça okur.'],
    ['fish', 'Balıkçılar & meyhaneler', 'Günün balığını ve mezeleri fotoğrafla gösterin; mevsimlik fiyatı tek tıkla güncelleyin, yeniden baskı yok.'],
    ['utensils', 'Kebap & dünya mutfağı', 'Kebapçıdan suşiye, İtalyandan ev yemeğine her konsepti net, fotoğraflı kategorilere dizin.'],
    ['shopping-cart', 'Yoğunlukta masadan sipariş', 'Boğaz terasları dolduğunda müşteri masadan sipariş verir; mutfağa masa numarasıyla ulaşır.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Yerel · İstanbul','Local · Istanbul') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('İstanbul için <span class="d">QR menü</span> sistemi','<span class="d">QR menu</span> system for Istanbul') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'İstanbul; balıkçısından meyhanesine, kebapçısından dünya mutfağı restoranına dek en çeşitli gastronomi sahnesine ev sahipliği yapar ve dünyanın her yerinden turist ağırlar. menüiste ile menünüzü 5 dilde sunar, mevsime göre değişen balık fiyatlarını anında güncelleyip yoğun sezonda masadan sipariş alırsınız.',
        'Istanbul hosts the most diverse food scene — from fish houses and meyhanes to kebab spots and world-cuisine restaurants — and welcomes tourists from everywhere. With menüiste you offer the menu in 5 languages, update season-driven fish prices instantly and take table orders in the high season.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('İstanbul işletmelerine özel faydalar','Benefits for Istanbul venues') ?></h2>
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
      <h2>Why Istanbul restaurants choose a QR menu</h2>
      <p>In a city where a table may seat guests from five countries, a menu that opens in each guest's own language is a real edge. menüiste shows your menu in Turkish, English, German, Russian and Arabic, so tourists in Sultanahmet, Karaköy or Kadıköy order confidently without a language barrier.</p>
      <h2>Built for seasonal prices and rush hours</h2>
      <ul>
        <li><strong>Season-driven fish prices.</strong> Change the catch-of-the-day price once and it updates on every table — no reprinting.</li>
        <li><strong>Table ordering on the terrace.</strong> When the Bosphorus fills up, guests order from the table and it reaches the kitchen with the table number.</li>
        <li><strong>Calorie & allergen ready.</strong> Show info aligned with Türkiye's 1 July 2026 rules in 5 languages.</li>
      </ul>
      <p>See <a href="/en/features/multilingual">the 5-language menu</a> or browse <a href="/en/restaurant-menu-examples">restaurant menu examples</a> and <a href="/en/cafe-menu-examples">café menu examples</a>.</p>
    <?php else: ?>
      <h2>İstanbul restoranları neden QR menü seçiyor?</h2>
      <p>Bir masada beş ülkeden misafirin oturabildiği bir şehirde, her müşterinin kendi dilinde açılan menü gerçek bir avantajdır. menüiste menünüzü Türkçe, İngilizce, Almanca, Rusça ve Arapça sunar; Sultanahmet, Karaköy ya da Kadıköy\'deki turist dil engeli olmadan rahatça sipariş verir.</p>
      <h2>Mevsimlik fiyat ve yoğunluk için tasarlandı</h2>
      <ul>
        <li><strong>Mevsime göre balık fiyatı.</strong> Günün balığının fiyatını bir kez değiştirin, tüm masalarda güncellensin — yeniden baskı yok.</li>
        <li><strong>Terasta masadan sipariş.</strong> Boğaz dolduğunda müşteri masadan sipariş verir, mutfağa masa numarasıyla ulaşır.</li>
        <li><strong>Kalori & alerjen uyumu.</strong> 1 Temmuz 2026 düzenlemesine uygun bilgiyi 5 dilde gösterin.</li>
      </ul>
      <p><a href="/ozellikler/coklu-dil">5 dilde menü</a> özelliğine bakın ya da <a href="/restoran-menu-ornekleri">restoran menü örnekleri</a> ve <a href="/kafe-menu-ornekleri">kafe menü örnekleri</a> sayfalarını inceleyin.</p>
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
