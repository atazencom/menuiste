<?php /* Kebapçı & lokanta menü örnekleri — $L, $isEn, $nav, $faq, $demoUrl, $t scope'ta */
$cats = $isEn ? [
    ['flame', 'Kebabs & grills', 'Adana, Urfa, şiş, beyti, İskender and mixed grills — your signature section.'],
    ['soup', 'Home-style dishes', 'Daily stews, güveç, casseroles and soups; toggle items on and off per day.'],
    ['wrap', 'Wraps & portions', 'Dürüm, half/full portions and lahmacun for the quick lunch crowd.'],
    ['salad', 'Mezes, salads & drinks', 'Ezme, haydari, salads, ayran, şalgam and desserts to complete the table.'],
] : [
    ['flame', 'Kebaplar & ızgaralar', 'Adana, Urfa, şiş, beyti, İskender ve karışık ızgara — imza bölümünüz.'],
    ['soup', 'Sulu yemekler', 'Günün yemekleri, güveç, tencere yemekleri ve çorbalar; günlük açıp kapatın.'],
    ['wrap', 'Dürüm & porsiyonlar', 'Dürüm, yarım/tam porsiyon ve lahmacun; hızlı öğle akışını karşılar.'],
    ['salad', 'Meze, salata & içecek', 'Ezme, haydari, salatalar, ayran, şalgam ve tatlılar sofrayı tamamlar.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Menü örnekleri · Kebapçı & lokanta','Menu examples · Kebab & restaurant') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Kebapçı ve lokanta menüsü <span class="d">örnekleri</span>','Kebab & restaurant menu <span class="d">examples</span>') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'İyi bir kebapçı ya da lokanta menüsü; kebapları, sulu yemekleri ve mezeleri net kategorilere ayırır. Aşağıda örnek kategori düzenini ve menünüzü, günlük değişen yemekleri kolayca yönetebileceğiniz bir QR menüye nasıl taşıyacağınızı anlattık.',
        'A good kebab or Turkish restaurant menu splits kebabs, stews and mezes into clear categories. Below is an example layout and how to move your menu to a QR menu where daily-changing dishes are easy to manage.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('Örnek kebapçı menüsü kategorileri','Example kebab restaurant categories') ?></h2>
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
      <h2>From a paper menu to a QR menu</h2>
      <p>Upload a photo of your current menu and menüiste's AI extracts the dishes and prices; you review and go live the same day. Sold out of today's stew? Toggle it off in one tap and it disappears from every table — no reprinting.</p>
      <h2>What makes a restaurant menu convert</h2>
      <ul>
        <li><strong>Daily dishes made easy.</strong> Turn stews on and off per day and update prices instantly.</li>
        <li><strong>Photos on kebabs.</strong> Your signature grills sell better with a good photo.</li>
        <li><strong>Table ordering.</strong> Guests scan and order; it reaches the kitchen with the table number and a sound alert.</li>
      </ul>
      <p>See the <a href="/en/solutions/restaurants">restaurant solution page</a>, or read <a href="/en/how-to-make-a-qr-menu">how to make a QR menu</a>.</p>
    <?php else: ?>
      <h2>Kağıt menüden QR menüye</h2>
      <p>Mevcut menünüzün fotoğrafını yükleyin; menüiste yapay zekâsı yemekleri ve fiyatları çıkarsın. Gözden geçirin ve aynı gün yayına geçin. Günün sulu yemeği tükendi mi? Tek tıkla kapatın, tüm masalardan kalksın — yeniden baskı yok.</p>
      <h2>Lokanta menüsünü satışa çeviren detaylar</h2>
      <ul>
        <li><strong>Günlük yemekler kolayca.</strong> Sulu yemekleri günlük açıp kapatın, fiyatı anında güncelleyin.</li>
        <li><strong>Kebaplarda fotoğraf.</strong> İmza ızgaralarınız iyi bir fotoğrafla daha çok satar.</li>
        <li><strong>Masadan sipariş.</strong> Müşteri okutur ve sipariş verir; mutfağa masa numarası ve sesli bildirimle ulaşır.</li>
      </ul>
      <p><a href="/cozumler/restoran">Restoran çözüm sayfasına</a> bakın ya da <a href="/qr-menu-nasil-yapilir">QR menü nasıl yapılır</a> yazısını okuyun.</p>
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
