<?php /* Restoranlar için — $lang, $t, $L, $nav, $demoUrl, $isEn scope'ta */
$f = fn($tr, $en) => $isEn ? "/en/features/$en" : "/ozellikler/$tr";
?>
<section class="sec" style="padding-bottom:24px">
  <div class="wrap" style="max-width:760px">
    <span class="kicker-line two"><?= $L('Çözümler · Restoranlar', 'Solutions · Restaurants') ?></span>
    <h1 class="h1" style="margin-top:14px"><?= $L('Restoranlar için QR menü ve <span class="d">masadan sipariş</span>', 'QR menu & <span class="d">table-side ordering</span> for restaurants') ?></h1>
    <p class="lead" style="margin-top:16px"><?= $L('Müşteri masadaki QR kodu okutur, menüyü kendi dilinde görür ve siparişini doğrudan iletir. Sipariş masa numarasıyla mutfağa düşer; garson yalnızca servise odaklanır. Servis hızlanır, sipariş hataları azalır, sepet ortalaması yükselir.', 'Guests scan the table QR, see the menu in their own language and send the order directly. It reaches the kitchen with the table number so your staff can focus on service. Service gets faster, order errors drop and the average check rises.') ?></p>
    <div style="margin-top:24px;display:flex;gap:12px;flex-wrap:wrap">
      <a class="lift btn-primary" href="<?= $nav['contact'] ?>" style="height:48px;padding:0 22px;border-radius:13px;display:inline-flex;align-items:center;gap:8px;font-weight:600;text-decoration:none"><?= e($t('nav_start')) ?> <i data-lucide="arrow-right" style="width:16px;height:16px"></i></a>
      <a class="lift btn-ghost" href="<?= $demoUrl ?>" style="height:48px;padding:0 20px;border-radius:13px;display:inline-flex;align-items:center;gap:8px;font-weight:600;text-decoration:none"><i data-lucide="scan-line" style="width:17px;height:17px"></i> <?= $L('Demoyu İncele', 'View Demo') ?></a>
    </div>
  </div>
</section>

<!-- FAYDA METRİKLERİ -->
<section class="sec" style="padding-top:8px;padding-bottom:24px">
  <div class="wrap">
    <div class="grid-feat">
      <?php foreach ([
        [$L('Daha hızlı servis', 'Faster service'), $L('Sipariş, garsonun masaya gidip dönmesini beklemeden mutfağa iletilir; ilk siparişe kadar geçen süre kısalır.', 'Orders reach the kitchen without waiting for a waiter round-trip, cutting time to first order.')],
        [$L('Daha az sipariş hatası', 'Fewer order errors'), $L('Müşteri seçimini kendi yapar; yanlış anlaşılma, unutulan not ya da okunamayan adisyon sorunu ortadan kalkar.', 'Guests make their own choices, eliminating misheard, forgotten or illegible order notes.')],
        [$L('Daha yüksek sepet', 'Higher average check'), $L('Fotoğraflı menü, öne çıkan ürünler ve kolay ekleme ile üst satış artar; masadan ikinci sipariş kolaylaşır.', 'Photo menus, featured items and easy add-ons boost upselling; a second round from the table gets easier.')],
      ] as [$h, $p]): ?>
      <div class="fcard" style="cursor:default">
        <h3><?= e($h) ?></h3>
        <p><?= e($p) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- DETAYLI ANLATIM -->
<section class="sec" style="padding-top:8px">
  <div class="wrap prose">
    <h2><?= $L('Restoran servisini hızlandıran akış', 'A flow that speeds up restaurant service') ?></h2>
    <?php if ($isEn): ?>
      <p>Each table gets its own QR card. The guest scans it, lands on your branded welcome screen and browses the menu with photos, descriptions and prices. When they decide, they add items to the cart and confirm — the order lands on your live board with the table number and a sound alert. Your kitchen sees it immediately; the waiter only carries the plates.</p>
      <p>Because the guest reads the menu at their own pace, they explore more of it. Featured dishes, sides and drinks are one tap away, which naturally lifts the average check without any pressure on your staff.</p>
    <?php else: ?>
      <p>Her masaya kendi QR kartı yerleştirilir. Müşteri kodu okutur, markanıza uygun karşılama ekranıyla menüye girer; ürünleri fotoğrafı, açıklaması ve fiyatıyla inceler. Kararını verince ürünleri sepete ekler ve onaylar — sipariş, masa numarası ve sesli bildirimle canlı panonuza düşer. Mutfak siparişi anında görür; garson yalnızca tabağı taşır.</p>
      <p>Müşteri menüyü kendi hızında okuduğu için daha fazlasını keşfeder. Öne çıkan yemekler, yan ürünler ve içecekler tek dokunuş uzaktadır; bu da personeli zorlamadan sepet ortalamasını doğal biçimde yükseltir.</p>
    <?php endif; ?>

    <h2><?= $L('Mutfak ve bar ayrımı, adisyon düzeni', 'Kitchen/bar routing and open tabs') ?></h2>
    <?php if ($isEn): ?>
      <p>Orders can be split by station: food items go to the kitchen screen, drinks to the bar. Each station only sees what it needs to prepare, so nothing gets lost during a rush. Open tabs let a table keep ordering through the evening; you close the running bill when they are ready to pay — settlement stays on your own register, with no commission from us.</p>
    <?php else: ?>
      <p>Siparişler istasyona göre ayrılabilir: yemekler mutfak ekranına, içecekler bara düşer. Her istasyon yalnızca hazırlaması gerekeni görür; yoğun saatte hiçbir sipariş kaybolmaz. Adisyon sayesinde masa, akşam boyunca sipariş vermeyi sürdürür; ödeme anında açık hesabı kapatırsınız — tahsilat her zaman kendi kasanızda kalır, bizden komisyon çıkmaz.</p>
    <?php endif; ?>

    <h2><?= $L('Turist trafiği ve yönetmelik uyumu', 'Tourist traffic and regulatory compliance') ?></h2>
    <?php if ($isEn): ?>
      <p>The menu is published in Turkish, English, German, Russian and Arabic, so international guests read it in their phone's language and order with confidence. Each dish can carry calorie, nutrition and allergen information — display over the QR menu is accepted under Türkiye's 1 July 2026 food regulation, and you can fill these fields fast with AI.</p>
    <?php else: ?>
      <p>Menü Türkçe, İngilizce, Almanca, Rusça ve Arapça yayınlanır; yabancı misafirler menüyü telefonunun dilinde okur ve gönül rahatlığıyla sipariş verir. Her ürün kalori, besin değeri ve alerjen bilgisi taşıyabilir — QR menü üzerinden gösterim, 1 Temmuz 2026 gıda yönetmeliği kapsamında geçerli sayılır ve bu alanları yapay zekâ ile hızla doldurabilirsiniz.</p>
    <?php endif; ?>
  </div>
</section>

<!-- İLGİLİ ÖZELLİKLER -->
<section class="sec" style="padding-top:8px">
  <div class="wrap">
    <div style="text-align:center;max-width:560px;margin:0 auto 26px">
      <span class="kicker-line two"><?= $L('İlgili özellikler', 'Related features') ?></span>
      <h2 style="font-size:clamp(24px,3.4vw,30px);font-weight:800;letter-spacing:-.02em;margin-top:12px"><?= $L('Restoran senaryosunda öne çıkanlar', 'What matters most for restaurants') ?></h2>
    </div>
    <div class="grid-feat">
      <?php foreach ([
        ['bell-ring', $L('Masadan Sipariş & Canlı Pano', 'Table Ordering & Live Board'), $L('Sesli bildirimli sipariş akışı ve masa takibi.', 'Order flow with sound alerts and table tracking.'), $f('masadan-siparis', 'table-ordering')],
        ['leaf', $L('Kalori & Alerjen', 'Calorie & Allergen'), $L('Yönetmeliğe uygun besin ve alerjen bilgisi.', 'Regulation-ready nutrition and allergen info.'), $f('kalori-alerjen', 'calorie-allergen')],
        ['languages', $L('5 Dilde Menü', '5-Language Menu'), $L('Turist menüyü kendi dilinde görür.', 'Guests see the menu in their language.'), $f('coklu-dil', 'multilingual')],
      ] as [$ic, $h, $p, $href]): ?>
      <a class="fcard" href="<?= $href ?>">
        <span class="ic"><i data-lucide="<?= $ic ?>" style="width:21px;height:21px"></i></span>
        <h3><?= e($h) ?></h3>
        <p><?= e($p) ?></p>
      </a>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:26px;display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
      <a class="lift btn-ghost" href="<?= $nav['features'] ?>" style="height:44px;padding:0 20px;border-radius:12px;display:inline-flex;align-items:center;gap:6px;font-weight:600;text-decoration:none"><?= $L('Tüm özellikler', 'All features') ?> <i data-lucide="arrow-right" style="width:15px;height:15px"></i></a>
      <a class="lift btn-ghost" href="<?= $nav['pricing'] ?>" style="height:44px;padding:0 20px;border-radius:12px;display:inline-flex;align-items:center;gap:6px;font-weight:600;text-decoration:none"><?= $L('Fiyatları gör', 'See pricing') ?> <i data-lucide="arrow-right" style="width:15px;height:15px"></i></a>
    </div>
  </div>
</section>
