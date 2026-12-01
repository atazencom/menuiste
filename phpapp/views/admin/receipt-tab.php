<?php
/** @var array $rest       Restoran satırı */
/** @var array $table      Masa satırı */
/** @var array $items      "ad (seçenek)" => ['qty' => n, 'total' => tutar] birleştirilmiş */
/** @var float $total      Genel toplam */
/** @var int   $orderCount Birleştirilen sipariş sayısı */
/** @var array $notes      Sipariş notları (boş olmayanlar) */
/** @var int|null $firstTs İlk sipariş zamanı (Unix) */
/** @var int|null $lastTs  Son sipariş zamanı (Unix) */
$cur = (string)$rest['currency'];
$firstTs = $firstTs ?: time();
$lastTs  = $lastTs ?: $firstTs;
?><!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hesap Fişi — <?= e($table['name']) ?> · <?= e($rest['name']) ?></title>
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
  .alt-baslik { font-size: 11px; margin-top: 1mm; letter-spacing: 1px; }
  .masa { font-size: 20px; font-weight: 700; margin-top: 1.5mm; }
  .cizgi { border: 0; border-top: 1px dashed #000; margin: 2.5mm 0; }
  .meta { display: flex; justify-content: space-between; gap: 2mm; font-size: 11px; }
  table { width: 100%; border-collapse: collapse; }
  td { vertical-align: top; padding: .6mm 0; }
  td.adet { white-space: nowrap; padding-right: 2mm; width: 10mm; }
  td.tutar { text-align: right; white-space: nowrap; padding-left: 2mm; }
  .not { border: 1px solid #000; padding: 2mm; margin: 2.5mm 0; font-size: 11px; }
  .not b { display: block; margin-bottom: .5mm; }
  .toplam { display: flex; justify-content: space-between; align-items: baseline; font-weight: 700; }
  .toplam .etiket { font-size: 13px; }
  .toplam .deger { font-size: 19px; }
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
    <div class="alt-baslik">HESAP FİŞİ</div>
    <div class="masa"><?= e($table['name']) ?></div>
  </div>
  <hr class="cizgi">
  <div class="meta">
    <span><?= (int)$orderCount ?> sipariş</span>
    <span><?= e(date('d.m.Y H:i', $firstTs)) ?><?= $lastTs > $firstTs ? '–' . e(date('H:i', $lastTs)) : '' ?></span>
  </div>
  <hr class="cizgi">
  <table>
    <?php foreach ($items as $ad => $row): ?>
    <tr>
      <td class="adet"><?= (int)$row['qty'] ?> ×</td>
      <td><?= e((string)$ad) ?></td>
      <td class="tutar"><?= e(tl((float)$row['total'])) ?> <?= e($cur) ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
  <?php if ($notes): ?>
  <div class="not"><b>NOTLAR:</b><?= e(implode(' · ', $notes)) ?></div>
  <?php endif; ?>
  <hr class="cizgi">
  <div class="toplam">
    <span class="etiket">TOPLAM</span>
    <span class="deger"><?= e(tl((float)$total)) ?> <?= e($cur) ?></span>
  </div>
  <div class="dip merkez">menuiste · <?= e(date('d.m.Y H:i', $lastTs)) ?></div>
</div>

<div class="araclar">
  <button type="button" class="birincil" onclick="window.print()">Tekrar Yazdır</button>
  <button type="button" onclick="window.close()">Kapat</button>
</div>

<script>
  window.addEventListener('load', function () {
    setTimeout(function () { window.print(); }, 150);
  });
</script>
</body>
</html>
