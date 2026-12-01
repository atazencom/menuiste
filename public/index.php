<?php
declare(strict_types=1);

require dirname(__DIR__) . '/phpapp/bootstrap.php';

// Canlı demo DeepFreeze: her istekte hafif kontrol; yalnız 20 dk'da bir ağır sıfırlama.
// Tüm rotalardan (landing/panel/menü) önce çalışır.
demo_maybe_reset();

$path = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/', '/') ?: '/';
$method = $_SERVER['REQUEST_METHOD'];

// CSRF kalkanı: TÜM panel + platform POST'ları (login'ler dahil) token ister.
// Müşteri uçları (sipariş/çağrı/puan/kayıt-talebi) bilinçli olarak kapsam dışı
// — session tabanlı sahiplik + honeypot mevcut.
if ($method === 'POST' && (str_starts_with($path, '/panel') || str_starts_with($path, '/admin'))) {
    // JSON yanıt veren fetch uçları: hata da JSON dönsün
    $csrfJson = (bool)preg_match(
        '#^/panel/(ai-besin$|ai-cevir$|urun-gorsel-bul$|ai-asistan/mesaj$|push/(un)?subscribe$|push/test$|products/\d+/tukendi$|siparisler/\d+/durum$|cagri/\d+/tamam$)#', $path);
    csrf_require($csrfJson);
}

// admin.menuiste.com.tr alt alan adı: kökten doğrudan platform yönetimine
$host = strtolower($_SERVER['HTTP_HOST'] ?? '');
if ($path === '/' && str_starts_with($host, 'admin.')) {
    redirect('/admin');
}


// Hukuk sayfaları: KVKK / Gizlilik / Kullanım Koşulları
if (in_array($path, ['/kvkk', '/gizlilik', '/kosullar'], true) && $method === 'GET') {
    require dirname(__DIR__) . '/phpapp/legal/' . ltrim($path, '/') . '.php'; // $title + $content tanımlar
    require_once dirname(__DIR__) . '/phpapp/site.php';
    $base = rtrim(PUBLIC_URL, '/');
    render_site('legal-page', 'tr', [
        'title' => $title . ' | menüiste', 'desc' => $subtitle ?? $title, 'type' => 'WebPage',
        'breadcrumb' => [['menüiste', '/'], [$title, $path]],
    ], ['legalTitle' => $title, 'legalSubtitle' => $subtitle ?? '', 'legalContent' => $content, 'demoSlug' => (restaurants_all()[0]['slug'] ?? 'menuiste')]);
    exit;
}

// Restoran kayıt talebi (landing formu)
if ($path === '/kayit-talebi' && $method === 'POST') {
    // Başvuru hangi sayfadan geldiyse oraya dönsün (whitelist). Varsayılan: landing #kayit
    $from = $_POST['from'] ?? '';
    $leadFroms = ['/kayit', '/en/register', '/iletisim', '/en/contact'];
    $retOk   = in_array($from, $leadFroms, true) ? "{$from}?talep=ok"   : '/?talep=ok#kayit';
    $retEksik = in_array($from, $leadFroms, true) ? "{$from}?talep=eksik" : '/?talep=eksik#kayit';
    $retRobot = in_array($from, $leadFroms, true) ? "{$from}?talep=robot" : '/?talep=robot#kayit';
    // Bot tuzağı + basit hız sınırı
    if (!empty($_POST['website'])) redirect(in_array($from, $leadFroms, true) ? $from : '/#kayit');
    if (!turnstile_verify($_POST['cf-turnstile-response'] ?? '', $_SERVER['REMOTE_ADDR'] ?? '')) redirect($retRobot);
    if (!empty($_SESSION['lead_ts']) && time() - (int)$_SESSION['lead_ts'] < 30) redirect($retOk);
    $name = mb_substr(trim($_POST['name'] ?? ''), 0, 100);
    $restName = mb_substr(trim($_POST['restaurant_name'] ?? ''), 0, 120);
    $phone = mb_substr(trim($_POST['phone'] ?? ''), 0, 30);
    $email = mb_substr(trim($_POST['email'] ?? ''), 0, 120);
    $package = in_array($_POST['package'] ?? '', ['standart', 'profesyonel'], true) ? $_POST['package'] : '';
    $message = mb_substr(trim($_POST['message'] ?? ''), 0, 600);
    if ($name === '' || $restName === '' || $phone === '') redirect($retEksik);
    db()->prepare('INSERT INTO leads (name, restaurant_name, phone, email, package, message) VALUES (?, ?, ?, ?, ?, ?)')
        ->execute([$name, $restName, $phone, $email, $package, $message]);
    $_SESSION['lead_ts'] = time();
    // Telegram bildirimi — başarısızlık kayıt akışını bozmaz (sessiz)
    telegram_notify("Yeni kayıt talebi: {$restName} — {$name}, {$phone}, paket: " . ($package !== '' ? $package : 'belirtilmedi'));
    // Yönetici SMS'i — başarısızlık başvuruyu etkilemez.
    $adminSmsPhone = trim(setting_get('new_member_sms_phone') ?: '');
    if ($adminSmsPhone !== '') sms_send($adminSmsPhone, "menuiste yeni uye: {$restName} | {$name} | {$phone} | Paket: " . ($package !== '' ? $package : 'belirtilmedi'));
    // Başvuru sahibine otomatik onay: e-posta (varsa) + kısa SMS (sessiz, akışı bozmaz)
    if ($email !== '') mail_lead_ack($email, $name, $restName);
    if ($phone !== '') sms_send($phone, "menuiste: Basvurunuzu aldik, tesekkurler. Ekibimiz en kisa surede sizinle iletisime gececek. Demo: menuiste.com.tr/demo");
    redirect($retOk);
}

// Canlı demo başlatma — ziyaretçi telefon+e-posta girer, demo panele otomatik girer
if ($path === '/demo-basla' && $method === 'POST') {
    // Form hangi sayfadan geldiyse hataları oraya döndür (whitelist)
    $from = in_array($_POST['from'] ?? '', ['/demo', '/en/demo', '/kayit', '/en/register'], true) ? $_POST['from'] : '/demo';
    // Bot tuzağı
    if (!empty($_POST['website'])) redirect($from);
    if (!turnstile_verify($_POST['cf-turnstile-response'] ?? '', $_SERVER['REMOTE_ADDR'] ?? '')) redirect($from . '?demo=robot#demo');
    // IP bazlı hız sınırı (cookie'siz bot'lar da yakalanır): 60 sn'de 1
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0';
    $rlFile = BASE_DIR . '/data/demo_rl.json';
    $rl = is_file($rlFile) ? (@json_decode((string)@file_get_contents($rlFile), true) ?: []) : [];
    $now = time();
    foreach ($rl as $k => $ts) if ($now - $ts > 3600) unset($rl[$k]); // eski kayıtları temizle
    if (isset($rl[$ip]) && $now - $rl[$ip] < 60) redirect('/panel?demo=1');
    $phone = mb_substr(trim($_POST['phone'] ?? ''), 0, 30);
    $email = mb_substr(trim($_POST['email'] ?? ''), 0, 120);
    // Telefon/e-posta + KVKK onayı zorunlu (kişisel veri işleniyor)
    if ($phone === '' || $email === '' || empty($_POST['kvkk_onay'])) redirect($from . '?demo=eksik#demo');
    $rl[$ip] = $now;
    @file_put_contents($rlFile, json_encode($rl), LOCK_EX);
    // Lead kaydet
    db()->prepare('INSERT INTO leads (name, restaurant_name, phone, email, package, message) VALUES (?, ?, ?, ?, ?, ?)')
        ->execute(['Demo Talebi', '(demo dene)', $phone, $email, '', 'canlı demo']);
    telegram_notify("Yeni canlı demo talebi: {$phone}" . ($email !== '' ? ", {$email}" : ''));
    $adminSmsPhone = trim(setting_get('new_member_sms_phone') ?: '');
    if ($adminSmsPhone !== '') sms_send($adminSmsPhone, "menuiste yeni demo uyesi: {$phone}" . ($email !== '' ? " | {$email}" : ''));
    // Demo başlatan ziyaretçiye takip e-postası (varsa; sessiz)
    if ($email !== '') mail_demo_followup($email);
    // Demo restoranını hazırla — snapshot + taze 20 dk. ŞİFRE DEĞİŞTİRİLMEZ (owner girişi bozulmaz);
    // otomatik giriş yalnız oturumla + demo bayrağı (AI vb. kısıtlanır).
    demo_ensure_snapshot();
    setting_set('demo_last_reset', (string)$now);
    $demo = restaurant_by_slug('menuiste');
    if ($demo) {
        session_regenerate_id(true);
        $_SESSION['panel_rid'] = (int)$demo['id']; // otomatik login (şifresiz)
        $_SESSION['is_demo'] = true;               // demo oturumu → AI/hassas işlemler kapalı
    }
    redirect('/panel?demo=1');
}

// Pazarlama sitesi (kök, /ozellikler, /fiyatlandirma, /en/*, /blog, sitemap, robots …)
require dirname(__DIR__) . '/phpapp/routes/site.php';

// Paket kilidi: Standart pakette Profesyonel-only panel yolları engellenir (giriş/çıkış hariç)
if (str_starts_with($path, '/panel/') && !in_array($path, ['/panel/login', '/panel/logout'], true)) {
    $__pr = panel_restaurant();
    if ($__pr) pro_guard($__pr, $path);
}

// Alan yönlendiricileri — her dosya kendi yollarını işler, eşleşince exit eder
require dirname(__DIR__) . '/phpapp/routes/platform.php';
require dirname(__DIR__) . '/phpapp/routes/panel.php';
require dirname(__DIR__) . '/phpapp/routes/panel-ops.php';
require dirname(__DIR__) . '/phpapp/routes/panel-stats.php';
require dirname(__DIR__) . '/phpapp/routes/public.php';

http_response_code(404);
require dirname(__DIR__) . '/phpapp/views/404.php';
