# Menü İste

Restoranlar, kafeler ve oteller için açık kaynak, çok restoranlı **QR menü ve masadan sipariş platformu**. Saf PHP 8.3 + SQLite ile yazılmıştır; framework, Node veya ayrı veritabanı sunucusu gerektirmez. Paylaşımlı hostingte (cPanel) de çalışır.

*Open-source, multi-tenant QR menu and table-ordering platform for restaurants, written in plain PHP 8.3 + SQLite. Runs on any shared host.*

## Özellikler

- **QR menü:** kategori sekmeleri, arama, ürün detay penceresi, açık/koyu mod, 3 menü teması
- **Masadan sipariş:** masa bazlı QR, sepet ve not, canlı sipariş takibi, garson ve hesap çağırma
- **5 dil:** Türkçe, İngilizce, Almanca, Rusça, Arapça (RTL dahil)
- **Mutfak ve bar ekranı:** canlı sipariş panosu, sesli bildirim, istasyon filtresi
- **Adisyon ve geçmiş:** açık hesaplar, sipariş geçmişi, istatistikler
- **Besin ve alerjen bilgisi:** kalori, makro, içindekiler ve alerjen alanları (Türkiye'deki menü düzenlemesine uygun)
- **Yapay zekâ (isteğe bağlı, OpenAI):** fotoğraftan menü aktarma, besin değeri tahmini, sohbetle menü yönetimi
- **Google yorum yönlendirme:** memnun müşteri Google'a, memnun olmayan geri bildirime
- **Baskıya hazır masa kartları:** 4 özelleştirilebilir şablon
- **Platform paneli:** restoran açma/kapama, abonelik, başvurular, bildirimler (Telegram, SMS, e-posta)

## Kurulum

```bash
git clone <repo-adresi> menuiste && cd menuiste
cd phpapp && composer install --no-dev && cd ..
cp .env.example .env          # isteğe bağlı: OpenAI, SMTP, NetGSM, Telegram
php phpapp/migrate_v2.php     # veritabanını oluşturur, rastgele şifreleri yazdırır
php -S 0.0.0.0:4580 -t public php-router.php
```

- Menü: `http://localhost:4580/r/menuiste`
- Restoran paneli: `/panel/login` (kullanıcı `menuiste`, şifre kurulum çıktısında)
- Platform paneli: `/admin/login` (şifre kurulum çıktısında)

cPanel kurulumu için [KURULUM.md](KURULUM.md) dosyasına bakın.

## Gereksinimler

PHP 8.1+ (önerilen 8.3) ve `pdo_sqlite`, `gd`, `mbstring`, `curl` eklentileri.

## Katkı

Hata bildirimi, öneri ve pull request'ler memnuniyetle karşılanır. Büyük değişiklikler için önce bir issue açmanız önerilir.

## Lisans

[MIT](LICENSE)
