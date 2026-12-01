<?php /* Adana QR menü — $L, $isEn, $nav, $faq, $demoUrl, $t scope'ta */
$cards = $isEn ? [
    ['flame', 'Spice level & portion', 'Show Adana (spicy) vs Urfa (mild) and single/1.5/double portions as clear options, cutting wrong orders.'],
    ['cup-soda', 'Şalgam, ezme & bici bici', 'Put the Adana staples — şalgam, ezme, pickles and the dessert bici bici — in their own categories.'],
    ['bell', 'Ocakbaşı in the noise', 'On loud, crowded evenings guests order extras without raising a hand; the grill gets a sound alert.'],
    ['refresh-cw', 'One-tap price updates', 'Change a portion price once and it updates on every table — no reprinting the paper menu.'],
] : [
    ['flame', 'Acı derecesi & porsiyon', 'Adana (acılı) ve Urfa (acısız) ile tek/bir buçuk/duble porsiyonu net seçenek olarak gösterin; yanlış sipariş azalsın.'],
    ['cup-soda', 'Şalgam, ezme & bici bici', 'Adana sofrasının vazgeçilmezleri şalgam, ezme, turşu ve tatlı bici biciyi ayrı kategoride sunun.'],
    ['bell', 'Gürültüde ocakbaşı', 'Kalabalık ve gürültülü akşamlarda müşteri el kaldırmadan ekstra ister; ocağa sesli bildirim düşer.'],
    ['refresh-cw', 'Tek tıkla fiyat güncelleme', 'Porsiyon fiyatını bir kez değiştirin, tüm masalarda güncellensin — kağıt menüyü yeniden basmayın.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Yerel · Adana','Local · Adana') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Adana için <span class="d">QR menü</span> sistemi','<span class="d">QR menu</span> system for Adana') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Adana denince acılı Adana kebabı, yanındaki şalgam ve ezme, serinleten tatlı bici bici akla gelir. menüiste ile kebabınızı acı derecesi ve porsiyon seçenekleriyle net sunar, kalabalık ocakbaşı akşamlarında müşterinin masadan sipariş vermesini sağlayıp yanlış siparişi ve bekleme süresini azaltırsınız.',
        'Adana brings to mind spicy Adana kebab, şalgam and ezme alongside it, and the cooling dessert bici bici. With menüiste you present your kebab with clear spice-level and portion options, let guests order from the table on crowded ocakbaşı evenings, and cut wrong orders and wait times.'
      ) ?></p>
      <div style="margin-top:24px;display:flex;gap:12px;flex-wrap:wrap">
        <a class="lift btn-primary" href="<?= $nav['contact'] ?>" style="height:48px;padding:0 22px;border-radius:14px;display:inline-flex;align-items:center;gap:8px;font-weight:600;text-decoration:none"><i data-lucide="rocket" style="width:17px;height:17px"></i> <?= e($t('nav_start')) ?></a>
        <a class="lift btn-ghost" href="<?= $demoUrl ?>" style="height:48px;padding:0 22px;border-radius:14px;display:inline-flex;align-items:center;gap:8px;font-weight:600;text-decoration:none"><i data-lucide="scan-line" style="width:17px;height:17px"></i> <?= $L('Demoyu incele','View demo') ?></a>
      </div>
    </div>
  </div>
</section>

<section class="sec" style="padding-top:8px">
  <div class="wrap" style="max-width:820px">
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('Adana işletmelerine özel faydalar','Benefits for Adana venues') ?></h2>
    <div style="display:flex;flex-direction:column;gap:14px">
      <?php foreach ($cards as [$ic, $h, $p]): ?>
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
      <h2>Why Adana kebab houses choose a QR menu</h2>
      <p>Adana ordering is all about choices — spicy or mild, single, one-and-a-half or double — and getting them wrong costs time and food. A QR menu lays out these options clearly, so the guest picks exactly what they want and the order reaches the grill in writing with the table number.</p>
      <h2>Made for the grill and the crowd</h2>
      <ul>
        <li><strong>Spice & portion options.</strong> Add them as separate lines so nothing is guessed at the table.</li>
        <li><strong>Local sides.</strong> Give şalgam, ezme, pickles and bici bici their own categories with photos.</li>
        <li><strong>Order without shouting.</strong> On loud evenings guests request extras from the table with a sound alert to the grill.</li>
      </ul>
      <p>See <a href="/en/restaurant-menu-examples">restaurant menu examples</a> or <a href="/en/self-order-system">the self-order system</a>.</p>
    <?php else: ?>
      <h2>Adana kebapçıları neden QR menü seçiyor?</h2>
      <p>Adana\'da sipariş tercih meselesidir — acılı mı acısız mı, tek mi bir buçuk mu duble mi — ve bunları yanlış almak hem zaman hem ürün kaybettirir. QR menü bu seçenekleri net dizer; müşteri tam istediğini seçer, sipariş masa numarasıyla yazılı olarak ocağa ulaşır.</p>
      <h2>Ocak ve kalabalık için tasarlandı</h2>
      <ul>
        <li><strong>Acı & porsiyon seçeneği.</strong> Ayrı satır olarak ekleyin; masada hiçbir şey tahmine kalmasın.</li>
        <li><strong>Yöresel yanlar.</strong> Şalgam, ezme, turşu ve bici biciyi fotoğrafla ayrı kategoride verin.</li>
        <li><strong>Bağırmadan sipariş.</strong> Gürültülü akşamlarda müşteri ekstrayı masadan ister; ocağa sesli bildirim düşer.</li>
      </ul>
      <p><a href="/restoran-menu-ornekleri">Restoran menü örnekleri</a> ya da <a href="/garsonsuz-siparis-sistemi">garsonsuz sipariş sistemi</a> sayfasına bakın.</p>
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
