<?php
/* Blog yazısı ortak kuyruğu: iç link CTA kutusu + ilgili yazılar.
   Scope: $isEn, $L, $post, $postSlug, $nav, $demoUrl (view içinden require edilir). */
$allPosts = blog_posts();
$cats = [
    'post-zorunluluk' => $L('Yönetmelik', 'Regulation'),
    'post-kalori'     => $L('Yönetmelik', 'Regulation'),
    'post-secim'      => $L('Rehber', 'Guide'),
    'post-siparis'    => $L('Operasyon', 'Operations'),
];
$tailDate = fn(string $d): string => $isEn ? date('M j, Y', strtotime($d)) : date('d.m.Y', strtotime($d));
?>
<section class="sec" style="padding-top:8px">
  <div class="wrap" style="max-width:760px">
    <div style="background:rgba(194,65,12,.06);border:1px solid rgba(194,65,12,.18);border-radius:20px;padding:28px 26px">
      <span class="kicker-line"><?= $L('menüiste', 'menüiste') ?></span>
      <h2 style="font-size:21px;font-weight:800;letter-spacing:-.02em;margin:12px 0 8px"><?= $L('Restoranınızı bugün uyumlu ve dijital hâle getirin', 'Make your restaurant compliant and digital today') ?></h2>
      <p style="font-size:15px;line-height:1.65;color:#57534e;margin:0 0 18px"><?= $L('QR menü, masadan sipariş, çok dilli menü ve yönetmeliğe uygun kalori-alerjen bilgisi tek panelde. Kurulum, cihaz ya da komisyon yok — demoyu inceleyin, beğenirseniz aynı gün yayına alalım.', 'QR menu, table ordering, multilingual menus and regulation-ready calorie-allergen info in one panel. No setup, hardware or commission — explore the demo and we can launch you the same day.') ?></p>
      <div style="display:flex;gap:10px;flex-wrap:wrap">
        <a class="lift btn-primary" href="<?= $demoUrl ?>" style="height:46px;padding:0 22px;border-radius:13px;display:inline-flex;align-items:center;gap:8px;font-weight:600;text-decoration:none"><i data-lucide="scan-line" style="width:17px;height:17px"></i> <?= $L('Demoyu İncele', 'View Demo') ?></a>
        <a class="lift btn-ghost" href="<?= $nav['pricing'] ?>" style="height:46px;padding:0 20px;border-radius:13px;display:inline-flex;align-items:center;font-weight:600;text-decoration:none"><?= $L('Fiyatlandırma', 'Pricing') ?></a>
      </div>
    </div>
  </div>
</section>

<section class="sec" style="padding-top:0">
  <div class="wrap">
    <h2 style="font-size:22px;font-weight:800;letter-spacing:-.02em;margin-bottom:20px"><?= $L('İlgili yazılar', 'Related articles') ?></h2>
    <div class="grid-feat">
      <?php foreach ($allPosts as $slug => $bp):
          if ($slug === $postSlug) continue;
          $url   = $isEn ? "/en/blog/{$bp['en_slug']}" : "/blog/{$slug}";
          $title = $isEn ? $bp['en'][0] : $bp['tr'][0];
          $desc  = $isEn ? $bp['en'][1] : $bp['tr'][1];
          $cat   = $cats[$bp['view']] ?? '';
      ?>
      <a class="fcard" href="<?= e($url) ?>" style="display:flex;flex-direction:column">
        <span style="align-self:flex-start;font-size:10.5px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#c2410c;background:rgba(194,65,12,.1);padding:4px 10px;border-radius:999px"><?= e($cat) ?></span>
        <h3 style="margin-top:12px;font-size:16px;font-weight:700;line-height:1.35"><?= e($title) ?></h3>
        <p style="flex:1;margin-top:6px"><?= e(mb_substr($desc, 0, 96)) ?><?= mb_strlen($desc) > 96 ? '…' : '' ?></p>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-top:14px;padding-top:12px;border-top:1px solid rgba(120,113,108,.16)">
          <span style="font-size:12.5px;color:#a8a29e"><?= $tailDate($bp['date']) ?></span>
          <span style="font-size:13px;font-weight:600;color:#c2410c"><?= $L('Oku', 'Read') ?> &rarr;</span>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
