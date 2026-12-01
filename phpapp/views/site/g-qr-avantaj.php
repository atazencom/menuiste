<?php /* Rehber: QR menü avantajları — $L, $isEn, $nav, $faq, $demoUrl scope'ta */
$benefits = $isEn ? [
    ['refresh-cw', 'Instant updates', 'Edit a price, item or photo once and the menu updates on every table — no reprinting.'],
    ['printer', 'Zero print cost', 'No design, print or reprint runs; the biggest recurring menu cost disappears.'],
    ['languages', 'Multi-language', 'The menu opens in the guest\'s own language across 5 languages, so tourists order confidently.'],
    ['shopping-cart', 'Table ordering', 'Guests order from the table; it reaches the kitchen with the table number and a sound alert.'],
    ['heart-pulse', 'Calorie & allergen ready', 'Show calorie, nutrition and allergen info, aligned with Türkiye\'s 1 July 2026 rules.'],
    ['sparkles', 'Higher average check', 'Photos and highlighted signature items lift orders; with no commission the gains stay with you.'],
] : [
    ['refresh-cw', 'Anında güncelleme', 'Fiyat, ürün ya da fotoğrafı bir kez düzenlersiniz; menü tüm masalarda güncellenir — yeniden baskı yok.'],
    ['printer', 'Sıfır baskı maliyeti', 'Tasarım, baskı ya da yeniden baskı yok; en büyük tekrarlayan menü maliyeti ortadan kalkar.'],
    ['languages', 'Çok dil', 'Menü, 5 dil arasında müşterinin kendi dilinde açılır; turistler rahatça sipariş verir.'],
    ['shopping-cart', 'Masadan sipariş', 'Müşteri masadan sipariş verir; mutfağa masa numarası ve sesli bildirimle ulaşır.'],
    ['heart-pulse', 'Kalori & alerjen uyumu', '1 Temmuz 2026 düzenlemesine uygun kalori, besin değeri ve alerjen bilgisini gösterin.'],
    ['sparkles', 'Daha yüksek sepet ortalaması', 'Fotoğraf ve öne çıkarılan imza ürünler siparişi artırır; komisyon olmadığı için kazanç sizde kalır.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Rehber','Guide') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('QR menü <span class="d">avantajları</span>','QR menu <span class="d">benefits</span>') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Neden QR menü? Anında güncelleme, sıfır baskı maliyeti, çok dil, masadan sipariş ve yönetmelik uyumu, QR menüyü kağıt menüye göre açık ara öne çıkarır. Aşağıda QR menünün somut avantajlarını ve işletmenize nasıl değer kattığını topladık.',
        'Why a QR menu? Instant updates, zero print cost, multi-language, table ordering and compliance put it well ahead of paper. Below we gathered the concrete benefits of a QR menu and how it adds value to your business.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('QR menünün somut avantajları','Concrete benefits of a QR menu') ?></h2>
    <div style="display:flex;flex-direction:column;gap:14px">
      <?php foreach ($benefits as [$ic, $h, $p]): ?>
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
      <h2>What about the downsides?</h2>
      <p>Some guests are used to paper menus. That is why menüiste also supports a paper menu you can keep alongside QR, so no one is left out. Setup needs no hardware, app or technical skills — most businesses go live in 15–30 minutes and can try the panel free with a 20-minute live demo.</p>
      <h2>Does a QR menu pay for itself?</h2>
      <p>Usually, yes. Zeroed print costs, a higher average check from a photo-rich menu, and fewer service errors from table ordering add up quickly — and with no per-order commission, those gains stay with you.</p>
      <p>See the <a href="/en/table-ordering-system">table ordering system</a> or read <a href="/en/what-is-a-digital-menu">what a digital menu is</a>.</p>
    <?php else: ?>
      <h2>Peki dezavantajları?</h2>
      <p>Bazı müşteriler kağıt menüye alışkındır. Bu yüzden menüiste, QR'ın yanında tutabileceğiniz bir kağıt menüyü de destekler; kimse dışarıda kalmaz. Kurulum donanım, uygulama ya da teknik bilgi gerektirmez — çoğu işletme 15–30 dakikada yayına geçer ve paneli 20 dakikalık canlı demoyla ücretsiz deneyebilir.</p>
      <h2>QR menü kendini amorti eder mi?</h2>
      <p>Genelde evet. Sıfırlanan baskı maliyeti, fotoğraflı menüyle yükselen sepet ortalaması ve masadan siparişle azalan servis hatası hızla toplanır — üstelik sipariş başına komisyon olmadığı için bu kazanç sizde kalır.</p>
      <p><a href="/masadan-siparis-sistemi">Masadan sipariş sistemine</a> bakın ya da <a href="/dijital-menu-nedir">dijital menü nedir</a> yazısını okuyun.</p>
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
