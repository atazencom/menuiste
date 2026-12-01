<?php /* Restoran sipariş uygulaması — $L, $isEn, $nav, $faq, $demoUrl, $t scope'ta */
$rows = $isEn ? [
    ['qr-code', 'Scan, no download', 'Guests scan the table QR and the ordering app opens in the browser — no app store, no install for anyone.'],
    ['list-checks', 'Order from the table', 'Guests pick items and send the order themselves; it reaches you instantly with the table number.'],
    ['bell-ring', 'Live board with sound', 'Every order drops onto your live board with a sound alert, routed to kitchen or bar.'],
    ['receipt', 'Tabs & calls', 'Per-table tabs, waiter and bill calls are built in — no separate app to juggle.'],
] : [
    ['qr-code', 'Okut, indirme yok', 'Müşteri masadaki QR kodu okutur, sipariş uygulaması tarayıcıda açılır — uygulama mağazası ya da kurulum yok.'],
    ['list-checks', 'Masadan sipariş', 'Müşteri ürünleri seçip siparişi kendi gönderir; sipariş masa numarasıyla anında size ulaşır.'],
    ['bell-ring', 'Sesli canlı pano', 'Her sipariş sesli bildirimle canlı panonuza düşer, mutfak ya da bara yönlendirilir.'],
    ['receipt', 'Adisyon & çağrı', 'Masa bazında adisyon, garson ve hesap çağırma dahildir — ayrı bir uygulama yönetmezsiniz.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Sipariş','Ordering') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Restoran sipariş <span class="d">uygulaması</span>','Restaurant ordering <span class="d">app</span>') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Restoran sipariş uygulaması, müşterinin masadan kendi sipariş vermesini sağlar. menüiste tarayıcı tabanlıdır: müşteri QR okutur, uygulama indirmeden menüden seçip sipariş verir; sipariş masa numarasıyla canlı panonuza düşer. Komisyon yoktur, aylık sabit ücretle çalışır.',
        'A restaurant ordering app lets guests order from the table themselves. menüiste is browser-based: guests scan a QR, pick from the menu with no app install and order; the order drops into your live board with the table number. No commission, a flat monthly fee.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('Sipariş uygulaması nasıl işler?','How the ordering app works') ?></h2>
    <div style="display:flex;flex-direction:column;gap:14px">
      <?php foreach ($rows as [$ic, $h, $p]): ?>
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
      <h2>Why browser beats a native app</h2>
      <p>A native ordering app means every guest must find, download and open it — most simply won't. A browser-based ordering app opens the instant the QR is scanned, so nothing stands between the guest and the order. That single difference is the reason table conversion is far higher.</p>
      <h2>What it does for your floor</h2>
      <ul>
        <li><strong>Fewer errors.</strong> Orders arrive in writing with the table number, not shouted across the room.</li>
        <li><strong>Faster turns.</strong> Guests order the moment they're ready instead of waiting for a waiter.</li>
        <li><strong>No commission.</strong> Order volume never changes what you pay.</li>
      </ul>
      <p>See it in action on the <a href="/en/features/table-ordering">table ordering page</a>, or read about <a href="/en/self-order-system">the self-order system</a>.</p>
    <?php else: ?>
      <h2>Tarayıcı, neden mağaza uygulamasını geçer?</h2>
      <p>Mağazadan indirilen bir sipariş uygulaması, her müşterinin onu bulup indirmesini ve açmasını gerektirir — çoğu bunu yapmaz. Tarayıcı tabanlı sipariş uygulaması ise QR okutulur okutulmaz açılır; müşteri ile sipariş arasında hiçbir engel kalmaz. Masadan dönüşümün çok daha yüksek olmasının tek sebebi budur.</p>
      <h2>Salonunuza katkısı</h2>
      <ul>
        <li><strong>Daha az hata.</strong> Sipariş, salonda bağırarak değil masa numarasıyla yazılı gelir.</li>
        <li><strong>Hızlı devir.</strong> Müşteri garson beklemeden, hazır olduğu an sipariş verir.</li>
        <li><strong>Komisyon yok.</strong> Sipariş hacmi ödediğiniz tutarı asla değiştirmez.</li>
      </ul>
      <p>Çalışırken görmek için <a href="/ozellikler/masadan-siparis">masadan sipariş sayfasına</a> bakın ya da <a href="/garsonsuz-siparis-sistemi">garsonsuz sipariş sistemini</a> okuyun.</p>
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
