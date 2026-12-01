<?php /* Rehber: restoran menü fikirleri — $L, $isEn, $nav, $faq, $demoUrl scope'ta */
$ideas = $isEn ? [
    ['star', 'Highlight signature & high-margin items', 'Put your best-selling and most profitable dishes at the top of each category so they get seen first.'],
    ['image', 'Add appetizing photos', 'Photos make choosing easier and lift orders, especially for desserts, drinks and signature dishes.'],
    ['leaf', 'Open a seasonal section', 'A seasonal menu keeps things fresh; toggle items on and off as the season changes, with no reprinting.'],
    ['layers', 'Offer set / fixed menus', 'A set menu simplifies the choice and raises average check; add it as a separate category.'],
    ['languages', 'Serve tourists in their language', 'Show the menu in up to 5 languages so foreign guests order confidently.'],
    ['tag', 'Show promos clearly', 'A promo banner at the top puts the dish of the day or a discount in front of every guest on scan.'],
] : [
    ['star', 'İmza ve kârlı ürünleri öne çıkarın', 'En çok satan ve en kârlı yemekleri her kategorinin üstüne koyun ki önce görülsün.'],
    ['image', 'İştah açıcı fotoğraflar ekleyin', 'Fotoğraf seçimi kolaylaştırır ve siparişi artırır; özellikle tatlı, içecek ve imza ürünlerde.'],
    ['leaf', 'Mevsimlik bölüm açın', 'Mevsimlik menü tazelik katar; dönem değiştikçe ürünleri açıp kapatın, yeniden baskı olmasın.'],
    ['layers', 'Set / fix menü sunun', 'Set menü seçimi kolaylaştırır ve sepet ortalamasını yükseltir; ayrı kategori olarak ekleyin.'],
    ['languages', 'Turistlere kendi dilinde sunun', 'Menüyü 5 dile kadar gösterin ki yabancı konuklar rahatça sipariş versin.'],
    ['tag', 'Kampanyaları net gösterin', 'Üstteki kampanya bandı, günün yemeğini ya da indirimi okutunca herkesin önüne koyar.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Rehber','Guide') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Restoran menü <span class="d">fikirleri</span>','Restaurant menu <span class="d">ideas</span>') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Menünüzü daha çekici ve daha çok satan bir hâle getirmek için sıralama, fotoğraf ve mevsimlik bölümler gibi denenmiş fikirler var. Aşağıda ilham veren menü fikirlerini ve bunları dakikalar içinde uygulanabilir bir QR menüye nasıl dönüştüreceğinizi topladık.',
        'There are proven ideas — ordering, photos, seasonal sections — to make your menu more appealing and higher-selling. Below we gathered inspiring menu ideas and how to turn them into a QR menu you can apply in minutes.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('Denenmiş menü fikirleri','Proven menu ideas') ?></h2>
    <div style="display:flex;flex-direction:column;gap:14px">
      <?php foreach ($ideas as [$ic, $h, $p]): ?>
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
      <h2>Turn ideas into a live menu</h2>
      <p>The value of a menu idea is in trying it and seeing the result. On a digital menu you reorder categories, add photos, open a seasonal section and change prices anytime — no reprinting, no designer. menüiste's AI can even read your current menu from a photo so you start with what you already have.</p>
      <h2>Menu types worth offering</h2>
      <p>À la carte, menu of the day, seasonal, set/fixed and a separate drink or cocktail menu each serve a purpose. Set them up as categories or separate QR menus, and route orders to the right kitchen or bar station.</p>
      <p>Get inspired by <a href="/en/restaurant-menu-examples">restaurant menu examples</a>, or read <a href="/en/restaurant-menu-design">restaurant menu design tips</a>.</p>
    <?php else: ?>
      <h2>Fikirleri canlı menüye çevirin</h2>
      <p>Bir menü fikrinin değeri, denenip sonucunun görülmesindedir. Dijital menüde kategorileri sıralar, fotoğraf ekler, mevsimlik bölüm açar ve fiyatları istediğiniz zaman değiştirirsiniz — yeniden baskı yok, tasarımcı yok. menüiste yapay zekâsı mevcut menünüzü fotoğraftan okuyabilir; elinizdekiyle başlarsınız.</p>
      <h2>Sunmaya değer menü çeşitleri</h2>
      <p>À la carte, günün menüsü, mevsimlik, set/fix ve ayrı bir içecek ya da kokteyl menüsü — her biri bir işe yarar. Bunları kategori ya da ayrı QR menü olarak kurun, siparişleri doğru mutfak ya da bar noktasına yönlendirin.</p>
      <p><a href="/restoran-menu-ornekleri">Restoran menü örneklerinden</a> ilham alın ya da <a href="/restoran-menu-tasarimi">restoran menü tasarımı</a> ipuçlarını okuyun.</p>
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
