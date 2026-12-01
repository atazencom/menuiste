<?php
declare(strict_types=1);
// Müşteri rotaları — /r/{slug}, /r/{slug}/masa/{token}, sipariş & çağrı uçları.
// index.php'den include edilir; $path ve $method scope'ta hazırdır. Eşleşen rota exit eder.

if (preg_match('#^/r/([A-Za-z0-9_-]+)(/.*)?$#', $path, $pm)) {
    $slug = $pm[1];
    $sub = $pm[2] ?? '';
    $rest = restaurant_by_slug($slug);
    $isActive = $rest && (int)$rest['active'];

    // Şık mini 404 sayfası
    $public_404 = function () use ($slug): never {
        http_response_code(404);
        ?><!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Bulunamadı — Menuiste</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    :root { --bg:#faf9f7; --ink:#1c1917; --ink2:#57534e; --line:#e7e5e1; --accent:#14532d; --soft:#ecf5ef; }
    @media (prefers-color-scheme: dark) {
      :root { --bg:#131110; --ink:#f5f4f2; --ink2:#b8b2ac; --line:#2e2a27; --accent:#22c55e; --soft:#16301f; }
    }
    * { box-sizing:border-box; margin:0; padding:0; }
    body {
      font-family:'Inter',system-ui,sans-serif; background:
      radial-gradient(900px 420px at 50% -180px, var(--soft), transparent), var(--bg);
      color:var(--ink); min-height:100dvh; display:flex; align-items:center; justify-content:center;
      text-align:center; padding:24px; -webkit-font-smoothing:antialiased;
    }
    .mark {
      width:84px; height:84px; margin:0 auto; border-radius:50%;
      background:var(--accent); color:#fff; display:flex; align-items:center; justify-content:center;
      font:700 34px 'Fraunces',serif; box-shadow:0 0 0 4px var(--bg), 0 0 0 5px var(--line);
    }
    h1 { font:700 clamp(26px,7vw,34px) 'Fraunces',Georgia,serif; margin-top:22px; letter-spacing:-.02em; }
    p { margin-top:10px; color:var(--ink2); font-size:15px; line-height:1.6; max-width:340px; }
    .code { margin-top:18px; display:inline-block; padding:6px 14px; border:1px solid var(--line);
      border-radius:999px; font-size:12.5px; font-weight:600; color:var(--ink2); letter-spacing:.06em; }
  </style>
</head>
<body>
  <main>
    <div class="mark">?</div>
    <h1>Menü bulunamadı</h1>
    <p>Aradığınız restoran şu anda yayında değil ya da adres hatalı. QR kodu yeniden okutmayı deneyin.</p>
    <span class="code">404 · <?= e($slug) ?></span>
  </main>
</body>
</html><?php
        exit;
    };

    // JSON gövde okuyucu
    $read_json = function (): array {
        $raw = file_get_contents('php://input');
        $d = $raw ? json_decode($raw, true) : null;
        return is_array($d) ? $d : [];
    };

    // Masa token'ını bu restoran için doğrula (aktif + bu restorana ait)
    $valid_table = function (array $body) use ($rest): ?array {
        $token = trim((string)($body['table'] ?? ''));
        if ($token === '') return null;
        $t = table_by_token($token);
        return ($t && (int)$t['restaurant_id'] === (int)$rest['id']) ? $t : null;
    };

    // ---------- GET /r/{slug} ve /r/{slug}/masa/{token} : menü ----------
    if ($method === 'GET' && ($sub === '' || preg_match('#^/masa/([A-Za-z0-9]+)$#', $sub, $tm))) {
        if (!$isActive) $public_404();
        $rid = (int)$rest['id'];

        $table = null;
        if (isset($tm[1])) {
            $table = table_by_token($tm[1]);
            // Geçersiz / başka restorana ait token → masasız menüye yönlendir
            if (!$table || (int)$table['restaurant_id'] !== $rid) redirect('/r/' . $rest['slug']);
        }

        // Dil: ?dil=xx → session → default_lang
        $langs = restaurant_langs($rest);
        $sessKey = 'lang_' . $rid;
        if (isset($_GET['dil']) && in_array($_GET['dil'], $langs, true)) {
            $_SESSION[$sessKey] = $_GET['dil'];
        }
        // Yalnız MANUEL seçim (?dil) oturumda kalır. Aksi halde her ziyarette
        // tarayıcı dilinden TAZE algılanır (eski oturum seçimi Türkçe tarayıcıyı İngilizce göstermesin).
        $lang = (string)($_SESSION[$sessKey] ?? '');
        if (!in_array($lang, $langs, true)) {
            $lang = '';
            foreach (explode(',', $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '') as $part) {
                $code = strtolower(substr(trim(explode(';', $part)[0]), 0, 2));
                if (in_array($code, $langs, true)) { $lang = $code; break; }
            }
            if ($lang === '') {
                $lang = in_array($rest['default_lang'], $langs, true) ? $rest['default_lang'] : $langs[0];
            }
            // NOT: oturuma yazılmaz — sonraki ziyarette yeniden algılanır.
        }

        $mvKey = 'mv_' . $rid;
        if (empty($_SESSION[$mvKey]) || time() - (int)$_SESSION[$mvKey] > 1800) {
            db()->prepare('INSERT INTO menu_views (restaurant_id, table_id, lang) VALUES (?, ?, ?)')
                ->execute([$rid, $table['id'] ?? null, $lang]);
            $_SESSION[$mvKey] = time();
        }
        view('menu', [
            'rest' => $rest,
            's' => rest_to_s($rest),
            'cats' => menu_data($rid, $lang, $rest['default_lang']),
            'table' => $table,
            'pickTables' => (!$table && $isActive && (int)$rest['ordering_enabled'])
                ? array_values(array_map(
                    fn($t2) => ['name' => $t2['name'], 'token' => $t2['token']],
                    array_filter(tables_for((int)$rest['id']), fn($t2) => (int)$t2['active'])
                )) : [],
            'lang' => $lang,
            'langs' => $langs,
        ]);
        exit;
    }

    // ---------- POST /r/{slug}/siparis ----------
    if ($method === 'POST' && $sub === '/siparis') {
        if (!$rest) json_out(['ok' => false, 'error' => 'not_found'], 404);
        if (!$isActive || !(int)$rest['ordering_enabled'] || !plan_is_pro($rest)) json_out(['ok' => false, 'error' => 'ordering_disabled'], 403);
        // Abonelik dolduysa yalnız sipariş kapanır — menü görüntüleme sürer (müşteri mağdur olmaz)
        if (subscription_expired($rest)) json_out(['ok' => false, 'error' => 'subscription_expired'], 403);

        $body = $read_json();
        $table = $valid_table($body);
        if (!$table) json_out(['ok' => false, 'error' => 'invalid_table'], 400); // masasız sipariş reddedilir

        $items = [];
        foreach ((array)($body['items'] ?? []) as $it) {
            if (is_array($it) && isset($it['id'], $it['qty'])) {
                // Seçenek seçimleri: [{g: grup adı, n: seçenek adı}] — doğrulama order_create'te
                $opts = [];
                foreach ((array)($it['opts'] ?? []) as $op) {
                    if (is_array($op) && isset($op['g'], $op['n'])) {
                        $opts[] = ['g' => (string)$op['g'], 'n' => (string)$op['n']];
                    }
                }
                $items[] = ['id' => (int)$it['id'], 'qty' => (int)$it['qty'], 'opts' => array_slice($opts, 0, 32)];
            }
        }
        if (!$items) json_out(['ok' => false, 'error' => 'empty_order'], 400);

        $oid = order_create((int)$rest['id'], (int)$table['id'], $items, (string)($body['note'] ?? ''));
        if ($oid === 0) json_out(['ok' => false, 'error' => 'empty_order'], 400);

        // Panel cihazlarına anlık push bildirimi (PWA) — sessiz başarısızlık
        push_send_to_restaurant((int)$rest['id']);

        // Oturuma sahiplik yaz (son 20 sipariş)
        $_SESSION['orders'] = array_slice(array_merge($_SESSION['orders'] ?? [], [$oid]), -20);

        json_out(['ok' => true, 'orderId' => $oid]);
    }

    // ---------- GET /r/{slug}/siparis/{id}.json : sipariş durumu ----------
    if ($method === 'GET' && preg_match('#^/siparis/(\d+)\.json$#', $sub, $om)) {
        if (!$isActive) json_out(['ok' => false, 'error' => 'not_found'], 404);
        $oid = (int)$om[1];
        $o = order_get($oid);
        if (!$o || (int)$o['restaurant_id'] !== (int)$rest['id']) {
            json_out(['ok' => false, 'error' => 'not_found'], 404);
        }
        // Sahiplik: oturumda kayıtlı VEYA son 12 saat içindeki sipariş.
        // (Oturum sıfırlansa/değişse bile sipariş takibi sürer; QR sipariş durumu düşük hassasiyetli.)
        $owned = in_array($oid, $_SESSION['orders'] ?? [], true);
        $fresh = (time() - strtotime(((string)($o['created_at'] ?? '')) . ' UTC')) < 12 * 3600;
        if (!$owned && !$fresh) {
            json_out(['ok' => false, 'error' => 'not_found'], 404);
        }
        json_out([
            'ok' => true,
            'status' => $o['status'],
            'total' => (float)$o['total'],
            'table' => $o['table_name'] ?? '',
            'time' => date('H:i', strtotime($o['created_at'] . ' UTC')),
            'note' => $o['note'],
            'items' => array_map(fn($it) => ['name' => $it['name'], 'qty' => (int)$it['qty'], 'options' => (string)($it['options'] ?? '')], $o['items']),
        ]);
    }


    // ---------- POST /r/{slug}/puan : sipariş puanlama (Google Yorum Kalkanı) ----------
    // 4-5 yıldız → Google yorum bağlantısı gösterilir; 1-3 yıldız sessizce panele düşer.
    if ($method === 'POST' && $sub === '/puan') {
        if (!$isActive) json_out(['ok' => false, 'error' => 'not_found'], 404);

        $body = $read_json();
        $oid = (int)($body['order'] ?? 0);
        $rating = (int)($body['rating'] ?? 0);
        $comment = mb_substr(trim((string)($body['comment'] ?? '')), 0, 400);

        if ($rating < 1 || $rating > 5) json_out(['ok' => false, 'error' => 'invalid_rating'], 400);

        // Sahiplik: sipariş bu oturuma ait olmalı
        $owned = in_array($oid, $_SESSION['orders'] ?? [], true);
        $o = $owned ? order_get($oid) : null;
        if (!$o || (int)$o['restaurant_id'] !== (int)$rest['id']) {
            json_out(['ok' => false, 'error' => 'not_found'], 404);
        }
        // Yalnız servis edilmiş sipariş puanlanabilir
        if ($o['status'] !== 'done') json_out(['ok' => false, 'error' => 'not_done'], 400);
        // Aynı siparişe ikinci puan reddedilir
        if (feedback_exists($oid)) json_out(['ok' => false, 'error' => 'already_rated'], 409);

        feedback_create((int)$rest['id'], $oid, $o['table_id'] !== null ? (int)$o['table_id'] : null, $rating, $comment);

        // Kalkan: yalnız 4-5 yıldızda ve bağlantı tanımlıysa Google gösterilir
        $gUrl = trim((string)($rest['google_review_url'] ?? ''));
        $showGoogle = $rating >= 4 && $gUrl !== '';
        json_out(['ok' => true, 'showGoogle' => $showGoogle, 'url' => $showGoogle ? $gUrl : '']);
    }

    // ---------- POST /r/{slug}/goruntule : ürün görüntüleme sayacı ----------
    if ($method === 'POST' && $sub === '/goruntule') {
        $body = $read_json();
        $pid = (int)($body['id'] ?? 0);
        $p = $pid ? product_get($pid) : null;
        if ($p && (int)$p['restaurant_id'] === (int)$rest['id']) {
            db()->prepare('INSERT INTO product_views (restaurant_id, product_id) VALUES (?, ?)')
                ->execute([(int)$rest['id'], $pid]);
        }
        json_out(['ok' => true]);
    }

    // ---------- POST /r/{slug}/cagri : garson / hesap çağrısı ----------
    if ($method === 'POST' && $sub === '/cagri') {
        if (!$isActive) json_out(['ok' => false, 'error' => 'not_found'], 404);
        if (!plan_is_pro($rest)) json_out(['ok' => false, 'error' => 'not_available'], 403);

        $body = $read_json();
        $table = $valid_table($body);
        if (!$table) json_out(['ok' => false, 'error' => 'invalid_table'], 400);

        $type = (string)($body['type'] ?? '');
        if (!in_array($type, ['waiter', 'bill'], true)) json_out(['ok' => false, 'error' => 'invalid_type'], 400);

        // Hesap (bill) yalnız bu oturumda sipariş verildiyse istenebilir (sipariş yoksa ödenecek bir şey yok)
        if ($type === 'bill' && empty($_SESSION['orders'])) {
            json_out(['ok' => false, 'error' => 'no_order'], 409);
        }

        call_create((int)$rest['id'], (int)$table['id'], $type);
        // Panel cihazlarına anlık push (garson/hesap çağrısı) — sessiz başarısızlık
        push_send_to_restaurant((int)$rest['id']);
        json_out(['ok' => true]);
    }

    // /r/... altında eşleşmeyen her şey
    $public_404();
}
