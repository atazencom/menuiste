<?php
declare(strict_types=1);

// ---------------------------------------------------------------------------
// Firma (restoran) paneli — /panel/*
// Not: /panel/siparisler ve /panel/masalar rotaları panel-ops.php içinde;
// bu dosya onlara dokunmaz, eşleşmeyen yollar alttaki dosyalara düşer.
// ---------------------------------------------------------------------------

if (!str_starts_with($path, '/panel')) return;

// Çeviri etiketleri için Türkçe dil adları
$panelLangNames = ['tr' => 'Türkçe', 'en' => 'İngilizce', 'de' => 'Almanca', 'ru' => 'Rusça', 'ar' => 'Arapça'];

// ---------- Giriş ----------
if ($path === '/panel/login') {
    $error = null;
    if ($method === 'POST') {
        if (!login_guard('panel')) {
            $error = 'Çok fazla deneme — 10 dakika sonra tekrar deneyin.';
        } elseif (!turnstile_verify($_POST['cf-turnstile-response'] ?? '', $_SERVER['REMOTE_ADDR'] ?? '')) {
            $error = 'Güvenlik doğrulaması başarısız. Sayfayı yenileyip tekrar deneyin.';
        } else {
            $slug = trim((string)($_POST['slug'] ?? ''));
            $password = (string)($_POST['password'] ?? '');
            $rest = $slug !== '' ? restaurant_by_slug($slug) : null;
            if ($rest && (int)$rest['active'] && restaurant_verify_password($rest, $password)) {
                login_ok('panel');
                session_regenerate_id(true);
                $_SESSION['panel_rid'] = (int)$rest['id'];
                db()->prepare("UPDATE restaurants SET last_login = datetime('now') WHERE id = ?")->execute([(int)$rest['id']]);
                activity_add('login', (int)$rest['id'], 'Panele giriş yapıldı', 'restaurant');
                redirect('/panel');
            }
            login_fail('panel');
            activity_add('login_fail', $rest ? (int)$rest['id'] : null, 'Kod: ' . ($slug !== '' ? $slug : '—'), 'restaurant');
            $error = 'Restoran kodu veya şifre hatalı';
        }
    }
    view('admin/login', ['s' => ['restaurant_name' => 'Menuiste', 'logo' => ''], 'error' => $error]);
    exit;
}

// ---------- Çıkış ----------
if ($path === '/panel/logout' && $method === 'POST') {
    unset($_SESSION['panel_rid']);
    redirect('/panel/login');
}

// Bu dosyanın işlediği rotalar (diğer /panel yolları — siparişler/masalar — alttaki dosyalara düşer)
$panelHandles = $path === '/panel'
    || $path === '/panel/categories' || preg_match('#^/panel/categories/(\d+)$#', $path)
    || $path === '/panel/products' || $path === '/panel/products/new'
    || preg_match('#^/panel/products/(\d+)(/edit|/tukendi)?$#', $path)
    || $path === '/panel/settings' || $path === '/panel/qr' || $path === '/panel/qr.png'
    || $path === '/panel/odeme-bildir' || $path === '/panel/urun-gorsel-bul'
    || $path === '/panel/ai-asistan' || $path === '/panel/ai-asistan/mesaj'
    || $path === '/panel/ai-menu' || $path === '/panel/ai-besin' || $path === '/panel/ai-cevir'
    || $path === '/panel/push/subscribe' || $path === '/panel/push/unsubscribe' || $path === '/panel/push/test';
if (!$panelHandles) return;

// ---------- Restoran kapsamı ----------
$rest = require_panel();

// ---------- PWA push abonelikleri ----------
if ($path === '/panel/push/subscribe' && $method === 'POST') {
    $body = json_decode(file_get_contents('php://input'), true) ?: [];
    $endpoint = (string)($body['endpoint'] ?? '');
    if ($endpoint === '') json_out(['ok' => false, 'error' => 'no_endpoint'], 422);
    $keys = $body['keys'] ?? [];
    push_subscribe((int)$rest['id'], $endpoint, (string)($keys['p256dh'] ?? ''), (string)($keys['auth'] ?? ''));
    json_out(['ok' => true]);
}
if ($path === '/panel/push/unsubscribe' && $method === 'POST') {
    $body = json_decode(file_get_contents('php://input'), true) ?: [];
    $endpoint = (string)($body['endpoint'] ?? '');
    if ($endpoint !== '') push_unsubscribe($endpoint);
    json_out(['ok' => true]);
}
// Test bildirimi — bu restorana kayıtlı cihazlara anında push gönderir ve sonucu döndürür
if ($path === '/panel/push/test' && $method === 'POST') {
    $results = push_send_collect((int)$rest['id']);
    $okCount = count(array_filter($results, fn($r) => in_array((int)$r['code'], [200, 201, 202], true)));
    json_out(['ok' => $okCount > 0, 'subs' => count($results), 'sent' => $okCount, 'results' => $results]);
}
$rid = (int)$rest['id'];
$s = rest_to_s($rest);
$publicUrl = PUBLIC_URL . '/r/' . $rest['slug'];
$langs = restaurant_langs($rest);
$defaultLang = in_array($rest['default_lang'], $langs, true) ? $rest['default_lang'] : $langs[0];
$extraLangs = array_values(array_diff($langs, [$defaultLang]));

// Nav rozeti: bekleyen (yeni) sipariş sayısı
$ordersBadge = 0;
try {
    $stB = db()->prepare("SELECT COUNT(*) FROM orders WHERE restaurant_id = ? AND status = 'new'");
    $stB->execute([$rid]);
    $ordersBadge = (int)$stB->fetchColumn();
} catch (Throwable $ex) { /* orders tablosu yoksa rozet gösterme */ }

// Ortak görünüm değişkenleri
$shared = [
    's' => $s, 'publicUrl' => $publicUrl, 'rest' => $rest, 'ordersBadge' => $ordersBadge,
    'extraLangs' => $extraLangs, 'langNames' => $panelLangNames,
];

// Çeviri inputlarını (tr_<alan>_<dil>) kaydet
$saveTranslations = function (string $entity, int $entityId, array $fieldMap) use ($rid, $extraLangs): void {
    foreach ($extraLangs as $lng) {
        foreach ($fieldMap as $post => $field) {
            $key = 'tr_' . $post . '_' . $lng;
            if (array_key_exists($key, $_POST)) {
                tr_set($rid, $entity, $entityId, $lng, $field, trim((string)$_POST[$key]));
            }
        }
    }
};

// ---------- Panel (dashboard) ----------
if ($path === '/panel' && $method === 'GET') {
    $profilAlanlar = [
        'logo' => 'Logo', 'tagline' => 'Slogan', 'welcome_message' => 'Karşılama mesajı',
        'wifi' => 'WiFi şifresi', 'phone' => 'Telefon', 'address' => 'Adres', 'instagram' => 'Instagram',
    ];
    $eksikler = [];
    foreach ($profilAlanlar as $alan => $etiket) {
        if (trim((string)($rest[$alan] ?? '')) === '') $eksikler[] = $etiket;
    }
    // Canlı operasyon bölgesi ilk yükleme verisi (sonrası 6 sn'de bir siparisler.json)
    $liveOrders = [];
    $liveCalls = [];
    $liveTabs = [];
    try {
        $liveOrders = orders_for($rid);
        $liveCalls = calls_for($rid);
        $liveTabs = open_tabs_for($rid);
    } catch (Throwable $ex) { /* tablo yoksa boş başla */ }
    view('admin/dashboard', $shared + [
        'page' => 'dashboard',
        'counts' => product_counts($rid),
        'eksikler' => $eksikler,
        'profilYuzde' => (int)round((count($profilAlanlar) - count($eksikler)) / count($profilAlanlar) * 100),
        'liveOrders' => $liveOrders,
        'liveCalls' => $liveCalls,
        'liveTabs' => $liveTabs,
    ]);
    exit;
}

// ---------- Kategoriler ----------
if ($path === '/panel/categories') {
    if ($method === 'POST') {
        $name = trim((string)($_POST['name'] ?? ''));
        if ($name !== '') {
            $sort = (int)($_POST['sort'] ?? 0);
            $cid = category_create($rid, $name, $sort);
            $saveTranslations('category', $cid, ['name' => 'name']);
            ai_autotranslate($rid, 'category', $cid, ['name' => $name], $extraLangs);
            activity_add('category_add', $rid, "Kategori eklendi: {$name}", 'restaurant');
        }
        redirect('/panel/categories');
    }
    $cats = categories_all($rid);
    $catTr = [];
    if ($extraLangs) {
        foreach ($cats as $c) $catTr[(int)$c['id']] = tr_get_all('category', (int)$c['id']);
    }
    view('admin/categories', $shared + ['page' => 'categories', 'cats' => $cats, 'catTr' => $catTr]);
    exit;
}

if (preg_match('#^/panel/categories/(\d+)$#', $path, $m) && $method === 'POST') {
    $cat = category_get((int)$m[1]);
    if ($cat && (int)$cat['restaurant_id'] === $rid) {
        if (($_POST['_action'] ?? '') === 'delete') {
            $catName = (string)$cat['name'];
            category_delete((int)$cat['id']);
            db()->prepare("DELETE FROM translations WHERE entity = 'category' AND entity_id = ?")->execute([(int)$cat['id']]);
            activity_add('category_delete', $rid, "Kategori silindi: {$catName}", 'restaurant');
        } else {
            $name = trim((string)($_POST['name'] ?? ''));
            if ($name !== '') {
                category_update((int)$cat['id'], $name, (int)($_POST['sort'] ?? 0), isset($_POST['active']) ? 1 : 0,
                    trim((string)($_POST['time_from'] ?? '')), trim((string)($_POST['time_to'] ?? '')),
                    (string)($_POST['station'] ?? 'mutfak'));
                $saveTranslations('category', (int)$cat['id'], ['name' => 'name']);
                ai_autotranslate($rid, 'category', (int)$cat['id'], ['name' => $name], $extraLangs);
            }
        }
    }
    redirect('/panel/categories');
}

// ---------- Ürünler ----------
if ($path === '/panel/products' && $method === 'GET') {
    view('admin/products', $shared + ['page' => 'products', 'items' => products_all($rid)]);
    exit;
}

if ($path === '/panel/products/new' && $method === 'GET') {
    $item = ['id' => 0, 'category_id' => 0, 'name' => '', 'description' => '', 'price' => '', 'image' => '', 'active' => 1, 'sort' => 0, 'tags' => '', 'badge' => '', 'sold_out' => 0,
        'calories' => null, 'protein' => null, 'carbs' => null, 'fat' => null, 'ingredients' => '', 'allergens' => '', 'pair_ids' => '', 'options' => ''];
    view('admin/product-form', $shared + [
        'page' => 'products', 'item' => $item, 'cats' => categories_all($rid), 'translations' => [],
        'pairChoices' => products_all($rid),
    ]);
    exit;
}

if (preg_match('#^/panel/products/(\d+)/edit$#', $path, $m) && $method === 'GET') {
    $item = product_get((int)$m[1]);
    if (!$item || (int)$item['restaurant_id'] !== $rid) redirect('/panel/products');
    view('admin/product-form', $shared + [
        'page' => 'products', 'item' => $item, 'cats' => categories_all($rid),
        'translations' => tr_get_all('product', (int)$item['id']),
        'pairChoices' => products_all($rid),
    ]);
    exit;
}

// Formdan etiket + rozet oku (yalnız geçerli anahtarlar)
$readTagsBadge = function (): array {
    $tags = implode(',', array_values(array_intersect((array)($_POST['tags'] ?? []), PRODUCT_TAGS)));
    $badge = (string)($_POST['badge'] ?? '');
    if (!array_key_exists($badge, BADGE_LABELS)) $badge = '';
    return ['tags' => $tags, 'badge' => $badge];
};

// Formdan besin değerleri + içindekiler + alerjenleri oku (hepsi isteğe bağlı)
$readNutrition = function (): array {
    // Virgül destekli ondalık (parse_price benzeri); boş → NULL
    $num = function (string $key): ?float {
        $v = trim((string)($_POST[$key] ?? ''));
        return $v === '' ? null : (float)str_replace(',', '.', $v);
    };
    $cal = trim((string)($_POST['calories'] ?? ''));
    return [
        'calories' => $cal === '' ? null : (int)$cal,
        'protein' => $num('protein'),
        'carbs' => $num('carbs'),
        'fat' => $num('fat'),
        'ingredients' => trim((string)($_POST['ingredients'] ?? '')),
        'allergens' => implode(',', array_values(array_intersect((array)($_POST['allergens'] ?? []), ALLERGENS))),
    ];
};

// Formdan ürün seçeneklerini oku (options_json hidden input) — yapı, sınırlar ve
// tür doğrulaması product_options_normalize'da; bozuk/boş girdi '' olarak saklanır.
$readOptions = function (): array {
    return ['options' => product_options_normalize((string)($_POST['options_json'] ?? ''))];
};

// Formdan "yanında iyi gider" eşleştirmelerini oku
// (yalnız aynı restoranın ürünleri, ürünün kendisi hariç, en fazla 3)
$readPairs = function (int $selfId) use ($rid): array {
    $valid = array_map(fn($p) => (int)$p['id'], products_all($rid));
    $ids = array_map('intval', (array)($_POST['pair_ids'] ?? []));
    $ids = array_values(array_unique(array_intersect($ids, $valid)));
    $ids = array_values(array_diff($ids, [$selfId]));
    return ['pair_ids' => implode(',', array_slice($ids, 0, 3))];
};

if ($path === '/panel/products' && $method === 'POST') {
    $name = trim((string)($_POST['name'] ?? ''));
    $cat = category_get((int)($_POST['category_id'] ?? 0));
    if ($name !== '' && $cat && (int)$cat['restaurant_id'] === $rid) {
        $pid = product_create([
            'category_id' => (int)$cat['id'],
            'name' => $name,
            'description' => trim((string)($_POST['description'] ?? '')),
            'price' => parse_price($_POST['price'] ?? '0'),
            'image' => handle_image_upload('image') ?? claim_auto_image('auto_image') ?? '',
            'active' => isset($_POST['active']) ? 1 : 0,
            'sort' => (int)($_POST['sort'] ?? 0),
        ] + $readTagsBadge() + $readNutrition() + $readPairs(0) + $readOptions());
        $saveTranslations('product', $pid, ['name' => 'name', 'desc' => 'description', 'ing' => 'ingredients']);
        ai_autotranslate($rid, 'product', $pid, ['name' => $name, 'description' => trim((string)($_POST['description'] ?? '')), 'ingredients' => trim((string)($_POST['ingredients'] ?? ''))], $extraLangs);
        activity_add('product_add', $rid, "Ürün eklendi: {$name}", 'restaurant');
    }
    redirect('/panel/products');
}

// Tek dokunuş "Tükendi / Satışta" değiştirme (fetch → JSON)
if (preg_match('#^/panel/products/(\d+)/tukendi$#', $path, $m) && $method === 'POST') {
    $item = product_get((int)$m[1]);
    if (!$item || (int)$item['restaurant_id'] !== $rid) json_out(['ok' => false, 'error' => 'not_found'], 404);
    $new = (int)($item['sold_out'] ?? 0) ? 0 : 1;
    product_set_sold_out((int)$item['id'], $new);
    json_out(['ok' => true, 'sold_out' => $new]);
}

// AI ile anlık çeviri (ürün formu "Otomatik Çevir" butonu) — kaydetmeden çevirileri döndürür
if ($path === '/panel/ai-cevir' && $method === 'POST') {
    $name = trim((string)($_POST['name'] ?? ''));
    if ($name === '') json_out(['ok' => false, 'error' => 'Önce Türkçe ad girin.'], 400);
    if (!$extraLangs) json_out(['ok' => false, 'error' => 'Ek dil tanımlı değil.'], 400);
    $out = ai_translate_fields([
        'name' => $name,
        'description' => trim((string)($_POST['description'] ?? '')),
        'ingredients' => trim((string)($_POST['ingredients'] ?? '')),
    ], $extraLangs);
    if (isset($out['_error'])) json_out(['ok' => false, 'error' => (string)$out['_error']], 500);
    json_out(['ok' => true, 'tr' => $out]);
}

if (preg_match('#^/panel/products/(\d+)$#', $path, $m) && $method === 'POST') {
    $item = product_get((int)$m[1]);
    if ($item && (int)$item['restaurant_id'] === $rid) {
        if (($_POST['_action'] ?? '') === 'delete') {
            delete_image($item['image']);
            product_delete((int)$item['id']);
            db()->prepare("DELETE FROM translations WHERE entity = 'product' AND entity_id = ?")->execute([(int)$item['id']]);
            activity_add('product_delete', $rid, "Ürün silindi: " . (string)$item['name'], 'restaurant');
        } else {
            $name = trim((string)($_POST['name'] ?? ''));
            $cat = category_get((int)($_POST['category_id'] ?? 0));
            $categoryId = ($cat && (int)$cat['restaurant_id'] === $rid) ? (int)$cat['id'] : (int)$item['category_id'];
            $image = $item['image'];
            if ($new = handle_image_upload('image')) {
                delete_image($image);
                $image = $new;
            } elseif (($auto = claim_auto_image('auto_image')) !== null) {
                delete_image($image);
                $image = $auto;
            }
            if ($name !== '') {
                product_update((int)$item['id'], [
                    'category_id' => $categoryId,
                    'name' => $name,
                    'description' => trim((string)($_POST['description'] ?? '')),
                    'price' => parse_price($_POST['price'] ?? '0'),
                    'image' => $image,
                    'active' => isset($_POST['active']) ? 1 : 0,
                    'sort' => (int)($_POST['sort'] ?? 0),
                ] + $readTagsBadge() + $readNutrition() + $readPairs((int)$item['id']) + $readOptions());
                $saveTranslations('product', (int)$item['id'], ['name' => 'name', 'desc' => 'description', 'ing' => 'ingredients']);
                ai_autotranslate($rid, 'product', (int)$item['id'], ['name' => $name, 'description' => trim((string)($_POST['description'] ?? '')), 'ingredients' => trim((string)($_POST['ingredients'] ?? ''))], $extraLangs);
            }
        }
    }
    redirect('/panel/products');
}

// ---------- AI: Fotoğraftan menü aktarma ----------
if ($path === '/panel/ai-menu') {
    if (!empty($_SESSION['is_demo'])) redirect('/panel/products'); // demo: ücretli AI kapalı
    $aiShared = $shared + ['page' => 'products'];

    // ADIM 3 (POST onay): önizlemede seçilen satırları menüye ekle
    if ($method === 'POST' && ($_POST['_stage'] ?? '') === 'confirm') {
        // Mevcut kategorilerle ad bazlı eşleştirme (büyük/küçük harf duyarsız)
        $catMap = [];
        foreach (categories_all($rid) as $c) $catMap[mb_strtolower(trim((string)$c['name']), 'UTF-8')] = (int)$c['id'];
        $addedCats = 0;
        $addedProds = 0;
        foreach ((array)($_POST['items'] ?? []) as $row) {
            if (!is_array($row) || empty($row['selected'])) continue;
            $name = mb_substr(trim((string)($row['name'] ?? '')), 0, 200);
            $catName = mb_substr(trim((string)($row['cat'] ?? '')), 0, 120);
            if ($name === '' || $catName === '') continue;
            $ck = mb_strtolower($catName, 'UTF-8');
            if (!isset($catMap[$ck])) {
                $catMap[$ck] = category_create($rid, $catName, 0);
                $addedCats++;
            }
            product_create([
                'category_id' => $catMap[$ck],
                'name' => $name,
                'description' => mb_substr(trim((string)($row['desc'] ?? '')), 0, 500),
                'price' => parse_price($row['price'] ?? '0'),
                'image' => '',
                'active' => 1,
                'sort' => 0,
            ]);
            $addedProds++;
        }
        // İçe aktarılan Türkçe menüyü etkin ek dillere otomatik çevir
        ai_translate_menu($rid, $rest);
        view('admin/ai-import', $aiShared + ['step' => 'done', 'addedCats' => $addedCats, 'addedProds' => $addedProds]);
        exit;
    }

    // ADIM 2 (POST foto): görselleri AI'a gönder, düzenlenebilir önizleme üret
    if ($method === 'POST') {
        $backWithError = function (string $msg) use ($aiShared): never {
            view('admin/ai-import', $aiShared + ['step' => 'upload', 'error' => $msg]);
            exit;
        };
        $images = [];
        if (!empty($_FILES['photos']) && is_array($_FILES['photos']['name'] ?? null)) {
            $n = min(3, count($_FILES['photos']['name']));
            for ($i = 0; $i < $n; $i++) {
                if (($_FILES['photos']['error'][$i] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) continue;
                if (($_FILES['photos']['size'][$i] ?? 0) > 8 * 1024 * 1024) {
                    $backWithError('Fotoğraf 8 MB sınırını aşıyor. Lütfen daha küçük bir görsel yükleyin.');
                }
                $tmp = (string)$_FILES['photos']['tmp_name'][$i];
                $mime = is_uploaded_file($tmp) ? (string)mime_content_type($tmp) : '';
                if (!in_array($mime, ['image/jpeg', 'image/png'], true)) {
                    $backWithError('Yalnızca JPG veya PNG formatında menü fotoğrafı yükleyebilirsiniz.');
                }
                $images[] = 'data:' . $mime . ';base64,' . base64_encode((string)file_get_contents($tmp));
            }
        }
        if (!$images) $backWithError('Lütfen en az bir menü fotoğrafı seçin (JPG/PNG, en fazla 8 MB).');

        $content = [['type' => 'text', 'text' => 'Bu menü fotoğraf(lar)ındaki tüm kategori ve ürünleri çıkar.']];
        foreach ($images as $du) $content[] = ['type' => 'image_url', 'image_url' => ['url' => $du]];
        $resp = openai_json([
            ['role' => 'system', 'content' => 'Restoran menüsü fotoğraf(lar)ından yapılandırılmış veri çıkar. Yalnızca şu JSON şemasıyla yanıt ver: {"categories":[{"name":"kategori adı","items":[{"name":"ürün adı","description":"kısa açıklama, fotoğrafta yoksa boş","price":0}]}]}. "price" sayı olmalı (TL); fiyat okunamıyorsa 0 yaz. Türkçe adları fotoğraftaki gibi aynen koru, fotoğrafta olmayan ürün uydurma.'],
            ['role' => 'user', 'content' => $content],
        ]);
        if (isset($resp['_error'])) {
            $backWithError('AI şu anda yanıt veremedi, lütfen tekrar deneyin. (' . $resp['_error'] . ')');
        }
        // AI çıktısını normalize et
        $aiCats = [];
        foreach ((array)($resp['categories'] ?? []) as $c) {
            if (!is_array($c)) continue;
            $cname = mb_substr(trim((string)($c['name'] ?? '')), 0, 120);
            if ($cname === '') continue;
            $items = [];
            foreach ((array)($c['items'] ?? []) as $it) {
                if (!is_array($it)) continue;
                $iname = mb_substr(trim((string)($it['name'] ?? '')), 0, 200);
                if ($iname === '') continue;
                $items[] = [
                    'name' => $iname,
                    'description' => mb_substr(trim((string)($it['description'] ?? '')), 0, 500),
                    'price' => max(0.0, (float)str_replace(',', '.', (string)($it['price'] ?? 0))),
                ];
            }
            if ($items) $aiCats[] = ['name' => $cname, 'items' => $items];
        }
        if (!$aiCats) $backWithError('Fotoğrafta okunabilir menü ürünü bulunamadı. Daha net veya yakından çekilmiş bir fotoğraf deneyin.');
        view('admin/ai-import', $aiShared + ['step' => 'preview', 'aiCats' => $aiCats]);
        exit;
    }

    // ADIM 1 (GET): fotoğraf yükleme ekranı
    view('admin/ai-import', $aiShared + ['step' => 'upload', 'error' => null]);
    exit;
}

// ---------- AI: Besin değeri / alerjen tahmini (ürün formu — fetch JSON) ----------
if ($path === '/panel/ai-besin' && $method === 'POST') {
    if (!empty($_SESSION['is_demo'])) json_out(['ok' => false, 'error' => 'Demo modunda yapay zekâ özellikleri kapalıdır.'], 403);
    $body = json_decode((string)file_get_contents('php://input'), true);
    $body = is_array($body) ? $body : [];
    $name = mb_substr(trim((string)($body['name'] ?? '')), 0, 200);
    $desc = mb_substr(trim((string)($body['description'] ?? '')), 0, 500);
    if ($name === '') json_out(['ok' => false, 'error' => 'Önce ürün adını yazın.'], 422);
    $resp = openai_json([
        ['role' => 'system', 'content' => 'Türk mutfağı yemeği için porsiyon başına TAHMİNİ besin bilgisi ver. Yalnızca şu JSON şemasıyla yanıt ver: {"calories":int,"protein":float,"carbs":float,"fat":float,"ingredients":"virgülle ayrılmış Türkçe malzeme listesi","allergens":["yalnızca şu anahtarlardan uygun olanlar: gluten,sut,yumurta,findik,soya,balik,kabuklu,susam,hardal,kereviz"],"description":"menüye uygun 1 cümlelik iştah açıcı Türkçe açıklama"}. Emin olmadığın alerjeni EKLEME.'],
        ['role' => 'user', 'content' => 'Yemek adı: ' . $name . ($desc !== '' ? "\nMevcut açıklama: " . $desc : '')],
    ], 700);
    if (isset($resp['_error'])) {
        json_out(['ok' => false, 'error' => 'AI şu anda yanıt veremedi, lütfen tekrar deneyin.'], 502);
    }
    $num = fn(mixed $v): float => max(0.0, (float)str_replace(',', '.', (string)$v));
    json_out(['ok' => true,
        'calories' => max(0, (int)$num($resp['calories'] ?? 0)),
        'protein' => round($num($resp['protein'] ?? 0), 1),
        'carbs' => round($num($resp['carbs'] ?? 0), 1),
        'fat' => round($num($resp['fat'] ?? 0), 1),
        'ingredients' => mb_substr(trim((string)($resp['ingredients'] ?? '')), 0, 500),
        'allergens' => array_values(array_intersect(array_map(fn($a) => trim((string)$a), (array)($resp['allergens'] ?? [])), ALLERGENS)),
        'description' => mb_substr(trim((string)($resp['description'] ?? '')), 0, 300),
    ]);
}

// ---------- AI: Menüyü otomatik çevir (elle tetik — tüm menüyü ek dillere) ----------
if ($path === '/panel/ai-cevir' && $method === 'POST') {
    if (!empty($_SESSION['is_demo'])) json_out(['ok' => false, 'error' => 'Demo modunda yapay zekâ özellikleri kapalıdır.'], 403);
    $targets = array_values(array_diff(restaurant_langs($rest), [$rest['default_lang'] ?: 'tr']));
    if (!$targets) json_out(['ok' => false, 'error' => 'Menünüz tek dilli. Önce Ayarlar\'dan başka dil ekleyin.'], 422);
    $count = ai_translate_menu($rid, $rest);
    if ($count === 0) json_out(['ok' => false, 'error' => 'Çevrilecek yeni öğe yok ya da çeviri alınamadı.'], 502);
    json_out(['ok' => true, 'langs' => $targets, 'count' => $count]);
}

// ---------- Ayarlar ----------
if ($path === '/panel/settings') {
    if ($method === 'POST') {
        $fields = [
            'name' => trim((string)($_POST['restaurant_name'] ?? '')) ?: $rest['name'],
            'tagline' => trim((string)($_POST['tagline'] ?? '')),
            'currency' => trim((string)($_POST['currency'] ?? '')) ?: '₺',
            'phone' => trim((string)($_POST['phone'] ?? '')),
            'address' => trim((string)($_POST['address'] ?? '')),
            'instagram' => ltrim(trim((string)($_POST['instagram'] ?? '')), '@'),
            'wifi' => trim((string)($_POST['wifi'] ?? '')),
            'welcome_message' => trim((string)($_POST['welcome_message'] ?? '')),
            'announcement' => mb_substr(trim((string)($_POST['announcement'] ?? '')), 0, 200),
            // Sipariş anahtarı yalnız Profesyonel pakette form üzerinden yönetilir;
            // Standart'ta form alanı yok → mevcut değer korunur (yükseltmede sıfırlanmaz).
            'ordering_enabled' => plan_is_pro($rest) ? (isset($_POST['ordering_enabled']) ? 1 : 0) : (int)$rest['ordering_enabled'],
            // Menü tasarımı (tüm paketler): list | grid | showcase
            'menu_template' => in_array($_POST['menu_template'] ?? '', ['list', 'grid', 'showcase'], true) ? $_POST['menu_template'] : ($rest['menu_template'] ?? 'list'),
        ];

        // Google yorum bağlantısı (yalnız http/https URL; boş = kapalı)
        $gUrl = trim((string)($_POST['google_review_url'] ?? ''));
        $fields['google_review_url'] = preg_match('#^https?://\S+$#', $gUrl) ? mb_substr($gUrl, 0, 500) : '';

        // İşletme profili
        $fields['about'] = mb_substr(trim((string)($_POST['about'] ?? '')), 0, 2000);
        $fields['iban'] = mb_substr(trim((string)($_POST['iban'] ?? '')), 0, 40);
        $fields['iban_name'] = mb_substr(trim((string)($_POST['iban_name'] ?? '')), 0, 120);
        $fields['whatsapp'] = mb_substr(trim((string)($_POST['whatsapp'] ?? '')), 0, 30);

        // Çalışma saatleri: kapalı işaretsiz + geçerli saat aralığı olan günler
        $wh = [];
        foreach (array_keys(wh_days()) as $d) {
            if (isset($_POST['wh_' . $d . '_closed'])) continue;
            $from = trim((string)($_POST['wh_' . $d . '_from'] ?? ''));
            $to = trim((string)($_POST['wh_' . $d . '_to'] ?? ''));
            if (preg_match('/^\d{1,2}:\d{2}$/', $from) && preg_match('/^\d{1,2}:\d{2}$/', $to)) {
                $wh[$d] = [$from, $to];
            }
        }
        $fields['working_hours'] = $wh ? json_encode($wh, JSON_UNESCAPED_UNICODE) : '';


        // Tema rengi (#rrggbb)
        $color = trim((string)($_POST['theme_color'] ?? ''));
        $fields['theme_color'] = preg_match('/^#[0-9a-fA-F]{6}$/', $color) ? strtolower($color) : $rest['theme_color'];

        // Diller: yalnız desteklenenler, en az bir dil; varsayılan dil listede olmalı
        $posted = array_values(array_intersect((array)($_POST['languages'] ?? []), array_keys(LANGS)));
        if (!$posted) $posted = $langs;
        $default = (string)($_POST['default_lang'] ?? $defaultLang);
        if (!in_array($default, $posted, true)) $default = $posted[0];
        $fields['languages'] = implode(',', $posted);
        $fields['default_lang'] = $default;

        // Şifre (boşsa değişmez)
        $newPassword = (string)($_POST['new_password'] ?? '');
        if (trim($newPassword) !== '') $fields['password'] = $newPassword;

        // Logo
        if ($logo = handle_image_upload('logo')) {
            delete_image($rest['logo']);
            $fields['logo'] = $logo;
        }

        restaurant_update($rid, $fields);
        redirect('/panel/settings?saved=1');
    }
    view('admin/settings', $shared + ['page' => 'settings', 'saved' => isset($_GET['saved']),
        'payCode'     => restaurant_pay_code($rest),
        'payBank'     => setting_get('payment_bank'),
        'payName'     => setting_get('payment_name'),
        'payIban'     => setting_get('payment_iban'),
        'payNote'     => setting_get('payment_note'),
    ]);
    exit;
}

// ---------- AI Asistan (Profesyonel) ----------
if ($path === '/panel/ai-asistan' && $method === 'GET') {
    view('admin/ai-asistan', $shared + ['page' => 'ai-asistan']);
    exit;
}
if ($path === '/panel/ai-asistan/mesaj' && $method === 'POST') {
    // Demo dahil açık — demo 20 dk'da sıfırlandığı için değişiklikler kalıcı olmaz.
    $body = json_decode((string)file_get_contents('php://input'), true) ?: [];
    $history = is_array($body['history'] ?? null) ? $body['history'] : [];
    $image = is_string($body['image'] ?? null) ? $body['image'] : '';
    if (strlen($image) > 8_000_000) $image = ''; // ~8MB üstü görseli yok say
    json_out(ai_asis_chat($rid, $rest, $history, $image));
}

// ---------- Otomatik ürün görseli bul (Profesyonel) ----------
if ($path === '/panel/urun-gorsel-bul' && $method === 'POST') {
    $body = json_decode((string)file_get_contents('php://input'), true) ?: [];
    $name = trim((string)($body['name'] ?? ''));
    $res = product_find_image($name);
    if (isset($res['error'])) json_out(['ok' => false, 'error' => $res['error']]);
    json_out(['ok' => true, 'file' => $res['file'], 'url' => '/uploads/' . $res['file'], 'source' => $res['source']]);
}

// ---------- Ödeme bildir + dekont OCR (abonelik yenileme) ----------
if ($path === '/panel/odeme-bildir' && $method === 'POST') {
    $amount = mb_substr(trim((string)($_POST['amount'] ?? '')), 0, 30);
    $note   = mb_substr(trim((string)($_POST['note'] ?? '')), 0, 300);
    $payCode = restaurant_pay_code($rest);

    // Bekleyen bildirim var mı? (dekont eşleşirse yine de otomatik onaylayabiliriz)
    $stP = db()->prepare("SELECT COUNT(*) FROM payment_notifications WHERE restaurant_id = ? AND status = 'pending'");
    $stP->execute([$rid]);
    $hasPending = (int)$stP->fetchColumn() > 0;

    // Dekont yüklendiyse: kaydet + OCR ile referans kodunu ara
    $receipt = receipt_store('receipt'); // ['name','abs','mime'] | null
    if ($receipt) {
        activity_add('payment_receipt', $rid, 'Dekont yüklendi', 'restaurant');
        $ocr = receipt_ocr($receipt['abs'], $receipt['mime'], $payCode);

        if ($ocr['matched']) {
            // ✓ Kod eşleşti → aboneliği 30 gün uzat, otomatik onayla
            $today = new DateTime('today');
            $cur = trim((string)($rest['expires_at'] ?? ''));
            $curDt = $cur !== '' ? DateTime::createFromFormat('Y-m-d', substr($cur, 0, 10)) : false;
            $base = ($curDt && $curDt > $today) ? $curDt : $today;
            $base->modify('+30 days');
            $newExp = $base->format('Y-m-d');
            restaurant_update($rid, ['expires_at' => $newExp]);
            db()->prepare("INSERT INTO payment_notifications (restaurant_id, amount, note, status, resolved_at, receipt, method, ocr_amount, ocr_matched, ocr_raw)
                VALUES (?, ?, ?, 'approved', datetime('now'), ?, 'auto', ?, 1, ?)")
                ->execute([$rid, $amount !== '' ? $amount : $ocr['amount'], $note, $receipt['name'], $ocr['amount'], $ocr['summary']]);
            db()->prepare("DELETE FROM settings WHERE key LIKE ?")->execute(["remind_{$rid}_%"]);
            activity_add('payment_auto_approve', $rid, "Dekont eşleşti (kod {$payCode}) — abonelik {$newExp} tarihine uzatıldı", 'restaurant');
            // Bildirimler (sessiz)
            if (!empty($rest['email'])) mail_payment_approved((string)$rest['email'], (string)$rest['name'], $newExp);
            if (!empty($rest['phone'])) sms_send((string)$rest['phone'], "menuiste: Odemeniz otomatik onaylandi. Aboneliginiz {$newExp} tarihine uzatildi. Tesekkurler!");
            telegram_notify("✅ OTOMATİK ONAY: \"{$rest['name']}\" dekontu koduyla eşleşti. Abonelik {$newExp} tarihine uzatıldı.");
            redirect('/panel/settings?odeme=auto#abonelik');
        }

        // Kod eşleşmedi → manuel incelemeye al (dekont + OCR özeti ekli)
        if ($hasPending) {
            // Var olan bekleyeni dekontla güncelle
            db()->prepare("UPDATE payment_notifications SET receipt = ?, method = 'manual', ocr_amount = ?, ocr_matched = 0, ocr_raw = ?
                WHERE restaurant_id = ? AND status = 'pending'")
                ->execute([$receipt['name'], $ocr['amount'], $ocr['summary'], $rid]);
        } else {
            db()->prepare("INSERT INTO payment_notifications (restaurant_id, amount, note, receipt, method, ocr_amount, ocr_matched, ocr_raw)
                VALUES (?, ?, ?, ?, 'manual', ?, 0, ?)")
                ->execute([$rid, $amount !== '' ? $amount : $ocr['amount'], $note, $receipt['name'], $ocr['amount'], $ocr['summary']]);
        }
        $amtTxt = ($ocr['amount'] ?: $amount) !== '' ? ' Tutar: ' . ($ocr['amount'] ?: $amount) . '.' : '';
        telegram_notify("💰 Dekont bildirimi: \"{$rest['name']}\" dekont yükledi ancak kod ({$payCode}) okunamadı — manuel onay gerekli.{$amtTxt} menuiste.com.tr/admin");
        $adminPhone = setting_get('admin_phone');
        if ($adminPhone !== '') sms_send($adminPhone, "menuiste: {$rest['name']} dekont yukledi (kod eslesmedi). Manuel onay icin admin panele girin.");
        redirect('/panel/settings?odeme=review#abonelik');
    }

    // Dekont yok — klasik bildirim (bekleyen varsa engelle)
    if ($hasPending) redirect('/panel/settings?odeme=zaten#abonelik');
    db()->prepare('INSERT INTO payment_notifications (restaurant_id, amount, note) VALUES (?, ?, ?)')
        ->execute([$rid, $amount, $note]);
    $amtTxt = $amount !== '' ? " Tutar: {$amount}." : '';
    telegram_notify("💰 Ödeme bildirimi: \"{$rest['name']}\" ödeme yaptığını bildirdi.{$amtTxt} Onaylamak için: menuiste.com.tr/admin");
    $adminPhone = setting_get('admin_phone');
    if ($adminPhone !== '') sms_send($adminPhone, "menuiste: {$rest['name']} odeme bildirdi.{$amtTxt} Onaylamak icin admin panele girin.");
    redirect('/panel/settings?odeme=ok#abonelik');
}

// ---------- QR ----------
if ($path === '/panel/qr' && $method === 'GET') {
    view('admin/qr', $shared + ['page' => 'qr', 'qrDataUrl' => qr_data_url($publicUrl)]);
    exit;
}

if ($path === '/panel/qr.png' && $method === 'GET') {
    $png = qr_png($publicUrl);
    header('Content-Type: image/png');
    header('Content-Disposition: attachment; filename="menu-qr.png"');
    header('Content-Length: ' . strlen($png));
    echo $png;
    exit;
}

// Eşleşmeyen /panel yolları (ör. siparişler, masalar) alttaki dosyalara düşer
return;
