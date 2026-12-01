<?php /* Restoran dijitalleşme — $L, $isEn, $nav, $faq, $demoUrl scope'ta */
$rows = $isEn ? [
    ['qr-code', 'Start with the menu', 'Move the paper menu to a QR menu — the fastest, lowest-cost first step. Update prices instantly, offer 5 languages.'],
    ['list-checks', 'Add table ordering', 'Let guests order from the table; orders reach the kitchen in writing with the table number, cutting errors.'],
    ['refresh-cw', 'Manage prices digitally', 'Change a price once and every table updates — no reprinting, no stale menus.'],
    ['bar-chart-3', 'Decide with data', 'See which items are viewed and ordered most, then arrange the menu to sell more.'],
] : [
    ['qr-code', 'Menüyle başlayın', 'Kağıt menüyü QR menüye taşıyın — en hızlı, en düşük maliyetli ilk adım. Fiyatı anında güncelleyin, 5 dil sunun.'],
    ['list-checks', 'Masadan siparişi ekleyin', 'Müşteri masadan sipariş versin; sipariş mutfağa masa numarasıyla yazılı ulaşır, hata azalır.'],
    ['refresh-cw', 'Fiyatı dijital yönetin', 'Fiyatı bir kez değiştirin, tüm masalar güncellensin — yeniden baskı yok, eski menü yok.'],
    ['bar-chart-3', 'Veriyle karar verin', 'Hangi ürünlerin daha çok görüntülenip sipariş edildiğini görün, menüyü daha çok satacak şekilde düzenleyin.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Rehber','Guide') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Restoran <span class="d">dijitalleşme</span>','Restaurant <span class="d">digitalization</span>') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Restoran dijitalleşmesi karmaşık ve pahalı olmak zorunda değil. En hızlı adım dijital menüdür: kağıt menüyü QR menüye taşımak. Buradan masadan sipariş, dijital fiyat yönetimi ve veriyle karara doğru büyürsünüz. Aşağıda dijital dönüşümü nereden ve nasıl başlatacağınızı anlattık.',
        'Restaurant digitalization does not have to be complex or expensive. The fastest step is a digital menu: moving the paper menu to a QR menu. From there you grow into table ordering, digital price management and data-driven decisions. Below is where and how to start your digital transformation.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('Dijitalleşme yol haritası','A digitalization roadmap') ?></h2>
    <div style="display:flex;flex-direction:column;gap:14px">
      <?php foreach ($rows as [$ic, $h, $p]): ?>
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
      <h2>Digital transformation without the risk</h2>
      <p>You do not have to change everything at once. Keep your paper menu alongside the QR menu, move your team over gradually and let AI handle the menu setup. Because menüiste needs no hardware and charges a flat fee, the switch carries almost no upfront cost or downtime.</p>
      <h2>Why start now</h2>
      <ul>
        <li><strong>Regulation.</strong> Calorie and allergen display is increasingly expected — digital makes it easy.</li>
        <li><strong>Guest expectation.</strong> More diners expect to scan, browse in their language and order fast.</li>
        <li><strong>Margins.</strong> Zero print cost and no commission protect thin restaurant margins.</li>
      </ul>
      <p>See the <a href="/en/qr-menu-benefits">benefits of a QR menu</a> or explore the <a href="/en/restaurant-automation">restaurant automation system</a>.</p>
    <?php else: ?>
      <h2>Riske girmeden dijital dönüşüm</h2>
      <p>Her şeyi bir anda değiştirmek zorunda değilsiniz. Kağıt menüyü QR menüyle birlikte tutun, ekibinizi kademeli geçirin ve menü kurulumunu yapay zekâya bırakın. menüiste donanım gerektirmediği ve sabit ücretle çalıştığı için geçiş neredeyse hiç peşin maliyet ya da kesinti getirmez.</p>
      <h2>Neden şimdi başlamalı</h2>
      <ul>
        <li><strong>Yönetmelik.</strong> Kalori ve alerjen gösterimi giderek beklenir hâle geldi — dijital bunu kolaylaştırır.</li>
        <li><strong>Müşteri beklentisi.</strong> Daha çok müşteri okutup kendi dilinde gezinmeyi ve hızlı sipariş vermeyi bekliyor.</li>
        <li><strong>Kâr marjı.</strong> Sıfır baskı maliyeti ve komisyonsuzluk, restoranın ince kâr marjını korur.</li>
      </ul>
      <p><a href="/qr-menu-avantajlari">QR menü avantajlarına</a> bakın ya da <a href="/restoran-otomasyon-sistemi">restoran otomasyon sistemini</a> inceleyin.</p>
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
