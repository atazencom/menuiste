<?php /* Görselli / fotoğraflı menü — $L, $isEn, $nav, $faq, $demoUrl scope'ta */
$rows = $isEn ? [
    ['image', 'Photo on every item', 'Add a high-resolution photo to each dish so guests see exactly what they are ordering.'],
    ['sparkles', 'AI-generated images', 'No photo yet? menüiste can suggest a fitting image with AI, or upload your own — no item left blank.'],
    ['star', 'Highlight signatures', 'Lead with your signature and high-margin dishes; appetizing photos lift these the most.'],
    ['smartphone', 'Fast on mobile', 'Images are optimized for phones, so the visual menu opens fast and scrolls smoothly after a scan.'],
] : [
    ['image', 'Her üründe fotoğraf', 'Her yemeğe yüksek çözünürlüklü fotoğraf ekleyin ki müşteri tam olarak ne sipariş ettiğini görsün.'],
    ['sparkles', 'Yapay zekâ görseli', 'Fotoğrafınız yok mu? menüiste yapay zekâ ile uygun görsel önerir ya da kendi fotoğrafınızı yükleyin — hiçbir ürün boş kalmaz.'],
    ['star', 'İmza ürünleri öne çıkarın', 'İmza ve yüksek kârlı yemeklerle öne çıkın; iştah açıcı fotoğraflar en çok bunları yükseltir.'],
    ['smartphone', 'Mobilde hızlı', 'Görseller telefon için optimize edilir; görselli menü okutulunca hızlı açılır, akıcı kaydırılır.'],
];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:760px">
      <span class="kicker-line"><?= $L('Menü örnekleri · Görsel','Menu examples · Photos') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Görselli <span class="d">menü</span>','Menu <span class="d">with photos</span>') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Fotoğraflı menü, satışın en kolay yükseltilen yollarından biridir: müşteri ne alacağını görünce daha rahat karar verir ve iştah açıcı görseller özellikle imza ürünlerde siparişi artırır. Aşağıda görselli menü örneklerini, iyi ürün fotoğrafı ipuçlarını ve fotoğrafınız yoksa yapay zekânın nasıl yardımcı olduğunu anlattık.',
        'A menu with photos is one of the easiest ways to raise sales: guests decide more easily when they can see the dish, and appetizing images lift orders on signature items in particular. Below are picture menu examples, tips for good food photos, and how AI helps when you have none.'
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
    <h2 style="font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('Görselli menüde nelere dikkat etmeli?','What makes a visual menu work') ?></h2>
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
      <h2>Tips for good food photos</h2>
      <ul>
        <li><strong>Natural light.</strong> Shoot near a window; avoid harsh flash that flattens the food.</li>
        <li><strong>Clean background.</strong> A plain surface keeps the dish the hero of the frame.</li>
        <li><strong>Consistent style.</strong> One angle and tone across the menu looks professional.</li>
      </ul>
      <p>menüiste arranges the images automatically and optimizes them for mobile, so a photo-rich menu still opens fast on a guest's phone.</p>
      <p>Browse <a href="/en/restaurant-menu-ideas">restaurant menu ideas</a> or learn how to <a href="/en/create-online-menu">create an online menu</a>.</p>
    <?php else: ?>
      <h2>İyi ürün fotoğrafı için ipuçları</h2>
      <ul>
        <li><strong>Doğal ışık.</strong> Pencere yakınında çekin; yemeği düzleştiren sert flaştan kaçının.</li>
        <li><strong>Sade arka plan.</strong> Düz bir yüzey, yemeği karenin kahramanı yapar.</li>
        <li><strong>Tutarlı stil.</strong> Menü boyunca tek açı ve ton profesyonel görünür.</li>
      </ul>
      <p>menüiste görselleri otomatik düzenler ve mobil için optimize eder; böylece fotoğrafça zengin bir menü bile müşterinin telefonunda hızlı açılır.</p>
      <p><a href="/restoran-menu-fikirleri">Restoran menü fikirlerine</a> göz atın ya da <a href="/online-menu-olusturma">online menü oluşturmayı</a> öğrenin.</p>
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
