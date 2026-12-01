<?php
declare(strict_types=1);
// Platform (süper admin) rotaları — /admin/*
// index.php kapsamından $path ve $method gelir. Eşleşen rota işini bitirip exit eder.

if (!str_starts_with($path, '/admin')) return;

// ---------- Yardımcılar (platform kapsamı) ----------
function platform_flash_set(string $type, string $msg): void {
    $_SESSION['platform_flash'] = ['type' => $type, 'msg' => $msg];
}
function platform_flash_get(): ?array {
    $f = $_SESSION['platform_flash'] ?? null;
    unset($_SESSION['platform_flash']);
    return $f;
}
function platform_random_password(int $len = 10): string {
    $chars = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKMNPQRSTUVWXYZ23456789';
    $out = '';
    for ($i = 0; $i < $len; $i++) $out .= $chars[random_int(0, strlen($chars) - 1)];
    return $out;
}
// Restoran ve tüm ilişkili verileri sil.
// Not: categories.restaurant_id FK değil — kategoriler/ürünler/çeviriler elle silinir.
function platform_restaurant_delete(int $rid): void {
    $pdo = db();
    // 1) Ürün görselleri + ürünler (kategorileri üzerinden)
    $st = $pdo->prepare('SELECT p.id, p.image FROM products p JOIN categories c ON c.id = p.category_id WHERE c.restaurant_id = ?');
    $st->execute([$rid]);
    foreach ($st->fetchAll() as $p) delete_image($p['image']);
    $pdo->prepare('DELETE FROM products WHERE category_id IN (SELECT id FROM categories WHERE restaurant_id = ?)')->execute([$rid]);
    // 2) Kategoriler
    $pdo->prepare('DELETE FROM categories WHERE restaurant_id = ?')->execute([$rid]);
    // 3) Çeviriler
    $pdo->prepare('DELETE FROM translations WHERE restaurant_id = ?')->execute([$rid]);
    // 4) Masalar, siparişler (order_items cascade), çağrılar
    $pdo->prepare('DELETE FROM tables WHERE restaurant_id = ?')->execute([$rid]);
    $pdo->prepare('DELETE FROM orders WHERE restaurant_id = ?')->execute([$rid]);
    $pdo->prepare('DELETE FROM calls WHERE restaurant_id = ?')->execute([$rid]);
    // 5) Restoran logosu + satırı
    $r = restaurant_get($rid);
    if ($r && $r['logo']) delete_image($r['logo']);
    $pdo->prepare('DELETE FROM restaurants WHERE id = ?')->execute([$rid]);
}

// ---------- Giriş ----------
if ($path === '/admin/login') {
    if (is_platform()) redirect('/admin');
    $error = null;
    if ($method === 'POST') {
        if (!login_guard('platform')) {
            $error = 'Çok fazla deneme — 10 dakika sonra tekrar deneyin.';
        } else {
            $user = trim((string)($_POST['username'] ?? ''));
            $pw = (string)($_POST['password'] ?? '');
            // Kullanıcı adı: ayarlanmışsa ondan, değilse varsayılan "admin"
            $expectedUser = setting_get('platform_username');
            if ($expectedUser === '') $expectedUser = 'admin';
            $userOk = hash_equals(mb_strtolower($expectedUser), mb_strtolower($user));
            $pwOk = false;
            $hash = setting_get('platform_password_hash');
            if ($hash !== '') {
                $pwOk = $pw !== '' && password_verify($pw, $hash);
            } else {
                // Kademeli geçiş: düz metin platform_password — doğruysa hash'e çevir, düzü sil
                $plain = setting_get('platform_password');
                if ($plain !== '' && $pw !== '' && hash_equals($plain, $pw)) {
                    $pwOk = true;
                    setting_set('platform_password_hash', password_hash($pw, PASSWORD_BCRYPT));
                    db()->prepare('DELETE FROM settings WHERE key = ?')->execute(['platform_password']);
                }
            }
            $ok = $userOk && $pwOk;
            if ($ok) {
                login_ok('platform');
                session_regenerate_id(true);
                $_SESSION['platform'] = true;
                activity_add('platform_login', null, 'Platform yönetimine giriş', 'platform');
                redirect('/admin');
            }
            login_fail('platform');
            activity_add('platform_login_fail', null, 'Hatalı platform şifresi', 'platform');
            $error = 'Şifre hatalı. Lütfen tekrar deneyin.';
        }
    }
    view('platform/login', ['error' => $error]);
    exit;
}

// ---------- Çıkış ----------
if ($path === '/admin/logout' && $method === 'POST') {
    unset($_SESSION['platform']);
    redirect('/admin/login');
}

// Buradan sonrası platform oturumu ister
require_platform();

// ---------- Demo menüsünü yapay zekâ ile çevir + anlık görüntüyü yenile ----------
// (Yalnız çeviri EKLER, DB'yi ezmez; snapshot yenilenince sıfırlamalar çevirileri korur.)
if ($path === '/admin/demo-yenile' && $method === 'POST') {
    $demo = restaurant_by_slug(DEMO_SLUG);
    if (!$demo) { platform_flash_set('error', 'Demo restoranı bulunamadı.'); redirect('/admin'); }
    // Demoyu 5 dille göster: tüm desteklenen dilleri aç (varsayılan tr)
    restaurant_update((int)$demo['id'], ['languages' => 'tr,en,de,ru,ar', 'default_lang' => 'tr']);
    $demo = restaurant_by_slug(DEMO_SLUG);
    $n = ai_translate_menu((int)$demo['id'], $demo);
    demo_snapshot_capture();
    setting_set('demo_last_reset', (string)time());
    platform_flash_set('success', "Demo 5 dile açıldı ve çevrildi (+{$n} çeviri); anlık görüntü yenilendi — sıfırlamalar çevirileri korur.");
    redirect('/admin');
}

// ---------- Yeni demo oluştur (müşteriye özel, kalıcı) ----------
if ($path === '/admin/demo-ekle' && $method === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $slug = strtolower(trim($_POST['slug'] ?? ''));
    $clone = !empty($_POST['clone']); // ana demo menüsünü kopyala
    if ($name === '' || $slug === '') {
        platform_flash_set('error', 'Demo adı ve slug zorunludur.');
    } elseif (!preg_match('/^[a-z0-9]+(-[a-z0-9]+)*$/', $slug)) {
        platform_flash_set('error', 'Slug yalnızca küçük harf, rakam ve tire içerebilir.');
    } elseif (restaurant_by_slug($slug)) {
        platform_flash_set('error', "\"{$slug}\" slug'ı zaten kullanımda.");
    } else {
        $rid = restaurant_create($slug, $name, platform_random_password());
        // Demo işareti + süresiz + profesyonel (tüm özellikler açık)
        db()->prepare('UPDATE restaurants SET is_demo = 1 WHERE id = ?')->execute([$rid]);
        restaurant_update($rid, ['plan' => 'profesyonel', 'expires_at' => null, 'active' => 1]);
        $cloneNote = '';
        if ($clone) {
            $primary = restaurant_by_slug(DEMO_SLUG);
            if ($primary) {
                $c = demo_clone_menu((int)$primary['id'], $rid);
                $cloneNote = " Ana demo menüsü kopyalandı ({$c['products']} ürün, {$c['categories']} kategori).";
            }
        }
        activity_add('demo_create', $rid, "Müşteri demosu oluşturuldu: {$name} (/r/{$slug})", 'platform');
        platform_flash_set('success', "\"{$name}\" demosu oluşturuldu.{$cloneNote} Menüyü düzenlemek için panele girin, linki (/r/{$slug}) müşterinizle paylaşın.");
    }
    redirect('/admin#demo');
}

// ---------- Yeni restoran ----------
if ($path === '/admin/restoran' && $method === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $slug = strtolower(trim($_POST['slug'] ?? ''));
    $password = trim($_POST['password'] ?? '');
    if ($name === '' || $slug === '') {
        platform_flash_set('error', 'Restoran adı ve slug zorunludur.');
    } elseif (!preg_match('/^[a-z0-9]+(-[a-z0-9]+)*$/', $slug)) {
        platform_flash_set('error', 'Slug yalnızca küçük harf, rakam ve tire içerebilir (ör. lezzet-duragi).');
    } elseif (restaurant_by_slug($slug)) {
        platform_flash_set('error', "\"{$slug}\" slug'ı zaten kullanımda, farklı bir slug seçin.");
    } else {
        $generated = false;
        if ($password === '') { $password = platform_random_password(); $generated = true; }
        $rid = restaurant_create($slug, $name, $password);
        activity_add('restaurant_create', $rid, "Restoran açıldı: {$name} (/r/{$slug})", 'platform');
        // Abonelik: plan + bitiş tarihi (varsayılan 30 günlük deneme; boş bırakılırsa süresiz)
        $plan = in_array($_POST['plan'] ?? '', ['standart', 'profesyonel'], true) ? $_POST['plan'] : 'profesyonel';
        $expires = trim($_POST['expires_at'] ?? '');
        if ($expires !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $expires)) $expires = '';
        // İletişim: hoşgeldiniz maili/SMS ve ödeme hatırlatması için saklanır
        $email = mb_substr(trim($_POST['email'] ?? ''), 0, 120);
        $phone = mb_substr(trim($_POST['phone'] ?? ''), 0, 30);
        restaurant_update($rid, ['plan' => $plan, 'expires_at' => $expires !== '' ? $expires : null, 'email' => $email, 'phone' => $phone]);
        telegram_notify("Restoran açıldı: {$name} ({$slug})");
        // Hoşgeldiniz/kurulum bilgileri — e-posta (varsa) + kısa SMS (sessiz, akışı bozmaz)
        $mailNote = '';
        if ($email !== '') {
            $mr = mail_welcome($email, $name, $slug, $password, $plan);
            $mailNote = $mr['ok'] ? " Giriş bilgileri {$email} adresine gönderildi." : " (E-posta gönderilemedi: {$mr['error']})";
        }
        if ($phone !== '') sms_send($phone, "menuiste paneliniz hazir. Giris: menuiste.com.tr/panel | Kod: {$slug} | Sifre: {$password}");
        platform_flash_set('success', ($generated
            ? "\"{$name}\" oluşturuldu. Panel şifresi: {$password} — bu şifre bir daha gösterilmeyecek, not alın!"
            : "\"{$name}\" oluşturuldu.") . $mailNote);
    }
    redirect('/admin');
}

// ---------- Bildirim ayarları (Telegram + admin SMS telefonu) ----------
if ($path === '/admin/bildirim' && $method === 'POST') {
    setting_set('telegram_chat_id', trim($_POST['telegram_chat_id'] ?? ''));
    setting_set('admin_phone', trim($_POST['admin_phone'] ?? ''));
    setting_set('new_member_sms_phone', trim($_POST['new_member_sms_phone'] ?? ''));
    if (array_key_exists('unsplash_key', $_POST)) setting_set('unsplash_key', trim($_POST['unsplash_key'] ?? ''));
    platform_flash_set('success', 'Bildirim ayarları kaydedildi.');
    redirect('/admin#bildirimler');
}
// ---------- Ödeme bildirimi onay/ret ----------
if (preg_match('#^/admin/odeme-bildir/(\d+)/(onayla|reddet)$#', $path, $m) && $method === 'POST') {
    $pnId = (int)$m[1];
    $act = $m[2];
    $st = db()->prepare("SELECT * FROM payment_notifications WHERE id = ? AND status = 'pending'");
    $st->execute([$pnId]);
    $pn = $st->fetch(PDO::FETCH_ASSOC);
    if (!$pn) {
        platform_flash_set('error', 'Ödeme bildirimi bulunamadı veya zaten işlendi.');
        redirect('/admin#odemeler');
    }
    $rest = restaurant_get((int)$pn['restaurant_id']);
    $restName = $rest['name'] ?? 'Restoran';

    if ($act === 'reddet') {
        db()->prepare("UPDATE payment_notifications SET status = 'rejected', resolved_at = datetime('now') WHERE id = ?")->execute([$pnId]);
        activity_add('payment_reject', (int)$pn['restaurant_id'], "\"{$restName}\" ödeme bildirimi reddedildi", 'platform');
        platform_flash_set('success', "\"{$restName}\" ödeme bildirimi reddedildi.");
        redirect('/admin#odemeler');
    }

    // Onayla → aboneliği 30 gün uzat (geçerli bitiş bugünden ileriyse ondan, değilse bugünden)
    $today = new DateTime('today');
    $cur = trim((string)($rest['expires_at'] ?? ''));
    $curDt = $cur !== '' ? DateTime::createFromFormat('Y-m-d', substr($cur, 0, 10)) : false;
    $base = ($curDt && $curDt > $today) ? $curDt : $today;
    $base->modify('+30 days');
    $newExp = $base->format('Y-m-d');

    restaurant_update((int)$rest['id'], ['expires_at' => $newExp]);
    db()->prepare("UPDATE payment_notifications SET status = 'approved', resolved_at = datetime('now') WHERE id = ?")->execute([$pnId]);
    // Bir sonraki hatırlatma turu için eski bayrakları temizle (yeni tarihe göre yeniden tetiklensin)
    db()->prepare("DELETE FROM settings WHERE key LIKE ?")->execute(["remind_{$rest['id']}_%"]);
    activity_add('payment_approve', (int)$rest['id'], "\"{$restName}\" ödemesi onaylandı — abonelik {$newExp} tarihine uzatıldı", 'platform');
    // Restorana onay bildirimi: e-posta + SMS (sessiz)
    if (!empty($rest['email'])) mail_payment_approved((string)$rest['email'], (string)$restName, $newExp);
    if (!empty($rest['phone'])) sms_send((string)$rest['phone'], "menuiste: Odemeniz onaylandi. Aboneliginiz {$newExp} tarihine uzatildi. Tesekkurler!");
    platform_flash_set('success', "\"{$restName}\" ödemesi onaylandı — abonelik {$newExp} tarihine uzatıldı.");
    redirect('/admin#odemeler');
}
// ---------- E-posta / SMS test gönderimi ----------
if ($path === '/admin/mail-test' && $method === 'POST') {
    $to = trim($_POST['test_email'] ?? '');
    $phone = trim($_POST['test_phone'] ?? '');
    $out = [];
    if ($to !== '') {
        $r = mail_send($to, 'menüiste — test e-postası', mail_template('SMTP testi başarılı ✓',
            mail_p('Bu bir test e-postasıdır. Bu mesajı gördüyseniz menüiste SMTP gönderimi <strong>çalışıyor</strong>.') .
            mail_p('Gönderim zamanı: ' . date('d.m.Y H:i')), 'menüiste SMTP testi'));
        $out[] = $r['ok'] ? "E-posta gönderildi → {$to}" : "E-posta hatası: {$r['error']}";
    }
    if ($phone !== '') {
        $r = sms_send($phone, 'menuiste test SMS. Sistem calisiyor. ' . date('H:i'));
        $out[] = $r['ok'] ? "SMS gönderildi → {$phone}" : "SMS hatası: {$r['error']}";
    }
    platform_flash_set($out ? 'success' : 'error', $out ? implode(' · ', $out) : 'Test için e-posta veya telefon girin.');
    redirect('/admin#bildirimler');
}
// ---------- Ödeme bilgileri (IBAN) ----------
if ($path === '/admin/odeme' && $method === 'POST') {
    setting_set('payment_bank', trim($_POST['payment_bank'] ?? ''));
    setting_set('payment_name', trim($_POST['payment_name'] ?? ''));
    // IBAN: baş/son boşluğu at, içteki boşlukları koru (okunabilirlik için)
    setting_set('payment_iban', trim($_POST['payment_iban'] ?? ''));
    setting_set('payment_note', trim($_POST['payment_note'] ?? ''));
    platform_flash_set('success', 'Ödeme bilgileri kaydedildi.');
    redirect('/admin#odeme');
}
// ---------- Yönetici hesabı: kullanıcı adı + şifre değiştir ----------
if ($path === '/admin/hesap' && $method === 'POST') {
    $newUser = trim((string)($_POST['username'] ?? ''));
    $newPass = (string)($_POST['password'] ?? '');
    $newPass2 = (string)($_POST['password2'] ?? '');
    $msgs = [];
    if ($newUser !== '') {
        if (!preg_match('/^[a-zA-Z0-9._-]{3,32}$/', $newUser)) {
            platform_flash_set('error', 'Kullanıcı adı 3-32 karakter olmalı (harf, rakam, . _ -).');
            redirect('/admin#ayarlar');
        }
        setting_set('platform_username', $newUser);
        $msgs[] = 'kullanıcı adı';
    }
    if ($newPass !== '') {
        if (mb_strlen($newPass) < 6) {
            platform_flash_set('error', 'Şifre en az 6 karakter olmalı.');
            redirect('/admin#ayarlar');
        }
        if ($newPass !== $newPass2) {
            platform_flash_set('error', 'Şifreler eşleşmiyor.');
            redirect('/admin#ayarlar');
        }
        setting_set('platform_password_hash', password_hash($newPass, PASSWORD_BCRYPT));
        db()->prepare('DELETE FROM settings WHERE key = ?')->execute(['platform_password']);
        $msgs[] = 'şifre';
    }
    activity_add('account_update', null, 'Yönetici hesabı güncellendi: ' . (implode(', ', $msgs) ?: '—'), 'platform');
    platform_flash_set($msgs ? 'success' : 'error', $msgs ? ('Güncellendi: ' . implode(' ve ', $msgs) . '.') : 'Değişiklik yapılmadı.');
    redirect('/admin#ayarlar');
}
if ($path === '/admin/bildirim/test' && $method === 'POST') {
    if (telegram_notify('Menü İste test bildirimi')) {
        platform_flash_set('success', 'Test bildirimi gönderildi — Telegram\'ı kontrol edin.');
    } else {
        platform_flash_set('error', 'Test bildirimi gönderilemedi. Chat ID kayıtlı mı ve bot token tanımlı mı kontrol edin.');
    }
    redirect('/admin#bildirimler');
}

// ---------- Restoran işlemleri: toggle / reset / delete ----------
// POST /admin/talep/{id} — kayıt talebi işlemleri
if ($method === 'POST' && preg_match('#^/admin/talep/(\d+)$#', $path, $m)) {
    require_platform();
    $act = $_POST['_action'] ?? '';
    if ($act === 'delete') {
        db()->prepare('DELETE FROM leads WHERE id = ?')->execute([(int)$m[1]]);
    } elseif ($act === 'done') {
        db()->prepare("UPDATE leads SET status = 'done' WHERE id = ?")->execute([(int)$m[1]]);
    } elseif ($act === 'new') {
        db()->prepare("UPDATE leads SET status = 'new' WHERE id = ?")->execute([(int)$m[1]]);
    }
    redirect('/admin#talepler');
}

if (preg_match('#^/admin/restoran/(\d+)$#', $path, $m) && $method === 'POST') {
    $rid = (int)$m[1];
    $r = restaurant_get($rid);
    if (!$r) { platform_flash_set('error', 'Restoran bulunamadı.'); redirect('/admin'); }
    switch ($_POST['_action'] ?? '') {
        case 'toggle':
            restaurant_update($rid, ['active' => (int)$r['active'] ? 0 : 1]);
            activity_add('restaurant_toggle', $rid, "\"{$r['name']}\" " . ((int)$r['active'] ? 'pasifleştirildi' : 'aktifleştirildi'), 'platform');
            platform_flash_set('success', "\"{$r['name']}\" " . ((int)$r['active'] ? 'pasifleştirildi.' : 'aktifleştirildi.'));
            break;
        case 'reset':
            $new = platform_random_password();
            restaurant_update($rid, ['password' => $new]);
            activity_add('password_reset', $rid, "\"{$r['name']}\" panel şifresi sıfırlandı", 'platform');
            platform_flash_set('success', "\"{$r['name']}\" için yeni panel şifresi: {$new} — bu şifre bir daha gösterilmeyecek, not alın!");
            break;
        case 'gir':
            // Platform yöneticisi olarak restoran paneline şifresiz giriş (hata müdahalesi/destek)
            activity_add('impersonate', $rid, "Yönetici \"{$r['name']}\" paneline girdi", 'platform');
            session_regenerate_id(true);
            $_SESSION['panel_rid'] = $rid;
            $_SESSION['admin_impersonate'] = true; // panelde "yönetime dön" bandı için
            $_SESSION['platform'] = true;          // yönetici oturumu korunur (geri dönebilir)
            unset($_SESSION['is_demo']);
            redirect('/panel');
            break;
        case 'delete':
            if (($r['slug'] ?? '') === DEMO_SLUG) {
                platform_flash_set('error', 'Ana public demo silinemez (site "canlı demo" bunu kullanır).');
                break;
            }
            platform_restaurant_delete($rid);
            activity_add('restaurant_delete', null, "\"{$r['name']}\" (/r/{$r['slug']}) ve tüm verileri silindi", 'platform');
            platform_flash_set('success', "\"{$r['name']}\" ve tüm verileri silindi.");
            break;
        case 'abonelik':
            $plan = in_array($_POST['plan'] ?? '', ['standart', 'profesyonel'], true) ? $_POST['plan'] : 'profesyonel';
            $expires = trim($_POST['expires_at'] ?? '');
            if ($expires !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $expires)) {
                platform_flash_set('error', 'Geçersiz bitiş tarihi (YYYY-AA-GG bekleniyor).');
                break;
            }
            restaurant_update($rid, ['plan' => $plan, 'expires_at' => $expires !== '' ? $expires : null]);
            activity_add('subscription', $rid, "\"{$r['name']}\" aboneliği: " . ($plan === 'standart' ? 'Standart' : 'Profesyonel') . ($expires !== '' ? ', bitiş ' . $expires : ', süresiz'), 'platform');
            platform_flash_set('success', "\"{$r['name']}\" aboneliği güncellendi: " . ($plan === 'standart' ? 'Standart' : 'Profesyonel')
                . ($expires !== '' ? ', bitiş ' . date('d.m.Y', strtotime($expires)) : ', süresiz') . '.');
            break;
        default:
            platform_flash_set('error', 'Geçersiz işlem.');
    }
    redirect('/admin');
}

// ---------- Dekont görüntüle (yalnız platform) ----------
if (preg_match('#^/admin/dekont/(\d+)$#', $path, $m) && $method === 'GET') {
    $st = db()->prepare('SELECT receipt FROM payment_notifications WHERE id = ?');
    $st->execute([(int)$m[1]]);
    $file = (string)($st->fetchColumn() ?: '');
    $file = basename($file); // yol gezinme koruması
    $abs = $file !== '' ? RECEIPT_DIR . '/' . $file : '';
    if ($file === '' || !is_file($abs)) { http_response_code(404); echo 'Dekont bulunamadı.'; exit; }
    $mime = mime_content_type($abs) ?: 'application/octet-stream';
    header('Content-Type: ' . $mime);
    header('Content-Length: ' . filesize($abs));
    header('Cache-Control: private, no-store');
    header('Content-Disposition: inline; filename="dekont-' . (int)$m[1] . '"');
    readfile($abs);
    exit;
}

// ---------- Panel (dashboard) ----------
if ($path === '/admin' && $method === 'GET') {
    $pdo = db();
    $restaurants = restaurants_all();
    $totalRestaurants = count($restaurants);
    $activeRestaurants = count(array_filter($restaurants, fn($r) => (int)$r['active'] === 1));
    $totalOrders = (int)$pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
    $todayOrders = (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE date(created_at) = date('now')")->fetchColumn();

    // Restoran başına sipariş sayısı
    $orderCounts = [];
    foreach ($pdo->query('SELECT restaurant_id, COUNT(*) AS c FROM orders GROUP BY restaurant_id') as $row) {
        $orderCounts[(int)$row['restaurant_id']] = (int)$row['c'];
    }
    // Satır verileri
    $rows = [];
    foreach ($restaurants as $r) {
        $rid = (int)$r['id'];
        $counts = product_counts($rid);
        $rows[] = [
            'r' => $r,
            'products' => $counts['products'],
            'tables' => count(tables_for($rid)),
            'orders' => $orderCounts[$rid] ?? 0,
        ];
    }

    // Aktivite günlüğü (restoran adıyla) — son 300 olay
    $activity = [];
    try {
        $activity = db()->query(
            "SELECT a.*, r.name AS rest_name, r.slug AS rest_slug
             FROM activity_log a LEFT JOIN restaurants r ON r.id = a.restaurant_id
             ORDER BY a.id DESC LIMIT 300"
        )->fetchAll();
    } catch (Throwable $e) { /* tablo yeni */ }
    // E-posta / SMS günlüğü — son 60
    $mailLog = [];
    try {
        $mailLog = db()->query("SELECT * FROM mail_log ORDER BY id DESC LIMIT 60")->fetchAll();
    } catch (Throwable $e) { /* tablo yeni */ }
    // Log özet sayaçları
    $failToday = 0; $loginToday = 0;
    try {
        $failToday = (int)db()->query("SELECT COUNT(*) FROM activity_log WHERE event LIKE '%login_fail' AND date(created_at)=date('now')")->fetchColumn();
        $loginToday = (int)db()->query("SELECT COUNT(*) FROM activity_log WHERE event IN ('login','platform_login') AND date(created_at)=date('now')")->fetchColumn();
    } catch (Throwable $e) {}
    // Demo restoranı
    $demoRest = restaurant_by_slug(DEMO_SLUG);
    $demoReset = setting_get('demo_last_reset');

    $leads = db()->query("SELECT * FROM leads ORDER BY CASE status WHEN 'new' THEN 0 ELSE 1 END, id DESC LIMIT 100")->fetchAll();
    // Bekleyen ödeme bildirimleri (restoran adıyla)
    $pendingPayments = [];
    try {
        $pendingPayments = db()->query(
            "SELECT pn.*, r.name AS rest_name, r.slug AS rest_slug, r.expires_at AS rest_expires
             FROM payment_notifications pn JOIN restaurants r ON r.id = pn.restaurant_id
             WHERE pn.status = 'pending' ORDER BY pn.id DESC"
        )->fetchAll();
    } catch (Throwable $e) { /* tablo yeni oluşmuş olabilir */ }
    view('platform/dashboard', [
        'flash' => platform_flash_get(),
        'leads' => $leads,
        'newLeads' => count(array_filter($leads, fn($l) => $l['status'] === 'new')),
        'pendingPayments' => $pendingPayments,
        'totalRestaurants' => $totalRestaurants,
        'activeRestaurants' => $activeRestaurants,
        'totalOrders' => $totalOrders,
        'todayOrders' => $todayOrders,
        'rows' => $rows,
        'activity' => $activity,
        'mailLog' => $mailLog,
        'failToday' => $failToday,
        'loginToday' => $loginToday,
        'demoRest' => $demoRest,
        'demoReset' => $demoReset,
        'demos' => demos_all(),
        'platformUsername' => (setting_get('platform_username') ?: 'admin'),
        'telegramChatId' => setting_get('telegram_chat_id'),
        'adminPhone' => setting_get('admin_phone'),
        'newMemberSmsPhone' => setting_get('new_member_sms_phone') ?: '',
        'unsplashKey' => setting_get('unsplash_key'),
        'paymentBank' => setting_get('payment_bank'),
        'paymentName' => setting_get('payment_name'),
        'paymentIban' => setting_get('payment_iban'),
        'paymentNote' => setting_get('payment_note'),
    ]);
    exit;
}

// /admin altında eşleşmeyen yol
http_response_code(404);
echo '404';
exit;
