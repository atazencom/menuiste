<?php
/** @var array $rest  Restoran satırı */
/** @var array $cs    Kayıtlı kart ayarları */
/** @var bool  $saved Kaydedildi bildirimi */
$pageTitle = 'Kart Tasarımı';
$pageSub = 'Restoran';
require VIEW_DIR . '/panel/_head.php';

$templates = [
    'modern'    => ['Modern', 'Minimal, ferah, kurumsal'],
    'kurumsal'  => ['Kurumsal', 'Üstte renkli bant, temiz'],
    'butik'     => ['Butik', 'Krem, ince çift çerçeve'],
    'lokanta'   => ['Lokanta', 'Koyu zemin, altın detay'],
    'kemer'     => ['Kemer', 'El yazısı, renkli kemer'],
    'editoryal' => ['Editoryal', 'Dev tipografi, cesur'],
];
$hasWifi = trim((string)$rest['wifi']) !== '';
$headFonts = card_head_fonts();

// Hazır renk paletleri — accent / accent2 / bg / ink birlikte uygulanır
$palettes = [
    ['Terracotta', '#c2410c', '#C9A227', '#FBF7EF', '#322c24'],
    ['Zümrüt',     '#0f766e', '#d4af37', '#f2f6f4', '#16302b'],
    ['Bordo',      '#7f1d1d', '#c8a15a', '#f8f1ec', '#2a1c19'],
    ['Lacivert',   '#1e3a8a', '#b08d57', '#f1f4f9', '#16233b'],
    ['Antrasit',   '#292524', '#C9A227', '#f5f4f2', '#1c1917'],
    ['Zeytin',     '#4d7c0f', '#caa63d', '#f6f6ec', '#23281a'],
    ['Gül',        '#be185d', '#d6a756', '#fdf2f6', '#3a1420'],
    ['Okyanus',    '#0369a1', '#c9b06a', '#eef6fb', '#102530'],
    ['Mor',        '#6d28d9', '#c0a44e', '#f5f2fb', '#241a38'],
    ['Kömür-Altın','#1c1917', '#d4af37', '#faf8f2', '#1c1917'],
];

// Tüm font paketini yükle (önizleme swatch'ları + kart aynı fontları kullanır)
$fontLinkSpecs = [];
foreach ($headFonts as $fp) { if ($fp[3] !== '') $fontLinkSpecs[$fp[3]] = true; }
$fontHref = 'https://fonts.googleapis.com/css2?family=' . implode('&family=', array_keys($fontLinkSpecs)) . '&display=swap';
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="<?= e($fontHref) ?>" rel="stylesheet">
<style>
  .tpl-pick { border: 2px solid rgba(120,113,108,.18); border-radius: 14px; cursor: pointer; transition: border-color .15s, box-shadow .15s; display: block; }
  .tpl-pick input { position: absolute; opacity: 0; pointer-events: none; }
  .tpl-pick:has(input:checked) { border-color: var(--primary, #c2410c); box-shadow: 0 0 0 3px rgba(194,65,12,.12); }
  .tpl-mini { height: 96px; border-radius: 9px; position: relative; overflow: hidden; background: #fffdf8; border: 1px solid rgba(120,113,108,.12); }
  .tpl-mini * { position: absolute; }
  .mini-butik { background: #FBF7EF !important; }
  .mini-butik .fr { inset: 6px; border: 1px solid rgba(194,65,12,.4); }
  .mini-butik .fr2 { inset: 9px; border: 1px solid rgba(194,65,12,.4); }
  .mini-butik .dot { top: 15px; left: 50%; transform: translateX(-50%); width: 13px; height: 13px; border-radius: 50%; border: 1px solid rgba(194,65,12,.6); }
  .mini-butik .tx { top: 34px; left: 50%; transform: translateX(-50%); width: 30px; height: 4px; border-radius: 2px; background: #c2410c; opacity: .85; }
  .mini-butik .qr { top: 44px; left: 50%; transform: translateX(-50%); width: 24px; height: 24px; background: repeating-conic-gradient(#292524 0 25%, #fff 0 50%) 0 0/8px 8px; border: 2px solid #fff; outline: 1px solid rgba(194,65,12,.3); }
  .mini-lokanta { background: #221a10 !important; }
  .mini-lokanta .rg { top: 10px; left: 50%; transform: translateX(-50%); width: 15px; height: 15px; border-radius: 50%; border: 1px dotted #C9A227; }
  .mini-lokanta .nm { top: 31px; left: 50%; transform: translateX(-50%); width: 34px; height: 4px; border-radius: 2px; background: #C9A227; }
  .mini-lokanta .qr { top: 42px; left: 50%; transform: translateX(-50%); width: 24px; height: 24px; border-radius: 3px; background: repeating-conic-gradient(#292524 0 25%, #F7F1E3 0 50%) 0 0/8px 8px; border: 2px solid #F7F1E3; }
  .mini-lokanta .ln { bottom: 8px; left: 50%; transform: translateX(-50%); width: 44px; height: 3px; border-top: 1px solid #C9A227; border-bottom: 1px solid #C9A227; }
  .mini-kemer { background: #fff !important; }
  .mini-kemer .hw { top: 10px; left: 50%; transform: translateX(-50%) rotate(-3deg); width: 36px; height: 5px; border-radius: 3px; background: #292524; }
  .mini-kemer .hw2 { top: 19px; left: 50%; transform: translateX(-50%) rotate(-3deg); width: 24px; height: 4px; border-radius: 2px; background: #57534d; }
  .mini-kemer .arch { bottom: 0; left: 0; right: 0; height: 55%; background: #c2410c; border-radius: 50px 50px 0 0; }
  .mini-kemer .qr { top: 48px; left: 50%; transform: translateX(-50%); width: 24px; height: 24px; border-radius: 4px; background: repeating-conic-gradient(#292524 0 25%, #fff 0 50%) 0 0/8px 8px; border: 3px solid #fff; box-shadow: 0 1px 4px rgba(0,0,0,.25); }
  .mini-kemer .nm { bottom: 8px; left: 50%; transform: translateX(-50%); width: 28px; height: 4px; border-radius: 2px; background: rgba(255,255,255,.95); }
  .mini-editoryal { background: #E3A712 !important; }
  .mini-editoryal .vt { top: -4px; bottom: -4px; left: -3px; width: 16px; background: repeating-linear-gradient(180deg, #1e1b16 0 14px, transparent 14px 18px); }
  .mini-editoryal .h1 { top: 12px; left: 24px; width: 34px; height: 6px; background: #FAF4E8; }
  .mini-editoryal .h2 { top: 21px; left: 24px; width: 26px; height: 6px; background: #FAF4E8; }
  .mini-editoryal .st { top: 11px; right: 8px; width: 7px; height: 7px; background: #D8401F; border-radius: 50%; }
  .mini-editoryal .qr { top: 40px; left: 24px; width: 22px; height: 22px; background: repeating-conic-gradient(#292524 0 25%, #fff 0 50%) 0 0/7px 7px; border: 2px solid #fff; }
  .mini-editoryal .bx { top: 68px; left: 24px; width: 30px; height: 7px; background: #1e1b16; }
  .mini-editoryal .strip { bottom: 0; left: 0; right: 0; height: 3px; background: #1e1b16; }
  .mini-modern { background: #fff !important; }
  .mini-modern .bar { top: 0; left: 0; right: 0; height: 6px; background: #c2410c; }
  .mini-modern .dot { top: 15px; left: 50%; transform: translateX(-50%); width: 12px; height: 12px; border-radius: 50%; border: 1px solid rgba(194,65,12,.6); }
  .mini-modern .nm { top: 32px; left: 50%; transform: translateX(-50%); width: 30px; height: 4px; border-radius: 2px; background: #57534d; }
  .mini-modern .qr { top: 44px; left: 50%; transform: translateX(-50%); width: 26px; height: 26px; background: repeating-conic-gradient(#292524 0 25%, #fff 0 50%) 0 0/8px 8px; border: 2px solid #fff; outline: 1px solid rgba(0,0,0,.12); }
  .mini-modern .tb { bottom: 10px; left: 50%; transform: translateX(-50%); width: 22px; height: 4px; border-radius: 2px; background: #c2410c; }
  .mini-kurumsal { background: #fff !important; }
  .mini-kurumsal .band { top: 0; left: 0; right: 0; height: 38%; background: #c2410c; }
  .mini-kurumsal .lg { top: 9px; left: 50%; transform: translateX(-50%); width: 12px; height: 12px; border-radius: 50%; border: 1.5px solid rgba(255,255,255,.85); }
  .mini-kurumsal .nm { top: 25px; left: 50%; transform: translateX(-50%); width: 26px; height: 4px; border-radius: 2px; background: rgba(255,255,255,.95); }
  .mini-kurumsal .qr { top: 47px; left: 50%; transform: translateX(-50%); width: 24px; height: 24px; background: repeating-conic-gradient(#292524 0 25%, #fff 0 50%) 0 0/8px 8px; border: 2px solid #fff; box-shadow: 0 1px 3px rgba(0,0,0,.2); }
  .mini-kurumsal .tb { bottom: 11px; left: 50%; transform: translateX(-50%); width: 22px; height: 4px; border-radius: 2px; background: #c2410c; }
  .mini-kurumsal .strip { bottom: 0; left: 0; right: 0; height: 3px; background: #c2410c; }

  /* Büyük etkileşimli önizleme */
  .prev-wrap { width: 100%; display: flex; justify-content: center; }
  .prev-box { overflow: hidden; border-radius: 12px; flex-shrink: 0; box-shadow: 0 18px 45px rgba(28,25,23,.18); }
  .prev-box iframe { width: 390px; height: 585px; border: 0; transform-origin: top left; background: #ebe8e3; }
  /* Mobilde önizlemeyi en üste al (prebuilt CSS'te Tailwind order yok) */
  @media (max-width: 1023px) { #prev-col { order: -1; margin-bottom: 4px; } }
  .color-swatch { width: 100%; height: 40px; padding: 3px; border: 1px solid rgba(194,65,12,.16); border-radius: 12px; background: transparent; cursor: pointer; }
  .color-swatch:disabled { opacity: .35; cursor: not-allowed; }

  /* Renk paleti */
  .pal-grid { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 8px; }
  @media (max-width: 640px) { .pal-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
  .pal { border: 1px solid rgba(120,113,108,.2); border-radius: 11px; cursor: pointer; padding: 5px; background: none; text-align: center; transition: border-color .15s, transform .1s; }
  .pal:hover { border-color: var(--primary, #c2410c); transform: translateY(-1px); }
  .pal .sw { display: flex; height: 26px; border-radius: 7px; overflow: hidden; }
  .pal .sw i { flex: 1; }
  .pal .nm { display: block; margin-top: 4px; font-size: 10px; font-weight: 700; color: #57534d; }
  html.dark .pal .nm { color: #cbc7c1; }

  /* Tipografi */
  .font-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 8px; }
  @media (max-width: 560px) { .font-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
  .font-pick { position: relative; border: 2px solid rgba(120,113,108,.18); border-radius: 12px; cursor: pointer; text-align: center; padding: 9px 4px 7px; display: block; transition: border-color .15s, box-shadow .15s; }
  .font-pick input { position: absolute; opacity: 0; pointer-events: none; }
  .font-pick:has(input:checked) { border-color: var(--primary, #c2410c); box-shadow: 0 0 0 3px rgba(194,65,12,.12); }
  .font-pick .ag { display: block; font-size: 24px; line-height: 1.1; color: inherit; }

  .seg { display: inline-flex; border: 1px solid rgba(120,113,108,.25); border-radius: 10px; overflow: hidden; }
  .seg label { position: relative; cursor: pointer; }
  .seg label + label { border-left: 1px solid rgba(120,113,108,.25); }
  .seg input { position: absolute; opacity: 0; pointer-events: none; }
  .seg span { display: block; padding: 7px 18px; font-size: 12px; font-weight: 700; }
  .seg label:has(input:checked) span { background: var(--primary, #c2410c); color: #fff; }
</style>

<!-- Başlık -->
<div class="flex items-end justify-between gap-4 flex-wrap mb-5">
  <div>
    <h1 class="text-2xl font-bold text-app-dark dark:text-white">Kart Tasarımı</h1>
    <p class="text-secondary dark:text-darkSecondary text-sm">Şablonu seçin, renk paletini uygulayın ve <b>öğeleri önizlemede sürükleyerek</b> yerlerini değiştirin.</p>
  </div>
  <a href="/panel/masalar" class="btn-ghost h-10 px-4 inline-flex items-center gap-1.5 rounded-xl text-sm font-semibold">
    <i data-lucide="armchair" class="w-4 h-4 text-primary"></i> Masalar
  </a>
</div>

<?php if ($saved): ?>
<div class="mb-5 px-4 py-3 rounded-xl bg-success/10 text-success text-sm flex items-center gap-2"><i data-lucide="check-circle" class="w-4 h-4 flex-shrink-0"></i> Kart tasarımınız kaydedildi. Tüm masa kartlarına uygulanacak.</div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-5 gap-6 items-start">

  <!-- SOL: Form -->
  <form id="card-form" method="post" action="/panel/kart-tasarim" class="lg:col-span-3 order-2 lg:order-1 flex flex-col gap-4 min-w-0"><?= csrf_field() ?>
    <input type="hidden" name="pos" id="cd-pos" value='<?= e(json_encode((object)($cs['pos'] ?? []), JSON_UNESCAPED_UNICODE)) ?>'>

    <!-- Şablon -->
    <div class="glass-card rounded-app p-4 sm:p-5">
      <h2 class="font-bold text-app-dark dark:text-white mb-1 flex items-center gap-2"><i data-lucide="layout-template" class="w-4 h-4 text-primary"></i> Şablon</h2>
      <p class="text-xs text-secondary dark:text-darkSecondary mb-4">Kartınızın genel yerleşimini belirler. Sürükleyerek üzerinde ince ayar yapabilirsiniz.</p>
      <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
        <?php foreach ($templates as $key => [$ad, $tanim]): ?>
        <label class="tpl-pick relative p-2">
          <input type="radio" name="template" value="<?= $key ?>" <?= $cs['template'] === $key ? 'checked' : '' ?>>
          <span class="tpl-mini mini-<?= $key ?> block">
            <?php if ($key === 'modern'): ?><i class="bar"></i><i class="dot"></i><i class="nm"></i><i class="qr"></i><i class="tb"></i>
            <?php elseif ($key === 'kurumsal'): ?><i class="band"></i><i class="lg"></i><i class="nm"></i><i class="qr"></i><i class="tb"></i><i class="strip"></i>
            <?php elseif ($key === 'butik'): ?><i class="fr"></i><i class="fr2"></i><i class="dot"></i><i class="tx"></i><i class="qr"></i>
            <?php elseif ($key === 'lokanta'): ?><i class="rg"></i><i class="nm"></i><i class="qr"></i><i class="ln"></i>
            <?php elseif ($key === 'kemer'): ?><i class="hw"></i><i class="hw2"></i><i class="arch"></i><i class="qr"></i><i class="nm"></i>
            <?php else: ?><i class="vt"></i><i class="h1"></i><i class="h2"></i><i class="st"></i><i class="qr"></i><i class="bx"></i><i class="strip"></i><?php endif; ?>
          </span>
          <span class="block mt-2 px-1">
            <span class="block text-sm font-bold text-app-dark dark:text-white"><?= e($ad) ?></span>
            <span class="block text-[11px] text-secondary dark:text-darkSecondary"><?= e($tanim) ?></span>
          </span>
        </label>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Renk paleti + renkler -->
    <div class="glass-card rounded-app p-4 sm:p-5">
      <h2 class="font-bold text-app-dark dark:text-white mb-1 flex items-center gap-2"><i data-lucide="palette" class="w-4 h-4 text-primary"></i> Renkler</h2>
      <p class="text-xs text-secondary dark:text-darkSecondary mb-3">Hazır bir palet seçin ya da renkleri tek tek ayarlayın.</p>
      <div class="pal-grid mb-5">
        <?php foreach ($palettes as [$pn, $pa, $pa2, $pbg, $pink]): ?>
        <button type="button" class="pal" data-accent="<?= e($pa) ?>" data-accent2="<?= e($pa2) ?>" data-bg="<?= e($pbg) ?>" data-ink="<?= e($pink) ?>" title="<?= e($pn) ?>">
          <span class="sw"><i style="background:<?= e($pa) ?>"></i><i style="background:<?= e($pa2) ?>"></i><i style="background:<?= e($pbg) ?>"></i><i style="background:<?= e($pink) ?>"></i></span>
          <span class="nm"><?= e($pn) ?></span>
        </button>
        <?php endforeach; ?>
      </div>
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div>
          <label for="cd-accent" class="zlbl">Vurgu</label>
          <input id="cd-accent" type="color" name="accent" value="<?= e($cs['accent']) ?>" class="color-swatch" title="Vurgu rengi">
        </div>
        <div>
          <label for="cd-accent2" class="zlbl">İkincil</label>
          <input id="cd-accent2" type="color" name="accent2" value="<?= e($cs['accent2']) ?>" class="color-swatch" title="İkincil renk">
        </div>
        <div>
          <label for="cd-bg" class="zlbl">Zemin</label>
          <input id="cd-bg" type="color" name="bg" value="<?= e($cs['bg']) ?>" class="color-swatch" title="Kart zemini">
        </div>
        <div>
          <label for="cd-ink" class="zlbl">Yazı</label>
          <input type="hidden" name="ink" id="cd-ink-val" value="<?= e($cs['ink']) ?>">
          <input id="cd-ink" type="color" value="<?= e($cs['ink'] !== '' ? $cs['ink'] : '#322c24') ?>" class="color-swatch" title="Yazı rengi" <?= $cs['ink'] === '' ? 'disabled' : '' ?>>
        </div>
      </div>
      <label class="flex items-center gap-1.5 cursor-pointer text-xs font-semibold text-app-dark dark:text-white mt-2">
        <input id="cd-ink-auto" type="checkbox" class="accent-primary" <?= $cs['ink'] === '' ? 'checked' : '' ?>> Yazı rengi şablon varsayılanı
      </label>
    </div>

    <!-- Tipografi (font paketi) -->
    <div class="glass-card rounded-app p-4 sm:p-5">
      <h2 class="font-bold text-app-dark dark:text-white mb-1 flex items-center gap-2"><i data-lucide="case-sensitive" class="w-4 h-4 text-primary"></i> Font paketi</h2>
      <p class="text-xs text-secondary dark:text-darkSecondary mb-4">Başlık ve masa adında kullanılacak yazı karakteri.</p>
      <div class="font-grid">
        <?php foreach ($headFonts as $key => [$ad, $tanim, $fam, $spec]): ?>
        <label class="font-pick" title="<?= e($tanim) ?>">
          <input type="radio" name="head_font" value="<?= $key ?>" <?= ($cs['head_font'] ?? 'auto') === $key ? 'checked' : '' ?>>
          <span class="ag text-app-dark dark:text-white" style="font-family: <?= $fam ?>">Ag</span>
          <span class="block mt-1 text-[10.5px] font-bold text-app-dark dark:text-white leading-tight"><?= e($ad) ?></span>
        </label>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Metinler -->
    <div class="glass-card rounded-app p-4 sm:p-5">
      <h2 class="font-bold text-app-dark dark:text-white mb-1 flex items-center gap-2"><i data-lucide="type" class="w-4 h-4 text-primary"></i> Metinler</h2>
      <p class="text-xs text-secondary dark:text-darkSecondary mb-4">Kart başlığı, üst ve alt yazılar.</p>
      <div class="grid grid-cols-1 gap-4">
        <div>
          <label for="cd-title-text" class="zlbl">Kart başlığı <span class="text-[11px] font-normal text-secondary dark:text-darkSecondary">(boş bırakılırsa restoran adı basılır)</span></label>
          <input id="cd-title-text" type="text" name="title_text" maxlength="60" value="<?= e($cs['title_text'] ?? '') ?>" class="zinput w-full" placeholder="<?= e($rest['name']) ?>">
        </div>
        <div>
          <label for="cd-text-top" class="zlbl">Üst yazı</label>
          <input id="cd-text-top" type="text" name="text_top" maxlength="80" value="<?= e($cs['text_top']) ?>" class="zinput w-full" placeholder="MASANIZ · YOUR TABLE">
        </div>
        <div>
          <label for="cd-text-bottom" class="zlbl">Alt yazı</label>
          <input id="cd-text-bottom" type="text" name="text_bottom" maxlength="120" value="<?= e($cs['text_bottom']) ?>" class="zinput w-full" placeholder="Menü için kodu okutun · Scan for menu">
        </div>
      </div>
    </div>

    <!-- Boyutlar -->
    <div class="glass-card rounded-app p-4 sm:p-5">
      <h2 class="font-bold text-app-dark dark:text-white mb-1 flex items-center gap-2"><i data-lucide="ruler" class="w-4 h-4 text-primary"></i> Boyutlar</h2>
      <p class="text-xs text-secondary dark:text-darkSecondary mb-4">Masa adı ve QR kodunun büyüklüğü.</p>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <span class="zlbl block">Masa adı boyutu</span>
          <div class="seg" role="radiogroup" aria-label="Masa adı boyutu">
            <?php foreach (['s' => 'S', 'm' => 'M', 'l' => 'L'] as $v => $l): ?>
            <label><input type="radio" name="table_size" value="<?= $v ?>" <?= ($cs['table_size'] ?? 'm') === $v ? 'checked' : '' ?>><span class="text-app-dark dark:text-white"><?= $l ?></span></label>
            <?php endforeach; ?>
          </div>
        </div>
        <div>
          <span class="zlbl block">QR boyutu</span>
          <div class="seg" role="radiogroup" aria-label="QR boyutu">
            <?php foreach (['s' => 'S', 'm' => 'M', 'l' => 'L'] as $v => $l): ?>
            <label><input type="radio" name="qr_size" value="<?= $v ?>" <?= ($cs['qr_size'] ?? 'm') === $v ? 'checked' : '' ?>><span class="text-app-dark dark:text-white"><?= $l ?></span></label>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="sm:col-span-2">
          <label for="cd-radius" class="zlbl">Köşe yuvarlaklığı <span id="cd-radius-out" class="text-[11px] font-bold text-primary"><?= (int)($cs['radius'] ?? 12) ?> px</span></label>
          <input id="cd-radius" type="range" name="radius" min="0" max="24" step="1" value="<?= (int)($cs['radius'] ?? 12) ?>" class="w-full accent-primary">
        </div>
      </div>
    </div>

    <!-- Öğeler -->
    <div class="glass-card rounded-app p-4 sm:p-5">
      <h2 class="font-bold text-app-dark dark:text-white mb-1 flex items-center gap-2"><i data-lucide="sliders-horizontal" class="w-4 h-4 text-primary"></i> Öğeler</h2>
      <p class="text-xs text-secondary dark:text-darkSecondary mb-4">Kartta hangi öğelerin görüneceğini seçin.</p>
      <div class="flex flex-col gap-3">
        <label class="flex items-center justify-between gap-3 cursor-pointer">
          <span class="text-sm font-semibold text-app-dark dark:text-white">Logo göster <span class="block text-[11px] font-normal text-secondary dark:text-darkSecondary">Logo yoksa baş harfiniz kullanılır.</span></span>
          <span class="toggle"><input type="checkbox" name="show_logo" <?= $cs['show_logo'] ? 'checked' : '' ?>><span class="slider"></span></span>
        </label>
        <label class="flex items-center justify-between gap-3 cursor-pointer">
          <span class="text-sm font-semibold text-app-dark dark:text-white">Restoran adını göster</span>
          <span class="toggle"><input type="checkbox" name="show_name" <?= $cs['show_name'] ? 'checked' : '' ?>><span class="slider"></span></span>
        </label>
        <label class="flex items-center justify-between gap-3 cursor-pointer">
          <span class="text-sm font-semibold text-app-dark dark:text-white">WiFi bilgisini göster
            <span class="block text-[11px] font-normal text-secondary dark:text-darkSecondary"><?= $hasWifi ? 'Ayarlarınızdaki WiFi bilgisi karta eklenir.' : 'Önce Ayarlar sayfasından WiFi bilginizi girin.' ?></span>
          </span>
          <span class="toggle"><input type="checkbox" name="show_wifi" <?= $cs['show_wifi'] ? 'checked' : '' ?>><span class="slider"></span></span>
        </label>
        <label class="flex items-center justify-between gap-3 cursor-pointer">
          <span class="text-sm font-semibold text-app-dark dark:text-white">Çerçeve / şeritler</span>
          <span class="toggle"><input type="checkbox" name="show_frame" <?= !empty($cs['show_frame']) ? 'checked' : '' ?>><span class="slider"></span></span>
        </label>
        <label class="flex items-center justify-between gap-3 cursor-pointer">
          <span class="text-sm font-semibold text-app-dark dark:text-white">Süslemeler</span>
          <span class="toggle"><input type="checkbox" name="show_ornaments" <?= !empty($cs['show_ornaments']) ? 'checked' : '' ?>><span class="slider"></span></span>
        </label>
      </div>
    </div>

    <div class="flex items-center gap-3 flex-wrap">
      <button type="submit" class="lift btn-primary h-11 px-6 inline-flex items-center gap-2 rounded-xl text-white font-semibold text-sm">
        <i data-lucide="save" class="w-4 h-4"></i> Kaydet
      </button>
      <p class="text-xs text-secondary dark:text-darkSecondary">Kayıt sonrası tüm masaların kart çıktısı bu tasarımı kullanır.</p>
    </div>
  </form>

  <!-- SAĞ: Canlı önizleme (mobilde en üstte) -->
  <div id="prev-col" class="lg:col-span-2 lg:sticky lg:top-3">
    <div class="glass-card rounded-app p-4 sm:p-5">
      <div class="flex items-center justify-between gap-2 mb-3">
        <h2 class="font-bold text-app-dark dark:text-white flex items-center gap-2"><i data-lucide="eye" class="w-4 h-4 text-primary"></i> Canlı Önizleme</h2>
        <button type="button" id="cd-reset-pos" class="btn-ghost h-8 px-3 inline-flex items-center gap-1.5 rounded-lg text-xs font-semibold" title="Öğe konumlarını sıfırla">
          <i data-lucide="rotate-ccw" class="w-3.5 h-3.5 text-primary"></i> Konumları sıfırla
        </button>
      </div>
      <p class="text-[11px] text-secondary dark:text-darkSecondary mb-3">10 × 15 cm · Öğeyi <b>sürükle</b> = taşı · <b>çift tıkla</b> = metni düzenle · seçince köşedeki tutamak = boyutlandır.</p>
      <div class="prev-wrap" id="prev-wrap">
        <div class="prev-box" id="prev-box">
          <iframe id="card-preview" src="/panel/kart-onizleme" title="Kart önizleme" scrolling="no"></iframe>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  var form  = document.getElementById('card-form');
  var frame = document.getElementById('card-preview');
  var posInput = document.getElementById('cd-pos');
  var IW = 390, IH = 585, SCALE = 1;
  var timer = null, suppressReload = false;

  var POS = {};
  try { POS = JSON.parse(posInput.value) || {}; } catch (e) { POS = {}; }

  // Yazı rengi otomatik
  var inkColor = document.getElementById('cd-ink');
  var inkVal   = document.getElementById('cd-ink-val');
  var inkAuto  = document.getElementById('cd-ink-auto');
  function syncInk() { inkColor.disabled = inkAuto.checked; inkVal.value = inkAuto.checked ? '' : inkColor.value; }

  function radio(name, fb) { var el = form.querySelector('input[name="' + name + '"]:checked'); return el ? el.value : fb; }
  function val(name) { var el = form.querySelector('[name="' + name + '"]'); return el ? el.value : ''; }

  function params() {
    var p = new URLSearchParams();
    p.set('template', radio('template', 'butik'));
    p.set('accent', val('accent')); p.set('accent2', val('accent2')); p.set('bg', val('bg'));
    p.set('ink', inkVal.value);
    p.set('head_font', radio('head_font', 'auto'));
    p.set('title_text', val('title_text')); p.set('text_top', val('text_top')); p.set('text_bottom', val('text_bottom'));
    p.set('table_size', radio('table_size', 'm')); p.set('qr_size', radio('qr_size', 'm'));
    p.set('radius', val('radius'));
    ['show_logo','show_name','show_wifi','show_frame','show_ornaments'].forEach(function (k) {
      p.set(k, form.querySelector('input[name="' + k + '"]').checked ? '1' : '0');
    });
    p.set('pos', JSON.stringify(POS));
    return p.toString();
  }
  function refresh() { suppressReload = false; frame.src = '/panel/kart-onizleme?' + params(); }
  function queue() { clearTimeout(timer); timer = setTimeout(refresh, 250); }

  // Önizleme ölçekleme (kart 390px, kutuya sığdır)
  function fit() {
    var wrap = document.getElementById('prev-wrap');
    var s = Math.min(1, wrap.clientWidth / IW);
    SCALE = s;
    frame.style.transform = 'scale(' + s + ')';
    var box = document.getElementById('prev-box');
    box.style.width = Math.round(IW * s) + 'px';
    box.style.height = Math.round(IH * s) + 'px';
  }
  window.addEventListener('resize', fit);

  // --- Canlı editör: taşı · boyutlandır · metni yerinde düzenle ---
  // Tüm hesap iframe içi (ölçeksiz) koordinatta yapılır → içerik px = kart px.
  var doc = null, win = null, selEl = null, handle = null, editBtn = null, editing = false;
  var mode = null, start = null, lastTap = 0;
  function pt(e) { return e.touches && e.touches.length ? e.touches[0] : e; }
  function accent() { return document.getElementById('cd-accent').value || '#c2410c'; }
  function getPos(key) { var p = POS[key] || {}; return { x: +p.x || 0, y: +p.y || 0, s: +p.s || 1 }; }
  function applyTransform(el, p) {
    var t = [];
    if (p.x || p.y) t.push('translate(' + (p.x || 0) + 'px,' + (p.y || 0) + 'px)');
    if (Math.abs((p.s || 1) - 1) > 0.001) t.push('scale(' + (p.s || 1) + ')');
    el.style.transform = t.join(' ');
  }
  function storePos(key, p) {
    var o = {};
    if (p.x) o.x = Math.round(p.x * 10) / 10;
    if (p.y) o.y = Math.round(p.y * 10) / 10;
    if (Math.abs((p.s || 1) - 1) > 0.02) o.s = Math.round((p.s || 1) * 1000) / 1000;
    if (Object.keys(o).length) POS[key] = o; else delete POS[key];
    posInput.value = JSON.stringify(POS);
  }

  function ensureHandle() {
    if (handle && handle.ownerDocument === doc) return;
    handle = doc.createElement('div');
    handle.setAttribute('data-editor-ui', '1');
    handle.style.cssText = 'position:fixed;width:22px;height:22px;border-radius:50%;background:' + accent() +
      ';border:2px solid #fff;box-shadow:0 1px 5px rgba(0,0,0,.4);cursor:nwse-resize;z-index:99999;display:none;touch-action:none';
    handle.title = 'Boyutlandır';
    doc.body.appendChild(handle);
    handle.addEventListener('mousedown', startResize);
    handle.addEventListener('touchstart', startResize, { passive: false });
  }
  // Metin öğesi seçilince beliren "kalem" düzenle butonu (mobilde çift tıklama gerekmez)
  function ensureEditBtn() {
    if (editBtn && editBtn.ownerDocument === doc) return;
    editBtn = doc.createElement('div');
    editBtn.setAttribute('data-editor-ui', '1');
    editBtn.style.cssText = 'position:fixed;width:28px;height:28px;border-radius:50%;background:' + accent() +
      ';border:2px solid #fff;box-shadow:0 1px 6px rgba(0,0,0,.45);cursor:pointer;z-index:99999;display:none;' +
      'align-items:center;justify-content:center;color:#fff;font-size:14px;touch-action:none';
    editBtn.innerHTML = '✎'; // ✎ kalem
    editBtn.title = 'Metni düzenle';
    doc.body.appendChild(editBtn);
    var open = function (e) { e.preventDefault(); e.stopPropagation(); if (selEl) editEl(selEl); };
    editBtn.addEventListener('mousedown', open);
    editBtn.addEventListener('touchstart', open, { passive: false });
  }
  function placeHandle() {
    if (!selEl || !handle) return;
    var r = selEl.getBoundingClientRect();
    handle.style.left = (r.right - 11) + 'px';
    handle.style.top  = (r.bottom - 11) + 'px';
    handle.style.background = accent();
    handle.style.display = 'block';
    if (editBtn) {
      if (selEl.getAttribute('data-text')) {
        editBtn.style.left = (r.left - 14) + 'px';
        editBtn.style.top  = (r.top - 14) + 'px';
        editBtn.style.background = accent();
        editBtn.style.display = 'flex';
      } else {
        editBtn.style.display = 'none';
      }
    }
  }
  function select(el) {
    if (selEl) selEl.classList.remove('selected');
    selEl = el;
    if (el) { el.classList.add('selected'); ensureHandle(); ensureEditBtn(); placeHandle(); }
    else { if (handle) handle.style.display = 'none'; if (editBtn) editBtn.style.display = 'none'; }
  }

  function bindMove() {
    win.addEventListener('mousemove', mv); win.addEventListener('mouseup', up);
    win.addEventListener('touchmove', mv, { passive: false }); win.addEventListener('touchend', up);
    window.addEventListener('mouseup', up);
  }
  function unbind() {
    win.removeEventListener('mousemove', mv); win.removeEventListener('mouseup', up);
    win.removeEventListener('touchmove', mv); win.removeEventListener('touchend', up);
    window.removeEventListener('mouseup', up);
  }
  function down(e) {
    if (editing) return;
    var el = e.currentTarget;
    // Mobil: çift dokunma ile metni düzenle (dblclick dokunmatikte tetiklenmez)
    if (e.touches && el.getAttribute('data-text')) {
      var now = +new Date();
      if (now - lastTap < 380) { lastTap = 0; e.preventDefault(); editEl(el); return; }
      lastTap = now;
    }
    select(el);
    var q = pt(e);
    start = { el: el, key: el.getAttribute('data-el'), x: q.clientX, y: q.clientY, base: getPos(el.getAttribute('data-el')) };
    mode = 'move';
    el.classList.add('dragging');
    e.preventDefault();
    bindMove();
  }
  function startResize(e) {
    if (!selEl) return;
    var q = pt(e);
    var r = selEl.getBoundingClientRect();
    var cx = r.left + r.width / 2, cy = r.top + r.height / 2;
    start = { el: selEl, key: selEl.getAttribute('data-el'), cx: cx, cy: cy,
              d0: Math.max(6, Math.hypot(q.clientX - cx, q.clientY - cy)), base: getPos(selEl.getAttribute('data-el')) };
    mode = 'resize';
    e.preventDefault(); e.stopPropagation();
    bindMove();
  }
  function mv(e) {
    if (!start) return;
    var q = pt(e), p;
    if (mode === 'move') {
      p = { x: Math.max(-180, Math.min(180, start.base.x + (q.clientX - start.x))),
            y: Math.max(-260, Math.min(260, start.base.y + (q.clientY - start.y))), s: start.base.s };
    } else {
      var d = Math.hypot(q.clientX - start.cx, q.clientY - start.cy);
      var s = Math.max(0.4, Math.min(2.2, start.base.s * (d / start.d0)));
      p = { x: start.base.x, y: start.base.y, s: s };
    }
    POS[start.key] = p; applyTransform(start.el, p); placeHandle();
    if (e.cancelable) e.preventDefault();
  }
  function up() {
    if (!start) return;
    start.el.classList.remove('dragging');
    storePos(start.key, POS[start.key] || {});
    if (!POS[start.key]) start.el.style.transform = '';
    start = null; mode = null; unbind(); placeHandle();
  }

  // Metni yerinde düzenle — kalem butonu, çift tıklama ve çift dokunma buraya bağlanır
  function editText(e) { if (e.currentTarget) editEl(e.currentTarget); }
  function editEl(el) {
    var field = el.getAttribute('data-text');
    if (!field || editing) return;
    editing = true; select(el);
    var r = el.getBoundingClientRect();
    var inp = doc.createElement('input');
    inp.type = 'text'; inp.value = val(field);
    inp.setAttribute('data-editor-ui', '1');
    inp.style.cssText = 'position:fixed;left:' + Math.max(6, r.left) + 'px;top:' + Math.max(6, r.top - 4) +
      'px;width:' + Math.min(330, Math.max(140, r.width + 50)) + 'px;z-index:100000;font:600 14px Outfit,system-ui,sans-serif;' +
      'padding:7px 9px;border:2px solid ' + accent() + ';border-radius:9px;background:#fff;color:#111;box-shadow:0 8px 26px rgba(0,0,0,.3)';
    doc.body.appendChild(inp); inp.focus(); inp.select();
    var done = false;
    function commit(save) {
      if (done) return; done = true;
      if (save) { var f = form.querySelector('[name="' + field + '"]'); if (f) f.value = inp.value; }
      inp.remove(); editing = false;
      if (save) refresh(); // yeni metinle yeniden çiz (konumlar korunur)
    }
    inp.addEventListener('keydown', function (ev) {
      if (ev.key === 'Enter') { ev.preventDefault(); commit(true); }
      else if (ev.key === 'Escape') { commit(false); }
    });
    inp.addEventListener('blur', function () { commit(true); });
  }

  function attachEditor() {
    doc = frame.contentDocument; win = frame.contentWindow; if (!doc) return;
    handle = null; selEl = null;
    doc.querySelectorAll('[data-el]').forEach(function (el) {
      el.addEventListener('mousedown', down);
      el.addEventListener('touchstart', down, { passive: false });
      if (el.getAttribute('data-text')) el.addEventListener('dblclick', editText);
    });
    doc.body.addEventListener('mousedown', function (e) {
      if (!e.target.closest('[data-el]') && !e.target.closest('[data-editor-ui]')) select(null);
    });
    ensureHandle();
  }

  frame.addEventListener('load', function () { fit(); attachEditor(); });

  // Form değişiklikleri → önizlemeyi tazele
  form.addEventListener('input', function (ev) {
    if (ev.target === inkColor || ev.target === inkAuto) syncInk();
    if (ev.target && ev.target.id === 'cd-radius') document.getElementById('cd-radius-out').textContent = ev.target.value + ' px';
    if (ev.target === posInput) return;
    queue();
  });
  form.addEventListener('change', function (ev) {
    if (ev.target === inkColor || ev.target === inkAuto) syncInk();
    queue();
  });

  // Renk paleti uygula
  form.querySelectorAll('.pal').forEach(function (b) {
    b.addEventListener('click', function () {
      document.getElementById('cd-accent').value  = b.getAttribute('data-accent');
      document.getElementById('cd-accent2').value = b.getAttribute('data-accent2');
      document.getElementById('cd-bg').value      = b.getAttribute('data-bg');
      inkAuto.checked = false; inkColor.disabled = false;
      inkColor.value = b.getAttribute('data-ink'); inkVal.value = b.getAttribute('data-ink');
      queue();
    });
  });

  // Konumları sıfırla
  document.getElementById('cd-reset-pos').addEventListener('click', function () {
    POS = {}; posInput.value = '{}'; refresh();
  });

  fit();
  refresh();
})();
</script>
<?php require VIEW_DIR . '/panel/_foot.php'; ?>
