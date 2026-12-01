<?php /* Ankara QR menü — $L, $isEn, $nav, $faq, $demoUrl, $t scope'ta */
$cards = $isEn ? [
    ['clock', 'Fast business lunch', 'In Kızılay and Çankaya, civil servants want speed; guests order from the table and it hits the kitchen instantly.'],
    ['utensils', 'Kebab & döner spots', 'Show Adana, Urfa, İskender and döner portions clearly, with extra lavash and ayran as separate items.'],
    ['refresh-cw', 'Daily menu in one tap', 'Change the day\'s specials and prices once; the menu updates on every table with no reprint.'],
    ['bell', 'Live order board', 'Orders arrive in writing with the table number, cutting verbal-relay errors in the lunch crush.'],
] : [
    ['clock', 'Hızlı iş yemeği', 'Kızılay ve Çankaya\'da memur hız ister; müşteri masadan sipariş verir, sipariş anında mutfağa düşer.'],
    ['utensils', 'Kebapçı & dönerci', 'Adana, Urfa, İskender ve döner porsiyonlarını net gösterin; ekstra lavaş ve ayranı ayrı kalemle sunun.'],
    ['refresh-cw', 'Günün menüsü tek tıkla', 'Günün spesiyalini ve fiyatı bir kez değiştirin; menü tüm masalarda güncellensin, baskı yok.'],
    ['bell', 'Canlı sipariş panosu', 'Siparişler masa numarasıyla yazılı gelir; öğle yoğunluğunda sözlü aktarım hatası azalır.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Yerel · Ankara','Local · Ankara') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Ankara için <span class="d">QR menü</span> sistemi','<span class="d">QR menu</span> system for Ankara') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Ankara; kebapçıları, dönercileri ve başkentin yoğun öğle trafiğinde iş yemeği veren esnaf lokantalarıyla bilinir. menüiste ile Kızılay\'dan Bahçelievler\'e günün menüsünü tek tıkla güncelleyip masadan sipariş alır, dar öğle arasında servis hızını yükseltirsiniz.',
        'Ankara is known for its kebab and döner spots and the business-lunch eateries that feed the capital\'s heavy midday traffic. With menüiste, from Kızılay to Bahçelievler you update the daily menu in one tap, take table orders and raise service speed during the short lunch break.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('Ankara işletmelerine özel faydalar','Benefits for Ankara venues') ?></h2>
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
      <h2>Why Ankara eateries choose a QR menu</h2>
      <p>In the capital, the lunch break is short and the crowd is heavy. A QR menu lets office workers and civil servants order from the table at their own pace, while the kitchen receives every order in writing with the table number — so the rush moves faster and with fewer mistakes.</p>
      <h2>Made for kebab houses and daily menus</h2>
      <ul>
        <li><strong>Clear portions.</strong> Show Adana/Urfa/İskender and döner sizes so the price is never a surprise.</li>
        <li><strong>Daily specials.</strong> Change the day's menu and prices once; it updates on every table instantly.</li>
        <li><strong>No commission.</strong> Flat monthly fee, so busy days don't cost you a cut.</li>
      </ul>
      <p>See <a href="/en/features/table-ordering">the table ordering feature</a> or browse <a href="/en/restaurant-menu-examples">restaurant menu examples</a>.</p>
    <?php else: ?>
      <h2>Ankara lokantaları neden QR menü seçiyor?</h2>
      <p>Başkentte öğle arası dar, kalabalık ise yoğundur. QR menü, ofis çalışanı ve memurun masadan kendi hızında sipariş vermesini sağlar; mutfak her siparişi masa numarasıyla yazılı alır — yoğunluk daha hızlı ve daha az hatayla akar.</p>
      <h2>Kebapçılar ve günün menüsü için</h2>
      <ul>
        <li><strong>Net porsiyon.</strong> Adana/Urfa/İskender ve döner boylarını gösterin; fiyat sürpriz olmasın.</li>
        <li><strong>Günün spesiyali.</strong> Günün menüsünü ve fiyatı bir kez değiştirin; tüm masalarda anında güncellensin.</li>
        <li><strong>Komisyon yok.</strong> Aylık sabit ücret; yoğun günler size ek kesinti yazmaz.</li>
      </ul>
      <p><a href="/ozellikler/masadan-siparis">Masadan sipariş</a> özelliğine bakın ya da <a href="/restoran-menu-ornekleri">restoran menü örnekleri</a> sayfasını inceleyin.</p>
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
