<?php /* Pastane & tatlı menü örnekleri — $L, $isEn, $nav, $faq, $demoUrl, $t scope'ta */
$cats = $isEn ? [
    ['cake', 'Cakes & gateaux', 'Birthday cakes, San Sebastián, opera, fruit tarts and slice cakes — the photos do the selling.'],
    ['milk', 'Milk desserts', 'Sütlaç, kazandibi, profiterole, panna cotta and crème caramel served chilled.'],
    ['cookie', 'Cookies & pastries', 'Cookies, macarons, éclairs, croissants and savoury pastries for the counter.'],
    ['coffee', 'Drinks', 'Coffees, teas, hot chocolate and cold drinks that pair with dessert.'],
] : [
    ['cake', 'Pastalar', 'Yaş pasta, San Sebastian, opera, meyveli tart ve dilim pastalar — fotoğrafı en çok satan bölüm.'],
    ['milk', 'Sütlü tatlılar', 'Sütlaç, kazandibi, profiterol, panna cotta ve krem karamel; soğuk servis.'],
    ['cookie', 'Kurabiye & kuru pasta', 'Kurabiye, makaron, ekler, kruvasan ve tuzlu kuru pastalar; vitrin dostu.'],
    ['coffee', 'İçecekler', 'Kahveler, çaylar, sıcak çikolata ve tatlıyla giden soğuk içecekler.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Menü örnekleri · Pastane','Menu examples · Patisserie') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Pastane ve tatlı menüsü <span class="d">örnekleri</span>','Patisserie & dessert menu <span class="d">examples</span>') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'İyi bir pastane menüsü; pastaları, sütlü tatlıları ve kurabiyeleri net kategorilere ayırır ve iştah açıcı fotoğraflarla destekler. Aşağıda örnek kategori düzenini ve vitrin menünüzü dakikalar içinde güncellenebilir bir QR menüye nasıl taşıyacağınızı anlattık.',
        'A good patisserie menu splits cakes, milk desserts and cookies into clear categories, backed by appetizing photos. Below is an example layout and how to move your display menu to an updatable QR menu in minutes.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('Örnek pastane menüsü kategorileri','Example patisserie menu categories') ?></h2>
    <div style="display:flex;flex-direction:column;gap:14px">
      <?php foreach ($cats as [$ic, $h, $p]): ?>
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
      <h2>From the display case to a QR menu</h2>
      <p>Upload a photo of your current patisserie menu and menüiste's AI extracts the items and prices; you review, add photos and you are live the same day. When a cake sells out or a price changes, you edit it once and the menu updates on every table — no reprinting.</p>
      <h2>What makes a dessert menu convert</h2>
      <ul>
        <li><strong>Photos on every cake.</strong> Dessert is an emotional choice; a great photo lifts orders the most here.</li>
        <li><strong>A promo banner.</strong> Put today's fresh bake or a seasonal special at the very top so guests see it on scan.</li>
        <li><strong>Allergens made clear.</strong> Gluten, milk, egg and nuts shown per item, in 5 languages.</li>
      </ul>
      <p>See <a href="/en/menu-template">ready menu templates</a>, or read <a href="/en/how-to-make-a-qr-menu">how to make a QR menu</a> step by step.</p>
    <?php else: ?>
      <h2>Vitrinden QR menüye</h2>
      <p>Mevcut pastane menünüzün fotoğrafını yükleyin; menüiste yapay zekâsı ürünleri ve fiyatları çıkarsın. Gözden geçirin, fotoğrafları ekleyin ve aynı gün yayına geçin. Bir pasta tükendiğinde ya da fiyat değiştiğinde bir kez düzenlersiniz; menü tüm masalarda güncellenir, yeniden baskı yok.</p>
      <h2>Tatlı menüsünü satışa çeviren detaylar</h2>
      <ul>
        <li><strong>Her pastaya fotoğraf.</strong> Tatlı duygusal bir seçimdir; en çok burada fotoğraf siparişi artırır.</li>
        <li><strong>Kampanya bandı.</strong> Günün taze ürününü ya da mevsim spesiyalini en üste koyun; müşteri QR okutur okutmaz görsün.</li>
        <li><strong>Net alerjen bilgisi.</strong> Gluten, süt, yumurta ve kabuklu yemiş her üründe, 5 dilde gösterilir.</li>
      </ul>
      <p><a href="/menu-sablonu">Hazır menü şablonlarına</a> bakın ya da adım adım <a href="/qr-menu-nasil-yapilir">QR menü nasıl yapılır</a> yazısını okuyun.</p>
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
