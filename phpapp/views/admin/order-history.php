<?php
/* Sipariş geçmişi — Zetan. Değişkenler: $rest, $page, $ordersBadge, $gun, $gecmis, $ciro, $gunler */
$pageTitle = 'Sipariş Geçmişi';
$pageSub = 'Siparişler';
require VIEW_DIR . '/panel/_head.php';
$durumlar = [
    'new' => ['Yeni', 'bg-primary/10 text-primary'],
    'preparing' => ['Hazırlanıyor', 'bg-warning/15 text-warning'],
    'done' => ['Servis Edildi', 'bg-primary/10 text-primary'],
    'cancelled' => ['İptal', 'bg-danger/10 text-danger'],
];
?>
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
  <div>
    <h1 class="text-2xl font-bold text-app-dark dark:text-white">Sipariş Geçmişi</h1>
    <p class="text-sm text-secondary dark:text-darkSecondary mt-0.5">Gün bazında siparişleriniz ve cironuz.</p>
  </div>
  <a href="/panel/siparisler" class="lift btn-primary h-10 px-4 rounded-app inline-flex items-center gap-2 text-sm font-semibold"><i data-lucide="bell-ring" class="w-4 h-4"></i> Canlı Pano</a>
</div>

<div class="grid md:grid-cols-3 gap-5 mb-6">
  <!-- Gün seçici + özet -->
  <div class="glass-card rounded-app p-5">
    <form method="get" action="/panel/gecmis">
      <label class="block text-xs font-semibold uppercase tracking-wider text-secondary dark:text-darkSecondary mb-2">Tarih</label>
      <div class="flex gap-2">
        <input type="date" name="gun" value="<?= e($gun) ?>" max="<?= date('Y-m-d') ?>"
          class="flex-1 h-10 px-3 rounded-app border border-primary/15 bg-white dark:bg-white/5 text-app-dark dark:text-white text-sm outline-none focus:border-primary" style="font-family:inherit">
        <button type="submit" class="lift btn-primary h-10 px-4 rounded-app text-sm font-semibold">Göster</button>
      </div>
    </form>
    <div class="mt-4 pt-4 border-t border-primary/10 flex items-end justify-between">
      <div>
        <div class="text-[11px] uppercase tracking-wider text-secondary dark:text-darkSecondary font-semibold">Sipariş</div>
        <div class="text-2xl font-extrabold text-app-dark dark:text-white"><?= count($gecmis) ?></div>
      </div>
      <div class="text-right">
        <div class="text-[11px] uppercase tracking-wider text-secondary dark:text-darkSecondary font-semibold">Günün Cirosu</div>
        <div class="text-2xl font-extrabold text-primary"><?= e(tl($ciro)) ?> <?= e($rest['currency']) ?></div>
      </div>
    </div>
  </div>

  <!-- Son 14 gün -->
  <div class="glass-card rounded-app p-5 md:col-span-2">
    <div class="text-xs font-semibold uppercase tracking-wider text-secondary dark:text-darkSecondary mb-3">Son 14 Gün</div>
    <?php if (!$gunler): ?>
      <p class="text-sm text-secondary dark:text-darkSecondary">Henüz sipariş alınmadı.</p>
    <?php else: ?>
      <div class="flex flex-wrap gap-2">
        <?php foreach ($gunler as $g): ?>
          <a href="/panel/gecmis?gun=<?= e($g['gun']) ?>"
             class="lift px-3 py-2 rounded-app border text-sm <?= $g['gun'] === $gun ? 'btn-primary font-semibold' : 'border-primary/15 bg-white/60 dark:bg-white/5 text-app-dark dark:text-white' ?>">
            <span class="block text-[11px] <?= $g['gun'] === $gun ? 'opacity-80' : 'text-secondary dark:text-darkSecondary' ?>"><?= e(date('d.m D', strtotime($g['gun']))) ?></span>
            <b><?= (int)$g['adet'] ?> sipariş</b> · <?= e(tl((float)$g['ciro'])) ?> <?= e($rest['currency']) ?>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Sipariş listesi -->
<div class="glass-card rounded-app overflow-hidden">
  <?php if (!$gecmis): ?>
    <div class="p-10 text-center">
      <div class="w-12 h-12 rounded-2xl bg-primary/10 grid place-items-center mx-auto mb-3"><i data-lucide="receipt" class="w-5 h-5 text-primary"></i></div>
      <p class="font-semibold text-app-dark dark:text-white">Bu tarihte sipariş yok</p>
      <p class="text-sm text-secondary dark:text-darkSecondary mt-1">Farklı bir gün seçebilirsiniz.</p>
    </div>
  <?php else: ?>
    <?php foreach ($gecmis as $i => $o): [$dLabel, $dCls] = $durumlar[$o['status']] ?? [$o['status'], 'bg-primary/10 text-primary']; ?>
      <div class="p-4 sm:p-5 flex flex-wrap items-start gap-3 <?= $i > 0 ? 'border-t border-primary/10' : '' ?>">
        <div class="w-10 h-10 rounded-xl bg-primary/10 grid place-items-center flex-shrink-0"><i data-lucide="receipt" class="w-4 h-4 text-primary"></i></div>
        <div class="flex-1 min-w-0">
          <div class="flex flex-wrap items-center gap-2">
            <b class="text-app-dark dark:text-white">#<?= (int)$o['id'] ?></b>
            <span class="text-xs px-2 py-0.5 rounded-full bg-primary/10 text-primary font-semibold"><?= e($o['table_name'] ?? '—') ?></span>
            <span class="text-xs px-2 py-0.5 rounded-full font-semibold <?= $dCls ?>"><?= e($dLabel) ?></span>
            <span class="text-xs text-secondary dark:text-darkSecondary"><?= e(date('H:i', strtotime($o['created_at'] . ' UTC') ?: strtotime($o['created_at']))) ?></span>
          </div>
          <div class="mt-1.5 text-sm text-secondary dark:text-darkSecondary">
            <?= e(implode(' · ', array_map(fn($it) => $it['name'] . (trim((string)($it['options'] ?? '')) !== '' ? ' (' . $it['options'] . ')' : '') . ' × ' . $it['qty'], $o['items']))) ?>
          </div>
          <?php if ($o['note']): ?>
            <div class="mt-1.5 text-xs px-3 py-1.5 rounded-lg bg-warning/10 text-app-dark dark:text-white inline-block"><i data-lucide="sticky-note" class="w-3 h-3 inline"></i> <?= e($o['note']) ?></div>
          <?php endif; ?>
        </div>
        <div class="font-extrabold text-primary whitespace-nowrap"><?= e(tl((float)$o['total'])) ?> <?= e($rest['currency']) ?></div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<?php require VIEW_DIR . '/panel/_foot.php'; ?>
