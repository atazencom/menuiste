<?php
/* Pazarlama sitesi — sayfa kaydı, i18n zinciri ve SEO layout. TR kök, EN /en/ önekiyle. */

// İçerik güncelleme tarihi (sitemap lastmod). İçerik değiştikçe güncelle.
const SITE_UPDATED = '2026-07-07';

// Chrome (nav/footer/CTA) metinleri
const SITE_UI = [
    'tr' => [
        'nav_features' => 'Özellikler', 'nav_pricing' => 'Fiyatlar', 'nav_solutions' => 'Çözümler',
        'nav_blog' => 'Blog', 'nav_about' => 'Hakkımızda', 'nav_contact' => 'İletişim',
        'nav_login' => 'Firma Girişi', 'nav_demo' => 'Demoyu İncele', 'nav_start' => 'Hemen Başvur',
        'foot_product' => 'Ürün', 'foot_company' => 'Kurumsal', 'foot_legal' => 'Yasal',
        'foot_tagline' => 'Restoran ve kafeler için QR menü ve sipariş yönetim platformu.',
        'lang_label' => 'EN', 'lang_href' => '/en', 'skip' => 'İçeriğe geç',
        'cta_title' => 'İşletmenizi bugün dijital menüye taşıyın',
        'cta_sub' => 'Demoyu inceleyin; beğenirseniz aynı gün yayına alalım.',
    ],
    'en' => [
        'nav_features' => 'Features', 'nav_pricing' => 'Pricing', 'nav_solutions' => 'Solutions',
        'nav_blog' => 'Blog', 'nav_about' => 'About', 'nav_contact' => 'Contact',
        'nav_login' => 'Business Login', 'nav_demo' => 'View Demo', 'nav_start' => 'Get Started',
        'foot_product' => 'Product', 'foot_company' => 'Company', 'foot_legal' => 'Legal',
        'foot_tagline' => 'QR menu & order management platform for restaurants and cafés.',
        'lang_label' => 'TR', 'lang_href' => '/', 'skip' => 'Skip to content',
        'cta_title' => 'Bring your restaurant or café to a digital menu today',
        'cta_sub' => 'Explore the demo; if you like it, we can launch you the same day.',
    ],
];

/*
 * Sayfa kaydı. Anahtar = TR yol (kök göreli). Her sayfa:
 *  view: phpapp/views/site/{view}.php (bilingual, $lang'a göre dallanır)
 *  en:   EN yolu (/en önekli)
 *  type: SEO şeması (WebPage|Product|Article|FAQ)
 *  tr/en => [title, desc]
 *  nav:  üst menüde grup (features|pricing|solutions|blog|about|contact|null)
 *  prio, freq: sitemap
 */
function site_pages(): array {
    return [
        '/' => [
            'view' => 'home', 'en_url' => '/en', 'type' => 'WebPage', 'prio' => '1.0', 'freq' => 'weekly',
            'tr' => ['QR Menü ve Sipariş Sistemi | menüiste', 'Restoran ve kafeler için QR menü, masadan sipariş, yapay zekâ ile menü kurulumu, 5 dilde menü ve yönetmeliğe uygun kalori & alerjen bilgisi. Kurulum gerekmez.'],
            'en' => ['QR Menu & Ordering System for Restaurants & Cafés | menüiste', 'QR menu, table-side ordering, AI menu setup, 5-language menus and regulation-ready calorie & allergen info for restaurants and cafés. No setup required.'],
            'faq' => [
                'tr' => [
                    ['QR menü nedir?', 'QR menü, müşterilerinizin masadaki karekodu telefonuyla okutarak ulaştığı dijital menüdür. Uygulama indirmeye gerek yoktur; menü doğrudan telefonun tarayıcısında açılır ve her an güncellenebilir.'],
                    ['QR menü nasıl yapılır?', 'menüiste ile dakikalar sürer: kaydolun, ürünlerinizi ekleyin (kağıt menünüzün fotoğrafını yapay zekâ otomatik okur) ve masalarınız için baskıya hazır QR kartlarını indirin. Teknik bilgi gerekmez.'],
                    ['QR menü ücretsiz mi, fiyatı ne kadar?', 'menüiste Standart 699 ₺/ay, Profesyonel 999 ₺/ay\'dır. Kurulum ücreti ve komisyon yoktur, dilediğiniz zaman iptal edebilirsiniz. Ayrıca paneli 20 dakikalık canlı demo ile ücretsiz deneyebilirsiniz.'],
                    ['Müşterinin uygulama indirmesi gerekir mi?', 'Hayır. Müşteri, telefonunun kamerasıyla masadaki QR kodu okutur; menü anında tarayıcıda açılır. iOS ve Android dahil tüm telefonlarda çalışır.'],
                    ['Masadan sipariş alabilir miyim?', 'Evet. Müşteriler menüden sipariş verir; sipariş, masa numarasıyla birlikte canlı sipariş panonuza sesli bildirimle düşer. Komisyon alınmaz, mutfak/bar ayrımı ve adisyon desteklenir.'],
                    ['QR menü kalori ve alerjen zorunluluğuna uygun mu?', 'Evet. Ürünlerinize kalori, besin değeri ve alerjen bilgisi ekleyebilir, bunu QR menü üzerinden 5 dilde gösterebilirsiniz. Yapay zekâ bu bilgileri hızlıca doldurmanıza yardımcı olur.'],
                ],
                'en' => [
                    ['What is a QR menu?', 'A QR menu is a digital menu your guests reach by scanning a QR code at the table with their phone. No app download is needed; the menu opens directly in the browser and can be updated anytime.'],
                    ['How do I create a QR menu?', 'With menüiste it takes minutes: sign up, add your items (AI reads a photo of your paper menu automatically) and download print-ready QR cards for your tables. No technical skills required.'],
                    ['Is a QR menu free? How much does it cost?', 'menüiste is ₺699/mo (Standard) and ₺999/mo (Professional). There is no setup fee and no commission, and you can cancel anytime. You can also try the panel free with a 20-minute live demo.'],
                    ['Does the guest need to install an app?', 'No. Guests scan the table QR code with their phone camera and the menu opens instantly in the browser. It works on every phone, including iOS and Android.'],
                    ['Can I take orders from the table?', 'Yes. Guests order from the menu and the order drops into your live board with the table number and a sound alert. No commission, with kitchen/bar routing and open tabs.'],
                    ['Is the QR menu compliant with calorie and allergen rules?', 'Yes. You can add calorie, nutrition and allergen info to your items and show it on the QR menu in 5 languages. AI helps you fill this in quickly.'],
                ],
            ],
        ],
        '/ozellikler' => [
            'view' => 'features', 'en_url' => '/en/features', 'type' => 'WebPage', 'nav' => 'features', 'prio' => '0.9', 'freq' => 'monthly',
            'tr' => ['Özellikler — QR Menü, Sipariş, Yapay Zekâ | menüiste', 'menüiste\'nin tüm özellikleri: masaya özel QR ile sipariş, canlı sipariş panosu, yapay zekâ ile menü kurulumu, 5 dilde menü, kalori & alerjen, masa kartları ve daha fazlası.'],
            'en' => ['Features — QR Menu, Ordering, AI | menüiste', 'All menüiste features: table-side QR ordering, live order board, AI menu setup, 5-language menus, calorie & allergen info, table cards and more.'],
        ],
        '/ozellikler/qr-menu' => [
            'view' => 'f-qr-menu', 'en_url' => '/en/features/qr-menu', 'type' => 'WebPage', 'prio' => '0.8', 'freq' => 'monthly',
            'tr' => ['QR Menü — Karekod Dijital Menü | menüiste', 'Masaya özel karekod ile dijital menü. Müşteri okutur, menünüzü kendi dilinde görür. Uygulama indirmeden, her telefonda çalışır. Anında güncellenir.'],
            'en' => ['QR Menu — Contactless Digital Menu | menüiste', 'A digital menu via table-specific QR codes. Guests scan and view your menu in their own language. Works on any phone, no app. Updates instantly.'],
        ],
        '/ozellikler/masadan-siparis' => [
            'view' => 'f-ordering', 'en_url' => '/en/features/table-ordering', 'type' => 'WebPage', 'prio' => '0.8', 'freq' => 'monthly',
            'tr' => ['Masadan Sipariş & Canlı Pano | menüiste', 'Müşteri masadan sipariş verir, sipariş masa bilgisiyle canlı panonuza sesli bildirimle düşer. Garson ve hesap çağırma, mutfak/bar ayrımı, adisyon.'],
            'en' => ['Table Ordering & Live Board | menüiste', 'Guests order from the table; orders drop into your live board with the table number and a sound alert. Waiter & bill calls, kitchen/bar routing, open tabs.'],
        ],
        '/ozellikler/yapay-zeka-menu' => [
            'view' => 'f-ai', 'en_url' => '/en/features/ai-menu', 'type' => 'WebPage', 'prio' => '0.8', 'freq' => 'monthly',
            'tr' => ['Yapay Zekâ ile Menü Kurulumu | menüiste', 'Kağıt menünüzün fotoğrafını yükleyin; yapay zekâ kategorileri, ürünleri ve fiyatları çıkarsın. Kalori, besin değeri ve alerjenleri de yapay zekâ önerir.'],
            'en' => ['AI-Powered Menu Setup | menüiste', 'Upload a photo of your paper menu; AI extracts categories, items and prices. AI also suggests calories, nutrition and allergens for each dish.'],
        ],
        '/ozellikler/coklu-dil' => [
            'view' => 'f-lang', 'en_url' => '/en/features/multilingual', 'type' => 'WebPage', 'prio' => '0.7', 'freq' => 'monthly',
            'tr' => ['5 Dilde Menü — Çok Dilli QR Menü | menüiste', 'Menünüz Türkçe, İngilizce, Almanca, Rusça ve Arapça. Turist QR okutunca menü telefonunun dilinde açılır. Çevirileri panelden yönetin.'],
            'en' => ['Menu in 5 Languages — Multilingual QR Menu | menüiste', 'Your menu in Turkish, English, German, Russian and Arabic. Guests get the menu in their phone\'s language on scan. Manage translations from the panel.'],
        ],
        '/ozellikler/kalori-alerjen' => [
            'view' => 'f-nutrition', 'en_url' => '/en/features/calorie-allergen', 'type' => 'WebPage', 'prio' => '0.8', 'freq' => 'monthly',
            'tr' => ['Kalori & Alerjen Bilgisi — Yönetmeliğe Uygun Menü | menüiste', '1 Temmuz 2026 gıda yönetmeliğine uygun: menüde kalori, besin değeri ve alerjen bilgisi. QR üzerinden gösterim geçerli sayılır. Yapay zekâ ile hızlı doldurun.'],
            'en' => ['Calorie & Allergen Info — Compliant Menu | menüiste', 'Compliant with Türkiye\'s 1 July 2026 food regulation: calorie, nutrition and allergen info on the menu. QR display is accepted. Fill it fast with AI.'],
        ],
        '/ozellikler/masa-kartlari' => [
            'view' => 'f-cards', 'en_url' => '/en/features/table-cards', 'type' => 'WebPage', 'prio' => '0.7', 'freq' => 'monthly',
            'tr' => ['Baskıya Hazır Masa QR Kartları | menüiste', 'Her masaya özel, tam düzenlenebilir QR kartı. Şablon, renk, yazı tipi ve metinleri seçin; tek tıkla baskıya hazır PDF alın. Google yorum kalkanı dahil.'],
            'en' => ['Print-Ready Table QR Cards | menüiste', 'Fully editable, table-specific QR cards. Choose template, colors, fonts and text; get a print-ready PDF in one click. Includes Google review shield.'],
        ],
        '/qr-menu-nasil-yapilir' => [
            'view' => 'g-nasil-yapilir', 'en_url' => '/en/how-to-make-a-qr-menu', 'type' => 'WebPage', 'prio' => '0.9', 'freq' => 'monthly',
            'tr' => ['QR Menü Nasıl Yapılır? Adım Adım Rehber (2026) | menüiste', 'QR menü nasıl yapılır? Kaydolun, menünüzü ekleyin (yapay zekâ fotoğraftan okur), QR kartlarını yazdırın. Ücretsiz deneyin — kurulum, cihaz ve komisyon yok. 5 adımda anlattık.'],
            'en' => ['How to Make a QR Menu? Step-by-Step Guide (2026) | menüiste', 'How to make a QR menu? Sign up, add your menu (AI reads it from a photo), print QR cards. Try free — no setup, hardware or commission. Explained in 5 steps.'],
            'faq' => [
                'tr' => [
                    ['QR menü yapmak ne kadar sürer?', 'menüiste ile menünüzü yayına almak genelde 15–30 dakikadır. Kağıt menünüzün fotoğrafını yükleyip yapay zekânın kategori, ürün ve fiyatları çıkarmasıyla süre birkaç dakikaya iner.'],
                    ['QR menü yapmak için teknik bilgi gerekir mi?', 'Hayır. Panel adım adım yönlendirir; kod ya da tasarım bilgisi gerekmez. QR kartlarını hazır şablonlardan seçip tek tıkla baskıya hazır alırsınız.'],
                    ['QR kodları nasıl bastırırım?', 'Her masa için otomatik üretilen QR kartını panelden indirir, herhangi bir yazıcıda ya da matbaada 10×15 cm bastırırsınız. Şablon, renk ve yazıları kendiniz düzenleyebilirsiniz.'],
                    ['Menüyü sonradan güncelleyebilir miyim?', 'Evet. Fiyat, ürün ve fotoğrafları istediğiniz zaman panelden değiştirirsiniz; QR kodu değişmediği için kartları yeniden basmanıza gerek kalmaz.'],
                ],
                'en' => [
                    ['How long does it take to make a QR menu?', 'With menüiste, going live usually takes 15–30 minutes. Uploading a photo of your paper menu and letting AI extract categories, items and prices cuts it to a few minutes.'],
                    ['Do I need technical skills to make a QR menu?', 'No. The panel guides you step by step; no coding or design skills are needed. Pick a ready template for the QR cards and get a print-ready file in one click.'],
                    ['How do I print the QR codes?', 'Download the auto-generated QR card for each table from the panel and print it at 10×15 cm on any printer or print shop. You can edit template, colors and text yourself.'],
                    ['Can I update the menu later?', 'Yes. Change prices, items and photos anytime from the panel; since the QR code stays the same, you never need to reprint the cards.'],
                ],
            ],
            'howto' => [
                'tr' => [
                    ['Ücretsiz hesap açın', 'menuiste.com.tr üzerinden başvurun; işletme bilgilerinizle panelinizi dakikalar içinde açın. Paneli 20 dakikalık canlı demoyla ücretsiz deneyebilirsiniz.'],
                    ['Menünüzü ekleyin', 'Kategori ve ürünleri elle ekleyin ya da kağıt menünüzün fotoğrafını yükleyip yapay zekânın ürün ve fiyatları otomatik çıkarmasını sağlayın.'],
                    ['Dil, fotoğraf ve kalori-alerjen bilgisi', 'Menünüzü 5 dile kadar çevirin, ürün fotoğrafları ekleyin ve yönetmeliğe uygun kalori/alerjen bilgilerini yapay zekâ yardımıyla doldurun.'],
                    ['QR kartlarını tasarlayıp yazdırın', 'Her masa için hazır şablonlardan birini seçin; renk, yazı ve yerleşimi düzenleyip 10×15 cm baskıya hazır kartı indirin ve bastırın.'],
                    ['Masalara koyun, siparişleri yönetin', 'Kartları masalara yerleştirin. Müşteriler QR ile menüyü açar; isterse masadan sipariş verir, sipariş masa numarasıyla canlı panonuza düşer.'],
                ],
                'en' => [
                    ['Create a free account', 'Apply at menuiste.com.tr and open your panel in minutes with your business details. You can try the panel free with a 20-minute live demo.'],
                    ['Add your menu', 'Add categories and items manually, or upload a photo of your paper menu and let AI extract the items and prices automatically.'],
                    ['Languages, photos and calorie-allergen info', 'Translate your menu into up to 5 languages, add item photos, and fill regulation-ready calorie/allergen info with AI help.'],
                    ['Design and print QR cards', 'Pick a ready template for each table, edit colors, text and layout, then download and print the 10×15 cm print-ready card.'],
                    ['Place on tables, manage orders', 'Put the cards on tables. Guests open the menu via QR and can order from the table; orders drop into your live board with the table number.'],
                ],
            ],
        ],
        '/ucretsiz-qr-menu' => [
            'view' => 'g-ucretsiz', 'en_url' => '/en/free-qr-menu', 'type' => 'WebPage', 'prio' => '0.8', 'freq' => 'monthly',
            'tr' => ['Ücretsiz QR Menü: Gerçekten Bedava mı? (2026 Rehber) | menüiste', 'Ücretsiz QR menü arıyorsanız bilmeniz gerekenler: ücretsiz jeneratörler ile tam sistemin farkı, gizli maliyetler ve menüiste ile 20 dakikalık ücretsiz canlı demo. Komisyon yok.'],
            'en' => ['Free QR Menu: Is It Really Free? (2026 Guide) | menüiste', 'Looking for a free QR menu? What to know: free generators vs a full system, hidden costs, and menüiste\'s 20-minute free live demo. No commission.'],
            'faq' => [
                'tr' => [
                    ['Gerçekten ücretsiz QR menü var mı?', 'Ücretsiz QR kod üreticileriyle menünüzün PDF\'ine bir kod oluşturabilirsiniz; ancak bunlar güncellenmez, çok dil, sipariş, kalori-alerjen ve masa yönetimi sunmaz. Tam bir QR menü sistemi işletmeye değer katan bu özellikleri içerir.'],
                    ['menüiste\'yi ücretsiz deneyebilir miyim?', 'Evet. Gerçek paneli 20 dakikalık canlı demoyla ücretsiz denersiniz; kredi kartı ya da kurulum gerekmez. Beğenirseniz aynı gün yayına alırız.'],
                    ['Ücretsiz jeneratör mü, tam sistem mi?', 'Sadece statik bir menü göstermek istiyorsanız ücretsiz jeneratör yeterli olabilir. Güncellenebilir menü, masadan sipariş, çok dil ve yönetmelik uyumu istiyorsanız tam sistem uzun vadede zaman ve para kazandırır.'],
                    ['Komisyon veya gizli ücret var mı?', 'menüiste\'de sipariş komisyonu ve kurulum ücreti yoktur. Aylık sabit ücret ödersiniz: Standart 699 ₺, Profesyonel 999 ₺; dilediğiniz zaman iptal.'],
                ],
                'en' => [
                    ['Is there really a free QR menu?', 'Free QR code generators can turn your menu PDF into a code, but these do not update and offer no multi-language, ordering, calorie-allergen or table management. A full QR menu system includes the features that actually add value.'],
                    ['Can I try menüiste for free?', 'Yes. Try the real panel free with a 20-minute live demo; no credit card or setup needed. If you like it, we launch you the same day.'],
                    ['Free generator or full system?', 'If you only need to show a static menu, a free generator may be enough. If you want an updatable menu, table ordering, multi-language and compliance, a full system saves time and money long term.'],
                    ['Any commission or hidden fees?', 'menüiste has no order commission and no setup fee. You pay a flat monthly price: Standard ₺699, Professional ₺999; cancel anytime.'],
                ],
            ],
        ],
        '/fiyatlandirma' => [
            'view' => 'pricing', 'en_url' => '/en/pricing', 'type' => 'Product', 'nav' => 'pricing', 'prio' => '0.9', 'freq' => 'monthly',
            'tr' => ['Fiyatlandırma — Aylık QR Menü Paketleri | menüiste', 'menüiste fiyatları: Standart 699 ₺/ay, Profesyonel 999 ₺/ay. Komisyon yok, kurulum ücreti yok, dilediğiniz zaman iptal. Tüm özellikleri karşılaştırın.'],
            'en' => ['Pricing — Monthly QR Menu Plans | menüiste', 'menüiste pricing: Standard ₺699/mo, Professional ₺999/mo. No commission, no setup fee, cancel anytime. Compare all features.'],
        ],
        '/cozumler/restoran' => [
            'view' => 's-restaurant', 'en_url' => '/en/solutions/restaurants', 'type' => 'WebPage', 'nav' => 'solutions', 'prio' => '0.7', 'freq' => 'monthly',
            'tr' => ['Restoranlar için QR Menü ve Sipariş | menüiste', 'Restoranlar için dijital menü, masadan sipariş, mutfak/bar ayrımı, adisyon ve yönetmeliğe uygun kalori-alerjen. Servisi hızlandırın, hataları azaltın.'],
            'en' => ['QR Menu & Ordering for Restaurants | menüiste', 'Digital menu, table ordering, kitchen/bar routing, open tabs and compliant calorie-allergen info for restaurants. Speed up service, cut errors.'],
        ],
        '/cozumler/kafe' => [
            'view' => 's-cafe', 'en_url' => '/en/solutions/cafes', 'type' => 'WebPage', 'nav' => 'solutions', 'prio' => '0.7', 'freq' => 'monthly',
            'tr' => ['Kafeler için QR Menü Sistemi | menüiste', 'Kafeler için hızlı kurulan QR menü, fotoğraflı ürünler, kampanya bandı ve masadan sipariş. Yoğun saatlerde garson yükünü azaltın.'],
            'en' => ['QR Menu System for Cafés | menüiste', 'Fast-to-launch QR menu for cafés, photo-rich items, promo banner and table ordering. Reduce waiter load during rush hours.'],
        ],
        '/cozumler/bar' => [
            'view' => 's-bar', 'en_url' => '/en/solutions/bars', 'type' => 'WebPage', 'nav' => 'solutions', 'prio' => '0.7', 'freq' => 'monthly',
            'tr' => ['Barlar için QR Menü ve Sipariş | menüiste', 'Barlar için QR menü, bara özel sipariş yönlendirme, garson çağırma ve hızlı adisyon. Gürültülü ortamda el kaldırmadan sipariş.'],
            'en' => ['QR Menu & Ordering for Bars | menüiste', 'QR menu for bars, bar-station order routing, waiter calls and quick tabs. Order without raising a hand in a loud room.'],
        ],
        '/hakkimizda' => [
            'view' => 'about', 'en_url' => '/en/about', 'type' => 'WebPage', 'nav' => 'about', 'prio' => '0.5', 'freq' => 'yearly',
            'tr' => ['Hakkımızda | menüiste', 'menüiste; restoran, kafe ve barlar için QR menü ve sipariş yönetim platformudur. Misyonumuz dijital menü geçişini basit, hızlı ve şık kılmak.'],
            'en' => ['About | menüiste', 'menüiste is a QR menu and order management platform for restaurants, cafés and bars. Our mission: make going digital simple, fast and elegant.'],
        ],
        '/iletisim' => [
            'view' => 'contact', 'en_url' => '/en/contact', 'type' => 'WebPage', 'nav' => 'contact', 'prio' => '0.6', 'freq' => 'yearly',
            'tr' => ['İletişim & Başvuru | menüiste', 'Restoranınızı menüiste ile dijitalleştirin. Kayıt formunu doldurun, ekibimiz aynı gün sizinle iletişime geçsin. E-posta: info@menuiste.com.tr'],
            'en' => ['Contact & Sign Up | menüiste', 'Digitalize your restaurant with menüiste. Fill the form and our team will reach out the same day. Email: info@menuiste.com.tr'],
        ],
        '/demo' => [
            'view' => 'demo-page', 'en_url' => '/en/demo', 'type' => 'WebPage', 'prio' => '0.8', 'freq' => 'monthly',
            'tr' => ['Ücretsiz Demo — QR Menü Panelini 20 Dakika Deneyin | menüiste', 'menüiste\'yi ücretsiz deneyin: gerçek restoran panelini 20 dakika canlı kullanın veya menüyü müşteri gözünden inceleyin. Kurulum, kredi kartı ve komisyon yok.'],
            'en' => ['Free Demo — Try the QR Menu Panel for 20 Minutes | menüiste', 'Try menüiste free: use the real restaurant panel live for 20 minutes, or explore the menu from a guest\'s view. No setup, no credit card, no commission.'],
        ],
        '/kayit' => [
            'view' => 'register', 'en_url' => '/en/register', 'type' => 'WebPage', 'prio' => '0.7', 'freq' => 'monthly',
            'tr' => ['Restoran Kaydı / Başvuru — Menü İste ile dijital menüye geçin', 'menüiste başvuru formunu doldurun; ekibimiz sizi arasın, ödeme (IBAN) ve kurulum bilgilerini paylaşsın. Standart 699 ₺/ay, Profesyonel 999 ₺/ay.'],
            'en' => ['Restaurant Sign-Up — Go digital with menüiste', 'Fill in the menüiste sign-up form; our team will call you and share payment (IBAN) and setup details. Standard ₺699/mo, Professional ₺999/mo.'],
        ],
        // === SEO long-tail sayfaları (nav'da değil; sitemap + iç link ile keşfedilir) ===
        '/kafe-menu-ornekleri' => [
            'view' => 'm-kafe', 'en_url' => '/en/cafe-menu-examples', 'type' => 'WebPage', 'prio' => '0.8', 'freq' => 'monthly',
            'tr' => ['Kafe Menü Örnekleri ve Fikirleri (2026) | menüiste', 'Kafe menüsü nasıl hazırlanır? Kahveler, tatlılar ve atıştırmalıklar için kategori örnekleri, düzen fikirleri ve kağıt menüyü QR menüye taşımanın yolu. Ücretsiz demo.'],
            'en' => ['Café Menu Examples and Ideas (2026) | menüiste', 'How to build a café menu? Category examples for coffees, desserts and snacks, layout ideas and how to move it to a QR menu. Free demo.'],
            'faq' => [
                'tr' => [
                    ['Kafe menüsünde hangi kategoriler olmalı?', 'Tipik bir kafe menüsü sıcak kahveler, soğuk kahveler, çaylar, tatlılar, atıştırmalıklar ve mevsimlik özel lezzetler başlıklarına ayrılır. menüiste ile bu kategorileri sürükle-bırak sıralar, her ürüne fotoğraf ve fiyat eklersiniz.'],
                    ['Kafe menü örneğini QR menüye nasıl çeviririm?', 'Kağıt menünüzün fotoğrafını yükleyin; menüiste yapay zekâsı kategorileri, ürünleri ve fiyatları otomatik çıkarır. Dakikalar içinde masalarınız için baskıya hazır QR kartlarını indirebilirsiniz.'],
                    ['Fotoğraflı kafe menüsü siparişi artırır mı?', 'Evet. İştah açıcı ürün fotoğrafları özellikle tatlı ve imza kahvelerde siparişi belirgin biçimde artırır. menüiste her ürüne fotoğraf eklemenize ve mevsimlik kampanyaları menünün üstünde duyurmanıza olanak verir.'],
                    ['Kafe menüsünü kaç dilde gösterebilirim?', 'menüiste menünüzü Türkçe, İngilizce, Almanca, Rusça ve Arapça olmak üzere 5 dile kadar gösterir. Turist QR okuttuğunda menü telefonunun dilinde açılır.'],
                ],
                'en' => [
                    ['What categories should a café menu have?', 'A typical café menu splits into hot coffees, cold coffees, teas, desserts, snacks and seasonal specials. With menüiste you reorder these categories by drag-and-drop and add a photo and price to each item.'],
                    ['How do I turn a café menu example into a QR menu?', 'Upload a photo of your paper menu; menüiste AI extracts categories, items and prices automatically. In minutes you can download print-ready QR cards for your tables.'],
                    ['Does a photo-rich café menu increase orders?', 'Yes. Appetizing item photos noticeably lift orders, especially for desserts and signature coffees. menüiste lets you add a photo to every item and announce seasonal promos at the top of the menu.'],
                    ['In how many languages can I show the café menu?', 'menüiste shows your menu in up to 5 languages: Turkish, English, German, Russian and Arabic. When a guest scans, the menu opens in their phone\'s language.'],
                ],
            ],
        ],
        '/restoran-menu-ornekleri' => [
            'view' => 'm-restoran', 'en_url' => '/en/restaurant-menu-examples', 'type' => 'WebPage', 'prio' => '0.8', 'freq' => 'monthly',
            'tr' => ['Restoran Menü Örnekleri ve Menü Kartı Fikirleri | menüiste', 'Restoran menüsü örnekleri: başlangıçlar, ana yemekler, tatlılar ve içecekler için kategori düzeni ve menü kartı fikirleri. Kağıt menüyü dijital QR menüye taşıyın.'],
            'en' => ['Restaurant Menu Examples and Menu Card Ideas | menüiste', 'Restaurant menu examples: category layout for starters, mains, desserts and drinks, plus menu card ideas. Move your paper menu to a digital QR menu.'],
            'faq' => [
                'tr' => [
                    ['İyi bir restoran menüsü nasıl düzenlenir?', 'Genellikle başlangıçlar, çorbalar, ana yemekler, ızgaralar, tatlılar ve içecekler sırasıyla dizilir; imza ve kârlı ürünler üstte öne çıkarılır. menüiste ile kategorileri istediğiniz gibi sıralar, öne çıkanları etiketlersiniz.'],
                    ['Menü kartı yerine QR menü mü kullanmalıyım?', 'QR menü, kağıt menü kartının güncellenemeyen ve yıpranan yanını çözer. Fiyatı ya da ürünü değiştirdiğinizde kartları yeniden bastırmazsınız; menü tüm masalarda anında güncellenir.'],
                    ['Restoran menüsüne kalori ve alerjen bilgisi eklenir mi?', 'Evet ve 1 Temmuz 2026 gıda düzenlemesiyle bu bilgiler önem kazandı. menüiste her ürüne kalori, besin değeri ve alerjen ekler; QR menü üzerinden 5 dilde gösterir. Yapay zekâ doldurmayı hızlandırır.'],
                    ['Menü örneğimi dijitale taşımak ne kadar sürer?', 'menüiste ile 15–30 dakikada yayına geçersiniz. Kağıt menünüzün fotoğrafını yükleyip yapay zekânın ürün ve fiyatları çıkarmasıyla süre birkaç dakikaya iner.'],
                ],
                'en' => [
                    ['How do I organize a good restaurant menu?', 'Usually starters, soups, mains, grills, desserts and drinks in order, with signature and high-margin items highlighted at the top. menüiste lets you reorder categories freely and tag featured items.'],
                    ['Should I use a QR menu instead of a menu card?', 'A QR menu solves the un-updatable, wear-and-tear problem of a paper menu card. When you change a price or item you never reprint cards; the menu updates instantly on every table.'],
                    ['Can I add calorie and allergen info to a restaurant menu?', 'Yes, and Türkiye\'s 1 July 2026 food rules make it important. menüiste adds calorie, nutrition and allergen data per item and shows it on the QR menu in 5 languages. AI speeds up filling it in.'],
                    ['How long does it take to move my menu example to digital?', 'With menüiste you go live in 15–30 minutes. Uploading a photo of your paper menu and letting AI extract items and prices cuts it to a few minutes.'],
                ],
            ],
        ],
        '/bar-kokteyl-menusu' => [
            'view' => 'm-bar', 'en_url' => '/en/bar-cocktail-menu', 'type' => 'WebPage', 'prio' => '0.7', 'freq' => 'monthly',
            'tr' => ['Bar Menüsü ve Kokteyl Menüsü Örnekleri | menüiste', 'Bar menüsü ve kokteyl menüsü nasıl hazırlanır? İmza kokteyller, biralar, şaraplar ve alkolsüz içecekler için kategori örnekleri ve QR menü ile masadan sipariş.'],
            'en' => ['Bar Menu and Cocktail Menu Examples | menüiste', 'How to build a bar and cocktail menu? Category examples for signature cocktails, beers, wines and non-alcoholic drinks, plus QR menu table ordering.'],
            'faq' => [
                'tr' => [
                    ['Kokteyl menüsünde neler yer almalı?', 'İyi bir kokteyl menüsü imza kokteyller, klasikler, mocktailler (alkolsüz), biralar, şaraplar ve yüksek alkollüler gibi bölümlere ayrılır. İçindekiler ve tada dair kısa notlar seçimi kolaylaştırır. menüiste bu bölümleri ve açıklamaları destekler.'],
                    ['Gürültülü barda sipariş nasıl kolaylaşır?', 'menüiste ile müşteri QR okutur, kokteylini menüden seçer ve masasından sipariş verir; sipariş bara özel yönlendirme ve masa numarasıyla canlı panoya düşer. El kaldırmadan hızlı servis sağlanır.'],
                    ['Kokteyl fotoğrafları menüye eklenebilir mi?', 'Evet. Görsel olarak çekici kokteyllerin fotoğrafı satışı artırır. menüiste her içeceğe fotoğraf, fiyat ve kısa açıklama eklemenize olanak verir.'],
                    ['İmza kokteylleri menünün üstünde duyurabilir miyim?', 'Evet. Kampanya/duyuru bandıyla günün kokteylini veya mutlu saatleri menünün en üstünde duyurur, tek tıkla değiştirirsiniz.'],
                ],
                'en' => [
                    ['What should a cocktail menu include?', 'A good cocktail menu splits into signature cocktails, classics, mocktails, beers, wines and spirits. Short notes on ingredients and taste make choosing easier. menüiste supports these sections and descriptions.'],
                    ['How does ordering get easier in a loud bar?', 'With menüiste a guest scans the QR, picks a cocktail from the menu and orders from the table; the order drops into the live board with bar routing and the table number. Fast service without raising a hand.'],
                    ['Can I add cocktail photos to the menu?', 'Yes. Photos of visually striking cocktails boost sales. menüiste lets you add a photo, price and short description to every drink.'],
                    ['Can I feature signature cocktails at the top of the menu?', 'Yes. With the promo/announcement banner you can highlight the cocktail of the day or happy hour at the top of the menu and change it in one tap.'],
                ],
            ],
        ],
        '/kahvalti-menusu' => [
            'view' => 'm-kahvalti', 'en_url' => '/en/breakfast-menu', 'type' => 'WebPage', 'prio' => '0.7', 'freq' => 'monthly',
            'tr' => ['Kahvaltı Menüsü ve Serpme Kahvaltı Örnekleri | menüiste', 'Kahvaltı menüsü nasıl hazırlanır? Serpme kahvaltı, tekli tabaklar, omletler ve içecekler için kategori fikirleri ve QR menü ile hızlı, fotoğraflı sunum.'],
            'en' => ['Breakfast Menu and Turkish Spread Examples | menüiste', 'How to build a breakfast menu? Category ideas for spreads, single plates, omelets and drinks, plus fast, photo-rich presentation with a QR menu.'],
            'faq' => [
                'tr' => [
                    ['Kahvaltı menüsünde hangi başlıklar olur?', 'Genellikle serpme kahvaltı, kahvaltı tabakları, omlet ve menemen, sıcak-soğuk içecekler ve tatlılar başlıklarına ayrılır. menüiste bu kategorileri fotoğraflarla ve fiyatlarla düzenlemenizi sağlar.'],
                    ['Serpme kahvaltı QR menüde nasıl gösterilir?', 'Serpme kahvaltıyı kişi başı fiyatıyla tek ürün olarak ekleyebilir, içeriğini açıklamada listeleyebilirsiniz. İsterseniz ekstra tabaklar ve içecekler için ayrı kategoriler açarsınız.'],
                    ['Kahvaltı yoğunluğunda garson yükü azalır mı?', 'Evet. Müşteriler QR okutup masadan sipariş verdiğinde garsonlar sürekli masa dolaşmak yerine servise odaklanır; sipariş masa numarasıyla canlı panoya düşer.'],
                    ['Kahvaltı menüsüne alerjen bilgisi ekleyebilir miyim?', 'Evet. Gluten, süt, yumurta ve kabuklu yemiş gibi alerjenleri her ürüne ekleyip QR menüde 5 dilde gösterebilirsiniz; yapay zekâ doldurmaya yardımcı olur.'],
                ],
                'en' => [
                    ['What sections does a breakfast menu have?', 'Usually a shared spread, breakfast plates, omelets and menemen, hot-cold drinks and desserts. menüiste lets you organize these categories with photos and prices.'],
                    ['How is a Turkish spread shown on a QR menu?', 'You can add the spread as a single item with a per-person price and list its contents in the description. You can also open separate categories for extra plates and drinks.'],
                    ['Does waiter load drop during the breakfast rush?', 'Yes. When guests scan and order from the table, staff focus on service instead of constant rounds; orders reach the live board with the table number.'],
                    ['Can I add allergen info to the breakfast menu?', 'Yes. Add allergens like gluten, milk, egg and nuts to each item and show them on the QR menu in 5 languages; AI helps fill it in.'],
                ],
            ],
        ],
        '/fast-food-menu' => [
            'view' => 'm-fastfood', 'en_url' => '/en/fast-food-menu', 'type' => 'WebPage', 'prio' => '0.7', 'freq' => 'monthly',
            'tr' => ['Fast Food Menü ve Burger Menüsü Örnekleri | menüiste', 'Fast food menü nasıl hazırlanır? Burgerler, menü setleri, yan ürünler ve içecekler için kategori fikirleri ve QR menü ile hızlı masadan sipariş.'],
            'en' => ['Fast Food Menu and Burger Menu Examples | menüiste', 'How to build a fast food menu? Category ideas for burgers, combo meals, sides and drinks, plus fast table ordering with a QR menu.'],
            'faq' => [
                'tr' => [
                    ['Fast food menüsü nasıl kategorilere ayrılır?', 'Tipik olarak burgerler, menü setleri (combo), tavuk ürünleri, yan ürünler (patates vb.), tatlılar ve içecekler diye ayrılır. menüiste ile setleri ve ekstraları net biçimde düzenlersiniz.'],
                    ['Burger menüsünde fotoğraf şart mı?', 'Şart değil ama çok etkili. İştah açıcı burger fotoğrafları ve set görselleri sipariş oranını belirgin artırır. menüiste her ürüne yüksek çözünürlüklü fotoğraf eklemenize olanak verir.'],
                    ['Fast foodda hızlı sipariş nasıl sağlanır?', 'Müşteri QR okutur, menüden seçer ve masadan ya da self-servis noktasından sipariş verir. Sipariş masa numarasıyla mutfak/hazırlık panosuna sesli bildirimle düşer; kuyruk azalır.'],
                    ['Menü setlerini ve ekstraları ekleyebilir miyim?', 'Evet. Menü setlerini tek ürün olarak fiyatlandırıp içeriğini açıklamada belirtebilir, ekstra soslar ve büyük boy gibi seçenekleri ayrı kalemler olarak sunabilirsiniz.'],
                ],
                'en' => [
                    ['How is a fast food menu categorized?', 'Typically burgers, combo meals, chicken items, sides (fries etc.), desserts and drinks. menüiste lets you organize combos and extras clearly.'],
                    ['Are photos a must on a burger menu?', 'Not a must, but very effective. Appetizing burger and combo photos noticeably raise order rates. menüiste lets you add high-resolution photos to every item.'],
                    ['How do you keep ordering fast in fast food?', 'Guests scan the QR, pick from the menu and order from the table or a self-service point. Orders drop into the kitchen/prep board with a sound alert and the table number, cutting the queue.'],
                    ['Can I add combo meals and extras?', 'Yes. Price combos as a single item and list contents in the description, and offer options like extra sauces and large size as separate line items.'],
                ],
            ],
        ],
        '/qr-kod-menu-olusturma' => [
            'view' => 'g-qr-olusturma', 'en_url' => '/en/create-qr-code-menu', 'type' => 'WebPage', 'prio' => '0.8', 'freq' => 'monthly',
            'tr' => ['QR Kod Menü Oluşturma: Ücretsiz Adım Adım (2026) | menüiste', 'QR kod menü oluşturma rehberi: menünüzü ekleyin, yapay zekâ fotoğraftan okusun, QR kodu üretip masalara koyun. Ücretsiz demo, kurulum ve komisyon yok.'],
            'en' => ['Create a QR Code Menu: Free Step-by-Step (2026) | menüiste', 'Guide to create a QR code menu: add your menu, let AI read it from a photo, generate the QR code and place it on tables. Free demo, no setup, no commission.'],
            'faq' => [
                'tr' => [
                    ['QR kod menü oluşturmak ücretsiz mi?', 'Basit bir QR kod üreticisiyle statik PDF menünüze bir kod oluşturmak ücretsizdir; ancak menü güncellenmez, sipariş ve çok dil sunmaz. menüiste ile tam sistemi 20 dakikalık canlı demoyla ücretsiz deneyebilirsiniz.'],
                    ['QR kod menüyü nasıl oluştururum?', 'Kaydolun, ürünlerinizi ekleyin (kağıt menünün fotoğrafını yapay zekâ okur), her masa için otomatik üretilen QR kartını indirin ve bastırın. Teknik bilgi gerekmez.'],
                    ['Oluşturduğum QR kodu sonradan değişir mi?', 'Hayır. QR kod sabit kalır; menü içeriğini, fiyatları ve fotoğrafları güncellediğinizde kodu yeniden basmanıza gerek yoktur. Değişiklikler tüm masalarda anında yansır.'],
                    ['QR kodu hangi boyutta bastırmalıyım?', 'Masa kartları için 10×15 cm baskı idealdir; müşteri telefon kamerasıyla rahatça okutur. menüiste kartları baskıya hazır PDF olarak verir.'],
                ],
                'en' => [
                    ['Is creating a QR code menu free?', 'Making a code for your static PDF menu with a simple generator is free, but that menu does not update and offers no ordering or multi-language. With menüiste you can try the full system free via a 20-minute live demo.'],
                    ['How do I create a QR code menu?', 'Sign up, add your items (AI reads a photo of the paper menu), download the auto-generated QR card for each table and print it. No technical skills needed.'],
                    ['Will the QR code change later?', 'No. The QR code stays fixed; when you update content, prices and photos you never reprint the code. Changes reflect instantly on every table.'],
                    ['What size should I print the QR code?', 'For table cards a 10×15 cm print is ideal; guests scan comfortably with a phone camera. menüiste provides the cards as a print-ready PDF.'],
                ],
            ],
            'howto' => [
                'tr' => [
                    ['Ücretsiz hesap açın', 'menuiste.com.tr üzerinden başvurun ve panelinizi dakikalar içinde açın. Paneli 20 dakikalık canlı demoyla ücretsiz deneyebilirsiniz — kredi kartı gerekmez.'],
                    ['Menünüzü ekleyin', 'Kategori ve ürünleri elle girin ya da kağıt menünüzün fotoğrafını yükleyip yapay zekânın ürün ve fiyatları otomatik çıkarmasını sağlayın.'],
                    ['QR kodunu üretin', 'menüiste her masa için sabit bir QR kod otomatik üretir. İçeriği güncelledikçe kod değişmez, kartları yeniden basmanız gerekmez.'],
                    ['QR kartını tasarlayın', 'Hazır şablonlardan birini seçin; renk, yazı tipi ve metinleri düzenleyip 10×15 cm baskıya hazır kartı indirin.'],
                    ['Masalara koyun', 'Kartları masalara yerleştirin. Müşteriler kodu okutur, menüyü kendi dilinde görür ve isterse masadan sipariş verir.'],
                ],
                'en' => [
                    ['Create a free account', 'Apply at menuiste.com.tr and open your panel in minutes. Try the panel free with a 20-minute live demo — no credit card needed.'],
                    ['Add your menu', 'Enter categories and items manually, or upload a photo of your paper menu and let AI extract items and prices automatically.'],
                    ['Generate the QR code', 'menüiste auto-generates a fixed QR code per table. As you update content the code stays the same, so you never reprint the cards.'],
                    ['Design the QR card', 'Pick a ready template, edit colors, fonts and text, then download the 10×15 cm print-ready card.'],
                    ['Place on tables', 'Put the cards on tables. Guests scan the code, see the menu in their own language and can order from the table.'],
                ],
            ],
        ],
        '/dijital-menu-nedir' => [
            'view' => 'g-dijital-menu', 'en_url' => '/en/what-is-a-digital-menu', 'type' => 'WebPage', 'prio' => '0.8', 'freq' => 'monthly',
            'tr' => ['Dijital Menü Nedir, Nasıl Oluşturulur? (2026) | menüiste', 'Dijital menü nedir ve nasıl oluşturulur? Kağıt menüye göre avantajları, QR menüyle ilişkisi ve menüiste ile dakikalar içinde kurulum. Ücretsiz demo.'],
            'en' => ['What Is a Digital Menu and How to Create One? (2026) | menüiste', 'What is a digital menu and how do you create one? Its advantages over paper, its link to QR menus and setup in minutes with menüiste. Free demo.'],
            'faq' => [
                'tr' => [
                    ['Dijital menü nedir?', 'Dijital menü, işletmenizin ürünlerini telefon, tablet ya da ekran üzerinden gösteren elektronik menüdür. En yaygın biçimi, müşterinin masadaki karekodu okutarak eriştiği QR menüdür; uygulama indirmeye gerek yoktur.'],
                    ['Dijital menü kağıt menüden neden daha iyi?', 'Dijital menü anında güncellenir, baskı maliyeti yoktur, yıpranmaz; fotoğraf, çok dil, kalori-alerjen bilgisi ve masadan sipariş gibi kağıtta imkânsız özellikleri sunar.'],
                    ['Dijital menü nasıl oluşturulur?', 'menüiste ile kaydolun, ürünleri ekleyin (kağıt menünün fotoğrafını yapay zekâ okur) ve masalar için QR kartlarını indirin. Kurulum, cihaz ya da teknik bilgi gerekmez; 15–30 dakikada yayına geçersiniz.'],
                    ['Dijital menü ile QR menü aynı şey mi?', 'QR menü, dijital menünün en yaygın türüdür: menüye masadaki karekod ile erişilir. menüiste hem QR menü hem çok dil, sipariş ve kalori-alerjen içeren tam bir dijital menü sistemidir.'],
                ],
                'en' => [
                    ['What is a digital menu?', 'A digital menu is an electronic menu that shows your items on a phone, tablet or screen. Its most common form is the QR menu, which guests reach by scanning a code at the table — no app download needed.'],
                    ['Why is a digital menu better than paper?', 'A digital menu updates instantly, has no print cost and never wears out; it offers photos, multi-language, calorie-allergen info and table ordering — impossible on paper.'],
                    ['How do you create a digital menu?', 'With menüiste, sign up, add items (AI reads a photo of the paper menu) and download QR cards for tables. No setup, hardware or technical skills; you go live in 15–30 minutes.'],
                    ['Are a digital menu and a QR menu the same?', 'A QR menu is the most common type of digital menu: it is accessed via a code at the table. menüiste is a full digital menu system with QR menu, multi-language, ordering and calorie-allergen info.'],
                ],
            ],
        ],
        '/temassiz-menu' => [
            'view' => 'g-temassiz', 'en_url' => '/en/contactless-menu', 'type' => 'WebPage', 'prio' => '0.7', 'freq' => 'monthly',
            'tr' => ['Temassız Menü: Dokunmadan Dijital Menü | menüiste', 'Temassız menü nedir, nasıl kurulur? Müşteri kendi telefonuyla masadaki QR kodu okutur, menüyü dokunmadan görür ve sipariş verir. Hijyenik, hızlı, güncel.'],
            'en' => ['Contactless Menu: A Touch-Free Digital Menu | menüiste', 'What is a contactless menu and how to set one up? Guests scan the table QR with their own phone, view the menu touch-free and order. Hygienic, fast, current.'],
            'faq' => [
                'tr' => [
                    ['Temassız menü nedir?', 'Temassız menü, müşterinin ortak bir kağıt ya da ekrana dokunmadan, kendi telefonuyla masadaki QR kodu okutarak eriştiği dijital menüdür. Hem hijyeniktir hem de her müşteri kendi telefonunda menüyü rahatça inceler.'],
                    ['Temassız menü hijyen açısından neden önemli?', 'Ortak kullanılan kağıt menü elden ele dolaşır; temassız menüde herkes kendi telefonuna bakar. Bu, özellikle yoğun mekânlarda daha temiz ve güven verici bir deneyim sunar.'],
                    ['Müşterinin uygulama indirmesi gerekir mi?', 'Hayır. Müşteri telefonunun kamerasıyla QR kodu okutur; menü anında tarayıcıda açılır. iOS ve Android dahil tüm telefonlarda çalışır.'],
                    ['Temassız menüden sipariş verilebilir mi?', 'Evet. menüiste ile müşteri menüden seçip masadan sipariş verir; sipariş masa numarasıyla canlı panonuza düşer. Böylece menü ve sipariş tamamen temassız yürür.'],
                ],
                'en' => [
                    ['What is a contactless menu?', 'A contactless menu is a digital menu guests reach by scanning a table QR with their own phone — without touching a shared paper or screen. It is hygienic, and everyone browses comfortably on their own device.'],
                    ['Why does a contactless menu matter for hygiene?', 'A shared paper menu passes from hand to hand; with a contactless menu everyone looks at their own phone. This offers a cleaner, more reassuring experience, especially in busy venues.'],
                    ['Does the guest need to install an app?', 'No. Guests scan the QR code with their phone camera and the menu opens instantly in the browser. It works on every phone, including iOS and Android.'],
                    ['Can guests order from a contactless menu?', 'Yes. With menüiste guests pick from the menu and order from the table; the order drops into your live board with the table number. Menu and ordering stay fully contactless.'],
                ],
            ],
        ],
        '/karekod-menu' => [
            'view' => 'g-karekod', 'en_url' => '/en/qr-code-menu', 'type' => 'WebPage', 'prio' => '0.7', 'freq' => 'monthly',
            'tr' => ['Karekod Menü: Karekodlu Dijital Menü Rehberi | menüiste', 'Karekod menü nedir, nasıl yapılır? Masadaki karekodu okutan müşteri menüyü kendi dilinde görür, sipariş verir. Uygulama gerekmez, dakikalar içinde kurulur.'],
            'en' => ['QR Code Menu: A Guide to Code-Based Digital Menus | menüiste', 'What is a QR code menu and how to make one? Guests scan the code at the table, see the menu in their language and order. No app, set up in minutes.'],
            'faq' => [
                'tr' => [
                    ['Karekod menü nedir?', 'Karekod menü, "QR menü" ile aynı şeydir: müşteriler masadaki karekodu telefonuyla okutarak dijital menüye ulaşır. Karekod, QR kodun Türkçe karşılığıdır. Menü tarayıcıda açılır, uygulama gerekmez.'],
                    ['Karekod menü nasıl yapılır?', 'menüiste ile kaydolun, menünüzü ekleyin (kağıt menünün fotoğrafını yapay zekâ okur) ve her masa için karekod kartını indirip bastırın. Teknik bilgi gerekmez, 15–30 dakika yeterlidir.'],
                    ['Karekod menü ile QR menü farklı mı?', 'Hayır, ikisi aynıdır. "Karekod" Türkçe, "QR kod" İngilizce terimdir; her ikisi de aynı iki boyutlu kodu ve aynı dijital menü deneyimini ifade eder.'],
                    ['Karekod menüde kalori ve alerjen gösterilebilir mi?', 'Evet. Her ürüne kalori, besin değeri ve alerjen bilgisi ekleyip karekod menü üzerinden 5 dilde gösterebilirsiniz; yapay zekâ bu bilgileri hızlı doldurur.'],
                ],
                'en' => [
                    ['What is a QR code menu?', 'A QR code menu (in Turkish "karekod menü") is a digital menu guests reach by scanning the code at the table with their phone. The menu opens in the browser; no app is needed.'],
                    ['How do you make a QR code menu?', 'With menüiste, sign up, add your menu (AI reads a photo of the paper menu) and download and print the code card for each table. No technical skills; 15–30 minutes is enough.'],
                    ['Is a QR code menu different from a QR menu?', 'No, they are the same. "Karekod" is the Turkish term and "QR code" the English one; both refer to the same two-dimensional code and the same digital menu experience.'],
                    ['Can I show calories and allergens on a QR code menu?', 'Yes. Add calorie, nutrition and allergen info to each item and show it on the QR code menu in 5 languages; AI fills this in quickly.'],
                ],
            ],
        ],
        '/restoran-menu-tasarimi' => [
            'view' => 'g-tasarim', 'en_url' => '/en/restaurant-menu-design', 'type' => 'WebPage', 'prio' => '0.8', 'freq' => 'monthly',
            'tr' => ['Restoran Menü Tasarımı: Fikirler ve İpuçları (2026) | menüiste', 'Restoran menü tasarımı ipuçları: kategori sıralaması, fiyat psikolojisi, fotoğraf ve tipografi. Menünüzü şık, güncellenebilir bir QR menüye taşıyın.'],
            'en' => ['Restaurant Menu Design: Ideas and Tips (2026) | menüiste', 'Restaurant menu design tips: category order, price psychology, photography and typography. Move your menu to an elegant, updatable QR menu.'],
            'faq' => [
                'tr' => [
                    ['İyi bir restoran menü tasarımının kuralları neler?', 'Net kategoriler, okunur tipografi, kârlı ürünleri öne çıkarma, iştah açıcı fotoğraflar ve sade fiyat gösterimi temel kurallardır. menüiste hazır, mobil uyumlu ve şık menü temalarıyla bu ilkeleri otomatik uygular.'],
                    ['Menü tasarımında fiyatlar nasıl gösterilmeli?', 'Para birimi simgesini sadeleştirmek ve fiyatları hizalamamak, dikkatin yemeğe kalmasını sağlar. menüiste temaları fiyatları dengeli biçimde yerleştirir; kampanya ve indirimleri ayrı gösterebilirsiniz.'],
                    ['Menü tasarımını sık değiştirebilir miyim?', 'Evet. Dijital menüde tasarım temasını, sıralamayı, fotoğrafları ve fiyatları istediğiniz zaman değiştirirsiniz; kağıt menüde olduğu gibi yeniden baskı ya da tasarım maliyeti yoktur.'],
                    ['Fotoğraflar menü tasarımını nasıl etkiler?', 'Kaliteli fotoğraflar seçim yapmayı kolaylaştırır ve siparişi artırır. menüiste her ürüne yüksek çözünürlüklü fotoğraf eklemenize olanak verir; ürün görselini yapay zekâ ile de üretebilirsiniz.'],
                ],
                'en' => [
                    ['What are the rules of good restaurant menu design?', 'Clear categories, readable typography, highlighting high-margin items, appetizing photos and clean price display are the basics. menüiste applies these automatically with ready, mobile-friendly, elegant menu themes.'],
                    ['How should prices be shown in menu design?', 'Simplifying the currency symbol and not aligning prices in a column keeps attention on the food. menüiste themes place prices in a balanced way; you can show promos and discounts separately.'],
                    ['Can I change the menu design often?', 'Yes. On a digital menu you change the theme, order, photos and prices anytime; unlike paper there is no reprint or redesign cost.'],
                    ['How do photos affect menu design?', 'Quality photos make choosing easier and lift orders. menüiste lets you add a high-resolution photo to every item; you can even generate item images with AI.'],
                ],
            ],
        ],
        // === SEO long-tail — 2. parti ===
        '/pastane-tatli-menusu' => [
            'view' => 'm-pastane', 'en_url' => '/en/patisserie-dessert-menu', 'type' => 'WebPage', 'prio' => '0.8', 'freq' => 'monthly',
            'tr' => ['Pastane ve Tatlı Menüsü Örnekleri (2026) | menüiste', 'Pastane menüsü nasıl hazırlanır? Pastalar, sütlü tatlılar, kurabiyeler ve içecekler için kategori fikirleri ve tatlı menüsünü fotoğraflı QR menüye taşıma. Ücretsiz demo.'],
            'en' => ['Patisserie and Dessert Menu Examples (2026) | menüiste', 'How to build a patisserie menu? Category ideas for cakes, milk desserts, cookies and drinks, plus moving a dessert menu to a photo-rich QR menu. Free demo.'],
            'faq' => [
                'tr' => [
                    ['Pastane menüsünde hangi kategoriler olmalı?', 'Tipik bir pastane menüsü pastalar, dilim tatlılar, sütlü tatlılar, kurabiye ve kuru pastalar, şekerlemeler ve sıcak-soğuk içecekler başlıklarına ayrılır. menüiste ile bu kategorileri sürükle-bırak sıralar, her ürüne fotoğraf ve fiyat eklersiniz.'],
                    ['Tatlı menüsünde fotoğraf neden önemli?', 'Tatlı, seçimin en duygusal olduğu kategoridir; iştah açıcı bir dilim pasta ya da San Sebastian fotoğrafı siparişi belirgin artırır. menüiste her ürüne yüksek çözünürlüklü fotoğraf eklemenize olanak verir, görseli yapay zekâ ile de üretebilirsiniz.'],
                    ['Pastane menüsüne alerjen bilgisi ekleyebilir miyim?', 'Evet. Gluten, süt, yumurta ve kabuklu yemiş gibi alerjenleri her ürüne ekleyip QR menüde 5 dilde gösterebilirsiniz; yapay zekâ bu bilgileri hızlı doldurmaya yardımcı olur.'],
                    ['Vitrindeki tatlı menüsünü QR menüye nasıl taşırım?', 'Kağıt ya da vitrin menünüzün fotoğrafını yükleyin; menüiste yapay zekâsı ürünleri ve fiyatları otomatik çıkarır. Dakikalar içinde masalarınız için baskıya hazır QR kartlarını indirebilirsiniz.'],
                ],
                'en' => [
                    ['What categories should a patisserie menu have?', 'A typical patisserie menu splits into cakes, sliced desserts, milk desserts, cookies and pastries, confectionery and hot-cold drinks. With menüiste you reorder these by drag-and-drop and add a photo and price to each item.'],
                    ['Why do photos matter on a dessert menu?', 'Dessert is the most emotional choice; an appetizing photo of a cake slice or San Sebastián noticeably lifts orders. menüiste lets you add a high-resolution photo to every item, or generate the image with AI.'],
                    ['Can I add allergen info to the patisserie menu?', 'Yes. Add allergens like gluten, milk, egg and nuts to each item and show them on the QR menu in 5 languages; AI helps fill this in quickly.'],
                    ['How do I move my display-case dessert menu to a QR menu?', 'Upload a photo of your paper or display menu; menüiste AI extracts items and prices automatically. In minutes you can download print-ready QR cards for your tables.'],
                ],
            ],
        ],
        '/pizza-menusu' => [
            'view' => 'm-pizza', 'en_url' => '/en/pizza-menu', 'type' => 'WebPage', 'prio' => '0.7', 'freq' => 'monthly',
            'tr' => ['Pizza Menüsü Örnekleri ve Pizzacı Menü Fikirleri | menüiste', 'Pizza menüsü nasıl hazırlanır? Klasik pizzalar, özel pizzalar, boy ve ekstra malzeme seçenekleri, başlangıçlar ve içecekler için kategori fikirleri ve QR menü ile masadan sipariş.'],
            'en' => ['Pizza Menu Examples and Pizzeria Menu Ideas | menüiste', 'How to build a pizza menu? Category ideas for classic and specialty pizzas, sizes and extra toppings, starters and drinks, plus QR menu table ordering.'],
            'faq' => [
                'tr' => [
                    ['Pizza menüsü nasıl kategorilere ayrılır?', 'Genellikle klasik pizzalar, özel/imza pizzalar, başlangıçlar, salatalar, tatlılar ve içecekler diye ayrılır. Boy ve ekstra malzemeler ayrı seçenek olarak sunulur. menüiste ile boyları ve ekstraları net biçimde düzenlersiniz.'],
                    ['Pizza boylarını ve ekstra malzemeleri nasıl gösteririm?', 'Her pizzayı tek ürün olarak ekleyip küçük/orta/büyük boy ve ekstra malzemeleri açıklamada ya da ayrı kalemler olarak sunabilirsiniz. Müşteri seçtikçe fiyat net görünür.'],
                    ['Pizza menüsünde fotoğraf şart mı?', 'Şart değil ama çok etkili. İştah açıcı pizza fotoğrafları özellikle imza pizzalarda siparişi belirgin artırır. menüiste her ürüne yüksek çözünürlüklü fotoğraf eklemenize olanak verir.'],
                    ['Pizzacıda masadan sipariş nasıl işler?', 'Müşteri QR okutur, pizzasını menüden seçer ve masadan sipariş verir; sipariş masa numarasıyla mutfak panosuna sesli bildirimle düşer. Servis hızlanır, hata azalır.'],
                ],
                'en' => [
                    ['How is a pizza menu categorized?', 'Usually classic pizzas, specialty/signature pizzas, starters, salads, desserts and drinks. Sizes and extra toppings are offered as separate options. menüiste lets you organize sizes and extras clearly.'],
                    ['How do I show pizza sizes and extra toppings?', 'Add each pizza as a single item and offer small/medium/large sizes and extra toppings in the description or as separate line items. The price stays clear as the guest picks.'],
                    ['Are photos a must on a pizza menu?', 'Not a must, but very effective. Appetizing pizza photos noticeably raise orders, especially for signature pizzas. menüiste lets you add a high-resolution photo to every item.'],
                    ['How does table ordering work in a pizzeria?', 'Guests scan the QR, pick their pizza and order from the table; the order drops into the kitchen board with a sound alert and the table number. Service speeds up and errors drop.'],
                ],
            ],
        ],
        '/kebapci-lokanta-menusu' => [
            'view' => 'm-kebapci', 'en_url' => '/en/kebab-restaurant-menu', 'type' => 'WebPage', 'prio' => '0.7', 'freq' => 'monthly',
            'tr' => ['Kebapçı ve Lokanta Menüsü Örnekleri | menüiste', 'Kebapçı ve lokanta menüsü nasıl hazırlanır? Kebaplar, ızgaralar, sulu yemekler, mezeler ve içecekler için kategori fikirleri ve QR menü ile hızlı masadan sipariş.'],
            'en' => ['Kebab & Turkish Restaurant Menu Examples | menüiste', 'How to build a kebab and Turkish restaurant menu? Category ideas for kebabs, grills, home-style dishes, mezes and drinks, plus fast QR menu table ordering.'],
            'faq' => [
                'tr' => [
                    ['Kebapçı menüsünde hangi başlıklar olmalı?', 'Genellikle kebaplar, ızgaralar, dürüm ve porsiyonlar, sulu yemekler (lokanta usulü), çorbalar, mezeler ve salatalar, tatlılar ve içecekler diye ayrılır. menüiste bu kategorileri fotoğraf ve fiyatlarla düzenlemenizi sağlar.'],
                    ['Günlük değişen sulu yemekleri menüde nasıl gösteririm?', 'Sulu yemekleri ayrı bir kategori olarak açıp günlük olarak açıp kapatabilir ya da fiyatını panelden anında güncelleyebilirsiniz. Değişiklik tüm masalarda hemen görünür, yeniden baskı gerekmez.'],
                    ['Lokanta menüsüne kalori ve alerjen eklenir mi?', 'Evet ve 1 Temmuz 2026 gıda düzenlemesiyle önem kazandı. Her ürüne kalori, besin değeri ve alerjen ekleyip QR menü üzerinden 5 dilde gösterebilirsiniz; yapay zekâ doldurmayı hızlandırır.'],
                    ['Yoğun lokantada garson yükü azalır mı?', 'Evet. Müşteriler QR okutup masadan sipariş verdiğinde garsonlar servise odaklanır; sipariş masa numarasıyla mutfak panosuna sesli bildirimle düşer, hata azalır.'],
                ],
                'en' => [
                    ['What sections should a kebab restaurant menu have?', 'Usually kebabs, grills, wraps and portions, home-style stews, soups, mezes and salads, desserts and drinks. menüiste lets you organize these categories with photos and prices.'],
                    ['How do I show daily-changing stews on the menu?', 'Open stews as a separate category and turn items on or off daily, or update prices instantly from the panel. Changes show on every table at once, with no reprinting.'],
                    ['Can I add calorie and allergen info to a Turkish restaurant menu?', 'Yes, and it matters under Türkiye\'s 1 July 2026 food rules. Add calorie, nutrition and allergen data per item and show it on the QR menu in 5 languages; AI speeds up filling it in.'],
                    ['Does waiter load drop in a busy restaurant?', 'Yes. When guests scan and order from the table, staff focus on service; orders reach the kitchen board with a sound alert and the table number, cutting errors.'],
                ],
            ],
        ],
        '/otel-restoran-menu' => [
            'view' => 'm-otel', 'en_url' => '/en/hotel-restaurant-menu', 'type' => 'WebPage', 'prio' => '0.7', 'freq' => 'monthly',
            'tr' => ['Otel Restoran Menüsü ve Oda Servisi Örnekleri | menüiste', 'Otel menüsü nasıl hazırlanır? Restoran, bar, havuz başı ve oda servisi menüleri için kategori fikirleri ve turistlere 5 dilde QR menü ile odadan sipariş.'],
            'en' => ['Hotel Restaurant Menu and Room Service Examples | menüiste', 'How to build a hotel menu? Category ideas for restaurant, bar, poolside and room service menus, plus a 5-language QR menu with in-room ordering for guests.'],
            'faq' => [
                'tr' => [
                    ['Otel menüsü diğer restoran menülerinden nasıl farklı?', 'Otelde genellikle birden çok noktaya (restoran, lobi bar, havuz başı, oda servisi) ayrı menüler gerekir ve konukların büyük kısmı yabancıdır. menüiste ile her noktaya ayrı QR menü kurar, hepsini 5 dilde sunarsınız.'],
                    ['Oda servisi siparişi QR menü ile alınabilir mi?', 'Evet. Odaya ya da masaya özel QR ile konuk menüden seçip sipariş verir; sipariş oda/masa numarasıyla canlı panonuza sesli bildirimle düşer. Telefon trafiği ve yanlış anlaşılma azalır.'],
                    ['Turist konuklar menüyü kendi dilinde görür mü?', 'Evet. Menüiste menünüzü Türkçe, İngilizce, Almanca, Rusça ve Arapça olmak üzere 5 dilde sunar; konuk QR okuttuğunda menü telefonunun dilinde açılır.'],
                    ['Havuz başı ve bar için ayrı menü kurabilir miyim?', 'Evet. Her satış noktası için ayrı kategori düzeni ve QR kart oluşturur, siparişleri ilgili mutfak/bar noktasına yönlendirirsiniz.'],
                ],
                'en' => [
                    ['How is a hotel menu different from other restaurant menus?', 'A hotel usually needs separate menus for several points (restaurant, lobby bar, poolside, room service) and most guests are foreign. With menüiste you set up a separate QR menu per point and offer them all in 5 languages.'],
                    ['Can room service orders be taken via a QR menu?', 'Yes. With a room- or table-specific QR, guests pick from the menu and order; the order drops into your live board with a sound alert and the room/table number. Phone traffic and misunderstandings drop.'],
                    ['Do foreign guests see the menu in their own language?', 'Yes. menüiste offers your menu in 5 languages — Turkish, English, German, Russian and Arabic — and it opens in the guest\'s phone language on scan.'],
                    ['Can I set up separate menus for poolside and bar?', 'Yes. Create a separate category layout and QR card for each point of sale and route orders to the relevant kitchen/bar station.'],
                ],
            ],
        ],
        '/restoran-menu-fikirleri' => [
            'view' => 'g-menu-fikirleri', 'en_url' => '/en/restaurant-menu-ideas', 'type' => 'WebPage', 'prio' => '0.7', 'freq' => 'monthly',
            'tr' => ['Restoran Menü Fikirleri ve Menü Çeşitleri (2026) | menüiste', 'İlham veren restoran menü fikirleri: kategori düzeni, imza ürünler, mevsimlik menüler ve menü çeşitleri. Fikirlerinizi dakikalar içinde QR menüye dönüştürün. Ücretsiz demo.'],
            'en' => ['Restaurant Menu Ideas and Menu Types (2026) | menüiste', 'Inspiring restaurant menu ideas: category layout, signature items, seasonal menus and menu types. Turn your ideas into a QR menu in minutes. Free demo.'],
            'faq' => [
                'tr' => [
                    ['Menümü nasıl daha çekici hale getirebilirim?', 'Kârlı ve imza ürünleri üste taşıyın, iştah açıcı fotoğraflar ekleyin, kategorileri sadeleştirin ve mevsimlik özel bir bölüm açın. menüiste bu fikirleri tek panelden uygulamanızı ve istediğiniz zaman değiştirmenizi sağlar.'],
                    ['Menü çeşitleri nelerdir?', 'Sabit (à la carte) menü, günün menüsü, mevsimlik menü, set/fix menü ve içecek/kokteyl menüsü yaygın çeşitlerdir. menüiste ile bunları ayrı kategoriler ya da ayrı QR menüler olarak kurabilirsiniz.'],
                    ['Mevsimlik menüyü nasıl yönetirim?', 'Mevsimlik ürünleri ayrı bir kategori olarak açıp dönemi geçince tek tıkla kapatabilirsiniz; menü tüm masalarda anında güncellenir, yeniden baskı gerekmez.'],
                    ['İyi bir menü fikri satışı gerçekten artırır mı?', 'Evet. Doğru sıralama, iştah açıcı görseller ve öne çıkarılan imza ürünler sepet ortalamasını yükseltir. menüiste bu fikirleri denemenizi ve sonuçları görüp hızla değiştirmenizi kolaylaştırır.'],
                ],
                'en' => [
                    ['How can I make my menu more appealing?', 'Move high-margin and signature items to the top, add appetizing photos, simplify categories and open a seasonal special section. menüiste lets you apply these ideas from one panel and change them anytime.'],
                    ['What are the types of menus?', 'À la carte, menu of the day, seasonal menu, set/fixed menu and drink/cocktail menu are common types. With menüiste you can set these up as separate categories or separate QR menus.'],
                    ['How do I manage a seasonal menu?', 'Open seasonal items as a separate category and turn it off in one tap when the season ends; the menu updates instantly on every table with no reprinting.'],
                    ['Does a good menu idea really boost sales?', 'Yes. The right order, appetizing visuals and highlighted signature items raise average check. menüiste makes it easy to try these ideas, see results and change them fast.'],
                ],
            ],
        ],
        '/menu-fiyat-listesi-olusturma' => [
            'view' => 'g-fiyat-listesi', 'en_url' => '/en/create-a-price-list-menu', 'type' => 'WebPage', 'prio' => '0.8', 'freq' => 'monthly',
            'tr' => ['Menü Fiyat Listesi Oluşturma: Adım Adım (2026) | menüiste', 'Menü fiyat listesi nasıl yapılır? Ürünleri ve fiyatları ekleyin, yapay zekâ fotoğraftan okusun, fiyatları tek tıkla güncelleyin. Ücretsiz demo, komisyon ve kurulum yok.'],
            'en' => ['Create a Price List Menu: Step by Step (2026) | menüiste', 'How to make a price list menu? Add items and prices, let AI read them from a photo, update prices in one tap. Free demo, no commission, no setup.'],
            'faq' => [
                'tr' => [
                    ['Menü fiyat listesi nasıl oluşturulur?', 'menüiste ile kaydolun, ürünleri ve fiyatları ekleyin ya da kağıt fiyat listenizin fotoğrafını yükleyip yapay zekânın ürün ve fiyatları otomatik çıkarmasını sağlayın. Dakikalar içinde dijital fiyat listeniz hazır olur.'],
                    ['Fiyatları sonradan güncellemek kolay mı?', 'Evet. Bir ürünün fiyatını panelden değiştirdiğinizde menü tüm masalarda anında güncellenir; yeni fiyat listesi bastırmanıza gerek kalmaz. Zamlar ve indirimler saniyeler içinde yansır.'],
                    ['Zamlı fiyat listesini yeniden bastırmam gerekir mi?', 'Hayır. Dijital fiyat listesinde baskı maliyeti yoktur; fiyatı bir kez düzenlersiniz, QR menü üzerinden herkes güncel fiyatı görür. Kağıt fiyat listesinin en büyük derdini çözer.'],
                    ['Fiyat listesini kaç dilde gösterebilirim?', 'menüiste fiyat listenizi 5 dile kadar (Türkçe, İngilizce, Almanca, Rusça, Arapça) gösterir; para birimi ve fiyatlar tüm dillerde tutarlı kalır.'],
                ],
                'en' => [
                    ['How do I create a price list menu?', 'With menüiste, sign up and add items and prices, or upload a photo of your paper price list and let AI extract items and prices automatically. Your digital price list is ready in minutes.'],
                    ['Is it easy to update prices later?', 'Yes. When you change an item\'s price in the panel the menu updates instantly on every table; you never reprint a price list. Increases and discounts reflect in seconds.'],
                    ['Do I have to reprint a price list after a price change?', 'No. A digital price list has no print cost; edit a price once and everyone sees the current price via the QR menu. It solves the biggest pain of a paper price list.'],
                    ['In how many languages can I show the price list?', 'menüiste shows your price list in up to 5 languages (Turkish, English, German, Russian, Arabic); the currency and prices stay consistent across all of them.'],
                ],
            ],
            'howto' => [
                'tr' => [
                    ['Ücretsiz hesap açın', 'menuiste.com.tr üzerinden başvurun ve panelinizi dakikalar içinde açın. Paneli 20 dakikalık canlı demoyla ücretsiz deneyebilirsiniz — kredi kartı gerekmez.'],
                    ['Ürünleri ve fiyatları ekleyin', 'Ürünlerinizi kategorilere ayırıp fiyatlarını girin ya da kağıt fiyat listenizin fotoğrafını yükleyip yapay zekânın ürün ve fiyatları otomatik çıkarmasını sağlayın.'],
                    ['Para birimi ve dilleri ayarlayın', 'Para birimini seçin ve fiyat listenizi 5 dile kadar çevirin; fiyatlar tüm dillerde tutarlı görünür.'],
                    ['QR kart olarak yayına alın', 'Her masa için baskıya hazır QR kartını indirin; müşteriler okutup güncel fiyat listenizi kendi dilinde görür.'],
                    ['Fiyatları güncel tutun', 'Zam ya da indirim olduğunda fiyatı panelden bir kez düzenleyin; menü tüm masalarda anında güncellenir, yeniden baskı yok.'],
                ],
                'en' => [
                    ['Create a free account', 'Apply at menuiste.com.tr and open your panel in minutes. Try the panel free with a 20-minute live demo — no credit card needed.'],
                    ['Add items and prices', 'Sort items into categories and enter prices, or upload a photo of your paper price list and let AI extract items and prices automatically.'],
                    ['Set currency and languages', 'Choose the currency and translate your price list into up to 5 languages; prices stay consistent across all of them.'],
                    ['Publish as a QR card', 'Download the print-ready QR card for each table; guests scan and see your current price list in their own language.'],
                    ['Keep prices current', 'On an increase or discount, edit the price once in the panel; the menu updates instantly on every table with no reprinting.'],
                ],
            ],
        ],
        '/menu-sablonu' => [
            'view' => 'g-menu-sablonu', 'en_url' => '/en/menu-template', 'type' => 'WebPage', 'prio' => '0.7', 'freq' => 'monthly',
            'tr' => ['Menü Şablonu: Hazır ve Ücretsiz Menü Şablonları | menüiste', 'Ücretsiz menü şablonu mu arıyorsunuz? Hazır menü şablonlarının artı ve eksileri, statik şablon ile canlı QR menü farkı ve menüiste ile dakikalar içinde şık menü. Ücretsiz demo.'],
            'en' => ['Menu Template: Ready-Made and Free Menu Templates | menüiste', 'Looking for a free menu template? Pros and cons of ready templates, static template vs a live QR menu, and an elegant menu in minutes with menüiste. Free demo.'],
            'faq' => [
                'tr' => [
                    ['Ücretsiz menü şablonu indirmek mantıklı mı?', 'Basit bir kağıt menü için ücretsiz Word/PDF şablonu indirebilirsiniz; ancak bu şablon güncellenmez, çok dil, fotoğraf, kalori-alerjen ve masadan sipariş sunmaz. menüiste hazır ve mobil uyumlu şablonlarla bunların tümünü tek yerde verir.'],
                    ['menüiste hangi menü şablonlarını sunuyor?', 'menüiste, farklı işletme türlerine uygun hazır ve şık menü temaları sunar; her tema mobil uyumludur ve fotoğraf, kategori sıralaması ile fiyat gösterimini otomatik düzenler.'],
                    ['Statik şablon mu, canlı QR menü mü?', 'Statik şablonu her fiyat değişiminde yeniden düzenleyip bastırmanız gerekir. Canlı QR menüde bir kez düzenlersiniz, tüm masalar güncel menüyü görür; uzun vadede zaman ve baskı maliyetinden tasarruf edersiniz.'],
                    ['Şablonu kendi markama göre değiştirebilir miyim?', 'Evet. Renk, yazı tipi ve düzeni markanıza göre ayarlar, kampanya bandı ekler ve istediğiniz zaman değiştirebilirsiniz — yeniden baskı ya da tasarımcı gerekmez.'],
                ],
                'en' => [
                    ['Does it make sense to download a free menu template?', 'For a simple paper menu you can download a free Word/PDF template; but it does not update and offers no multi-language, photos, calorie-allergen or table ordering. menüiste gives all of that in one place with ready, mobile-friendly templates.'],
                    ['What menu templates does menüiste offer?', 'menüiste offers ready, elegant menu themes suited to different business types; each theme is mobile-friendly and automatically arranges photos, category order and price display.'],
                    ['Static template or live QR menu?', 'A static template must be re-edited and reprinted on every price change. With a live QR menu you edit once and every table sees the current menu — saving time and print costs long term.'],
                    ['Can I customize the template for my brand?', 'Yes. Adjust color, fonts and layout to your brand, add a promo banner and change it anytime — no reprinting or designer needed.'],
                ],
            ],
        ],
        '/online-menu-olusturma' => [
            'view' => 'g-online-menu', 'en_url' => '/en/create-online-menu', 'type' => 'WebPage', 'prio' => '0.8', 'freq' => 'monthly',
            'tr' => ['Online Menü Oluşturma: İnternetten Menü Yapma (2026) | menüiste', 'Online menü nasıl oluşturulur? İnternetten menü yapın, yapay zekâ fotoğraftan okusun, QR ile paylaşın. Ücretsiz demo, kurulum, cihaz ve komisyon yok. Adım adım rehber.'],
            'en' => ['Create an Online Menu: Make a Menu Online (2026) | menüiste', 'How to create an online menu? Make a menu online, let AI read it from a photo, share it via QR. Free demo, no setup, hardware or commission. Step-by-step guide.'],
            'faq' => [
                'tr' => [
                    ['Online menü nasıl oluşturulur?', 'menüiste ile internet üzerinden kaydolun, ürünlerinizi ekleyin (kağıt menünün fotoğrafını yapay zekâ okur) ve menünüzü QR kod ya da bağlantı olarak paylaşın. Herhangi bir program kurmanıza ya da cihaz almanıza gerek yoktur.'],
                    ['Online menüyü müşterilerle nasıl paylaşırım?', 'Menünüz bir web bağlantısına ve her masa için bir QR koda sahip olur. Bağlantıyı sosyal medyada, Google işletme profilinde ya da mesajla paylaşabilir, kartları masalara koyabilirsiniz.'],
                    ['Online menüyü güncellemek ücretsiz ve kolay mı?', 'Evet. Ürün, fiyat ve fotoğrafları panelden istediğiniz zaman değiştirirsiniz; değişiklik online menüde ve tüm masalarda anında görünür, ek ücret yoktur.'],
                    ['Online menü için teknik bilgi gerekir mi?', 'Hayır. Panel adım adım yönlendirir; kod, tasarım ya da web sitesi bilgisi gerekmez. Çoğu işletme menüsünü 15–30 dakikada internette yayına alır.'],
                ],
                'en' => [
                    ['How do I create an online menu?', 'With menüiste, sign up online, add your items (AI reads a photo of the paper menu) and share your menu as a QR code or link. You do not install any software or buy hardware.'],
                    ['How do I share the online menu with customers?', 'Your menu gets a web link and a QR code per table. Share the link on social media, your Google business profile or by message, and place the cards on tables.'],
                    ['Is updating the online menu free and easy?', 'Yes. Change items, prices and photos anytime in the panel; the change shows instantly on the online menu and every table, at no extra cost.'],
                    ['Do I need technical skills for an online menu?', 'No. The panel guides you step by step; no coding, design or website skills are needed. Most businesses publish their menu online in 15–30 minutes.'],
                ],
            ],
            'howto' => [
                'tr' => [
                    ['İnternetten kaydolun', 'menuiste.com.tr üzerinden başvurun ve panelinizi dakikalar içinde açın. Paneli 20 dakikalık canlı demoyla ücretsiz deneyebilirsiniz — kurulum gerekmez.'],
                    ['Menünüzü çevrimiçi ekleyin', 'Kategori ve ürünleri elle girin ya da kağıt menünüzün fotoğrafını yükleyip yapay zekânın ürün ve fiyatları otomatik çıkarmasını sağlayın.'],
                    ['Fotoğraf, dil ve bilgileri ekleyin', 'Ürün fotoğrafları ekleyin, menüyü 5 dile kadar çevirin ve yönetmeliğe uygun kalori/alerjen bilgilerini yapay zekâ yardımıyla doldurun.'],
                    ['QR ve bağlantı ile yayınlayın', 'Menünüz bir web bağlantısı ve masalar için QR kart olarak hazır olur; bağlantıyı paylaşın, kartları bastırın.'],
                    ['Güncel tutun', 'Ürün, fiyat ve fotoğrafları panelden istediğiniz zaman değiştirin; online menü ve tüm masalar anında güncellenir.'],
                ],
                'en' => [
                    ['Sign up online', 'Apply at menuiste.com.tr and open your panel in minutes. Try the panel free with a 20-minute live demo — no setup needed.'],
                    ['Add your menu online', 'Enter categories and items manually, or upload a photo of your paper menu and let AI extract items and prices automatically.'],
                    ['Add photos, languages and info', 'Add item photos, translate the menu into up to 5 languages and fill regulation-ready calorie/allergen info with AI help.'],
                    ['Publish via QR and link', 'Your menu is ready as a web link and QR cards for tables; share the link and print the cards.'],
                    ['Keep it current', 'Change items, prices and photos anytime in the panel; the online menu and every table update instantly.'],
                ],
            ],
        ],
        '/masadan-siparis-sistemi' => [
            'view' => 'g-masa-siparis', 'en_url' => '/en/table-ordering-system', 'type' => 'WebPage', 'prio' => '0.8', 'freq' => 'monthly',
            'tr' => ['Masadan Sipariş Sistemi: QR ile Garsonsuz Sipariş | menüiste', 'Masadan sipariş sistemi nasıl çalışır? Müşteri QR okutur, menüden seçer ve masasından sipariş verir; sipariş masa numarasıyla canlı panoya düşer. Komisyon yok, ücretsiz demo.'],
            'en' => ['Table Ordering System: QR Self-Ordering | menüiste', 'How does a table ordering system work? Guests scan a QR, pick from the menu and order from the table; orders drop into your live board with the table number. No commission, free demo.'],
            'faq' => [
                'tr' => [
                    ['Masadan sipariş sistemi nasıl çalışır?', 'Müşteri masadaki QR kodu telefonuyla okutur, menüden ürünlerini seçip masasından sipariş verir. Sipariş, masa numarasıyla birlikte canlı sipariş panonuza sesli bildirimle düşer. Uygulama indirmeye gerek yoktur.'],
                    ['Garsonsuz sipariş garson ihtiyacını tamamen kaldırır mı?', 'Hayır, garsonu ortadan kaldırmaz; onun yükünü azaltır. Personel sürekli sipariş almak yerine servise ve müşteri ilişkisine odaklanır; yoğun saatlerde bekleme ve sipariş hatası azalır.'],
                    ['Masadan sipariş sisteminde komisyon var mı?', 'menüiste\'de sipariş başına komisyon yoktur. Aylık sabit ücret ödersiniz (Standart 699 ₺, Profesyonel 999 ₺); ne kadar sipariş gelirse gelsin ek kesinti olmaz.'],
                    ['Mutfak ve bar siparişleri ayrılabilir mi?', 'Evet. Siparişler mutfak ve bar olarak ayrı yönlendirilir, garson ve hesap çağırma desteklenir, adisyon masa bazında tutulur. Sistem sesli bildirimle personeli anında uyarır.'],
                ],
                'en' => [
                    ['How does a table ordering system work?', 'A guest scans the table QR with their phone, picks items from the menu and orders from the table. The order drops into your live board with the table number and a sound alert. No app download is needed.'],
                    ['Does self-ordering remove the need for waiters?', 'No, it does not remove waiters; it reduces their load. Instead of constantly taking orders, staff focus on service and guest relations; waits and order errors drop during rush hours.'],
                    ['Is there a commission on the table ordering system?', 'menüiste has no per-order commission. You pay a flat monthly fee (Standard ₺699, Professional ₺999); no extra cut regardless of order volume.'],
                    ['Can kitchen and bar orders be separated?', 'Yes. Orders route separately to kitchen and bar, waiter and bill calls are supported, and tabs are kept per table. The system alerts staff instantly with a sound notification.'],
                ],
            ],
        ],
        '/qr-menu-avantajlari' => [
            'view' => 'g-qr-avantaj', 'en_url' => '/en/qr-menu-benefits', 'type' => 'WebPage', 'prio' => '0.8', 'freq' => 'monthly',
            'tr' => ['QR Menü Avantajları: Neden QR Menü? 8 Fayda | menüiste', 'QR menünün avantajları neler? Anında güncelleme, sıfır baskı maliyeti, çok dil, masadan sipariş, kalori-alerjen uyumu ve daha fazlası. Neden QR menü kullanmalısınız? Ücretsiz demo.'],
            'en' => ['QR Menu Benefits: Why Use a QR Menu? 8 Advantages | menüiste', 'What are the benefits of a QR menu? Instant updates, zero print cost, multi-language, table ordering, calorie-allergen compliance and more. Why use a QR menu? Free demo.'],
            'faq' => [
                'tr' => [
                    ['QR menünün en büyük avantajı nedir?', 'En büyük avantajı anında güncellenebilmesidir: fiyat, ürün ya da fotoğrafı bir kez düzenlersiniz, menü tüm masalarda güncellenir ve yeniden baskı maliyeti olmaz. Buna çok dil, masadan sipariş ve kalori-alerjen uyumu eklenir.'],
                    ['QR menü işletmeye para kazandırır mı?', 'Evet. Baskı maliyetini sıfırlar, fotoğraflı menü ve öne çıkarılan imza ürünlerle sepet ortalamasını yükseltir, masadan siparişle servis hatasını ve bekleme süresini azaltır. Komisyon olmadığı için kazanç sizde kalır.'],
                    ['QR menü müşteri deneyimini nasıl etkiler?', 'Müşteri menüyü kendi dilinde, fotoğraflarla ve güncel fiyatlarla görür; isterse masadan hızlıca sipariş verir. Temassız ve hijyeniktir, bekleme azalır, memnuniyet artar.'],
                    ['QR menünün dezavantajı var mı?', 'Bazı müşteriler kağıt menüye alışkındır; bu nedenle menüiste kağıt menüyü de destekler, QR ile birlikte kullanabilirsiniz. Kurulum, cihaz ya da teknik bilgi gerektirmediği için geçiş sorunsuzdur.'],
                ],
                'en' => [
                    ['What is the biggest benefit of a QR menu?', 'The biggest benefit is instant updates: edit a price, item or photo once and the menu updates on every table with no reprint cost. Add multi-language, table ordering and calorie-allergen compliance on top.'],
                    ['Does a QR menu make the business money?', 'Yes. It zeroes print costs, raises average check with a photo-rich menu and highlighted signature items, and cuts service errors and waits via table ordering. With no commission, the gains stay with you.'],
                    ['How does a QR menu affect the guest experience?', 'Guests see the menu in their own language with photos and current prices, and can order quickly from the table. It is contactless and hygienic, waits drop and satisfaction rises.'],
                    ['Does a QR menu have any downsides?', 'Some guests are used to paper menus; menüiste also supports a paper menu you can use alongside QR. Since it needs no setup, hardware or technical skills, the switch is smooth.'],
                ],
            ],
        ],
        '/qr-menu-fiyatlari' => [
            'view' => 'g-qr-fiyat', 'en_url' => '/en/qr-menu-pricing', 'type' => 'WebPage', 'prio' => '0.8', 'freq' => 'monthly',
            'tr' => ['QR Menü Fiyatları 2026: QR Menü Ne Kadar? | menüiste', 'QR menü ne kadar, fiyatları ve maliyeti nedir? menüiste 699 ₺/ay\'dan başlar; kurulum ücreti ve komisyon yok. Ücretsiz canlı demo ile deneyin. Şeffaf fiyat rehberi.'],
            'en' => ['QR Menu Pricing 2026: How Much Does a QR Menu Cost? | menüiste', 'How much is a QR menu — pricing and cost? menüiste starts at ₺699/mo with no setup fee and no commission. Try it free with a live demo. A transparent pricing guide.'],
            'faq' => [
                'tr' => [
                    ['QR menü ne kadar, fiyatı nedir?', 'menüiste Standart 699 ₺/ay, Profesyonel 999 ₺/ay\'dır. Kurulum ücreti ve sipariş komisyonu yoktur; dilediğiniz zaman iptal edebilirsiniz. Paneli 20 dakikalık canlı demoyla ücretsiz denersiniz.'],
                    ['QR menünün gizli maliyeti var mı?', 'Hayır. Aylık sabit ücret dışında kurulum, cihaz, bakım ya da sipariş başına komisyon ücreti yoktur. Menüyü kendi telefon ve tabletinizle yönetirsiniz; ekstra donanım almanız gerekmez.'],
                    ['Ne kadar sipariş gelirse gelsin ücret değişir mi?', 'Değişmez. Sipariş başına komisyon almadığımız için ciro arttıkça ödediğiniz tutar aynı kalır; yoğun günlerde bile ek kesinti olmaz. Bu, komisyonlu platformlara göre önemli bir tasarruftur.'],
                    ['QR menüyü satın almadan önce deneyebilir miyim?', 'Evet. 20 dakikalık canlı demo panelinde ürün ekleme, sipariş ve QR kart oluşturmayı gerçek panelde ücretsiz denersiniz. Beğenirseniz aynı gün yayına alırız.'],
                ],
                'en' => [
                    ['How much does a QR menu cost?', 'menüiste is ₺699/mo (Standard) and ₺999/mo (Professional). There is no setup fee and no per-order commission, and you can cancel anytime. Try the panel free with a 20-minute live demo.'],
                    ['Are there hidden costs with a QR menu?', 'No. Beyond the flat monthly fee there is no setup, hardware, maintenance or per-order commission cost. You manage the menu with your own phone and tablet; no extra hardware needed.'],
                    ['Does the price change with order volume?', 'No. Since we take no per-order commission, what you pay stays the same as revenue grows; there is no extra cut even on busy days. That is a real saving versus commission-based platforms.'],
                    ['Can I try the QR menu before buying?', 'Yes. In the 20-minute live demo panel you can add items, take orders and create QR cards in the real panel for free. If you like it, we launch you the same day.'],
                ],
            ],
        ],
        '/restoran-siparis-uygulamasi' => [
            'view' => 'g-siparis-app', 'en_url' => '/en/restaurant-ordering-app', 'type' => 'WebPage', 'prio' => '0.8', 'freq' => 'monthly',
            'tr' => ['Restoran Sipariş Uygulaması & Masadan Sipariş Programı | menüiste', 'Restoran sipariş uygulaması nasıl çalışır? Müşteri QR okutur, uygulama indirmeden masadan sipariş verir; sipariş canlı panonuza düşer. Komisyonsuz masadan sipariş programı. Ücretsiz demo.'],
            'en' => ['Restaurant Ordering App & Table-Side Ordering | menüiste', 'How does a restaurant ordering app work? Guests scan a QR and order from the table with no app install; orders drop into your live board. A commission-free ordering system. Free demo.'],
            'faq' => [
                'tr' => [
                    ['Restoran sipariş uygulaması nasıl çalışır?', 'Müşteri masadaki QR kodu okutur, menüden seçip masasından sipariş verir. Sipariş, masa numarasıyla birlikte canlı sipariş panonuza sesli bildirimle düşer. Ne müşterinin ne de sizin uygulama indirmenize gerek yoktur.'],
                    ['Müşterinin sipariş için uygulama indirmesi gerekir mi?', 'Hayır. menüiste tarayıcı tabanlıdır; müşteri QR okutur, sipariş uygulaması telefonun tarayıcısında açılır. Uygulama mağazasından bir şey indirmek gerekmediği için müşteri kaybı yaşanmaz.'],
                    ['Sipariş programında komisyon var mı?', 'Yok. menüiste sipariş başına komisyon almaz; aylık sabit ücret ödersiniz (Standart 699 ₺, Profesyonel 999 ₺). Ciro arttıkça ek kesinti olmaz, kazanç sizde kalır.'],
                    ['Mutfak ve garson akışı nasıl yönetilir?', 'Siparişler mutfak ve bar olarak ayrı yönlendirilir; garson ve hesap çağırma desteklenir, adisyon masa bazında tutulur. Sistem her yeni siparişte sesli bildirimle personeli uyarır.'],
                ],
                'en' => [
                    ['How does a restaurant ordering app work?', 'A guest scans the table QR, picks from the menu and orders from the table. The order drops into your live board with the table number and a sound alert. Neither you nor the guest needs to install an app.'],
                    ['Does the guest need to install an app to order?', 'No. menüiste is browser-based; the guest scans the QR and the ordering app opens in the phone browser. Since nothing is downloaded from an app store, you lose no customers.'],
                    ['Is there a commission on the ordering system?', 'No. menüiste takes no per-order commission; you pay a flat monthly fee (Standard ₺699, Professional ₺999). No extra cut as revenue grows — the gains stay with you.'],
                    ['How are the kitchen and waiter flows managed?', 'Orders route separately to kitchen and bar; waiter and bill calls are supported and tabs are kept per table. The system alerts staff with a sound notification on every new order.'],
                ],
            ],
        ],
        '/menu-karti-tasarimi' => [
            'view' => 'm-menu-karti', 'en_url' => '/en/menu-card-design', 'type' => 'WebPage', 'prio' => '0.7', 'freq' => 'monthly',
            'tr' => ['Menü Kartı Tasarımı ve Masa QR Kartı Fikirleri | menüiste', 'Menü kartı tasarımı nasıl olmalı? Masaya özel QR kartı için şablon, renk, yazı tipi fikirleri ve baskıya hazır PDF. Menü kartınızı dakikalar içinde tasarlayın. Ücretsiz demo.'],
            'en' => ['Menu Card Design and Table QR Card Ideas | menüiste', 'How should a menu card be designed? Template, color and font ideas for a table-specific QR card plus a print-ready PDF. Design your menu card in minutes. Free demo.'],
            'faq' => [
                'tr' => [
                    ['İyi bir menü kartı tasarımı nasıl olmalı?', 'Sade, okunaklı ve markanızla uyumlu olmalı: net bir başlık, işletme adınız, kısa bir çağrı ("Menü için okutun") ve masaya özel QR kod. menüiste hazır şablonlarla renk, yazı tipi ve metni markanıza göre ayarlamanızı sağlar.'],
                    ['Masa QR kartı ile menü kartı aynı şey mi?', 'Menü kartı, üzerinde masaya özel QR kod bulunan masa kartıdır; müşteri okutunca dijital menünüz açılır. Böylece tek bir kart hem tasarım hem de sipariş işlevi görür, kağıt menü basmaya gerek kalmaz.'],
                    ['Menü kartını kendim düzenleyip bastırabilir miyim?', 'Evet. Şablon, renk, yazı tipi ve metinleri panelden seçer, tek tıkla 10×15 cm baskıya hazır PDF alırsınız. Herhangi bir yazıcı ya da matbaada bastırabilirsiniz; tasarımcıya ihtiyaç yoktur.'],
                    ['QR kodu değişmediği için kartı yeniden basmam gerekir mi?', 'Menüyü güncellediğinizde QR kod aynı kaldığı için kartları yeniden basmanıza gerek yoktur. Yalnızca tasarımı değiştirdiğinizde yeni PDF alırsınız.'],
                ],
                'en' => [
                    ['What makes a good menu card design?', 'Clean, legible and on-brand: a clear title, your business name, a short prompt ("Scan for the menu") and a table-specific QR code. menüiste lets you set color, fonts and text to your brand with ready templates.'],
                    ['Is a table QR card the same as a menu card?', 'A menu card is the table card carrying a table-specific QR code; scanning it opens your digital menu. So one card serves both design and ordering, with no paper menu to print.'],
                    ['Can I edit and print the menu card myself?', 'Yes. Pick template, color, fonts and text in the panel and get a print-ready 10×15 cm PDF in one click. Print it on any printer or print shop; no designer needed.'],
                    ['Do I have to reprint the card since the QR stays the same?', 'When you update the menu the QR code stays the same, so you never reprint cards. You only get a new PDF when you change the design.'],
                ],
            ],
        ],
        '/vejetaryen-vegan-menu' => [
            'view' => 'm-vegan', 'en_url' => '/en/vegetarian-vegan-menu', 'type' => 'WebPage', 'prio' => '0.7', 'freq' => 'monthly',
            'tr' => ['Vejetaryen ve Vegan Menü Örnekleri ve Etiketleme | menüiste', 'Vejetaryen ve vegan menü nasıl hazırlanır? Vegan, vejetaryen, glutensiz etiketleri, kategori fikirleri ve alerjen gösterimi. Etiketli menünüzü QR ile 5 dilde sunun. Ücretsiz demo.'],
            'en' => ['Vegetarian & Vegan Menu Examples and Labeling | menüiste', 'How to build a vegetarian and vegan menu? Vegan, vegetarian and gluten-free labels, category ideas and allergen display. Offer a labeled QR menu in 5 languages. Free demo.'],
            'faq' => [
                'tr' => [
                    ['Vejetaryen ve vegan menü nasıl düzenlenir?', 'Vegan ve vejetaryen ürünleri ayrı bir kategori olarak sunabilir ya da mevcut kategorilerde etiketle işaretleyebilirsiniz. menüiste ile her ürüne "vegan", "vejetaryen" ve "glutensiz" gibi etiketler ekler, müşterinin hızlıca süzmesini sağlarsınız.'],
                    ['Menüde vegan ve vejetaryen ürünleri nasıl etiketlerim?', 'Ürün düzenleme ekranından uygun etiketleri seçersiniz; etiket menüde ürünün yanında rozet olarak görünür. Müşteri, diyetine uygun ürünleri tek bakışta ayırt eder, yanlış sipariş azalır.'],
                    ['Alerjen ve besin bilgisini de gösterebilir miyim?', 'Evet. Her ürüne kalori, besin değeri ve alerjen bilgisi ekleyip QR menü üzerinden 5 dilde gösterebilirsiniz; bu, 1 Temmuz 2026 gıda düzenlemesiyle önem kazandı. Yapay zekâ bu alanları doldurmayı hızlandırır.'],
                    ['Vegan menü turistlere kendi dilinde gösterilir mi?', 'Evet. Etiketler ve menü Türkçe, İngilizce, Almanca, Rusça ve Arapça olmak üzere 5 dilde sunulur; turist QR okuttuğunda menü telefonunun dilinde açılır.'],
                ],
                'en' => [
                    ['How do I organize a vegetarian and vegan menu?', 'Offer vegan and vegetarian items as a separate category or mark them with labels within existing categories. menüiste lets you add tags like "vegan", "vegetarian" and "gluten-free" per item so guests can filter fast.'],
                    ['How do I label vegan and vegetarian items on the menu?', 'Pick the right tags on the item edit screen; the tag shows as a badge next to the item on the menu. Guests spot diet-suitable items at a glance, cutting wrong orders.'],
                    ['Can I also show allergen and nutrition info?', 'Yes. Add calorie, nutrition and allergen info per item and show it on the QR menu in 5 languages; this matters under the 1 July 2026 food rules. AI speeds up filling these fields.'],
                    ['Is the vegan menu shown to tourists in their own language?', 'Yes. Labels and the menu come in 5 languages — Turkish, English, German, Russian and Arabic — and open in the guest\'s phone language on scan.'],
                ],
            ],
        ],
        '/garsonsuz-siparis-sistemi' => [
            'view' => 'g-garsonsuz', 'en_url' => '/en/self-order-system', 'type' => 'WebPage', 'prio' => '0.8', 'freq' => 'monthly',
            'tr' => ['Garsonsuz Sipariş Sistemi & Self Servis QR Menü | menüiste', 'Garsonsuz restoran nasıl kurulur? Müşteri QR okutur, temassız ve self servis olarak masadan sipariş verir; sipariş canlı panoya düşer. Personel yükünü azaltın. Ücretsiz demo.'],
            'en' => ['Self-Order System & Self-Service QR Menu | menüiste', 'How to run a waiterless restaurant? Guests scan a QR and order from the table, contactless and self-service; orders drop into your live board. Cut staff load. Free demo.'],
            'faq' => [
                'tr' => [
                    ['Garsonsuz sipariş sistemi nasıl çalışır?', 'Müşteri masadaki QR kodu okutur, menüden seçip self servis olarak masasından sipariş verir. Sipariş masa numarasıyla canlı panonuza sesli bildirimle düşer; garson sürekli sipariş almak yerine servise odaklanır.'],
                    ['Garsonsuz sistem garsonu tamamen kaldırır mı?', 'Hayır, garsonu ortadan kaldırmaz; yükünü azaltır. Personel sipariş toplamak yerine hazırlık, servis ve müşteri ilişkisine odaklanır. İsterseniz garson çağırma butonu her masada aktif kalır.'],
                    ['Self servis sipariş yoğun saatte gerçekten hızlandırır mı?', 'Evet. Müşteriler beklemeden kendi hızında sipariş verir, siparişler doğrudan mutfağa yazılı düşer; sözlü aktarımdaki hatalar ve bekleme süresi azalır. Personel az olduğunda özellikle işe yarar.'],
                    ['Temassız sipariş hangi işletmeler için uygun?', 'Kafeler, fast-food, self servis restoranlar, havuz başı ve büfeler için idealdir; ayrıca yoğun saatlerde tam servisli restoranlarda garson yükünü azaltmak için de kullanılır.'],
                ],
                'en' => [
                    ['How does a self-order system work?', 'A guest scans the table QR, picks from the menu and orders from the table, self-service. The order drops into your live board with the table number and a sound alert; staff focus on service instead of constantly taking orders.'],
                    ['Does a waiterless system remove waiters entirely?', 'No, it does not remove waiters; it reduces their load. Staff focus on prep, service and guest relations instead of collecting orders. A call-waiter button can stay active on every table.'],
                    ['Does self-service ordering really speed up rush hours?', 'Yes. Guests order at their own pace without waiting and orders reach the kitchen in writing; errors from verbal relay and wait times drop. It especially helps when staff is short.'],
                    ['Which businesses suit contactless ordering?', 'It is ideal for cafés, fast food, self-service restaurants, poolside and buffets; it is also used in full-service restaurants to cut waiter load during rush hours.'],
                ],
            ],
            'howto' => [
                'tr' => [
                    ['Ücretsiz hesap açın', 'menuiste.com.tr üzerinden başvurun ve panelinizi dakikalar içinde açın. Paneli 20 dakikalık canlı demoyla ücretsiz deneyebilirsiniz — kurulum ya da cihaz gerekmez.'],
                    ['Menü ve masaları tanımlayın', 'Ürünleri ekleyin (yapay zekâ fotoğraftan okur) ve masalarınızı oluşturun; her masaya özel bir QR kod otomatik üretilir.'],
                    ['Self servis akışını ayarlayın', 'Siparişleri mutfak ve bara yönlendirin, garson/hesap çağırma butonlarını tercihinize göre açın ve sesli bildirimi etkinleştirin.'],
                    ['QR kartlarını masalara koyun', 'Baskıya hazır QR kartlarını indirip masalara yerleştirin; müşteri okutur, temassız olarak self servis sipariş verir.'],
                    ['Panodan yönetin', 'Gelen siparişleri canlı panodan takip eder, hazırlandıkça kapatırsınız; personel servise odaklanır.'],
                ],
                'en' => [
                    ['Create a free account', 'Apply at menuiste.com.tr and open your panel in minutes. Try the panel free with a 20-minute live demo — no setup or hardware needed.'],
                    ['Define the menu and tables', 'Add items (AI reads them from a photo) and create your tables; a table-specific QR code is generated automatically for each.'],
                    ['Set up the self-service flow', 'Route orders to kitchen and bar, enable waiter/bill-call buttons as you prefer and turn on the sound alert.'],
                    ['Place QR cards on tables', 'Download the print-ready QR cards and place them on tables; guests scan and order self-service, contactless.'],
                    ['Manage from the board', 'Track incoming orders on the live board and close them as they are prepared; staff focus on service.'],
                ],
            ],
        ],
        '/qr-menu-programi' => [
            'view' => 'g-qr-program', 'en_url' => '/en/qr-menu-software', 'type' => 'WebPage', 'prio' => '0.8', 'freq' => 'monthly',
            'tr' => ['QR Menü Programı & Yazılımı: Kurulumsuz QR Menü | menüiste', 'QR menü programı mı arıyorsunuz? menüiste bulut tabanlı QR menü yazılımıdır: kurulum, indirme ve cihaz gerektirmez, tarayıcıdan yönetilir. Yapay zekâ ile menü kurulumu. Ücretsiz demo.'],
            'en' => ['QR Menu Software & App: No-Install QR Menu | menüiste', 'Looking for QR menu software? menüiste is a cloud-based QR menu app: no install, download or hardware, managed from the browser. AI menu setup. Free demo.'],
            'faq' => [
                'tr' => [
                    ['QR menü programı nedir, nasıl çalışır?', 'QR menü programı, menünüzü dijitalleştirip masaya özel QR kodla sunan bir yazılımdır. menüiste bulut tabanlıdır; herhangi bir program indirmeden tarayıcıdan yönetilir. Ürünleri eklersiniz, müşteri QR okutur, menü telefonunda açılır.'],
                    ['QR menü yazılımını bilgisayara kurmam gerekir mi?', 'Hayır. menüiste kurulum gerektirmeyen bulut tabanlı bir yazılımdır; telefon, tablet ya da bilgisayarınızın tarayıcısından giriş yapıp yönetirsiniz. Güncellemeler otomatik gelir, bakım yükü yoktur.'],
                    ['QR menü programı sipariş de alır mı?', 'Evet. menüiste yalnızca menü göstermez; müşteri masadan sipariş verebilir, sipariş masa numarasıyla canlı panonuza düşer. Mutfak/bar ayrımı, garson çağırma ve adisyon desteklenir.'],
                    ['QR menü yazılımı için teknik bilgi gerekir mi?', 'Hayır. Panel adım adım yönlendirir; kod ya da tasarım bilgisi gerekmez. Kağıt menünüzün fotoğrafını yükleyip yapay zekânın menüyü otomatik kurmasını sağlayabilirsiniz.'],
                ],
                'en' => [
                    ['What is QR menu software and how does it work?', 'QR menu software digitizes your menu and serves it via a table-specific QR code. menüiste is cloud-based; it is managed from the browser with no install. You add items, the guest scans the QR and the menu opens on their phone.'],
                    ['Do I have to install the QR menu software on a computer?', 'No. menüiste is cloud-based software that needs no install; log in and manage it from the browser on your phone, tablet or computer. Updates arrive automatically with no maintenance burden.'],
                    ['Does the QR menu software also take orders?', 'Yes. menüiste does more than show a menu; guests can order from the table and orders drop into your live board with the table number. Kitchen/bar routing, waiter calls and tabs are supported.'],
                    ['Do I need technical skills for the QR menu software?', 'No. The panel guides you step by step; no coding or design skills needed. Upload a photo of your paper menu and let AI set the menu up automatically.'],
                ],
            ],
            'howto' => [
                'tr' => [
                    ['Programa kaydolun', 'menuiste.com.tr üzerinden başvurup bulut tabanlı QR menü programına erişin; indirme ya da kurulum yok. 20 dakikalık canlı demoyla ücretsiz deneyebilirsiniz.'],
                    ['Menüyü yükleyin', 'Ürünleri elle ekleyin ya da kağıt menünüzün fotoğrafını yükleyip yapay zekânın kategori, ürün ve fiyatları otomatik çıkarmasını sağlayın.'],
                    ['Menüyü zenginleştirin', 'Fotoğraf, 5 dilde çeviri ve yönetmeliğe uygun kalori/alerjen bilgisi ekleyin; etiket ve kampanya bandı ile öne çıkarın.'],
                    ['QR kartlarını üretin', 'Her masa için baskıya hazır QR kartını programdan indirip bastırın; müşteri okutur, menü telefonunda açılır.'],
                    ['Panelden yönetin', 'Fiyat, ürün ve siparişleri tarayıcıdan yönetin; değişiklikler tüm masalarda anında görünür.'],
                ],
                'en' => [
                    ['Sign up to the software', 'Apply at menuiste.com.tr and access the cloud-based QR menu software; no download or install. Try it free with a 20-minute live demo.'],
                    ['Upload the menu', 'Add items manually or upload a photo of your paper menu and let AI extract categories, items and prices automatically.'],
                    ['Enrich the menu', 'Add photos, translations in 5 languages and regulation-ready calorie/allergen info; highlight items with tags and a promo banner.'],
                    ['Generate QR cards', 'Download and print the print-ready QR card for each table from the software; the guest scans and the menu opens on their phone.'],
                    ['Manage from the panel', 'Manage prices, items and orders from the browser; changes show on every table instantly.'],
                ],
            ],
        ],
        '/restoran-dijitallesme' => [
            'view' => 'g-dijitallesme', 'en_url' => '/en/restaurant-digitalization', 'type' => 'WebPage', 'prio' => '0.7', 'freq' => 'monthly',
            'tr' => ['Restoran Dijitalleşme: Dijital Dönüşüm Rehberi 2026 | menüiste', 'Restoran dijitalleşmesi nereden başlar? QR menü, masadan sipariş, dijital fiyat yönetimi ve veriyle karar. Restoranınızın dijital dönüşümünü tek platformda başlatın. Ücretsiz demo.'],
            'en' => ['Restaurant Digitalization: Digital Transformation Guide 2026 | menüiste', 'Where does restaurant digitalization start? QR menu, table ordering, digital price management and data-driven decisions. Start your restaurant\'s digital transformation on one platform. Free demo.'],
            'faq' => [
                'tr' => [
                    ['Restoran dijitalleşmesi nereden başlamalı?', 'En hızlı ve düşük maliyetli adım dijital menüdür: kağıt menüyü QR menüye taşımak. Bu, fiyat güncellemesini anında yapmanızı, çok dil sunmanızı ve masadan sipariş almanızı sağlar. menüiste bu adımları tek platformda toplar.'],
                    ['Dijital dönüşüm küçük işletme için pahalı mı?', 'Hayır. menüiste aylık sabit ücretle (699 ₺\'den başlar) çalışır; kurulum, cihaz ve komisyon yoktur. Kağıt baskı maliyetini sıfırladığı için birçok işletmede kendini kısa sürede amorti eder.'],
                    ['Dijitalleşme personelin işini zorlaştırır mı?', 'Aksine kolaylaştırır. Panel adım adım yönlendirir, yapay zekâ menü kurulumunu üstlenir; siparişler yazılı ve masa numaralı geldiği için sözlü aktarım hataları azalır. Teknik bilgi gerekmez.'],
                    ['Dijital menü hangi verileri sağlar?', 'Hangi ürünlerin daha çok görüntülendiğini ve sipariş edildiğini görür, menünüzü buna göre düzenlersiniz. Fiyat ve kampanya değişikliklerinin etkisini hızlıca izleyebilirsiniz.'],
                ],
                'en' => [
                    ['Where should restaurant digitalization start?', 'The fastest, lowest-cost step is a digital menu: moving the paper menu to a QR menu. That lets you update prices instantly, offer multiple languages and take table orders. menüiste brings these steps into one platform.'],
                    ['Is digital transformation expensive for a small business?', 'No. menüiste runs on a flat monthly fee (from ₺699) with no setup, hardware or commission. Since it zeroes paper print costs, it pays for itself quickly in many businesses.'],
                    ['Does digitalization make staff\'s job harder?', 'The opposite — it simplifies it. The panel guides step by step, AI handles menu setup, and orders arrive in writing with table numbers, cutting verbal-relay errors. No technical skills needed.'],
                    ['What data does a digital menu provide?', 'You see which items are viewed and ordered most and arrange your menu accordingly. You can quickly track the impact of price and promo changes.'],
                ],
            ],
        ],
        '/gorselli-menu' => [
            'view' => 'm-gorselli', 'en_url' => '/en/menu-with-photos', 'type' => 'WebPage', 'prio' => '0.7', 'freq' => 'monthly',
            'tr' => ['Görselli Menü: Fotoğraflı & Resimli Menü Örnekleri | menüiste', 'Fotoğraflı menü neden satışı artırır? Görselli menü örnekleri, iyi ürün fotoğrafı ipuçları ve yapay zekâ ile otomatik ürün görseli. Resimli QR menünüzü hazırlayın. Ücretsiz demo.'],
            'en' => ['Menu with Photos: Picture Menu Examples & Tips | menüiste', 'Why does a menu with photos boost sales? Picture menu examples, good food-photo tips and AI-generated item images. Build your visual QR menu. Free demo.'],
            'faq' => [
                'tr' => [
                    ['Fotoğraflı menü satışı gerçekten artırır mı?', 'Evet. İştah açıcı ürün fotoğrafları, özellikle imza ve yüksek kârlı ürünlerde siparişi belirgin biçimde artırır; müşteri ne alacağını görünce daha rahat karar verir. menüiste her ürüne yüksek çözünürlüklü fotoğraf eklemenize olanak verir.'],
                    ['Ürün fotoğrafım yoksa ne yapabilirim?', 'menüiste yapay zekâ ile ürününüze uygun görsel önerebilir; ayrıca kendi çektiğiniz fotoğrafları da yükleyebilirsiniz. Böylece her ürünü fotoğrafsız bırakmadan görselli bir menü kurarsınız.'],
                    ['İyi bir menü fotoğrafı için ipuçları neler?', 'Doğal ışıkta, sade arka planda ve porsiyonu net gösteren kareler en iyi sonucu verir. Tüm menüde tutarlı bir açı ve stil kullanmak menüyü profesyonel gösterir; menüiste görselleri otomatik düzenler.'],
                    ['Görselli menü mobilde hızlı açılır mı?', 'Evet. menüiste görselleri mobil için optimize eder; menü, fotoğraflı olmasına rağmen telefonda hızlı açılır ve akıcı kaydırılır. QR okutan müşteri beklemeden menüyü görür.'],
                ],
                'en' => [
                    ['Does a menu with photos really boost sales?', 'Yes. Appetizing item photos noticeably raise orders, especially for signature and high-margin items; guests decide more easily when they can see the dish. menüiste lets you add a high-resolution photo to every item.'],
                    ['What if I don\'t have product photos?', 'menüiste can suggest a fitting image for your item with AI, and you can also upload your own photos. So you build a visual menu without leaving items photo-less.'],
                    ['What are tips for a good menu photo?', 'Natural light, a clean background and shots that show the portion clearly work best. Using a consistent angle and style across the menu looks professional; menüiste arranges the images automatically.'],
                    ['Does a photo menu load fast on mobile?', 'Yes. menüiste optimizes images for mobile; despite the photos, the menu opens fast on phones and scrolls smoothly. Guests who scan see the menu without waiting.'],
                ],
            ],
        ],
        '/adisyon-programi' => [
            'view' => 'g-adisyon', 'en_url' => '/en/pos-tab-system', 'type' => 'WebPage', 'prio' => '0.7', 'freq' => 'monthly',
            'tr' => ['Adisyon Programı & Masa Adisyonu: Açık Hesap Takibi | menüiste', 'Adisyon programı nasıl çalışır? Masa bazında açık hesap, QR ile masadan sipariş ve toplam takibi tek panelde. Masa adisyonunu dijital tutun, hesap hatasını azaltın. Ücretsiz demo.'],
            'en' => ['POS Tab System & Table Tabs: Open-Check Tracking | menüiste', 'How does a tab system work? Per-table open checks, QR table ordering and running totals in one panel. Keep table tabs digital and cut billing errors. Free demo.'],
            'faq' => [
                'tr' => [
                    ['Adisyon programı nasıl çalışır?', 'menüiste her masa için açık bir adisyon tutar: müşteri masadan sipariş verdikçe ürünler adisyona eklenir ve toplam otomatik güncellenir. Personel masanın güncel hesabını panelden anında görür; kağıt adisyon karışıklığı ortadan kalkar.'],
                    ['Masaya sonradan eklenen siparişler adisyona işlenir mi?', 'Evet. Aynı masadan gelen her yeni sipariş mevcut adisyona eklenir; toplam anlık güncellenir. Müşteri hesabı istediğinde tutar net ve hatasız olur.'],
                    ['Adisyon programı sipariş ve mutfakla entegre mi?', 'Evet. Sipariş, adisyon ve canlı sipariş panosu aynı sistemdedir; sipariş mutfağa düşerken adisyona da yazılır. Ayrı bir yazarkasa ya da defter tutmanıza gerek kalmaz.'],
                    ['Adisyon için ekstra cihaz almam gerekir mi?', 'Hayır. menüiste bulut tabanlıdır; adisyonları telefon, tablet ya da bilgisayarın tarayıcısından yönetirsiniz. Kurulum ya da özel donanım gerekmez.'],
                ],
                'en' => [
                    ['How does a tab (adisyon) system work?', 'menüiste keeps an open tab per table: as guests order from the table, items are added to the tab and the total updates automatically. Staff see the table\'s current check instantly in the panel; paper-tab confusion disappears.'],
                    ['Are later orders added to the same tab?', 'Yes. Every new order from the same table is added to its existing tab; the total updates in real time. When the guest asks for the check, the amount is clear and error-free.'],
                    ['Is the tab system integrated with orders and the kitchen?', 'Yes. Orders, tabs and the live order board are one system; an order writes to the tab as it drops into the kitchen. You need no separate register or notebook.'],
                    ['Do I need extra hardware for the tab system?', 'No. menüiste is cloud-based; you manage tabs from the browser on a phone, tablet or computer. No install or special hardware is required.'],
                ],
            ],
        ],
        '/restoran-otomasyon-sistemi' => [
            'view' => 'g-otomasyon', 'en_url' => '/en/restaurant-automation', 'type' => 'WebPage', 'prio' => '0.7', 'freq' => 'monthly',
            'tr' => ['Restoran Otomasyon Sistemi & Kafe Otomasyonu | menüiste', 'Restoran otomasyon sistemi neleri kapsar? QR menü, masadan sipariş, adisyon ve mutfak akışı tek platformda otomatikleşir. Kafe ve restoran otomasyonuna komisyonsuz geçin. Ücretsiz demo.'],
            'en' => ['Restaurant Automation System & Café Automation | menüiste', 'What does a restaurant automation system cover? QR menu, table ordering, tabs and kitchen flow automated on one platform. Move to café and restaurant automation with no commission. Free demo.'],
            'faq' => [
                'tr' => [
                    ['Restoran otomasyon sistemi neleri kapsar?', 'menüiste; QR menü, masadan sipariş, canlı sipariş panosu, masa adisyonu ve mutfak/bar yönlendirmesini tek platformda birleştirir. Menü, sipariş ve hesap akışı otomatikleşir; personel manuel işten kurtulur.'],
                    ['Kafe otomasyon sistemi küçük işletme için mantıklı mı?', 'Evet. menüiste aylık sabit ücretle (699 ₺\'den başlar) çalışır, kurulum ve komisyon yoktur. Küçük bir kafede bile sipariş ve adisyon takibini otomatikleştirerek hata ve zaman kaybını azaltır.'],
                    ['Otomasyon için pahalı donanım gerekir mi?', 'Hayır. menüiste bulut tabanlıdır; kendi telefon, tablet ve bilgisayarınızın tarayıcısıyla çalışır. Ayrı bir yazarkasa, sunucu ya da özel cihaz almanız gerekmez.'],
                    ['Otomasyon sistemi mevcut çalışma düzenimi bozar mı?', 'Hayır. Kağıt menüyle birlikte de kullanabilir, ekibinizi adım adım geçirebilirsiniz. Panel yönlendirmelidir ve yapay zekâ menü kurulumunu üstlenir; geçiş sorunsuzdur.'],
                ],
                'en' => [
                    ['What does a restaurant automation system cover?', 'menüiste combines QR menu, table ordering, live order board, table tabs and kitchen/bar routing on one platform. Menu, order and check flows are automated; staff are freed from manual work.'],
                    ['Does café automation make sense for a small business?', 'Yes. menüiste runs on a flat monthly fee (from ₺699) with no setup or commission. Even in a small café it automates order and tab tracking, cutting errors and wasted time.'],
                    ['Does automation require expensive hardware?', 'No. menüiste is cloud-based; it runs in the browser on your own phone, tablet and computer. You need no separate register, server or special device.'],
                    ['Will the automation system disrupt my current workflow?', 'No. You can use it alongside a paper menu and move your team over step by step. The panel is guided and AI handles menu setup; the transition is smooth.'],
                ],
            ],
        ],
        // === Şehir bazlı yerel SEO sayfaları (nav'da değil; sitemap + iç link) ===
        '/istanbul-qr-menu' => [
            'view' => 'c-istanbul', 'en_url' => '/en/istanbul-qr-menu', 'type' => 'WebPage', 'prio' => '0.7', 'freq' => 'monthly',
            'tr' => ['İstanbul QR Menü Sistemi — Restoran & Kafeler | menüiste', 'İstanbul\'daki restoran, balıkçı, kebapçı ve kafeler için QR menü: 5 dilde turist menüsü, masadan sipariş, kalori-alerjen ve komisyonsuz sistem. Ücretsiz demo.'],
            'en' => ['Istanbul QR Menu System — Restaurants & Cafés | menüiste', 'QR menu for restaurants, fish houses, kebab spots and cafés in Istanbul: 5-language tourist menu, table ordering, calorie-allergen info, no commission. Free demo.'],
            'faq' => [
                'tr' => [
                    ['İstanbul\'daki turistik restoranlar için QR menü uygun mu?', 'Evet, özellikle uygundur. İstanbul, dünyanın her yerinden turist ağırlar; menüiste menünüzü Türkçe, İngilizce, Almanca, Rusça ve Arapça olmak üzere 5 dilde gösterir. Sultanahmet, Beyoğlu ya da Kadıköy\'de turist QR okuttuğunda menü telefonunun dilinde açılır ve rahatça sipariş verir.'],
                    ['Balık restoranı ve meyhane menüsünü QR ile nasıl sunarım?', 'Günün balığını ve mezeleri fotoğraflı kategorilerle sunar, fiyatı bir tıkla güncellersiniz. İstanbul\'da balığın fiyatı mevsime göre değiştiği için QR menü büyük avantaj sağlar: kağıt menüyü yeniden bastırmadan güncel fiyatı tüm masalarda anında yansıtırsınız.'],
                    ['Boğaz ve tarihi yarımada kalabalığında sipariş nasıl hızlanır?', 'Yoğun sezonda masalar dolup taşarken müşteriler QR okutup masadan sipariş verir; sipariş masa numarasıyla canlı panonuza düşer. Garsonlar sürekli masa dolaşmak yerine servise odaklanır, bekleme ve hata azalır.'],
                    ['İstanbul\'da QR menüye geçiş ne kadar sürer ve maliyeti nedir?', 'menüiste ile 15–30 dakikada yayına geçersiniz; kağıt menünüzün fotoğrafını yükleyip yapay zekânın ürün ve fiyatları çıkarmasıyla süre birkaç dakikaya iner. Standart 699 ₺/ay, Profesyonel 999 ₺/ay; kurulum ücreti ve komisyon yoktur.'],
                ],
                'en' => [
                    ['Is a QR menu suitable for tourist restaurants in Istanbul?', 'Yes, especially so. Istanbul hosts visitors from all over the world; menüiste shows your menu in 5 languages — Turkish, English, German, Russian and Arabic. In Sultanahmet, Beyoğlu or Kadıköy, when a tourist scans the QR the menu opens in their phone\'s language and they order with ease.'],
                    ['How do I present a fish restaurant or meyhane menu with QR?', 'Show the catch of the day and mezes in photo-rich categories and update prices in one tap. Since fish prices in Istanbul change with the season, a QR menu is a big advantage: reflect the current price on every table instantly without reprinting.'],
                    ['How does ordering speed up in the Bosphorus and old-city crowds?', 'When tables fill up in high season, guests scan and order from the table; the order drops into your live board with the table number. Waiters focus on service instead of endless rounds, cutting waits and errors.'],
                    ['How long and how much to switch to a QR menu in Istanbul?', 'With menüiste you go live in 15–30 minutes; uploading a photo of your paper menu and letting AI extract items and prices cuts it to a few minutes. Standard ₺699/mo, Professional ₺999/mo; no setup fee and no commission.'],
                ],
            ],
        ],
        '/ankara-qr-menu' => [
            'view' => 'c-ankara', 'en_url' => '/en/ankara-qr-menu', 'type' => 'WebPage', 'prio' => '0.7', 'freq' => 'monthly',
            'tr' => ['Ankara QR Menü Sistemi — Restoran & Kafeler | menüiste', 'Ankara\'daki kebapçı, dönerci, iş yemeği lokantaları ve kafeler için QR menü: masadan sipariş, hızlı öğle servisi, kalori-alerjen ve komisyonsuz sistem. Ücretsiz demo.'],
            'en' => ['Ankara QR Menu System — Restaurants & Cafés | menüiste', 'QR menu for kebab houses, döner spots, business-lunch restaurants and cafés in Ankara: table ordering, fast lunch service, calorie-allergen info, no commission. Free demo.'],
            'faq' => [
                'tr' => [
                    ['Ankara\'da iş yemeği veren lokantalar için QR menü ne sağlar?', 'Başkentin yoğun öğle trafiğinde memur ve ofis çalışanları hızlı servis bekler. menüiste ile müşteri masadan sipariş verir, sipariş anında mutfağa düşer; günün menüsünü ve fiyatı tek tıkla güncellersiniz. Kızılay, Çankaya ve Bahçelievler\'deki esnaf lokantalarında bekleme süresi belirgin azalır.'],
                    ['Kebapçı ve dönerci menüsünü QR ile nasıl düzenlerim?', 'Adana, Urfa, İskender ve döner porsiyonlarını fotoğraflı kategorilerde net gösterir, ekstra lavaş, ayran ve tatlıları ayrı kalemlerle sunarsınız. menüiste her ürüne fotoğraf, porsiyon ve fiyat eklemenize olanak verir; imza kebabınızı menünün üstünde öne çıkarırsınız.'],
                    ['Öğle yoğunluğunda garson yükü nasıl azalır?', 'Ankara\'da öğle arası dar ve kalabalıktır. Müşteriler QR okutup masadan sipariş verdiğinde garsonlar sipariş toplamak yerine servise odaklanır; siparişler masa numarasıyla yazılı geldiği için sözlü aktarım hataları azalır.'],
                    ['Ankara\'da QR menü kurulumu zor mu, komisyon var mı?', 'Kurulum kolaydır: kaydolun, menünüzü ekleyin (yapay zekâ fotoğraftan okur) ve QR kartlarını bastırın; teknik bilgi gerekmez. Sipariş komisyonu yoktur, aylık sabit ücret ödersiniz (Standart 699 ₺, Profesyonel 999 ₺).'],
                ],
                'en' => [
                    ['What does a QR menu offer business-lunch restaurants in Ankara?', 'In the capital\'s busy lunch rush, civil servants and office workers expect fast service. With menüiste guests order from the table and it hits the kitchen instantly; update the daily menu and prices in one tap. In Kızılay, Çankaya and Bahçelievler eateries, waits drop noticeably.'],
                    ['How do I organize a kebab and döner menu with QR?', 'Show Adana, Urfa, İskender and döner portions clearly in photo-rich categories, and offer extra lavash, ayran and desserts as separate items. menüiste lets you add a photo, portion and price to each item and feature your signature kebab at the top of the menu.'],
                    ['How does waiter load drop during the lunch rush?', 'In Ankara the lunch break is short and crowded. When guests scan and order from the table, waiters focus on service instead of collecting orders; since orders arrive in writing with the table number, verbal-relay errors fall.'],
                    ['Is QR menu setup hard in Ankara, and is there commission?', 'Setup is easy: sign up, add your menu (AI reads it from a photo) and print QR cards; no technical skills needed. There is no order commission — you pay a flat monthly fee (Standard ₺699, Professional ₺999).'],
                ],
            ],
        ],
        '/erzurum-qr-menu' => [
            'view' => 'c-erzurum', 'en_url' => '/en/erzurum-qr-menu', 'type' => 'WebPage', 'prio' => '0.7', 'freq' => 'monthly',
            'tr' => ['Erzurum QR Menü Sistemi — Restoran & Kafeler | menüiste', 'Erzurum\'daki cağ kebabı salonları, kadayıf dolması ustaları ve kafeler için QR menü: fotoğraflı menü, masadan sipariş, kalori-alerjen ve komisyonsuz sistem. Ücretsiz demo.'],
            'en' => ['Erzurum QR Menu System — Restaurants & Cafés | menüiste', 'QR menu for cağ kebab houses, kadayıf dolması masters and cafés in Erzurum: photo-rich menu, table ordering, calorie-allergen info, no commission. Free demo.'],
            'faq' => [
                'tr' => [
                    ['Cağ kebabı salonu için QR menü nasıl avantaj sağlar?', 'Erzurum\'un imzası cağ kebabı, şiş sayısı ve yanındaki lavaş, soğan, sumak sunumuyla anlatılır. menüiste ile cağ kebabını fotoğrafla öne çıkarır, porsiyon ve şiş fiyatını net gösterirsiniz; menüyü İngilizce dahil 5 dilde sunarak Palandöken\'e gelen kayak turistlerine kolaylık sağlarsınız.'],
                    ['Kadayıf dolması ve yöresel tatlıları menüde nasıl sunarım?', 'Erzurum\'un meşhur kadayıf dolmasını, ekşili dolma ve kete gibi yöresel lezzetleri ayrı bir "yöresel tatlılar" kategorisinde fotoğrafla sunarsınız. Turist bu tatlıları tanımadığı için kısa açıklama eklemek siparişi artırır; menüiste her ürüne açıklama alanı verir.'],
                    ['Kış turizmi sezonunda sipariş nasıl hızlanır?', 'Palandöken kayak sezonunda salonlar dolar. Müşteriler QR okutup masadan sipariş verir; sipariş masa numarasıyla mutfağa sesli bildirimle düşer. Yoğun akşamlarda garson yükü azalır, servis hızlanır.'],
                    ['Erzurum\'da QR menüye geçmek pahalı mı?', 'Hayır. menüiste aylık sabit ücretle çalışır (Standart 699 ₺, Profesyonel 999 ₺); kurulum ücreti, cihaz ve komisyon yoktur. Kağıt menü baskı maliyetini sıfırladığı için kısa sürede kendini amorti eder.'],
                ],
                'en' => [
                    ['How does a QR menu benefit a cağ kebab house?', 'Erzurum\'s signature cağ kebab is best explained by skewer count and its lavash, onion and sumac service. With menüiste you feature cağ kebab with a photo and show portion and per-skewer prices clearly; offering the menu in 5 languages including English helps ski tourists visiting Palandöken.'],
                    ['How do I present kadayıf dolması and local desserts?', 'Show Erzurum\'s famous kadayıf dolması and local treats like ekşili dolma and kete with photos in a separate "local desserts" category. Since tourists may not know these, a short description lifts orders; menüiste gives every item a description field.'],
                    ['How does ordering speed up in the winter tourism season?', 'During the Palandöken ski season, halls fill up. Guests scan and order from the table; the order drops into the kitchen with the table number and a sound alert. On busy evenings waiter load drops and service speeds up.'],
                    ['Is switching to a QR menu expensive in Erzurum?', 'No. menüiste runs on a flat monthly fee (Standard ₺699, Professional ₺999) with no setup fee, hardware or commission. Since it zeroes paper print costs, it pays for itself quickly.'],
                ],
            ],
        ],
        '/van-qr-menu' => [
            'view' => 'c-van', 'en_url' => '/en/van-qr-menu', 'type' => 'WebPage', 'prio' => '0.7', 'freq' => 'monthly',
            'tr' => ['Van QR Menü Sistemi — Kahvaltı Salonları & Kafeler | menüiste', 'Van kahvaltı salonları, otlu peynirciler ve kafeler için QR menü: kalabalık kahvaltı masalarına hızlı sipariş, 5 dil, kalori-alerjen ve komisyonsuz sistem. Ücretsiz demo.'],
            'en' => ['Van QR Menu System — Breakfast Halls & Cafés | menüiste', 'QR menu for Van breakfast halls, herby-cheese makers and cafés: fast ordering for crowded breakfast tables, 5 languages, calorie-allergen info, no commission. Free demo.'],
            'faq' => [
                'tr' => [
                    ['Meşhur Van kahvaltısı QR menüde nasıl sunulur?', 'Van kahvaltısı onlarca çeşitten oluşan bir sofradır: otlu peynir, kavut, murtuğa, bal-kaymak, çeşit çeşit reçel. menüiste ile serpme Van kahvaltısını kişi başı fiyatıyla tek ürün olarak ekleyip içeriğini açıklamada listeler, ekstra tabakları ayrı kategoride sunarsınız. Turist her lezzeti fotoğraf ve açıklamayla tanır.'],
                    ['Kalabalık kahvaltı masalarında sipariş nasıl kolaylaşır?', 'Van kahvaltı salonlarında masalar çok kalabalık ve hızlı dönerdir. Onlarca kişilik masada tek tek sipariş almak yerine, müşteriler QR okutup ekstra çay, tabak ve içecekleri masadan ister; sipariş masa numarasıyla mutfağa düşer. Garsonlar kalabalıkta boğulmaz.'],
                    ['Otlu peynir ve yöresel ürünleri menüde öne çıkarır mıyım?', 'Evet. Van\'ın otlu peyniri ve yöresel lezzetleri turistin ilgisini çeker; bunları fotoğraf ve kısa açıklamayla öne çıkarır, isterseniz "yöresel" etiketiyle işaretlersiniz. Menüiste her ürüne etiket ve açıklama eklemenize olanak verir.'],
                    ['Van\'da QR menü kurmak için teknik bilgi gerekir mi?', 'Hayır. Panel adım adım yönlendirir; kağıt menü ya da kahvaltı listenizin fotoğrafını yükleyip yapay zekânın ürünleri çıkarmasını sağlarsınız. Kurulum ücreti ve komisyon yoktur (Standart 699 ₺/ay, Profesyonel 999 ₺/ay).'],
                ],
                'en' => [
                    ['How is the famous Van breakfast shown on a QR menu?', 'A Van breakfast is a spread of dozens of items: herby cheese (otlu peynir), kavut, murtuğa, honey-clotted cream and many jams. With menüiste you add the shared Van breakfast as a single per-person item and list its contents in the description, offering extra plates as a separate category. Tourists learn each item with a photo and note.'],
                    ['How does ordering get easier at crowded breakfast tables?', 'In Van breakfast halls, tables are very crowded and turn fast. Instead of taking orders one by one at a table of dozens, guests scan and request extra tea, plates and drinks from the table; orders reach the kitchen with the table number. Waiters are not overwhelmed by the crowd.'],
                    ['Can I feature herby cheese and local products on the menu?', 'Yes. Van\'s otlu peynir and local delicacies draw tourist interest; feature them with a photo and a short note and mark them with a "local" tag if you like. menüiste lets you add tags and descriptions to every item.'],
                    ['Do I need technical skills to set up a QR menu in Van?', 'No. The panel guides you step by step; upload a photo of your paper menu or breakfast list and let AI extract the items. There is no setup fee and no commission (Standard ₺699/mo, Professional ₺999/mo).'],
                ],
            ],
        ],
        '/konya-qr-menu' => [
            'view' => 'c-konya', 'en_url' => '/en/konya-qr-menu', 'type' => 'WebPage', 'prio' => '0.7', 'freq' => 'monthly',
            'tr' => ['Konya QR Menü Sistemi — Restoran & Kafeler | menüiste', 'Konya\'daki etli ekmek fırınları, fırın kebabı lokantaları ve kafeler için QR menü: masadan sipariş, turist için 5 dil, kalori-alerjen ve komisyonsuz sistem. Ücretsiz demo.'],
            'en' => ['Konya QR Menu System — Restaurants & Cafés | menüiste', 'QR menu for etli ekmek bakeries, oven-kebab restaurants and cafés in Konya: table ordering, 5 languages for tourists, calorie-allergen info, no commission. Free demo.'],
            'faq' => [
                'tr' => [
                    ['Etli ekmek ve fırın kebabı menüsünü QR ile nasıl sunarım?', 'Konya\'nın imzası etli ekmeği boyuna (yarım/tam) ve fırın kebabını porsiyona göre net fiyatlarla gösterir, yanına ayran ve turşuyu ekstra kalem olarak eklersiniz. menüiste her ürüne fotoğraf ve açıklama eklemenize olanak verir; uzun etli ekmek fotoğrafı iştah açar ve siparişi artırır.'],
                    ['Mevlana\'yı ziyaret eden turistlere menü kendi dilinde gösterilir mi?', 'Evet. Konya, Mevlana Türbesi ve Şeb-i Arus dönemiyle yerli-yabancı çok turist ağırlar. menüiste menünüzü Türkçe, İngilizce, Almanca, Rusça ve Arapça olmak üzere 5 dilde sunar; turist QR okuttuğunda menü telefonunun dilinde açılır ve etli ekmeği rahatça sipariş eder.'],
                    ['Kalabalık lokantalarda fırın kebabı servisi nasıl hızlanır?', 'Fırın kebabı fırından çıkınca sıcak servis edilir. Müşteriler QR okutup masadan sipariş verdiğinde sipariş masa numarasıyla mutfağa düşer; hazır olduğunda personel doğru masaya hızlıca ulaştırır. Bekleme ve karışıklık azalır.'],
                    ['Konya\'da QR menüye geçiş komisyon gerektirir mi?', 'Hayır. menüiste sipariş başına komisyon almaz; aylık sabit ücret ödersiniz (Standart 699 ₺, Profesyonel 999 ₺). Kurulum ücreti ve cihaz gerekmez, dilediğiniz zaman iptal edebilirsiniz.'],
                ],
                'en' => [
                    ['How do I present etli ekmek and oven-kebab with QR?', 'Show Konya\'s signature etli ekmek by size (half/full) and oven kebab by portion with clear prices, adding ayran and pickles as extra line items. menüiste lets you add a photo and note to each item; a photo of the long etli ekmek whets the appetite and lifts orders.'],
                    ['Is the menu shown to Mevlana visitors in their own language?', 'Yes. Konya hosts many local and foreign tourists thanks to the Mevlana Shrine and the Şeb-i Arus period. menüiste offers your menu in 5 languages — Turkish, English, German, Russian and Arabic — so when a tourist scans, the menu opens in their phone\'s language and they order etli ekmek with ease.'],
                    ['How does oven-kebab service speed up in busy eateries?', 'Oven kebab is served hot straight from the oven. When guests scan and order from the table, the order reaches the kitchen with the table number; when ready, staff deliver it to the right table quickly. Waits and mix-ups drop.'],
                    ['Does switching to a QR menu in Konya require commission?', 'No. menüiste takes no per-order commission; you pay a flat monthly fee (Standard ₺699, Professional ₺999). No setup fee or hardware needed, and you can cancel anytime.'],
                ],
            ],
        ],
        '/adana-qr-menu' => [
            'view' => 'c-adana', 'en_url' => '/en/adana-qr-menu', 'type' => 'WebPage', 'prio' => '0.7', 'freq' => 'monthly',
            'tr' => ['Adana QR Menü Sistemi — Kebapçı & Ocakbaşılar | menüiste', 'Adana kebapçıları ve ocakbaşıları için QR menü: acı derecesi ve porsiyon seçenekleri, şalgam-bici bici, masadan sipariş, kalori-alerjen ve komisyonsuz sistem. Ücretsiz demo.'],
            'en' => ['Adana QR Menu System — Kebab Houses & Grills | menüiste', 'QR menu for Adana kebab houses and ocakbaşı grills: spice-level and portion options, şalgam & bici bici, table ordering, calorie-allergen info, no commission. Free demo.'],
            'faq' => [
                'tr' => [
                    ['Adana kebapta acı derecesi ve porsiyonu menüde nasıl gösteririm?', 'Adana kebabı acılı, Urfa kebabı acısız olarak bilinir; müşteri porsiyon (tek/bir buçuk/duble) ve acı tercihini net görmek ister. menüiste ile her ürüne porsiyon ve acı seçeneklerini ayrı satır ya da açıklama olarak ekler, yanlış siparişi azaltırsınız. İmza kebabınızı fotoğrafla öne çıkarırsınız.'],
                    ['Şalgam, bici bici ve yöresel içecekleri menüye ekler miyim?', 'Evet. Adana sofrasının vazgeçilmezi şalgam, ezme, turşu ve tatlı bici bici ayrı kategorilerde sunulur. Turist bu lezzetleri tanımadığı için kısa açıklama eklemek siparişi artırır; menüiste her ürüne açıklama ve fotoğraf alanı verir.'],
                    ['Ocakbaşında kalabalık akşamlarda sipariş nasıl hızlanır?', 'Ocakbaşı akşamları kalabalık ve gürültülüdür. Müşteriler QR okutup masadan sipariş verir; ek porsiyon, salata ve içecekleri el kaldırmadan ister. Sipariş masa numarasıyla ocağa/mutfağa sesli bildirimle düşer, servis hızlanır.'],
                    ['Adana\'da QR menü komisyon alır mı, kurulumu zor mu?', 'Komisyon yoktur; aylık sabit ücret ödersiniz (Standart 699 ₺, Profesyonel 999 ₺). Kurulum kolaydır: menünüzün fotoğrafını yükleyip yapay zekânın ürün ve fiyatları çıkarmasını sağlar, QR kartlarını dakikalar içinde bastırırsınız.'],
                ],
                'en' => [
                    ['How do I show spice level and portion for Adana kebab?', 'Adana kebab is known as spicy and Urfa kebab as mild; guests want to see portion (single/one-and-a-half/double) and spice choice clearly. With menüiste you add portion and spice options as separate lines or notes per item, cutting wrong orders, and feature your signature kebab with a photo.'],
                    ['Can I add şalgam, bici bici and local drinks to the menu?', 'Yes. The staples of an Adana table — şalgam, ezme, pickles and the dessert bici bici — go in separate categories. Since tourists may not know these, a short description lifts orders; menüiste gives every item a description and photo field.'],
                    ['How does ordering speed up on busy grill evenings?', 'Ocakbaşı evenings are crowded and loud. Guests scan and order from the table, requesting extra portions, salads and drinks without raising a hand. The order drops to the grill/kitchen with the table number and a sound alert, speeding up service.'],
                    ['Does a QR menu in Adana take commission, and is setup hard?', 'There is no commission; you pay a flat monthly fee (Standard ₺699, Professional ₺999). Setup is easy: upload a photo of your menu, let AI extract items and prices and print QR cards in minutes.'],
                ],
            ],
        ],
        '/diyarbakir-qr-menu' => [
            'view' => 'c-diyarbakir', 'en_url' => '/en/diyarbakir-qr-menu', 'type' => 'WebPage', 'prio' => '0.7', 'freq' => 'monthly',
            'tr' => ['Diyarbakır QR Menü Sistemi — Restoran & Kafeler | menüiste', 'Diyarbakır kaburga dolması, ciğerci ve künefe-kadayıf salonları için QR menü: fotoğraflı menü, masadan sipariş, turist için 5 dil, kalori-alerjen. Komisyonsuz. Ücretsiz demo.'],
            'en' => ['Diyarbakır QR Menu System — Restaurants & Cafés | menüiste', 'QR menu for Diyarbakır kaburga dolması, liver grills and künefe-kadayıf houses: photo-rich menu, table ordering, 5 languages for tourists, calorie-allergen info. No commission. Free demo.'],
            'faq' => [
                'tr' => [
                    ['Kaburga dolması gibi yöresel yemekleri QR menüde nasıl tanıtırım?', 'Diyarbakır\'ın meşhur kaburga dolması, içli köfte ve meftune gibi yöresel yemekleri fotoğraf ve kısa açıklamayla sunarsınız; kaburga dolması genelde önceden sipariş ister, bunu açıklamada belirtebilirsiniz. menüiste her ürüne fotoğraf, açıklama ve etiket eklemenize olanak verir.'],
                    ['Ciğerci ve kahvaltı salonları için QR menü ne sağlar?', 'Diyarbakır ciğeri kahvaltıda meşhurdur; ciğer şiş, kaburga ve yanındaki soğan-maydanoz sunumunu porsiyonla net gösterir, çayı ve ekstraları ayrı kalemle eklersiniz. Kalabalık sabah servisinde müşteriler QR okutup masadan sipariş verir, garson yükü azalır.'],
                    ['Künefe ve kadayıfı menüde öne çıkarır mıyım?', 'Evet. Diyarbakır\'ın peynirli künefesi ve burma kadayıfı turistin en çok merak ettiği tatlılardır. Bunları fotoğrafla "yöresel tatlılar" kategorisinde öne çıkarır, menüyü 5 dilde sunarak surlar ve Hevsel bahçelerini gezen turiste kendi dilinde gösterirsiniz.'],
                    ['Diyarbakır\'da QR menü kurulumu ve maliyeti nasıl?', 'menüiste ile 15–30 dakikada yayına geçersiniz; kağıt menünüzün fotoğrafını yükleyip yapay zekânın ürünleri çıkarmasını sağlarsınız. Sipariş komisyonu yoktur; aylık sabit ücret ödersiniz (Standart 699 ₺, Profesyonel 999 ₺).'],
                ],
                'en' => [
                    ['How do I introduce local dishes like kaburga dolması on a QR menu?', 'Present Diyarbakır\'s famous kaburga dolması (stuffed ribs), içli köfte and meftune with photos and short notes; since kaburga dolması often needs pre-ordering, you can state that in the description. menüiste lets you add a photo, description and tag to every item.'],
                    ['What does a QR menu offer liver grills and breakfast halls?', 'Diyarbakır liver is famous at breakfast; show liver skewers, ribs and their onion-parsley service clearly by portion and add tea and extras as separate items. In the crowded morning service, guests scan and order from the table, cutting waiter load.'],
                    ['Can I feature künefe and kadayıf on the menu?', 'Yes. Diyarbakır\'s cheese künefe and burma kadayıf are the desserts tourists are most curious about. Feature them with photos in a "local desserts" category and, by offering the menu in 5 languages, show it in their own language to tourists visiting the city walls and Hevsel gardens.'],
                    ['How is QR menu setup and cost in Diyarbakır?', 'With menüiste you go live in 15–30 minutes; upload a photo of your paper menu and let AI extract the items. There is no order commission; you pay a flat monthly fee (Standard ₺699, Professional ₺999).'],
                ],
            ],
        ],
        '/blog' => [
            'view' => 'blog', 'en_url' => '/en/blog', 'type' => 'WebPage', 'nav' => 'blog', 'prio' => '0.8', 'freq' => 'weekly',
            'tr' => ['Blog — QR Menü Rehberleri | menüiste', 'QR menü, dijital menü yönetmeliği, kalori-alerjen zorunluluğu ve restoran dijitalleşmesi üzerine güncel rehberler ve ipuçları.'],
            'en' => ['Blog — QR Menu Guides | menüiste', 'Up-to-date guides and tips on QR menus, digital menu regulation, calorie-allergen requirements and restaurant digitalization.'],
        ],
    ];
}

// Blog yazıları kaydı (ayrı; /blog/{slug} ve /en/blog/{slug})
function blog_posts(): array {
    return [
        'qr-menu-zorunlu-mu-2026' => [
            'en_slug' => 'is-qr-menu-mandatory-2026', 'date' => '2026-01-08', 'view' => 'post-zorunluluk',
            'tr' => ['QR Menü Zorunlu mu? 2026 Yönetmeliği ve Restoranlar', 'Fiyat Etiketi Yönetmeliği ile QR menü zorunlu hale geldi mi? 2026\'da restoran ve kafeleri neler bekliyor, hangi bilgiler menüde olmalı? Net cevaplar.'],
            'en' => ['Is a QR Menu Mandatory? Türkiye\'s 2026 Regulation Explained', 'Did the Price Tag Regulation make QR menus mandatory? What awaits restaurants and cafés in 2026, and what must appear on the menu? Clear answers.'],
        ],
        'kalori-alerjen-zorunlulugu' => [
            'en_slug' => 'calorie-allergen-requirement', 'date' => '2026-02-05', 'view' => 'post-kalori',
            'tr' => ['Menülerde Kalori ve Alerjen Zorunluluğu: Restoranlar İçin Rehber', '1 Temmuz 2026 düzenlemesiyle menülerde kalori, besin değeri ve alerjen bilgisi nasıl gösterilmeli? Kapsam, tarihler ve QR ile uyum yolu.'],
            'en' => ['Calorie & Allergen Requirements on Menus: A Restaurant Guide', 'How to display calorie, nutrition and allergen info on menus under the 1 July 2026 rules? Scope, dates and the QR path to compliance.'],
        ],
        'en-iyi-qr-menu-nasil-secilir' => [
            'en_slug' => 'how-to-choose-qr-menu', 'date' => '2026-03-03', 'view' => 'post-secim',
            'tr' => ['En İyi QR Menü Sistemi Nasıl Seçilir? 8 Kriter', 'Restoranınız için QR menü seçerken nelere dikkat etmelisiniz? Sipariş, çok dil, yönetmelik uyumu, komisyon ve daha fazlası — 8 maddelik rehber.'],
            'en' => ['How to Choose the Best QR Menu System? 8 Criteria', 'What to look for when picking a QR menu for your restaurant? Ordering, multi-language, compliance, commissions and more — an 8-point guide.'],
        ],
        'masadan-siparis-avantajlari' => [
            'en_slug' => 'benefits-of-table-ordering', 'date' => '2026-03-20', 'view' => 'post-siparis',
            'tr' => ['Masadan QR ile Sipariş: Restoranlara 7 Somut Fayda', 'QR ile masadan sipariş almak servis hızını, sepet ortalamasını ve müşteri memnuniyetini nasıl artırır? Gerçek faydalar ve uygulama ipuçları.'],
            'en' => ['Table-Side QR Ordering: 7 Concrete Benefits for Restaurants', 'How does QR table ordering boost service speed, average check and guest satisfaction? Real benefits and practical tips.'],
        ],
    ];
}

// Bir sayfayı SEO layout içinde çiz
function render_site(string $view, string $lang, array $meta, array $extra = []): void {
    $t = fn(string $k): string => SITE_UI[$lang][$k] ?? SITE_UI['tr'][$k] ?? $k;
    extract($extra, EXTR_SKIP);
    require VIEW_DIR . '/site/_layout.php';
}
