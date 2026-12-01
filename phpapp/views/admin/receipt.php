<?php
/** @var array $rest  Restoran satırı */
/** @var array $order Sipariş (items + table_name dahil) */
// SQLite UTC saklar; fiş saati Türkiye saatiyle basılır
$ts = strtotime(($order['created_at'] ?? '') . ' UTC') ?: time();
$cur = (string)$rest['currency'];
$note = trim((string)($order['note'] ?? ''));
?><!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Fiş #<?= (int)$order['id'] ?> — <?= e($rest['name']) ?></title>
<meta name="robots" content="noindex,nofollow">
<style>
  /* 80mm termal fiş — monospace, kenarsız */
  @page { size: 80mm auto; margin: 0; }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  html, body { background: #fff; color: #000; }
  body { font-family: "Courier New", Courier, ui-monospace, monospace; font-size: 12px; line-height: 1.45; }
  .fis { width: 80mm; max-width: 100%; margin: 0 auto; padding: 4mm 4mm 6mm; }
  .merkez { text-align: center; }
  .ad { font-size: 15px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; }
  .alt-baslik { font-size: 11px; margin-top: 1mm; }
  .cizgi { border: 0; border-top: 1px dashed #000; margin: 2.5mm 0; }
  .meta { display: flex; justify-content: space-between; gap: 2mm; font-size: 12px; }
  .meta b { font-size: 13px; }
  table { width: 100%; border-collapse: collapse; }
  td { vertical-align: top; padding: .6mm 0; }
  td.tutar { text-align: right; white-space: nowrap; padding-left: 2mm; }
  .not { border: 1px solid #000; padding: 2mm; margin: 2.5mm 0; font-size: 12px; }
  .not b { display: block; margin-bottom: .5mm; }
  .toplam { display: flex; justify-content: space-between; align-items: baseline; font-weight: 700; }
  .toplam .etiket { font-size: 13px; }
  .toplam .deger { font-size: 18px; }
  .dip { margin-top: 3mm; font-size: 10px; }
  .araclar { position: fixed; left: 0; right: 0; bottom: 0; padding: 10px; display: flex; gap: 8px; justify-content: center; background: #f3f3f3; border-top: 1px solid #ddd; }
  .araclar button { font: inherit; font-weight: 700; padding: 9px 18px; border: 1px solid #000; background: #fff; cursor: pointer; }
  .araclar button.birincil { background: #000; color: #fff; }
  @media print { .araclar { display: none; } }
  @media screen { body { padding-bottom: 64px; } .fis { border: 1px dashed #bbb; margin-top: 12px; } }
</style>
</head>
<body>
<div class="fis">
  <div class="merkez">
    <div class="ad"><?= e($rest['name']) ?></div>
    <div class="alt-baslik">MUTFAK FİŞİ</div>
  </div>
  <hr class="cizgi">
  <div class="meta">
    <span>Sipariş: <b>#<?= (int)$order['id'] ?></b></span>
    <span><?= e(date('d.m.Y H:i', $ts)) ?></span>
  </div>
  <div class="meta">
    <span>Masa: <b><?= e($order['table_name'] ?? 'Masa —') ?></b></span>
  </div>
  <hr class="cizgi">
  <table>
    <?php foreach (($order['items'] ?? []) as $it): ?>
    <tr>
      <td><?= e($it['name']) ?><?= trim((string)($it['options'] ?? '')) !== '' ? ' (' . e($it['options']) . ')' : '' ?> x <?= (int)$it['qty'] ?></td>
      <td class="tutar"><?= e(tl((float)$it['price'] * (int)$it['qty'])) ?> <?= e($cur) ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
  <?php if ($note !== ''): ?>
  <div class="not"><b>NOT:</b><?= e($note) ?></div>
  <?php endif; ?>
  <hr class="cizgi">
  <div class="toplam">
    <span class="etiket">TOPLAM</span>
    <span class="deger"><?= e(tl((float)$order['total'])) ?> <?= e($cur) ?></span>
  </div>
  <div class="dip merkez">menuiste · <?= e(date('d.m.Y H:i', $ts)) ?></div>
</div>

<div class="araclar">
  <button type="button" class="birincil" onclick="window.print()">Tekrar Yazdır</button>
  <button type="button" onclick="window.close()">Kapat</button>
</div>

<script>
  // Sayfa açılınca otomatik yazdır; yazdırma bitince kapatma butonu zaten görünür
  window.addEventListener('load', function () {
    setTimeout(function () { window.print(); }, 150);
  });
</script>
</body>
</html>
