<?php
declare(strict_types=1);
// Firma paneli — patron analitiği: /panel/istatistik
// $path ve $method index.php kapsamından gelir; eşleşen rota çıktı verip exit eder.

// GET /panel/istatistik?d=7|30|90 — özet kartlar, gün/saat grafikleri, en çok satanlar, içgörüler, dil dağılımı
if ($path === '/panel/istatistik' && $method === 'GET') {
    $rest = require_panel();
    $rid = (int)$rest['id'];

    // Gün aralığı (7 | 30 | 90; varsayılan 30) — TR günü (DB UTC, TR = +3)
    $d = (int)($_GET['d'] ?? 30);
    if (!in_array($d, [7, 30, 90], true)) $d = 30;
    $start = date('Y-m-d', strtotime('-' . ($d - 1) . ' days')); // PHP tz = Europe/Istanbul

    $pdo = db();

    // ---- 1) Özet kartları ----
    $st = $pdo->prepare("SELECT COUNT(*) FROM menu_views WHERE restaurant_id = ? AND date(created_at, '+3 hours') >= ?");
    $st->execute([$rid, $start]);
    $menuViews = (int)$st->fetchColumn();

    $st = $pdo->prepare("SELECT COUNT(*) AS adet, COALESCE(SUM(total), 0) AS ciro FROM orders
        WHERE restaurant_id = ? AND status != 'cancelled' AND date(created_at, '+3 hours') >= ?");
    $st->execute([$rid, $start]);
    $oz = $st->fetch();
    $orderCount = (int)$oz['adet'];
    $revenue = (float)$oz['ciro'];
    $avgBasket = $orderCount > 0 ? $revenue / $orderCount : null;

    // ---- 2) Günlere göre sipariş & ciro (boş günler 0) ----
    $st = $pdo->prepare("SELECT date(created_at, '+3 hours') AS gun, COUNT(*) AS adet, COALESCE(SUM(total), 0) AS ciro
        FROM orders WHERE restaurant_id = ? AND status != 'cancelled' AND date(created_at, '+3 hours') >= ?
        GROUP BY gun");
    $st->execute([$rid, $start]);
    $map = [];
    foreach ($st as $row) $map[$row['gun']] = $row;
    $daily = [];
    for ($i = $d - 1; $i >= 0; $i--) {
        $gun = date('Y-m-d', strtotime("-$i days"));
        $daily[] = [
            'gun' => $gun,
            'adet' => (int)($map[$gun]['adet'] ?? 0),
            'ciro' => (float)($map[$gun]['ciro'] ?? 0),
        ];
    }

    // ---- 3) Saat yoğunluğu (24 kolon, TR saati) ----
    $st = $pdo->prepare("SELECT CAST(strftime('%H', created_at, '+3 hours') AS INTEGER) AS saat, COUNT(*) AS adet
        FROM orders WHERE restaurant_id = ? AND status != 'cancelled' AND date(created_at, '+3 hours') >= ?
        GROUP BY saat");
    $st->execute([$rid, $start]);
    $hours = array_fill(0, 24, 0);
    foreach ($st as $row) $hours[(int)$row['saat']] = (int)$row['adet'];
    // En yoğun 3 saat (sipariş olan saatler arasından)
    $sorted = $hours;
    arsort($sorted);
    $topHours = array_slice(array_keys(array_filter($sorted)), 0, 3, true);

    // ---- 4) En çok satanlar (top 10) ----
    $st = $pdo->prepare("SELECT oi.name, SUM(oi.qty) AS adet, SUM(oi.qty * oi.price) AS tutar
        FROM order_items oi JOIN orders o ON o.id = oi.order_id
        WHERE o.restaurant_id = ? AND o.status != 'cancelled' AND date(o.created_at, '+3 hours') >= ?
        GROUP BY oi.name ORDER BY adet DESC, tutar DESC LIMIT 10");
    $st->execute([$rid, $start]);
    $topProducts = $st->fetchAll();

    // ---- 5) Bakılıyor ama satılmıyor ----
    // Ürün başına görüntülenme (aralık içinde) + satılan adet; >=3 görüntülenip hiç satılmayan
    // ya da görüntülenme/satış oranı en kötü ürünler.
    $st = $pdo->prepare("SELECT p.id, p.name, COUNT(pv.id) AS views,
            COALESCE((SELECT SUM(oi.qty) FROM order_items oi JOIN orders o ON o.id = oi.order_id
                WHERE oi.product_id = p.id AND o.restaurant_id = ? AND o.status != 'cancelled'
                  AND date(o.created_at, '+3 hours') >= ?), 0) AS sold
        FROM product_views pv JOIN products p ON p.id = pv.product_id
        WHERE pv.restaurant_id = ? AND date(pv.created_at, '+3 hours') >= ?
        GROUP BY p.id, p.name HAVING views >= 3");
    $st->execute([$rid, $start, $rid, $start]);
    $insights = [];
    foreach ($st as $row) {
        $views = (int)$row['views'];
        $sold = (int)$row['sold'];
        if ($sold > 0 && $views / $sold < 3) continue; // makul dönüşüm — sorun yok
        $insights[] = ['name' => $row['name'], 'views' => $views, 'sold' => $sold];
    }
    usort($insights, function (array $a, array $b): int {
        // Önce hiç satılmayanlar (görüntülenmesi çok olan başta), sonra oranı en kötüler
        if (($a['sold'] === 0) !== ($b['sold'] === 0)) return $a['sold'] === 0 ? -1 : 1;
        $ra = $a['views'] / max(1, $a['sold']);
        $rb = $b['views'] / max(1, $b['sold']);
        return $rb <=> $ra ?: $b['views'] <=> $a['views'];
    });
    $insights = array_slice($insights, 0, 5);

    // ---- 6) Dil dağılımı + masa kaynaklı görüntülenme ----
    $st = $pdo->prepare("SELECT lang, COUNT(*) AS adet FROM menu_views
        WHERE restaurant_id = ? AND date(created_at, '+3 hours') >= ?
        GROUP BY lang ORDER BY adet DESC");
    $st->execute([$rid, $start]);
    $langStats = $st->fetchAll();

    $st = $pdo->prepare("SELECT COUNT(*) FROM menu_views
        WHERE restaurant_id = ? AND table_id IS NOT NULL AND date(created_at, '+3 hours') >= ?");
    $st->execute([$rid, $start]);
    $tableViews = (int)$st->fetchColumn();

    // Kabuk rozeti: bekleyen (yeni) sipariş sayısı
    $stB = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE restaurant_id = ? AND status = 'new'");
    $stB->execute([$rid]);

    view('admin/stats', [
        'rest' => $rest, 's' => rest_to_s($rest), 'page' => 'stats',
        'ordersBadge' => (int)$stB->fetchColumn(),
        'd' => $d,
        'menuViews' => $menuViews,
        'orderCount' => $orderCount,
        'revenue' => $revenue,
        'avgBasket' => $avgBasket,
        'daily' => $daily,
        'hours' => $hours,
        'topHours' => $topHours,
        'topProducts' => $topProducts,
        'insights' => $insights,
        'langStats' => $langStats,
        'tableViews' => $tableViews,
    ]);
    exit;
}
