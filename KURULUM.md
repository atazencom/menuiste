# Menü İste — cPanel Kurulum

## Gereksinimler
- PHP 8.1+ (önerilen 8.3) — eklentiler: pdo_sqlite, sqlite3, gd, mbstring, curl
- Apache mod_rewrite (cPanel'de varsayılan açık)

## Adımlar
1. `bin/paketle.sh` çıktısındaki `menuiste-cpanel.zip` dosyasını cPanel Dosya Yöneticisi ile yükleyip açın.
2. Domain'in **belge kökünü `public/` klasörüne** ayarlayın (Addon Domain / Domains ekranı).
   Ayarlanamıyorsa kökteki `.htaccess` otomatik yönlendirir.
3. `data/` ve `public/uploads/` klasörlerine **yazma izni** verin (0755 genelde yeter; PHP kullanıcısı sahipse sorun olmaz).
4. Kurulum migrasyonu: cPanel Terminal'den `php phpapp/migrate_v2.php` çalıştırın
   (Terminal yoksa: tarayıcıdan bir kez `/kur-XXXX.php` — paketleyici rastgele adla üretir, iş bitince SİLİN).
5. `.env.example` dosyasını `.env` olarak kopyalayıp doldurun (AI, Telegram, SMTP, NetGSM):
   OPENAI_API_KEY=sk-...
   TELEGRAM_BOT_TOKEN=...
6. Girişler: Platform `/admin/login` (şifre `php phpapp/migrate_v2.php` çıktısında rastgele üretilir — hemen değiştirin),
   Firma `/panel/login`.
7. admin.<domain> alt alan adını da aynı belge köküne bağlarsanız platform girişi oradan açılır.

## Notlar
- PUBLIC_URL otomatik algılanır (domain neyse QR linkleri ona göre üretilir); istenirse `.env` içine `PUBLIC_URL=https://menuiste.com.tr` yazılabilir.
- Yedek: `data/menuiste.db` + `public/uploads/` klasörünü düzenli indirin (cPanel Backup da kapsar).
