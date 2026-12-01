<?php /* Blog hub — $lang, $t, $L, $nav, $demoUrl, $isEn scope'ta. blog_posts() global. */
$posts = blog_posts();
$cats = [
    'post-zorunluluk' => $L('Yönetmelik', 'Regulation'),
    'post-kalori'     => $L('Yönetmelik', 'Regulation'),
    'post-secim'      => $L('Rehber', 'Guide'),
    'post-siparis'    => $L('Operasyon', 'Operations'),
];
$fmtDate = fn(string $d): string => $isEn ? date('M j, Y', strtotime($d)) : date('d.m.Y', strtotime($d));
?>
<section class="sec" style="padding-top:56px;padding-bottom:8px">
  <div class="wrap">
    <div style="max-width:700px">
      <span class="kicker-line"><?= $L('menüiste Blog', 'menüiste Blog') ?></span>
      <h1 class="h1" style="margin-top:16px"><?= $L('QR menü ve restoran <span class="d">dijitalleşme</span> rehberi', 'The guide to QR menus &amp; restaurant <span class="d">digitalization</span>') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L('Yönetmelikler, dijital menü kurulumu, masadan sipariş ve müşteri deneyimi üzerine restoran, kafe ve bar sahipleri için yazdığımız pratik rehberler.', 'Practical guides for restaurant, café and bar owners on regulations, digital menu setup, table-side ordering and guest experience.') ?></p>
    </div>
  </div>
</section>

<section class="sec" style="padding-top:16px">
  <div class="wrap">
    <div class="grid-feat">
      <?php foreach ($posts as $slug => $bp):
          $url   = $isEn ? "/en/blog/{$bp['en_slug']}" : "/blog/{$slug}";
          $title = $isEn ? $bp['en'][0] : $bp['tr'][0];
          $desc  = $isEn ? $bp['en'][1] : $bp['tr'][1];
          $cat   = $cats[$bp['view']] ?? '';
      ?>
      <a class="fcard" href="<?= e($url) ?>" style="display:flex;flex-direction:column">
        <span style="align-self:flex-start;font-size:10.5px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#c2410c;background:rgba(194,65,12,.1);padding:4px 10px;border-radius:999px"><?= e($cat) ?></span>
        <h3 style="margin-top:14px;font-size:17px;font-weight:700;line-height:1.35"><?= e($title) ?></h3>
        <p style="flex:1;margin-top:8px"><?= e($desc) ?></p>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-top:16px;padding-top:13px;border-top:1px solid rgba(120,113,108,.16)">
          <span style="font-size:12.5px;color:#a8a29e"><?= $fmtDate($bp['date']) ?></span>
          <span style="font-size:13px;font-weight:600;color:#c2410c"><?= $L('Oku', 'Read') ?> &rarr;</span>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
