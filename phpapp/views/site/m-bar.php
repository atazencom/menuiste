<?php /* Bar & kokteyl menüsü — $L, $isEn, $nav, $faq, $demoUrl, $t scope'ta */
$cats = $isEn ? [
    ['martini', 'Signature cocktails', 'Your house creations with a short taste note — the section that defines the bar.'],
    ['wine', 'Classics & spirits', 'Negroni, old fashioned, mojito plus whisky, gin, rum and tequila by the glass.'],
    ['beer', 'Beers & wines', 'Draft and bottled beers, red, white and rosé by glass or bottle.'],
    ['glass-water', 'Mocktails & soft drinks', 'Alcohol-free cocktails, sodas, lemonade and non-alcoholic options for everyone.'],
] : [
    ['martini', 'İmza kokteyller', 'Kısa tat notuyla ev yapımı kreasyonlarınız — barı tanımlayan bölüm.'],
    ['wine', 'Klasikler & yüksek alkoller', 'Negroni, old fashioned, mojito ile kadeh usulü viski, cin, rom ve tekila.'],
    ['beer', 'Biralar & şaraplar', 'Fıçı ve şişe biralar; kırmızı, beyaz ve rosé şaraplar kadeh ya da şişe.'],
    ['glass-water', 'Mocktail & alkolsüzler', 'Alkolsüz kokteyller, gazozlar, limonata ve herkese uygun içecekler.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Menü örnekleri · Bar','Menu examples · Bar') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Bar menüsü ve <span class="d">kokteyl menüsü</span> örnekleri','Bar and <span class="d">cocktail menu</span> examples') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'İyi bir bar menüsü; imza kokteyllerden biralara ve alkolsüz seçeneklere dek net bölümlerle seçimi kolaylaştırır, kısa tat notlarıyla merak uyandırır. Aşağıda örnek kategori düzenini ve gürültülü ortamda QR ile masadan sipariş avantajını bulacaksınız.',
        'A good bar menu makes choosing easy with clear sections from signature cocktails to beers and alcohol-free options, sparking curiosity with short taste notes. Below is an example category layout and the advantage of QR table ordering in a loud room.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('Örnek kokteyl menüsü bölümleri','Example cocktail menu sections') ?></h2>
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
      <h2>Order without raising a hand</h2>
      <p>Bars are loud and dim, and catching a waiter is hard. With menüiste a guest scans the QR at the table, picks a cocktail and orders from their seat; the order drops into your live board with bar-station routing and the table number. Fewer missed calls, faster rounds, higher average check.</p>
      <h2>Make signatures pop</h2>
      <p>Add a photo to your most visual cocktails and put the drink of the night or happy hour on the promo banner at the top of the menu. Change it in one tap — the menu updates instantly for every table, no reprinting.</p>
      <p>See how it works on <a href="/en/solutions/bars">the bar solution page</a> or read about <a href="/en/features/table-ordering">table ordering</a>.</p>
    <?php else: ?>
      <h2>El kaldırmadan sipariş</h2>
      <p>Barlar gürültülü ve loştur, garson yakalamak zordur. menüiste ile müşteri masadaki QR kodu okutur, kokteylini seçer ve yerinden sipariş verir; sipariş bara özel yönlendirme ve masa numarasıyla canlı panonuza düşer. Kaçan çağrı azalır, servis hızlanır, adisyon ortalaması yükselir.</p>
      <h2>İmza kokteylleri öne çıkarın</h2>
      <p>En görsel kokteyllerinize fotoğraf ekleyin; gecenin içeceğini ya da mutlu saatleri menünün üstündeki kampanya bandına koyun. Tek tıkla değiştirin — menü tüm masalarda anında güncellenir, yeniden baskı yok.</p>
      <p>Nasıl çalıştığını <a href="/cozumler/bar">bar çözüm sayfasında</a> görün ya da <a href="/ozellikler/masadan-siparis">masadan sipariş</a> özelliğini okuyun.</p>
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
