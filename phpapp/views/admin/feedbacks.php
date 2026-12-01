<?php
/* Değerlendirmeler — Google Yorum Kalkanı panel görünümü (Zetan).
   Değişkenler: $rest, $page, $ordersBadge, $summary ['count','avg'], $feedbacks (son 50, table_name dahil) */
$pageTitle = 'Değerlendirmeler';
$pageSub = 'Restoran';
require VIEW_DIR . '/panel/_head.php';

// SVG yıldız dizisi (dolu/boş) — emoji yok, her cihazda aynı görünür
function star_row(float $rating, int $size = 18): string {
    $out = '<span class="inline-flex items-center gap-0.5" aria-label="' . number_format($rating, 1, ',', '') . '/5">';
    for ($i = 1; $i <= 5; $i++) {
        $fill = $i <= round($rating) ? '#f59e0b' : 'none';
        $stroke = $i <= round($rating) ? '#f59e0b' : 'currentColor';
        $out .= '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="' . $fill . '" stroke="' . $stroke . '" stroke-width="1.6" stroke-linejoin="round" aria-hidden="true"'
            . ($i > round($rating) ? ' style="opacity:.35"' : '')
            . '><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26"/></svg>';
    }
    return $out . '</span>';
}
$lowCount = count(array_filter($feedbacks, fn($f) => (int)$f['rating'] <= 3));
?>

<!-- Başlık -->
<div class="mb-6">
  <h1 class="text-2xl font-bold text-app-dark dark:text-white">Değerlendirmeler</h1>
  <p class="text-secondary dark:text-darkSecondary text-sm">Servis sonrası müşteri puanları. 4-5 yıldız verenler Google'a yönlendirilir; 1-3 yıldız yalnızca burada görünür.</p>
</div>

<?php if (empty((string)($rest['google_review_url'] ?? ''))): ?>
<div class="mb-5 px-4 py-3 rounded-xl bg-warning/10 text-app-dark dark:text-white text-sm flex items-center gap-2">
  <i data-lucide="info" class="w-4 h-4 text-warning flex-shrink-0"></i>
  <span>Google yorum bağlantısı tanımlı değil. <a href="/panel/settings" class="font-semibold text-primary hover:underline">Ayarlar</a>'dan ekleyin; 4-5 yıldız veren müşteriler Google'a davet edilsin.</span>
</div>
<?php endif; ?>

<!-- Özet kartları -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
  <div class="lift glass-solid rounded-app p-5">
    <div class="text-xs font-semibold text-secondary dark:text-darkSecondary uppercase tracking-wider mb-2">Ortalama Puan</div>
    <?php if ($summary['avg'] !== null): ?>
      <div class="flex items-end gap-3 flex-wrap">
        <span class="text-5xl font-bold text-app-dark dark:text-white leading-none"><?= number_format($summary['avg'], 1, ',', '') ?></span>
        <span class="pb-1 text-secondary dark:text-darkSecondary"><?= star_row($summary['avg'], 20) ?></span>
      </div>
    <?php else: ?>
      <div class="text-5xl font-bold text-secondary dark:text-darkSecondary leading-none">—</div>
    <?php endif; ?>
  </div>
  <div class="lift glass-solid rounded-app p-5">
    <div class="w-10 h-10 rounded-xl bg-primary/15 grid place-items-center mb-3"><i data-lucide="message-square-heart" class="w-5 h-5 text-primary"></i></div>
    <div class="text-3xl font-bold text-app-dark dark:text-white"><?= number_format($summary['count'], 0, ',', '.') ?></div>
    <div class="text-xs text-secondary dark:text-darkSecondary mt-0.5">Toplam değerlendirme</div>
  </div>
  <div class="lift glass-solid rounded-app p-5">
    <div class="w-10 h-10 rounded-xl bg-warning/15 grid place-items-center mb-3"><i data-lucide="triangle-alert" class="w-5 h-5 text-warning"></i></div>
    <div class="text-3xl font-bold text-app-dark dark:text-white"><?= (int)$lowCount ?></div>
    <div class="text-xs text-secondary dark:text-darkSecondary mt-0.5">Düşük puan (1-3★, son 50)</div>
  </div>
</div>

<!-- Geri bildirim listesi -->
<div class="glass-card rounded-app overflow-hidden">
  <div class="py-3 px-4 flex items-center justify-between border-b border-primary/[.07]">
    <h2 class="font-bold text-sm text-app-dark dark:text-white inline-flex items-center gap-2"><i data-lucide="star" class="w-4 h-4 text-primary"></i> Son Geri Bildirimler</h2>
    <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-primary/15 text-primary"><?= count($feedbacks) ?></span>
  </div>

  <?php if (!$feedbacks): ?>
    <div class="py-16 px-6 text-center">
      <div class="w-14 h-14 mx-auto rounded-2xl bg-primary/10 grid place-items-center mb-4"><i data-lucide="star" class="w-6 h-6 text-primary"></i></div>
      <p class="font-semibold text-app-dark dark:text-white">Henüz değerlendirme yok</p>
      <p class="text-sm text-secondary dark:text-darkSecondary mt-1 max-w-sm mx-auto">Siparişler servis edildikçe müşterilerinize puanlama ekranı gösterilir; sonuçlar burada toplanır.</p>
    </div>
  <?php else: ?>
    <div class="p-3 space-y-3">
      <?php foreach ($feedbacks as $f): $low = (int)$f['rating'] <= 3; ?>
        <div class="glass-card rounded-xl p-3.5 <?= $low ? 'border-l-4 border-warning/60 bg-warning/[.04]' : '' ?>">
          <div class="flex items-center justify-between gap-2 flex-wrap">
            <span class="inline-flex items-center gap-2 min-w-0 text-app-dark dark:text-white">
              <?= star_row((float)$f['rating'], 16) ?>
              <span class="text-sm font-bold"><?= (int)$f['rating'] ?>/5</span>
              <?php if ($low): ?><span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-warning/15 text-warning">Masada çözün</span><?php endif; ?>
            </span>
            <span class="text-xs text-secondary dark:text-darkSecondary inline-flex items-center gap-2 flex-shrink-0">
              <span class="font-semibold px-2 py-0.5 rounded-full bg-primary/10 text-primary"><?= e($f['table_name'] ?? 'Masa —') ?></span>
              <span>Sipariş #<?= (int)$f['order_id'] ?></span>
              <span><?= e(date('d.m.Y H:i', strtotime($f['created_at'] . ' UTC'))) ?></span>
            </span>
          </div>
          <?php if (trim((string)$f['comment']) !== ''): ?>
            <p class="mt-2 text-sm text-app-dark dark:text-white leading-relaxed">"<?= e($f['comment']) ?>"</p>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<?php require VIEW_DIR . '/panel/_foot.php'; ?>
