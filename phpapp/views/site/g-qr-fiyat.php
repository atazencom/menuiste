<?php /* QR menü fiyatları — $L, $isEn, $nav, $faq, $demoUrl, $t scope'ta */
$rows = $isEn ? [
    ['wallet', 'Flat monthly fee', 'menüiste is ₺699/mo (Standard) and ₺999/mo (Professional). One clear price — no surprises on the invoice.'],
    ['badge-check', 'No setup fee', 'You pay nothing to get started or to go live. Add your menu and print QR cards without an activation cost.'],
    ['percent', 'Zero commission', 'No cut per order, ever. As your revenue grows, the amount you pay stays exactly the same.'],
    ['scan-line', 'Free live demo', 'Try the real panel free with a 20-minute live demo before you decide — no credit card needed.'],
] : [
    ['wallet', 'Aylık sabit ücret', 'menüiste Standart 699 ₺/ay, Profesyonel 999 ₺/ay. Tek net fiyat — faturada sürpriz yok.'],
    ['badge-check', 'Kurulum ücreti yok', 'Başlamak ya da yayına geçmek için ücret ödemezsiniz. Menünüzü ekler, QR kartlarını aktivasyon bedeli olmadan bastırırsınız.'],
    ['percent', 'Sıfır komisyon', 'Sipariş başına hiçbir kesinti yok. Ciro arttıkça ödediğiniz tutar tam olarak aynı kalır.'],
    ['scan-line', 'Ücretsiz canlı demo', 'Karar vermeden önce gerçek paneli 20 dakikalık canlı demoyla ücretsiz deneyin — kredi kartı gerekmez.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Fiyatlar','Pricing') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('QR menü <span class="d">fiyatları</span>','QR menu <span class="d">pricing</span>') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'QR menü ne kadar? menüiste aylık sabit ücretle çalışır: Standart 699 ₺, Profesyonel 999 ₺. Kurulum ücreti ve sipariş komisyonu yoktur; ne kadar sipariş gelirse gelsin ödediğiniz tutar aynı kalır. Aşağıda fiyatı ve neden komisyonsuz modelin daha uygun olduğunu anlattık.',
        'How much is a QR menu? menüiste runs on a flat monthly fee: Standard ₺699, Professional ₺999. There is no setup fee and no per-order commission; what you pay stays the same no matter your order volume. Below is the cost and why a commission-free model is more affordable.'
      ) ?></p>
      <div style="margin-top:24px;display:flex;gap:12px;flex-wrap:wrap">
        <a class="lift btn-primary" href="<?= $nav['pricing'] ?>" style="height:48px;padding:0 22px;border-radius:14px;display:inline-flex;align-items:center;gap:8px;font-weight:600;text-decoration:none"><i data-lucide="tag" style="width:17px;height:17px"></i> <?= $L('Fiyatlandırmayı gör','See pricing') ?></a>
        <a class="lift btn-ghost" href="<?= $demoUrl ?>" style="height:48px;padding:0 22px;border-radius:14px;display:inline-flex;align-items:center;gap:8px;font-weight:600;text-decoration:none"><i data-lucide="scan-line" style="width:17px;height:17px"></i> <?= $L('Ücretsiz demoyu incele','View free demo') ?></a>
      </div>
    </div>
  </div>
</section>

<section class="sec" style="padding-top:8px">
  <div class="wrap" style="max-width:820px">
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('QR menü fiyatına neler dahil?','What the QR menu price includes') ?></h2>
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
      <h2>Commission vs. flat fee: why it matters</h2>
      <p>Many ordering platforms take a percentage of every order. On a busy month that quietly becomes your biggest cost. menüiste charges one flat monthly fee instead, so the more you sell, the more you save compared with a commission model — the gains stay with you.</p>
      <h2>No hidden costs</h2>
      <ul>
        <li><strong>No hardware.</strong> Manage everything from your own phone, tablet or computer.</li>
        <li><strong>No setup fee.</strong> Go live the same day with no activation cost.</li>
        <li><strong>Cancel anytime.</strong> No long lock-in; you decide month to month.</li>
      </ul>
      <p>See the full breakdown on the <a href="/en/pricing">pricing page</a>, or read <a href="/en/qr-menu-benefits">the benefits of a QR menu</a>.</p>
    <?php else: ?>
      <h2>Komisyon mu, sabit ücret mi? Neden önemli</h2>
      <p>Birçok sipariş platformu her siparişten yüzde alır. Yoğun bir ayda bu, sessizce en büyük gideriniz hâline gelir. menüiste bunun yerine tek bir aylık sabit ücret alır; böylece ne kadar çok satarsanız komisyonlu modele göre o kadar çok tasarruf edersiniz — kazanç sizde kalır.</p>
      <h2>Gizli maliyet yok</h2>
      <ul>
        <li><strong>Cihaz yok.</strong> Her şeyi kendi telefon, tablet ya da bilgisayarınızdan yönetirsiniz.</li>
        <li><strong>Kurulum ücreti yok.</strong> Aktivasyon bedeli olmadan aynı gün yayına geçersiniz.</li>
        <li><strong>İstediğiniz zaman iptal.</strong> Uzun taahhüt yok; ay ay siz karar verirsiniz.</li>
      </ul>
      <p>Ayrıntılı dökümü <a href="/fiyatlandirma">fiyatlandırma sayfasında</a> görün ya da <a href="/qr-menu-avantajlari">QR menü avantajlarını</a> okuyun.</p>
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
