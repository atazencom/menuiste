<?php /* Otel restoran & oda servisi menü örnekleri — $L, $isEn, $nav, $faq, $demoUrl, $t scope'ta */
$cats = $isEn ? [
    ['utensils', 'Restaurant à la carte', 'Starters, mains, grills and desserts for the main dining room, in 5 languages.'],
    ['bed', 'Room service', 'A room-specific QR; guests order to their room and it drops into your live board.'],
    ['martini', 'Lobby & pool bar', 'Cocktails, beers, wines, coffees and snacks routed to the bar station.'],
    ['sun', 'Poolside & snacks', 'Light bites, ice creams and cold drinks for the pool and terrace areas.'],
] : [
    ['utensils', 'Restoran à la carte', 'Başlangıçlar, ana yemekler, ızgaralar ve tatlılar; ana salon için, 5 dilde.'],
    ['bed', 'Oda servisi', 'Odaya özel QR; konuk odasına sipariş verir, sipariş canlı panonuza düşer.'],
    ['martini', 'Lobi & havuz bar', 'Kokteyller, biralar, şaraplar, kahveler ve atıştırmalıklar bara yönlendirilir.'],
    ['sun', 'Havuz başı & atıştırmalık', 'Hafif tabaklar, dondurmalar ve soğuk içecekler; havuz ve teras için.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Menü örnekleri · Otel','Menu examples · Hotel') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Otel restoran ve oda servisi <span class="d">menüsü</span>','Hotel restaurant & room service <span class="d">menu</span>') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Otelde restoran, bar, havuz başı ve oda servisi için çoğu zaman ayrı menüler ve çok dil gerekir. Aşağıda örnek kategori düzenini ve her satış noktası için 5 dilde QR menü ile odadan sipariş almayı nasıl kuracağınızı anlattık.',
        'A hotel usually needs separate menus and multiple languages for the restaurant, bar, poolside and room service. Below is an example layout and how to set up a 5-language QR menu per point of sale, with in-room ordering.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('Örnek otel menüsü satış noktaları','Example hotel menu points of sale') ?></h2>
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
      <h2>One system, every point of sale</h2>
      <p>Set up a separate QR menu and card for the restaurant, bar, poolside and each room, and route orders to the right kitchen or bar station. Most of your guests are foreign, so the menu opens in their own language across 5 languages — no translated print runs.</p>
      <h2>Why hotels move to a QR menu</h2>
      <ul>
        <li><strong>In-room ordering.</strong> A room-specific QR cuts phone traffic and misheard orders.</li>
        <li><strong>5 languages.</strong> Turkish, English, German, Russian and Arabic on scan.</li>
        <li><strong>Instant updates.</strong> Change a seasonal dish or price once; every point sees it immediately.</li>
      </ul>
      <p>See the <a href="/en/solutions/restaurants">restaurant solution</a>, or read about <a href="/en/table-ordering-system">the table ordering system</a>.</p>
    <?php else: ?>
      <h2>Tek sistem, her satış noktası</h2>
      <p>Restoran, bar, havuz başı ve her oda için ayrı QR menü ve kart kurun; siparişleri doğru mutfak ya da bar noktasına yönlendirin. Konuklarınızın çoğu yabancı olduğundan menü, 5 dil arasında kendi dilinde açılır — çeviri baskısı gerekmez.</p>
      <h2>Oteller neden QR menüye geçiyor?</h2>
      <ul>
        <li><strong>Odadan sipariş.</strong> Odaya özel QR, telefon trafiğini ve yanlış anlaşılan siparişleri azaltır.</li>
        <li><strong>5 dil.</strong> Türkçe, İngilizce, Almanca, Rusça ve Arapça; okutunca kendi dilinde.</li>
        <li><strong>Anında güncelleme.</strong> Mevsimlik yemeği ya da fiyatı bir kez değiştirin; her nokta hemen görür.</li>
      </ul>
      <p><a href="/cozumler/restoran">Restoran çözümüne</a> bakın ya da <a href="/masadan-siparis-sistemi">masadan sipariş sistemini</a> okuyun.</p>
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
