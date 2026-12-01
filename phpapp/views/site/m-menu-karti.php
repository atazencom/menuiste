<?php /* Menü kartı tasarımı — $L, $isEn, $nav, $faq, $demoUrl, $t scope'ta */
$rows = $isEn ? [
    ['layout-template', 'Pick a template', 'Start from a ready, mobile-friendly card layout suited to your venue and edit from there.'],
    ['palette', 'Color & fonts', 'Match your brand: choose colors, fonts and a title so the card feels like yours, not a stock design.'],
    ['type', 'Clear prompt & QR', 'Add a short line like "Scan for the menu" and a table-specific QR code that opens your digital menu.'],
    ['printer', 'Print-ready PDF', 'Export a 10×15 cm print-ready PDF in one click and print it on any printer or print shop.'],
] : [
    ['layout-template', 'Şablon seçin', 'İşletmenize uygun, mobil uyumlu hazır bir kart düzeninden başlayın ve üzerinde düzenleyin.'],
    ['palette', 'Renk & yazı tipi', 'Markanıza uydurun: renk, yazı tipi ve başlık seçin ki kart hazır tasarım değil, size ait görünsün.'],
    ['type', 'Net çağrı & QR', '"Menü için okutun" gibi kısa bir satır ve dijital menünüzü açan masaya özel QR kod ekleyin.'],
    ['printer', 'Baskıya hazır PDF', 'Tek tıkla 10×15 cm baskıya hazır PDF alın; herhangi bir yazıcı ya da matbaada bastırın.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Tasarım · Menü kartı','Design · Menu card') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Menü kartı <span class="d">tasarımı</span>','Menu card <span class="d">design</span>') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'İyi bir menü kartı sade, okunaklı ve markanızla uyumludur; üzerinde masaya özel bir QR kod bulunur. Müşteri okutunca dijital menünüz açılır. Aşağıda etkili menü kartı fikirlerini ve kartınızı dakikalar içinde nasıl tasarlayıp baskıya hazır alacağınızı anlattık.',
        'A good menu card is clean, legible and on-brand, carrying a table-specific QR code. Scanning it opens your digital menu. Below are effective menu card ideas and how to design yours and get it print-ready in minutes.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('Menü kartı tasarımının 4 adımı','4 steps to a menu card design') ?></h2>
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
      <h2>Menu card design ideas that work</h2>
      <ul>
        <li><strong>Keep it uncluttered.</strong> One clear title, a short prompt and the QR — nothing competing for attention.</li>
        <li><strong>Make the QR obvious.</strong> Give it space and a call to action so guests know exactly what to do.</li>
        <li><strong>Stay on-brand.</strong> Reuse your logo colors and a matching font so the card looks intentional.</li>
      </ul>
      <p>Because the QR code stays the same when you update the menu, you design the card once and never reprint for a price change.</p>
      <p>See the <a href="/en/features/table-cards">table QR cards feature</a>, or read about <a href="/en/menu-with-photos">a menu with photos</a>.</p>
    <?php else: ?>
      <h2>İşe yarayan menü kartı fikirleri</h2>
      <ul>
        <li><strong>Sade tutun.</strong> Tek net başlık, kısa bir çağrı ve QR — dikkati bölen başka şey olmasın.</li>
        <li><strong>QR'ı belirgin yapın.</strong> Ona yer ve bir çağrı metni verin ki müşteri ne yapacağını net bilsin.</li>
        <li><strong>Marka bütünlüğü.</strong> Logo renklerinizi ve uyumlu bir yazı tipini kullanın ki kart özenli görünsün.</li>
      </ul>
      <p>Menüyü güncellediğinizde QR kod aynı kaldığı için kartı bir kez tasarlarsınız ve fiyat değişiminde asla yeniden bastırmazsınız.</p>
      <p><a href="/ozellikler/masa-kartlari">Masa QR kartları özelliğine</a> bakın ya da <a href="/gorselli-menu">görselli menüyü</a> okuyun.</p>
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
