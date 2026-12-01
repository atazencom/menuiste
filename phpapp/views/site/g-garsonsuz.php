<?php /* Garsonsuz sipariş sistemi (HowTo) — $L, $isEn, $nav, $faq, $demoUrl scope'ta */
$steps = $isEn ? [
    ['Create a free account', 'Apply at menuiste.com.tr and open your panel in minutes. Try it free with a 20-minute live demo — no setup or hardware.'],
    ['Define the menu and tables', 'Add items (AI reads them from a photo) and create your tables; each gets its own QR code automatically.'],
    ['Set up the self-service flow', 'Route orders to kitchen and bar, keep waiter/bill-call buttons as you prefer and turn on the sound alert.'],
    ['Place QR cards on tables', 'Download the print-ready QR cards and place them; guests scan and order self-service, contactless.'],
    ['Manage from the board', 'Track incoming orders live and close them as prepared; staff focus on service, not order-taking.'],
] : [
    ['Ücretsiz hesap açın', 'menuiste.com.tr üzerinden başvurun ve panelinizi dakikalar içinde açın. 20 dakikalık canlı demoyla ücretsiz deneyin — kurulum ve cihaz yok.'],
    ['Menü ve masaları tanımlayın', 'Ürünleri ekleyin (yapay zekâ fotoğraftan okur) ve masalarınızı oluşturun; her birine otomatik QR kod üretilir.'],
    ['Self servis akışını ayarlayın', 'Siparişleri mutfak ve bara yönlendirin, garson/hesap çağırma butonlarını tercihinize göre tutun ve sesli bildirimi açın.'],
    ['QR kartlarını masalara koyun', 'Baskıya hazır QR kartlarını indirip yerleştirin; müşteri okutur, temassız self servis sipariş verir.'],
    ['Panodan yönetin', 'Gelen siparişleri canlı takip eder, hazırlandıkça kaparsınız; personel sipariş almakla değil servisle ilgilenir.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Rehber','Guide') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Garsonsuz sipariş <span class="d">sistemi</span>','Self-order <span class="d">system</span>') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Garsonsuz sipariş sisteminde müşteri masadaki QR kodu okutur, menüden seçip temassız ve self servis olarak masasından sipariş verir; sipariş masa numarasıyla canlı panonuza düşer. Personel sipariş toplamak yerine servise odaklanır. İşte 5 adımda kurulumu.',
        'In a self-order system the guest scans the table QR, picks from the menu and orders from the table — contactless and self-service; the order drops into your live board with the table number. Staff focus on service instead of collecting orders. Here it is in 5 steps.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('5 adımda garsonsuz sipariş','Self-ordering in 5 steps') ?></h2>
    <div style="display:flex;flex-direction:column;gap:14px">
      <?php foreach ($steps as $i => [$sh, $sp]): ?>
      <div style="display:flex;gap:16px;align-items:flex-start;background:#fff;border:1px solid #e7e5e1;border-radius:16px;padding:18px 20px;box-shadow:0 3px 12px rgba(28,25,23,.04)">
        <span style="flex:none;width:38px;height:38px;border-radius:11px;background:rgba(194,65,12,.1);color:#c2410c;display:grid;place-items:center;font-family:Sora,sans-serif;font-weight:800;font-size:17px"><?= $i + 1 ?></span>
        <div>
          <h3 style="font-size:17.5px;font-weight:700;color:#2b2a30;margin-bottom:5px"><?= e($sh) ?></h3>
          <p style="font-size:15px;line-height:1.65;color:#57534e"><?= e($sp) ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sec" style="padding-top:6px">
  <div class="wrap prose">
    <?php if ($isEn): ?>
      <h2>Waiterless does not mean staffless</h2>
      <p>Self-ordering removes the repetitive job of taking orders, not the people. Your team spends its time on prep, running food and looking after guests — the things that actually raise satisfaction. During a rush, when staff is stretched thin, that shift is worth the most.</p>
      <h2>Where it shines</h2>
      <ul>
        <li><strong>Cafés & fast food.</strong> High turnover where every saved minute counts.</li>
        <li><strong>Poolside & buffets.</strong> Spread-out tables that are hard to reach quickly.</li>
        <li><strong>Rush hours.</strong> Full-service venues that just need to shed order-taking load.</li>
      </ul>
      <p>See the <a href="/en/features/table-ordering">table ordering feature</a> or read about the <a href="/en/table-ordering-system">table ordering system</a>.</p>
    <?php else: ?>
      <h2>Garsonsuz, personelsiz demek değildir</h2>
      <p>Self servis sipariş, sipariş almanın tekrarlayan işini ortadan kaldırır; insanları değil. Ekibiniz zamanını hazırlık, servis ve müşteriyle ilgilenmeye ayırır — memnuniyeti asıl artıran şeylere. Yoğun saatte, personel yetişemezken bu geçiş en çok işe yarar.</p>
      <h2>En çok işe yaradığı yerler</h2>
      <ul>
        <li><strong>Kafe & fast-food.</strong> Devrin yüksek olduğu, kazanılan her dakikanın değerli olduğu yerler.</li>
        <li><strong>Havuz başı & büfe.</strong> Çabuk ulaşılması zor, dağınık masalar.</li>
        <li><strong>Yoğun saatler.</strong> Yalnızca sipariş alma yükünü atmak isteyen tam servisli mekânlar.</li>
      </ul>
      <p><a href="/ozellikler/masadan-siparis">Masadan sipariş özelliğine</a> bakın ya da <a href="/masadan-siparis-sistemi">masadan sipariş sistemini</a> okuyun.</p>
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
