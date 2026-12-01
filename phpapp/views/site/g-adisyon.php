<?php /* Adisyon programı — $L, $isEn, $nav, $faq, $demoUrl scope'ta */
$rows = $isEn ? [
    ['receipt', 'One open tab per table', 'Every table has a live tab; items are added as guests order and the total updates automatically.'],
    ['plus-circle', 'Later orders roll in', 'New orders from the same table join the existing tab, so the running total is always current.'],
    ['bell-ring', 'One system with ordering', 'Orders, tabs and the live board are the same system — an order writes to the tab as it hits the kitchen.'],
    ['cloud', 'No register, no notebook', 'Cloud-based: manage tabs from a phone, tablet or computer. No extra hardware to buy.'],
] : [
    ['receipt', 'Masa başına açık hesap', 'Her masanın canlı bir adisyonu vardır; müşteri sipariş verdikçe ürünler eklenir, toplam otomatik güncellenir.'],
    ['plus-circle', 'Sonraki siparişler eklenir', 'Aynı masadan gelen yeni siparişler mevcut adisyona katılır; anlık toplam her zaman günceldir.'],
    ['bell-ring', 'Siparişle tek sistem', 'Sipariş, adisyon ve canlı pano aynı sistemdedir — sipariş mutfağa düşerken adisyona da yazılır.'],
    ['cloud', 'Yazarkasa yok, defter yok', 'Bulut tabanlı: adisyonları telefon, tablet ya da bilgisayardan yönetin. Alınacak ekstra donanım yok.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Rehber','Guide') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Adisyon <span class="d">programı</span>','POS <span class="d">tab system</span>') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Adisyon programı, her masa için açık bir hesap tutar: müşteri masadan sipariş verdikçe ürünler adisyona eklenir ve toplam otomatik güncellenir. Personel masanın güncel hesabını panelden anında görür; kağıt adisyon karışıklığı ve hesap hatası ortadan kalkar. Aşağıda nasıl çalıştığını anlattık.',
        'A tab (adisyon) system keeps an open check per table: as guests order from the table, items are added and the total updates automatically. Staff see the table\'s current check instantly in the panel; paper-tab confusion and billing errors disappear. Below is how it works.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('Masa adisyonu nasıl işler?','How table tabs work') ?></h2>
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
      <h2>Why a digital tab beats paper</h2>
      <p>Paper tabs get lost, misread or added up wrong at the worst moment. A digital tab keeps a per-table running total that anyone on the floor can check in a tap, so the final check is clear and correct. Because ordering and the tab are one system, nothing is entered twice.</p>
      <h2>Built into the ordering flow</h2>
      <ul>
        <li><strong>Auto-added.</strong> Table orders write straight to the tab — no manual entry.</li>
        <li><strong>Kitchen & bar routing.</strong> Items reach the right station while the tab tracks the total.</li>
        <li><strong>No hardware.</strong> Run it from the device you already have.</li>
      </ul>
      <p>See the <a href="/en/features/table-ordering">table ordering feature</a> or explore the <a href="/en/restaurant-automation">restaurant automation system</a>.</p>
    <?php else: ?>
      <h2>Dijital adisyon, kağıdı neden geçer?</h2>
      <p>Kağıt adisyonlar en kötü anda kaybolur, yanlış okunur ya da yanlış toplanır. Dijital adisyon, salondaki herkesin tek dokunuşla görebildiği masa bazında bir anlık toplam tutar; böylece son hesap net ve doğru olur. Sipariş ile adisyon tek sistem olduğu için hiçbir şey iki kez girilmez.</p>
      <h2>Sipariş akışına gömülü</h2>
      <ul>
        <li><strong>Otomatik eklenir.</strong> Masa siparişleri doğrudan adisyona yazılır — elle giriş yok.</li>
        <li><strong>Mutfak & bar yönlendirmesi.</strong> Ürünler doğru istasyona ulaşırken adisyon toplamı takip eder.</li>
        <li><strong>Cihaz yok.</strong> Zaten elinizdeki cihazdan çalıştırın.</li>
      </ul>
      <p><a href="/ozellikler/masadan-siparis">Masadan sipariş özelliğine</a> bakın ya da <a href="/restoran-otomasyon-sistemi">restoran otomasyon sistemini</a> inceleyin.</p>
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
