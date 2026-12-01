<?php /* Kafeler için — $lang, $t, $L, $nav, $demoUrl, $isEn scope'ta */
$f = fn($tr, $en) => $isEn ? "/en/features/$en" : "/ozellikler/$tr";
?>
<section class="sec" style="padding-bottom:24px">
  <div class="wrap" style="max-width:760px">
    <span class="kicker-line two"><?= $L('Çözümler · Kafeler', 'Solutions · Cafés') ?></span>
    <h1 class="h1" style="margin-top:14px"><?= $L('Kafeler için hızlı kurulan <span class="d">QR menü</span>', 'Fast-to-launch <span class="d">QR menu</span> for cafés') ?></h1>
    <p class="lead" style="margin-top:16px"><?= $L('Kahvenizin, tatlınızın ve mevsimlik lezzetlerinizin en iyi göründüğü yer: fotoğraflı dijital menü. Dakikalar içinde kurun, yoğun saatte garson yükünü azaltın, kampanyalarınızı menünün en üstünde duyurun.', 'The best place to show off your coffee, desserts and seasonal specials: a photo-rich digital menu. Set it up in minutes, ease the waiter load during rush hours and announce your campaigns right at the top of the menu.') ?></p>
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
        ['image', $L('Fotoğraflı menü', 'Photo-rich menu'), $L('Her ürün iştah açan fotoğrafıyla görünür; latte, cheesecake ya da mevsim tabağı kendini satar.', 'Every item shows with an appetizing photo; the latte, cheesecake or seasonal plate sells itself.')],
        ['megaphone', $L('Kampanya & duyuru bandı', 'Promo & announcement banner'), $L('Günün kahvesi, mutlu saatler veya yeni tatlıyı menünün en üstünde duyurun, tek tıkla değiştirin.', 'Announce the coffee of the day, happy hours or a new dessert at the top of the menu; change it in one tap.')],
        ['timer', $L('Yoğun saatte rahatlama', 'Relief during rush'), $L('Müşteri QR ile hızlı sipariş verir; garson sürekli masa dolaşmak yerine servise odaklanır.', 'Guests order quickly via QR, so staff focus on service instead of constant table rounds.')],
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
    <h2><?= $L('Dakikalar içinde kurulur', 'Up and running in minutes') ?></h2>
    <?php if ($isEn): ?>
      <p>Cafés move fast, and so does the setup. Upload a photo of your paper menu and let AI pull out the categories, items and prices; tidy it up, add your photos and you are live the same day. No hardware, no app for your guests — it works on any phone straight from the QR card on the table.</p>
    <?php else: ?>
      <p>Kafeler hızlı çalışır, kurulum da öyle. Kağıt menünüzün fotoğrafını yükleyin; yapay zekâ kategorileri, ürünleri ve fiyatları çıkarsın. Düzenleyin, fotoğraflarınızı ekleyin ve aynı gün yayına geçin. Donanım yok, müşteriye uygulama yok — masadaki QR karttan her telefonda doğrudan açılır.</p>
    <?php endif; ?>

    <h2><?= $L('Duyuru bandıyla her gün taze', 'Fresh every day with the promo banner') ?></h2>
    <?php if ($isEn): ?>
      <p>Cafés live on seasonality. Put the day's special, a limited-time dessert or a loyalty offer on the announcement banner at the top of the menu — guests see it the moment they scan. Change it whenever you like; the menu updates instantly for everyone.</p>
    <?php else: ?>
      <p>Kafeler mevsimsellikle yaşar. Günün spesiyalini, sınırlı süreli tatlıyı ya da sadakat teklifini menünün en üstündeki duyuru bandına koyun — müşteri QR okutur okutmaz görür. Dilediğinizde değiştirin; menü herkes için anında güncellenir.</p>
    <?php endif; ?>

    <h2><?= $L('Sadakat ve Google yorumları', 'Loyalty and Google reviews') ?></h2>
    <?php if ($isEn): ?>
      <p>A smooth experience turns into a five-star review. The table cards include a Google review shield that guides happy guests to leave a public review while quietly capturing feedback that needs attention. Over time this lifts your rating and brings in new customers searching nearby.</p>
    <?php else: ?>
      <p>Sorunsuz bir deneyim, beş yıldızlı yoruma dönüşür. Masa kartlarındaki Google yorum kalkanı, memnun müşteriyi kamuya açık yoruma yönlendirirken; ilgilenilmesi gereken geri bildirimi sessizce toplar. Zamanla puanınız yükselir, yakınınızda arama yapan yeni müşteriler gelir.</p>
    <?php endif; ?>
  </div>
</section>

<!-- İLGİLİ ÖZELLİKLER -->
<section class="sec" style="padding-top:8px">
  <div class="wrap">
    <div style="text-align:center;max-width:560px;margin:0 auto 26px">
      <span class="kicker-line two"><?= $L('İlgili özellikler', 'Related features') ?></span>
      <h2 style="font-size:clamp(24px,3.4vw,30px);font-weight:800;letter-spacing:-.02em;margin-top:12px"><?= $L('Kafe senaryosunda öne çıkanlar', 'What matters most for cafés') ?></h2>
    </div>
    <div class="grid-feat">
      <?php foreach ([
        ['qr-code', $L('QR Dijital Menü', 'QR Digital Menu'), $L('Fotoğraflı, her telefonda çalışan menü.', 'Photo-rich menu that works on any phone.'), $f('qr-menu', 'qr-menu')],
        ['sparkles', $L('Yapay Zekâ ile Menü', 'AI Menu Setup'), $L('Kağıt menünün fotoğrafından hızlı kurulum.', 'Fast setup from a photo of the paper menu.'), $f('yapay-zeka-menu', 'ai-menu')],
        ['printer', $L('Masa QR Kartları', 'Table QR Cards'), $L('Baskıya hazır kartlar, Google yorum kalkanı.', 'Print-ready cards with a Google review shield.'), $f('masa-kartlari', 'table-cards')],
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
