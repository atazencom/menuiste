<?php /* Barlar için — $lang, $t, $L, $nav, $demoUrl, $isEn scope'ta */
$f = fn($tr, $en) => $isEn ? "/en/features/$en" : "/ozellikler/$tr";
?>
<section class="sec" style="padding-bottom:24px">
  <div class="wrap" style="max-width:760px">
    <span class="kicker-line two"><?= $L('Çözümler · Barlar', 'Solutions · Bars') ?></span>
    <h1 class="h1" style="margin-top:14px"><?= $L('Barlar için <span class="d">el kaldırmadan sipariş</span>', '<span class="d">Order without raising a hand</span> for bars') ?></h1>
    <p class="lead" style="margin-top:16px"><?= $L('Gürültülü, kalabalık ve loş bir ortamda garsonu yakalamak zordur. Müşteri masadaki QR ile içkisini kendi seçer ve gönderir; sipariş doğrudan bara düşer. Bekleme azalır, masa başına tüketim artar, ekibiniz akışı kaybetmez.', 'In a loud, crowded, dimly lit room, flagging down a waiter is hard. Guests pick their drink from the table QR and send it; the order goes straight to the bar. Waiting drops, spend per table rises and your team never loses the flow.') ?></p>
    <div style="margin-top:24px;display:flex;gap:12px;flex-wrap:wrap">
      <a class="lift btn-primary" href="<?= $nav['contact'] ?>" style="height:48px;padding:0 22px;border-radius:13px;display:inline-flex;align-items:center;gap:8px;font-weight:600;text-decoration:none"><?= e($t('nav_start')) ?> <i data-lucide="arrow-right" style="width:16px;height:16px"></i></a>
      <a class="lift btn-ghost" href="<?= $demoUrl ?>" style="height:48px;padding:0 20px;border-radius:13px;display:inline-flex;align-items:center;gap:8px;font-weight:600;text-decoration:none"><i data-lucide="scan-line" style="width:17px;height:17px"></i> <?= $L('Demoyu İncele', 'View Demo') ?></a>
    </div>
  </div>
</section>

<!-- FAYDALAR -->
<section class="sec" style="padding-top:8px;padding-bottom:24px">
  <div class="wrap">
    <div class="grid-feat">
      <?php foreach ([
        ['volume-2', $L('Gürültüde bile net sipariş', 'Clear orders even in noise'), $L('Müzik yüksekken bağırmaya gerek yok; müşteri seçimini ekrandan yapar, sipariş bara yazılı düşer.', 'No need to shout over the music; guests choose on screen and the order lands at the bar in writing.')],
        ['martini', $L('Bara özel yönlendirme', 'Bar-station routing'), $L('İçecekler bar ekranına, mutfaktan gelenler ayrı düşer; barmen yalnızca hazırlayacağını görür.', 'Drinks go to the bar screen, kitchen items separately; the bartender sees only what to prepare.')],
        ['hand', $L('Garson çağırma', 'Waiter call'), $L('Tek dokunuşla garson çağrılır; el kaldırıp beklemek yerine talep panele anında iletilir.', 'Call a waiter in one tap; instead of raising a hand and waiting, the request hits the board instantly.')],
      ] as [$ic, $h, $p]): ?>
      <div class="fcard" style="cursor:default">
        <span class="ic"><i data-lucide="<?= $ic ?>" style="width:21px;height:21px"></i></span>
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
    <h2><?= $L('Gürültülü ortamda el kaldırmadan sipariş', 'Ordering without raising a hand in a loud room') ?></h2>
    <?php if ($isEn): ?>
      <p>A busy bar is the hardest place to get a waiter's attention. With menüiste the guest scans the QR at the table, browses the drink list with photos and prices, and sends the order — no shouting, no waving. Every order arrives with the table number, so a full round can be prepared and delivered without confusion.</p>
    <?php else: ?>
      <p>Kalabalık bir barda garsonun dikkatini çekmek en zor iştir. menüiste ile müşteri masadaki QR'ı okutur, içki listesini fotoğrafı ve fiyatıyla inceler ve siparişini gönderir — bağırmaya, el sallamaya gerek yok. Her sipariş masa numarasıyla gelir; koca bir tur karışıklık olmadan hazırlanıp servis edilir.</p>
    <?php endif; ?>

    <h2><?= $L('Mutfak / bar ayrımı ve hızlı adisyon', 'Kitchen/bar routing and quick tabs') ?></h2>
    <?php if ($isEn): ?>
      <p>Orders are split by station: cocktails and drinks route to the bar, food to the kitchen. The bar keeps a clean queue while the kitchen handles the rest. Open tabs let a table drink through the night; you close the running bill at the end and settle on your own register — with no commission from us.</p>
    <?php else: ?>
      <p>Siparişler istasyona göre ayrılır: kokteyller ve içecekler bara, yemekler mutfağa yönlenir. Bar temiz bir kuyruk tutarken mutfak gerisini halleder. Adisyon sayesinde masa gece boyunca içmeyi sürdürür; sonunda açık hesabı kapatır, tahsilatı kendi kasanızda yaparsınız — bizden komisyon çıkmaz.</p>
    <?php endif; ?>

    <h2><?= $L('Gece ve etkinlik senaryosu', 'Late nights and events') ?></h2>
    <?php if ($isEn): ?>
      <p>On a packed event night the QR does the heavy lifting. Guests keep ordering from their seats, the bar sees a steady queue instead of a crowd at the counter, and your table cards can carry the night's promo — a signature cocktail or a happy-hour window — right at the top of the menu.</p>
    <?php else: ?>
      <p>Kalabalık bir etkinlik gecesinde ağır işi QR yapar. Müşteriler yerlerinden sipariş vermeyi sürdürür, bar tezgâhta yığılma yerine düzenli bir kuyruk görür; masa kartlarınız da gecenin kampanyasını — imza kokteyli ya da mutlu saat aralığını — menünün en üstünde taşıyabilir.</p>
    <?php endif; ?>
  </div>
</section>

<!-- İLGİLİ ÖZELLİKLER -->
<section class="sec" style="padding-top:8px">
  <div class="wrap">
    <div style="text-align:center;max-width:560px;margin:0 auto 26px">
      <span class="kicker-line two"><?= $L('İlgili özellikler', 'Related features') ?></span>
      <h2 style="font-size:clamp(24px,3.4vw,30px);font-weight:800;letter-spacing:-.02em;margin-top:12px"><?= $L('Bar senaryosunda öne çıkanlar', 'What matters most for bars') ?></h2>
    </div>
    <div class="grid-feat">
      <?php foreach ([
        ['bell-ring', $L('Masadan Sipariş & Canlı Pano', 'Table Ordering & Live Board'), $L('Bara özel yönlendirme, garson çağırma, adisyon.', 'Bar routing, waiter calls and open tabs.'), $f('masadan-siparis', 'table-ordering')],
        ['qr-code', $L('QR Dijital Menü', 'QR Digital Menu'), $L('İçki listesi fotoğrafı ve fiyatıyla ekranda.', 'Drink list on screen with photos and prices.'), $f('qr-menu', 'qr-menu')],
        ['printer', $L('Masa QR Kartları', 'Table QR Cards'), $L('Loş ortamda okunaklı, baskıya hazır kartlar.', 'Print-ready cards, legible in low light.'), $f('masa-kartlari', 'table-cards')],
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
