<?php /* Fast food menü — $L, $isEn, $nav, $faq, $demoUrl, $t scope'ta */
$cats = $isEn ? [
    ['beef', 'Burgers', 'Classic, cheeseburger, double and specialty burgers — the section that needs the best photos.'],
    ['package', 'Combo meals', 'Burger + fries + drink sets, priced as one item with contents in the description.'],
    ['drumstick', 'Chicken & sides', 'Wings, tenders, nuggets, fries, onion rings and dips as add-ons.'],
    ['cup-soda', 'Drinks & desserts', 'Sodas, milkshakes, ice cream and cookies to complete the order.'],
] : [
    ['beef', 'Burgerler', 'Klasik, cheeseburger, double ve özel burgerler — en iyi fotoğraf isteyen bölüm.'],
    ['package', 'Menü setleri (combo)', 'Burger + patates + içecek setleri; tek ürün fiyatlı, içeriği açıklamada.'],
    ['drumstick', 'Tavuk & yan ürünler', 'Kanat, tender, nugget, patates, soğan halkası ve soslar ekstra olarak.'],
    ['cup-soda', 'İçecekler & tatlılar', 'Gazozlar, milkshake, dondurma ve kurabiye ile siparişi tamamlayın.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Menü örnekleri · Fast food','Menu examples · Fast food') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Fast food menü ve <span class="d">burger menüsü</span> örnekleri','Fast food and <span class="d">burger menu</span> examples') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Fast food menüsünde hız ve netlik her şeydir: burgerler, menü setleri ve yan ürünler net ayrılmalı, iştah açıcı fotoğraflarla desteklenmeli. Aşağıda örnek kategori düzenini ve QR menü ile kuyruğu azaltan hızlı sipariş akışını bulacaksınız.',
        'In a fast food menu, speed and clarity are everything: burgers, combos and sides must be clearly split and backed by appetizing photos. Below is an example category layout and the fast QR ordering flow that cuts the queue.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('Örnek fast food menüsü kategorileri','Example fast food menu categories') ?></h2>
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
      <h2>Combos and extras done right</h2>
      <p>Price a combo as one item and list what it includes in the description; offer extras like sauces, large size or an extra patty as separate line items. Upload a photo of your current fast food menu and menüiste's AI extracts every burger, combo and side with prices — you are live the same day.</p>
      <h2>Cut the queue with QR ordering</h2>
      <p>Guests scan the QR at the table or a self-service point, pick their combo and order; it drops into the kitchen/prep board with a sound alert and the table number. Fewer people waiting at the counter, faster turnover. Photos matter here — appetizing burger shots noticeably raise orders.</p>
      <p>See <a href="/en/features/qr-menu">the QR menu</a> and <a href="/en/features/table-ordering">table ordering</a> for the details.</p>
    <?php else: ?>
      <h2>Setler ve ekstralar doğru şekilde</h2>
      <p>Menü setini tek ürün olarak fiyatlandırın ve içeriğini açıklamada listeleyin; sos, büyük boy ya da ekstra köfte gibi seçenekleri ayrı kalemler olarak sunun. Mevcut fast food menünüzün fotoğrafını yükleyin; menüiste yapay zekâsı her burgeri, seti ve yan ürünü fiyatlarıyla çıkarsın — aynı gün yayına geçin.</p>
      <h2>QR sipariş ile kuyruğu azaltın</h2>
      <p>Müşteriler masadaki ya da self-servis noktasındaki QR kodu okutur, setini seçer ve sipariş verir; sipariş mutfak/hazırlık panosuna sesli bildirim ve masa numarasıyla düşer. Tezgâhta bekleyen azalır, sirkülasyon hızlanır. Burada fotoğraf önemlidir — iştah açıcı burger görselleri siparişi belirgin artırır.</p>
      <p>Ayrıntı için <a href="/ozellikler/qr-menu">QR menü</a> ve <a href="/ozellikler/masadan-siparis">masadan sipariş</a> sayfalarına bakın.</p>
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
