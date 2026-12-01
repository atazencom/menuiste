<?php /* Rehber: dijital menü nedir — $L, $isEn, $nav, $faq, $demoUrl scope'ta */
$rows = $isEn ? [
    ['Update prices instantly', false, true],
    ['Print & reprint cost', 'Every change', 'None'],
    ['Photos per item', 'Limited', true],
    ['Multi-language (5 languages)', false, true],
    ['Calorie & allergen info', 'Hard to fit', true],
    ['Table-side ordering', false, true],
    ['Wear and tear', 'Yes', 'None'],
] : [
    ['Fiyatı anında güncelleme', false, true],
    ['Baskı & yeniden baskı maliyeti', 'Her değişiklikte', 'Yok'],
    ['Ürün başına fotoğraf', 'Sınırlı', true],
    ['Çok dil (5 dil)', false, true],
    ['Kalori & alerjen bilgisi', 'Sığdırması zor', true],
    ['Masadan sipariş', false, true],
    ['Yıpranma', 'Var', 'Yok'],
];
$yes = '<span style="color:#16a34a;font-weight:700">✓</span>';
$no  = '<span style="color:#dc2626;font-weight:700">✕</span>';
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Rehber','Guide') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Dijital menü <span class="d">nedir?</span>','What is a <span class="d">digital menu?</span>') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Dijital menü, işletmenizin ürünlerini telefon, tablet ya da ekran üzerinden gösteren elektronik menüdür. En yaygın biçimi, müşterinin masadaki karekodu okutarak eriştiği QR menüdür. Aşağıda dijital menünün kağıt menüye göre farkını ve dakikalar içinde nasıl oluşturulduğunu anlattık.',
        'A digital menu is an electronic menu that shows your items on a phone, tablet or screen. Its most common form is the QR menu, reached by scanning a code at the table. Below is how a digital menu differs from paper and how to create one in minutes.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:18px"><?= $L('Dijital menü vs kağıt menü','Digital menu vs paper menu') ?></h2>
    <div style="overflow-x:auto;border:1px solid #e7e5e1;border-radius:16px;background:#fff">
      <table style="width:100%;border-collapse:collapse;font-size:15px;min-width:520px">
        <thead>
          <tr style="background:rgba(194,65,12,.06)">
            <th style="text-align:left;padding:14px 16px;font-weight:700;color:#2b2a30"><?= $L('Özellik','Feature') ?></th>
            <th style="padding:14px 12px;font-weight:700;color:#78716c"><?= $L('Kağıt menü','Paper menu') ?></th>
            <th style="padding:14px 12px;font-weight:800;color:#c2410c"><?= $L('Dijital menü','Digital menu') ?></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
          <tr style="border-top:1px solid #eee">
            <td style="padding:12px 16px;color:#44403c"><?= e($r[0]) ?></td>
            <td style="text-align:center;padding:12px 12px;color:#57534e"><?= is_bool($r[1]) ? ($r[1] ? $yes : $no) : e($r[1]) ?></td>
            <td style="text-align:center;padding:12px 12px;color:#2b2a30;font-weight:600"><?= is_bool($r[2]) ? ($r[2] ? $yes : $no) : e($r[2]) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<section class="sec" style="padding-top:6px">
  <div class="wrap prose">
    <?php if ($isEn): ?>
      <h2>How to create a digital menu</h2>
      <p>With menüiste you do not need hardware, an app or technical skills. Sign up, add your items — or upload a photo of your paper menu and let AI extract the categories, items and prices — then download print-ready QR cards for your tables. Most businesses go live in 15–30 minutes and can try the panel free with a 20-minute live demo.</p>
      <h2>Is a digital menu the same as a QR menu?</h2>
      <p>A QR menu is the most common kind of digital menu: guests reach it by scanning a code at the table, no app needed. menüiste is a full digital menu system — QR menu plus multi-language, photos, table ordering and calorie-allergen info in one place.</p>
      <p>Learn more on <a href="/en/features/qr-menu">the QR menu page</a> or read <a href="/en/how-to-make-a-qr-menu">how to make a QR menu</a>.</p>
    <?php else: ?>
      <h2>Dijital menü nasıl oluşturulur?</h2>
      <p>menüiste ile donanıma, uygulamaya ya da teknik bilgiye ihtiyacınız yok. Kaydolun, ürünlerinizi ekleyin — ya da kağıt menünüzün fotoğrafını yükleyip yapay zekânın kategori, ürün ve fiyatları çıkarmasını sağlayın — ardından masalarınız için baskıya hazır QR kartlarını indirin. Çoğu işletme 15–30 dakikada yayına geçer ve paneli 20 dakikalık canlı demoyla ücretsiz deneyebilir.</p>
      <h2>Dijital menü ile QR menü aynı mı?</h2>
      <p>QR menü, dijital menünün en yaygın türüdür: müşteriler masadaki kodu okutarak erişir, uygulama gerekmez. menüiste tam bir dijital menü sistemidir — QR menünün yanında çok dil, fotoğraf, masadan sipariş ve kalori-alerjen bilgisi tek yerde.</p>
      <p>Daha fazlası için <a href="/ozellikler/qr-menu">QR menü sayfasına</a> bakın ya da <a href="/qr-menu-nasil-yapilir">QR menü nasıl yapılır</a> yazısını okuyun.</p>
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
