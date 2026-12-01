<?php /* Rehber: ücretsiz QR menü — $L, $isEn, $nav, $faq, $demoUrl scope'ta */
$rows = $isEn ? [
    ['Menu updates (price, sold-out)', false, true],
    ['Multi-language menu (5 languages)', false, true],
    ['Table-side ordering + live board', false, true],
    ['Calorie & allergen (compliance)', false, true],
    ['Print-ready table QR cards', false, true],
    ['Photos, categories, promo banner', false, true],
    ['Order commission', 'Varies', 'None'],
    ['Cost', 'Free (static only)', '₺699–999/mo'],
] : [
    ['Menü güncelleme (fiyat, tükendi)', false, true],
    ['Çok dilli menü (5 dil)', false, true],
    ['Masadan sipariş + canlı pano', false, true],
    ['Kalori & alerjen (uyum)', false, true],
    ['Baskıya hazır masa QR kartları', false, true],
    ['Fotoğraf, kategori, kampanya bandı', false, true],
    ['Sipariş komisyonu', 'Değişir', 'Yok'],
    ['Maliyet', 'Ücretsiz (yalnız statik)', '699–999 ₺/ay'],
];
$yes = '<span style="color:#16a34a;font-weight:700">✓</span>';
$no  = '<span style="color:#dc2626;font-weight:700">✕</span>';
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Rehber','Guide') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Ücretsiz QR menü: <span class="d">gerçekten bedava mı?</span>','Free QR menu: <span class="d">is it really free?</span>') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Ücretsiz QR menü ararken çoğu kişi bir "QR kod üreticisi" ile karşılaşır. Bunlar menünüzün PDF\'ine bir kod oluşturur; ama menü güncellenmez, çok dil, sipariş ve yönetmelik uyumu sunmaz. Aradaki farkı ve menüiste ile ücretsiz nasıl deneyeceğinizi anlattık.',
        'When looking for a free QR menu, most people find a "QR code generator". These turn your menu PDF into a code, but the menu does not update and offers no multi-language, ordering or compliance. Here is the difference — and how to try menüiste for free.'
      ) ?></p>
      <div style="margin-top:24px;display:flex;gap:12px;flex-wrap:wrap">
        <a class="lift btn-primary" href="<?= $demoUrl ?>" style="height:48px;padding:0 22px;border-radius:14px;display:inline-flex;align-items:center;gap:8px;font-weight:600;text-decoration:none"><i data-lucide="scan-line" style="width:17px;height:17px"></i> <?= $L('20 dk ücretsiz demo','20-min free demo') ?></a>
        <a class="lift btn-ghost" href="/qr-menu-nasil-yapilir" style="height:48px;padding:0 22px;border-radius:14px;display:inline-flex;align-items:center;gap:8px;font-weight:600;text-decoration:none"><?= $L('QR menü nasıl yapılır?','How to make a QR menu?') ?></a>
      </div>
    </div>
  </div>
</section>

<section class="sec" style="padding-top:8px">
  <div class="wrap" style="max-width:820px">
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:18px"><?= $L('Ücretsiz jeneratör vs tam sistem','Free generator vs full system') ?></h2>
    <div style="overflow-x:auto;border:1px solid #e7e5e1;border-radius:16px;background:#fff">
      <table style="width:100%;border-collapse:collapse;font-size:15px;min-width:520px">
        <thead>
          <tr style="background:rgba(194,65,12,.06)">
            <th style="text-align:left;padding:14px 16px;font-weight:700;color:#2b2a30"><?= $L('Özellik','Feature') ?></th>
            <th style="padding:14px 12px;font-weight:700;color:#78716c"><?= $L('Ücretsiz jeneratör','Free generator') ?></th>
            <th style="padding:14px 12px;font-weight:800;color:#c2410c">menüiste</th>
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
      <h2>Try the full panel free for 20 minutes</h2>
      <p>Instead of a limited free generator, you can try the real menüiste panel free with a <a href="<?= $demoUrl ?>">20-minute live demo</a> — no credit card, no setup. Add items, design a QR card and place a test order to see exactly how it works. If it fits, we launch you the same day.</p>
      <h2>When does a free generator make sense?</h2>
      <p>If you only need to display a static menu that rarely changes and you do not want ordering, languages or compliance features, a free QR code generator can be enough. The moment you need to update prices without reprinting, serve tourists, take orders or show calorie and allergen info, a full system pays for itself in saved time and higher orders.</p>
      <p>See <a href="/en/pricing">transparent pricing</a> — no commission, no hidden fees — or read <a href="/en/how-to-make-a-qr-menu">how to make a QR menu</a> step by step.</p>
    <?php else: ?>
      <h2>Tam paneli 20 dakika ücretsiz deneyin</h2>
      <p>Sınırlı bir ücretsiz jeneratör yerine, gerçek menüiste panelini <a href="<?= $demoUrl ?>">20 dakikalık canlı demoyla</a> ücretsiz deneyebilirsiniz — kredi kartı ya da kurulum yok. Ürün ekleyin, QR kartı tasarlayın, deneme siparişi verin ve tam olarak nasıl çalıştığını görün. Uygun bulursanız aynı gün yayına alırız.</p>
      <h2>Ücretsiz jeneratör ne zaman mantıklı?</h2>
      <p>Yalnızca nadiren değişen statik bir menü göstermek istiyorsanız ve sipariş, dil ya da uyum özelliklerine ihtiyacınız yoksa ücretsiz bir QR kod üreticisi yeterli olabilir. Ancak fiyatı yeniden baskı yapmadan güncellemek, turist ağırlamak, sipariş almak veya kalori-alerjen bilgisi göstermek istediğiniz an tam sistem, kazandırdığı zaman ve artan siparişle kendini amorti eder.</p>
      <p><a href="/fiyatlandirma">Şeffaf fiyatlandırmayı</a> görün — komisyon yok, gizli ücret yok — ya da adım adım <a href="/qr-menu-nasil-yapilir">QR menü nasıl yapılır</a> yazısını okuyun.</p>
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
