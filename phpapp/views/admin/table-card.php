<?php
/** @var array $rest  Restoran satırı */
/** @var array $table Masa satırı */
/** @var string $qr   QR data-url (qr_data_url) */
/** @var array $cs    Kart ayarları (card_settings) — verilmezse hesaplanır */
/** @var bool  $bare  true ise üst araç çubuğu gizlenir (önizleme iframe'i) */
$cs   = $cs ?? card_settings($rest);
$bare = !empty($bare);

$hex = fn(string $v, string $fb): string => preg_match('/^#[0-9a-fA-F]{3,8}$/', $v) ? $v : $fb;
$accent  = $hex((string)$cs['accent'], '#c2410c');
$bg      = $hex((string)$cs['bg'], '#FBF7EF');
$accent2 = $hex((string)($cs['accent2'] ?? ''), '#C9A227');
$ink     = $hex((string)($cs['ink'] ?? ''), ''); // '' → şablon varsayılanı
$tpl     = in_array($cs['template'], ['butik', 'lokanta', 'kemer', 'editoryal', 'modern', 'kurumsal'], true) ? $cs['template'] : 'butik';

$showLogo = !empty($cs['show_logo']);
$showName = !empty($cs['show_name']);
$showFrame = !empty($cs['show_frame'] ?? 1);
$showOrn   = !empty($cs['show_ornaments'] ?? 1);
$wifi     = trim((string)($rest['wifi'] ?? ''));
$showWifi = !empty($cs['show_wifi']) && $wifi !== '';
$tableUp  = mb_strtoupper($table['name'], 'UTF-8');
$initial  = mb_strtoupper(mb_substr($rest['name'] ?: 'M', 0, 1), 'UTF-8');
$textTop    = trim((string)$cs['text_top']);
$textBottom = trim((string)$cs['text_bottom']);

// Kart başlığı: boşsa restoran adı (show_name kapalıysa hiç basılmaz)
$titleText = trim((string)($cs['title_text'] ?? ''));
$title     = $titleText !== '' ? $titleText : (string)$rest['name'];
$titleUp   = mb_strtoupper($title, 'UTF-8');

// Boyut çarpanları ve köşe yuvarlaklığı
$tsize  = ['s' => .8, 'm' => 1, 'l' => 1.25][$cs['table_size'] ?? 'm'] ?? 1;
$qsize  = ['s' => .82, 'm' => 1, 'l' => 1.18][$cs['qr_size'] ?? 'm'] ?? 1;
$radius = max(0, min(24, (int)($cs['radius'] ?? 12)));

// Baskı boyutu — kart oranını (2:3) korur; a4 = A4 sayfaya ortalanmış (kes-kullan)
$boyut = in_array($boyut ?? 'm', ['s', 'm', 'l', 'xl', 'a4'], true) ? ($boyut ?? 'm') : 'm';
$pk    = ['s' => .7, 'm' => 1.0, 'l' => 1.35, 'xl' => 1.7, 'a4' => 1.4][$boyut];
$isA4  = $boyut === 'a4';
$pageW = $isA4 ? 21.0 : round(10 * $pk, 2);
$pageH = $isA4 ? 29.7 : round(15 * $pk, 2);
$boyutList = ['s' => 'Küçük · 7×10,5 cm', 'm' => 'Standart · 10×15 cm', 'l' => 'Büyük · 13,5×20 cm', 'xl' => 'Dev · 17×25,5 cm', 'a4' => 'A4 sayfa · kes-kullan'];

// Başlık fontu override'ı ('auto' = şablonun kendi karakteri) — merkezi font paketinden
$fontPack = card_head_fonts();
$headFam  = ($cs['head_font'] ?? 'auto') !== 'auto' ? ($fontPack[$cs['head_font']][2] ?? '') : '';

// Tüm aileler yüklü kalır (head_font override'ı her şablonda kullanılabilsin) + şablonların
// kendi kullandığı Cormorant/Caveat/Anton/Outfit her zaman dahil
$specs = [];
foreach ($fontPack as $fp) { if ($fp[3] !== '') $specs[$fp[3]] = true; }
$fontQuery = 'family=' . implode('&family=', array_keys($specs));

// Öğe konum ofsetleri — "tpl.key" => ['x','y'] (px). Sürükle-bırak tasarımcısından gelir.
$pos = (isset($cs['pos']) && is_array($cs['pos'])) ? $cs['pos'] : [];
// data-el (+ konum/ölçek dönüşümü) ve isteğe bağlı data-text (canlı metin düzenleme alanı)
$elAttr = function (string $key, string $textField = '') use ($pos, $tpl): string {
    $k = $tpl . '.' . $key;
    $attr = ' data-el="' . $k . '"';
    if ($textField !== '') $attr .= ' data-text="' . $textField . '"';
    $p = $pos[$k] ?? null;
    if (is_array($p)) {
        $x = round((float)($p['x'] ?? 0), 1); $y = round((float)($p['y'] ?? 0), 1);
        $s = (float)($p['s'] ?? 1); $s = max(0.4, min(2.2, $s ?: 1.0));
        $t = [];
        if ($x !== 0.0 || $y !== 0.0) $t[] = 'translate(' . $x . 'px,' . $y . 'px)';
        if (abs($s - 1.0) > 0.001) $t[] = 'scale(' . round($s, 3) . ')';
        if ($t) $attr .= ' style="transform:' . implode(' ', $t) . '"';
    }
    return $attr;
};
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e($table['name']) ?> · <?= e($rest['name']) ?> — QR Kart</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?<?= $fontQuery ?>&display=swap" rel="stylesheet">
  <style>
    :root {
      --accent: <?= e($accent) ?>;
      --bg: <?= e($bg) ?>;
      --accent2: <?= e($accent2) ?>;
      --tsize: <?= $tsize ?>;
      --qsize: <?= $qsize ?>;
      --radius: <?= $radius ?>px;
      <?php if ($headFam !== ''): ?>--head-font: <?= $headFam ?>;<?php endif; ?>
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      min-height: 100vh;
      background: #ebe8e3;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 22px;
      padding: <?= $bare ? '0' : '28px 16px' ?>;
      font-family: 'Outfit', system-ui, sans-serif;
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
    }

    .toolbar { display: flex; align-items: center; gap: 10px; }
    .toolbar a, .toolbar button {
      font: 500 14px/1 'Outfit', sans-serif;
      border-radius: 10px;
      padding: 10px 18px;
      cursor: pointer;
      text-decoration: none;
      border: 1px solid #d6d3d1;
      background: #fff;
      color: #44403c;
    }
    .toolbar button.print { background: var(--accent); border-color: var(--accent); color: #fff; }
    .hint { font-size: 12px; color: #78716c; }

    /* --- 10 × 15 cm kart, ortak gövde --- */
    .card {
      width: 10cm;
      height: 15cm;
      background: var(--bg);
      border-radius: 10px;
      box-shadow: 0 24px 55px rgba(28, 25, 23, .22);
      position: relative;
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      overflow: hidden;
      flex-shrink: 0;
      zoom: <?= $pk ?>;   /* baskı boyutu ölçeği (kart oranı korunur) */
    }
    <?php if ($bare): ?>.card { box-shadow: none; zoom: 1; }<?php endif; ?>

    .qr-box { background: #fff; display: inline-block; border-radius: var(--radius); flex-shrink: 0; }
    .qr-box svg { display: block; image-rendering: pixelated; }
    .wifi-line { font-size: .27cm; color: #79716b; letter-spacing: .02em; }
<?php if ($bare): ?>
    /* Tasarımcı önizlemesi — düzenlenebilir öğe göstergesi */
    [data-el] { outline: 1.5px dashed transparent; outline-offset: 3px; cursor: grab; transition: outline-color .12s; }
    [data-el]:hover { outline-color: color-mix(in srgb, var(--accent) 55%, #999); }
    [data-el].dragging { cursor: grabbing; outline-color: var(--accent); outline-style: solid; }
    [data-el].selected { outline: 2px solid var(--accent); outline-offset: 3px; }
<?php endif; ?>

    @page { size: <?= $pageW ?>cm <?= $pageH ?>cm; margin: 0; }
    @media print {
      body { background: #fff; padding: 0; <?= $isA4 ? 'display:flex;align-items:center;justify-content:center;min-height:29.4cm;' : 'display:block;' ?> }
      .toolbar, .hint { display: none !important; }
      .card { box-shadow: none; <?= $isA4 ? '' : 'border-radius: 0;' ?> margin: 0; }
    }

<?php if ($tpl === 'butik'): ?>
    /* ============ BUTİK — fine-dining krem, çift ince çerçeve ============ */
    .card.tpl-butik {
      --frame: color-mix(in srgb, var(--accent) 35%, transparent);
      --ink: <?= e($ink !== '' ? $ink : '#322c24') ?>;
      --muted: color-mix(in srgb, var(--ink) 62%, var(--bg));
      padding: 1.15cm 1cm .95cm;
    }
<?php if ($showFrame): ?>
    .tpl-butik::before {
      content: ""; position: absolute; inset: .4cm;
      border: 1px solid var(--frame); pointer-events: none;
    }
    .tpl-butik::after {
      content: ""; position: absolute; inset: .51cm;
      border: 1px solid var(--frame); pointer-events: none;
    }
<?php endif; ?>
    .b-corner { position: absolute; font-size: .26cm; line-height: 1; color: var(--accent2); z-index: 2; }
    .b-corner.tl { top: .62cm; left: .64cm; }
    .b-corner.tr { top: .62cm; right: .64cm; }
    .b-corner.bl { bottom: .62cm; left: .64cm; }
    .b-corner.br { bottom: .62cm; right: .64cm; }
    .b-mono {
      width: 1.4cm; height: 1.4cm; border-radius: 50%;
      border: 1px solid color-mix(in srgb, var(--accent) 55%, transparent);
      display: flex; align-items: center; justify-content: center;
      font-family: 'Cormorant Garamond', serif; font-weight: 600; font-size: .64cm;
      color: var(--accent); flex-shrink: 0; overflow: hidden;
    }
    .b-mono img { width: 100%; height: 100%; object-fit: cover; border-radius: 50%; padding: .06cm; }
    .b-rest-name {
      font-family: var(--head-font, 'Cormorant Garamond', serif); font-weight: 600; font-size: .5cm;
      letter-spacing: .22em; text-transform: uppercase; color: var(--ink);
      margin-top: .34cm; padding-left: .22em; line-height: 1.2; max-width: 7.6cm;
    }
    .b-tagline { font-family: 'Cormorant Garamond', serif; font-style: italic; font-weight: 500; font-size: .33cm; color: var(--muted); margin-top: .06cm; max-width: 7.4cm; }
    .b-rule { width: 1.7cm; height: 1px; background: color-mix(in srgb, var(--accent) 45%, transparent); margin: .42cm 0 .4cm; flex-shrink: 0; }
    .b-top-text {
      font-family: 'Outfit', sans-serif; font-weight: 600; font-size: 8px;
      letter-spacing: .35em; text-transform: uppercase; color: var(--muted);
      padding-left: .35em; max-width: 8cm;
    }
    .b-table-name {
      font-family: var(--head-font, 'Cormorant Garamond', serif); font-style: italic; font-weight: 600;
      font-size: calc(.96cm * var(--tsize)); color: var(--accent); line-height: 1.05; margin-top: .14cm; max-width: 7.8cm;
    }
    .tpl-butik .qr-box {
      margin-top: auto; margin-bottom: auto; padding: .26cm;
      border: 1px solid color-mix(in srgb, var(--accent) 30%, #ddd6c8);
    }
    .tpl-butik .qr-box svg { width: calc(4.3cm * var(--qsize)); height: calc(4.3cm * var(--qsize)); }
    .b-bottom { margin-top: auto; display: flex; flex-direction: column; gap: .09cm; align-items: center; }
    .b-bottom .b-fleur { font-size: .24cm; color: var(--accent2); line-height: 1; }
    .b-bottom-text { font-family: 'Outfit', sans-serif; font-size: 8.5px; font-weight: 500; color: var(--muted); letter-spacing: .04em; max-width: 7.8cm; }
    .tpl-butik .wifi-line { font-size: .24cm; color: #9a9184; }

<?php elseif ($tpl === 'lokanta'): ?>
    /* ============ LOKANTA — koyu zemin, altın detay ============ */
    .card.tpl-lokanta {
      --gold: var(--accent2);
      --ink: <?= e($ink !== '' ? $ink : 'var(--accent2)') ?>;
      background: color-mix(in srgb, var(--accent) 25%, #14100C);
      padding: .95cm .85cm .6cm;
    }
    .l-emblem {
      width: 1.78cm; height: 1.78cm; border-radius: 50%;
      border: 1px dotted var(--gold); padding: .13cm; flex-shrink: 0;
    }
    .l-emblem-in {
      width: 100%; height: 100%; border-radius: 50%; border: 1px solid var(--gold);
      display: flex; align-items: center; justify-content: center; overflow: hidden;
      font-family: 'Cormorant Garamond', serif; font-weight: 600; font-size: .68cm;
      color: var(--gold); line-height: 1;
    }
    .l-emblem-in img { width: 100%; height: 100%; object-fit: cover; border-radius: 50%; }
    .l-rest-name {
      font-family: var(--head-font, 'Cormorant Garamond', serif); font-weight: 600; font-size: .52cm;
      letter-spacing: .2em; text-transform: uppercase; color: var(--ink);
      margin-top: .34cm; padding-left: .2em; line-height: 1.2; max-width: 8cm;
    }
    .l-top-row { display: flex; align-items: center; gap: .28cm; margin: .42cm 0 .06cm; max-width: 8.2cm; }
<?php if ($showFrame): ?>
    .l-top-row::before, .l-top-row::after { content: ""; width: 1.35cm; height: 1px; background: var(--gold); opacity: .65; flex-shrink: 0; }
<?php endif; ?>
    .l-top-text {
      font-family: 'Outfit', sans-serif; font-weight: 500; font-size: .24cm;
      letter-spacing: .3em; text-transform: uppercase; color: var(--gold); padding-left: .3em;
    }
    .l-table-name {
      font-family: var(--head-font, 'Cormorant Garamond', serif); font-weight: 600; font-size: calc(1.02cm * var(--tsize));
      letter-spacing: .08em; text-transform: uppercase; color: var(--ink);
      line-height: 1.05; margin-top: .1cm; padding-left: .08em; max-width: 8.2cm;
    }
    .tpl-lokanta .qr-box { background: #F7F1E3; padding: .27cm; margin-top: auto; margin-bottom: auto; }
    .tpl-lokanta .qr-box svg { width: calc(3.95cm * var(--qsize)); height: calc(3.95cm * var(--qsize)); }
    .l-bottom { margin-top: auto; display: flex; flex-direction: column; gap: .08cm; align-items: center; width: 100%; }
    .l-bottom-text {
      font-family: 'Cormorant Garamond', serif; font-style: italic; font-weight: 500;
      font-size: .36cm; color: var(--ink); max-width: 8cm;
    }
    .tpl-lokanta .wifi-line { color: color-mix(in srgb, var(--gold) 78%, transparent); font-size: .25cm; }
    .l-foot-lines {
      width: 8.3cm; height: .12cm; margin-top: .26cm; flex-shrink: 0;
      border-top: 1px solid var(--gold); border-bottom: 1px solid var(--gold); opacity: .75;
    }

<?php elseif ($tpl === 'kemer'): ?>
    /* ============ KEMER — beyaz üst, el yazısı + accent kemer ============ */
    .card.tpl-kemer { --ink: <?= e($ink !== '' ? $ink : '#17140f') ?>; background: #fff; justify-content: flex-start; }
    .a-head { padding-top: .55cm; display: flex; flex-direction: column; align-items: center; gap: .1cm; }
    .a-logo-img { width: .95cm; height: .95cm; border-radius: 50%; object-fit: cover; border: 1px solid #d6d0c6; }
    .a-logo-initial {
      width: .95cm; height: .95cm; border-radius: 50%; border: 1.5px solid var(--ink);
      display: flex; align-items: center; justify-content: center;
      font-weight: 800; font-size: .42cm; color: var(--ink); line-height: 1;
    }
    .a-rest-name { font-weight: 700; font-size: .28cm; letter-spacing: .2em; text-transform: uppercase; color: var(--ink); padding-left: .2em; max-width: 8.4cm; }
    .a-script {
      font-family: var(--head-font, 'Caveat', cursive); font-weight: 700; font-size: 1.18cm; line-height: .98;
      color: var(--ink); margin-top: .42cm; max-width: 7.4cm;
    }
    .a-arrow { position: absolute; pointer-events: none; z-index: 3; }
    .a-arrow.left { left: 1.5cm; top: 4.55cm; width: 1.45cm; height: 2.15cm; transform: rotate(8deg); color: var(--ink); }
    .a-arrow.right { right: .7cm; top: 9.72cm; width: 1.2cm; height: 1.75cm; transform: scaleX(-1) rotate(-10deg); color: #fff; }
    .a-arch {
      /* QR / masa adı büyüdükçe kemer de bir miktar büyür — taşma olmaz */
      position: absolute; left: 0; right: 0; bottom: 0;
      height: calc(7.8cm + 2.6cm * (var(--qsize) - 1) + 1cm * (var(--tsize) - 1));
      background: var(--accent); border-radius: 5cm 5cm 0 0; overflow: hidden;
      display: flex; flex-direction: column; align-items: center;
    }
    .a-dots {
      position: absolute; top: 0; left: 0; right: 0; height: 2.4cm;
      background: radial-gradient(circle, rgba(255,255,255,.38) .028cm, transparent .034cm) 0 0 / .34cm .34cm;
      -webkit-mask-image: linear-gradient(to bottom, #000 55%, transparent);
      mask-image: linear-gradient(to bottom, #000 55%, transparent);
    }
    .tpl-kemer .qr-box {
      margin-top: .82cm; padding: .3cm;
      box-shadow: 0 .08cm .42cm rgba(0, 0, 0, .25); position: relative;
    }
    .tpl-kemer .qr-box svg { width: calc(3.85cm * var(--qsize)); height: calc(3.85cm * var(--qsize)); }
    .a-table-name {
      font-family: var(--head-font, 'Outfit', sans-serif);
      font-weight: 800; font-size: calc(.74cm * var(--tsize)); letter-spacing: .04em; text-transform: uppercase;
      color: #fff; line-height: 1.05; margin-top: .42cm; max-width: 8.6cm;
    }
    .a-bottom-text { font-weight: 600; font-size: .3cm; color: rgba(255,255,255,.94); margin-top: .16cm; max-width: 7.4cm; }
    .tpl-kemer .wifi-line { color: rgba(255,255,255,.78); margin-top: .1cm; font-size: .25cm; }

<?php elseif ($tpl === 'modern'): ?>
    /* ============ MODERN — minimal, ferah, kurumsal-şık ============ */
    .card.tpl-modern {
      --ink: <?= e($ink !== '' ? $ink : '#2b2622') ?>;
      --soft: color-mix(in srgb, var(--ink) 52%, var(--bg));
      background: var(--bg); padding: 1.35cm 1cm 1.05cm;
    }
<?php if ($showFrame): ?>
    .tpl-modern::before { content: ""; position: absolute; top: 0; left: 0; right: 0; height: .32cm; background: var(--accent); }
    .tpl-modern::after { content: ""; position: absolute; bottom: 0; left: 0; right: 0; height: .1cm; background: color-mix(in srgb, var(--accent) 30%, transparent); }
<?php endif; ?>
    .m-logo {
      width: 1.4cm; height: 1.4cm; border-radius: 50%; flex-shrink: 0; overflow: hidden;
      display: flex; align-items: center; justify-content: center;
      border: 1px solid color-mix(in srgb, var(--accent) 45%, transparent);
      font-family: 'Outfit', sans-serif; font-weight: 800; font-size: .58cm; color: var(--accent);
    }
    .m-logo img { width: 100%; height: 100%; object-fit: cover; border-radius: 50%; padding: .05cm; }
    .m-name {
      font-family: var(--head-font, 'Outfit', sans-serif); font-weight: 700; font-size: .5cm;
      letter-spacing: .2em; text-transform: uppercase; color: var(--ink); margin-top: .42cm; line-height: 1.2; max-width: 8cm;
    }
    .m-tagline { font-size: .3cm; color: var(--soft); margin-top: .08cm; letter-spacing: .02em; max-width: 7.6cm; }
    .m-line { width: 1.4cm; height: 2px; background: var(--accent); border-radius: 2px; margin: .4cm 0 .05cm; flex-shrink: 0; }
    .m-top { font-family: 'Outfit', sans-serif; font-weight: 600; font-size: 8px; letter-spacing: .42em; text-transform: uppercase; color: var(--soft); margin-top: .4cm; padding-left: .42em; max-width: 8cm; }
    .m-table {
      font-family: var(--head-font, 'Outfit', sans-serif); font-weight: 800; font-size: calc(.9cm * var(--tsize));
      letter-spacing: .01em; color: var(--accent); line-height: 1.02; margin-top: .12cm; max-width: 8cm;
    }
    .tpl-modern .qr-box {
      margin-top: auto; margin-bottom: auto; padding: .3cm;
      border: 1px solid color-mix(in srgb, var(--ink) 14%, transparent);
    }
    .tpl-modern .qr-box svg { width: calc(4.25cm * var(--qsize)); height: calc(4.25cm * var(--qsize)); }
    .m-bottom { margin-top: auto; display: flex; flex-direction: column; align-items: center; gap: .08cm; }
    .m-bottom-text { font-family: 'Outfit', sans-serif; font-size: 9px; font-weight: 500; color: var(--soft); letter-spacing: .04em; max-width: 8cm; }
    .tpl-modern .wifi-line { font-size: .24cm; color: var(--soft); margin-top: .05cm; }

<?php elseif ($tpl === 'kurumsal'): ?>
    /* ============ KURUMSAL — üstte renkli bant, temiz gövde ============ */
    .card.tpl-kurumsal { --ink: <?= e($ink !== '' ? $ink : '#23201d') ?>; background: #fff; justify-content: flex-start; }
    .k-band {
      position: relative; width: 100%; background: var(--accent);
      padding: .92cm .6cm .78cm; display: flex; flex-direction: column; align-items: center; gap: .16cm; flex-shrink: 0;
    }
    .k-logo {
      width: 1.25cm; height: 1.25cm; border-radius: 50%; overflow: hidden;
      display: flex; align-items: center; justify-content: center;
      background: rgba(255,255,255,.14); border: 1.5px solid rgba(255,255,255,.75);
      color: #fff; font-family: 'Outfit', sans-serif; font-weight: 800; font-size: .55cm;
    }
    .k-logo img { width: 100%; height: 100%; object-fit: cover; border-radius: 50%; }
    .k-name {
      font-family: var(--head-font, 'Outfit', sans-serif); font-weight: 700; font-size: .46cm;
      letter-spacing: .17em; text-transform: uppercase; color: #fff; margin-top: .04cm; line-height: 1.2; max-width: 8.2cm;
    }
    .k-top { font-family: 'Outfit', sans-serif; font-size: 8px; font-weight: 600; letter-spacing: .36em; text-transform: uppercase; color: rgba(255,255,255,.85); padding-left: .36em; }
    .k-body { flex: 1; width: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .34cm; padding: .7cm .6cm; }
    .tpl-kurumsal .qr-box {
      padding: .3cm; border: 1px solid color-mix(in srgb, var(--ink) 12%, transparent);
      box-shadow: 0 .1cm .42cm rgba(0,0,0,.08);
    }
    .tpl-kurumsal .qr-box svg { width: calc(4cm * var(--qsize)); height: calc(4cm * var(--qsize)); }
    .k-table {
      font-family: var(--head-font, 'Outfit', sans-serif); font-weight: 800; font-size: calc(.74cm * var(--tsize));
      letter-spacing: .03em; text-transform: uppercase; color: var(--accent); line-height: 1.02; max-width: 8.4cm;
    }
    .k-bottom-text { font-family: 'Outfit', sans-serif; font-size: 9px; font-weight: 500; color: color-mix(in srgb, var(--ink) 55%, #fff); letter-spacing: .03em; max-width: 8cm; text-align: center; }
    .tpl-kurumsal .wifi-line { font-size: .24cm; color: color-mix(in srgb, var(--ink) 55%, #fff); }
<?php if ($showFrame): ?>
    .k-strip { position: absolute; bottom: 0; left: 0; right: 0; height: .22cm; background: var(--accent); }
<?php endif; ?>

<?php else: ?>
    /* ============ EDİTORYAL — dev tipografi, cesur yerleşim ============ */
    .card.tpl-editoryal {
      --ink: <?= e($ink !== '' ? $ink : '#1e1b16') ?>; --pop: var(--accent2); --paper: #FAF4E8;
      background: var(--accent); align-items: stretch; text-align: left;
    }
    .e-vert {
      position: absolute; left: 1.95cm; bottom: -.55cm; /* left = satır kutusu yüksekliği (.74×3.1cm) − .35cm kırpma */
      transform: rotate(-90deg) scaleX(1.92); transform-origin: left bottom;
      font-family: 'Anton', sans-serif; font-size: 3.1cm; line-height: .74;
      letter-spacing: .05em; color: var(--ink); white-space: nowrap; pointer-events: none;
    }
    .e-col {
      position: relative; margin-left: 2.62cm; flex: 1; min-width: 0;
      padding: .68cm .55cm .5cm .05cm;
      display: flex; flex-direction: column; align-items: flex-start;
    }
    .e-masa {
      position: absolute; top: .62cm; right: .55cm;
      background: var(--ink); color: #fff; font-weight: 800; font-size: calc(.32cm * var(--tsize));
      font-family: var(--head-font, 'Outfit', sans-serif); border-radius: calc(var(--radius) / 2);
      letter-spacing: .1em; text-transform: uppercase; padding: .14cm .24cm; line-height: 1;
    }
    .e-dots { color: var(--pop); font-weight: 800; font-size: .42cm; line-height: .6; letter-spacing: .1em; }
    .e-head-wrap { display: flex; align-items: flex-start; gap: .18cm; margin-top: .5cm; }
    .e-head {
      font-family: var(--head-font, 'Outfit', sans-serif);
      font-weight: 800; font-size: .8cm; line-height: 1.08; text-transform: uppercase;
      color: var(--paper); white-space: pre-line; max-width: 5.3cm; overflow-wrap: break-word;
    }
    .e-star { color: var(--pop); font-size: .56cm; line-height: 1; margin-top: .06cm; }
    .tpl-editoryal .qr-box { margin-top: .5cm; margin-bottom: 0; padding: .28cm; }
    .tpl-editoryal .qr-box svg { width: calc(3.9cm * var(--qsize)); height: calc(3.9cm * var(--qsize)); }
    .e-zig { position: absolute; right: .58cm; top: 7cm; width: 1.15cm; height: 1.5cm; color: var(--ink); }
    .e-bottom-box {
      background: var(--ink); color: #fff; font-weight: 600; font-size: .31cm; line-height: 1.45;
      border-radius: calc(var(--radius) / 2);
      padding: .2cm .28cm; margin-top: .4cm; max-width: 6.6cm;
    }
    .e-tris { color: var(--pop); font-size: .36cm; letter-spacing: .16em; margin-top: .32cm; }
    .e-brand { margin-top: auto; display: flex; align-items: center; gap: .2cm; padding-bottom: .3cm; max-width: 6.8cm; }
    .e-brand img { width: .82cm; height: .82cm; border-radius: 50%; object-fit: cover; border: 1.5px solid var(--ink); flex-shrink: 0; }
    .e-brand-name { font-weight: 800; font-size: .34cm; letter-spacing: .06em; text-transform: uppercase; color: var(--ink); line-height: 1.2; }
    .tpl-editoryal .wifi-line { color: var(--ink); opacity: .8; font-size: .25cm; }
    .e-strip { position: absolute; left: 0; right: 0; bottom: 0; height: .22cm; background: var(--ink); }
<?php endif; ?>
  </style>
</head>
<body>
<?php if (!$bare): ?>
  <div class="toolbar">
    <a href="/panel/masalar">‹ Masalar</a>
    <select id="boyutSel" onchange="location.href='?boyut='+this.value" title="Baskı boyutu" style="font:500 14px/1 'Outfit',sans-serif;border:1px solid #d6d3d1;background:#fff;color:#44403c;border-radius:10px;padding:10px 14px;cursor:pointer">
      <?php foreach ($boyutList as $bk => $bl): ?><option value="<?= $bk ?>" <?= $boyut === $bk ? 'selected' : '' ?>><?= e($bl) ?></option><?php endforeach; ?>
    </select>
    <button type="button" class="print" onclick="window.print()"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg> PDF / Yazdır</button>
    <span class="hint"><?= $isA4 ? 'A4 sayfaya ortalanır (kes-kullan)' : e($boyutList[$boyut] ?? '') . ' — kenar boşluksuz' ?> · PDF için hedefi "PDF olarak kaydet" seçin</span>
  </div>
<?php endif; ?>

<?php if ($tpl === 'butik'): ?>
  <div class="card tpl-butik">
    <?php if ($showOrn): ?>
    <span class="b-corner tl">✦</span><span class="b-corner tr">✦</span>
    <span class="b-corner bl">✦</span><span class="b-corner br">✦</span>
    <?php endif; ?>

    <?php if ($showLogo): ?>
    <div class="b-mono"<?= $elAttr('logo') ?>><?php if ($rest['logo']): ?><img src="<?= e($rest['logo']) ?>" alt="<?= e($rest['name']) ?>"><?php else: ?><?= e($initial) ?><?php endif; ?></div>
    <?php endif; ?>

    <?php if ($showName): ?>
    <div<?= $elAttr('name', 'title_text') ?>>
      <div class="b-rest-name"><?= e($title) ?></div>
      <?php if (trim((string)$rest['tagline']) !== ''): ?><div class="b-tagline"><?= e($rest['tagline']) ?></div><?php endif; ?>
    </div>
    <?php endif; ?>

    <div class="b-rule"></div>

    <?php if ($textTop !== ''): ?><div class="b-top-text"<?= $elAttr('top', 'text_top') ?>><?= e($textTop) ?></div><?php endif; ?>
    <div class="b-table-name"<?= $elAttr('table') ?>><?= e($table['name']) ?></div>

    <div class="qr-box"<?= $elAttr('qr') ?>><?= $qr /* inline vektörel SVG */ ?></div>

    <div class="b-bottom"<?= $elAttr('bottom', 'text_bottom') ?>>
      <?php if ($showOrn): ?><span class="b-fleur">✦</span><?php endif; ?>
      <?php if ($textBottom !== ''): ?><div class="b-bottom-text"><?= e($textBottom) ?></div><?php endif; ?>
      <?php if ($showWifi): ?><div class="wifi-line">WiFi: <?= e($wifi) ?></div><?php endif; ?>
    </div>
  </div>

<?php elseif ($tpl === 'lokanta'): ?>
  <div class="card tpl-lokanta">
    <?php if ($showLogo): ?>
    <div class="l-emblem"<?= $elAttr('logo') ?>><div class="l-emblem-in"><?php if ($rest['logo']): ?><img src="<?= e($rest['logo']) ?>" alt="<?= e($rest['name']) ?>"><?php else: ?><?= e($initial) ?><?php endif; ?></div></div>
    <?php endif; ?>

    <?php if ($showName): ?><div class="l-rest-name"<?= $elAttr('name', 'title_text') ?>><?= e($title) ?></div><?php endif; ?>

    <?php if ($textTop !== ''): ?>
    <div class="l-top-row"<?= $elAttr('top', 'text_top') ?>><span class="l-top-text"><?= e($textTop) ?></span></div>
    <?php endif; ?>
    <div class="l-table-name"<?= $elAttr('table') ?>><?= e($tableUp) ?></div>

    <div class="qr-box"<?= $elAttr('qr') ?>><?= $qr /* inline vektörel SVG */ ?></div>

    <div class="l-bottom"<?= $elAttr('bottom', 'text_bottom') ?>>
      <?php if ($textBottom !== ''): ?><div class="l-bottom-text"><?= e($textBottom) ?></div><?php endif; ?>
      <?php if ($showWifi): ?><div class="wifi-line">WiFi: <?= e($wifi) ?></div><?php endif; ?>
      <?php if ($showFrame): ?><div class="l-foot-lines"></div><?php endif; ?>
    </div>
  </div>

<?php elseif ($tpl === 'kemer'): ?>
  <div class="card tpl-kemer">
    <div class="a-head"<?= $elAttr('head') ?>>
      <?php if ($showLogo): ?>
        <?php if ($rest['logo']): ?>
        <img class="a-logo-img" src="<?= e($rest['logo']) ?>" alt="<?= e($rest['name']) ?>">
        <?php else: ?>
        <div class="a-logo-initial"><?= e($initial) ?></div>
        <?php endif; ?>
      <?php endif; ?>
      <?php if ($showName): ?><div class="a-rest-name"><?= e($title) ?></div><?php endif; ?>
    </div>

    <div class="a-script"<?= $elAttr('top', 'text_top') ?>><?php if ($textTop !== ''): ?><?= e($textTop) ?><?php else: ?>Menü için<br>kodu okutun!<?php endif; ?></div>

    <?php if ($showOrn): ?>
    <svg class="a-arrow left" viewBox="0 0 60 90" fill="none" aria-hidden="true">
      <path d="M52 6 C16 14 8 44 26 70" stroke="currentColor" stroke-width="5" stroke-linecap="round"/>
      <path d="M13 60 L27 72 L33 54" stroke="currentColor" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    <svg class="a-arrow right" viewBox="0 0 60 90" fill="none" aria-hidden="true">
      <path d="M52 6 C16 14 8 44 26 70" stroke="currentColor" stroke-width="5" stroke-linecap="round"/>
      <path d="M13 60 L27 72 L33 54" stroke="currentColor" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    <?php endif; ?>

    <div class="a-arch">
      <?php if ($showOrn): ?><div class="a-dots"></div><?php endif; ?>
      <div class="qr-box"<?= $elAttr('qr') ?>><?= $qr /* inline vektörel SVG */ ?></div>
      <div class="a-table-name"<?= $elAttr('table') ?>><?= e($tableUp) ?></div>
      <?php if ($textBottom !== ''): ?><div class="a-bottom-text"<?= $elAttr('bottom', 'text_bottom') ?>><?= e($textBottom) ?></div><?php endif; ?>
      <?php if ($showWifi): ?><div class="wifi-line">WiFi: <?= e($wifi) ?></div><?php endif; ?>
    </div>
  </div>

<?php elseif ($tpl === 'modern'): ?>
  <div class="card tpl-modern">
    <?php if ($showLogo): ?>
    <div class="m-logo"<?= $elAttr('logo') ?>><?php if ($rest['logo']): ?><img src="<?= e($rest['logo']) ?>" alt="<?= e($rest['name']) ?>"><?php else: ?><?= e($initial) ?><?php endif; ?></div>
    <?php endif; ?>

    <?php if ($showName): ?>
    <div<?= $elAttr('name', 'title_text') ?>>
      <div class="m-name"><?= e($title) ?></div>
      <?php if (trim((string)$rest['tagline']) !== ''): ?><div class="m-tagline"><?= e($rest['tagline']) ?></div><?php endif; ?>
    </div>
    <?php endif; ?>

    <?php if ($showOrn): ?><div class="m-line"></div><?php endif; ?>

    <?php if ($textTop !== ''): ?><div class="m-top"<?= $elAttr('top', 'text_top') ?>><?= e($textTop) ?></div><?php endif; ?>
    <div class="m-table"<?= $elAttr('table') ?>><?= e($table['name']) ?></div>

    <div class="qr-box"<?= $elAttr('qr') ?>><?= $qr /* inline vektörel SVG */ ?></div>

    <div class="m-bottom"<?= $elAttr('bottom', 'text_bottom') ?>>
      <?php if ($textBottom !== ''): ?><div class="m-bottom-text"><?= e($textBottom) ?></div><?php endif; ?>
      <?php if ($showWifi): ?><div class="wifi-line">WiFi: <?= e($wifi) ?></div><?php endif; ?>
    </div>
  </div>

<?php elseif ($tpl === 'kurumsal'): ?>
  <div class="card tpl-kurumsal">
    <div class="k-band"<?= $elAttr('head', 'title_text') ?>>
      <?php if ($showLogo): ?>
      <div class="k-logo"><?php if ($rest['logo']): ?><img src="<?= e($rest['logo']) ?>" alt="<?= e($rest['name']) ?>"><?php else: ?><?= e($initial) ?><?php endif; ?></div>
      <?php endif; ?>
      <?php if ($showName): ?><div class="k-name"><?= e($title) ?></div><?php endif; ?>
      <?php if ($textTop !== ''): ?><div class="k-top"><?= e($textTop) ?></div><?php endif; ?>
    </div>
    <div class="k-body">
      <div class="qr-box"<?= $elAttr('qr') ?>><?= $qr /* inline vektörel SVG */ ?></div>
      <div class="k-table"<?= $elAttr('table') ?>><?= e($tableUp) ?></div>
      <?php if ($textBottom !== ''): ?><div class="k-bottom-text"<?= $elAttr('bottom', 'text_bottom') ?>><?= e($textBottom) ?></div><?php endif; ?>
      <?php if ($showWifi): ?><div class="wifi-line">WiFi: <?= e($wifi) ?></div><?php endif; ?>
    </div>
    <?php if ($showFrame): ?><div class="k-strip"></div><?php endif; ?>
  </div>

<?php else: ?>
  <div class="card tpl-editoryal">
    <div class="e-vert">MENÜ</div>
    <div class="e-col">
      <div class="e-masa"<?= $elAttr('table') ?>><?= e($tableUp) ?></div>
      <?php if ($showOrn): ?><div class="e-dots">•••</div><?php endif; ?>
      <div class="e-head-wrap"<?= $elAttr('top', 'text_top') ?>>
        <div class="e-head"><?php if ($textTop !== ''): ?><?= e($textTop) ?><?php else: ?>TARAYIN
MENÜYÜ
KEŞFEDİN<?php endif; ?></div>
        <?php if ($showOrn): ?><span class="e-star">✳</span><?php endif; ?>
      </div>

      <div class="qr-box"<?= $elAttr('qr') ?>><?= $qr /* inline vektörel SVG */ ?></div>
      <?php if ($showOrn): ?>
      <svg class="e-zig" viewBox="0 0 46 60" fill="none" aria-hidden="true">
        <path d="M2 22 h10 v-10 h10 v-10 h10" stroke="currentColor" stroke-width="3"/>
        <path d="M12 58 h10 v-10 h10 v-10 h10" stroke="currentColor" stroke-width="3"/>
      </svg>
      <?php endif; ?>

      <?php if ($textBottom !== ''): ?><div class="e-bottom-box"<?= $elAttr('bottom', 'text_bottom') ?>><?= e($textBottom) ?></div><?php endif; ?>
      <?php if ($showOrn): ?><div class="e-tris">✳ ✳ ✳</div><?php endif; ?>

      <div class="e-brand"<?= $elAttr('brand', 'title_text') ?>>
        <?php if ($showLogo && $rest['logo']): ?><img src="<?= e($rest['logo']) ?>" alt="<?= e($rest['name']) ?>"><?php endif; ?>
        <?php if ($showName): ?><div class="e-brand-name"><?= e($title) ?></div><?php endif; ?>
      </div>
      <?php if ($showWifi): ?><div class="wifi-line" style="padding-bottom:.32cm">WiFi: <?= e($wifi) ?></div><?php endif; ?>
    </div>
    <?php if ($showFrame): ?><div class="e-strip"></div><?php endif; ?>
  </div>
<?php endif; ?>
</body>
</html>
