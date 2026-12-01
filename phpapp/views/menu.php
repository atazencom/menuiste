<?php
// Müşteri menü görünümü — v2: dil seçici, hoşgeldin karşılaması, masa rozeti,
// sipariş sepeti + takibi, garson/hesap çağırma. Rota: routes/public.php.
if (!function_exists('tl')) {
    // Türkçe fiyat biçimi: 85 → "85", 85.5 → "85,50"
    function tl(float $v): string {
        $f = number_format($v, 2, ',', '.');
        return str_ends_with($f, ',00') ? substr($f, 0, -3) : $f;
    }
}
$table = $table ?? null;
$lang = $lang ?? 'tr';
$langs = $langs ?? ['tr'];
$rest = $rest ?? ['slug' => '', 'ordering_enabled' => 0, 'welcome_message' => '', 'default_lang' => 'tr'];
$t = fn(string $k): string => ui($lang, $k);
$rtl = $lang === 'ar';
// Besin değeri sayısı sade göster: 9.0 → "9", 8.5 → "8.5"; boş → ''
$nfmt = fn($v) => ($v === null || $v === '') ? '' : rtrim(rtrim(number_format((float)$v, 1, '.', ''), '0'), '.');
$pickTables = $pickTables ?? [];
// Sipariş + garson/hesap çağrısı yalnız Profesyonel pakette (Standart = sadece menü)
$isPro = plan_is_pro($rest);
$ordering = $isPro && !empty($rest['ordering_enabled']) && ($table || $pickTables);
// Menü tasarımı: list (klasik) | grid (ızgara) | showcase (vitrin)
$tpl = in_array($rest['menu_template'] ?? 'list', ['list', 'grid', 'showcase'], true) ? ($rest['menu_template'] ?? 'list') : 'list';
$curPath = strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?: '/';
$initial = mb_strtoupper(mb_substr($s['restaurant_name'] ?: 'M', 0, 1), 'UTF-8');
$totalItems = array_sum(array_map(fn($c) => count($c['items']), $cats));
// Menüde gerçekten kullanılan etiketler (filtre çipleri için, sabit sırayla)
$usedTags = [];
foreach ($cats as $c0) {
    foreach ($c0['items'] as $p0) {
        foreach (product_tags_parse($p0['tags'] ?? '') as $tg0) $usedTags[$tg0] = true;
    }
}
$usedTags = array_values(array_intersect(PRODUCT_TAGS, array_keys($usedTags)));
$announcement = trim((string)($rest['announcement'] ?? ''));
// Garsona bahşiş bağlantısı (IBAN paylaşım / Papara vb.); boşsa menüde hiç görünmez
// "Yanında iyi gider" — yalnız pair olarak kullanılan (ve menüde görünür olan) ürünlerin özet haritası
$prodIndex = [];
$unavailIds = []; // sunum saati dışı kategorilerdeki ürün id'leri (sepete eklenemez)
foreach ($cats as $c0) {
    $cClosed0 = !category_available_now($c0)['open'];
    foreach ($c0['items'] as $p0) {
        $prodIndex[(int)$p0['id']] = $p0;
        if ($cClosed0) $unavailIds[(int)$p0['id']] = true;
    }
}
$pairMap = [];
foreach ($cats as $c0) {
    foreach ($c0['items'] as $p0) {
        foreach (pair_ids_parse($p0['pair_ids'] ?? '') as $pairId) {
            if (isset($pairMap[$pairId]) || !isset($prodIndex[$pairId])) continue;
            $pp = $prodIndex[$pairId];
            $pairMap[$pairId] = [
                'name' => $pp['name'],
                'price' => (float)$pp['price'],
                'img' => (string)($pp['image'] ?? ''),
                'sold' => (int)($pp['sold_out'] ?? 0),
                // Sunum saati dışı kategori ürünü: öneri/story üzerinden de sepete eklenemez
                'unavail' => isset($unavailIds[$pairId]) ? 1 : 0,
                // Seçenekli pair: öneriye dokununca direkt eklenmez, detay penceresi açılır
                'opt' => product_options_parse($pp['options'] ?? '') ? 1 : 0,
            ];
        }
    }
}
$cfg = [
    'slug' => $rest['slug'],
    'table' => $table['token'] ?? null,
    'tables' => $table ? [] : $pickTables,
    'ordering' => (bool)$ordering,
    'currency' => $s['currency'],
    'ui' => [
        'order_new' => $t('order_new'),
        'order_preparing' => $t('order_preparing'),
        'order_done' => $t('order_done'),
        'order_cancelled' => $t('order_cancelled'),
        'total' => $t('total'),
        'wifi_copied' => $t('wifi_copied'),
        'empty_cart' => $t('empty_cart'),
        'sold_out' => $t('sold_out'),
        'nutrition' => $t('nutrition'),
        'ingredients' => $t('ingredients'),
        'contains' => $t('contains'),
        'kcal' => $t('kcal'),
        'add' => $t('add'),
        'protein' => $t('protein'),
        'carbs' => $t('carbs'),
        'fat' => $t('fat'),
        'goes_well' => $t('goes_well'),
    ],
    // Pair olarak kullanılan ürünler: id => {name, price, img, sold} (sepet önerileri için)
    'pairs' => $pairMap ?: new stdClass(),
    // Alerjen anahtarı => seçili dilde ad (detay penceresindeki "İçerir:" satırı için)
    'algLabels' => array_combine(ALLERGENS, array_map(fn($a) => allergen_label($a, $lang), ALLERGENS)),
    // Etiket anahtarı => "emoji + seçili dilde ad" (detay penceresi için)
    'tagLabels' => array_combine(PRODUCT_TAGS, array_map(fn($tg) => tag_label($tg, $lang), PRODUCT_TAGS)),
];
$theme = preg_match('/^#[0-9a-fA-F]{6}$/', $rest['theme_color'] ?? '') ? $rest['theme_color'] : '#c2410c';
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>"<?= $rtl ? ' dir="rtl"' : '' ?>>
<head>
  <script>(function(){try{if(localStorage.getItem('menuiste_theme')==='dark')document.documentElement.classList.add('dark')}catch(e){}})();</script>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title><?= e($s['restaurant_name']) ?> — Menü</title>
  <meta name="description" content="<?= e($s['restaurant_name']) ?> dijital menü">
  <meta name="theme-color" content="<?= e($theme) ?>">
  <link rel="icon" type="image/svg+xml" href="/favicon.svg">
  <link rel="shortcut icon" href="/favicon.ico">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@700;800&family=Outfit:wght@400;500;600;700;800&family=Caveat:wght@500;700&display=swap" rel="stylesheet">
  <style>
    .brand-wm{font-family:'Sora',sans-serif;font-weight:800;letter-spacing:-.02em;line-height:1;display:inline-block}
    .brand-wm .d{color:var(--accent)}
    :root {
      --bg: #faf9f7;
      --surface: #ffffff;
      --surface-2: #f4f2ee;
      --ink: #1c1917;
      --ink-2: #57534e;
      --ink-3: #a8a29e;
      --line: #e7e5e1;
      --accent: <?= e($theme) ?>;
      --accent-dark: color-mix(in srgb, <?= e($theme) ?> 60%, #000000);
      --accent-soft: color-mix(in srgb, <?= e($theme) ?> 10%, #ffffff);
      --price: color-mix(in srgb, <?= e($theme) ?> 92%, #000000);
      --grad: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%);
      --glow: 0 10px 30px -8px color-mix(in srgb, <?= e($theme) ?> 35%, transparent), inset 0 1px 0 rgb(255 255 255 / .18);
      --glow-lg: 0 16px 40px -8px color-mix(in srgb, <?= e($theme) ?> 45%, transparent), inset 0 1px 0 rgb(255 255 255 / .18);
      --glass: color-mix(in srgb, var(--surface) 85%, transparent);
      --glass-line: color-mix(in srgb, <?= e($theme) ?> 10%, transparent);
      --ring: 0 0 0 4px color-mix(in srgb, <?= e($theme) ?> 12%, transparent);
      --radius: 16px;
      --shadow: 0 4px 12px rgb(0 0 0 / .06);
      --shadow-hover: 0 8px 32px rgb(0 0 0 / .08);
      --shadow-lg: 0 8px 40px rgb(28 25 23 / .18);
    }
        html.dark {
      --bg: #131110;
      --surface: #1e1b19;
      --surface-2: #262220;
      --ink: #f5f4f2;
      --ink-2: #b8b2ac;
      --ink-3: #6e6862;
      --line: #2e2a27;
      --accent: color-mix(in srgb, <?= e($theme) ?> 55%, #ffffff);
      --accent-dark: color-mix(in srgb, <?= e($theme) ?> 78%, #000000);
      --accent-soft: color-mix(in srgb, <?= e($theme) ?> 30%, #131110);
      --price: color-mix(in srgb, <?= e($theme) ?> 50%, #ffffff);
      --glass: color-mix(in srgb, var(--surface) 82%, transparent);
      --glass-line: rgb(255 255 255 / .06);
      --shadow: 0 4px 12px rgb(0 0 0 / .3);
      --shadow-hover: 0 8px 32px rgb(0 0 0 / .4);
      --shadow-lg: 0 8px 40px rgb(0 0 0 / .55);
    }
    * { box-sizing: border-box; margin: 0; padding: 0; -webkit-tap-highlight-color: transparent; }
    html { scroll-behavior: smooth; }
    body {
      font-family: 'Outfit', system-ui, sans-serif;
      background: var(--bg);
      color: var(--ink);
      line-height: 1.5;
      -webkit-font-smoothing: antialiased;
      overflow-x: clip;
      max-width: 100vw;
    }
    /* Zetan mesh zemin — 2 sabit soft balon, okunurluğu bozmayacak kadar silik */
    body::before, body::after {
      content: '';
      position: fixed;
      z-index: -1;
      border-radius: 50%;
      filter: blur(100px);
      pointer-events: none;
    }
    body::before {
      width: 480px; height: 480px;
      top: 0; left: 0; transform: translate(-120px, -140px);
      background: radial-gradient(circle, var(--accent) 0%, transparent 65%);
      opacity: .30;
    }
    body::after {
      width: 520px; height: 520px;
      bottom: 0; right: 0; transform: translate(140px, 180px);
      background: radial-gradient(circle, color-mix(in srgb, var(--accent) 70%, #ffb066) 0%, transparent 65%);
      opacity: .20;
    }
    html.dark body::before { opacity: .16; }
    html.dark body::after { opacity: .10; }
    .serif { font-family: 'Outfit', system-ui, sans-serif; font-weight: 700; }

    /* ---------- Landing imza bileşenleri (kicker, tag-pill, deco-ring, hand-accent) ---------- */
    .kicker {
      display: inline-flex; align-items: center; gap: 10px;
      font-size: 11.5px; font-weight: 700;
      letter-spacing: .18em; text-transform: uppercase;
      color: var(--accent);
    }
    .kicker::before, .kicker::after {
      content: ''; width: 24px; height: 1px; flex: none;
      background: color-mix(in srgb, var(--accent) 40%, transparent);
    }
    .tag-pill {
      display: inline-flex; align-items: center; gap: 7px;
      padding: 7px 15px;
      border-radius: 999px;
      font-size: 11.5px; font-weight: 700;
      letter-spacing: .14em; text-transform: uppercase;
      color: var(--accent);
      border: 1px solid transparent;
      background:
        linear-gradient(var(--surface), var(--surface)) padding-box,
        linear-gradient(135deg, color-mix(in srgb, var(--accent) 60%, transparent), color-mix(in srgb, var(--accent) 35%, #ffb066)) border-box;
      box-shadow: var(--shadow);
    }
    .hand-accent {
      background-image: linear-gradient(transparent 65%, color-mix(in srgb, var(--accent) 30%, transparent) 65%);
      background-size: 100% 100%;
    }
    .deco-ring {
      position: absolute;
      border: 1.5px dashed color-mix(in srgb, var(--accent) 25%, transparent);
      border-radius: 50%;
      pointer-events: none;
      animation: floaty 8s ease-in-out infinite;
    }
    @keyframes floaty { 0%, 100% { transform: translateY(0) rotate(0deg); } 50% { transform: translateY(-12px) rotate(2deg); } }
    .wrap { max-width: 640px; margin: 0 auto; padding: 0 18px; }

    /* ---------- Hero ---------- */
    .hero {
      position: relative;
      overflow: hidden;
      background: color-mix(in srgb, var(--surface) 72%, transparent);
      backdrop-filter: blur(20px) saturate(150%);
      -webkit-backdrop-filter: blur(20px) saturate(150%);
      border-bottom: 1px solid var(--glass-line);
      text-align: center;
      padding: 44px 0 30px;
      overflow: hidden;
    }
    .hero-inner { position: relative; }
    .logo {
      width: 92px; height: 92px;
      border-radius: 50%;
      object-fit: cover;
      display: inline-flex; align-items: center; justify-content: center;
      background: var(--grad);
      color: #fff;
      font-size: 38px; font-weight: 700;
      font-family: 'Outfit', system-ui, sans-serif;
      box-shadow: 0 0 0 4px var(--surface), 0 0 0 6px var(--glass-line), var(--glow);
    }
    .hero h1 {
      margin-top: 14px;
      font-size: clamp(32px, 8.5vw, 44px);
      font-weight: 800;
      letter-spacing: -.03em;
      line-height: 1.08;
    }
    .hero .kicker-row + h1 { margin-top: 8px; }
    .hero-rule {
      width: 54px; height: 3px; border-radius: 2px;
      background: var(--grad);
      margin: 16px auto 0;
      opacity: .85;
    }
    .chips { margin-top: 18px; display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; }
    .chip {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 7px 13px;
      border: 1px solid color-mix(in srgb, var(--accent) 18%, transparent);
      background: var(--glass);
      backdrop-filter: blur(20px) saturate(150%);
      -webkit-backdrop-filter: blur(20px) saturate(150%);
      border-radius: 999px;
      font-size: 13px; font-weight: 500;
      color: var(--ink-2);
      text-decoration: none;
      box-shadow: var(--shadow);
      transition: border-color .15s, color .15s, transform .15s, box-shadow .2s;
    }
    .chip:active { transform: scale(.97); }
    .chip:hover { border-color: var(--accent); color: var(--accent); transform: translateY(-1px); box-shadow: var(--shadow-hover); }
    .chip svg { width: 14px; height: 14px; flex: none; }
    .chip b { color: var(--ink); font-weight: 600; }

    /* ---------- Dil seçici ---------- */
    .lang-pick { position: absolute; top: 14px; inset-inline-end: 16px; z-index: 6; }
    .lang-btn {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 7px 12px;
      background: var(--glass);
      backdrop-filter: blur(20px) saturate(150%);
      -webkit-backdrop-filter: blur(20px) saturate(150%);
      border: 1px solid color-mix(in srgb, var(--accent) 18%, transparent);
      border-radius: 999px;
      box-shadow: var(--shadow);
      font: 600 12.5px 'Outfit', sans-serif;
      letter-spacing: .04em;
      color: var(--ink-2);
      cursor: pointer;
      transition: border-color .15s, color .15s;
    }
    .lang-btn:hover { border-color: var(--accent); color: var(--accent); }
    .lang-btn svg { width: 12px; height: 12px; transition: transform .18s; }
    .lang-pick.open .lang-btn svg { transform: rotate(180deg); }
    .lang-menu {
      position: absolute; top: calc(100% + 8px); inset-inline-end: 0;
      min-width: 156px;
      background: color-mix(in srgb, var(--surface) 92%, transparent);
      backdrop-filter: blur(20px) saturate(150%);
      -webkit-backdrop-filter: blur(20px) saturate(150%);
      border: 1px solid var(--glass-line);
      border-radius: 1rem;
      box-shadow: var(--shadow-lg);
      padding: 6px;
      display: none;
      text-align: start;
    }
    .lang-pick.open .lang-menu { display: block; animation: pop .16s ease; }
    @keyframes pop { from { opacity: 0; transform: translateY(-4px) scale(.98); } }
    .lang-menu a {
      display: flex; align-items: center; gap: 9px;
      padding: 9px 11px;
      border-radius: 9px;
      text-decoration: none;
      color: var(--ink);
      font-size: 14px; font-weight: 500;
    }
    .lang-menu a:hover { background: var(--surface-2); }
    .lang-menu a.cur { background: var(--accent-soft); color: var(--accent); font-weight: 600; }

    /* ---------- Yapışkan araç çubuğu ---------- */
    .toolbar {
      position: sticky; top: 0; z-index: 40;
      background: color-mix(in srgb, var(--bg) 82%, transparent);
      backdrop-filter: blur(20px) saturate(150%);
      -webkit-backdrop-filter: blur(20px) saturate(150%);
      border-bottom: 1px solid var(--glass-line);
      box-shadow: 0 1px 0 color-mix(in srgb, var(--accent) 4%, transparent), 0 10px 30px -18px color-mix(in srgb, var(--accent) 18%, transparent);
      padding: 10px 0;
    }
    .table-row { display: flex; align-items: center; gap: 8px; margin-bottom: 10px; }
    .table-badge {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 6px 13px;
      color: var(--accent);
      border: 1px solid transparent;
      background:
        linear-gradient(var(--surface), var(--surface)) padding-box,
        linear-gradient(135deg, color-mix(in srgb, var(--accent) 60%, transparent), color-mix(in srgb, var(--accent) 35%, #ffb066)) border-box;
      border-radius: 999px;
      font-size: 12.5px; font-weight: 700;
      white-space: nowrap;
      box-shadow: var(--shadow);
    }
    .call-btns { margin-inline-start: auto; display: flex; gap: 6px; }
    .call-btn {
      padding: 6px 11px;
      font: 600 12px 'Outfit', sans-serif;
      color: var(--ink-2);
      background: var(--glass);
      border: 1px solid color-mix(in srgb, var(--accent) 18%, transparent);
      border-radius: 999px;
      cursor: pointer;
      white-space: nowrap;
      transition: all .18s;
    }
    .call-btn:hover:not(:disabled) { border-color: var(--accent); color: var(--accent); }
    .call-btn:active:not(:disabled) { transform: scale(.96); }
    .call-btn:disabled { opacity: .55; cursor: default; }
    .call-btn.ok { background: var(--accent-soft); border-color: var(--accent); color: var(--accent); opacity: 1; }
    .search-box { position: relative; }
    .search-box svg {
      position: absolute; inset-inline-start: 13px; top: 50%; transform: translateY(-50%);
      width: 16px; height: 16px; color: var(--ink-3); pointer-events: none;
    }
    .search-box input {
      width: 100%;
      padding: 10px 38px 10px 38px;
      font: inherit; font-size: 14px;
      color: var(--ink);
      background: var(--glass);
      border: 1px solid color-mix(in srgb, var(--accent) 16%, transparent);
      border-radius: 1rem;
      outline: none;
      transition: border-color .15s, box-shadow .15s;
    }
    .search-box input:focus { border-color: color-mix(in srgb, var(--accent) 70%, transparent); box-shadow: var(--ring); }
    .search-box input::placeholder { color: var(--ink-3); }
    .search-clear {
      position: absolute; inset-inline-end: 6px; top: 50%; transform: translateY(-50%);
      width: 28px; height: 28px;
      display: none; align-items: center; justify-content: center;
      border: none; background: var(--surface-2); border-radius: 50%;
      color: var(--ink-2); cursor: pointer; font-size: 14px;
    }
    .search-clear.show { display: inline-flex; }
    .tabs {
      display: flex; gap: 8px;
      margin-top: 10px;
      overflow-x: auto;
      scrollbar-width: none;
      padding-bottom: 2px;
    }
    .tabs::-webkit-scrollbar { display: none; }
    .tab {
      flex: none;
      padding: 8px 15px;
      font-size: 14px; font-weight: 500;
      color: var(--ink-2);
      background: var(--glass);
      border: 1px solid color-mix(in srgb, var(--accent) 18%, transparent);
      border-radius: 999px;
      text-decoration: none;
      white-space: nowrap;
      transition: all .18s;
    }
    .tab .count { font-size: 12px; color: var(--ink-3); margin-inline-start: 3px; }
    .tab.active {
      background: var(--grad);
      border-color: transparent;
      color: #fff;
      font-weight: 600;
      box-shadow: var(--glow);
    }
    .tab.active .count { color: rgb(255 255 255 / .7); }

    /* ---------- Bölümler ---------- */
    main { padding-bottom: 40px; }
    body.ordering main { padding-bottom: 120px; }
    .cart-table { margin-top: 12px; }
    .cart-table select {
      width: 100%; padding: 11px 12px; font: inherit; font-size: 14px;
      color: var(--ink); background: var(--glass); border: 1px solid color-mix(in srgb, var(--accent) 16%, transparent);
      border-radius: 1rem; outline: none; appearance: none;
      transition: border-color .15s, box-shadow .15s;
    }
    .cart-table select:focus { border-color: color-mix(in srgb, var(--accent) 70%, transparent); box-shadow: var(--ring); }
    .cart-table select.err { border-color: #dc2626; animation: shake .3s; }
    @keyframes shake { 25% { transform: translateX(-4px); } 75% { transform: translateX(4px); } }
    .section { padding-top: 30px; scroll-margin-top: var(--tb-h, 118px); }
    .section-head { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; }
    .section-head::before { content: ''; width: 22px; height: 3px; border-radius: 2px; flex: none; background: var(--grad); }
    .section-head h2 { font-size: 22px; font-weight: 700; letter-spacing: -.015em; }
    .section-head .rule { flex: 1; height: 1px; background: color-mix(in srgb, var(--accent) 14%, transparent); }
    .section-head .n { font-size: 12px; color: var(--ink-3); font-weight: 500; white-space: nowrap; }

    .card-list { display: flex; flex-direction: column; gap: 10px; }
    .item {
      display: flex; gap: 14px; align-items: stretch;
      background: var(--glass);
      backdrop-filter: blur(20px) saturate(150%);
      -webkit-backdrop-filter: blur(20px) saturate(150%);
      border: 1px solid var(--glass-line);
      border-radius: var(--radius);
      padding: 12px;
      box-shadow: var(--shadow);
      cursor: pointer;
      transition: transform .2s cubic-bezier(.34,1.56,.64,1), border-color .16s, box-shadow .3s;
      opacity: 0; transform: translateY(10px);
    }
    .item.vis { opacity: 1; transform: none; }
    .item:hover { border-color: color-mix(in srgb, var(--accent) 30%, transparent); }
    .item.vis:hover { transform: translateY(-2px); box-shadow: var(--shadow-hover); }
    .item:active { transform: scale(.985); }
    .thumb {
      width: 86px; height: 86px; flex: none;
      border-radius: 12px;
      object-fit: cover;
      background: linear-gradient(110deg, var(--surface-2) 8%, var(--line) 18%, var(--surface-2) 33%);
      background-size: 200% 100%;
      animation: shimmer 1.4s linear infinite;
    }
    .thumb.loaded { animation: none; background: var(--surface-2); }
    @keyframes shimmer { to { background-position-x: -200%; } }
    .item-body { flex: 1; min-width: 0; display: flex; flex-direction: column; }
    .item-top { display: flex; justify-content: space-between; align-items: baseline; gap: 12px; }
    .item h3 { font-size: 15.5px; font-weight: 600; letter-spacing: -.01em; }
    .dots { flex: 1; border-bottom: 2px dotted var(--line); transform: translateY(-4px); min-width: 16px; }
    .price { font-size: 15.5px; font-weight: 700; color: var(--price); white-space: nowrap; font-variant-numeric: tabular-nums; }
    .item p {
      margin-top: 4px;
      font-size: 13px; color: var(--ink-2); line-height: 1.45;
      display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    }
    .qadd {
      margin-top: 8px;
      align-self: flex-start;
      display: inline-flex; align-items: center; gap: 5px;
      padding: 5px 12px;
      border: 1px solid color-mix(in srgb, var(--accent) 24%, transparent);
      background: var(--glass);
      color: var(--accent);
      border-radius: 999px;
      font: 600 12.5px 'Outfit', sans-serif;
      cursor: pointer;
      transition: all .18s;
    }
    .qadd:hover { border-color: var(--accent); background: var(--accent-soft); }
    .qadd:active { transform: scale(.95); }
    .qadd.added { background: var(--grad); border-color: transparent; color: #fff; box-shadow: var(--glow); }
    /* ---------- Duyuru bandı ---------- */
    .announce {
      background: var(--accent-soft);
      border-bottom: 1px solid color-mix(in srgb, var(--accent) 18%, transparent);
    }
    .announce-in { display: flex; align-items: center; gap: 9px; padding: 8px 0; }
    .announce-ic { flex: none; font-size: 14px; }
    .announce-txt { flex: 1; min-width: 0; font-size: 13px; font-weight: 600; color: var(--accent-dark); }
    html.dark .announce-txt { color: var(--accent); }
    .announce-x {
      flex: none; width: 26px; height: 26px;
      display: inline-flex; align-items: center; justify-content: center;
      border: none; background: none; border-radius: 50%;
      color: var(--accent); cursor: pointer; font-size: 13px;
    }
    .announce-x:hover { background: color-mix(in srgb, var(--accent) 14%, transparent); }

    /* ---------- Rozet + etiketler + tükendi ---------- */
    .item { position: relative; }
    .badge-pill {
      align-self: flex-start; margin-bottom: 5px;
      display: inline-flex; max-width: 100%;
      padding: 3px 9px; border-radius: 999px;
      font-size: 10px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase;
      color: #fff; background: var(--grad);
      box-shadow: var(--shadow);
      pointer-events: none;
      white-space: normal; line-height: 1.25;
    }
    .badge-pill.b-new { background: linear-gradient(135deg, #16a34a, #15803d); }
    .badge-pill.b-bestseller { background: linear-gradient(135deg, #d97706, #b45309); }
    .tag-row { margin-top: 4px; display: flex; flex-wrap: wrap; gap: 5px; font-size: 13px; line-height: 1; }
    .tag-row .tag-i { cursor: default; }
    .item.sold { opacity: .55; }
    .item.sold .thumb { filter: grayscale(.6); }
    .sold-txt { color: #dc2626 !important; font-weight: 700; }
    html.dark .sold-txt { color: #f87171 !important; }
    /* Kategori sunum saati dışı: ürünler soluk + tıklanamaz görünür */
    .item.timed-off:not(.sold) { opacity: .58; cursor: default; }
    .item.timed-off:not(.sold) .thumb { filter: grayscale(.55); }
    .unavail-txt { color: var(--accent); font-weight: 700; font-size: 12px; white-space: nowrap; }
    .cat-card-time { color: var(--accent) !important; font-weight: 700 !important; }
    /* Kategori başlığındaki "şu saatte sunulur" rozeti */
    .cat-time-badge {
      display: inline-flex; align-items: center; gap: 4px;
      font-size: 11.5px; font-weight: 700; line-height: 1;
      padding: 5px 10px; border-radius: 999px;
      color: var(--accent); background: var(--accent-soft);
      border: 1px solid color-mix(in srgb, var(--accent) 28%, transparent);
      white-space: nowrap; margin-left: 2px;
    }
    .sheet-tags { margin-top: 12px; display: flex; flex-wrap: wrap; gap: 6px; }
    .sheet-tags:empty { display: none; }
    .sheet-tags span {
      display: inline-flex; align-items: center; gap: 5px;
      padding: 4px 11px; border-radius: 999px;
      background: var(--accent-soft); color: var(--accent-dark);
      font-size: 12px; font-weight: 600;
    }
    html.dark .sheet-tags span { color: var(--accent); }

    /* ---------- Ürün seçenekleri (porsiyon / ekstra) ---------- */
    .opt-pills { margin-top: 9px; display: flex; flex-wrap: wrap; gap: 7px; }
    .opt-pill {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 7px 14px; border-radius: 999px;
      font: 600 13px 'Outfit', sans-serif;
      color: var(--ink-2);
      background: var(--glass);
      border: 1px solid color-mix(in srgb, var(--accent) 18%, transparent);
      cursor: pointer;
      transition: all .18s;
    }
    .opt-pill:active { transform: scale(.96); }
    .opt-pill.on { background: var(--grad); border-color: transparent; color: #fff; box-shadow: var(--glow); }
    .opt-pill .opt-diff { font-size: 11.5px; font-weight: 700; color: var(--price); font-variant-numeric: tabular-nums; }
    .opt-pill.on .opt-diff { color: rgb(255 255 255 / .85); }
    /* Sepet satırındaki küçük gri seçenek özeti */
    .cline-opts { display: block; margin-top: 1px; font-size: 12px; font-weight: 400; color: var(--ink-3); line-height: 1.35; }

    /* ---------- Besin değerleri / içindekiler / alerjen (yönetmelik) ---------- */
    .kcal-mini { margin-top: 3px; font-size: 12px; font-weight: 500; color: var(--ink-3); font-variant-numeric: tabular-nums; }
    .sheet-mini-head {
      margin-top: 16px;
      display: flex; align-items: center; gap: 8px;
      font-size: 11px; font-weight: 700;
      letter-spacing: .14em; text-transform: uppercase;
      color: var(--ink-3);
    }
    .sheet-mini-head::after { content: ''; flex: 1; height: 1px; background: var(--line); }
    .sheet-ing p { margin-top: 6px; font-size: 13.5px; color: var(--ink-2); line-height: 1.6; }
    .sheet-alg {
      margin-top: 14px;
      display: flex; align-items: flex-start; gap: 9px;
      padding: 10px 13px;
      border-radius: 12px;
      background: color-mix(in srgb, #f59e0b 10%, transparent);
      border: 1px solid color-mix(in srgb, #f59e0b 30%, transparent);
      font-size: 13px; line-height: 1.5;
      color: #92400e;
    }
    html.dark .sheet-alg { color: #fbbf24; background: color-mix(in srgb, #f59e0b 14%, transparent); }
    .sheet-alg .alg-ic { flex: none; font-size: 14px; line-height: 1.4; }
    .sheet-alg b { font-weight: 700; }
    .nutri-grid {
      margin-top: 8px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(72px, 1fr));
      gap: 7px;
    }
    .nu {
      background: var(--surface-2);
      border: 1px solid var(--line);
      border-radius: 12px;
      padding: 9px 4px 8px;
      text-align: center;
      min-width: 0;
    }
    .nu b { display: block; font-size: 15px; font-weight: 700; color: var(--ink); font-variant-numeric: tabular-nums; white-space: nowrap; }
    .nu span {
      display: block; margin-top: 1px;
      font-size: 10.5px; font-weight: 600;
      letter-spacing: .01em;
      color: var(--ink-3);
      overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
    }

    /* ---------- Etiket filtre çipleri ---------- */
    .fchips { display: flex; gap: 7px; margin-top: 9px; overflow-x: auto; scrollbar-width: none; padding-bottom: 2px; }
    .fchips::-webkit-scrollbar { display: none; }
    .fchip {
      flex: none; display: inline-flex; align-items: center; gap: 5px;
      padding: 6px 12px; border-radius: 999px;
      font: 600 12.5px 'Outfit', sans-serif;
      color: var(--ink-2);
      background: var(--glass);
      border: 1px solid color-mix(in srgb, var(--accent) 16%, transparent);
      cursor: pointer; white-space: nowrap;
      transition: all .18s;
    }
    .fchip:active { transform: scale(.96); }
    .fchip.on { background: var(--grad); border-color: transparent; color: #fff; box-shadow: var(--glow); }

    .no-result { display: none; text-align: center; padding: 60px 0 20px; }
    .no-result.show { display: block; }
    .no-result strong { display: block; font-size: 16px; }
    .no-result span { font-size: 13.5px; color: var(--ink-2); }

    /* ---------- Bottom sheet (ürün detayı + sepet) ---------- */
    .sheet-backdrop {
      position: fixed; inset: 0; z-index: 90;
      background: rgb(0 0 0 / .45);
      backdrop-filter: blur(3px);
      opacity: 0; pointer-events: none;
      transition: opacity .25s;
    }
    .sheet {
      position: fixed; left: 0; right: 0; bottom: 0; z-index: 95;
      max-width: 640px; margin: 0 auto;
      background: color-mix(in srgb, var(--surface) 92%, transparent);
      backdrop-filter: blur(24px) saturate(160%);
      -webkit-backdrop-filter: blur(24px) saturate(160%);
      border: 1px solid var(--glass-line);
      border-bottom: none;
      border-radius: 24px 24px 0 0;
      box-shadow: var(--shadow-lg);
      transform: translateY(105%);
      visibility: hidden;
      transition: transform .32s cubic-bezier(.32,.72,.25,1), visibility 0s .32s;
      max-height: 88dvh;
      display: flex; flex-direction: column;
      overflow: hidden;
      padding-bottom: env(safe-area-inset-bottom);
    }
    body.sheet-open #sheet,
    body.cart-open #cartSheet { transform: none; visibility: visible; transition: transform .32s cubic-bezier(.32,.72,.25,1); }
    body.sheet-open .sheet-backdrop,
    body.cart-open .sheet-backdrop { opacity: 1; pointer-events: auto; }
    body.orders-open #ordersSheet { transform: none; visibility: visible; transition: transform .32s cubic-bezier(.32,.72,.25,1); }
    body.orders-open .sheet-backdrop { opacity: 1; pointer-events: auto; }
    body.rate-open #rateSheet { transform: none; visibility: visible; transition: transform .32s cubic-bezier(.32,.72,.25,1); }
    body.rate-open .sheet-backdrop { opacity: 1; pointer-events: auto; }
    body.info-open #infoSheet { transform: none; visibility: visible; transition: transform .32s cubic-bezier(.32,.72,.25,1); }
    body.info-open .sheet-backdrop { opacity: 1; pointer-events: auto; }
    body.call-open #callSheet { transform: none; visibility: visible; transition: transform .32s cubic-bezier(.32,.72,.25,1); }
    body.call-open .sheet-backdrop { opacity: 1; pointer-events: auto; }
    body.sheet-open, body.cart-open, body.orders-open, body.rate-open, body.info-open, body.call-open { overflow: hidden; }
    /* Masa seçim (garson çağır) */
    .call-tables { display: grid; grid-template-columns: repeat(auto-fill, minmax(90px, 1fr)); gap: 10px; margin-top: 18px; }
    .call-table { padding: 16px 10px; border-radius: 14px; border: 1.5px solid var(--glass-line); background: var(--surface); color: var(--ink); font-family: inherit; font-size: 15px; font-weight: 700; cursor: pointer; transition: border-color .15s, background .15s, transform .1s; }
    .call-table:hover { border-color: var(--accent); }
    .call-table:active { transform: scale(.96); background: color-mix(in srgb, var(--accent) 8%, var(--surface)); }

    /* ---------- Puanlama (Google Yorum Kalkanı) ---------- */
    .rate-stars { display: flex; justify-content: center; gap: 8px; margin-top: 20px; }
    .rate-star {
      width: 52px; height: 52px; padding: 5px;
      border: none; background: none; cursor: pointer;
      color: var(--ink-3);
      transition: transform .16s cubic-bezier(.34,1.56,.64,1), color .16s;
    }
    .rate-star svg { width: 100%; height: 100%; fill: none; stroke: currentColor; stroke-width: 1.6; stroke-linejoin: round; transition: fill .16s, stroke .16s; }
    .rate-star.on { color: #f59e0b; transform: scale(1.06); }
    .rate-star.on svg { fill: #f59e0b; stroke: #f59e0b; }
    .rate-star:active { transform: scale(.88); }
    .rate-done { text-align: center; padding: 6px 0 2px; }
    .rate-done .rate-big-stars { display: flex; justify-content: center; gap: 5px; margin-bottom: 14px; }
    .rate-done .rate-big-stars svg { width: 30px; height: 30px; fill: #f59e0b; stroke: #f59e0b; stroke-width: 1.6; stroke-linejoin: round; }
    .rate-done h3 { font-size: 22px; font-weight: 700; letter-spacing: -.015em; }
    .rate-done .rate-msg { margin-top: 10px; font-size: 14.5px; color: var(--ink-2); line-height: 1.6; }
    .rate-google-btn { display: flex; align-items: center; justify-content: center; gap: 8px; text-decoration: none; }
    /* İkincil bahşiş butonu (teşekkür ekranı) — çerçeveli, dolgusuz */
    .rate-tip-btn:hover { background: var(--accent-soft); transform: translateY(-1px); }
    .rate-tip-btn:active { transform: scale(.985); }
    .ord-card { border: 1px solid var(--glass-line); border-radius: 1rem; padding: 14px; margin-bottom: 12px; background: var(--glass); box-shadow: var(--shadow); }
    .ord-head { display: flex; align-items: baseline; gap: 8px; flex-wrap: wrap; font-size: 13px; color: var(--ink-2); }
    .ord-head b { font-size: 15px; color: var(--ink); }
    .ord-badge { padding: 2px 9px; border-radius: 999px; background: color-mix(in srgb, var(--accent) 12%, transparent); color: var(--accent); font-weight: 600; font-size: 12px; }
    .ord-items { margin-top: 8px; font-size: 13.5px; color: var(--ink-2); line-height: 1.6; }
    .ord-total { margin-top: 6px; font-weight: 700; color: var(--accent); font-size: 14.5px; display: flex; justify-content: space-between; }
    .tline { display: flex; align-items: center; margin-top: 14px; }
    .tline .st { flex: 1; text-align: center; position: relative; font-size: 10.5px; color: var(--ink-3); font-weight: 600; }
    .tline .st .ic { width: 26px; height: 26px; margin: 0 auto 4px; border-radius: 50%; border: 2px solid var(--line); background: var(--surface); display: flex; align-items: center; justify-content: center; color: var(--ink-3); font-size: 12px; position: relative; z-index: 1; }
    .tline .st::before { content: ''; position: absolute; top: 13px; inset-inline-start: -50%; width: 100%; height: 2px; background: var(--line); }
    .tline .st:first-child::before { display: none; }
    .tline .st.on { color: var(--accent); }
    .tline .st.on .ic { border-color: var(--accent); background: var(--accent); color: #fff; }
    .tline .st.on::before { background: var(--accent); }
    .tline .st.cur .ic { box-shadow: 0 0 0 4px color-mix(in srgb, var(--accent) 18%, transparent); animation: pulse 1.6s ease infinite; }
    .ord-cancel { margin-top: 12px; text-align: center; font-size: 13px; font-weight: 700; color: #dc2626; }
    .ord-empty { text-align: center; padding: 30px 10px; color: var(--ink-2); font-size: 14px; }
    .sheet-grip { width: 40px; height: 4px; border-radius: 2px; background: var(--line); margin: 10px auto 0; flex: none; }
    .sheet-scroll { overflow-y: auto; flex: 1; min-height: 0; }
    /* Sabit alt aksiyon barı — "Sepete Ekle" her zaman görünür (mobilde aşağıda kalmaz) */
    .sheet-foot {
      flex: none;
      padding: 12px 22px calc(12px + env(safe-area-inset-bottom));
      border-top: 1px solid var(--glass-line);
      background: color-mix(in srgb, var(--surface) 96%, transparent);
      backdrop-filter: blur(24px) saturate(160%);
      -webkit-backdrop-filter: blur(24px) saturate(160%);
    }
    .sheet-foot .sheet-order { margin-top: 0; }
    .sheet-img { width: 100%; aspect-ratio: 16 / 10; object-fit: cover; display: block; }
    .sheet-img.none { display: none; }
    .sheet-body { padding: 18px 22px 26px; }
    .sheet-cat {
      display: inline-flex; align-items: center; gap: 10px;
      font-size: 11.5px; font-weight: 700;
      letter-spacing: .16em; text-transform: uppercase;
      color: var(--accent);
    }
    .sheet-cat:empty { display: none; }
    .sheet-cat::after { content: ''; width: 24px; height: 1px; background: color-mix(in srgb, var(--accent) 40%, transparent); }
    .sheet-top { display: flex; justify-content: space-between; align-items: baseline; gap: 14px; margin-top: 6px; }
    .sheet-top h3 { font-size: 22px; font-weight: 700; letter-spacing: -.01em; }
    .sheet-price { font-size: 20px; font-weight: 700; color: var(--price); white-space: nowrap; font-variant-numeric: tabular-nums; }
    .sheet-desc { margin-top: 10px; font-size: 14.5px; color: var(--ink-2); line-height: 1.65; }
    .sheet-close {
      position: absolute; top: 14px; inset-inline-end: 14px;
      width: 34px; height: 34px;
      display: flex; align-items: center; justify-content: center;
      background: rgb(0 0 0 / .4); color: #fff;
      border: none; border-radius: 50%; cursor: pointer;
      backdrop-filter: blur(4px);
    }
    .sheet-order { display: flex; gap: 12px; margin-top: 20px; }
    .qty {
      display: inline-flex; align-items: center;
      border: 1px solid color-mix(in srgb, var(--accent) 16%, transparent);
      border-radius: 1rem;
      background: var(--surface-2);
      overflow: hidden;
      flex: none;
    }
    .qty button {
      width: 42px; height: 46px;
      border: none; background: none;
      font-size: 20px; color: var(--ink);
      cursor: pointer;
      transition: background .15s;
    }
    .qty button:active { background: var(--line); }
    .qty span { min-width: 34px; text-align: center; font-weight: 700; font-size: 15px; font-variant-numeric: tabular-nums; }
    .add-btn {
      flex: 1;
      display: inline-flex; align-items: center; justify-content: center; gap: 8px;
      height: 46px;
      background: var(--grad);
      color: #fff;
      border: none; border-radius: 1rem;
      font: 600 15px 'Outfit', sans-serif;
      cursor: pointer;
      box-shadow: var(--glow);
      transition: transform .2s cubic-bezier(.34,1.56,.64,1), box-shadow .3s;
    }
    .add-btn:hover { transform: translateY(-1px); box-shadow: var(--glow-lg); }
    .add-btn:active { transform: scale(.98); }

    /* ---------- Sepet ---------- */
    .cart-fab {
      position: fixed;
      bottom: calc(18px + env(safe-area-inset-bottom));
      inset-inline-end: 18px;
      z-index: 80;
      display: none;
      align-items: center; gap: 10px;
      padding: 13px 19px;
      background: var(--grad);
      color: #fff;
      border: none; border-radius: 999px;
      box-shadow: var(--glow-lg);
      font: 600 14.5px 'Outfit', sans-serif;
      cursor: pointer;
      transition: transform .2s cubic-bezier(.34,1.56,.64,1), box-shadow .3s;
    }
    .cart-fab.show { display: inline-flex; animation: fabIn .28s cubic-bezier(.32,.72,.25,1); }
    .cart-fab:hover { transform: translateY(-2px); }
    .cart-fab:active { transform: scale(.96); }
    @keyframes fabIn { from { opacity: 0; transform: translateY(16px) scale(.9); } }
    .cart-fab svg { width: 18px; height: 18px; }
    .cart-count {
      background: #fff; color: var(--accent);
      border-radius: 999px;
      min-width: 22px; height: 22px;
      display: inline-flex; align-items: center; justify-content: center;
      padding: 0 6px;
      font-size: 12.5px; font-weight: 700;
      font-variant-numeric: tabular-nums;
    }
    .cart-body { padding: 16px 22px calc(26px + env(safe-area-inset-bottom)); }
    .cart-title { display: flex; align-items: center; gap: 11px; font-size: 21px; font-weight: 700; letter-spacing: -.015em; }
    .cart-title::before { content: ''; width: 18px; height: 3px; border-radius: 2px; flex: none; background: var(--grad); }
    .cart-lines { margin-top: 10px; display: flex; flex-direction: column; }
    .cline { display: flex; align-items: center; gap: 10px; padding: 12px 0; border-bottom: 1px solid var(--line); }
    .cline-name { flex: 1; min-width: 0; font-size: 14.5px; font-weight: 600; }
    .cline-name small { display: block; margin-top: 2px; font-size: 13px; font-weight: 700; color: var(--price); font-variant-numeric: tabular-nums; }
    .qty.sm button { width: 30px; height: 34px; font-size: 17px; }
    .qty.sm span { min-width: 26px; font-size: 14px; }
    .cline-del {
      width: 32px; height: 32px; flex: none;
      display: inline-flex; align-items: center; justify-content: center;
      border: none; background: none;
      color: var(--ink-3);
      border-radius: 8px;
      cursor: pointer;
      transition: color .15s, background .15s;
    }
    .cline-del:hover { color: #dc2626; background: var(--surface-2); }
    .cart-empty { display: none; padding: 34px 0; text-align: center; color: var(--ink-2); font-size: 14px; }
    .cart-empty.show { display: block; }
    /* ---------- Sepet önerileri (yanında iyi gider) ---------- */
    .upsell { margin-top: 14px; }
    .upsell[hidden] { display: none; }
    .upsell-head {
      font-size: 11px; font-weight: 700;
      letter-spacing: .08em; text-transform: uppercase;
      color: var(--ink-2);
      margin-bottom: 8px;
    }
    .upsell-list { display: flex; gap: 8px; overflow-x: auto; padding-bottom: 2px; scrollbar-width: none; }
    .upsell-list::-webkit-scrollbar { display: none; }
    .upsell-card {
      flex: 1 1 0; min-width: 0;
      display: flex; align-items: center; gap: 8px;
      padding: 8px 9px;
      background: var(--glass);
      border: 1px solid color-mix(in srgb, var(--accent) 16%, transparent);
      border-radius: 14px;
      animation: fabIn .28s cubic-bezier(.32,.72,.25,1);
    }
    .upsell-card img {
      width: 38px; height: 38px; flex: none;
      object-fit: cover; border-radius: 10px;
    }
    .upsell-meta { flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 1px; }
    .upsell-name {
      font-size: 12.5px; font-weight: 600; color: var(--ink);
      overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
    }
    .upsell-price { font-size: 12px; font-weight: 700; color: var(--price); font-variant-numeric: tabular-nums; }
    .upsell-add {
      width: 32px; height: 32px; flex: none;
      display: inline-flex; align-items: center; justify-content: center;
      border: none; border-radius: 10px;
      background: var(--grad); color: #fff;
      cursor: pointer;
      transition: transform .18s cubic-bezier(.34,1.56,.64,1);
    }
    .upsell-add:hover { transform: translateY(-1px); }
    .upsell-add:active { transform: scale(.92); }
    .cart-note { margin-top: 14px; }
    .cart-note textarea {
      width: 100%;
      min-height: 62px;
      resize: vertical;
      padding: 10px 13px;
      font: inherit; font-size: 14px;
      color: var(--ink);
      background: var(--glass);
      border: 1px solid color-mix(in srgb, var(--accent) 16%, transparent);
      border-radius: 1rem;
      outline: none;
      transition: border-color .15s, box-shadow .15s;
    }
    .cart-note textarea:focus { border-color: color-mix(in srgb, var(--accent) 70%, transparent); box-shadow: var(--ring); }
    .cart-note textarea::placeholder { color: var(--ink-3); }
    .cart-total { display: flex; justify-content: space-between; margin-top: 16px; font-size: 16px; font-weight: 700; }
    .cart-total span:last-child { color: var(--price); font-variant-numeric: tabular-nums; }
    .cart-send {
      margin-top: 14px;
      width: 100%; height: 50px;
      background: var(--grad);
      color: #fff;
      border: none; border-radius: 1rem;
      font: 600 15.5px 'Outfit', sans-serif;
      cursor: pointer;
      box-shadow: var(--glow);
      transition: transform .2s cubic-bezier(.34,1.56,.64,1), box-shadow .3s;
    }
    .cart-send:hover:not(:disabled) { transform: translateY(-1px); box-shadow: var(--glow-lg); }
    .cart-send:active:not(:disabled) { transform: scale(.985); }
    .cart-send:disabled { opacity: .55; cursor: default; box-shadow: none; }

    /* ---------- Sipariş onayı ---------- */
    .confirm {
      position: fixed; inset: 0; z-index: 220;
      display: flex; align-items: center; justify-content: center;
      text-align: center; padding: 24px;
      background: color-mix(in srgb, var(--bg) 90%, transparent);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      opacity: 0; pointer-events: none;
      transition: opacity .3s;
    }
    .confirm.show { opacity: 1; pointer-events: auto; }
    .tick { width: 96px; height: 96px; }
    .tick circle {
      fill: none; stroke: var(--accent); stroke-width: 2.5;
      stroke-dasharray: 166; stroke-dashoffset: 166;
    }
    .tick path {
      fill: none; stroke: var(--accent); stroke-width: 3.2; stroke-linecap: round; stroke-linejoin: round;
      stroke-dasharray: 44; stroke-dashoffset: 44;
    }
    .confirm.show .tick circle { animation: dash .65s ease forwards; }
    .confirm.show .tick path { animation: dash .38s .55s ease forwards; }
    @keyframes dash { to { stroke-dashoffset: 0; } }
    .confirm h3 { margin-top: 18px; font-size: 26px; font-weight: 700; letter-spacing: -.02em; }
    .confirm p { margin-top: 8px; font-size: 14.5px; color: var(--ink-2); }
    .confirm .ono {
      display: inline-block; margin-top: 16px;
      padding: 7px 16px;
      background: var(--accent-soft); color: var(--accent);
      border: 1px solid color-mix(in srgb, var(--accent) 25%, transparent);
      border-radius: 999px;
      font-size: 13.5px; font-weight: 700;
      font-variant-numeric: tabular-nums;
    }

    /* ---------- Sipariş takip çubuğu ---------- */
    .track {
      position: fixed;
      bottom: calc(18px + env(safe-area-inset-bottom));
      inset-inline-start: 18px;
      z-index: 79;
      display: none;
      align-items: center; gap: 9px;
      max-width: 60vw;
      padding: 10px 15px;
      background: var(--glass);
      backdrop-filter: blur(20px) saturate(150%);
      -webkit-backdrop-filter: blur(20px) saturate(150%);
      border: 1px solid var(--glass-line);
      border-radius: 999px;
      box-shadow: var(--shadow-hover);
      font-size: 13px; font-weight: 500;
      color: var(--ink-2);
      white-space: nowrap;
    }
    .track.show { display: inline-flex; animation: fabIn .28s cubic-bezier(.32,.72,.25,1); }
    .track .dot { width: 8px; height: 8px; flex: none; border-radius: 50%; background: var(--accent); animation: pulse 1.6s ease infinite; }
    @keyframes pulse { 50% { opacity: .3; } }
    .track b { color: var(--accent); font-weight: 700; }

    /* ---------- Hoşgeldin karşılaması ---------- */
    .welcome {
      position: fixed; inset: 0; z-index: 300; overflow: hidden;
      display: flex; align-items: center; justify-content: center;
      text-align: center; padding: 24px;
      background:
        radial-gradient(1000px 520px at 50% -180px, var(--accent-soft), transparent),
        var(--bg);
      opacity: 0; pointer-events: none;
      transition: opacity .45s ease;
      overflow: hidden;
    }
    .welcome::before, .welcome::after {
      content: '';
      position: absolute;
      border-radius: 50%;
      filter: blur(90px);
      pointer-events: none;
    }
    .welcome::before {
      width: 420px; height: 420px;
      top: -120px; left: -100px;
      background: radial-gradient(circle, var(--accent) 0%, transparent 65%);
      opacity: .16;
    }
    .welcome::after {
      width: 460px; height: 460px;
      bottom: -160px; right: -120px;
      background: radial-gradient(circle, color-mix(in srgb, var(--accent) 70%, #ffb066) 0%, transparent 65%);
      opacity: .12;
    }
    .welcome.show { opacity: 1; pointer-events: auto; }
    .welcome-inner { position: relative; max-width: 420px; }
    .welcome .logo { width: 104px; height: 104px; font-size: 42px; }
    .welcome-hi { margin-top: 24px; }
    .welcome h2 { margin-top: 14px; font-size: clamp(30px, 8vw, 40px); font-weight: 800; letter-spacing: -.025em; line-height: 1.08; }
    .welcome h2 .hand-accent { padding: 0 .08em; }
    .welcome-msg { margin-top: 16px; font-size: 15px; color: var(--ink-2); line-height: 1.65; }
    .welcome .table-badge { margin-top: 20px; font-size: 13.5px; padding: 8px 16px; }
    .welcome-start {
      display: inline-flex; align-items: center; gap: 8px;
      margin-top: 28px;
      padding: 14px 32px;
      background: var(--grad);
      color: #fff;
      border: none; border-radius: 1rem;
      font: 600 15px 'Outfit', sans-serif;
      cursor: pointer;
      box-shadow: var(--glow);
      transition: transform .2s cubic-bezier(.34,1.56,.64,1), box-shadow .3s;
    }
    .welcome-start:hover { transform: translateY(-2px); box-shadow: var(--glow-lg); }
    .welcome-start:active { transform: scale(.97); }

    /* ---------- Alt bilgi ---------- */
    footer {
      border-top: 1px solid var(--glass-line);
      background: color-mix(in srgb, var(--surface) 72%, transparent);
      backdrop-filter: blur(20px) saturate(150%);
      -webkit-backdrop-filter: blur(20px) saturate(150%);
      padding: 30px 0 34px;
      text-align: center;
    }
    .f-name { font-size: 19px; font-weight: 800; letter-spacing: -.02em; }
    .f-tag { margin-top: 3px; font-size: 13.5px; color: var(--ink-2); }
    .f-links { margin-top: 14px; display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; }
    footer .copy { margin-top: 18px; font-size: 12px; color: var(--ink-3); }
    footer .powered { margin-top: 5px; font-size: 11.5px; color: var(--ink-3); }
    footer .powered a { color: var(--accent); font-weight: 600; text-decoration: none; }
    footer .powered a:hover { text-decoration: underline; }

    /* ---------- İşletme profili bölümleri (hakkımızda / saatler / IBAN / aksiyon) ---------- */
    .biz { max-width: 640px; margin: 8px auto 0; padding: 0 18px; display: flex; flex-direction: column; gap: 14px; }
    .biz-card {
      background: var(--glass);
      border: 1px solid var(--glass-line);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      backdrop-filter: blur(20px) saturate(150%);
      -webkit-backdrop-filter: blur(20px) saturate(150%);
      padding: 18px 18px 20px;
      text-align: left;
    }
    [dir="rtl"] .biz-card { text-align: right; }
    .biz-head { display: flex; align-items: center; gap: 9px; margin-bottom: 12px; }
    .biz-head svg { width: 18px; height: 18px; color: var(--accent); flex: none; }
    .biz-head h3 { font-size: 15.5px; font-weight: 800; letter-spacing: -.01em; color: var(--ink); margin: 0; }
    .biz-about { font-size: 14px; line-height: 1.65; color: var(--ink-2); }
    .biz-status {
      margin-left: auto; display: inline-flex; align-items: center; gap: 6px;
      padding: 4px 11px; border-radius: 999px; font-size: 12px; font-weight: 700; white-space: nowrap;
    }
    [dir="rtl"] .biz-status { margin-left: 0; margin-right: auto; }
    .biz-status .dot { width: 7px; height: 7px; border-radius: 50%; flex: none; }
    .biz-status.open { background: color-mix(in srgb, #16a34a 14%, transparent); color: #15803d; }
    html.dark .biz-status.open { color: #4ade80; }
    .biz-status.open .dot { background: #22c55e; box-shadow: 0 0 0 3px color-mix(in srgb, #22c55e 25%, transparent); }
    .biz-status.closed { background: color-mix(in srgb, var(--ink-3) 18%, transparent); color: var(--ink-2); }
    .biz-status.closed .dot { background: var(--ink-3); }
    .biz-hours { display: flex; flex-direction: column; gap: 1px; }
    .biz-hours .row {
      display: flex; justify-content: space-between; align-items: center; gap: 12px;
      padding: 8px 2px; font-size: 13.5px; color: var(--ink-2);
      border-bottom: 1px solid color-mix(in srgb, var(--glass-line) 60%, transparent);
    }
    .biz-hours .row:last-child { border-bottom: 0; }
    .biz-hours .row .d { font-weight: 500; }
    .biz-hours .row .h { font-variant-numeric: tabular-nums; letter-spacing: .01em; }
    .biz-hours .row.closed .h { color: var(--ink-3); }
    .biz-hours .row.today { color: var(--accent); }
    .biz-hours .row.today .d, .biz-hours .row.today .h { font-weight: 800; color: var(--accent); }
    .biz-iban-name { font-size: 13px; color: var(--ink-2); margin-bottom: 6px; }
    .biz-iban-num {
      font-family: 'SFMono-Regular', ui-monospace, 'Menlo', 'Consolas', monospace;
      font-size: 14.5px; font-weight: 600; letter-spacing: .04em; color: var(--ink);
      word-break: break-all; line-height: 1.5; margin-bottom: 14px;
    }
    .biz-copy {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 11px 18px; border-radius: 12px; border: 0; cursor: pointer;
      background: var(--grad); color: #fff; font: 700 14px 'Outfit', sans-serif;
      box-shadow: var(--shadow); transition: transform .15s, box-shadow .2s, opacity .2s;
    }
    .biz-copy svg { width: 16px; height: 16px; }
    .biz-copy:hover { transform: translateY(-1px); box-shadow: var(--shadow-hover); }
    .biz-copy:active { transform: scale(.97); }
    .biz-copy.ok { background: color-mix(in srgb, #16a34a 92%, #000); }
    .biz-actions { max-width: 640px; margin: 4px auto 0; padding: 0 18px; display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    .biz-act {
      display: flex; align-items: center; justify-content: center; gap: 9px;
      padding: 15px 12px; border-radius: 14px; text-decoration: none;
      background: var(--glass); border: 1px solid color-mix(in srgb, var(--accent) 22%, transparent);
      color: var(--accent); font: 700 14.5px 'Outfit', sans-serif;
      box-shadow: var(--shadow); transition: transform .15s, box-shadow .2s, background .2s;
    }
    .biz-act svg { width: 19px; height: 19px; flex: none; }
    .biz-act:hover { transform: translateY(-2px); box-shadow: var(--shadow-hover); background: var(--accent-soft); }
    .biz-act:active { transform: scale(.97); }
    .biz-act.wa { color: #16a34a; border-color: color-mix(in srgb, #16a34a 30%, transparent); }
    html.dark .biz-act.wa { color: #4ade80; }
    .biz-act.wa:hover { background: color-mix(in srgb, #16a34a 12%, transparent); }
    .biz-act.solo { grid-column: 1 / -1; }
    /* İşletme bilgisi alt-sheet içinde (cart-body kenar boşluğu verir) */
    #infoSheet .biz { max-width: none; margin: 4px 0 0; padding: 0; }
    #infoSheet .biz-actions { max-width: none; margin: 14px 0 0; padding: 0; }
    #infoSheet .cart-title { margin-bottom: 4px; }

    .empty { text-align: center; padding: 80px 18px; }
    .empty .logo { width: 72px; height: 72px; font-size: 30px; }
    .empty strong { display: block; margin-top: 18px; font-size: 18px; }
    .empty span { font-size: 14px; color: var(--ink-2); }

    @media (prefers-reduced-motion: reduce) {
      * { transition: none !important; animation: none !important; }
      .item { opacity: 1; transform: none; }
      html { scroll-behavior: auto; }
    }
    @media (min-width: 560px) {
      .thumb { width: 104px; height: 104px; }
      .item { padding: 14px; }
    }
    /* ============ MENÜ TASARIMLARI (list | grid | showcase) ============ */

    /* — IZGARA (grid): kategori kartları → tıkla → o kategori — */
    .tpl-grid .search-box, .tpl-grid #fchips, .tpl-grid .tabs { display: none; }
    .cat-grid { display: none; grid-template-columns: 1fr 1fr; gap: 13px; padding-top: 16px; padding-bottom: 20px; }
    .tpl-grid .cat-grid { display: grid; }
    body.cat-open .cat-grid { display: none; }
    .cat-card {
      display: flex; flex-direction: column; text-align: left; border: 1px solid var(--glass-line);
      background: var(--glass); border-radius: 18px; overflow: hidden; box-shadow: var(--shadow);
      cursor: pointer; padding: 0; position: relative; transition: transform .2s cubic-bezier(.34,1.56,.64,1), box-shadow .3s;
    }
    .cat-card:hover { box-shadow: var(--shadow-hover); transform: translateY(-2px); }
    .cat-card:active { transform: scale(.98); }
    .cat-card-img { display: block; width: 100%; aspect-ratio: 4 / 3; background-size: cover; background-position: center; background-color: var(--surface-2); }
    .cat-card-img.none { background: var(--grad); opacity: .9; }
    .cat-card-body { padding: 11px 13px 14px; }
    .cat-card-body b { display: block; font-size: 15px; font-weight: 700; color: var(--ink); letter-spacing: -.01em; }
    .cat-card-body small { color: var(--ink-3); font-size: 12px; }
    .cat-card-go { position: absolute; right: 12px; bottom: 13px; color: var(--accent); font-size: 22px; font-weight: 700; line-height: 1; }
    .tpl-grid .section { display: none; padding-top: 6px; }
    .tpl-grid .section.active { display: block; }
    .tpl-grid .item { opacity: 1; transform: none; } /* gizli section'da observer tetiklenmez */
    .tpl-grid .section-head { display: none; }
    .cat-back { display: none; align-items: center; gap: 12px; padding: 16px 0 2px; }
    body.cat-open .cat-back { display: flex; }
    #catBackBtn { background: color-mix(in srgb, var(--accent) 10%, transparent); color: var(--accent); border: 0; border-radius: 999px; padding: 8px 15px; font-weight: 700; cursor: pointer; font-size: 14px; font-family: inherit; }
    #catBackBtn:active { transform: scale(.97); }
    .cat-back-title { font-weight: 700; font-size: 19px; color: var(--ink); letter-spacing: -.015em; }

    /* — VITRIN (showcase): tek sütun, tam genişlik büyük görsel — */
    .tpl-showcase .card-list { gap: 20px; }
    .tpl-showcase .item { flex-direction: column; gap: 0; padding: 0; align-items: stretch; overflow: hidden; }
    .tpl-showcase .thumb { width: 100%; height: auto; aspect-ratio: 16 / 10; border-radius: 0; }
    .tpl-showcase .item-body { padding: 15px 17px 17px; }
    .tpl-showcase .item h3 { font-size: 18px; }
    .tpl-showcase .item p { font-size: 14px; }
    .tpl-showcase .qadd { align-self: flex-start; }

    /* — Öne çıkanlar: Instagram STORY tarzı halka şeridi (hero altında) — */
    .stories { margin-top: 16px; }
    .stories-head { display: flex; align-items: center; gap: 7px; font-weight: 700; font-size: 16px; color: var(--ink); margin-bottom: 10px; letter-spacing: -.01em; }
    .stories-head svg { width: 18px; height: 18px; color: var(--accent); }
    .stories-row { display: flex; gap: 14px; overflow-x: auto; scrollbar-width: none; padding: 2px 18px 8px; }
    .stories-row::-webkit-scrollbar { display: none; }
    .story-av { flex: none; width: 74px; display: flex; flex-direction: column; align-items: center; gap: 6px; background: none; border: 0; padding: 0; cursor: pointer; font-family: inherit; -webkit-tap-highlight-color: transparent; }
    .story-av:active { transform: scale(.94); }
    .story-av-ring {
      width: 70px; height: 70px; border-radius: 50%; padding: 3px; position: relative;
      background:
        conic-gradient(from 210deg,
          color-mix(in srgb, var(--accent) 92%, #fff) 0%,
          var(--accent) 30%,
          var(--accent-dark) 60%,
          color-mix(in srgb, var(--accent) 75%, #f59e0b) 85%,
          color-mix(in srgb, var(--accent) 92%, #fff) 100%);
      box-shadow: 0 6px 16px -6px color-mix(in srgb, var(--accent) 45%, transparent);
      transition: transform .2s cubic-bezier(.34,1.56,.64,1);
    }
    .story-av-ring::before { content: ''; position: absolute; inset: 3px; border-radius: 50%; background: var(--bg); }
    .story-av-img {
      position: relative; width: 100%; height: 100%; border-radius: 50%; overflow: hidden;
      background-size: cover; background-position: center; background-color: var(--surface-2);
      border: 2px solid var(--bg);
      display: flex; align-items: center; justify-content: center;
    }
    .story-av-img.none { background: var(--grad); color: #fff; font-family: 'Sora', sans-serif; font-weight: 800; font-size: 24px; }
    .story-av-name { font-size: 11.5px; font-weight: 600; color: var(--ink-2); max-width: 74px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; text-align: center; }
    body.cat-open .stories { display: none; } /* ızgara drill-down'da gizle */

    /* — Tam ekran STORY VIEWER — */
    body.story-open { overflow: hidden; }
    .story-viewer {
      position: fixed; inset: 0; z-index: 200; background: #0b0a09;
      display: none; flex-direction: column;
      opacity: 0; transition: opacity .22s ease;
      touch-action: pan-y;
    }
    .story-viewer.open { display: flex; opacity: 1; }
    .story-stage { position: absolute; inset: 0; overflow: hidden; }
    .story-slide {
      position: absolute; inset: 0;
      background-size: cover; background-position: center; background-color: #0b0a09;
      display: flex; align-items: flex-end;
    }
    .story-slide.none { background: var(--grad); }
    .story-slide.none .story-ph { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; font-family: 'Sora', sans-serif; font-weight: 800; font-size: 120px; color: rgba(255,255,255,.28); }
    .story-slide::after {
      content: ''; position: absolute; inset: 0; pointer-events: none;
      background: linear-gradient(to bottom, rgba(0,0,0,.42) 0%, rgba(0,0,0,0) 22%, rgba(0,0,0,0) 46%, rgba(0,0,0,.78) 100%);
    }
    /* İlerleme çubukları */
    .story-bars { position: absolute; top: 0; left: 0; right: 0; z-index: 5; display: flex; gap: 4px; padding: calc(10px + env(safe-area-inset-top, 0px)) 12px 0; }
    .story-bar { flex: 1; height: 3px; border-radius: 3px; background: rgba(255,255,255,.32); overflow: hidden; }
    .story-bar > i { display: block; height: 100%; width: 0; border-radius: 3px; background: #fff; }
    .story-bar.done > i { width: 100%; }
    .story-bar.active > i { width: 100%; transition: width linear; }
    /* Üst bar: kapat + marka */
    .story-top { position: absolute; top: calc(20px + env(safe-area-inset-top, 0px)); left: 0; right: 0; z-index: 6; display: flex; align-items: center; justify-content: space-between; padding: 0 16px; }
    .story-brand { display: flex; align-items: center; gap: 8px; color: #fff; font-family: 'Sora', sans-serif; font-weight: 700; font-size: 13.5px; letter-spacing: -.01em; text-shadow: 0 1px 8px rgba(0,0,0,.5); }
    .story-brand .story-tag { font-size: 10px; font-weight: 700; background: var(--accent); padding: 2px 8px; border-radius: 999px; box-shadow: 0 2px 8px rgba(0,0,0,.4); }
    .story-x { flex: none; width: 38px; height: 38px; border-radius: 50%; border: 0; background: rgba(0,0,0,.32); color: #fff; font-size: 18px; cursor: pointer; display: flex; align-items: center; justify-content: center; -webkit-tap-highlight-color: transparent; }
    .story-x:active { transform: scale(.9); }
    /* Dokunma bölgeleri (önceki/sonraki) */
    .story-nav { position: absolute; inset: 0; z-index: 3; display: flex; }
    .story-nav .story-prev { flex: 0 0 33%; }
    .story-nav .story-next { flex: 1; }
    /* Alt içerik bloğu */
    .story-info { position: relative; z-index: 4; width: 100%; margin-top: auto; padding: 0 22px calc(28px + env(safe-area-inset-bottom, 0px)); color: #fff; pointer-events: none; }
    .story-info > * { pointer-events: auto; }
    .story-info .s-badge { display: inline-block; font-size: 11px; font-weight: 700; background: var(--accent); color: #fff; padding: 3px 10px; border-radius: 999px; margin-bottom: 10px; box-shadow: 0 4px 14px -4px rgba(0,0,0,.6); }
    .story-info h3 { font-family: 'Sora', sans-serif; font-weight: 800; font-size: 26px; line-height: 1.12; letter-spacing: -.02em; text-shadow: 0 2px 12px rgba(0,0,0,.55); }
    .story-info .s-price { margin-top: 6px; font-weight: 700; font-size: 18px; color: #fff; text-shadow: 0 2px 10px rgba(0,0,0,.55); }
    .story-info .s-desc { margin-top: 8px; font-size: 13.5px; line-height: 1.4; color: rgba(255,255,255,.86); max-width: 30em; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; text-shadow: 0 1px 8px rgba(0,0,0,.5); }
    .story-add {
      margin-top: 16px; display: inline-flex; align-items: center; gap: 8px;
      background: var(--grad); color: #fff; border: 0; border-radius: 14px;
      font-family: inherit; font-weight: 700; font-size: 15px; padding: 13px 22px; cursor: pointer;
      box-shadow: var(--glow); -webkit-tap-highlight-color: transparent;
      transition: transform .16s cubic-bezier(.34,1.56,.64,1);
    }
    .story-add svg { width: 18px; height: 18px; }
    .story-add:active { transform: scale(.96); }
    .story-add.added { background: #16a34a; box-shadow: 0 10px 26px -8px rgba(22,163,74,.55); }
    @media (prefers-reduced-motion: reduce) { .story-viewer, .story-av-ring, .story-add { transition: none; } }

    /* — Alt sabit bar (burgerlab tarzı) — her zaman görünür (sipariş kapalı olsa da Bilgi/Menü için) — */
    .bottombar {
      display: grid; align-items: center;
      position: fixed; left: 0; right: 0; bottom: 0; z-index: 86;
      width: 100vw; max-width: 100vw; box-sizing: border-box;
      background: color-mix(in srgb, var(--surface) 94%, transparent);
      backdrop-filter: blur(18px) saturate(160%); -webkit-backdrop-filter: blur(18px) saturate(160%);
      border-top: 1px solid var(--glass-line);
      padding: 7px 4px calc(7px + env(safe-area-inset-bottom, 0px));
      box-shadow: 0 -8px 30px -14px rgba(0,0,0,.28);
    }
    .bb-item { min-width: 0; display: flex; flex-direction: column; align-items: center; gap: 3px; background: none; border: 0; cursor: pointer; color: var(--ink-3); font-family: inherit; font-size: 10.5px; font-weight: 600; padding: 4px 2px; transition: color .15s; }
    .bb-item span { max-width: 100%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; letter-spacing: -.01em; }
    .bb-item svg { width: 22px; height: 22px; }
    .bb-item:active { transform: scale(.93); }
    .bb-item:hover { color: var(--accent); }
    .bb-cart { position: relative; justify-self: center; display: inline-flex; align-items: center; justify-content: center; width: 58px; height: 58px; margin-top: -26px; border-radius: 50%; background: var(--grad); color: #fff; border: 4px solid var(--bg); cursor: pointer; box-shadow: var(--glow); transition: transform .18s cubic-bezier(.34,1.56,.64,1); }
    .bb-cart svg { width: 25px; height: 25px; }
    .bb-cart:active { transform: scale(.94); }
    .bb-badge { position: absolute; top: -3px; right: -3px; min-width: 21px; height: 21px; padding: 0 5px; border-radius: 11px; background: #fff; color: var(--accent); font-size: 11px; font-weight: 800; display: none; align-items: center; justify-content: center; border: 2px solid var(--accent); font-variant-numeric: tabular-nums; }
    .bb-badge.show { display: inline-flex; }
    /* Alt bar varken içerik kapanmasın + eski floating butonları gizle */
    body { padding-bottom: calc(74px + env(safe-area-inset-bottom, 0px)); }
    body.ordering .cart-fab, body.ordering .track { display: none !important; }
  </style>
</head>
<body class="tpl-<?= e($tpl) ?><?= $ordering ? ' ordering' : '' ?><?= $table ? ' has-table' : '' ?>">

  <!-- Hero -->
  <header class="hero">
    <div class="deco-ring" style="width:230px;height:230px;top:-85px;inset-inline-start:-85px;opacity:.5" aria-hidden="true"></div>
    <div class="deco-ring" style="width:150px;height:150px;bottom:-55px;inset-inline-end:-45px;opacity:.35;animation-delay:2s" aria-hidden="true"></div>
    <?php if (count($langs) > 1): ?>
      <div class="lang-pick" id="langPick">
        <button type="button" class="lang-btn" id="themeBtn" aria-label="Tema" style="min-width:auto">
          <svg class="ic-moon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
          <svg class="ic-sun" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
        </button>
        <button type="button" class="lang-btn" id="langBtn" aria-haspopup="true" aria-expanded="false">
          <?= flag_svg($lang) ?> <?= e(strtoupper($lang)) ?>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
        </button>
        <div class="lang-menu" id="langMenu">
          <?php foreach ($langs as $L): ?>
            <a href="<?= e($curPath) ?>?dil=<?= e($L) ?>" class="<?= $L === $lang ? 'cur' : '' ?>">
              <?= flag_svg($L) ?> <?= e(LANGS[$L][0] ?? $L) ?>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
    <div class="wrap hero-inner">
      <?php if ($s['logo']): ?>
        <img class="logo" src="<?= e($s['logo']) ?>" alt="<?= e($s['restaurant_name']) ?>">
      <?php else: ?>
        <span class="logo"><?= e($initial) ?></span>
      <?php endif; ?>
      <?php if ($s['tagline']): ?>
        <div class="kicker-row" style="margin-top:18px"><span class="kicker"><?= e($s['tagline']) ?></span></div>
      <?php endif; ?>
      <h1 class="serif"><?= e($s['restaurant_name']) ?></h1>
      <div class="hero-rule"></div>
      <?php if ($s['wifi'] || $s['phone'] || $s['instagram'] || $s['address']): ?>
        <div class="chips">
          <?php if ($s['wifi']): ?>
            <button type="button" class="chip" id="wifiChip" title="Kopyalamak için dokunun">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 20h.01"/><path d="M2 8.82a15 15 0 0 1 20 0"/><path d="M5 12.859a10 10 0 0 1 14 0"/><path d="M8.5 16.429a5 5 0 0 1 7 0"/></svg>
              WiFi: <b><?= e($s['wifi']) ?></b>
            </button>
          <?php endif; ?>
          <?php if ($s['phone']): ?>
            <a class="chip" href="tel:<?= e(str_replace(' ', '', $s['phone'])) ?>">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
              <?= e($s['phone']) ?>
            </a>
          <?php endif; ?>
          <?php if ($s['address']): ?>
            <a class="chip" href="https://maps.google.com/?q=<?= e(urlencode($s['address'])) ?>" target="_blank" rel="noopener" title="Haritada aç">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
              <?= e($s['address']) ?>
            </a>
          <?php endif; ?>
          <?php if ($s['instagram']): ?>
            <a class="chip" href="https://instagram.com/<?= e(ltrim($s['instagram'], '@')) ?>" target="_blank" rel="noopener">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>
              @<?= e(ltrim($s['instagram'], '@')) ?>
            </a>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
  </header>

  <?php
    // Öne çıkanlar: rozeti (badge) olan, tükenmemiş ürünler
    $featured = [];
    foreach ($cats as $cF) {
      foreach ($cF['items'] as $pF) {
        $bF = (string)($pF['badge'] ?? '');
        if ($bF !== '' && isset(BADGE_LABELS[$bF]) && !(int)($pF['sold_out'] ?? 0) && !isset($unavailIds[(int)$pF['id']])) $featured[] = $pF;
      }
    }
    $featured = array_slice($featured, 0, 10);
    $featTitle = ['tr' => 'Öne Çıkanlar', 'en' => 'Featured', 'de' => 'Empfehlungen', 'ru' => 'Рекомендуем', 'ar' => 'المميزة'][$lang] ?? 'Öne Çıkanlar';
  ?>
  <?php
    // KARAR: Eski düz "featured-row" kartları KALDIRILDI ve yerine Instagram tarzı
    // "story" halka şeridi kondu (aynı $featured verisi iki kez gösterilmesin diye).
    // Story verisi JS'e aktarılır; şerit + tam ekran viewer aşağıdaki tek scriptte üretilir.
    $storyData = [];
    foreach ($featured as $pF) {
      $storyData[] = [
        'id'    => (int)$pF['id'],
        'name'  => (string)$pF['name'],
        'price' => (float)$pF['price'],
        'img'   => (string)($pF['image'] ?? ''),
        'desc'  => (string)($pF['description'] ?? ''),
        'badge' => badge_label((string)($pF['badge'] ?? ''), $lang),
      ];
    }
  ?>
  <?php if ($storyData): ?>
  <!-- Öne çıkanlar: Instagram story tarzı halka şeridi (avatarlar JS ile üretilir) -->
  <section class="stories" aria-label="<?= e($featTitle) ?>">
    <div class="wrap">
      <div class="stories-head">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.12 2.12 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.12 2.12 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.12 2.12 0 0 0-1.973 0L6.29 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.12 2.12 0 0 0-.611-1.879L2.053 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.12 2.12 0 0 0 1.597-1.16z"/></svg>
        <?= e($featTitle) ?>
      </div>
    </div>
    <div class="stories-row" id="storiesRow"></div>
  </section>
  <script>window.__STORY_DATA = <?= json_encode($storyData, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;</script>
  <?php endif; ?>

  <?php if (!$cats): ?>
    <div class="empty">
      <span class="logo"><?= e($initial) ?></span>
      <strong><?= e($t('menu_soon')) ?></strong>
    </div>
  <?php else: ?>

  <?php if ($announcement !== ''): ?>
  <!-- Duyuru bandı (araç çubuğunun üstünde; X ile bir oturumluk kapatılır) -->
  <div class="announce" id="announce" hidden>
    <div class="wrap announce-in">
      <span class="announce-ic" aria-hidden="true"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex:none" aria-hidden="true"><path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg></span>
      <span class="announce-txt"><?= e($announcement) ?></span>
      <button type="button" class="announce-x" id="announceX" aria-label="✕">✕</button>
    </div>
  </div>
  <?php endif; ?>

  <!-- Yapışkan araç çubuğu -->
  <div class="toolbar" id="toolbar">
    <div class="wrap">
      <?php if ($table): ?>
        <div class="table-row">
          <span class="table-badge"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex:none" aria-hidden="true"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/></svg> <?= e($t('table')) ?>: <?= e($table['name']) ?></span>
          <?php if ($isPro): ?>
          <div class="call-btns">
            <button type="button" class="call-btn" data-call="waiter" data-ok="<?= e($t('called')) ?>"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex:none" aria-hidden="true"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg> <?= e($t('call_waiter')) ?></button>
            <button type="button" class="call-btn" data-call="bill" data-ok="<?= e($t('bill_asked')) ?>"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex:none" aria-hidden="true"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M8 7h8"/><path d="M8 11h8"/><path d="M8 15h5"/></svg> <?= e($t('ask_bill')) ?></button>
          </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>
      <div class="search-box">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
        <input type="search" id="q" placeholder="<?= $totalItems ?> — <?= e($t('search')) ?>" autocomplete="off" enterkeyhint="search">
        <button type="button" class="search-clear" id="qClear" aria-label="✕">✕</button>
      </div>
      <?php if ($usedTags): ?>
      <!-- Etiket filtre çipleri (yalnız menüde kullanılan etiketler; çoklu seçim) -->
      <div class="fchips" id="fchips">
        <?php foreach ($usedTags as $tg): ?>
          <button type="button" class="fchip" data-ftag="<?= e($tg) ?>" aria-pressed="false"><?= tag_icon($tg) ?> <?= e(tag_label($tg, $lang)) ?></button>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
      <nav class="tabs" id="tabs">
        <?php foreach ($cats as $c): ?>
          <a class="tab" href="#kat-<?= (int)$c['id'] ?>" data-target="kat-<?= (int)$c['id'] ?>"><?= e($c['name']) ?><span class="count"><?= count($c['items']) ?></span></a>
        <?php endforeach; ?>
      </nav>
    </div>
  </div>

  <?php if ($tpl === 'grid'): ?>
  <?php $backTxt = ['tr' => 'Kategoriler', 'en' => 'Categories', 'de' => 'Kategorien', 'ru' => 'Категории', 'ar' => 'الفئات'][$lang] ?? 'Kategoriler'; ?>
  <!-- Izgara: kategori kartları (tıkla → o kategori) -->
  <div class="cat-grid wrap" id="catGrid">
    <?php foreach ($cats as $c): ?>
      <?php
        $cImg = ''; foreach ($c['items'] as $ci) { if (!empty($ci['image'])) { $cImg = $ci['image']; break; } }
        $gAvail = category_available_now($c);
        $gClosed = !$gAvail['open'];
        $gRange = $gClosed ? ($gAvail['from'] . '–' . $gAvail['to']) : '';
        $gBadgeTxt = $gClosed ? ([
            'tr' => $gRange . ' arası sunulur',
            'en' => 'Served ' . $gRange,
            'de' => 'Serviert ' . $gRange,
            'ru' => 'Подаётся ' . $gRange,
            'ar' => 'يُقدَّم ' . $gRange,
          ][$lang] ?? ($gRange . ' arası sunulur')) : '';
      ?>
      <button type="button" class="cat-card<?= $gClosed ? ' cat-card-timed' : '' ?>" data-catjump="kat-<?= (int)$c['id'] ?>">
        <span class="cat-card-img<?= $cImg ? '' : ' none' ?>"<?= $cImg ? ' style="background-image:url(\'' . e($cImg) . '\')"' : '' ?>></span>
        <span class="cat-card-body">
          <b><?= e($c['name']) ?></b>
          <?php if ($gClosed): ?>
            <small class="cat-card-time">⏰ <?= e($gBadgeTxt) ?></small>
          <?php else: ?>
            <small><?= count($c['items']) ?> <?= e($t('items')) ?></small>
          <?php endif; ?>
        </span>
        <span class="cat-card-go" aria-hidden="true">›</span>
      </button>
    <?php endforeach; ?>
  </div>
  <div class="cat-back wrap" id="catBack">
    <button type="button" id="catBackBtn">‹ <?= e($backTxt) ?></button>
    <span class="cat-back-title" id="catBackTitle"></span>
  </div>
  <?php endif; ?>

  <!-- Menü -->
  <main class="wrap">
    <?php foreach ($cats as $c): ?>
      <?php
        // Kategori sunum saati durumu (Europe/Istanbul). Saat dışıysa kategori gizlenmez;
        // rozet gösterilir ve ürünler soluk + sepete eklenemez olur.
        $cAvail = category_available_now($c);
        $cClosed = !$cAvail['open'];
        $cRange = $cClosed ? ($cAvail['from'] . '–' . $cAvail['to']) : '';
        $cUnavailTxt = $cClosed
          ? [
              'tr' => 'Şu an sunulmuyor · ' . $cAvail['from'] . '\'de',
              'en' => 'Not available now · from ' . $cAvail['from'],
              'de' => 'Jetzt nicht verfügbar · ab ' . $cAvail['from'],
              'ru' => 'Сейчас недоступно · с ' . $cAvail['from'],
              'ar' => 'غير متاح الآن · من ' . $cAvail['from'],
            ][$lang] ?? ('Şu an sunulmuyor · ' . $cAvail['from'] . '\'de')
          : '';
        $cBadgeTxt = $cClosed
          ? [
              'tr' => $cRange . ' arası sunulur',
              'en' => 'Served ' . $cRange,
              'de' => 'Serviert ' . $cRange,
              'ru' => 'Подаётся ' . $cRange,
              'ar' => 'يُقدَّم ' . $cRange,
            ][$lang] ?? ($cRange . ' arası sunulur')
          : '';
      ?>
      <section class="section<?= $cClosed ? ' cat-timed-off' : '' ?>" id="kat-<?= (int)$c['id'] ?>" data-cat data-catname="<?= e($c['name']) ?>">
        <div class="section-head">
          <h2 class="serif"><?= e($c['name']) ?></h2>
          <?php if ($cClosed): ?>
            <span class="cat-time-badge">⏰ <?= e($cBadgeTxt) ?></span>
          <?php endif; ?>
          <div class="rule"></div>
          <span class="n"><?= count($c['items']) ?> <?= e($t('items')) ?></span>
        </div>
        <div class="card-list">
          <?php foreach ($c['items'] as $p): ?>
            <?php
              $pTags = product_tags_parse($p['tags'] ?? '');
              $pBadge = (string)($p['badge'] ?? '');
              if (!isset(BADGE_LABELS[$pBadge])) $pBadge = '';
              $pSold = (int)($p['sold_out'] ?? 0);
              $pCal = ($p['calories'] ?? null) !== null && $p['calories'] !== '' ? (int)$p['calories'] : null;
              $pAlg = allergens_parse($p['allergens'] ?? '');
              $pIng = trim((string)($p['ingredients'] ?? ''));
              $pOpt = product_options_parse($p['options'] ?? '');
            ?>
            <article class="item<?= $pSold ? ' sold' : '' ?><?= $cClosed ? ' timed-off' : '' ?>"
              data-id="<?= (int)$p['id'] ?>"
              data-pid="<?= (int)$p['id'] ?>"
              data-name="<?= e(mb_strtolower($p['name'] . ' ' . ($p['description'] ?? ''), 'UTF-8')) ?>"
              data-title="<?= e($p['name']) ?>"
              data-desc="<?= e($p['description'] ?? '') ?>"
              data-price="<?= e(tl((float)$p['price'])) ?> <?= e($s['currency']) ?>"
              data-pricenum="<?= (float)$p['price'] ?>"
              data-img="<?= e($p['image'] ?? '') ?>"
              data-catname="<?= e($c['name']) ?>"
              data-tags="<?= e(implode(',', $pTags)) ?>"
              data-badge="<?= e($pBadge) ?>"
              data-soldout="<?= $pSold ?>"
              data-unavail="<?= $cClosed ? '1' : '0' ?>"
              data-unavailtxt="<?= e($cUnavailTxt) ?>"
              data-cal="<?= $pCal !== null ? $pCal : '' ?>"
              data-protein="<?= e($nfmt($p['protein'] ?? null)) ?>"
              data-carbs="<?= e($nfmt($p['carbs'] ?? null)) ?>"
              data-fat="<?= e($nfmt($p['fat'] ?? null)) ?>"
              data-ing="<?= e($pIng) ?>"
              data-alg="<?= e(implode(',', $pAlg)) ?>"
              data-pairs="<?= e(implode(',', pair_ids_parse($p['pair_ids'] ?? ''))) ?>"
              data-opt="<?= $pOpt ? e(json_encode($pOpt, JSON_UNESCAPED_UNICODE)) : '' ?>"
              tabindex="0" role="button" aria-label="<?= e($p['name']) ?>">
              <?php if ($p['image']): ?>
                <img class="thumb" src="<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>" loading="lazy" onload="this.classList.add('loaded')">
              <?php endif; ?>
              <div class="item-body">
                <?php if ($pBadge): ?>
                  <span class="badge-pill b-<?= e($pBadge) ?>"><?= e(badge_label($pBadge, $lang)) ?></span>
                <?php endif; ?>
                <div class="item-top">
                  <h3><?= e($p['name']) ?></h3>
                  <span class="dots"></span>
                  <?php if ($pSold): ?>
                    <span class="price sold-txt"><?= e($t('sold_out')) ?></span>
                  <?php elseif ($cClosed): ?>
                    <span class="price unavail-txt"><?= e($cUnavailTxt) ?></span>
                  <?php else: ?>
                    <span class="price"><?= e(tl((float)$p['price'])) ?> <?= e($s['currency']) ?></span>
                  <?php endif; ?>
                </div>
                <?php if ($pCal !== null): ?>
                  <div class="kcal-mini"><?= $pCal ?> <?= e($t('kcal')) ?></div>
                <?php endif; ?>
                <?php if ($pTags): ?>
                  <div class="tag-row">
                    <?php foreach ($pTags as $tg): ?>
                      <span class="tag-i" title="<?= e(tag_label($tg, $lang)) ?>" aria-label="<?= e(tag_label($tg, $lang)) ?>"><?= tag_icon($tg) ?></span>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
                <?php if ($p['description']): ?>
                  <p><?= e($p['description']) ?></p>
                <?php endif; ?>
                <?php if ($ordering && !$pSold && !$cClosed): ?>
                  <button type="button" class="qadd" data-qadd>＋ <?= e($t('add')) ?></button>
                <?php endif; ?>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endforeach; ?>

    <div class="no-result" id="noResult">
      <strong><?= e($t('no_result')) ?></strong>
      <span><?= e($t('try_again')) ?></span>
    </div>
  </main>

  <!-- Ürün detay penceresi -->
  <div class="sheet-backdrop" id="sheetBack"></div>
  <div class="sheet" id="sheet" role="dialog" aria-modal="true" aria-labelledby="shTitle">
    <div class="sheet-grip"></div>
    <div class="sheet-scroll">
      <div style="position: relative;">
        <img class="sheet-img" id="shImg" alt="">
        <button type="button" class="sheet-close" id="shClose" aria-label="✕">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
        </button>
      </div>
      <div class="sheet-body">
        <div class="sheet-cat" id="shCat"></div>
        <div class="sheet-top">
          <h3 class="serif" id="shTitle"></h3>
          <span class="sheet-price" id="shPrice"></span>
        </div>
        <p class="sheet-desc" id="shDesc"></p>
        <!-- Yönetmelik blokları: içindekiler, alerjen beyanı, besin değerleri -->
        <div class="sheet-ing" id="shIng" hidden>
          <div class="sheet-mini-head"><?= e($t('ingredients')) ?></div>
          <p id="shIngTxt"></p>
        </div>
        <div class="sheet-alg" id="shAlg" hidden>
          <span class="alg-ic" aria-hidden="true"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex:none" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg></span>
          <span><b><?= e($t('contains')) ?>:</b> <span id="shAlgTxt"></span></span>
        </div>
        <div class="sheet-nutri" id="shNutri" hidden>
          <div class="sheet-mini-head"><?= e($t('nutrition')) ?></div>
          <div class="nutri-grid" id="shNutriGrid"></div>
        </div>
        <div class="sheet-tags" id="shTags"></div>
        <!-- Seçenek grupları (porsiyon varyantı / ekstralar) — openSheet'te kurulur -->
        <div id="shOpts"></div>
      </div>
    </div>
    <?php if ($ordering): ?>
      <div class="sheet-foot">
        <div class="sheet-order">
          <div class="qty">
            <button type="button" id="shMinus" aria-label="−">−</button>
            <span id="shQty">1</span>
            <button type="button" id="shPlus" aria-label="＋">＋</button>
          </div>
          <button type="button" class="add-btn" id="shAdd">＋ <?= e($t('add')) ?></button>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <?php
    // Alt sabit bar etiketleri (ordering açık/kapalı fark etmeksizin gerekli)
    $bbOrders  = ['tr' => 'Siparişlerim', 'en' => 'My Orders', 'de' => 'Bestellungen', 'ru' => 'Заказы', 'ar' => 'طلباتي'][$lang] ?? 'Siparişlerim';
    $bbMenuTxt = ['tr' => 'Menü', 'en' => 'Menu', 'de' => 'Menü', 'ru' => 'Меню', 'ar' => 'القائمة'][$lang] ?? 'Menü';
    $bbInfoTxt = ['tr' => 'Bilgi', 'en' => 'Info', 'de' => 'Info', 'ru' => 'Информация', 'ar' => 'معلومات'][$lang] ?? 'Bilgi';
    $bbCallTxt = ['tr' => 'Garson', 'en' => 'Waiter', 'de' => 'Kellner', 'ru' => 'Официант', 'ar' => 'نادل'][$lang] ?? 'Garson';
    $bbPickTitle = ['tr' => 'Masanızı seçin', 'en' => 'Select your table', 'de' => 'Tisch wählen', 'ru' => 'Выберите стол', 'ar' => 'اختر طاولتك'][$lang] ?? 'Masanızı seçin';
  ?>

  <?php if ($ordering): ?>
    <!-- Sepet (floating — alt bar varken gizli, JS köprüsü için DOM'da kalır) -->
    <button type="button" class="cart-fab" id="cartFab" aria-label="<?= e($t('cart')) ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
      <span class="cart-count" id="cartCount">0</span>
      <span id="cartFabTotal"></span>
    </button>

    <div class="sheet" id="cartSheet" role="dialog" aria-modal="true" aria-labelledby="cartTitle">
      <div class="sheet-grip"></div>
      <div class="sheet-scroll">
        <div class="cart-body">
          <div class="cart-title serif" id="cartTitle"><?= e($t('cart')) ?></div>
          <div class="cart-lines" id="cartLines"></div>
          <div class="cart-empty" id="cartEmpty"><?= e($t('empty_cart')) ?></div>
          <?php if (!$table && $pickTables): ?>
            <div class="cart-table">
              <select id="cartTable">
                <option value=""><?= e($t('pick_table')) ?>…</option>
                <?php foreach ($pickTables as $pt): ?>
                  <option value="<?= e($pt['token']) ?>"><?= e($pt['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          <?php endif; ?>
          <!-- Akıllı üst satış: sepettekilerle iyi giden öneriler -->
          <div class="upsell" id="upsell" hidden>
            <div class="upsell-head"><?= e($t('goes_well')) ?></div>
            <div class="upsell-list" id="upsellList"></div>
          </div>
          <div class="cart-note">
            <textarea id="cartNote" placeholder="<?= e($t('order_note')) ?>" maxlength="500" rows="2"></textarea>
          </div>
          <div class="cart-total"><span><?= e($t('total')) ?></span><span id="cartTotal"></span></div>
          <button type="button" class="cart-send" id="cartSend"><?= e($t('order')) ?></button>
        </div>
      </div>
    </div>

    <!-- Sipariş onayı -->
    <div class="confirm" id="confirm">
      <div>
        <svg class="tick" viewBox="0 0 56 56" aria-hidden="true">
          <circle cx="28" cy="28" r="26"/>
          <path d="M17 29l8 8 15-16"/>
        </svg>
        <h3 class="serif"><?= e($t('order_received')) ?></h3>
        <p><?= e($t('preparing_msg')) ?></p>
        <span class="ono" id="confirmNo"></span>
      </div>
    </div>

    <!-- Sipariş takip çubuğu -->
    <div class="track" id="track" role="button" tabindex="0" style="cursor:pointer">
      <span class="dot"></span>
      <span><?= e($t('order_track')) ?>:</span>
      <b id="trackStatus"></b>
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="opacity:.55"><path d="m18 15-6-6-6 6"/></svg>
    </div>

    <!-- Siparişlerim penceresi -->
    <div class="sheet" id="ordersSheet" role="dialog" aria-modal="true" aria-labelledby="ordTitle">
      <div class="sheet-grip"></div>
      <div class="sheet-scroll">
        <div class="cart-body">
          <div class="cart-title serif" id="ordTitle"><?= e($t('my_orders')) ?></div>
          <div id="ordList"></div>
        </div>
      </div>
    </div>

    <!-- Puanlama penceresi (Google Yorum Kalkanı) -->
    <div class="sheet" id="rateSheet" role="dialog" aria-modal="true" aria-labelledby="rateTitle">
      <div class="sheet-grip"></div>
      <div class="sheet-scroll">
        <div class="cart-body">
          <div id="rateStep1">
            <div class="cart-title serif" id="rateTitle"><?= e($t('rate_order')) ?></div>
            <div class="rate-stars" id="rateStars">
              <?php for ($i = 1; $i <= 5; $i++): ?>
                <button type="button" class="rate-star" data-star="<?= $i ?>" aria-label="<?= $i ?>/5">
                  <svg viewBox="0 0 24 24" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26"/></svg>
                </button>
              <?php endfor; ?>
            </div>
            <div class="cart-note">
              <textarea id="rateComment" placeholder="<?= e($t('rate_comment')) ?>" maxlength="400" rows="2"></textarea>
            </div>
            <button type="button" class="cart-send" id="rateSend" disabled><?= e($t('rate_send')) ?></button>
          </div>
          <div id="rateStep2" class="rate-done" hidden>
            <div class="rate-big-stars" id="rateBigStars" aria-hidden="true"></div>
            <h3 class="serif"><?= e($t('rate_thanks')) ?></h3>
            <p class="rate-msg" id="rateSorryMsg" hidden><?= e($t('rate_sorry')) ?></p>
            <div id="rateGoogleBox" hidden>
              <p class="rate-msg"><?= e($t('rate_google')) ?></p>
              <a class="cart-send rate-google-btn" id="rateGoogleBtn" href="#" target="_blank" rel="noopener">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26"/></svg>
                <?= e($t('rate_google_btn')) ?>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <?php endif; ?>

  <?php
    // İşletme profili verisi (Bilgi alt-sheet'i için). Ham $rest satırından oku ($s fallback).
    $bizAbout  = trim((string)($rest['about']    ?? $s['about']    ?? ''));
    $bizIban   = trim((string)($rest['iban']     ?? $s['iban']     ?? ''));
    $bizIbanNm = trim((string)($rest['iban_name']?? $s['iban_name']?? ''));
    $bizWa     = trim((string)($rest['whatsapp'] ?? $s['whatsapp'] ?? ''));
    $bizPhone  = trim((string)($s['phone'] ?? ''));
    $bizAddr   = trim((string)($s['address'] ?? ''));
    $bizInsta  = trim((string)($s['instagram'] ?? ''));
    $wh = working_hours_parse((string)($rest['working_hours'] ?? $s['working_hours'] ?? ''));
    $whHas = working_hours_has($wh);
    // WhatsApp numarasını normalize et: rakamlar dışını at, 0 ile başlıyorsa 90 yap, TR ise 90 ekle.
    $waRaw = $bizWa !== '' ? $bizWa : $bizPhone;
    $waDigits = preg_replace('/\D+/', '', $waRaw);
    if ($waDigits !== '') {
        if (str_starts_with($waDigits, '00')) $waDigits = substr($waDigits, 2);
        elseif (str_starts_with($waDigits, '0')) $waDigits = '90' . substr($waDigits, 1);
        elseif (strlen($waDigits) === 10 && str_starts_with($waDigits, '5')) $waDigits = '90' . $waDigits;
    }
    $showBiz = $bizAbout !== '' || $whHas || $bizIban !== '';
    $actCount = ($bizPhone !== '' ? 1 : 0) + ($waDigits !== '' ? 1 : 0) + ($bizAddr !== '' ? 1 : 0) + ($bizInsta !== '' ? 1 : 0);
    $showActs = $actCount > 0;
    $actSolo = $actCount === 1 ? ' solo' : '';
    $bizInfoTitle = ['tr' => 'İşletme Bilgisi', 'en' => 'Info', 'de' => 'Info', 'ru' => 'Информация', 'ar' => 'معلومات'][$lang] ?? 'İşletme Bilgisi';
  ?>

  <!-- İşletme bilgisi alt-sheet'i (Bilgi butonundan açılır) -->
  <div class="sheet" id="infoSheet" role="dialog" aria-modal="true" aria-labelledby="infoTitle">
    <div class="sheet-grip"></div>
    <div class="sheet-scroll">
      <div class="cart-body">
        <div class="cart-title serif" id="infoTitle"><?= e($bizInfoTitle) ?></div>

        <?php if ($showBiz): ?>
          <section class="biz" aria-label="<?= e($bizInfoTitle) ?>">
            <?php if ($bizAbout !== ''): ?>
              <div class="biz-card">
                <div class="biz-head">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                  <h3>Hakkımızda</h3>
                </div>
                <div class="biz-about"><?= nl2br(e($bizAbout)) ?></div>
              </div>
            <?php endif; ?>

            <?php if ($whHas): $st = wh_status_now($wh); $days = wh_days(); ?>
              <div class="biz-card">
                <div class="biz-head">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                  <h3>Çalışma Saatleri</h3>
                  <?php if ($st['open']): ?>
                    <span class="biz-status open"><span class="dot"></span>Şu an Açık<?= $st['today'] ? ' · ' . e($st['today'][1]) . '\'a kadar' : '' ?></span>
                  <?php else: ?>
                    <span class="biz-status closed"><span class="dot"></span>Şu an Kapalı</span>
                  <?php endif; ?>
                </div>
                <div class="biz-hours">
                  <?php foreach ($days as $k => $label): $isToday = ($k === $st['day']); $slot = $wh[$k]; ?>
                    <div class="row<?= $isToday ? ' today' : '' ?><?= $slot ? '' : ' closed' ?>">
                      <span class="d"><?= e($label) ?></span>
                      <span class="h"><?= $slot ? e($slot[0]) . ' – ' . e($slot[1]) : 'Kapalı' ?></span>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endif; ?>

            <?php if ($bizIban !== ''): ?>
              <div class="biz-card">
                <div class="biz-head">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
                  <h3>IBAN</h3>
                </div>
                <?php if ($bizIbanNm !== ''): ?>
                  <div class="biz-iban-name"><?= e($bizIbanNm) ?></div>
                <?php endif; ?>
                <div class="biz-iban-num" id="ibanNum" data-iban="<?= e(preg_replace('/\s+/', '', $bizIban)) ?>"><?= e($bizIban) ?></div>
                <button type="button" class="biz-copy" id="ibanCopy">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>
                  <span class="biz-copy-txt">IBAN'ı Kopyala</span>
                </button>
              </div>
            <?php endif; ?>
          </section>
        <?php endif; ?>

        <?php if ($showActs): ?>
          <div class="biz-actions" aria-label="Hızlı işlemler">
            <?php if ($bizPhone !== ''): ?>
              <a class="biz-act<?= $actSolo ?>" href="tel:<?= e(preg_replace('/\s+/', '', $bizPhone)) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                Bizi Arayın
              </a>
            <?php endif; ?>
            <?php if ($waDigits !== ''): ?>
              <a class="biz-act wa<?= $actSolo ?>" href="https://wa.me/<?= e($waDigits) ?>" target="_blank" rel="noopener">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.71.306 1.263.489 1.694.625.712.227 1.36.195 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                WhatsApp
              </a>
            <?php endif; ?>
            <?php if ($bizAddr !== ''): ?>
              <a class="biz-act<?= $actSolo ?>" href="https://maps.google.com/?q=<?= e(urlencode($bizAddr)) ?>" target="_blank" rel="noopener">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                Yol Tarifi
              </a>
            <?php endif; ?>
            <?php if ($bizInsta !== ''): ?>
              <a class="biz-act<?= $actSolo ?>" href="https://instagram.com/<?= e(ltrim($bizInsta, '@')) ?>" target="_blank" rel="noopener">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>
                Instagram
              </a>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Alt sabit bar (her zaman görünür): sipariş açıksa Siparişlerim · Sepet · Menü · Bilgi; kapalıysa Bilgi · Menü -->
  <nav class="bottombar" id="bottombar" aria-label="menu" style="grid-template-columns: <?= $ordering ? 'minmax(0,1fr) minmax(0,1fr) auto minmax(0,1fr) minmax(0,1fr)' : 'repeat(2, minmax(0,1fr))' ?>;">
    <?php if ($ordering): ?>
      <button type="button" class="bb-item" id="bbOrders">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M8 7h8M8 11h8M8 15h5"/></svg>
        <span><?= e($bbOrders) ?></span>
      </button>
    <?php endif; ?>
    <button type="button" class="bb-item" id="bbTop">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
      <span><?= e($bbMenuTxt) ?></span>
    </button>
    <?php if ($ordering): ?>
      <button type="button" class="bb-cart" id="bbCart" aria-label="<?= e($t('cart')) ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
        <span class="bb-badge" id="bbCartCount">0</span>
      </button>
    <?php endif; ?>
    <button type="button" class="bb-item" id="bbInfo">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
      <span><?= e($bbInfoTxt) ?></span>
    </button>
    <?php if ($ordering): ?>
    <button type="button" class="bb-item" id="bbCall">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
      <span><?= e($bbCallTxt) ?></span>
    </button>
    <?php endif; ?>
  </nav>

  <?php if ($ordering && !$table && $pickTables): ?>
  <!-- Masa seçim penceresi (direkt menü sayfasında garson çağırmak için) -->
  <div class="sheet" id="callSheet" role="dialog" aria-modal="true" aria-labelledby="callTitle">
    <div class="sheet-grip"></div>
    <div class="sheet-scroll">
      <div class="cart-body">
        <div class="cart-title serif" id="callTitle"><?= e($bbPickTitle) ?></div>
        <div class="call-tables">
          <?php foreach ($pickTables as $pt): ?>
            <button type="button" class="call-table" data-token="<?= e($pt['token']) ?>"><?= e($pt['name']) ?></button>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <?php if ($table): ?>
    <!-- Hoşgeldin karşılaması (ilk ziyarette bir kez) -->
    <div class="welcome" id="welcome" aria-hidden="true">
      <div class="deco-ring" style="width:280px;height:280px;top:-100px;inset-inline-end:-110px;opacity:.5" aria-hidden="true"></div>
      <div class="deco-ring" style="width:180px;height:180px;bottom:-65px;inset-inline-start:-70px;opacity:.35;animation-delay:2s" aria-hidden="true"></div>
      <div class="welcome-inner">
        <?php if ($s['logo']): ?>
          <img class="logo" src="<?= e($s['logo']) ?>" alt="<?= e($s['restaurant_name']) ?>">
        <?php else: ?>
          <span class="logo"><?= e($initial) ?></span>
        <?php endif; ?>
        <div><span class="tag-pill welcome-hi"><?= e($t('welcome')) ?></span></div>
        <h2 class="serif"><span class="hand-accent"><?= e($s['restaurant_name']) ?></span></h2>
        <?php if (!empty($rest['welcome_message'])): ?>
          <p class="welcome-msg"><?= e($rest['welcome_message']) ?></p>
        <?php endif; ?>
        <div><span class="table-badge"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex:none" aria-hidden="true"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/></svg> <?= e($table['name']) ?></span></div>
        <button type="button" class="welcome-start" id="welcomeStart">
          <?= e($t('start')) ?>
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </button>
      </div>
    </div>
  <?php endif; ?>

  <!-- Alt bilgi -->
  <footer>
    <div class="wrap">
      <div class="f-name serif"><?= e($s['restaurant_name']) ?></div>
      <?php if ($s['tagline']): ?>
        <div class="f-tag"><?= e($s['tagline']) ?></div>
      <?php endif; ?>
      <?php if ($s['phone'] || $s['address'] || $s['instagram']): ?>
        <div class="f-links">
          <?php if ($s['phone']): ?>
            <a class="chip" href="tel:<?= e(str_replace(' ', '', $s['phone'])) ?>"><?= e($s['phone']) ?></a>
          <?php endif; ?>
          <?php if ($s['address']): ?>
            <a class="chip" href="https://maps.google.com/?q=<?= e(urlencode($s['address'])) ?>" target="_blank" rel="noopener"><?= e($s['address']) ?></a>
          <?php endif; ?>
          <?php if ($s['instagram']): ?>
            <a class="chip" href="https://instagram.com/<?= e(ltrim($s['instagram'], '@')) ?>" target="_blank" rel="noopener">@<?= e(ltrim($s['instagram'], '@')) ?></a>
          <?php endif; ?>
        </div>
      <?php endif; ?>
      <p class="copy"><?= e($s['restaurant_name']) ?> © <?= date('Y') ?> · QR Menü</p>
      <p class="powered"><span class="brand-wm" style="display:inline-flex;align-items:center;gap:6px"><?= brand_mark(18) ?><span>menü<span class="d">iste.</span></span></span></p>
    </div>
  </footer>

  <script>
    var CFG = <?= json_encode($cfg, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
    (function () {
      'use strict';
      var trLower = function (t) { return t.replace(/İ/g, 'i').replace(/I/g, 'ı').toLowerCase(); };
      var UI = CFG.ui;
      function money(v) {
        var f = v.toFixed(2).replace('.', ',');
        if (f.slice(-3) === ',00') f = f.slice(0, -3);
        var parts = f.split(',');
        parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        return parts.join(',');
      }
      function api(suffix, body) {
        return fetch('/r/' + encodeURIComponent(CFG.slug) + suffix, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(body)
        }).then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); });
      }

      // Kartların görünürken yumuşak belirmesi
      var items = Array.prototype.slice.call(document.querySelectorAll('.item'));
      var reveal = new IntersectionObserver(function (es) {
        es.forEach(function (en) {
          if (en.isIntersecting) { en.target.classList.add('vis'); reveal.unobserve(en.target); }
        });
      }, { rootMargin: '60px' });
      items.forEach(function (it) { reveal.observe(it); });

      // Araç çubuğu yüksekliği → bölüm scroll hizası + scrollspy sınırı
      var tbEl = document.getElementById('toolbar');
      var topOff = (tbEl ? tbEl.offsetHeight : 110) + 8;
      document.documentElement.style.setProperty('--tb-h', topOff + 'px');

      // Sekmeler + kaydırma takibi
      var tabs = Array.prototype.slice.call(document.querySelectorAll('.tab'));
      var sections = Array.prototype.slice.call(document.querySelectorAll('section[data-cat]'));
      function setActive(id) {
        tabs.forEach(function (t) { t.classList.toggle('active', t.dataset.target === id); });
        var a = tabs.filter(function (t) { return t.dataset.target === id; })[0];
        if (a) a.scrollIntoView({ block: 'nearest', inline: 'center', behavior: 'smooth' });
      }
      if (sections.length) {
        var spy = new IntersectionObserver(function (es) {
          var vis = es.filter(function (x) { return x.isIntersecting; })
            .sort(function (a, b) { return a.boundingClientRect.top - b.boundingClientRect.top; });
          if (vis.length) setActive(vis[0].target.id);
        }, { rootMargin: '-' + topOff + 'px 0px -58% 0px' });
        sections.forEach(function (s) { spy.observe(s); });
        setActive(sections[0].id);
      }

      // Arama + etiket filtresi (birlikte çalışır)
      var q = document.getElementById('q');
      var qClear = document.getElementById('qClear');
      var noResult = document.getElementById('noResult');
      var fchips = Array.prototype.slice.call(document.querySelectorAll('.fchip'));
      var activeTags = [];
      function itemTags(it) { return (it.dataset.tags || '').split(',').filter(Boolean); }
      function applyFilter() {
        var v = q ? trLower(q.value.trim()) : '';
        if (qClear) qClear.classList.toggle('show', v.length > 0);
        var any = false;
        sections.forEach(function (sec) {
          var secAny = false;
          sec.querySelectorAll('.item').forEach(function (it) {
            var show = !v || trLower(it.dataset.name).indexOf(v) !== -1;
            if (show && activeTags.length) {
              var tg = itemTags(it);
              show = activeTags.every(function (t) { return tg.indexOf(t) !== -1; });
            }
            it.style.display = show ? '' : 'none';
            if (show) secAny = true;
          });
          sec.style.display = secAny ? '' : 'none';
          if (secAny) any = true;
        });
        noResult.classList.toggle('show', !any);
      }
      if (q) {
        q.addEventListener('input', applyFilter);
        qClear.addEventListener('click', function () { q.value = ''; applyFilter(); q.focus(); });
      }
      fchips.forEach(function (chip) {
        chip.addEventListener('click', function () {
          var t = chip.dataset.ftag;
          var i = activeTags.indexOf(t);
          if (i === -1) activeTags.push(t); else activeTags.splice(i, 1);
          var on = i === -1;
          chip.classList.toggle('on', on);
          chip.setAttribute('aria-pressed', on ? 'true' : 'false');
          applyFilter();
        });
      });

      // Duyuru bandı (X ile kapatılır; oturum boyunca bir daha gösterilmez)
      var announce = document.getElementById('announce');
      if (announce) {
        var aKey = 'menuiste_announce_' + CFG.slug;
        var aClosed = false;
        try { aClosed = !!sessionStorage.getItem(aKey); } catch (e) {}
        if (!aClosed) announce.hidden = false;
        document.getElementById('announceX').addEventListener('click', function () {
          announce.hidden = true;
          try { sessionStorage.setItem(aKey, '1'); } catch (e) {}
        });
      }

      // WiFi şifresini kopyala
      var wifi = document.getElementById('wifiChip');
      if (wifi && navigator.clipboard) {
        wifi.addEventListener('click', function () {
          var b = wifi.querySelector('b');
          var pass = b.textContent;
          navigator.clipboard.writeText(pass).then(function () {
            var old = b.textContent;
            b.textContent = UI.wifi_copied;
            setTimeout(function () { b.textContent = old; }, 1600);
          });
        });
      }

      // IBAN'ı kopyala
      var ibanBtn = document.getElementById('ibanCopy');
      var ibanEl = document.getElementById('ibanNum');
      if (ibanBtn && ibanEl && navigator.clipboard) {
        ibanBtn.addEventListener('click', function () {
          var val = ibanEl.getAttribute('data-iban') || ibanEl.textContent.replace(/\s+/g, '');
          var txt = ibanBtn.querySelector('.biz-copy-txt');
          navigator.clipboard.writeText(val).then(function () {
            var old = txt.textContent;
            txt.textContent = 'Kopyalandı ✓';
            ibanBtn.classList.add('ok');
            setTimeout(function () { txt.textContent = old; ibanBtn.classList.remove('ok'); }, 1600);
          });
        });
      }

      // Dil seçici
      var langPick = document.getElementById('langPick');
      if (langPick) {
        var themeBtn = document.getElementById('themeBtn');
        if (themeBtn) {
          var syncTheme = function () {
            var dark = document.documentElement.classList.contains('dark');
            themeBtn.querySelector('.ic-moon').style.display = dark ? 'none' : '';
            themeBtn.querySelector('.ic-sun').style.display = dark ? '' : 'none';
          };
          themeBtn.addEventListener('click', function () {
            var dark = document.documentElement.classList.toggle('dark');
            try { localStorage.setItem('menuiste_theme', dark ? 'dark' : 'light'); } catch (e) {}
            syncTheme();
          });
          syncTheme();
        }
        var langBtn = document.getElementById('langBtn');
        langBtn.addEventListener('click', function (ev) {
          ev.stopPropagation();
          var open = langPick.classList.toggle('open');
          langBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        document.addEventListener('click', function () {
          langPick.classList.remove('open');
          langBtn.setAttribute('aria-expanded', 'false');
        });
      }

      // Hoşgeldin karşılaması (masa QR'ı ile ilk ziyarette bir kez)
      var welcome = document.getElementById('welcome');
      if (welcome && CFG.table) {
        var wKey = 'menuiste_welcome_' + CFG.table;
        var seen = false;
        try { seen = !!sessionStorage.getItem(wKey); } catch (e) { seen = true; }
        if (!seen) {
          welcome.classList.add('show');
          welcome.setAttribute('aria-hidden', 'false');
          document.body.style.overflow = 'hidden';
          document.getElementById('welcomeStart').addEventListener('click', function () {
            try { sessionStorage.setItem(wKey, '1'); } catch (e) {}
            welcome.classList.remove('show');
            welcome.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
          });
        }
      }

      // Garson / hesap çağrısı
      var MSG_ORDER_FIRST = <?= json_encode(['tr' => 'Önce sipariş verin', 'en' => 'Please order first', 'de' => 'Bitte zuerst bestellen', 'ru' => 'Сначала закажите', 'ar' => 'يرجى الطلب أولاً'][$lang] ?? 'Önce sipariş verin', JSON_UNESCAPED_UNICODE) ?>;
      var callBtns = Array.prototype.slice.call(document.querySelectorAll('.call-btn'));
      callBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          if (btn.disabled) return;
          btn.disabled = true;
          api('/cagri', { table: CFG.table, type: btn.dataset.call }).then(function (r) {
            if (r.ok && r.j.ok) {
              var orig = btn.innerHTML;
              btn.classList.add('ok');
              btn.textContent = btn.dataset.ok;
              setTimeout(function () { btn.classList.remove('ok'); btn.innerHTML = orig; }, 3000);
              setTimeout(function () { btn.disabled = false; }, 60000);
            } else if (r.j && r.j.error === 'no_order') {
              // Hesap yalnız sipariş verildikten sonra istenebilir
              var o2 = btn.innerHTML;
              btn.textContent = MSG_ORDER_FIRST;
              setTimeout(function () { btn.innerHTML = o2; btn.disabled = false; }, 2800);
            } else {
              btn.disabled = false;
            }
          }).catch(function () { btn.disabled = false; });
        });
      });

      // Ürün detay penceresi
      var sheet = document.getElementById('sheet');
      var back = document.getElementById('sheetBack');
      var curItem = null;

      // ---------- Ürün seçenekleri (porsiyon / ekstra) yardımcıları ----------
      var shOptsBox = document.getElementById('shOpts');
      // Karttaki data-opt JSON'u → grup listesi (bozuksa boş)
      function itemOpts(it) {
        try {
          var g = JSON.parse(it.dataset.opt || '[]');
          return Array.isArray(g) ? g : [];
        } catch (e) { return []; }
      }
      function itemHasOpts(it) { return (it.dataset.opt || '') !== ''; }
      function fmtDiff(d) { return (d < 0 ? '−' : '+') + money(Math.abs(d)) + ' ' + CFG.currency; }
      // Açık penceredeki seçime göre birim fiyat (taban + farklar, 0 tabanlı)
      function sheetUnit() {
        if (!curItem) return 0;
        var u = +curItem.dataset.pricenum || 0;
        if (shOptsBox) {
          shOptsBox.querySelectorAll('.opt-pill.on').forEach(function (p) { u += +p.dataset.diff || 0; });
        }
        return Math.max(0, Math.round(u * 100) / 100);
      }
      // Açık penceredeki seçimler → [{g: grup, n: seçenek}]
      function sheetSelOpts() {
        var sel = [];
        if (shOptsBox) {
          shOptsBox.querySelectorAll('.opt-pill.on').forEach(function (p) { sel.push({ g: p.dataset.g, n: p.dataset.n }); });
        }
        return sel;
      }
      // Fiyat + "Sepete ekle" tutarını seçim ve adede göre canlı günceller
      var updateSheetPrice = function () {
        if (!curItem || curItem.dataset.soldout === '1' || curItem.dataset.unavail === '1') return;
        var hasOpts = shOptsBox && shOptsBox.children.length > 0;
        var shPriceEl = document.getElementById('shPrice');
        if (shPriceEl) shPriceEl.textContent = hasOpts ? (money(sheetUnit()) + ' ' + CFG.currency) : curItem.dataset.price;
        var addBtn = document.getElementById('shAdd');
        var qtyEl = document.getElementById('shQty');
        if (addBtn && qtyEl) {
          addBtn.textContent = '＋ ' + UI.add
            + (hasOpts ? ' · ' + money(sheetUnit() * (+qtyEl.textContent || 1)) + ' ' + CFG.currency : '');
        }
      };
      var closeSheets = function () {
        document.body.classList.remove('sheet-open');
        document.body.classList.remove('orders-open');
        document.body.classList.remove('cart-open');
        document.body.classList.remove('rate-open');
        document.body.classList.remove('info-open');
        document.body.classList.remove('call-open');
      };
      if (sheet) {
        var shImg = document.getElementById('shImg');
        var shQtyEl = document.getElementById('shQty');
        var openSheet = function (it) {
          curItem = it;
          var sold = it.dataset.soldout === '1';
          var unavail = it.dataset.unavail === '1';
          document.getElementById('shCat').textContent = it.dataset.catname;
          document.getElementById('shTitle').textContent = it.dataset.title;
          var shPriceEl = document.getElementById('shPrice');
          shPriceEl.textContent = sold ? (UI.sold_out || 'Tükendi') : (unavail ? (it.dataset.unavailtxt || '') : it.dataset.price);
          shPriceEl.classList.toggle('sold-txt', sold);
          shPriceEl.classList.toggle('unavail-txt', unavail && !sold);
          var d = document.getElementById('shDesc');
          d.textContent = it.dataset.desc;
          d.style.display = it.dataset.desc ? '' : 'none';
          // Etiket çipleri
          var shTags = document.getElementById('shTags');
          if (shTags) {
            shTags.innerHTML = '';
            (it.dataset.tags || '').split(',').filter(Boolean).forEach(function (t) {
              var sp = document.createElement('span');
              sp.textContent = (CFG.tagLabels && CFG.tagLabels[t]) || t;
              shTags.appendChild(sp);
            });
          }
          // Yönetmelik blokları: içindekiler / alerjen beyanı / besin değerleri
          var shIng = document.getElementById('shIng');
          if (shIng) {
            var ing = it.dataset.ing || '';
            document.getElementById('shIngTxt').textContent = ing;
            shIng.hidden = !ing;
          }
          var shAlg = document.getElementById('shAlg');
          if (shAlg) {
            var algs = (it.dataset.alg || '').split(',').filter(Boolean).map(function (a) {
              return (CFG.algLabels && CFG.algLabels[a]) || a;
            });
            document.getElementById('shAlgTxt').textContent = algs.join(', ');
            shAlg.hidden = !algs.length;
          }
          var shNutri = document.getElementById('shNutri');
          if (shNutri) {
            var grid = document.getElementById('shNutriGrid');
            grid.innerHTML = '';
            var boxes = [
              [it.dataset.cal, UI.kcal, ''],
              [it.dataset.protein, UI.protein, ' g'],
              [it.dataset.carbs, UI.carbs, ' g'],
              [it.dataset.fat, UI.fat, ' g']
            ];
            boxes.forEach(function (bx) {
              if (!bx[0]) return;
              var nu = document.createElement('div');
              nu.className = 'nu';
              var b = document.createElement('b');
              b.textContent = bx[0].replace('.', ',') + bx[2];
              var sp = document.createElement('span');
              sp.textContent = bx[1];
              nu.appendChild(b); nu.appendChild(sp);
              grid.appendChild(nu);
            });
            shNutri.hidden = !grid.children.length;
          }
          // Seçenek grupları: single = pill radio (ilki varsayılan seçili), multi = pill checkbox
          if (shOptsBox) {
            shOptsBox.innerHTML = '';
            itemOpts(it).forEach(function (g) {
              var head = document.createElement('div');
              head.className = 'sheet-mini-head';
              head.textContent = g.group;
              var pills = document.createElement('div');
              pills.className = 'opt-pills';
              pills.setAttribute('role', 'group');
              (g.items || []).forEach(function (o, idx) {
                var b = document.createElement('button');
                b.type = 'button';
                b.className = 'opt-pill' + (g.type === 'single' && idx === 0 ? ' on' : '');
                b.dataset.g = g.group;
                b.dataset.n = o.name;
                b.dataset.diff = o.diff;
                var nm = document.createElement('span');
                nm.textContent = o.name;
                b.appendChild(nm);
                if (+o.diff !== 0) {
                  var df = document.createElement('span');
                  df.className = 'opt-diff';
                  df.textContent = fmtDiff(+o.diff);
                  b.appendChild(df);
                }
                b.setAttribute('aria-pressed', b.classList.contains('on') ? 'true' : 'false');
                b.addEventListener('click', function () {
                  if (g.type === 'single') {
                    if (b.classList.contains('on')) return;
                    pills.querySelectorAll('.opt-pill.on').forEach(function (x) {
                      x.classList.remove('on');
                      x.setAttribute('aria-pressed', 'false');
                    });
                    b.classList.add('on');
                  } else {
                    b.classList.toggle('on');
                  }
                  b.setAttribute('aria-pressed', b.classList.contains('on') ? 'true' : 'false');
                  updateSheetPrice();
                });
                pills.appendChild(b);
              });
              shOptsBox.appendChild(head);
              shOptsBox.appendChild(pills);
            });
          }
          // Tükendi veya sunum saati dışı: sipariş kontrolleri gizlenir
          var shOrder = sheet.querySelector('.sheet-order');
          if (shOrder) shOrder.style.display = (sold || unavail) ? 'none' : '';
          if (it.dataset.img) { shImg.src = it.dataset.img; shImg.classList.remove('none'); }
          else { shImg.removeAttribute('src'); shImg.classList.add('none'); }
          if (shQtyEl) shQtyEl.textContent = '1';
          updateSheetPrice();
          document.body.classList.remove('cart-open');
          document.body.classList.add('sheet-open');
          if (it.dataset.pid) { try { api('/goruntule', { id: parseInt(it.dataset.pid, 10) }); } catch (e) {} }
        };
        items.forEach(function (it) {
          it.addEventListener('click', function (ev) {
            if (ev.target.closest('[data-qadd]')) return;
            openSheet(it);
          });
          it.addEventListener('keydown', function (ev) {
            if (ev.key === 'Enter' || ev.key === ' ') { ev.preventDefault(); openSheet(it); }
          });
        });
        back.addEventListener('click', closeSheets);
        document.getElementById('shClose').addEventListener('click', closeSheets);
        document.addEventListener('keydown', function (ev) { if (ev.key === 'Escape') closeSheets(); });
        // Aşağı kaydırarak kapatma
        var startY = null;
        sheet.addEventListener('touchstart', function (ev) {
          if (sheet.querySelector('.sheet-scroll').scrollTop === 0) startY = ev.touches[0].clientY;
        }, { passive: true });
        sheet.addEventListener('touchmove', function (ev) {
          if (startY !== null && ev.touches[0].clientY - startY > 70) { closeSheets(); startY = null; }
        }, { passive: true });
        sheet.addEventListener('touchend', function () { startY = null; });
      }

      // ================= Sipariş (sepet + gönderim + takip) =================
      if (!CFG.ordering) return;

      var CKEY = CFG.table || ('r_' + CFG.slug);
      var CART_KEY = 'menuiste_cart_' + CKEY;
      var ORD_KEY = 'menuiste_orders_' + CKEY;
      var cart = { items: [], note: '' };
      try {
        var savedCart = JSON.parse(localStorage.getItem(CART_KEY) || 'null');
        if (savedCart && Array.isArray(savedCart.items)) cart = savedCart;
      } catch (e) {}
      // Şema: items[{id, name, qty, opts:[{g,n}], unit}] — eski kayıtlarla geriye uyumlu:
      // opts yoksa boş kabul edilir, unit yoksa eski price alanından devralınır.
      cart.items = (cart.items || []).filter(function (i) {
        return i && typeof i === 'object' && +i.id > 0 && +i.qty > 0;
      });
      cart.items.forEach(function (i) {
        if (!Array.isArray(i.opts)) i.opts = [];
        i.opts = i.opts.filter(function (o) { return o && typeof o === 'object' && o.n != null; });
        if (typeof i.unit !== 'number' || !isFinite(i.unit)) i.unit = +i.price || 0;
      });
      // Sepet satırı anahtarı: ürün id + seçenek imzası (aynı ürün farklı seçeneklerle ayrı satır)
      function optKey(id, opts) {
        return id + '|' + (opts || []).map(function (o) { return o.g + ':' + o.n; }).join(';');
      }
      function itemKey(i) { return optKey(i.id, i.opts); }

      var cartFab = document.getElementById('cartFab');
      var cartCountEl = document.getElementById('cartCount');
      var cartFabTotal = document.getElementById('cartFabTotal');
      var cartLines = document.getElementById('cartLines');
      var cartEmpty = document.getElementById('cartEmpty');
      var cartTotalEl = document.getElementById('cartTotal');
      var cartNote = document.getElementById('cartNote');
      var cartSend = document.getElementById('cartSend');
      var cartSheet = document.getElementById('cartSheet');
      cartNote.value = cart.note || '';

      // "Yanında iyi gider": ürün id → önerilecek ürün id'leri (karttaki data-pairs'ten)
      var upsellBox = document.getElementById('upsell');
      var upsellList = document.getElementById('upsellList');
      var PAIR_OF = {};
      Array.prototype.slice.call(document.querySelectorAll('.item[data-pairs]')).forEach(function (el) {
        var ids = (el.dataset.pairs || '').split(',').filter(Boolean).map(Number);
        if (ids.length) PAIR_OF[+el.dataset.id] = ids;
      });

      // Sepettekilerin pair'lerinden, sepette olmayan ve tükenmemiş en fazla 2 öneri
      function renderUpsell() {
        if (!upsellBox) return;
        var inCart = {};
        cart.items.forEach(function (i) { inCart[i.id] = true; });
        var seen = {}, sugg = [];
        cart.items.forEach(function (ci) {
          (PAIR_OF[ci.id] || []).forEach(function (pid) {
            if (sugg.length >= 2 || inCart[pid] || seen[pid]) return;
            var p = CFG.pairs ? CFG.pairs[pid] : null;
            if (!p || p.sold || p.unavail) return;
            seen[pid] = true;
            sugg.push({ id: pid, info: p });
          });
        });
        upsellBox.hidden = !sugg.length;
        upsellList.innerHTML = '';
        sugg.forEach(function (s) {
          var card = document.createElement('div');
          card.className = 'upsell-card';
          if (s.info.img) {
            var im = document.createElement('img');
            im.src = s.info.img; im.alt = s.info.name; im.loading = 'lazy';
            card.appendChild(im);
          }
          var meta = document.createElement('div');
          meta.className = 'upsell-meta';
          var nm = document.createElement('span');
          nm.className = 'upsell-name'; nm.textContent = s.info.name;
          var pr = document.createElement('span');
          pr.className = 'upsell-price'; pr.textContent = '+' + money(s.info.price) + ' ' + CFG.currency;
          meta.appendChild(nm); meta.appendChild(pr);
          var btn = document.createElement('button');
          btn.type = 'button'; btn.className = 'upsell-add';
          btn.setAttribute('aria-label', s.info.name);
          btn.innerHTML = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>';
          btn.addEventListener('click', function () {
            // Seçenekli öneri: direkt eklenmez, ürünün detay penceresi açılır
            if (s.info.opt) {
              var card = document.querySelector('.item[data-id="' + s.id + '"]');
              if (card) openSheet(card);
              return;
            }
            addToCart(s.id, s.info.name, s.info.price, 1, []);
          });
          card.appendChild(meta); card.appendChild(btn);
          upsellList.appendChild(card);
        });
      }

      function saveCart() {
        try { localStorage.setItem(CART_KEY, JSON.stringify(cart)); } catch (e) {}
      }
      function cartQty() { return cart.items.reduce(function (a, i) { return a + i.qty; }, 0); }
      function cartSum() { return cart.items.reduce(function (a, i) { return a + i.unit * i.qty; }, 0); }

      function renderCart() {
        var n = cartQty(), sum = cartSum();
        cartCountEl.textContent = n;
        cartFabTotal.textContent = money(sum) + ' ' + CFG.currency;
        cartFab.classList.toggle('show', n > 0);
        var bbc = document.getElementById('bbCartCount');
        if (bbc) { bbc.textContent = n; bbc.classList.toggle('show', n > 0); }
        cartEmpty.classList.toggle('show', n === 0);
        cartSend.disabled = n === 0;
        cartTotalEl.textContent = money(sum) + ' ' + CFG.currency;
        cartLines.innerHTML = '';
        cart.items.forEach(function (i) {
          var row = document.createElement('div');
          row.className = 'cline';

          var key = itemKey(i);
          var name = document.createElement('div');
          name.className = 'cline-name';
          name.textContent = i.name;
          if (i.opts.length) {
            // Küçük gri seçenek özeti (örn. "1.5 Porsiyon, Kaşar")
            var os = document.createElement('span');
            os.className = 'cline-opts';
            os.textContent = i.opts.map(function (o) { return o.n; }).join(', ');
            name.appendChild(os);
          }
          var sub = document.createElement('small');
          sub.textContent = money(i.unit * i.qty) + ' ' + CFG.currency;
          name.appendChild(sub);

          var qty = document.createElement('div');
          qty.className = 'qty sm';
          var minus = document.createElement('button');
          minus.type = 'button'; minus.textContent = '−';
          minus.addEventListener('click', function () { changeQty(key, -1); });
          var num = document.createElement('span');
          num.textContent = i.qty;
          var plus = document.createElement('button');
          plus.type = 'button'; plus.textContent = '＋';
          plus.addEventListener('click', function () { changeQty(key, 1); });
          qty.appendChild(minus); qty.appendChild(num); qty.appendChild(plus);

          var del = document.createElement('button');
          del.type = 'button'; del.className = 'cline-del'; del.setAttribute('aria-label', '✕');
          del.innerHTML = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>';
          del.addEventListener('click', function () { removeItem(key); });

          row.appendChild(name); row.appendChild(qty); row.appendChild(del);
          cartLines.appendChild(row);
        });
        renderUpsell();
      }

      function addToCart(id, name, unit, qty, opts) {
        opts = opts || [];
        var k = optKey(id, opts);
        var f = cart.items.filter(function (i) { return itemKey(i) === k; })[0];
        if (f) { f.qty = Math.min(50, f.qty + qty); f.unit = unit; }
        else cart.items.push({ id: id, name: name, unit: unit, qty: Math.min(50, qty), opts: opts });
        saveCart(); renderCart();
      }
      // Story viewer (ayrı IIFE) buradan sepete ekler; mevcut mekanizmayı yeniden kullanır.
      window.__menuAddToCart = addToCart;
      function changeQty(key, d) {
        var f = cart.items.filter(function (i) { return itemKey(i) === key; })[0];
        if (!f) return;
        f.qty = Math.min(50, f.qty + d);
        if (f.qty <= 0) cart.items = cart.items.filter(function (i) { return itemKey(i) !== key; });
        saveCart(); renderCart();
      }
      function removeItem(key) {
        cart.items = cart.items.filter(function (i) { return itemKey(i) !== key; });
        saveCart(); renderCart();
      }

      // Kart üzerindeki hızlı ekle
      Array.prototype.slice.call(document.querySelectorAll('[data-qadd]')).forEach(function (btn) {
        btn.addEventListener('click', function (ev) {
          ev.stopPropagation();
          var it = btn.closest('.item');
          if (it.dataset.soldout === '1' || it.dataset.unavail === '1') return; // tükendi / saat dışı: sepete eklenemez
          if (itemHasOpts(it)) { openSheet(it); return; } // seçenekli ürün: önce seçim yapılır
          addToCart(+it.dataset.id, it.dataset.title, +it.dataset.pricenum, 1, []);
          var old = btn.innerHTML;
          btn.classList.add('added');
          btn.textContent = '✓';
          setTimeout(function () { btn.classList.remove('added'); btn.innerHTML = old; }, 900);
        });
      });

      // Detay penceresinden miktarla ekle
      var shQty = document.getElementById('shQty');
      document.getElementById('shMinus').addEventListener('click', function () {
        shQty.textContent = Math.max(1, +shQty.textContent - 1);
        updateSheetPrice();
      });
      document.getElementById('shPlus').addEventListener('click', function () {
        shQty.textContent = Math.min(50, +shQty.textContent + 1);
        updateSheetPrice();
      });
      document.getElementById('shAdd').addEventListener('click', function () {
        if (!curItem || curItem.dataset.soldout === '1' || curItem.dataset.unavail === '1') return; // tükendi / saat dışı: sepete eklenemez
        // Birim fiyat = taban + seçili farklar (sunucu yine kendisi hesaplar)
        addToCart(+curItem.dataset.id, curItem.dataset.title, sheetUnit(), +shQty.textContent, sheetSelOpts());
        closeSheets();
      });

      // Sepet penceresi
      cartFab.addEventListener('click', function () {
        renderCart();
        document.body.classList.remove('sheet-open');
        document.body.classList.add('cart-open');
      });
      cartNote.addEventListener('input', function () { cart.note = cartNote.value; saveCart(); });

      // Sipariş gönderimi
      var cartTableSel = document.getElementById('cartTable');
      cartSend.addEventListener('click', function () {
        if (!cart.items.length || cartSend.disabled) return;
        var tableToken = CFG.table || (cartTableSel ? cartTableSel.value : '');
        if (!tableToken) {
          if (cartTableSel) {
            cartTableSel.classList.add('err');
            cartTableSel.focus();
            setTimeout(function () { cartTableSel.classList.remove('err'); }, 900);
          }
          return;
        }
        cartSend.disabled = true;
        api('/siparis', {
          table: tableToken,
          note: cartNote.value.trim(),
          items: cart.items.map(function (i) { return { id: i.id, qty: i.qty, opts: i.opts || [] }; })
        }).then(function (r) {
          cartSend.disabled = false;
          if (r.ok && r.j.ok) {
            cart = { items: [], note: '' };
            cartNote.value = '';
            saveCart(); renderCart(); closeSheets();
            addActiveOrder(r.j.orderId);
            showConfirm(r.j.orderId);
          } else {
            cartSend.classList.add('err');
            setTimeout(function () { cartSend.classList.remove('err'); }, 1200);
          }
        }).catch(function () { cartSend.disabled = false; });
      });

      // Onay katmanı
      var confirmEl = document.getElementById('confirm');
      var confirmTimer = null;
      function hideConfirm() { confirmEl.classList.remove('show'); }
      function showConfirm(oid) {
        document.getElementById('confirmNo').textContent = '№ ' + oid;
        confirmEl.classList.add('show');
        clearTimeout(confirmTimer);
        confirmTimer = setTimeout(hideConfirm, 4000);
      }
      confirmEl.addEventListener('click', hideConfirm);

      // Sipariş takibi — çubuk + "Siparişlerim" penceresi (8 sn'de bir poll)
      var track = document.getElementById('track');
      var trackStatus = document.getElementById('trackStatus');
      var ordList = document.getElementById('ordList');
      var STATUS_TXT = { 'new': UI.order_new, 'preparing': UI.order_preparing, 'done': UI.order_done, 'cancelled': UI.order_cancelled };
      var DONE_KEY = ORD_KEY + '_done';
      function getOrders() {
        try { return JSON.parse(localStorage.getItem(ORD_KEY) || '[]'); } catch (e) { return []; }
      }
      function setOrders(a) {
        try { localStorage.setItem(ORD_KEY, JSON.stringify(a.slice(-6))); } catch (e) {}
      }
      function doneMap() {
        try { return JSON.parse(localStorage.getItem(DONE_KEY) || '{}'); } catch (e) { return {}; }
      }
      function markDone(id) {
        var m = doneMap(); m[id] = Date.now();
        try { localStorage.setItem(DONE_KEY, JSON.stringify(m)); } catch (e) {}
      }
      function sweepDone() {
        // Tamamlanan siparişleri 15 dk sonra listeden düşür
        var m = doneMap(), ids = getOrders(), changed = false;
        ids = ids.filter(function (id) {
          if (m[id] && Date.now() - m[id] > 15 * 60 * 1000) { delete m[id]; changed = true; return false; }
          return true;
        });
        if (changed) { setOrders(ids); try { localStorage.setItem(DONE_KEY, JSON.stringify(m)); } catch (e) {} }
        return ids;
      }
      function addActiveOrder(id) {
        var a = getOrders(); a.push(id); setOrders(a); poll();
      }
      function fetchOrder(id) {
        return fetch('/r/' + encodeURIComponent(CFG.slug) + '/siparis/' + id + '.json')
          .then(function (r) {
            if (r.status === 404) return { id: id, gone: true }; // sipariş gerçekten yok → düşür
            if (!r.ok) return { id: id, keep: true };             // geçici sunucu hatası → koru
            return r.json().then(function (j) { j.id = id; return j; });
          })
          .catch(function () { return { id: id, keep: true }; }); // ağ hatası → koru
      }
      function stepHtml(status) {
        var order = ['new', 'preparing', 'done'];
        if (status === 'cancelled') return '<div class="ord-cancel">✕ ' + STATUS_TXT.cancelled + '</div>';
        var idx = order.indexOf(status);
        return '<div class="tline">' + order.map(function (s, i) {
          var cls = i <= idx ? ' on' : '';
          if (i === idx && status !== 'done') cls += ' cur';
          var mark = i < idx || status === 'done' ? '✓' : (i === idx ? '•' : '');
          return '<div class="st' + cls + '"><span class="ic">' + mark + '</span>' + STATUS_TXT[s] + '</div>';
        }).join('') + '</div>';
      }
      function esc(t) { var d = document.createElement('div'); d.textContent = t == null ? '' : t; return d.innerHTML; }
      function renderOrders(list) {
        if (!list.length) { ordList.innerHTML = '<div class="ord-empty">' + esc(UI.empty_cart) + '</div>'; return; }
        ordList.innerHTML = list.map(function (o) {
          if (o.gone) return '';
          return '<div class="ord-card">' +
            '<div class="ord-head"><b>№ ' + o.id + '</b>' +
            (o.table ? '<span class="ord-badge">' + esc(o.table) + '</span>' : '') +
            '<span>' + esc(o.time || '') + '</span></div>' +
            '<div class="ord-items">' + o.items.map(function (it) {
              return esc(it.name) + (it.options ? ' <span style="opacity:.75">(' + esc(it.options) + ')</span>' : '') + ' × ' + it.qty;
            }).join('<br>') + '</div>' +
            (o.note ? '<div class="ord-items" style="opacity:.8"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex:none;vertical-align:-1px" aria-hidden="true"><path d="M16 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8Z"/><path d="M15 3v4a2 2 0 0 0 2 2h4"/></svg> ' + esc(o.note) + '</div>' : '') +
            '<div class="ord-total"><span>' + esc(CFG.ui.total || 'Toplam') + '</span><span>' + tlFmt(o.total) + ' ' + esc(CFG.currency) + '</span></div>' +
            stepHtml(o.status) + '</div>';
        }).join('');
      }
      function tlFmt(v) {
        var f = (Math.round(v * 100) / 100).toFixed(2).replace('.', ',');
        return f.slice(-3) === ',00' ? f.slice(0, -3) : f;
      }
      function refreshSheet() {
        var ids = sweepDone().slice(-5).reverse();
        if (!ids.length) { renderOrders([]); return; }
        Promise.all(ids.map(fetchOrder)).then(function (rs) {
          // Erişilemeyenleri düşür
          var gone = rs.filter(function (r) { return r.gone; }).map(function (r) { return r.id; });
          if (gone.length) setOrders(getOrders().filter(function (x) { return gone.indexOf(x) === -1; }));
          renderOrders(rs.filter(function (r) { return !r.gone && !r.keep; }));
        });
      }
      function poll() {
        var ids = sweepDone();
        if (!ids.length) { track.classList.remove('show'); return; }
        var id = ids[ids.length - 1];
        fetchOrder(id).then(function (j) {
          if (j.gone) {
            setOrders(ids.filter(function (x) { return x !== id; }));
            track.classList.remove('show');
            return;
          }
          if (j.keep) return; // geçici hata: mevcut durumu koru, silme
          if ((j.status === 'done' || j.status === 'cancelled') && !doneMap()[id]) {
            markDone(id);
            if (j.status === 'done') openRate(id); // servis edildi → puanlama (sipariş başına bir kez)
          }
          trackStatus.textContent = STATUS_TXT[j.status] || j.status;
          track.classList.add('show');
          if (document.body.classList.contains('orders-open')) refreshSheet();
        });
      }
      function openOrders() {
        document.body.classList.remove('sheet-open');
        document.body.classList.remove('cart-open');
        document.body.classList.add('orders-open');
        refreshSheet();
      }
      track.addEventListener('click', openOrders);
      track.addEventListener('keydown', function (ev) { if (ev.key === 'Enter' || ev.key === ' ') { ev.preventDefault(); openOrders(); } });

      // ================= Puanlama (Google Yorum Kalkanı) =================
      // Sipariş servis edildiğinde bir kez açılır; 4-5 yıldız Google'a,
      // 1-3 yıldız sessizce işletme paneline gider.
      var rateStars = Array.prototype.slice.call(document.querySelectorAll('#rateStars .rate-star'));
      var rateComment = document.getElementById('rateComment');
      var rateSend = document.getElementById('rateSend');
      var rateStep1 = document.getElementById('rateStep1');
      var rateStep2 = document.getElementById('rateStep2');
      var rateBigStars = document.getElementById('rateBigStars');
      var rateOid = null, rateVal = 0;
      function isRated(id) {
        try { return !!localStorage.getItem('menuiste_rated_' + id); } catch (e) { return true; }
      }
      function setRated(id) {
        try { localStorage.setItem('menuiste_rated_' + id, '1'); } catch (e) {}
      }
      function paintStars(n) {
        rateStars.forEach(function (b) { b.classList.toggle('on', +b.dataset.star <= n); });
      }
      function openRate(id) {
        if (isRated(id)) return;
        rateOid = id; rateVal = 0;
        paintStars(0);
        rateComment.value = '';
        rateSend.disabled = true;
        rateStep1.hidden = false;
        rateStep2.hidden = true;
        document.body.classList.remove('sheet-open');
        document.body.classList.remove('cart-open');
        document.body.classList.remove('orders-open');
        document.body.classList.add('rate-open');
      }
      // Alt bar "Puanla" butonu — genel değerlendirme (sipariş bağımsız)
      // Alt bar "Garson" — masa belliyse direkt çağır, değilse masa seçtir
      function bbToast(msg) {
        var t = document.createElement('div');
        t.textContent = msg;
        t.style.cssText = 'position:fixed;left:50%;bottom:100px;transform:translateX(-50%);background:#1c1917;color:#fff;padding:11px 18px;border-radius:12px;font-size:14px;font-weight:600;z-index:400;box-shadow:0 10px 34px rgba(0,0,0,.32);opacity:0;transition:opacity .22s;max-width:86%;text-align:center';
        document.body.appendChild(t);
        requestAnimationFrame(function () { t.style.opacity = '1'; });
        setTimeout(function () { t.style.opacity = '0'; setTimeout(function () { t.remove(); }, 300); }, 2400);
      }
      function bbSendWaiter(token, btn) {
        if (btn) btn.disabled = true;
        api('/cagri', { table: token, type: 'waiter' }).then(function (r) {
          if (r.ok && r.j && r.j.ok) { bbToast(UI.called || 'Garson çağrıldı ✓'); }
          else { bbToast(UI.try_again || 'Bir sorun oluştu'); if (btn) btn.disabled = false; }
        }).catch(function () { if (btn) btn.disabled = false; });
      }
      var bbCallBtn = document.getElementById('bbCall');
      if (bbCallBtn) bbCallBtn.addEventListener('click', function () {
        if (CFG.table) { bbSendWaiter(CFG.table); }
        else {
          document.body.classList.remove('sheet-open', 'cart-open', 'orders-open', 'info-open', 'rate-open');
          document.body.classList.add('call-open');
        }
      });
      Array.prototype.slice.call(document.querySelectorAll('.call-table')).forEach(function (b) {
        b.addEventListener('click', function () {
          bbSendWaiter(b.dataset.token, b);
          document.body.classList.remove('call-open');
        });
      });
      rateStars.forEach(function (b) {
        b.addEventListener('click', function () {
          rateVal = +b.dataset.star;
          paintStars(rateVal);
          rateSend.disabled = false;
        });
      });
      rateSend.addEventListener('click', function () {
        if (!rateOid || rateVal < 1 || rateSend.disabled) return;
        rateSend.disabled = true;
        api('/puan', { order: rateOid, rating: rateVal, comment: rateComment.value.trim() }).then(function (r) {
          if (r.ok && r.j.ok) {
            setRated(rateOid);
            // Teşekkür adımı: seçilen yıldızlar + (4-5★ ise) Google daveti
            rateBigStars.innerHTML = '';
            for (var i = 0; i < rateVal; i++) {
              rateBigStars.insertAdjacentHTML('beforeend',
                '<svg viewBox="0 0 24 24" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26"/></svg>');
            }
            var gBox = document.getElementById('rateGoogleBox');
            var sorry = document.getElementById('rateSorryMsg');
            if (r.j.showGoogle && r.j.url) {
              document.getElementById('rateGoogleBtn').href = r.j.url;
              gBox.hidden = false;
              sorry.hidden = true;
            } else {
              gBox.hidden = true;
              sorry.hidden = false;
            }
            rateStep1.hidden = true;
            rateStep2.hidden = false;
          } else if (r.j && r.j.error === 'already_rated') {
            setRated(rateOid);
            closeSheets();
          } else {
            rateSend.disabled = false;
          }
        }).catch(function () { rateSend.disabled = false; });
      });

      setInterval(poll, 8000);
      poll();
    })();
  </script>

  <!-- Izgara (grid) tasarımı: kategori kartı → o kategorinin ürünleri (drill-down) -->
  <script>
  (function () {
    var body = document.body;
    if (!body.classList.contains('tpl-grid')) return;
    var backTitle = document.getElementById('catBackTitle');
    var backBtn = document.getElementById('catBackBtn');
    function openCat(id) {
      var sec = document.getElementById(id);
      if (!sec) return;
      document.querySelectorAll('.tpl-grid .section.active').forEach(function (s) { s.classList.remove('active'); });
      sec.classList.add('active');
      sec.querySelectorAll('.item').forEach(function (it) { it.classList.add('vis'); });
      if (backTitle) backTitle.textContent = sec.getAttribute('data-catname') || '';
      body.classList.add('cat-open');
      window.scrollTo({ top: 0, behavior: 'auto' });
      if (window.lucide) lucide.createIcons();
    }
    function closeCat() {
      body.classList.remove('cat-open');
      document.querySelectorAll('.tpl-grid .section.active').forEach(function (s) { s.classList.remove('active'); });
      window.scrollTo({ top: 0, behavior: 'auto' });
    }
    document.querySelectorAll('.cat-card[data-catjump]').forEach(function (c) {
      c.addEventListener('click', function () { openCat(c.getAttribute('data-catjump')); });
    });
    if (backBtn) backBtn.addEventListener('click', closeCat);
    // Tarayıcı geri tuşu kategori listesine dönsün
    window.addEventListener('popstate', function () { if (body.classList.contains('cat-open')) closeCat(); });
  })();
  </script>

  <!-- Alt sabit bar: mevcut sepet/sipariş fonksiyonlarını yeniden kullanır -->
  <script>
  (function () {
    var bbCart = document.getElementById('bbCart');
    var bbOrders = document.getElementById('bbOrders');
    var bbTop = document.getElementById('bbTop');
    var bbInfo = document.getElementById('bbInfo');
    // Sepet: mevcut cartFab tıklama davranışını çağır
    if (bbCart) bbCart.addEventListener('click', function () {
      var f = document.getElementById('cartFab'); if (f) f.click();
    });
    // Siparişlerim: mevcut sipariş takibi (track) penceresini aç
    if (bbOrders) bbOrders.addEventListener('click', function () {
      var t = document.getElementById('track'); if (t) t.click();
    });
    // Menü: ızgara modundaysa kategorilere dön, değilse başa kaydır
    if (bbTop) bbTop.addEventListener('click', function () {
      if (document.body.classList.contains('cat-open')) {
        var b = document.getElementById('catBackBtn'); if (b) { b.click(); return; }
      }
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    // Bilgi: işletme bilgisi alt-sheet'ini aç (sipariş kapalı olsa da çalışır)
    var infoSheet = document.getElementById('infoSheet');
    if (bbInfo && infoSheet) {
      bbInfo.addEventListener('click', function () {
        var b = document.body;
        b.classList.remove('sheet-open', 'orders-open', 'cart-open', 'rate-open');
        b.classList.add('info-open');
      });
      var closeInfo = function () { document.body.classList.remove('info-open'); };
      // Aşağı kaydırarak kapatma
      var startY = null, scroll = infoSheet.querySelector('.sheet-scroll');
      infoSheet.addEventListener('touchstart', function (ev) {
        if (scroll && scroll.scrollTop === 0) startY = ev.touches[0].clientY;
      }, { passive: true });
      infoSheet.addEventListener('touchmove', function (ev) {
        if (startY !== null && ev.touches[0].clientY - startY > 70) { closeInfo(); startY = null; }
      }, { passive: true });
      infoSheet.addEventListener('touchend', function () { startY = null; });
      // Arka planı (backdrop) tıklayınca ve Escape'te kapan — ürün-sheet JS'i yoksa da güvence
      var bk = document.getElementById('sheetBack');
      if (bk) bk.addEventListener('click', closeInfo);
      document.addEventListener('keydown', function (ev) { if (ev.key === 'Escape') closeInfo(); });
    }
  })();
  </script>

  <!-- Öne çıkanlar: story halka şeridi + tam ekran story viewer -->
  <script>
  (function () {
    'use strict';
    var DATA = window.__STORY_DATA || [];
    var row = document.getElementById('storiesRow');
    if (!DATA.length || !row) return;

    var CUR = (window.CFG && window.CFG.currency) || (typeof CFG !== 'undefined' && CFG.currency) || '';
    var ORDERING = !!(window.CFG ? window.CFG.ordering : (typeof CFG !== 'undefined' && CFG.ordering));
    var ADD_LABEL = (window.CFG && window.CFG.ui && window.CFG.ui.add) || (typeof CFG !== 'undefined' && CFG.ui && CFG.ui.add) || 'Sepete Ekle';
    var DURATION = 4500;

    function esc(t) { var d = document.createElement('div'); d.textContent = t == null ? '' : t; return d.innerHTML; }
    function money(v) {
      var f = (+v).toFixed(2).replace('.', ',');
      if (f.slice(-3) === ',00') f = f.slice(0, -3);
      var parts = f.split(','); parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');
      return parts.join(',');
    }
    function firstLetter(name) { return (name || '?').trim().charAt(0).toLocaleUpperCase('tr-TR'); }

    // ——— Halka şeridi ———
    DATA.forEach(function (p, idx) {
      var btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'story-av';
      btn.setAttribute('aria-label', p.name);
      var imgHtml = p.img
        ? '<span class="story-av-img" style="background-image:url(\'' + esc(p.img).replace(/'/g, '%27') + '\')"></span>'
        : '<span class="story-av-img none">' + esc(firstLetter(p.name)) + '</span>';
      btn.innerHTML = '<span class="story-av-ring">' + imgHtml + '</span>' +
        '<span class="story-av-name">' + esc(p.name) + '</span>';
      btn.addEventListener('click', function () { openViewer(idx); });
      row.appendChild(btn);
    });

    // ——— Tam ekran viewer ———
    var viewer = document.createElement('div');
    viewer.className = 'story-viewer';
    viewer.setAttribute('role', 'dialog');
    viewer.setAttribute('aria-modal', 'true');
    viewer.hidden = true;
    viewer.innerHTML =
      '<div class="story-stage" id="stStage"></div>' +
      '<div class="story-bars" id="stBars"></div>' +
      '<div class="story-top">' +
        '<div class="story-brand"><span class="story-tag" id="stTag"></span></div>' +
        '<button type="button" class="story-x" id="stClose" aria-label="Kapat">&#10005;</button>' +
      '</div>' +
      '<div class="story-nav"><div class="story-prev" id="stPrev"></div><div class="story-next" id="stNext"></div></div>' +
      '<div class="story-info" id="stInfo"></div>';
    document.body.appendChild(viewer);

    var stStage = viewer.querySelector('#stStage');
    var stBars = viewer.querySelector('#stBars');
    var stInfo = viewer.querySelector('#stInfo');
    var stTag = viewer.querySelector('#stTag');
    var cur = 0, timer = null, paused = false;

    stTag.textContent = document.querySelector('.stories-head') ? document.querySelector('.stories-head').textContent.trim() : 'Öne Çıkanlar';

    // İlerleme çubukları (öne çıkan sayısı kadar)
    DATA.forEach(function () {
      var b = document.createElement('div'); b.className = 'story-bar';
      b.innerHTML = '<i></i>'; stBars.appendChild(b);
    });
    var bars = Array.prototype.slice.call(stBars.children);

    function clearTimer() { if (timer) { clearTimeout(timer); timer = null; } }

    function renderSlide(i) {
      var p = DATA[i];
      var slide = document.createElement('div');
      slide.className = 'story-slide' + (p.img ? '' : ' none');
      if (p.img) slide.style.backgroundImage = "url('" + p.img.replace(/'/g, '%27') + "')";
      else slide.innerHTML = '<span class="story-ph">' + esc(firstLetter(p.name)) + '</span>';
      stStage.innerHTML = '';
      stStage.appendChild(slide);

      var html = '';
      if (p.badge) html += '<span class="s-badge">' + esc(p.badge) + '</span>';
      html += '<h3>' + esc(p.name) + '</h3>';
      html += '<div class="s-price">' + money(p.price) + (CUR ? ' ' + esc(CUR) : '') + '</div>';
      if (p.desc) html += '<div class="s-desc">' + esc(p.desc) + '</div>';
      if (ORDERING) {
        html += '<button type="button" class="story-add" id="stAdd">' +
          '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>' +
          '<span>' + esc(ADD_LABEL) + '</span></button>';
      }
      stInfo.innerHTML = html;
      var addBtn = stInfo.querySelector('#stAdd');
      if (addBtn) addBtn.addEventListener('click', function (e) { e.stopPropagation(); addFromStory(p, addBtn); });
    }

    function paintBars(activeIdx) {
      bars.forEach(function (b, i) {
        b.classList.remove('active', 'done');
        var fill = b.querySelector('i');
        fill.style.transition = 'none'; fill.style.width = (i < activeIdx ? '100%' : '0');
        if (i < activeIdx) b.classList.add('done');
      });
    }

    function startTimer() {
      clearTimer();
      var b = bars[cur]; if (!b) return;
      var fill = b.querySelector('i');
      // reflow sonra genişlik animasyonu
      fill.style.transition = 'none'; fill.style.width = '0';
      void fill.offsetWidth;
      b.classList.add('active');
      fill.style.transition = 'width ' + DURATION + 'ms linear';
      fill.style.width = '100%';
      timer = setTimeout(next, DURATION);
    }

    function show(i) {
      cur = i;
      renderSlide(i);
      paintBars(i);
      startTimer();
    }
    function next() { if (cur >= DATA.length - 1) { closeViewer(); } else { show(cur + 1); } }
    function prev() { if (cur > 0) show(cur - 1); else startTimer(); }

    function openViewer(i) {
      viewer.hidden = false;
      // reflow -> geçiş
      void viewer.offsetWidth;
      viewer.classList.add('open');
      document.body.classList.add('story-open');
      show(i);
    }
    function closeViewer() {
      clearTimer();
      viewer.classList.remove('open');
      document.body.classList.remove('story-open');
      setTimeout(function () { if (!viewer.classList.contains('open')) viewer.hidden = true; }, 240);
    }

    function pause() {
      if (paused) return; paused = true; clearTimer();
      var fill = bars[cur] && bars[cur].querySelector('i');
      if (fill) {
        var w = getComputedStyle(fill).width;
        fill.style.transition = 'none'; fill.style.width = w;
      }
    }
    function resume() {
      if (!paused) return; paused = false;
      var b = bars[cur]; if (!b) return;
      var fill = b.querySelector('i');
      var total = b.getBoundingClientRect().width || 1;
      var done = (parseFloat(getComputedStyle(fill).width) || 0) / total;
      var remain = Math.max(300, DURATION * (1 - done));
      void fill.offsetWidth;
      fill.style.transition = 'width ' + remain + 'ms linear';
      fill.style.width = '100%';
      timer = setTimeout(next, remain);
    }

    // Sepete ekle: mevcut sepet mekanizmasını yeniden kullan
    function addFromStory(p, btn) {
      var item = document.querySelector('.item[data-pid="' + p.id + '"]');
      var hasOpts = item && (item.dataset.opt || '') !== '';
      if (hasOpts && item) {
        // Seçenekli ürün: story'yi kapat, ürün detay penceresini aç (seçim yapılsın)
        closeViewer();
        setTimeout(function () { item.click(); }, 260);
        return;
      }
      if (typeof window.__menuAddToCart === 'function') {
        window.__menuAddToCart(p.id, p.name, +p.price, 1, []);
      } else if (item) {
        var q = item.querySelector('[data-qadd]'); if (q) q.click();
      }
      // Geri bildirim + kısa duraklat
      var label = btn.querySelector('span');
      if (!btn.dataset.orig) btn.dataset.orig = label.textContent;
      btn.classList.add('added');
      label.textContent = 'Eklendi ✓';
      pause();
      setTimeout(function () {
        btn.classList.remove('added');
        label.textContent = btn.dataset.orig;
        resume();
      }, 1100);
    }

    // Navigasyon dokunma bölgeleri
    viewer.querySelector('#stPrev').addEventListener('click', function (e) { e.stopPropagation(); prev(); });
    viewer.querySelector('#stNext').addEventListener('click', function (e) { e.stopPropagation(); next(); });
    viewer.querySelector('#stClose').addEventListener('click', function (e) { e.stopPropagation(); closeViewer(); });

    // Basılı tut → duraklat (nav bölgesi)
    var nav = viewer.querySelector('.story-nav');
    var holdTimer = null;
    nav.addEventListener('pointerdown', function () { holdTimer = setTimeout(pause, 220); });
    nav.addEventListener('pointerup', function () { clearTimeout(holdTimer); resume(); });
    nav.addEventListener('pointerleave', function () { clearTimeout(holdTimer); resume(); });
    nav.addEventListener('pointercancel', function () { clearTimeout(holdTimer); resume(); });

    // Aşağı swipe → kapat
    var sy = null, sx = null;
    viewer.addEventListener('touchstart', function (e) { var t = e.touches[0]; sy = t.clientY; sx = t.clientX; }, { passive: true });
    viewer.addEventListener('touchend', function (e) {
      if (sy == null) return;
      var t = e.changedTouches[0];
      var dy = t.clientY - sy, dx = t.clientX - sx;
      if (dy > 90 && Math.abs(dy) > Math.abs(dx)) closeViewer();
      sy = sx = null;
    }, { passive: true });

    // Escape → kapat, ok tuşları
    document.addEventListener('keydown', function (e) {
      if (viewer.hidden || !viewer.classList.contains('open')) return;
      if (e.key === 'Escape') closeViewer();
      else if (e.key === 'ArrowRight') next();
      else if (e.key === 'ArrowLeft') prev();
    });
  })();
  </script>
</body>
</html>
