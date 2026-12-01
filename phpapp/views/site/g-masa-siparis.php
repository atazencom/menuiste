<?php /* Rehber: masadan sipariş sistemi — $L, $isEn, $nav, $faq, $demoUrl scope'ta */
$steps = $isEn ? [
    ['Guest scans the table QR', 'The menu opens instantly in the browser — no app to download, on any phone.'],
    ['Picks items and adds a note', 'The guest browses in their own language, adds items to the cart and can leave a note.'],
    ['Sends the order from the table', 'One tap sends the order; there is no waiting to catch a waiter\'s eye.'],
    ['It drops into your live board', 'The order appears with the table number and a sound alert, routed to kitchen or bar.'],
    ['Staff confirm and serve', 'Waiter and bill calls are supported, and the tab is kept per table until checkout.'],
] : [
    ['Müşteri masadaki QR\'ı okutur', 'Menü tarayıcıda anında açılır — indirilecek uygulama yok, her telefonda çalışır.'],
    ['Ürünleri seçer, not ekler', 'Müşteri kendi dilinde gezer, ürünleri sepete ekler ve dilerse not bırakır.'],
    ['Siparişi masadan gönderir', 'Tek dokunuşla sipariş gider; garsona göz kırpmayı beklemek yoktur.'],
    ['Sipariş canlı panonuza düşer', 'Sipariş masa numarası ve sesli bildirimle görünür, mutfak ya da bara yönlenir.'],
    ['Personel onaylar ve servis eder', 'Garson ve hesap çağırma desteklenir, adisyon hesaba kadar masa bazında tutulur.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Rehber','Guide') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Masadan sipariş <span class="d">sistemi</span>','Table ordering <span class="d">system</span>') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Masadan sipariş sistemi, müşterinin masadaki QR kodu okutup menüden seçerek kendi telefonundan sipariş verdiği bir düzendir. Sipariş, masa numarasıyla canlı panonuza sesli bildirimle düşer. Aşağıda sistemin nasıl işlediğini ve komisyonsuz kurulumunu anlattık.',
        'A table ordering system lets guests scan the table QR, pick from the menu and order from their own phone. The order drops into your live board with the table number and a sound alert. Below is how it works and how to set it up commission-free.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('Masadan sipariş nasıl işler?','How table ordering works') ?></h2>
    <div style="display:flex;flex-direction:column;gap:14px">
      <?php foreach ($steps as $i => [$sh, $sp]): ?>
      <div style="display:flex;gap:16px;align-items:flex-start;background:#fff;border:1px solid #e7e5e1;border-radius:16px;padding:18px 20px;box-shadow:0 3px 12px rgba(28,25,23,.04)">
        <span style="flex:none;width:38px;height:38px;border-radius:11px;background:rgba(194,65,12,.1);color:#c2410c;display:grid;place-items:center;font-family:Sora,sans-serif;font-weight:800;font-size:17px"><?= $i + 1 ?></span>
        <div>
          <h3 style="font-size:17.5px;font-weight:700;color:#2b2a30;margin-bottom:5px"><?= e($sh) ?></h3>
          <p style="font-size:15px;line-height:1.65;color:#57534e"><?= e($sp) ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sec" style="padding-top:6px">
  <div class="wrap prose">
    <?php if ($isEn): ?>
      <h2>Does it replace waiters?</h2>
      <p>No — it reduces their load. Instead of constantly taking orders, your team focuses on service and guest relations. During rush hours, self-ordering from the table cuts waits and order errors, and the kitchen gets a clear, written order with the correct table number.</p>
      <h2>Commission-free, hardware-free</h2>
      <ul>
        <li><strong>No per-order commission.</strong> You pay a flat monthly price; the gains stay with you.</li>
        <li><strong>Kitchen/bar routing.</strong> Orders reach the right station automatically.</li>
        <li><strong>No devices to buy.</strong> Guests use their own phones; you use any screen for the board.</li>
      </ul>
      <p>See <a href="/en/features/table-ordering">the ordering feature</a> or read the <a href="/en/qr-menu-benefits">benefits of a QR menu</a>.</p>
    <?php else: ?>
      <h2>Garsonun yerini alır mı?</h2>
      <p>Hayır — yükünü azaltır. Ekibiniz sürekli sipariş almak yerine servise ve müşteri ilişkisine odaklanır. Yoğun saatlerde masadan sipariş, bekleme ve sipariş hatasını azaltır; mutfak, doğru masa numarasıyla net ve yazılı bir sipariş alır.</p>
      <h2>Komisyonsuz, cihazsız</h2>
      <ul>
        <li><strong>Sipariş başına komisyon yok.</strong> Aylık sabit ücret ödersiniz; kazanç sizde kalır.</li>
        <li><strong>Mutfak/bar yönlendirme.</strong> Siparişler otomatik olarak doğru noktaya gider.</li>
        <li><strong>Alınacak cihaz yok.</strong> Müşteri kendi telefonunu kullanır; pano için herhangi bir ekran yeter.</li>
      </ul>
      <p><a href="/ozellikler/masadan-siparis">Sipariş özelliğine</a> bakın ya da <a href="/qr-menu-avantajlari">QR menü avantajlarını</a> okuyun.</p>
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
