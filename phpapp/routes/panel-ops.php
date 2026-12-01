<?php
declare(strict_types=1);
// Firma paneli — operasyon rotaları: canlı sipariş panosu, çağrılar, masa yönetimi + QR kart
// $path ve $method index.php kapsamından gelir; eşleşen rota çıktı verip exit eder.

// ---------- Sipariş panosu ----------

// GET /panel/siparisler — canlı pano görünümü
if ($path === '/panel/siparisler' && $method === 'GET') {
    $rest = require_panel();
    $rid = (int)$rest['id'];
    $orders = orders_for($rid);
    // Kabuk rozeti: bekleyen (yeni) sipariş sayısı
    $ordersBadge = count(array_filter($orders, fn($o) => ($o['status'] ?? '') === 'new'));
    view('admin/orders', [
        'rest' => $rest,
        's' => rest_to_s($rest),
        'page' => 'orders',
        'orders' => $orders,
        'calls' => calls_for($rid),
        'ordersBadge' => $ordersBadge,
    ]);
    exit;
}

// GET /panel/siparisler.json — poll ucu (siparişler + çağrılar)

// GET /panel/gecmis — sipariş geçmişi (tarih filtreli + günlük ciro)
if ($path === '/panel/gecmis' && $method === 'GET') {
    $rest = require_panel();
    $rid = (int)$rest['id'];
    $gunExplicit = (bool)preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['gun'] ?? '');
    $gun = $gunExplicit ? $_GET['gun'] : date('Y-m-d');
    // Gün seçilmediyse ve bugün sipariş yoksa, en son sipariş olan güne düş (boş görünmesin)
    if (!$gunExplicit) {
        $ld = db()->prepare("SELECT date(created_at, '+3 hours') FROM orders WHERE restaurant_id = ? ORDER BY id DESC LIMIT 1");
        $ld->execute([$rid]);
        $latest = $ld->fetchColumn();
        if ($latest) $gun = (string)$latest;
    }
    $st = db()->prepare("SELECT o.*, t.name AS table_name FROM orders o LEFT JOIN tables t ON t.id = o.table_id
        WHERE o.restaurant_id = ? AND date(o.created_at, '+3 hours') = ? ORDER BY o.id DESC");
    $st->execute([$rid, $gun]);
    $gecmis = $st->fetchAll();
    $sti = db()->prepare('SELECT * FROM order_items WHERE order_id = ?');
    foreach ($gecmis as &$o) { $sti->execute([$o['id']]); $o['items'] = $sti->fetchAll(); }
    unset($o);
    $ciro = array_sum(array_map(fn($o) => $o['status'] === 'cancelled' ? 0 : (float)$o['total'], $gecmis));
    // Son 14 günün özeti
    $st = db()->prepare("SELECT date(created_at, '+3 hours') AS gun, COUNT(*) AS adet,
        SUM(CASE WHEN status = 'cancelled' THEN 0 ELSE total END) AS ciro
        FROM orders WHERE restaurant_id = ? AND created_at > datetime('now', '-14 days')
        GROUP BY date(created_at, '+3 hours') ORDER BY gun DESC");
    $st->execute([$rid]);
    $gunler = $st->fetchAll();
    $stB = db()->prepare("SELECT COUNT(*) FROM orders WHERE restaurant_id = ? AND status = 'new'");
    $stB->execute([$rid]);
    view('admin/order-history', [
        'rest' => $rest, 's' => rest_to_s($rest), 'page' => 'orders',
        'ordersBadge' => (int)$stB->fetchColumn(),
        'gun' => $gun, 'gecmis' => $gecmis, 'ciro' => $ciro, 'gunler' => $gunler,
    ]);
    exit;
}

if ($path === '/panel/siparisler.json' && $method === 'GET') {
    $rest = require_panel();
    $rid = (int)$rest['id'];
    json_out(['orders' => orders_for($rid), 'calls' => calls_for($rid), 'openTabs' => open_tabs_for($rid)]);
}

// GET /panel/siparisler/{id}/fis — mutfak fişi (80mm termal yazıcı düzeni)
if ($method === 'GET' && preg_match('#^/panel/siparisler/(\d+)/fis$#', $path, $m)) {
    $rest = require_panel();
    $order = order_get((int)$m[1]);
    if (!$order || (int)$order['restaurant_id'] !== (int)$rest['id']) { http_response_code(404); exit('404'); }
    view('admin/receipt', ['rest' => $rest, 'order' => $order]);
    exit;
}

// POST /panel/siparisler/{id}/durum — durum değiştir (preparing|done|cancelled)
if ($method === 'POST' && preg_match('#^/panel/siparisler/(\d+)/durum$#', $path, $m)) {
    $rest = require_panel();
    $oid = (int)$m[1];
    $order = order_get($oid);
    if (!$order || (int)$order['restaurant_id'] !== (int)$rest['id']) {
        json_out(['ok' => false, 'error' => 'not_found'], 404);
    }
    $status = (string)($_POST['status'] ?? '');
    if (!in_array($status, ['preparing', 'done', 'cancelled'], true)) {
        json_out(['ok' => false, 'error' => 'invalid_status'], 400);
    }
    order_set_status($oid, $status);
    $stLabel = ['preparing' => 'hazırlanıyor', 'done' => 'tamamlandı', 'cancelled' => 'iptal edildi'][$status] ?? $status;
    activity_add('order_status', (int)$rest['id'], "Sipariş #{$oid} {$stLabel}", 'restaurant');
    json_out(['ok' => true, 'id' => $oid, 'status' => $status]);
}

// POST /panel/cagri/{id}/tamam — çağrıyı çözüldü işaretle
if ($method === 'POST' && preg_match('#^/panel/cagri/(\d+)/tamam$#', $path, $m)) {
    $rest = require_panel();
    $cid = (int)$m[1];
    $mine = false;
    foreach (calls_for((int)$rest['id']) as $c) {
        if ((int)$c['id'] === $cid) { $mine = true; break; }
    }
    if (!$mine) json_out(['ok' => false, 'error' => 'not_found'], 404);
    call_resolve($cid);
    json_out(['ok' => true, 'id' => $cid]);
}

// ---------- Adisyon (masa açık hesabı) ----------
// Açık adisyon: masanın closed_at IS NULL (durum 'done' dahil, iptaller hariç) tüm siparişleri.

// GET /panel/adisyon — masa bazlı açık hesap kartları
if ($path === '/panel/adisyon' && $method === 'GET') {
    $rest = require_panel();
    $rid = (int)$rest['id'];
    $st = db()->prepare("SELECT o.* FROM orders o
        WHERE o.restaurant_id = ? AND o.table_id IS NOT NULL AND o.closed_at IS NULL AND o.status != 'cancelled'
        ORDER BY o.id");
    $st->execute([$rid]);
    $sti = db()->prepare('SELECT * FROM order_items WHERE order_id = ?');
    // table_id => ['count' => sipariş sayısı, 'total' => toplam, 'items' => ad => birleşik adet]
    $openTabs = [];
    foreach ($st->fetchAll() as $o) {
        $tid = (int)$o['table_id'];
        $openTabs[$tid]['count'] = ($openTabs[$tid]['count'] ?? 0) + 1;
        $openTabs[$tid]['total'] = ($openTabs[$tid]['total'] ?? 0.0) + (float)$o['total'];
        $sti->execute([$o['id']]);
        foreach ($sti->fetchAll() as $it) {
            // Seçenekli kalemler ayrı satırda toplanır: "Izgara Köfte (1.5 Porsiyon, Kaşar)"
            $ad = $it['name'] . (trim((string)($it['options'] ?? '')) !== '' ? ' (' . $it['options'] . ')' : '');
            $openTabs[$tid]['items'][$ad] = ($openTabs[$tid]['items'][$ad] ?? 0) + (int)$it['qty'];
        }
    }
    $ordersBadge = 0;
    try {
        $stB = db()->prepare("SELECT COUNT(*) FROM orders WHERE restaurant_id = ? AND status = 'new'");
        $stB->execute([$rid]);
        $ordersBadge = (int)$stB->fetchColumn();
    } catch (Throwable $ex) { /* rozet opsiyonel */ }
    view('admin/tabs', [
        'rest' => $rest,
        's' => rest_to_s($rest),
        'page' => 'tabs',
        'tables' => tables_for($rid),
        'openTabs' => $openTabs,
        'products' => products_all($rid),
        'categories' => categories_all($rid),
        'ordersBadge' => $ordersBadge,
    ]);
    exit;
}

// POST /panel/adisyon/manuel-siparis — QR kullanmayan müşteri için garsonun elle girdiği sipariş
if ($path === '/panel/adisyon/manuel-siparis' && $method === 'POST') {
    $rest = require_panel();
    $rid = (int)$rest['id'];
    $tableId = (int)($_POST['table_id'] ?? 0);
    $validTable = false;
    foreach (tables_for($rid) as $t) if ((int)$t['id'] === $tableId) { $validTable = true; break; }
    if (!$validTable) redirect('/panel/adisyon?msorun=1');
    $items = [];
    foreach ((array)($_POST['qty'] ?? []) as $pid => $q) {
        $q = (int)$q;
        if ($q < 1) continue;
        $p = product_get((int)$pid);
        if (!$p) continue;
        $cat = category_get((int)$p['category_id']);
        if ($cat && (int)$cat['restaurant_id'] === $rid) {
            $items[] = ['id' => (int)$pid, 'qty' => min(99, $q), 'opts' => []];
        }
    }
    if (!$items) redirect('/panel/adisyon?msorun=1');
    order_create($rid, $tableId, $items, 'Manuel (garson)');
    redirect('/panel/adisyon?meklendi=1');
}

// GET /panel/adisyon/{table_id}/fis — masanın TÜM açık siparişlerini tek hesap fişinde birleştirir
if ($method === 'GET' && preg_match('#^/panel/adisyon/(\d+)/fis$#', $path, $m)) {
    $rest = require_panel();
    $t = table_get((int)$m[1]);
    if (!$t || (int)$t['restaurant_id'] !== (int)$rest['id']) { http_response_code(404); exit('404'); }
    $st = db()->prepare("SELECT o.* FROM orders o
        WHERE o.restaurant_id = ? AND o.table_id = ? AND o.closed_at IS NULL AND o.status != 'cancelled'
        ORDER BY o.id");
    $st->execute([(int)$rest['id'], (int)$t['id']]);
    $orders = $st->fetchAll();
    $sti = db()->prepare('SELECT * FROM order_items WHERE order_id = ?');
    // Aynı ürün+seçenek satırlarını birleştir: ad => ['qty', 'total', 'price']
    $items = [];
    $total = 0.0; $notes = []; $firstTs = null; $lastTs = null;
    foreach ($orders as $o) {
        $total += (float)$o['total'];
        $n = trim((string)($o['note'] ?? '')); if ($n !== '') $notes[] = $n;
        $ts = strtotime(((string)$o['created_at']) . ' UTC') ?: null;
        if ($ts) { $firstTs = $firstTs === null ? $ts : min($firstTs, $ts); $lastTs = $lastTs === null ? $ts : max($lastTs, $ts); }
        $sti->execute([$o['id']]);
        foreach ($sti->fetchAll() as $it) {
            $key = $it['name'] . (trim((string)($it['options'] ?? '')) !== '' ? ' (' . $it['options'] . ')' : '');
            if (!isset($items[$key])) $items[$key] = ['qty' => 0, 'total' => 0.0];
            $items[$key]['qty']   += (int)$it['qty'];
            $items[$key]['total'] += (float)$it['price'] * (int)$it['qty'];
        }
    }
    view('admin/receipt-tab', [
        'rest' => $rest, 'table' => $t, 'items' => $items, 'total' => $total,
        'orderCount' => count($orders), 'notes' => $notes,
        'firstTs' => $firstTs, 'lastTs' => $lastTs,
    ]);
    exit;
}

// POST /panel/adisyon/{table_id}/kapat — masanın açık siparişlerine closed_at yazar (durumlar değişmez)
if ($method === 'POST' && preg_match('#^/panel/adisyon/(\d+)/kapat$#', $path, $m)) {
    $rest = require_panel();
    $t = table_get((int)$m[1]);
    if (!$t || (int)$t['restaurant_id'] !== (int)$rest['id']) { http_response_code(404); exit('404'); }
    db()->prepare("UPDATE orders SET closed_at = datetime('now')
        WHERE restaurant_id = ? AND table_id = ? AND closed_at IS NULL")
        ->execute([(int)$rest['id'], (int)$t['id']]);
    // fetch (pano) çağrılarına JSON, klasik form gönderimlerine redirect
    if (str_contains((string)($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json')) {
        json_out(['ok' => true, 'table_id' => (int)$t['id']]);
    }
    redirect('/panel/adisyon');
}

// ---------- Değerlendirmeler (Google Yorum Kalkanı) ----------

// GET /panel/degerlendirmeler — müşteri puanları (1-3★ sessizce buraya düşer)
if ($path === '/panel/degerlendirmeler' && $method === 'GET') {
    $rest = require_panel();
    $rid = (int)$rest['id'];
    $ordersBadge = 0;
    try {
        $stB = db()->prepare("SELECT COUNT(*) FROM orders WHERE restaurant_id = ? AND status = 'new'");
        $stB->execute([$rid]);
        $ordersBadge = (int)$stB->fetchColumn();
    } catch (Throwable $ex) { /* rozet opsiyonel */ }
    view('admin/feedbacks', [
        'rest' => $rest,
        's' => rest_to_s($rest),
        'page' => 'feedbacks',
        'summary' => feedback_summary($rid),
        'feedbacks' => feedbacks_for($rid, 50),
        'ordersBadge' => $ordersBadge,
    ]);
    exit;
}

// ---------- Masa yönetimi ----------

// GET /panel/masalar — masa listesi
if ($path === '/panel/masalar' && $method === 'GET') {
    $rest = require_panel();
    // Kabuk rozeti: bekleyen (yeni) sipariş sayısı
    $ordersBadge = 0;
    try {
        $stB = db()->prepare("SELECT COUNT(*) FROM orders WHERE restaurant_id = ? AND status = 'new'");
        $stB->execute([(int)$rest['id']]);
        $ordersBadge = (int)$stB->fetchColumn();
    } catch (Throwable $ex) { /* orders tablosu yoksa rozet gösterme */ }
    view('admin/tables', [
        'rest' => $rest,
        's' => rest_to_s($rest),
        'page' => 'tables',
        'tables' => tables_for((int)$rest['id']),
        'ordersBadge' => $ordersBadge,
    ]);
    exit;
}

// POST /panel/masalar — tekil ekle (name+sort) veya toplu ekle (bulk adet)
if ($path === '/panel/masalar' && $method === 'POST') {
    $rest = require_panel();
    $rid = (int)$rest['id'];
    $bulk = (int)($_POST['bulk'] ?? 0);
    if ($bulk > 0) {
        $bulk = min($bulk, 100);
        // "Masa N" adlarındaki en büyük numaradan ve en büyük sıradan devam et
        $maxNum = 0; $maxSort = 0;
        foreach (tables_for($rid) as $t) {
            if (preg_match('/^Masa (\d+)$/u', $t['name'], $mm)) $maxNum = max($maxNum, (int)$mm[1]);
            $maxSort = max($maxSort, (int)$t['sort']);
        }
        for ($i = 1; $i <= $bulk; $i++) {
            table_create($rid, 'Masa ' . ($maxNum + $i), $maxSort + $i);
        }
    } else {
        $name = trim((string)($_POST['name'] ?? ''));
        if ($name !== '') {
            table_create($rid, mb_substr($name, 0, 60), (int)($_POST['sort'] ?? 0));
        }
    }
    redirect('/panel/masalar');
}

// POST /panel/masalar/{id} — güncelle veya sil (_action=delete)
if ($method === 'POST' && preg_match('#^/panel/masalar/(\d+)$#', $path, $m)) {
    $rest = require_panel();
    $t = table_get((int)$m[1]);
    if (!$t || (int)$t['restaurant_id'] !== (int)$rest['id']) { http_response_code(404); exit('404'); }
    if (($_POST['_action'] ?? '') === 'delete') {
        table_delete((int)$t['id']);
    } else {
        $name = trim((string)($_POST['name'] ?? ''));
        if ($name === '') $name = $t['name'];
        table_update((int)$t['id'], mb_substr($name, 0, 60), (int)($_POST['sort'] ?? 0), isset($_POST['active']) ? 1 : 0);
    }
    redirect('/panel/masalar');
}

// GET /panel/masalar/{id}/qr.png — QR PNG indirme
if ($method === 'GET' && preg_match('#^/panel/masalar/(\d+)/qr\.png$#', $path, $m)) {
    $rest = require_panel();
    $t = table_get((int)$m[1]);
    if (!$t || (int)$t['restaurant_id'] !== (int)$rest['id']) { http_response_code(404); exit('404'); }
    // Dosya adı için sade Türkçe karaktersiz ad
    $slug = strtolower(strtr($t['name'], [
        'ç' => 'c', 'ğ' => 'g', 'ı' => 'i', 'ö' => 'o', 'ş' => 's', 'ü' => 'u',
        'Ç' => 'c', 'Ğ' => 'g', 'İ' => 'i', 'I' => 'i', 'Ö' => 'o', 'Ş' => 's', 'Ü' => 'u', ' ' => '-',
    ]));
    $slug = trim((string)preg_replace('/[^a-z0-9\-]+/', '', $slug), '-');
    $slug = (string)preg_replace('/^masa\-?/', '', $slug);
    if ($slug === '') $slug = (string)(int)$t['id'];
    $png = qr_png(table_url($rest, $t));
    header('Content-Type: image/png');
    header('Content-Disposition: attachment; filename="masa-' . $slug . '.png"');
    header('Content-Length: ' . strlen($png));
    echo $png;
    exit;
}

// GET /panel/masalar/{id}/kart — baskıya hazır 10×15 cm QR kartı (kayıtlı kart ayarlarıyla)
if ($method === 'GET' && preg_match('#^/panel/masalar/(\d+)/kart$#', $path, $m)) {
    $rest = require_panel();
    $t = table_get((int)$m[1]);
    if (!$t || (int)$t['restaurant_id'] !== (int)$rest['id']) { http_response_code(404); exit('404'); }
    view('admin/table-card', [
        'rest' => $rest,
        'table' => $t,
        'cs' => card_settings($rest),
        'qr' => qr_svg(table_url($rest, $t)), // vektörel QR (baskıda keskin, PDF ölçeklenebilir)
        'boyut' => in_array($_GET['boyut'] ?? '', ['s', 'm', 'l', 'xl', 'a4'], true) ? $_GET['boyut'] : 'm',
    ]);
    exit;
}

// ---------- Kart tasarımı ----------

// Girdi dizisinden (POST/GET) doğrulanmış kart ayarları üret
function card_settings_from_input(array $in, array $rest): array {
    $d = card_settings($rest);
    $hex = fn($v, string $fb): string => preg_match('/^#[0-9a-fA-F]{3,8}$/', (string)$v) ? (string)$v : $fb;
    // Öğe konum ofsetleri: JSON "tpl.key" => {x,y}; güvenli aralığa kırpılır
    $pos = [];
    $rawPos = $in['pos'] ?? null;
    if (is_string($rawPos) && $rawPos !== '') $rawPos = json_decode($rawPos, true);
    if (is_array($rawPos)) {
        foreach ($rawPos as $k => $v) {
            if (!is_string($k) || !preg_match('/^[a-z]+\.[a-z]+$/', $k) || !is_array($v)) continue;
            $x = max(-180.0, min(180.0, (float)($v['x'] ?? 0)));
            $y = max(-260.0, min(260.0, (float)($v['y'] ?? 0)));
            $s = (float)($v['s'] ?? 1);
            $s = $s > 0 ? max(0.4, min(2.2, $s)) : 1.0;
            $entry = [];
            if ($x != 0.0) $entry['x'] = round($x, 1);
            if ($y != 0.0) $entry['y'] = round($y, 1);
            if (abs($s - 1.0) > 0.001) $entry['s'] = round($s, 3);
            if ($entry) $pos[$k] = $entry;
            if (count($pos) >= 48) break;
        }
    }
    return [
        'pos' => $pos,
        'template' => in_array($in['template'] ?? '', ['butik', 'lokanta', 'kemer', 'editoryal', 'modern', 'kurumsal'], true) ? $in['template'] : $d['template'],
        'accent' => $hex($in['accent'] ?? '', $d['accent']),
        'bg' => $hex($in['bg'] ?? '', $d['bg']),
        'text_top' => mb_substr(trim((string)($in['text_top'] ?? $d['text_top'])), 0, 80),
        'text_bottom' => mb_substr(trim((string)($in['text_bottom'] ?? $d['text_bottom'])), 0, 120),
        'show_logo' => !empty($in['show_logo']) ? 1 : 0,
        'show_name' => !empty($in['show_name']) ? 1 : 0,
        'show_wifi' => !empty($in['show_wifi']) ? 1 : 0,
        // Genişletilmiş özelleştirme
        'ink' => $hex($in['ink'] ?? $d['ink'], ''), // boş = şablon varsayılanı
        'accent2' => $hex($in['accent2'] ?? '', $d['accent2']),
        'head_font' => in_array($in['head_font'] ?? '', array_keys(card_head_fonts()), true) ? $in['head_font'] : $d['head_font'],
        'title_text' => mb_substr(trim((string)($in['title_text'] ?? $d['title_text'])), 0, 60),
        'table_size' => in_array($in['table_size'] ?? '', ['s', 'm', 'l'], true) ? $in['table_size'] : $d['table_size'],
        'qr_size' => in_array($in['qr_size'] ?? '', ['s', 'm', 'l'], true) ? $in['qr_size'] : $d['qr_size'],
        'show_frame' => !empty($in['show_frame']) ? 1 : 0,
        'show_ornaments' => !empty($in['show_ornaments']) ? 1 : 0,
        'radius' => max(0, min(24, (int)($in['radius'] ?? $d['radius']))),
    ];
}

// GET /panel/kart-tasarim — özelleştirme sayfası (canlı önizlemeli)
if ($path === '/panel/kart-tasarim' && $method === 'GET') {
    $rest = require_panel();
    $ordersBadge = 0;
    try {
        $stB = db()->prepare("SELECT COUNT(*) FROM orders WHERE restaurant_id = ? AND status = 'new'");
        $stB->execute([(int)$rest['id']]);
        $ordersBadge = (int)$stB->fetchColumn();
    } catch (Throwable $ex) { /* rozet opsiyonel */ }
    view('admin/card-designer', [
        'rest' => $rest,
        's' => rest_to_s($rest),
        'page' => 'tables',
        'cs' => card_settings($rest),
        'saved' => isset($_GET['saved']),
        'ordersBadge' => $ordersBadge,
    ]);
    exit;
}

// POST /panel/kart-tasarim — ayarları kaydet
if ($path === '/panel/kart-tasarim' && $method === 'POST') {
    $rest = require_panel();
    $cs = card_settings_from_input($_POST, $rest);
    restaurant_update((int)$rest['id'], ['card_settings' => json_encode($cs, JSON_UNESCAPED_UNICODE)]);
    redirect('/panel/kart-tasarim?saved=1');
}

// GET /panel/kart-onizleme — kaydetmeden query paramlarla kart önizleme (iframe)
if ($path === '/panel/kart-onizleme' && $method === 'GET') {
    $rest = require_panel();
    $cs = card_settings_from_input($_GET, $rest);
    $tables = tables_for((int)$rest['id']);
    $t = $tables[0] ?? ['name' => 'Masa 1', 'token' => 'ornek'];
    view('admin/table-card', [
        'rest' => $rest,
        'table' => $t,
        'cs' => $cs,
        'bare' => true,
        'qr' => qr_svg(table_url($rest, $t)), // inline vektörel SVG (table-card artık SVG bekler)
    ]);
    exit;
}
