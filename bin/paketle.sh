#!/bin/bash
# cPanel dağıtım paketi üretir: menuiste-cpanel.zip
set -e
cd "$(dirname "$0")/.."
KUR="kur-$(head -c4 /dev/urandom | xxd -p).php"
cat > public/$KUR << PHP
<?php // Tek seferlik kurulum — çalıştırdıktan sonra bu dosyayı SİLİN
require dirname(__DIR__) . '/phpapp/migrate_v2.php';
echo '<p>Kurulum tamam. Bu dosyayı silin!</p>';
PHP
rm -f /tmp/menuiste-cpanel.zip
zip -qr /tmp/menuiste-cpanel.zip .htaccess KURULUM.md phpapp public php-router.php data/menuiste.db \
  -x "public/uploads/*" "phpapp/legal/.gitkeep"
zip -q /tmp/menuiste-cpanel.zip public/uploads/ 2>/dev/null || true
rm -f public/$KUR
echo "Paket: /tmp/menuiste-cpanel.zip (kurulum dosyası: public/$KUR — zip içinde)"
