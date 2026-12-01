<?php /* Rehber: menü şablonu — $L, $isEn, $nav, $faq, $demoUrl scope'ta */
$rows = $isEn ? [
    ['Update anytime, no reprint', false, true],
    ['Photos per item', 'Limited', true],
    ['Multi-language (5 languages)', false, true],
    ['Calorie & allergen info', 'Hard to fit', true],
    ['Table-side ordering', false, true],
    ['Design cost per change', 'Every change', 'None'],
    ['Mobile-friendly', 'Depends', true],
] : [
    ['Yeniden baskısız güncelleme', false, true],
    ['Ürün başına fotoğraf', 'Sınırlı', true],
    ['Çok dil (5 dil)', false, true],
    ['Kalori & alerjen bilgisi', 'Sığdırması zor', true],
    ['Masadan sipariş', false, true],
    ['Değişiklik başına tasarım maliyeti', 'Her değişiklikte', 'Yok'],
    ['Mobil uyumlu', 'Değişir', true],
];
$yes = '<span style="color:#16a34a;font-weight:700">✓</span>';
$no  = '<span style="color:#dc2626;font-weight:700">✕</span>';
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Rehber','Guide') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Menü <span class="d">şablonu</span>','Menu <span class="d">template</span>') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Ücretsiz menü şablonu indirmek basit bir kağıt menü için işe yarar; ama şablon güncellenmez, çok dil, fotoğraf ve sipariş sunmaz. Aşağıda hazır şablonun artı-eksisini ve menüiste ile dakikalar içinde şık, güncellenebilir bir menü kurmayı anlattık.',
        'A free menu template works for a simple paper menu, but it does not update and offers no multi-language, photos or ordering. Below we cover the pros and cons of ready templates and how to build an elegant, updatable menu with menüiste in minutes.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:18px"><?= $L('Statik şablon vs canlı QR menü','Static template vs live QR menu') ?></h2>
    <div style="overflow-x:auto;border:1px solid #e7e5e1;border-radius:16px;background:#fff">
      <table style="width:100%;border-collapse:collapse;font-size:15px;min-width:520px">
        <thead>
          <tr style="background:rgba(194,65,12,.06)">
            <th style="text-align:left;padding:14px 16px;font-weight:700;color:#2b2a30"><?= $L('Özellik','Feature') ?></th>
            <th style="padding:14px 12px;font-weight:700;color:#78716c"><?= $L('Statik şablon','Static template') ?></th>
            <th style="padding:14px 12px;font-weight:800;color:#c2410c"><?= $L('Canlı QR menü','Live QR menu') ?></th>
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
      <h2>Ready templates, without the downsides</h2>
      <p>menüiste ships ready, mobile-friendly menu themes suited to cafés, restaurants and bars. Each theme arranges photos, category order and price display automatically — so you get the polish of a template without editing files. Adjust colors, fonts and layout to your brand and change them anytime, with no reprinting or designer.</p>
      <h2>Start from your current menu</h2>
      <p>You do not begin from a blank template. Upload a photo of your existing menu and menüiste's AI extracts the categories, items and prices; you review and go live the same day.</p>
      <p>See <a href="/en/restaurant-menu-design">menu design tips</a> or read <a href="/en/what-is-a-digital-menu">what a digital menu is</a>.</p>
    <?php else: ?>
      <h2>Hazır şablonlar, dezavantajları olmadan</h2>
      <p>menüiste; kafe, restoran ve barlara uygun hazır ve mobil uyumlu menü temaları sunar. Her tema fotoğrafları, kategori sıralamasını ve fiyat gösterimini otomatik düzenler — yani dosya düzenlemeden bir şablonun şıklığını alırsınız. Renk, yazı tipi ve düzeni markanıza göre ayarlar, istediğiniz zaman değiştirirsiniz; baskı ya da tasarımcı yok.</p>
      <h2>Mevcut menünüzden başlayın</h2>
      <p>Boş bir şablondan başlamazsınız. Mevcut menünüzün fotoğrafını yükleyin; menüiste yapay zekâsı kategorileri, ürünleri ve fiyatları çıkarsın. Gözden geçirin ve aynı gün yayına geçin.</p>
      <p><a href="/restoran-menu-tasarimi">Menü tasarımı ipuçlarına</a> bakın ya da <a href="/dijital-menu-nedir">dijital menü nedir</a> yazısını okuyun.</p>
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
