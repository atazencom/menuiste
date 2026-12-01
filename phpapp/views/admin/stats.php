<?php
/* İstatistik — patron analitiği (Zetan). Değişkenler: $rest, $page, $ordersBadge, $d,
   $menuViews, $orderCount, $revenue, $avgBasket, $daily, $hours, $topHours,
   $topProducts, $insights, $langStats, $tableViews */
$pageTitle = 'İstatistik';
$pageSub = 'Restoran';
require VIEW_DIR . '/panel/_head.php';

$cur = $rest['currency'];
$gunAd = ['Mon' => 'Pzt', 'Tue' => 'Sal', 'Wed' => 'Çar', 'Thu' => 'Per', 'Fri' => 'Cum', 'Sat' => 'Cmt', 'Sun' => 'Paz'];
$maxCiro = max(array_column($daily, 'ciro') ?: [0]);
$maxSaat = max($hours ?: [0]);
$toplamMv = array_sum(array_column($langStats, 'adet'));
?>
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
  <div>
    <h1 class="text-2xl font-bold text-app-dark dark:text-white">İstatistik</h1>
    <p class="text-sm text-secondary dark:text-darkSecondary mt-0.5">Son <?= (int)$d ?> günde menünüz ve siparişleriniz nasıl performans gösterdi?</p>
  </div>
  <!-- Gün aralığı segmentleri -->
  <div class="glass-card rounded-app p-1 inline-flex gap-1">
    <?php foreach ([7 => '7 gün', 30 => '30 gün', 90 => '90 gün'] as $val => $lbl): ?>
      <a href="/panel/istatistik?d=<?= $val ?>"
         class="h-9 px-4 inline-flex items-center rounded-app text-sm <?= $d === $val ? 'btn-primary font-semibold' : 'text-secondary dark:text-darkSecondary hover:text-primary hover:bg-primary/5 font-medium' ?>"><?= $lbl ?></a>
    <?php endforeach; ?>
  </div>
</div>

<!-- Özet kartları -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
  <div class="lift glass-solid rounded-app p-5">
    <div class="w-10 h-10 rounded-xl bg-primary/15 grid place-items-center mb-3"><i data-lucide="eye" class="w-5 h-5 text-primary"></i></div>
    <div class="text-3xl font-bold text-app-dark dark:text-white"><?= number_format($menuViews, 0, ',', '.') ?></div>
    <div class="text-xs text-secondary dark:text-darkSecondary mt-0.5">Menü görüntülenme</div>
  </div>
  <div class="lift glass-solid rounded-app p-5">
    <div class="w-10 h-10 rounded-xl bg-success/15 grid place-items-center mb-3"><i data-lucide="receipt" class="w-5 h-5 text-success"></i></div>
    <div class="text-3xl font-bold text-app-dark dark:text-white"><?= number_format($orderCount, 0, ',', '.') ?></div>
    <div class="text-xs text-secondary dark:text-darkSecondary mt-0.5">Sipariş</div>
  </div>
  <div class="lift glass-solid rounded-app p-5">
    <div class="w-10 h-10 rounded-xl bg-warning/15 grid place-items-center mb-3"><i data-lucide="banknote" class="w-5 h-5 text-warning"></i></div>
    <div class="text-3xl font-bold text-primary"><?= e(tl($revenue)) ?> <span class="text-base font-semibold"><?= e($cur) ?></span></div>
    <div class="text-xs text-secondary dark:text-darkSecondary mt-0.5">Ciro</div>
  </div>
  <div class="lift glass-solid rounded-app p-5">
    <div class="w-10 h-10 rounded-xl bg-app-dark/10 dark:bg-white/10 grid place-items-center mb-3"><i data-lucide="shopping-basket" class="w-5 h-5 text-app-dark dark:text-white"></i></div>
    <div class="text-3xl font-bold text-app-dark dark:text-white"><?= $avgBasket === null ? '—' : e(tl($avgBasket)) . ' <span class="text-base font-semibold">' . e($cur) . '</span>' ?></div>
    <div class="text-xs text-secondary dark:text-darkSecondary mt-0.5">Ortalama sepet</div>
  </div>
</div>

<!-- Günlere göre sipariş & ciro -->
<div class="glass-card rounded-app p-5 mb-6">
  <div class="flex items-center justify-between gap-2 mb-4">
    <h2 class="font-bold text-app-dark dark:text-white flex items-center gap-2"><i data-lucide="chart-column" class="w-4 h-4 text-primary"></i> Günlere Göre Sipariş &amp; Ciro</h2>
    <span class="text-xs text-secondary dark:text-darkSecondary">Son <?= (int)$d ?> gün</span>
  </div>
  <div class="overflow-x-auto app-scroll pb-1">
    <div class="flex items-end gap-1.5" style="min-width:<?= count($daily) * 46 ?>px">
      <?php foreach ($daily as $g):
        $h = $maxCiro > 0 ? max(4, (int)round($g['ciro'] / $maxCiro * 120)) : 4; ?>
        <div class="flex-1 flex flex-col items-center gap-1" style="min-width:40px" title="<?= e(date('d.m.Y', strtotime($g['gun']))) ?> — <?= (int)$g['adet'] ?> sipariş · <?= e(tl($g['ciro'])) ?> <?= e($cur) ?>">
          <div class="text-[10px] font-bold <?= $g['ciro'] > 0 ? 'text-primary' : 'text-secondary/50 dark:text-darkSecondary/50' ?> whitespace-nowrap"><?= $g['ciro'] > 0 ? e(tl($g['ciro'])) : '0' ?></div>
          <div class="w-full rounded-t-md <?= $g['ciro'] > 0 ? 'btn-primary' : 'bg-primary/10' ?>" style="height:<?= $h ?>px"></div>
          <div class="text-[10px] text-secondary dark:text-darkSecondary whitespace-nowrap leading-tight text-center">
            <?= e(date('d.m', strtotime($g['gun']))) ?><br>
            <span class="opacity-70"><?= e($gunAd[date('D', strtotime($g['gun']))] ?? '') ?></span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php if ($maxCiro <= 0): ?>
    <p class="text-sm text-secondary dark:text-darkSecondary mt-3 text-center">Bu aralıkta henüz sipariş alınmadı.</p>
  <?php endif; ?>
</div>

<div class="grid lg:grid-cols-2 gap-5 mb-6">
  <!-- Saat yoğunluğu -->
  <div class="glass-card rounded-app p-5">
    <h2 class="font-bold text-app-dark dark:text-white flex items-center gap-2 mb-4"><i data-lucide="clock" class="w-4 h-4 text-primary"></i> Saat Yoğunluğu</h2>
    <?php if ($maxSaat <= 0): ?>
      <p class="text-sm text-secondary dark:text-darkSecondary">Siparişler geldikçe yoğun saatleriniz burada görünecek.</p>
    <?php else: ?>
      <div class="flex items-end gap-[3px] h-16">
        <?php for ($s = 0; $s < 24; $s++):
          $h = $hours[$s] > 0 ? max(6, (int)round($hours[$s] / $maxSaat * 64)) : 3;
          $hot = in_array($s, $topHours, true); ?>
          <div class="flex-1 rounded-t <?= $hot ? 'btn-primary' : ($hours[$s] > 0 ? 'bg-primary/30' : 'bg-primary/10') ?>"
               style="height:<?= $h ?>px" title="<?= sprintf('%02d:00-%02d:00', $s, ($s + 1) % 24) ?> — <?= (int)$hours[$s] ?> sipariş"></div>
        <?php endfor; ?>
      </div>
      <div class="flex justify-between text-[10px] text-secondary dark:text-darkSecondary mt-1.5">
        <span>00</span><span>06</span><span>12</span><span>18</span><span>23</span>
      </div>
      <?php if ($topHours): $enYogun = $topHours[0]; ?>
        <div class="mt-3 pt-3 border-t border-primary/10 text-sm text-app-dark dark:text-white">
          <i data-lucide="flame" class="w-4 h-4 inline text-primary"></i>
          En yoğun: <b><?= sprintf('%02d:00-%02d:00', $enYogun, ($enYogun + 1) % 24) ?></b>
          <span class="text-secondary dark:text-darkSecondary">(<?= (int)$hours[$enYogun] ?> sipariş)</span>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>

  <!-- Dil dağılımı -->
  <div class="glass-card rounded-app p-5">
    <h2 class="font-bold text-app-dark dark:text-white flex items-center gap-2 mb-4"><i data-lucide="languages" class="w-4 h-4 text-primary"></i> Dil Dağılımı</h2>
    <?php if (!$langStats): ?>
      <p class="text-sm text-secondary dark:text-darkSecondary">Menünüz görüntülendikçe dil dağılımı burada birikecek.</p>
    <?php else: ?>
      <div class="space-y-3">
        <?php foreach ($langStats as $ls):
          $pct = $toplamMv > 0 ? (int)round($ls['adet'] / $toplamMv * 100) : 0; ?>
          <div class="flex items-center gap-3">
            <?= flag_svg($ls['lang'], 20) ?>
            <span class="text-sm font-medium text-app-dark dark:text-white w-16 flex-shrink-0"><?= e(LANGS[$ls['lang']][0] ?? strtoupper($ls['lang'])) ?></span>
            <div class="flex-1 h-2.5 rounded-full bg-primary/10 overflow-hidden">
              <div class="h-full rounded-full btn-primary" style="width:<?= max(2, $pct) ?>%"></div>
            </div>
            <span class="text-xs font-bold text-app-dark dark:text-white w-11 text-right flex-shrink-0">%<?= $pct ?></span>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="mt-4 pt-3 border-t border-primary/10 space-y-1.5">
        <p class="text-sm text-app-dark dark:text-white">
          <i data-lucide="sparkles" class="w-4 h-4 inline text-primary"></i>
          Menünüzü en çok <b><?= e(LANGS[$langStats[0]['lang']][0] ?? strtoupper($langStats[0]['lang'])) ?></b> dilinde görüntülüyorlar.
        </p>
        <p class="text-xs text-secondary dark:text-darkSecondary">
          <i data-lucide="qr-code" class="w-3.5 h-3.5 inline"></i>
          Görüntülenmelerin <b>%<?= $toplamMv > 0 ? (int)round($tableViews / $toplamMv * 100) : 0 ?></b>'i masadaki QR'dan.
        </p>
      </div>
    <?php endif; ?>
  </div>
</div>

<div class="grid lg:grid-cols-2 gap-5">
  <!-- En çok satanlar -->
  <div class="glass-card rounded-app overflow-hidden">
    <div class="p-5 pb-3 border-b border-primary/[.07]">
      <h2 class="font-bold text-app-dark dark:text-white flex items-center gap-2"><i data-lucide="trophy" class="w-4 h-4 text-primary"></i> En Çok Satanlar</h2>
      <p class="text-xs text-secondary dark:text-darkSecondary mt-0.5">Son <?= (int)$d ?> günde adede göre ilk 10 ürün.</p>
    </div>
    <?php if (!$topProducts): ?>
      <div class="p-8 text-center">
        <div class="w-12 h-12 rounded-2xl bg-primary/10 grid place-items-center mx-auto mb-3"><i data-lucide="utensils" class="w-5 h-5 text-primary"></i></div>
        <p class="text-sm text-secondary dark:text-darkSecondary">Bu aralıkta satış yok — siparişler geldikçe liste dolacak.</p>
      </div>
    <?php else: ?>
      <div class="divide-y divide-primary/[.07]">
        <?php foreach ($topProducts as $i => $p): ?>
          <div class="flex items-center gap-3 px-5 py-3">
            <span class="w-7 h-7 rounded-lg grid place-items-center text-xs font-bold flex-shrink-0 <?= $i < 3 ? 'btn-primary' : 'bg-primary/10 text-primary' ?>"><?= $i + 1 ?></span>
            <span class="flex-1 min-w-0 text-sm font-medium text-app-dark dark:text-white truncate"><?= e($p['name']) ?></span>
            <span class="text-[11px] px-2 py-0.5 rounded-full bg-primary/10 text-primary font-bold flex-shrink-0"><?= (int)$p['adet'] ?> adet</span>
            <span class="text-sm font-extrabold text-app-dark dark:text-white whitespace-nowrap flex-shrink-0"><?= e(tl((float)$p['tutar'])) ?> <?= e($cur) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- Bakılıyor ama satılmıyor -->
  <div class="glass-card rounded-app overflow-hidden">
    <div class="p-5 pb-3 border-b border-primary/[.07]">
      <h2 class="font-bold text-app-dark dark:text-white flex items-center gap-2"><i data-lucide="lightbulb" class="w-4 h-4 text-warning"></i> Bakılıyor Ama Satılmıyor</h2>
      <p class="text-xs text-secondary dark:text-darkSecondary mt-0.5">Çok görüntülenen ama az sipariş edilen ürünler.</p>
    </div>
    <?php if (!$insights): ?>
      <div class="p-8 text-center">
        <div class="w-12 h-12 rounded-2xl bg-warning/10 grid place-items-center mx-auto mb-3"><i data-lucide="telescope" class="w-5 h-5 text-warning"></i></div>
        <p class="text-sm text-secondary dark:text-darkSecondary">Ürün detayları görüntülendikçe burada içgörüler birikecek.</p>
      </div>
    <?php else: ?>
      <div class="divide-y divide-primary/[.07]">
        <?php foreach ($insights as $in): ?>
          <div class="px-5 py-3.5">
            <div class="flex items-center gap-2 flex-wrap">
              <span class="text-sm font-semibold text-app-dark dark:text-white flex-1 min-w-0 truncate"><?= e($in['name']) ?></span>
              <span class="text-[11px] px-2 py-0.5 rounded-full bg-primary/10 text-primary font-semibold flex-shrink-0"><i data-lucide="eye" class="w-3 h-3 inline"></i> <?= (int)$in['views'] ?> görüntülenme</span>
              <span class="text-[11px] px-2 py-0.5 rounded-full font-semibold flex-shrink-0 <?= $in['sold'] === 0 ? 'bg-danger/10 text-danger' : 'bg-warning/15 text-warning' ?>"><?= (int)$in['sold'] ?> satış</span>
            </div>
            <p class="text-xs text-secondary dark:text-darkSecondary mt-1"><i data-lucide="wand-sparkles" class="w-3 h-3 inline"></i> Fiyatı ya da fotoğrafı gözden geçirin.</p>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require VIEW_DIR . '/panel/_foot.php'; ?>
