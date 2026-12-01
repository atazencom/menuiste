<?php /* Rehber: temassız menü — $L, $isEn, $nav, $faq, $demoUrl scope'ta */
$benefits = $isEn ? [
    ['hand', 'Touch-free', 'Guests use their own phone; no shared paper or screen passes from hand to hand.'],
    ['shield-check', 'Hygienic', 'A cleaner, more reassuring experience — especially in busy venues.'],
    ['smartphone', 'No app needed', 'Scan with the phone camera; the menu opens instantly in the browser on iOS and Android.'],
    ['refresh-cw', 'Always current', 'Prices, sold-out items and campaigns update instantly for every table.'],
] : [
    ['hand', 'Dokunmadan', 'Müşteri kendi telefonunu kullanır; ortak kağıt ya da ekran elden ele dolaşmaz.'],
    ['shield-check', 'Hijyenik', 'Daha temiz, güven veren bir deneyim — özellikle yoğun mekânlarda.'],
    ['smartphone', 'Uygulama gerekmez', 'Kamerayla okutulur; menü iOS ve Android\'de anında tarayıcıda açılır.'],
    ['refresh-cw', 'Her zaman güncel', 'Fiyat, tükenen ürün ve kampanyalar tüm masalarda anında güncellenir.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Rehber','Guide') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Temassız menü: <span class="d">dokunmadan menü</span>','Contactless menu: <span class="d">touch-free</span>') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Temassız menü, müşterinin ortak bir kağıt ya da ekrana dokunmadan, kendi telefonuyla masadaki QR kodu okutarak eriştiği dijital menüdür. Hijyeniktir, herkes menüyü kendi telefonunda rahatça inceler ve isterse yerinden sipariş verir. İşte nasıl çalıştığı.',
        'A contactless menu is a digital menu guests reach by scanning a table QR with their own phone — without touching a shared paper or screen. It is hygienic, everyone browses comfortably on their own device and can order from their seat. Here is how it works.'
      ) ?></p>
      <div style="margin-top:24px;display:flex;gap:12px;flex-wrap:wrap">
        <a class="lift btn-primary" href="<?= $nav['contact'] ?>" style="height:48px;padding:0 22px;border-radius:14px;display:inline-flex;align-items:center;gap:8px;font-weight:600;text-decoration:none"><i data-lucide="rocket" style="width:17px;height:17px"></i> <?= $L('Ücretsiz başlayın','Start free') ?></a>
        <a class="lift btn-ghost" href="<?= $demoUrl ?>" style="height:48px;padding:0 22px;border-radius:14px;display:inline-flex;align-items:center;gap:8px;font-weight:600;text-decoration:none"><i data-lucide="scan-line" style="width:17px;height:17px"></i> <?= $L('Demoyu incele','View demo') ?></a>
      </div>
    </div>
  </div>
</section>

<section class="sec" style="padding-top:8px;padding-bottom:24px">
  <div class="wrap">
    <div class="grid-feat">
      <?php foreach ($benefits as [$ic, $h, $p]): ?>
      <div class="fcard" style="cursor:default">
        <span class="ic"><i data-lucide="<?= $ic ?>" style="width:21px;height:21px"></i></span>
        <h3><?= e($h) ?></h3>
        <p><?= e($p) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sec" style="padding-top:6px">
  <div class="wrap prose">
    <?php if ($isEn): ?>
      <h2>Contactless from menu to order</h2>
      <p>A truly contactless experience does not stop at viewing the menu. With menüiste, guests scan the table QR, browse the menu in their own language, and place an order without flagging a waiter; the order drops into your live board with the table number and a sound alert. Nothing shared, nothing touched — from the first scan to the final order.</p>
      <h2>Setting up a contactless menu</h2>
      <p>Sign up, add your items (or let AI read a photo of your paper menu), and download print-ready QR cards for each table. No hardware and no app for guests — it works on any phone. Try the panel free with a 20-minute live demo before you commit.</p>
      <p>See <a href="/en/features/qr-menu">the QR menu</a> and <a href="/en/features/table-ordering">table ordering</a> for the details.</p>
    <?php else: ?>
      <h2>Menüden siparişe kadar temassız</h2>
      <p>Gerçekten temassız bir deneyim, menüyü görmekle bitmez. menüiste ile müşteriler masadaki QR kodu okutur, menüyü kendi dilinde inceler ve garson çağırmadan sipariş verir; sipariş masa numarası ve sesli bildirimle canlı panonuza düşer. İlk okutmadan son siparişe kadar hiçbir şey ortak kullanılmaz, hiçbir şeye dokunulmaz.</p>
      <h2>Temassız menüyü kurmak</h2>
      <p>Kaydolun, ürünlerinizi ekleyin (ya da yapay zekâ kağıt menünüzün fotoğrafını okusun) ve her masa için baskıya hazır QR kartlarını indirin. Donanım yok, müşteriye uygulama yok — her telefonda çalışır. Karar vermeden önce paneli 20 dakikalık canlı demoyla ücretsiz deneyin.</p>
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
