<?php /* Kahvaltı menüsü — $L, $isEn, $nav, $faq, $demoUrl, $t scope'ta */
$cats = $isEn ? [
    ['layout-grid', 'Shared breakfast spread', 'Priced per person, with the contents listed in the description — the star of a Turkish breakfast.'],
    ['egg', 'Omelets & menemen', 'Plain, cheese and sujuk omelets, menemen and egg dishes to order.'],
    ['utensils', 'Single plates', 'Cheese plates, honey-kaymak, olives and simit sets for smaller appetites.'],
    ['coffee', 'Drinks & desserts', 'Tea, Turkish coffee, fresh juice and morning pastries to round it off.'],
] : [
    ['layout-grid', 'Serpme kahvaltı', 'Kişi başı fiyatlanır, içeriği açıklamada listelenir — Türk kahvaltısının yıldızı.'],
    ['egg', 'Omlet & menemen', 'Sade, peynirli ve sucuklu omlet, menemen ve yumurtalı tabaklar.'],
    ['utensils', 'Tekli tabaklar', 'Peynir tabağı, bal-kaymak, zeytin ve simit setleri; daha hafif iştahlar için.'],
    ['coffee', 'İçecekler & tatlılar', 'Çay, Türk kahvesi, taze sıkım meyve suyu ve sabah hamur işleri.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Menü örnekleri · Kahvaltı','Menu examples · Breakfast') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Kahvaltı menüsü ve <span class="d">serpme kahvaltı</span> örnekleri','Breakfast menu and <span class="d">spread</span> examples') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Kahvaltı menüsü, serpme kahvaltıdan tekli tabaklara ve içeceklere kadar net kategorilerle en iyi görünür. Aşağıda örnek düzeni ve yoğun kahvaltı saatinde QR menü ile garson yükünü nasıl azaltacağınızı anlattık.',
        'A breakfast menu looks best with clear categories from a shared spread to single plates and drinks. Below is an example layout and how a QR menu eases the waiter load during the busy breakfast rush.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('Örnek kahvaltı menüsü kategorileri','Example breakfast menu categories') ?></h2>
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
      <h2>How to list a shared spread</h2>
      <p>Add the spread as a single item priced per person and list everything it includes in the description. Then create separate categories for extra plates, omelets and drinks so guests can add on easily. Upload a photo of your current breakfast menu and menüiste's AI sets up the whole thing in minutes.</p>
      <h2>Ease the breakfast rush</h2>
      <p>Weekend breakfast is a rush. When guests scan and order from the table, your staff stop doing constant rounds and focus on carrying plates; each order arrives on the live board with its table number. You can also add allergen info — gluten, milk, egg, nuts — per item and show it in 5 languages.</p>
      <p>See <a href="/en/features/table-ordering">table ordering</a> and <a href="/en/features/calorie-allergen">calorie &amp; allergen info</a> for the details.</p>
    <?php else: ?>
      <h2>Serpme kahvaltı nasıl listelenir?</h2>
      <p>Serpme kahvaltıyı kişi başı fiyatlı tek ürün olarak ekleyin ve içerdiği her şeyi açıklamada listeleyin. Ardından ekstra tabaklar, omletler ve içecekler için ayrı kategoriler açın ki müşteri kolayca ekleme yapsın. Mevcut kahvaltı menünüzün fotoğrafını yükleyin; menüiste yapay zekâsı tamamını dakikalar içinde kursun.</p>
      <h2>Kahvaltı yoğunluğunu rahatlatın</h2>
      <p>Hafta sonu kahvaltısı tam bir koşuşturmadır. Müşteriler QR okutup masadan sipariş verdiğinde ekibiniz sürekli masa dolaşmayı bırakır, tabak taşımaya odaklanır; her sipariş canlı panoya masa numarasıyla düşer. Ayrıca gluten, süt, yumurta, kabuklu yemiş gibi alerjenleri ürün başına ekleyip 5 dilde gösterebilirsiniz.</p>
      <p>Ayrıntı için <a href="/ozellikler/masadan-siparis">masadan sipariş</a> ve <a href="/ozellikler/kalori-alerjen">kalori &amp; alerjen bilgisine</a> bakın.</p>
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
