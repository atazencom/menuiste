<?php
// v2 geçişi: çoklu restoran, masalar, siparişler, çeviriler, çağrılar
declare(strict_types=1);

$pdo = new PDO('sqlite:' . dirname(__DIR__) . '/data/menuiste.db');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA journal_mode = WAL');

// Sıfırdan kurulum: tablolar yoksa şemayı uygula
$hasCat = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='categories'")->fetchColumn();
if (!$hasCat) {
    $pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));
    echo "Şema oluşturuldu.\n";
}
$genPass = fn() => bin2hex(random_bytes(6));

$pdo->exec(<<<SQL
CREATE TABLE IF NOT EXISTS restaurants (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  slug TEXT NOT NULL UNIQUE,
  name TEXT NOT NULL,
  tagline TEXT NOT NULL DEFAULT '',
  logo TEXT NOT NULL DEFAULT '',
  currency TEXT NOT NULL DEFAULT '₺',
  phone TEXT NOT NULL DEFAULT '',
  address TEXT NOT NULL DEFAULT '',
  instagram TEXT NOT NULL DEFAULT '',
  wifi TEXT NOT NULL DEFAULT '',
  welcome_message TEXT NOT NULL DEFAULT '',
  theme_color TEXT NOT NULL DEFAULT '#14532d',
  languages TEXT NOT NULL DEFAULT 'tr',
  default_lang TEXT NOT NULL DEFAULT 'tr',
  password TEXT NOT NULL,
  ordering_enabled INTEGER NOT NULL DEFAULT 1,
  active INTEGER NOT NULL DEFAULT 1,
  created_at TEXT NOT NULL DEFAULT (datetime('now'))
);
CREATE TABLE IF NOT EXISTS tables (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  restaurant_id INTEGER NOT NULL REFERENCES restaurants(id) ON DELETE CASCADE,
  name TEXT NOT NULL,
  token TEXT NOT NULL UNIQUE,
  active INTEGER NOT NULL DEFAULT 1,
  sort INTEGER NOT NULL DEFAULT 0
);
CREATE TABLE IF NOT EXISTS translations (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  restaurant_id INTEGER NOT NULL,
  entity TEXT NOT NULL,
  entity_id INTEGER NOT NULL,
  lang TEXT NOT NULL,
  field TEXT NOT NULL,
  value TEXT NOT NULL DEFAULT '',
  UNIQUE(entity, entity_id, lang, field)
);
CREATE TABLE IF NOT EXISTS orders (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  restaurant_id INTEGER NOT NULL REFERENCES restaurants(id) ON DELETE CASCADE,
  table_id INTEGER REFERENCES tables(id) ON DELETE SET NULL,
  status TEXT NOT NULL DEFAULT 'new',
  note TEXT NOT NULL DEFAULT '',
  total REAL NOT NULL DEFAULT 0,
  created_at TEXT NOT NULL DEFAULT (datetime('now')),
  updated_at TEXT NOT NULL DEFAULT (datetime('now'))
);
CREATE TABLE IF NOT EXISTS order_items (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  order_id INTEGER NOT NULL REFERENCES orders(id) ON DELETE CASCADE,
  product_id INTEGER,
  name TEXT NOT NULL,
  price REAL NOT NULL,
  qty INTEGER NOT NULL DEFAULT 1
);
CREATE TABLE IF NOT EXISTS calls (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  restaurant_id INTEGER NOT NULL REFERENCES restaurants(id) ON DELETE CASCADE,
  table_id INTEGER REFERENCES tables(id) ON DELETE SET NULL,
  type TEXT NOT NULL,
  status TEXT NOT NULL DEFAULT 'new',
  created_at TEXT NOT NULL DEFAULT (datetime('now'))
);
CREATE TABLE IF NOT EXISTS feedbacks (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  restaurant_id INTEGER NOT NULL REFERENCES restaurants(id) ON DELETE CASCADE,
  order_id INTEGER NOT NULL REFERENCES orders(id) ON DELETE CASCADE,
  table_id INTEGER REFERENCES tables(id) ON DELETE SET NULL,
  rating INTEGER NOT NULL CHECK (rating BETWEEN 1 AND 5),
  comment TEXT NOT NULL DEFAULT '',
  created_at TEXT NOT NULL DEFAULT (datetime('now'))
);
SQL);

// restaurants tablosuna google_review_url ekle (yoksa) — Google Yorum Kalkanı
$rcols = $pdo->query("PRAGMA table_info(restaurants)")->fetchAll(PDO::FETCH_COLUMN, 1);
if (!in_array('google_review_url', $rcols, true)) {
    $pdo->exec("ALTER TABLE restaurants ADD COLUMN google_review_url TEXT NOT NULL DEFAULT ''");
    echo "restaurants.google_review_url eklendi.\n";
}

// restaurants tablosuna tip_link ekle (yoksa) — garsona bahşiş bağlantısı
if (!in_array('tip_link', $rcols, true)) {
    $pdo->exec("ALTER TABLE restaurants ADD COLUMN tip_link TEXT NOT NULL DEFAULT ''");
    echo "restaurants.tip_link eklendi.\n";
}

// restaurants tablosuna plan ekle (yoksa) — abonelik paketi: standart|profesyonel
if (!in_array('plan', $rcols, true)) {
    $pdo->exec("ALTER TABLE restaurants ADD COLUMN plan TEXT NOT NULL DEFAULT 'profesyonel'");
    echo "restaurants.plan eklendi.\n";
}

// restaurants tablosuna expires_at ekle (yoksa) — abonelik bitişi (YYYY-MM-DD; NULL = süresiz/demo)
if (!in_array('expires_at', $rcols, true)) {
    $pdo->exec('ALTER TABLE restaurants ADD COLUMN expires_at TEXT');
    echo "restaurants.expires_at eklendi.\n";
}

// categories tablosuna restaurant_id ekle (yoksa)
$cols = $pdo->query("PRAGMA table_info(categories)")->fetchAll(PDO::FETCH_COLUMN, 1);
if (!in_array('restaurant_id', $cols, true)) {
    $pdo->exec('ALTER TABLE categories ADD COLUMN restaurant_id INTEGER NOT NULL DEFAULT 0');
}

// categories tablosuna station ekle (yoksa) — mutfak/bar istasyon ayrımı
if (!in_array('station', $cols, true)) {
    $pdo->exec("ALTER TABLE categories ADD COLUMN station TEXT NOT NULL DEFAULT 'mutfak'");
    echo "categories.station eklendi.\n";
}

// orders tablosuna closed_at ekle (yoksa) — masa adisyonu (açık hesap) kapanışı
$ocols = $pdo->query("PRAGMA table_info(orders)")->fetchAll(PDO::FETCH_COLUMN, 1);
if (!in_array('closed_at', $ocols, true)) {
    $pdo->exec('ALTER TABLE orders ADD COLUMN closed_at TEXT');
    echo "orders.closed_at eklendi.\n";
}

// Mevcut tek restoranı v2'ye taşı
$count = (int)$pdo->query('SELECT COUNT(*) FROM restaurants')->fetchColumn();
if ($count === 0) {
    $s = [];
    foreach ($pdo->query('SELECT key, value FROM settings') as $row) $s[$row['key']] = $row['value'];
    $pdo->prepare('INSERT INTO restaurants (slug, name, tagline, logo, currency, phone, address, instagram, wifi, welcome_message, password, languages, default_lang)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)')->execute([
        'menuiste',
        $s['restaurant_name'] ?? 'Menuiste',
        $s['tagline'] ?? 'Hoş geldiniz',
        $s['logo'] ?? '',
        $s['currency'] ?? '₺',
        $s['phone'] ?? '',
        $s['address'] ?? '',
        $s['instagram'] ?? '',
        $s['wifi'] ?? '',
        'Hoş geldiniz! Menümüze göz atabilir, dilediğinizi masanıza sipariş edebilirsiniz.',
        password_hash($restPass = ($s['admin_password'] ?? $genPass()), PASSWORD_BCRYPT),
        'tr,en',
        'tr',
    ]);
    $rid = (int)$pdo->lastInsertId();
    $pdo->prepare('UPDATE categories SET restaurant_id = ?')->execute([$rid]);
    // Örnek masalar
    $ins = $pdo->prepare('INSERT INTO tables (restaurant_id, name, token, sort) VALUES (?, ?, ?, ?)');
    for ($i = 1; $i <= 5; $i++) {
        $ins->execute([$rid, 'Masa ' . $i, bin2hex(random_bytes(6)), $i]);
    }
    echo "Restoran 'menuiste' (id=$rid) oluşturuldu, 5 masa eklendi. Panel şifresi: $restPass\n";
}

// Platform yönetici şifresi
$hasPw = $pdo->query("SELECT COUNT(*) FROM settings WHERE key IN ('platform_password','platform_password_hash')")->fetchColumn();
if (!$hasPw) {
    $pp = $genPass();
    $pdo->prepare('INSERT INTO settings (key, value) VALUES (?, ?)')->execute(['platform_password_hash', password_hash($pp, PASSWORD_BCRYPT)]);
    echo "Platform (/admin) şifresi: $pp — giriş yaptıktan sonra değiştirin.\n";
}

echo "v2 şeması hazır.\n";
