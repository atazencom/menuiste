<?php /* Fiyatlandırma — $lang, $t, $L, $nav, $demoUrl, $isEn scope'ta */

// Paket kartları
$plans = [
  [
    'ad' => $L('Standart', 'Standard'), 'fiyat' => '699', 'populer' => false,
    'aciklama' => $L('Dijital menüye geçmek isteyen işletmeler için.', 'For businesses that want to go digital.'),
    'ozellikler' => [
      $L('QR dijital menü — 5 dil', 'QR digital menu — 5 languages'),
      $L('Masaya özel QR kartları (4 şablon)', 'Table-specific QR cards (4 templates)'),
      $L('Marka teması ve karşılama ekranı', 'Brand theme and welcome screen'),
      $L('Sınırsız kategori ve ürün', 'Unlimited categories and items'),
      $L('Kalori & alerjen bilgisi', 'Calorie & allergen info'),
    ],
  ],
  [
    'ad' => $L('Profesyonel', 'Professional'), 'fiyat' => '999', 'populer' => true,
    'aciklama' => $L('Siparişi masadan almak isteyen işletmeler için.', 'For businesses that want table-side ordering.'),
    'ozellikler' => [
      $L('Standart paketteki her şey', 'Everything in Standard'),
      $L('Masadan sipariş & canlı pano', 'Table-side ordering & live board'),
      $L('Garson ve hesap çağırma', 'Waiter & bill calls'),
      $L('Mutfak / bar ayrımı', 'Kitchen / bar routing'),
      $L('Adisyon (açık hesap yönetimi)', 'Open tabs (running bills)'),
      $L('Sipariş geçmişi & ciro raporu', 'Order history & revenue report'),
      $L('Yapay zekâ ile menü kurulumu', 'AI-powered menu setup'),
      $L('Yapay zekâ asistan (sohbet & sesli komut)', 'AI assistant (chat & voice)'),
      $L('Otomatik ürün görseli (AI / stok foto)', 'Automatic product photos (AI / stock)'),
      $L('Öncelikli destek', 'Priority support'),
    ],
  ],
];

// Karşılaştırma tablosu: [özellik, standart?, profesyonel?]
$compare = [
  [$L('QR dijital menü (5 dil)', 'QR digital menu (5 languages)'), true, true],
  [$L('Masaya özel QR kartları (4 şablon)', 'Table-specific QR cards (4 templates)'), true, true],
  [$L('Marka teması & karşılama ekranı', 'Brand theme & welcome screen'), true, true],
  [$L('Sınırsız kategori & ürün', 'Unlimited categories & items'), true, true],
  [$L('Kalori & alerjen bilgisi', 'Calorie & allergen info'), true, true],
  [$L('Google yorum kalkanı', 'Google review shield'), true, true],
  [$L('Masadan sipariş & canlı sipariş panosu', 'Table ordering & live order board'), false, true],
  [$L('Garson & hesap çağırma', 'Waiter & bill calls'), false, true],
  [$L('Mutfak / bar ayrımı', 'Kitchen / bar routing'), false, true],
  [$L('Adisyon (açık hesap)', 'Open tabs (running bills)'), false, true],
  [$L('Sipariş geçmişi & ciro raporu', 'Order history & revenue report'), false, true],
  [$L('Yapay zekâ ile menü kurulumu', 'AI-powered menu setup'), false, true],
  [$L('Yapay zekâ asistan (sohbet & sesli komut)', 'AI assistant (chat & voice)'), false, true],
  [$L('Otomatik ürün görseli (AI / stok)', 'Automatic product photos (AI / stock)'), false, true],
  [$L('Seçilebilir menü tasarımı (3 tema)', 'Choosable menu theme (3 layouts)'), true, true],
  [$L('Öncelikli destek', 'Priority support'), false, true],
];

// SSS
$faq = [
  [$L('Sözleşme var mı, dilediğim zaman iptal edebilir miyim?', 'Is there a contract? Can I cancel anytime?'),
   $L('Uzun dönem sözleşme yok. Aylık kullanırsınız, dilediğiniz zaman iptal edersiniz; iptal ücreti veya cezai şart uygulanmaz.', 'No long-term contract. It is month to month and you can cancel anytime — no cancellation fee or penalty.')],
  [$L('Kurulum ne kadar sürer?', 'How long does setup take?'),
   $L('Genellikle aynı gün. Menünüzü panelden ya da yapay zekâ ile kağıt menü fotoğrafından kurar, masa kartlarını yazdırır ve siparişleri karşılamaya başlarsınız. Kurulum ücreti alınmaz.', 'Usually the same day. Build your menu from the panel or with AI from a photo of your paper menu, print the table cards and start taking orders. There is no setup fee.')],
  [$L('Ciro üzerinden komisyon alıyor musunuz?', 'Do you take a commission on sales?'),
   $L('Hayır. Siparişler doğrudan işletmeniz ile müşteriniz arasında gerçekleşir; ciro payı veya sipariş başına komisyon yoktur. Yalnızca aylık sabit paket ücreti ödersiniz.', 'No. Orders happen directly between you and your guest; there is no revenue share or per-order commission. You only pay the fixed monthly plan fee.')],
  [$L('Mevcut POS / adisyon sistemimle uyumlu mu?', 'Is it compatible with my POS / register system?'),
   $L('Çakışmaz. menüiste, siparişi masadan alıp mutfağa ileten katmandır; kasanızı değiştirmez. Ödemeyi her zamanki yönteminizle alır, siparişleri canlı panodan takip edersiniz.', 'It does not conflict. menüiste is the layer that takes the order from the table to the kitchen; it does not replace your register. You collect payment as usual and track orders on the live board.')],
  [$L('Kalori ve alerjen yönetmeliğine uygun mu?', 'Is it compliant with the calorie & allergen regulation?'),
   $L('Evet. Her ürün için kalori, besin değeri ve alerjen bilgisi girebilirsiniz; QR menüde gösterim geçerli sayılır. Bu alanları yapay zekâ ile hızlıca doldurabilirsiniz.', 'Yes. You can add calorie, nutrition and allergen info per item; display on the QR menu is accepted. You can fill these fields fast with AI.')],
];
?>
<section class="sec" style="padding-bottom:24px">
  <div class="wrap" style="text-align:center;max-width:680px;margin:0 auto">
    <span class="kicker-line two"><?= $L('Fiyatlandırma', 'Pricing') ?></span>
    <h1 class="h1" style="margin-top:14px"><?= $L('QR menü fiyatları — aylık, <span class="d">net ve komisyonsuz</span>', 'QR menu pricing — monthly, <span class="d">clear and commission-free</span>') ?></h1>
    <p class="lead" style="margin:16px auto 0"><?= $L('İki paket, gizli ücret yok. Ciro üzerinden komisyon almıyoruz, kurulum ücreti istemiyoruz ve dilediğiniz zaman iptal edebilirsiniz.', 'Two plans, no hidden fees. We take no commission on sales, charge no setup fee and let you cancel anytime.') ?></p>
    <div style="margin-top:20px;display:flex;flex-wrap:wrap;gap:8px 18px;justify-content:center">
      <?php foreach ([$L('Komisyon yok', 'No commission'), $L('Kurulum ücreti yok', 'No setup fee'), $L('İstediğiniz an iptal', 'Cancel anytime')] as $tp): ?>
        <span class="trust-item"><span class="check"><i data-lucide="check"></i></span> <?= e($tp) ?></span>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- PAKET KARTLARI -->
<section class="sec" style="padding-top:8px">
  <div class="wrap" style="max-width:820px">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:stretch" class="price-grid">
      <?php foreach ($plans as $pl): ?>
      <div class="pcard<?= $pl['populer'] ? ' pop' : '' ?>">
        <?php if ($pl['populer']): ?><span class="pbadge"><?= $L('En Çok Tercih Edilen', 'Most Popular') ?></span><?php endif; ?>
        <h2 style="font-size:20px;font-weight:800;letter-spacing:-.02em;margin:0"><?= e($pl['ad']) ?></h2>
        <p style="font-size:14px;color:#57534e;margin-top:6px"><?= e($pl['aciklama']) ?></p>
        <div style="margin-top:18px;display:flex;align-items:baseline;gap:6px">
          <span style="font-size:40px;font-weight:800;letter-spacing:-.03em"><?= e($pl['fiyat']) ?> ₺</span>
          <span style="font-size:14px;color:#57534e">/ <?= $L('ay', 'mo') ?></span>
        </div>
        <ul style="list-style:none;margin:20px 0 0;padding:0;display:flex;flex-direction:column;gap:11px;flex:1">
          <?php foreach ($pl['ozellikler'] as $oz): ?>
          <li class="trust-item" style="font-size:14px;align-items:flex-start"><span class="check"><i data-lucide="check"></i></span> <?= e($oz) ?></li>
          <?php endforeach; ?>
        </ul>
        <a class="lift <?= $pl['populer'] ? 'btn-primary' : 'btn-ghost' ?>" href="<?= $nav['contact'] ?>" style="margin-top:24px;height:46px;border-radius:12px;display:inline-flex;align-items:center;justify-content:center;gap:8px;font-weight:600;text-decoration:none"><?= $L('Başvur', 'Apply') ?> <i data-lucide="arrow-right" style="width:16px;height:16px"></i></a>
      </div>
      <?php endforeach; ?>
    </div>
    <p style="text-align:center;font-size:13px;color:#a8a29e;margin-top:18px"><?= $L('Fiyatlara KDV dahil değildir. Kurulum ücreti alınmaz, ciro üzerinden komisyon yoktur.', 'Prices exclude VAT. No setup fee, no commission on sales.') ?></p>
  </div>
</section>

<!-- KARŞILAŞTIRMA TABLOSU -->
<section class="sec" style="padding-top:8px">
  <div class="wrap" style="max-width:820px">
    <div style="text-align:center;max-width:560px;margin:0 auto 26px">
      <span class="kicker-line two"><?= $L('Karşılaştırma', 'Comparison') ?></span>
      <h2 style="font-size:clamp(24px,3.4vw,30px);font-weight:800;letter-spacing:-.02em;margin-top:12px"><?= $L('Paketler tek tek karşılaştırıldığında', 'Plans side by side') ?></h2>
    </div>
    <div class="ptable-wrap">
      <table class="ptable">
        <thead>
          <tr>
            <th style="text-align:left"><?= $L('Özellik', 'Feature') ?></th>
            <th><?= $L('Standart', 'Standard') ?><br><span class="pth-price">699 ₺</span></th>
            <th class="pth-pop"><?= $L('Profesyonel', 'Professional') ?><br><span class="pth-price">999 ₺</span></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($compare as [$oz, $s, $p]): ?>
          <tr>
            <td style="text-align:left"><?= e($oz) ?></td>
            <td><?php if ($s): ?><i data-lucide="check" class="pyes"></i><?php else: ?><span class="pno">—</span><?php endif; ?></td>
            <td class="pth-pop"><?php if ($p): ?><i data-lucide="check" class="pyes"></i><?php else: ?><span class="pno">—</span><?php endif; ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- SSS -->
<section class="sec" style="padding-top:8px">
  <div class="wrap" style="max-width:760px">
    <div style="text-align:center;max-width:560px;margin:0 auto 26px">
      <span class="kicker-line two"><?= $L('SSS', 'FAQ') ?></span>
      <h2 style="font-size:clamp(24px,3.4vw,30px);font-weight:800;letter-spacing:-.02em;margin-top:12px"><?= $L('Fiyatlandırma hakkında sık sorulanlar', 'Frequently asked pricing questions') ?></h2>
    </div>
    <div style="display:flex;flex-direction:column;gap:12px">
      <?php foreach ($faq as $i => [$soru, $cevap]): ?>
      <details class="faq" <?= $i === 0 ? 'open' : '' ?>>
        <summary>
          <span><?= e($soru) ?></span>
          <i data-lucide="chevron-down" class="faq-chev"></i>
        </summary>
        <p><?= e($cevap) ?></p>
      </details>
      <?php endforeach; ?>
    </div>
    <p style="text-align:center;margin-top:24px;font-size:15px;color:#57534e">
      <?= $L('Aklınıza takılan başka bir şey mi var?', 'Still have questions?') ?>
      <a href="<?= $nav['contact'] ?>" style="color:#c2410c;font-weight:600"><?= $L('Bize yazın', 'Get in touch') ?></a> ·
      <a href="<?= $nav['features'] ?>" style="color:#c2410c;font-weight:600"><?= $L('tüm özellikler', 'all features') ?></a>
    </p>
  </div>
</section>

<style>
  .pcard{background:#fff;border:1px solid #e7e5e1;border-radius:20px;padding:26px;box-shadow:0 4px 16px rgba(28,25,23,.05);display:flex;flex-direction:column;position:relative}
  html.dark .pcard{background:#1e1b19;border-color:#2e2a27}
  .pcard.pop{border:1.5px solid rgba(194,65,12,.45);box-shadow:0 12px 34px rgba(194,65,12,.13)}
  .pbadge{position:absolute;top:-13px;left:50%;transform:translateX(-50%);background:linear-gradient(135deg,#c2410c,#9a3412);color:#fff;font-size:11px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;padding:5px 14px;border-radius:999px;white-space:nowrap}
  .pcard h2{color:#2b2a30}
  html.dark .pcard h2{color:#fff}
  .ptable-wrap{border:1px solid #e7e5e1;border-radius:18px;overflow:hidden;background:#fff}
  html.dark .ptable-wrap{background:#1e1b19;border-color:#2e2a27}
  .ptable{width:100%;border-collapse:collapse;font-size:14.5px}
  .ptable th,.ptable td{padding:13px 16px;border-bottom:1px solid #eee;text-align:center;color:#57534e}
  html.dark .ptable th,html.dark .ptable td{border-color:#2e2a27;color:#b8b2ac}
  .ptable thead th{font-weight:800;color:#2b2a30;background:#faf9f7;font-size:14px;vertical-align:top}
  html.dark .ptable thead th{color:#fff;background:#26221f}
  .ptable tbody tr:last-child td{border-bottom:none}
  .ptable td:first-child,.ptable th:first-child{color:#2b2a30;font-weight:500}
  html.dark .ptable td:first-child{color:#e7e5e1}
  .pth-price{font-size:12px;font-weight:600;color:#c2410c}
  .pth-pop{background:rgba(194,65,12,.05)}
  html.dark .pth-pop{background:rgba(194,65,12,.1)}
  .pyes{width:19px;height:19px;color:#c2410c;display:inline-block;vertical-align:middle}
  .pno{color:#c9c4be;font-weight:700}
  html.dark .pno{color:#57534e}
  .faq{background:#fff;border:1px solid #e7e5e1;border-radius:14px;padding:4px 20px}
  html.dark .faq{background:#1e1b19;border-color:#2e2a27}
  .faq summary{display:flex;align-items:center;justify-content:space-between;gap:16px;cursor:pointer;list-style:none;font-weight:700;font-size:16px;color:#2b2a30;padding:16px 0}
  html.dark .faq summary{color:#fff}
  .faq summary::-webkit-details-marker{display:none}
  .faq-chev{width:20px;height:20px;color:#c2410c;flex-shrink:0;transition:transform .2s}
  .faq[open] .faq-chev{transform:rotate(180deg)}
  .faq p{font-size:15px;line-height:1.7;color:#57534e;margin:0 0 16px}
  html.dark .faq p{color:#b8b2ac}
  @media(max-width:640px){.price-grid{grid-template-columns:1fr!important}}
</style>
