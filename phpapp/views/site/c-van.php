<?php /* Van QR menü — $L, $isEn, $nav, $faq, $demoUrl, $t scope'ta */
$cards = $isEn ? [
    ['egg', 'The famous Van breakfast', 'Add the spread as a per-person item and list herby cheese, kavut, murtuğa and jams in the description.'],
    ['users', 'Crowded breakfast tables', 'Dozens at one table order extra tea, plates and drinks themselves; each order carries the table number.'],
    ['tag', 'Herby cheese & local products', 'Feature otlu peynir and local delicacies with photos and a "local" tag to spark curiosity.'],
    ['languages', 'Menu for visitors', 'Show the menu in 5 languages so guests coming for Lake Van and Akdamar read it in their own language.'],
] : [
    ['egg', 'Meşhur Van kahvaltısı', 'Serpme kahvaltıyı kişi başı ürün olarak ekleyin; otlu peynir, kavut, murtuğa ve reçelleri açıklamada listeleyin.'],
    ['users', 'Kalabalık kahvaltı masaları', 'Onlarca kişilik masa ekstra çay, tabak ve içeceği kendi ister; her sipariş masa numarasını taşır.'],
    ['tag', 'Otlu peynir & yöresel ürün', 'Otlu peyniri ve yöresel lezzetleri fotoğraf ve "yöresel" etiketiyle öne çıkarıp merak uyandırın.'],
    ['languages', 'Ziyaretçiye menü', 'Menüyü 5 dilde gösterin; Van Gölü ve Akdamar\'a gelen misafir menüyü kendi dilinde okusun.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Yerel · Van','Local · Van') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Van için <span class="d">QR menü</span> sistemi','<span class="d">QR menu</span> system for Van') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Van denince akla, otlu peynirden kavuta, murtuğadan bal-kaymağa onlarca çeşidiyle meşhur Van kahvaltısı gelir. menüiste ile bu zengin sofrayı fotoğraf ve açıklamayla anlatır, çok kalabalık kahvaltı masalarında ekstra siparişleri QR ile hızlıca alır ve garson yükünü azaltırsınız.',
        'Van brings to mind the famous Van breakfast — dozens of items from herby cheese and kavut to murtuğa and honey-clotted cream. With menüiste you explain this rich spread with photos and notes, take extra orders fast via QR at very crowded breakfast tables, and cut waiter load.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('Van işletmelerine özel faydalar','Benefits for Van venues') ?></h2>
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
      <h2>Why Van breakfast halls choose a QR menu</h2>
      <p>A Van breakfast seats a crowd, and taking orders one plate at a time is slow. With a QR menu, everyone at the table requests extra tea, cheese plates and drinks themselves; each order reaches the kitchen with the table number, so staff aren't overwhelmed during the busy morning rush.</p>
      <h2>Made for the spread and the crowd</h2>
      <ul>
        <li><strong>Spread as one item.</strong> Price the shared breakfast per person and list its contents in the description.</li>
        <li><strong>Local tags.</strong> Mark otlu peynir and regional items so curious guests spot them fast.</li>
        <li><strong>5-language menu.</strong> Visitors to Lake Van and Akdamar read the menu in their own language.</li>
      </ul>
      <p>See <a href="/en/breakfast-menu">breakfast menu examples</a> or <a href="/en/self-order-system">the self-order system</a>.</p>
    <?php else: ?>
      <h2>Van kahvaltı salonları neden QR menü seçiyor?</h2>
      <p>Van kahvaltısı kalabalık ağırlar; siparişi tabak tabak almak yavaştır. QR menüyle masadaki herkes ekstra çayı, peynir tabağını ve içeceği kendi ister; her sipariş masa numarasıyla mutfağa ulaşır, yoğun sabah servisinde personel boğulmaz.</p>
      <h2>Sofra ve kalabalık için tasarlandı</h2>
      <ul>
        <li><strong>Serpme tek ürün.</strong> Ortak kahvaltıyı kişi başı fiyatlayın, içeriğini açıklamada listeleyin.</li>
        <li><strong>Yöresel etiket.</strong> Otlu peyniri ve yöresel ürünleri işaretleyin; meraklı müşteri hızlı bulsun.</li>
        <li><strong>5 dilde menü.</strong> Van Gölü ve Akdamar\'a gelen ziyaretçi menüyü kendi dilinde okusun.</li>
      </ul>
      <p><a href="/kahvalti-menusu">Kahvaltı menüsü örnekleri</a> ya da <a href="/garsonsuz-siparis-sistemi">garsonsuz sipariş sistemi</a> sayfasına bakın.</p>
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
