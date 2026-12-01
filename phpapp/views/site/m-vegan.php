<?php /* Vejetaryen & vegan menü — $L, $isEn, $nav, $faq, $demoUrl, $t scope'ta */
$cats = $isEn ? [
    ['sprout', 'Vegan dishes', 'Fully plant-based mains, bowls and sides — no animal products. Give them their own clear section.'],
    ['leaf', 'Vegetarian dishes', 'Meat-free options that may include dairy or eggs; label them so guests choose with confidence.'],
    ['wheat-off', 'Gluten-free & allergen-aware', 'Mark gluten-free items and show allergens so sensitive guests order safely.'],
    ['salad', 'Salads, sides & drinks', 'Round out the plant-based menu with salads, sides, desserts and drinks.'],
] : [
    ['sprout', 'Vegan yemekler', 'Tamamen bitkisel ana yemek, kâse ve garnitürler — hayvansal ürün yok. Bunlara net bir bölüm ayırın.'],
    ['leaf', 'Vejetaryen yemekler', 'Süt ürünü ya da yumurta içerebilen etsiz seçenekler; müşteri güvenle seçsin diye etiketleyin.'],
    ['wheat-off', 'Glutensiz & alerjen bilinci', 'Glutensiz ürünleri işaretleyin ve alerjenleri gösterin ki hassas müşteri güvenle sipariş versin.'],
    ['salad', 'Salata, garnitür & içecek', 'Salata, garnitür, tatlı ve içeceklerle bitkisel menüyü tamamlayın.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Menü örnekleri · Vegan','Menu examples · Vegan') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Vejetaryen ve vegan <span class="d">menü</span>','Vegetarian & vegan <span class="d">menu</span>') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'İyi bir vejetaryen ve vegan menü, ürünleri net etiketler; müşteri diyetine uygun seçenekleri tek bakışta bulur. Aşağıda örnek kategori düzenini, vegan/vejetaryen/glutensiz etiketlemeyi ve menünüzü 5 dilde etiketli QR menüye taşımayı anlattık.',
        'A good vegetarian and vegan menu labels items clearly so guests find diet-suitable options at a glance. Below is an example layout, vegan/vegetarian/gluten-free labeling, and how to move your menu to a labeled QR menu in 5 languages.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('Örnek vejetaryen & vegan kategorileri','Example vegetarian & vegan categories') ?></h2>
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
      <h2>Labeling done right</h2>
      <p>With menüiste you tag each item as vegan, vegetarian or gluten-free and the tag shows as a badge next to it on the menu. Guests filter by diet in seconds, wrong orders drop and your kitchen fields fewer questions.</p>
      <h2>Allergens and languages</h2>
      <ul>
        <li><strong>Allergen & nutrition.</strong> Add calorie and allergen info per item — increasingly expected under 2026 food rules.</li>
        <li><strong>5 languages.</strong> Labels and menu open in the guest's language on scan, ideal for tourists.</li>
        <li><strong>AI help.</strong> Let AI suggest nutrition and allergens so filling them in is fast.</li>
      </ul>
      <p>See the <a href="/en/features/calorie-allergen">calorie & allergen feature</a>, or browse <a href="/en/restaurant-menu-ideas">restaurant menu ideas</a>.</p>
    <?php else: ?>
      <h2>Etiketlemeyi doğru yapmak</h2>
      <p>menüiste ile her ürünü vegan, vejetaryen ya da glutensiz olarak etiketlersiniz; etiket menüde ürünün yanında rozet olarak görünür. Müşteri saniyeler içinde diyetine göre süzer, yanlış sipariş azalır ve mutfağınıza daha az soru gelir.</p>
      <h2>Alerjen ve diller</h2>
      <ul>
        <li><strong>Alerjen & besin.</strong> Her ürüne kalori ve alerjen bilgisi ekleyin — 2026 gıda kurallarıyla giderek beklenir hâle geldi.</li>
        <li><strong>5 dil.</strong> Etiket ve menü, okutunca müşterinin dilinde açılır; turistler için idealdir.</li>
        <li><strong>Yapay zekâ yardımı.</strong> Yapay zekâ besin ve alerjen önersin ki doldurmak hızlı olsun.</li>
      </ul>
      <p><a href="/ozellikler/kalori-alerjen">Kalori & alerjen özelliğine</a> bakın ya da <a href="/restoran-menu-fikirleri">restoran menü fikirlerine</a> göz atın.</p>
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
