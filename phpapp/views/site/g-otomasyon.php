<?php /* Restoran otomasyon sistemi — $L, $isEn, $nav, $faq, $demoUrl scope'ta */
$rows = $isEn ? [
    ['qr-code', 'QR menu', 'A digital menu that updates instantly, in 5 languages, with no reprinting.'],
    ['list-checks', 'Table ordering & live board', 'Guests order from the table; orders route to kitchen or bar with a sound alert and the table number.'],
    ['receipt', 'Tabs & checks', 'Per-table tabs update automatically as orders come in, so the final check is always correct.'],
    ['settings-2', 'One panel', 'Menu, orders, tabs and cards in a single cloud panel — no juggling separate tools.'],
] : [
    ['qr-code', 'QR menü', 'Anında güncellenen, 5 dilde ve yeniden baskı gerektirmeyen dijital menü.'],
    ['list-checks', 'Masadan sipariş & canlı pano', 'Müşteri masadan sipariş verir; sipariş sesli bildirim ve masa numarasıyla mutfak ya da bara yönlenir.'],
    ['receipt', 'Adisyon & hesap', 'Masa adisyonu siparişler geldikçe otomatik güncellenir; son hesap her zaman doğrudur.'],
    ['settings-2', 'Tek panel', 'Menü, sipariş, adisyon ve kartlar tek bulut panelinde — ayrı araçlarla uğraşmak yok.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Rehber','Guide') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Restoran otomasyon <span class="d">sistemi</span>','Restaurant automation <span class="d">system</span>') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Restoran otomasyon sistemi; menü, sipariş, adisyon ve mutfak akışını tek platformda otomatikleştirir. menüiste QR menü, masadan sipariş, canlı pano ve masa adisyonunu birleştirir; personel manuel işten kurtulur, hata ve zaman kaybı azalır. Kafe ve restoran otomasyonuna komisyonsuz geçersiniz.',
        'A restaurant automation system automates menu, ordering, tabs and kitchen flow on one platform. menüiste combines QR menu, table ordering, live board and table tabs; staff are freed from manual work and errors and lost time drop. Move to café and restaurant automation with no commission.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('Otomasyon sistemi neleri kapsar?','What the automation covers') ?></h2>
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
      <h2>Automation that fits a café, not just a chain</h2>
      <p>Full restaurant automation used to mean expensive registers, servers and setup. menüiste runs in the cloud on the devices you already own, for a flat monthly fee with no commission. Even a small café can automate ordering and tabs, cutting errors and freeing staff for service.</p>
      <h2>No disruption to switch</h2>
      <ul>
        <li><strong>Use alongside paper.</strong> Move your team over step by step.</li>
        <li><strong>AI setup.</strong> A photo of your menu becomes a working digital menu in minutes.</li>
        <li><strong>No hardware.</strong> Nothing to buy, install or maintain.</li>
      </ul>
      <p>See the <a href="/en/restaurant-digitalization">restaurant digitalization guide</a> or the <a href="/en/pos-tab-system">tab system</a>.</p>
    <?php else: ?>
      <h2>Zincire değil, kafeye de uyan otomasyon</h2>
      <p>Tam restoran otomasyonu eskiden pahalı yazarkasa, sunucu ve kurulum demekti. menüiste bulutta, zaten sahip olduğunuz cihazlarda, aylık sabit ücretle ve komisyonsuz çalışır. Küçük bir kafe bile sipariş ve adisyonu otomatikleştirip hatayı azaltır ve personeli servise ayırır.</p>
      <h2>Geçişte kesinti yok</h2>
      <ul>
        <li><strong>Kağıtla birlikte kullanın.</strong> Ekibinizi adım adım geçirin.</li>
        <li><strong>Yapay zekâ kurulumu.</strong> Menünüzün fotoğrafı dakikalar içinde çalışan bir dijital menüye dönüşür.</li>
        <li><strong>Cihaz yok.</strong> Alınacak, kurulacak ya da bakımı yapılacak bir şey yok.</li>
      </ul>
      <p><a href="/restoran-dijitallesme">Restoran dijitalleşme rehberine</a> ya da <a href="/adisyon-programi">adisyon programına</a> bakın.</p>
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
