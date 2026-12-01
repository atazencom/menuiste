<?php /* Pizza menü örnekleri — $L, $isEn, $nav, $faq, $demoUrl, $t scope'ta */
$cats = $isEn ? [
    ['pizza', 'Classic pizzas', 'Margherita, marinara, pepperoni, four cheese and vegetarian — the everyday favourites.'],
    ['flame', 'Specialty pizzas', 'Signature and chef pizzas; add a short note on toppings so guests choose fast.'],
    ['ruler', 'Sizes & extra toppings', 'Small, medium and large, plus extra cheese, toppings and crust options priced clearly.'],
    ['salad', 'Starters, salads & drinks', 'Garlic bread, salads, desserts and soft drinks to round out the order.'],
] : [
    ['pizza', 'Klasik pizzalar', 'Margherita, marinara, sucuklu, dört peynir ve vejetaryen — her gün tercih edilenler.'],
    ['flame', 'Özel pizzalar', 'İmza ve şef pizzaları; malzeme notu ekleyin ki müşteri hızlı seçsin.'],
    ['ruler', 'Boy & ekstra malzeme', 'Küçük, orta, büyük boy ve ekstra peynir, malzeme, hamur seçenekleri net fiyatla.'],
    ['salad', 'Başlangıç, salata & içecek', 'Sarımsaklı ekmek, salatalar, tatlılar ve içecekler siparişi tamamlar.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Menü örnekleri · Pizza','Menu examples · Pizza') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Pizza menüsü <span class="d">örnekleri</span>','Pizza menu <span class="d">examples</span>') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'İyi bir pizza menüsü; klasik ve özel pizzaları ayırır, boy ve ekstra malzemeleri net gösterir. Aşağıda örnek kategori düzenini ve pizzacı menünüzü dakikalar içinde masadan sipariş alan bir QR menüye nasıl taşıyacağınızı anlattık.',
        'A good pizza menu separates classic and specialty pizzas and shows sizes and extra toppings clearly. Below is an example layout and how to move your pizzeria menu to a QR menu that also takes table orders.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('Örnek pizza menüsü kategorileri','Example pizza menu categories') ?></h2>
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
      <h2>From a paper menu to a QR menu</h2>
      <p>Upload a photo of your current pizza menu and menüiste's AI extracts the pizzas and prices; you review, add sizes and extras and you are live the same day. Change a price once and the menu updates on every table — no reprinting.</p>
      <h2>What makes a pizza menu work</h2>
      <ul>
        <li><strong>Clear sizes and extras.</strong> Show small/medium/large and add-on toppings so the price is never a surprise.</li>
        <li><strong>Photos on signature pizzas.</strong> They lift orders where the choice is emotional.</li>
        <li><strong>Table ordering.</strong> Guests scan, pick and order from the table; it reaches the kitchen with the table number.</li>
      </ul>
      <p>See how it works on <a href="/en/features/table-ordering">the table ordering page</a>, or read <a href="/en/how-to-make-a-qr-menu">how to make a QR menu</a>.</p>
    <?php else: ?>
      <h2>Kağıt menüden QR menüye</h2>
      <p>Mevcut pizza menünüzün fotoğrafını yükleyin; menüiste yapay zekâsı pizzaları ve fiyatları çıkarsın. Gözden geçirin, boy ve ekstraları ekleyin ve aynı gün yayına geçin. Fiyatı bir kez düzenlersiniz, menü tüm masalarda güncellenir; yeniden baskı yok.</p>
      <h2>Pizza menüsünü işe yarar kılan detaylar</h2>
      <ul>
        <li><strong>Net boy ve ekstralar.</strong> Küçük/orta/büyük ve ek malzemeleri gösterin ki fiyat sürpriz olmasın.</li>
        <li><strong>İmza pizzalarda fotoğraf.</strong> Seçimin duygusal olduğu yerde siparişi artırır.</li>
        <li><strong>Masadan sipariş.</strong> Müşteri okutur, seçer ve masadan sipariş verir; mutfağa masa numarasıyla ulaşır.</li>
      </ul>
      <p>Nasıl çalıştığını <a href="/ozellikler/masadan-siparis">masadan sipariş sayfasında</a> görün ya da <a href="/qr-menu-nasil-yapilir">QR menü nasıl yapılır</a> yazısını okuyun.</p>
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
