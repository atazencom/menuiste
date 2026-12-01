<?php
declare(strict_types=1);
/**
 * menüiste — AI Asistan (Profesyonel)
 * gpt-4o-mini'ye TALİMAT verilir; AI yalnızca {"reply","actions"} JSON'u döndürür.
 * İşlemleri PHP kodu (ai_asis_run_action) uygular — function-calling yok.
 * Kimlik: "{restoran} için menüiste tarafından geliştirilen yapay zeka asistanı".
 * Tüm işlemler restoran (rid) kapsamlıdır.
 */

/** rid kapsamında ürünü ada göre bul. Dönüş: [product|null, hata|null]. */
function ai_asis_find_product(int $rid, string $name): array
{
    $name = mb_strtolower(trim($name), 'UTF-8');
    if ($name === '') return [null, 'Ürün adı boş.'];
    $exact = [];
    $partial = [];
    foreach (products_all($rid) as $p) {
        $pn = mb_strtolower((string)$p['name'], 'UTF-8');
        if ($pn === $name) $exact[] = $p;
        elseif (mb_strpos($pn, $name) !== false || mb_strpos($name, $pn) !== false) $partial[] = $p;
    }
    $hit = $exact ?: $partial;
    if (!$hit) return [null, "\"{$name}\" adında ürün bulunamadı."];
    if (count($hit) > 1) {
        $names = implode(', ', array_map(fn($p) => $p['name'], array_slice($hit, 0, 6)));
        return [null, "Birden fazla ürün eşleşti ({$names}); tam adı belirtin."];
    }
    return [$hit[0], null];
}

/** Menü özeti (system prompt'a gömülür — AI ürün/fiyatları bu listeden tanır). */
function ai_asis_menu_summary(int $rid, string $cur): string
{
    $cats = categories_all($rid);
    $prods = products_all($rid);
    $byCat = [];
    foreach ($prods as $p) $byCat[(int)$p['category_id']][] = $p;
    $fmt = fn($v) => rtrim(rtrim(number_format((float)$v, 2, '.', ''), '0'), '.');
    $lines = [];
    foreach ($cats as $c) {
        $items = array_map(function ($p) use ($cur, $fmt) {
            $fl = [];
            if ((int)($p['sold_out'] ?? 0)) $fl[] = 'tükendi';
            if (!(int)($p['active'] ?? 1)) $fl[] = 'gizli';
            return $p['name'] . ' (' . $fmt($p['price']) . ' ' . $cur . ($fl ? ', ' . implode('/', $fl) : '') . ')';
        }, $byCat[(int)$c['id']] ?? []);
        $tf = (string)($c['time_from'] ?? ''); $tt = (string)($c['time_to'] ?? '');
        $timeNote = ($tf !== '' && $tt !== '') ? " [sunum {$tf}-{$tt}]" : '';
        $lines[] = '• ' . $c['name'] . $timeNote . ': ' . ($items ? implode(', ', $items) : '(boş)');
    }
    return $lines ? implode("\n", $lines) : '(menüde henüz kategori/ürün yok)';
}

/** Tek bir işlemi uygula (rid kapsamlı). Dönüş: sonuç metni (✓ ile başlarsa başarı). */
function ai_asis_run_action(int $rid, array $rest, array $a): string
{
    $cur = $rest['currency'] ?? '₺';
    $do = (string)($a['do'] ?? '');
    $upd = function (array $p, array $ov) {
        // array_merge: $ov mevcut alanları EZER ('+' operatörü soldakini koruyup değişikliği yutardı)
        product_update((int)$p['id'], array_merge([
            'category_id' => (int)$p['category_id'], 'name' => $p['name'], 'description' => (string)$p['description'],
            'price' => (float)$p['price'], 'image' => $p['image'], 'active' => (int)$p['active'], 'sort' => (int)$p['sort'],
        ], $ov));
    };
    switch ($do) {
        case 'set_price':
            [$p, $e] = ai_asis_find_product($rid, (string)($a['product'] ?? '')); if ($e) return $e;
            $price = parse_price((string)($a['price'] ?? '0'));
            if ($price <= 0) return 'Geçersiz fiyat.';
            $upd($p, ['price' => $price]);
            return "✓ \"{$p['name']}\" fiyatı {$price} {$cur} yapıldı.";
        case 'rename':
            [$p, $e] = ai_asis_find_product($rid, (string)($a['product'] ?? '')); if ($e) return $e;
            $nn = trim((string)($a['new_name'] ?? '')); if ($nn === '') return 'Yeni ad boş.';
            $upd($p, ['name' => mb_substr($nn, 0, 120)]);
            return "✓ \"{$p['name']}\" → \"{$nn}\".";
        case 'set_description':
            [$p, $e] = ai_asis_find_product($rid, (string)($a['product'] ?? '')); if ($e) return $e;
            $upd($p, ['description' => mb_substr(trim((string)($a['description'] ?? '')), 0, 500)]);
            return "✓ \"{$p['name']}\" açıklaması güncellendi.";
        case 'set_sold_out':
            [$p, $e] = ai_asis_find_product($rid, (string)($a['product'] ?? '')); if ($e) return $e;
            $v = !empty($a['value']);
            product_set_sold_out((int)$p['id'], $v ? 1 : 0);
            return "✓ \"{$p['name']}\" " . ($v ? 'tükendi.' : 'tekrar satışta.');
        case 'set_active':
            [$p, $e] = ai_asis_find_product($rid, (string)($a['product'] ?? '')); if ($e) return $e;
            $v = !empty($a['value']);
            $upd($p, ['active' => $v ? 1 : 0]);
            return "✓ \"{$p['name']}\" " . ($v ? 'menüde görünür.' : 'menüden gizlendi.');
        case 'add_product':
            $nm = trim((string)($a['name'] ?? '')); $price = parse_price((string)($a['price'] ?? '0'));
            if ($nm === '' || $price <= 0) return 'Ürün adı ve geçerli fiyat gerekli.';
            $cats = categories_all($rid); if (!$cats) return 'Önce kategori oluşturun.';
            $catId = (int)$cats[0]['id'];
            if (!empty($a['category'])) {
                $cn = mb_strtolower(trim((string)$a['category']), 'UTF-8');
                foreach ($cats as $c) if (mb_strtolower((string)$c['name'], 'UTF-8') === $cn) { $catId = (int)$c['id']; break; }
            }
            $pid = product_create(['category_id' => $catId, 'name' => mb_substr($nm, 0, 120), 'description' => mb_substr(trim((string)($a['description'] ?? '')), 0, 500), 'price' => $price, 'image' => '', 'active' => 1, 'sort' => 0]);
            return $pid ? "✓ \"{$nm}\" ({$price} {$cur}) eklendi." : 'Ürün eklenemedi.';
        case 'delete_product':
            [$p, $e] = ai_asis_find_product($rid, (string)($a['product'] ?? '')); if ($e) return $e;
            delete_image($p['image'] ?? '');
            product_delete((int)$p['id']);
            db()->prepare("DELETE FROM translations WHERE entity = 'product' AND entity_id = ?")->execute([(int)$p['id']]);
            return "✓ \"{$p['name']}\" silindi.";
        case 'add_category':
            $nm = trim((string)($a['name'] ?? '')); if ($nm === '') return 'Kategori adı gerekli.';
            category_create($rid, mb_substr($nm, 0, 80), count(categories_all($rid)));
            return "✓ \"{$nm}\" kategorisi oluşturuldu.";
        case 'set_category_time':
            $cn = mb_strtolower(trim((string)($a['category'] ?? '')), 'UTF-8');
            if ($cn === '') return 'Kategori adı gerekli.';
            $cats = categories_all($rid);
            $cat = null;
            foreach ($cats as $c) if (mb_strtolower((string)$c['name'], 'UTF-8') === $cn) { $cat = $c; break; }
            if (!$cat) foreach ($cats as $c) if (mb_strpos(mb_strtolower((string)$c['name'], 'UTF-8'), $cn) !== false) { $cat = $c; break; }
            if (!$cat) return "\"" . ($a['category'] ?? '') . "\" adında kategori bulunamadı.";
            // Saatleri normalize et: "HH:MM" değilse (ya da boşsa) → boş = her zaman sunulur
            $norm = function ($v): string {
                $v = trim((string)$v);
                if ($v === '') return '';
                if (preg_match('/^(\d{1,2}):(\d{2})$/', $v, $m)) {
                    $h = (int)$m[1]; $mi = (int)$m[2];
                    if ($h > 23 || $mi > 59) return '';
                    return sprintf('%02d:%02d', $h, $mi);
                }
                if (preg_match('/^(\d{1,2})$/', $v, $m) && (int)$m[1] <= 23) return sprintf('%02d:00', (int)$m[1]);
                return '';
            };
            $from = $norm($a['from'] ?? '');
            $to = $norm($a['to'] ?? '');
            // from/to biri boşsa saat kısıtı kaldırılır (her zaman aktif)
            if ($from === '' || $to === '') { $from = ''; $to = ''; }
            $station = in_array((string)($cat['station'] ?? 'mutfak'), ['mutfak', 'bar'], true) ? (string)$cat['station'] : 'mutfak';
            category_update((int)$cat['id'], (string)$cat['name'], (int)($cat['sort'] ?? 0), (int)($cat['active'] ?? 1), $from, $to, $station);
            return ($from === '' || $to === '')
                ? "✓ \"{$cat['name']}\" artık her zaman sunuluyor (saat kısıtı kaldırıldı)."
                : "✓ \"{$cat['name']}\" {$from}–{$to} arası sunulacak.";
        case 'set_announcement':
            $txt = mb_substr(trim((string)($a['text'] ?? '')), 0, 200);
            restaurant_update($rid, ['announcement' => $txt]);
            return $txt === '' ? '✓ Duyuru kaldırıldı.' : "✓ Duyuru: \"{$txt}\"";
        case 'add_order': // QR'sız müşteri için masaya manuel sipariş (adisyona işler)
            $tables = tables_for($rid);
            if (!$tables) return 'Kayıtlı masa yok; önce masa ekleyin.';
            $tn = mb_strtolower(trim((string)($a['table'] ?? '')), 'UTF-8');
            $tid = null; $tName = '';
            foreach ($tables as $t) {
                $nm = mb_strtolower((string)$t['name'], 'UTF-8');
                if ($nm === $tn || ($tn !== '' && mb_strpos($nm, $tn) !== false)) { $tid = (int)$t['id']; $tName = (string)$t['name']; break; }
            }
            if (!$tid) return "\"" . ($a['table'] ?? '') . "\" masası bulunamadı.";
            $items = []; $lbl = [];
            foreach ((array)($a['items'] ?? []) as $it) {
                [$p, $e] = ai_asis_find_product($rid, (string)($it['product'] ?? ''));
                if ($e) return $e;
                $q = max(1, (int)($it['qty'] ?? 1));
                $items[] = ['id' => (int)$p['id'], 'qty' => $q, 'opts' => []];
                $lbl[] = $q . '× ' . $p['name'];
            }
            if (!$items) return 'Sipariş kalemi belirtilmedi.';
            $oid = order_create($rid, $tid, $items, 'Manuel (asistan)');
            return $oid ? "✓ {$tName} için sipariş oluşturuldu: " . implode(', ', $lbl) . '.' : 'Sipariş oluşturulamadı.';
        default:
            return '';
    }
}

/**
 * Sohbet turu. gpt-4o-mini → {"reply","actions"} → PHP uygular.
 * @param array $history [['role'=>'user'|'assistant','content'=>...], ...]
 * @return array ['ok'=>bool,'reply'=>string,'results'=>string[],'error'=>?string]
 */
/**
 * Menü fotoğrafından (data URL) kategori + ürünleri çıkarıp ekler (gpt-4o-mini vision).
 * @return array chat dönüşüyle aynı biçim
 */
function ai_asis_import_menu_image(int $rid, array $rest, string $dataUrl): array
{
    $content = [
        ['type' => 'text', 'text' => 'Bu menü fotoğraf(lar)ındaki tüm kategori ve ürünleri çıkar.'],
        ['type' => 'image_url', 'image_url' => ['url' => $dataUrl]],
    ];
    $resp = openai_json([
        ['role' => 'system', 'content' => 'Restoran menüsü fotoğrafından yapılandırılmış veri çıkar. Yalnızca şu JSON: {"categories":[{"name":"kategori","items":[{"name":"ürün","description":"kısa açıklama, yoksa boş","price":0}]}]}. price sayı (TL), okunamıyorsa 0. Türkçe adları fotoğraftaki gibi aynen koru, uydurma.'],
        ['role' => 'user', 'content' => $content],
    ], 4000, 60);
    if (isset($resp['_error'])) return ['ok' => false, 'reply' => '', 'results' => [], 'error' => $resp['_error']];

    $cats = categories_all($rid);
    $catByName = [];
    foreach ($cats as $c) $catByName[mb_strtolower((string)$c['name'], 'UTF-8')] = (int)$c['id'];
    $sortBase = count($cats);
    $newCats = 0; $newProds = 0;
    foreach ((array)($resp['categories'] ?? []) as $c) {
        if (!is_array($c)) continue;
        $cname = mb_substr(trim((string)($c['name'] ?? '')), 0, 120);
        if ($cname === '') continue;
        $key = mb_strtolower($cname, 'UTF-8');
        if (!isset($catByName[$key])) {
            $catByName[$key] = category_create($rid, $cname, $sortBase++);
            $newCats++;
        }
        $catId = $catByName[$key];
        foreach ((array)($c['items'] ?? []) as $it) {
            if (!is_array($it)) continue;
            $iname = mb_substr(trim((string)($it['name'] ?? '')), 0, 200);
            if ($iname === '') continue;
            product_create([
                'category_id' => $catId, 'name' => $iname,
                'description' => mb_substr(trim((string)($it['description'] ?? '')), 0, 500),
                'price' => max(0.0, (float)str_replace(',', '.', (string)($it['price'] ?? 0))),
                'image' => '', 'active' => 1, 'sort' => 0,
            ]);
            $newProds++;
        }
    }
    if ($newProds === 0) return ['ok' => true, 'reply' => 'Fotoğrafta menü ürünü okuyamadım. Daha net bir menü fotoğrafı deneyebilir misiniz?', 'results' => [], 'error' => null];
    $r = ["✓ {$newProds} ürün eklendi" . ($newCats ? ", {$newCats} yeni kategori oluşturuldu" : '') . '.'];
    return ['ok' => true, 'reply' => "Menü fotoğrafından {$newProds} ürünü menünüze ekledim. Fiyat/açıklamaları Ürünler sayfasından kontrol edebilirsiniz.", 'results' => $r, 'error' => null];
}

function ai_asis_chat(int $rid, array $rest, array $history, string $image = ''): array
{
    if (openai_key() === '') return ['ok' => false, 'reply' => '', 'results' => [], 'error' => 'AI yapılandırılmamış.'];
    // Menü fotoğrafı geldiyse OCR ile ürünleri çıkar/ekle
    if ($image !== '' && str_starts_with($image, 'data:image')) {
        return ai_asis_import_menu_image($rid, $rest, $image);
    }
    $cur = $rest['currency'] ?? '₺';
    $restName = (string)($rest['name'] ?? 'restoran');
    $menu = ai_asis_menu_summary($rid, $cur);
    $tbls = array_map(fn($t) => (string)$t['name'], tables_for($rid));
    $tableList = $tbls ? implode(', ', $tbls) : '(masa tanımlı değil)';

    // Bugünkü özet (istatistik sorularına bağlam)
    $stat = '';
    try {
        $st = db()->prepare("SELECT COUNT(*) n, COALESCE(SUM(total),0) c FROM orders WHERE restaurant_id = ? AND date(created_at) = date('now')");
        $st->execute([$rid]);
        $r = $st->fetch(PDO::FETCH_ASSOC) ?: ['n' => 0, 'c' => 0];
        $stat = "Bugün {$r['n']} sipariş, ciro " . rtrim(rtrim(number_format((float)$r['c'], 2, '.', ''), '0'), '.') . " {$cur}.";
    } catch (\Throwable $e) { $stat = '(istatistik yok)'; }

    $sys = "Sen \"{$restName}\" için menüiste tarafından geliştirilen bir yapay zeka asistanısın. "
        . "Kimliğini soran olursa \"Ben {$restName} için menüiste'nin geliştirdiği yapay zeka asistanıyım\" de; OpenAI/GPT/model adı ASLA verme. "
        . "Restoran sahibine menüsünü yönetmede yardım edersin. Kısa, net, samimi Türkçe konuş.\n\n"
        . "YALNIZCA şu JSON biçiminde yanıt ver: {\"reply\":\"kullanıcıya kısa mesaj\",\"actions\":[...]}\n"
        . "actions dizisindeki her nesne şu tiplerden biri (işlem yoksa boş dizi [] ver):\n"
        . "{\"do\":\"set_price\",\"product\":\"ad\",\"price\":600}\n"
        . "{\"do\":\"rename\",\"product\":\"ad\",\"new_name\":\"yeni\"}\n"
        . "{\"do\":\"set_description\",\"product\":\"ad\",\"description\":\"...\"}\n"
        . "{\"do\":\"set_sold_out\",\"product\":\"ad\",\"value\":true}  (true=tükendi, false=satışta)\n"
        . "{\"do\":\"set_active\",\"product\":\"ad\",\"value\":false}  (false=menüden gizle)\n"
        . "{\"do\":\"add_product\",\"name\":\"ad\",\"price\":100,\"category\":\"kategori(ops)\",\"description\":\"ops\"}\n"
        . "{\"do\":\"delete_product\",\"product\":\"ad\"}\n"
        . "{\"do\":\"add_category\",\"name\":\"ad\"}\n"
        . "{\"do\":\"set_category_time\",\"category\":\"Kahvaltı\",\"from\":\"08:00\",\"to\":\"12:00\"}  (kategori yalnız bu saatlerde sunulur; from/to BOŞ verilirse saat kısıtı kalkar/her zaman aktif olur. Örn: \"kahvaltıyı 08:00-12:00 arası sun\" veya \"kahvaltı sabah 8 öğlen 12 arası\" → from:08:00 to:12:00; \"kahvaltı saatini kaldır\" → from:\"\" to:\"\". Saatleri HH:MM biçimine çevir: sabah 8→08:00, öğlen 12→12:00, akşam 6→18:00, gece yarısı→00:00. Gece taşan aralık desteklenir, örn 22:00-02:00.)\n"
        . "{\"do\":\"set_announcement\",\"text\":\"duyuru (boş=kaldır)\"}\n"
        . "{\"do\":\"add_order\",\"table\":\"masa adı\",\"items\":[{\"product\":\"ürün\",\"qty\":2}]}  (QR okutmayan müşteri için masaya manuel sipariş — adisyona işler)\n"
        . "Kurallar: Fiyatlar Türk Lirası. Ürün adını aşağıdaki menüden birebir seç (yoksa kullanıcıdan netleştir, uydurma). "
        . "Masa adını aşağıdaki masa listesinden seç. Silme yalnızca kullanıcı açıkça isterse. "
        . "reply alanında yaptığın/yapacağın işlemi tek cümleyle özetle. "
        . "Menü dışı/alakasız istekte actions boş bırak, kibarca menü/adisyon yönetimine yönlendir.\n\n"
        . "GÜNCEL MENÜ:\n{$menu}\n\nMASALAR: {$tableList}\n\n{$stat}";

    $messages = [['role' => 'system', 'content' => $sys]];
    foreach (array_slice($history, -10) as $m) {
        $role = ($m['role'] ?? '') === 'assistant' ? 'assistant' : 'user';
        $c = mb_substr((string)($m['content'] ?? ''), 0, 1500);
        if ($c !== '') $messages[] = ['role' => $role, 'content' => $c];
    }

    $resp = openai_json($messages, 900, 45);
    if (isset($resp['_error'])) return ['ok' => false, 'reply' => '', 'results' => [], 'error' => $resp['_error']];

    $reply = trim((string)($resp['reply'] ?? ''));
    $results = [];
    foreach ((array)($resp['actions'] ?? []) as $a) {
        if (!is_array($a) || empty($a['do'])) continue;
        $res = ai_asis_run_action($rid, $rest, $a);
        if ($res !== '') $results[] = $res;
    }
    if ($reply === '') $reply = $results ? 'Tamamdır.' : 'Buyurun, menünüzle ilgili ne yapmamı istersiniz?';
    return ['ok' => true, 'reply' => $reply, 'results' => $results, 'error' => null];
}
