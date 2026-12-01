<?php /* Restoran menü örnekleri — $L, $isEn, $nav, $faq, $demoUrl, $t scope'ta */
$cats = $isEn ? [
    ['soup', 'Starters & soups', 'Salads, mezes, soups and appetizers — the section that opens the appetite and the check.'],
    ['utensils', 'Main courses', 'Meat, chicken and fish dishes, pastas and regional specialties; feature the signatures at the top.'],
    ['flame', 'Grills & house specials', 'Kebabs, steaks and the chef\'s picks — the highest-margin, most photogenic items.'],
    ['cake-slice', 'Desserts & drinks', 'Baklava, künefe, ice cream, soft drinks, tea and coffee to close the meal.'],
] : [
    ['soup', 'Başlangıçlar & çorbalar', 'Salatalar, mezeler, çorbalar ve aperatifler — iştahı ve adisyonu açan bölüm.'],
    ['utensils', 'Ana yemekler', 'Et, tavuk ve balık yemekleri, makarnalar ve yöresel lezzetler; imza ürünleri üstte öne çıkarın.'],
    ['flame', 'Izgaralar & ev spesiyalleri', 'Kebaplar, steakler ve şefin önerileri — en kârlı ve en fotojenik ürünler.'],
    ['cake-slice', 'Tatlılar & içecekler', 'Baklava, künefe, dondurma, meşrubat, çay ve kahve ile yemeği tamamlayın.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Menü örnekleri · Restoran','Menu examples · Restaurant') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Restoran menü örnekleri ve <span class="d">menü kartı fikirleri</span>','Restaurant menu examples and <span class="d">menu card ideas</span>') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'İyi bir restoran menüsü; başlangıçlardan tatlılara mantıklı bir akış kurar, kârlı ürünleri öne çıkarır ve müşterinin seçimini kolaylaştırır. Aşağıda örnek kategori düzenini ve klasik menü kartını güncellenebilir bir QR menüye taşımanın avantajlarını bulacaksınız.',
        'A good restaurant menu builds a logical flow from starters to desserts, highlights high-margin items and makes choosing easy. Below is an example category layout and the advantages of moving the classic menu card to an updatable QR menu.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('Örnek restoran menüsü akışı','Example restaurant menu flow') ?></h2>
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
      <h2>Menu card or QR menu?</h2>
      <p>A printed menu card looks great until a price changes or a page wears out. A QR menu keeps the same elegant presentation but updates instantly — change an item once and it reflects on every table, with no reprint cost. Upload a photo of your current card and menüiste's AI rebuilds the categories, items and prices for you.</p>
      <h2>Compliance and multi-language, built in</h2>
      <p>Under Türkiye's 1 July 2026 food regulation, calorie, nutrition and allergen info matters. On a QR menu you add it once per item — AI helps — and show it in 5 languages, so tourists read the menu in their own language on scan.</p>
      <p>See the full picture on <a href="/en/solutions/restaurants">the restaurant solution page</a> and <a href="/en/features/calorie-allergen">calorie &amp; allergen info</a>.</p>
    <?php else: ?>
      <h2>Menü kartı mı, QR menü mü?</h2>
      <p>Basılı menü kartı, bir fiyat değişene ya da bir sayfa yıpranana kadar iyi görünür. QR menü aynı şık sunumu korur ama anında güncellenir — bir ürünü bir kez değiştirirsiniz, tüm masalara yansır, yeniden baskı maliyeti olmaz. Mevcut kartınızın fotoğrafını yükleyin; menüiste yapay zekâsı kategorileri, ürünleri ve fiyatları sizin için yeniden kursun.</p>
      <h2>Uyum ve çok dil, hazır gelir</h2>
      <p>1 Temmuz 2026 gıda düzenlemesiyle kalori, besin değeri ve alerjen bilgisi önem kazandı. QR menüde bunu ürün başına bir kez eklersiniz — yapay zekâ yardımcı olur — ve 5 dilde gösterirsiniz; turist QR okuttuğunda menü kendi dilinde açılır.</p>
      <p>Tüm resmi <a href="/cozumler/restoran">restoran çözüm sayfasında</a> ve <a href="/ozellikler/kalori-alerjen">kalori &amp; alerjen bilgisinde</a> görün.</p>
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
