<?php
declare(strict_types=1);

define('BASE_DIR', dirname(__DIR__));
define('PUBLIC_DIR', BASE_DIR . '/public');
define('UPLOAD_DIR', PUBLIC_DIR . '/uploads');
define('VIEW_DIR', __DIR__ . '/views');

// .env yükleyici: KEY=VALUE satırlarını ortam değişkenine aktarır (mevcut değerleri ezmez)
if (is_readable(BASE_DIR . '/.env')) {
    foreach ((array)file(BASE_DIR . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $__l) {
        if (preg_match('/^\s*(?:export\s+)?([A-Z0-9_]+)\s*=\s*["\']?(.*?)["\']?\s*$/', (string)$__l, $__m) && getenv($__m[1]) === false) {
            putenv($__m[1] . '=' . $__m[2]);
        }
    }
}
$__pu = getenv('PUBLIC_URL');
if (!$__pu && !empty($_SERVER['HTTP_HOST'])) {
    $__scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $__pu = $__scheme . '://' . $_SERVER['HTTP_HOST'];
}
define('PUBLIC_URL', $__pu ?: 'http://localhost:4580');

date_default_timezone_set('Europe/Istanbul');
require __DIR__ . '/vendor/autoload.php';

// Oturum ömrü: 7 gün. Cookie + sunucu tarafı GC birlikte ayarlanır ki
// giriş yapan işletme sahibi erken düşmesin (aksi halde GC varsayılanı ~24 dk olabilir).
ini_set('session.gc_maxlifetime', (string)(60 * 60 * 24 * 7));
session_set_cookie_params(['lifetime' => 60 * 60 * 24 * 7, 'httponly' => true, 'samesite' => 'Lax']);
session_name('menuiste');
session_start();

// Desteklenen diller (kod => [ad, bayrak])
const LANGS = [
    'tr' => ['Türkçe'],
    'en' => ['English'],
    'de' => ['Deutsch'],
    'ru' => ['Русский'],
    'ar' => ['العربية'],
];

// Menü arayüzü sözlüğü (müşteri tarafı statik metinler)
const UI = [
    'tr' => ['sold_out' => 'Tükendi', 'my_orders' => 'Siparişlerim', 'order_cancelled' => 'İptal edildi', 'pick_table' => 'Masa seçin', 'search' => 'ürün içinde arayın…', 'items' => 'ürün', 'no_result' => 'Sonuç bulunamadı', 'try_again' => 'Farklı bir arama deneyin.', 'add' => 'Sepete ekle', 'cart' => 'Sepetim', 'order' => 'Sipariş Ver', 'order_note' => 'Sipariş notu (isteğe bağlı)', 'total' => 'Toplam', 'table' => 'Masa', 'call_waiter' => 'Garson Çağır', 'ask_bill' => 'Hesap İste', 'order_received' => 'Siparişiniz alındı!', 'order_preparing' => 'Hazırlanıyor', 'order_done' => 'Servis edildi', 'order_new' => 'Alındı', 'order_track' => 'Sipariş durumu', 'called' => 'Garson çağrıldı ✓', 'bill_asked' => 'Hesap istendi ✓', 'empty_cart' => 'Sepetiniz boş', 'menu_soon' => 'Menü hazırlanıyor…', 'welcome' => 'Hoş geldiniz', 'start' => 'Menüyü Görüntüle', 'wifi_copied' => 'Kopyalandı ✓', 'qty' => 'adet', 'preparing_msg' => 'Siparişiniz mutfağa iletildi.', 'nutrition' => 'Besin Değerleri', 'calories' => 'Kalori', 'protein' => 'Protein', 'carbs' => 'Karbonhidrat', 'fat' => 'Yağ', 'ingredients' => 'İçindekiler', 'allergens' => 'Alerjenler', 'contains' => 'İçerir', 'kcal' => 'kcal', 'rate_order' => 'Deneyiminizi puanlayın', 'rate_thanks' => 'Teşekkürler!', 'rate_google' => "Bizi Google'da da değerlendirir misiniz?", 'rate_google_btn' => "Google'da Değerlendir", 'rate_comment' => 'Görüşünüz (isteğe bağlı)', 'rate_sorry' => 'Geri bildiriminiz için teşekkürler, ekibimizle paylaşıyoruz.', 'rate_send' => 'Gönder', 'goes_well' => 'Yanında iyi gider', 'tip' => 'Bahşiş bırak'],
    'en' => ['sold_out' => 'Sold out', 'my_orders' => 'My Orders', 'order_cancelled' => 'Cancelled', 'pick_table' => 'Select your table', 'search' => 'search the menu…', 'items' => 'items', 'no_result' => 'No results', 'try_again' => 'Try a different search.', 'add' => 'Add to order', 'cart' => 'My Order', 'order' => 'Place Order', 'order_note' => 'Order note (optional)', 'total' => 'Total', 'table' => 'Table', 'call_waiter' => 'Call Waiter', 'ask_bill' => 'Request Bill', 'order_received' => 'Order received!', 'order_preparing' => 'Preparing', 'order_done' => 'Served', 'order_new' => 'Received', 'order_track' => 'Order status', 'called' => 'Waiter called ✓', 'bill_asked' => 'Bill requested ✓', 'empty_cart' => 'Your order is empty', 'menu_soon' => 'Menu coming soon…', 'welcome' => 'Welcome', 'start' => 'View Menu', 'wifi_copied' => 'Copied ✓', 'qty' => 'pcs', 'preparing_msg' => 'Your order has been sent to the kitchen.', 'nutrition' => 'Nutrition facts', 'calories' => 'Calories', 'protein' => 'Protein', 'carbs' => 'Carbs', 'fat' => 'Fat', 'ingredients' => 'Ingredients', 'allergens' => 'Allergens', 'contains' => 'Contains', 'kcal' => 'kcal', 'rate_order' => 'Rate your experience', 'rate_thanks' => 'Thank you!', 'rate_google' => 'Would you also rate us on Google?', 'rate_google_btn' => 'Rate on Google', 'rate_comment' => 'Your feedback (optional)', 'rate_sorry' => 'Thank you for your feedback, we are sharing it with our team.', 'rate_send' => 'Send', 'goes_well' => 'Goes well with it', 'tip' => 'Leave a tip'],
    'de' => ['sold_out' => 'Ausverkauft', 'my_orders' => 'Meine Bestellungen', 'order_cancelled' => 'Storniert', 'pick_table' => 'Tisch wählen', 'search' => 'Speisekarte durchsuchen…', 'items' => 'Artikel', 'no_result' => 'Keine Ergebnisse', 'try_again' => 'Versuchen Sie eine andere Suche.', 'add' => 'Hinzufügen', 'cart' => 'Meine Bestellung', 'order' => 'Bestellen', 'order_note' => 'Anmerkung (optional)', 'total' => 'Gesamt', 'table' => 'Tisch', 'call_waiter' => 'Kellner rufen', 'ask_bill' => 'Rechnung anfordern', 'order_received' => 'Bestellung erhalten!', 'order_preparing' => 'In Zubereitung', 'order_done' => 'Serviert', 'order_new' => 'Erhalten', 'order_track' => 'Bestellstatus', 'called' => 'Kellner gerufen ✓', 'bill_asked' => 'Rechnung angefordert ✓', 'empty_cart' => 'Ihre Bestellung ist leer', 'menu_soon' => 'Speisekarte folgt in Kürze…', 'welcome' => 'Willkommen', 'start' => 'Speisekarte ansehen', 'wifi_copied' => 'Kopiert ✓', 'qty' => 'Stk.', 'preparing_msg' => 'Ihre Bestellung wurde an die Küche gesendet.', 'nutrition' => 'Nährwerte', 'calories' => 'Kalorien', 'protein' => 'Protein', 'carbs' => 'Kohlenhydrate', 'fat' => 'Fett', 'ingredients' => 'Zutaten', 'allergens' => 'Allergene', 'contains' => 'Enthält', 'kcal' => 'kcal', 'rate_order' => 'Bewerten Sie Ihr Erlebnis', 'rate_thanks' => 'Danke!', 'rate_google' => 'Bewerten Sie uns auch auf Google?', 'rate_google_btn' => 'Auf Google bewerten', 'rate_comment' => 'Ihr Feedback (optional)', 'rate_sorry' => 'Vielen Dank für Ihr Feedback, wir teilen es mit unserem Team.', 'rate_send' => 'Senden', 'goes_well' => 'Passt gut dazu', 'tip' => 'Trinkgeld geben'],
    'ru' => ['sold_out' => 'Закончилось', 'my_orders' => 'Мои заказы', 'order_cancelled' => 'Отменён', 'pick_table' => 'Выберите стол', 'search' => 'поиск по меню…', 'items' => 'позиций', 'no_result' => 'Ничего не найдено', 'try_again' => 'Попробуйте другой запрос.', 'add' => 'Добавить', 'cart' => 'Мой заказ', 'order' => 'Заказать', 'order_note' => 'Комментарий (необязательно)', 'total' => 'Итого', 'table' => 'Стол', 'call_waiter' => 'Позвать официанта', 'ask_bill' => 'Попросить счёт', 'order_received' => 'Заказ принят!', 'order_preparing' => 'Готовится', 'order_done' => 'Подано', 'order_new' => 'Принят', 'order_track' => 'Статус заказа', 'called' => 'Официант вызван ✓', 'bill_asked' => 'Счёт запрошен ✓', 'empty_cart' => 'Ваш заказ пуст', 'menu_soon' => 'Меню скоро появится…', 'welcome' => 'Добро пожаловать', 'start' => 'Открыть меню', 'wifi_copied' => 'Скопировано ✓', 'qty' => 'шт.', 'preparing_msg' => 'Ваш заказ отправлен на кухню.', 'nutrition' => 'Пищевая ценность', 'calories' => 'Калории', 'protein' => 'Белки', 'carbs' => 'Углеводы', 'fat' => 'Жиры', 'ingredients' => 'Состав', 'allergens' => 'Аллергены', 'contains' => 'Содержит', 'kcal' => 'ккал', 'rate_order' => 'Оцените ваш заказ', 'rate_thanks' => 'Спасибо!', 'rate_google' => 'Оцените нас в Google?', 'rate_google_btn' => 'Оценить в Google', 'rate_comment' => 'Ваш отзыв (необязательно)', 'rate_sorry' => 'Спасибо за ваш отзыв, мы передадим его нашей команде.', 'rate_send' => 'Отправить', 'goes_well' => 'Отлично сочетается', 'tip' => 'Оставить чаевые'],
    'ar' => ['sold_out' => 'نفدت الكمية', 'my_orders' => 'طلباتي', 'order_cancelled' => 'أُلغي', 'pick_table' => 'اختر الطاولة', 'search' => 'ابحث في القائمة…', 'items' => 'صنف', 'no_result' => 'لا توجد نتائج', 'try_again' => 'جرّب بحثًا مختلفًا.', 'add' => 'أضِف', 'cart' => 'طلبي', 'order' => 'إرسال الطلب', 'order_note' => 'ملاحظة (اختياري)', 'total' => 'المجموع', 'table' => 'طاولة', 'call_waiter' => 'استدعاء النادل', 'ask_bill' => 'طلب الحساب', 'order_received' => 'تم استلام طلبك!', 'order_preparing' => 'قيد التحضير', 'order_done' => 'تم التقديم', 'order_new' => 'مستلم', 'order_track' => 'حالة الطلب', 'called' => 'تم استدعاء النادل ✓', 'bill_asked' => 'تم طلب الحساب ✓', 'empty_cart' => 'طلبك فارغ', 'menu_soon' => 'القائمة قريبًا…', 'welcome' => 'أهلاً وسهلاً', 'start' => 'عرض القائمة', 'wifi_copied' => 'تم النسخ ✓', 'qty' => 'قطعة', 'preparing_msg' => 'تم إرسال طلبك إلى المطبخ.', 'nutrition' => 'القيم الغذائية', 'calories' => 'سعرات', 'protein' => 'بروتين', 'carbs' => 'كربوهيدرات', 'fat' => 'دهون', 'ingredients' => 'المكونات', 'allergens' => 'مسببات الحساسية', 'contains' => 'يحتوي على', 'kcal' => 'kcal', 'rate_order' => 'قيّم تجربتك', 'rate_thanks' => 'شكرًا لك!', 'rate_google' => 'قيّمنا على Google أيضًا؟', 'rate_google_btn' => 'قيّم على Google', 'rate_comment' => 'ملاحظاتك (اختياري)', 'rate_sorry' => 'شكرًا لملاحظاتك، سنشاركها مع فريقنا.', 'rate_send' => 'إرسال', 'goes_well' => 'يتناسب معه', 'tip' => 'اترك بقشيشًا'],
];


// ---------- Ürün etiketleri (alerjen / diyet) ----------
const PRODUCT_TAGS = ['vegan', 'vejetaryen', 'glutensiz', 'acili', 'laktozsuz', 'findik'];

// Etiket sözlüğü: anahtar => [emoji, tr, en, de, ru, ar]
const TAG_LABELS = [
    'vegan'      => ['tr' => 'Vegan',          'en' => 'Vegan',          'de' => 'Vegan',            'ru' => 'Веганское',        'ar' => 'نباتي صِرف'],
    'vejetaryen' => ['tr' => 'Vejetaryen',     'en' => 'Vegetarian',     'de' => 'Vegetarisch',      'ru' => 'Вегетарианское',   'ar' => 'نباتي'],
    'glutensiz'  => ['tr' => 'Glutensiz',      'en' => 'Gluten-free',    'de' => 'Glutenfrei',       'ru' => 'Без глютена',      'ar' => 'خالٍ من الغلوتين'],
    'acili'      => ['tr' => 'Acılı',          'en' => 'Spicy',          'de' => 'Scharf',           'ru' => 'Острое',           'ar' => 'حار'],
    'laktozsuz'  => ['tr' => 'Laktozsuz',      'en' => 'Lactose-free',   'de' => 'Laktosefrei',      'ru' => 'Без лактозы',      'ar' => 'خالٍ من اللاكتوز'],
    'findik'     => ['tr' => 'Kuruyemiş içerir', 'en' => 'Contains nuts', 'de' => 'Enthält Nüsse',   'ru' => 'Содержит орехи',   'ar' => 'يحتوي على مكسرات'],
];

// ---------- Alerjenler (yönetmelik: alerjen beyanı) ----------
const ALLERGENS = ['gluten', 'sut', 'yumurta', 'findik', 'soya', 'balik', 'kabuklu', 'susam', 'hardal', 'kereviz'];

// Alerjen sözlüğü: anahtar => [tr, en, de, ru, ar]
const ALLERGEN_LABELS = [
    'gluten'  => ['tr' => 'Gluten',                  'en' => 'Gluten',    'de' => 'Gluten',          'ru' => 'Глютен',           'ar' => 'غلوتين'],
    'sut'     => ['tr' => 'Süt',                     'en' => 'Milk',      'de' => 'Milch',           'ru' => 'Молоко',           'ar' => 'حليب'],
    'yumurta' => ['tr' => 'Yumurta',                 'en' => 'Egg',       'de' => 'Ei',              'ru' => 'Яйцо',             'ar' => 'بيض'],
    'findik'  => ['tr' => 'Sert kabuklu yemiş',      'en' => 'Tree nuts', 'de' => 'Schalenfrüchte',  'ru' => 'Орехи',            'ar' => 'مكسرات'],
    'soya'    => ['tr' => 'Soya',                    'en' => 'Soy',       'de' => 'Soja',            'ru' => 'Соя',              'ar' => 'صويا'],
    'balik'   => ['tr' => 'Balık',                   'en' => 'Fish',      'de' => 'Fisch',           'ru' => 'Рыба',             'ar' => 'سمك'],
    'kabuklu' => ['tr' => 'Kabuklu deniz ürünü',     'en' => 'Shellfish', 'de' => 'Schalentiere',    'ru' => 'Моллюски',         'ar' => 'محار'],
    'susam'   => ['tr' => 'Susam',                   'en' => 'Sesame',    'de' => 'Sesam',           'ru' => 'Кунжут',           'ar' => 'سمسم'],
    'hardal'  => ['tr' => 'Hardal',                  'en' => 'Mustard',   'de' => 'Senf',            'ru' => 'Горчица',          'ar' => 'خردل'],
    'kereviz' => ['tr' => 'Kereviz',                 'en' => 'Celery',    'de' => 'Sellerie',        'ru' => 'Сельдерей',        'ar' => 'كرفس'],
];

function allergen_label(string $key, string $lang): string {
    return ALLERGEN_LABELS[$key][$lang] ?? ALLERGEN_LABELS[$key]['tr'] ?? $key;
}
// Virgüllü alerjen dizgesi → geçerli anahtar listesi
function allergens_parse(?string $allergens): array {
    return array_values(array_intersect(array_filter(array_map('trim', explode(',', (string)$allergens))), ALLERGENS));
}

// Rozet sözlüğü: anahtar => [tr, en, de, ru, ar]
const BADGE_LABELS = [
    'chef'       => ['tr' => 'Şefin Önerisi', 'en' => "Chef's Pick", 'de' => 'Empfehlung des Chefs', 'ru' => 'Выбор шефа',  'ar' => 'اختيار الشيف'],
    'new'        => ['tr' => 'Yeni',          'en' => 'New',         'de' => 'Neu',                  'ru' => 'Новинка',     'ar' => 'جديد'],
    'bestseller' => ['tr' => 'Çok Satan',     'en' => 'Bestseller',  'de' => 'Bestseller',           'ru' => 'Хит продаж',  'ar' => 'الأكثر مبيعًا'],
];

function tag_icon(string $tag): string { return tag_icon_svg($tag); }
// Etiket ikonu — inline SVG (lucide çizgi stili; emoji yerine her cihazda aynı)
function tag_icon_svg(string $tag, int $s = 13): string {
    $paths = [
        'vegan'      => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>',
        'vejetaryen' => '<path d="M7 20h10"/><path d="M10 20c5.5-2.5.8-6.4 3-10"/><path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8z"/><path d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2z"/>',
        'glutensiz'  => '<path d="m2 22 10-10"/><path d="m16 8-1.17 1.17"/><path d="M3.47 12.53 5 11l1.53 1.53a3.5 3.5 0 0 1 0 4.94L5 19l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z"/><path d="m8 8-.53.53a3.5 3.5 0 0 0 0 4.94L9 15l1.53-1.53c.28-.28.5-.6.67-.94"/><path d="M10.91 5.26c.15-.26.34-.51.56-.73L13 3l1.53 1.53a3.5 3.5 0 0 1 .28 4.62"/><path d="M20 2h2v2a4 4 0 0 1-4 4h-2V6a4 4 0 0 1 4-4Z"/><path d="M11.47 17.47 13 19l-1.53 1.53a3.5 3.5 0 0 1-4.94 0L5 19l1.53-1.53a3.5 3.5 0 0 1 4.94 0Z"/><path d="m16 16-.53.53a3.5 3.5 0 0 1-4.94 0L9 15l1.53-1.53a3.49 3.49 0 0 1 .94-.67"/><path d="M18.74 13.09c.26-.15.51-.34.73-.56L21 11l-1.53-1.53a3.5 3.5 0 0 0-4.62-.28"/><line x1="2" x2="22" y1="2" y2="22"/>',
        'acili'      => '<path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/>',
        'laktozsuz'  => '<path d="M8 2h8"/><path d="M9 2v1.343M15 2v2.789a4 4 0 0 0 .672 2.219l.656.984a4 4 0 0 1 .672 2.22v1.131M7.8 7.8l-.128.192A4 4 0 0 0 7 10.212V20a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-3"/><path d="M7 15a6.47 6.47 0 0 1 5 0 6.472 6.472 0 0 0 3.435.435"/><line x1="2" x2="22" y1="2" y2="22"/>',
        'findik'     => '<path d="M12 4V2"/><path d="M5 10v4a7.004 7.004 0 0 0 5.277 6.787c.412.104.802.292 1.102.592L12 22l.621-.621c.3-.3.69-.488 1.102-.592A7.003 7.003 0 0 0 19 14v-4"/><path d="M12 4C8 4 4.5 6 4 8c-.243.97-.919 1.952-2 3 1.31-.082 1.972-.29 3-1 .54.92.982 1.356 2 2 1.452-.647 1.954-1.098 2.5-2 .595.995 1.151 1.427 2.5 2 1.31-.621 1.862-1.058 2.5-2 .629.977 1.162 1.423 2.5 2 1.209-.548 1.68-.967 2-2 1.032.916 1.683 1.157 3 1-1.297-1.036-1.758-2.03-2-3-.5-2-4-4-8-4Z"/>',
    ];
    $d = $paths[$tag] ?? '<circle cx="12" cy="12" r="9"/>';
    return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex:none;vertical-align:-2px" aria-hidden="true">' . $d . '</svg>';
}

function tag_label(string $tag, string $lang): string {
    return TAG_LABELS[$tag][$lang] ?? TAG_LABELS[$tag]['tr'] ?? $tag;
}
function badge_label(string $badge, string $lang): string {
    return BADGE_LABELS[$badge][$lang] ?? BADGE_LABELS[$badge]['tr'] ?? $badge;
}
// Virgüllü etiket dizgesi → geçerli anahtar listesi
function product_tags_parse(?string $tags): array {
    return array_values(array_intersect(array_filter(array_map('trim', explode(',', (string)$tags))), PRODUCT_TAGS));
}
// ---------- Ürün seçenekleri (porsiyon varyantı / ekstralar) ----------
// Saklama biçimi (products.options TEXT, JSON):
// [{"group":"Porsiyon","type":"single","items":[{"name":"Normal","diff":0},{"name":"1.5 Porsiyon","diff":80}]}, ...]
// type: single (tek seçim, fark ± olabilir) | multi (çoklu seçim, fark eklenir)
const PRODUCT_OPT_MAX_GROUPS = 4;
const PRODUCT_OPT_MAX_ITEMS = 8;

// JSON dizgesi → doğrulanmış/normalize edilmiş grup listesi (bozuksa boş dizi).
// Sınırlar: en fazla 4 grup, grup adı ≤40, grup başına en fazla 8 seçenek,
// seçenek adı ≤40, diff sayı (multi'de negatif fark 0'a sabitlenir).
function product_options_parse(?string $json): array {
    $data = json_decode((string)$json, true);
    if (!is_array($data)) return [];
    $out = [];
    foreach ($data as $g) {
        if (count($out) >= PRODUCT_OPT_MAX_GROUPS) break;
        if (!is_array($g)) continue;
        $name = mb_substr(trim((string)($g['group'] ?? '')), 0, 40);
        $type = (string)($g['type'] ?? '');
        if ($name === '' || !in_array($type, ['single', 'multi'], true)) continue;
        $items = [];
        $seen = [];
        foreach ((array)($g['items'] ?? []) as $it) {
            if (count($items) >= PRODUCT_OPT_MAX_ITEMS) break;
            if (!is_array($it)) continue;
            $iname = mb_substr(trim((string)($it['name'] ?? '')), 0, 40);
            if ($iname === '' || isset($seen[$iname])) continue;
            $diff = (float)str_replace(',', '.', (string)($it['diff'] ?? 0));
            if (!is_finite($diff)) $diff = 0.0;
            if ($type === 'multi' && $diff < 0) $diff = 0.0; // negatif fark yalnız tek seçimde
            $seen[$iname] = true;
            $items[] = ['name' => $iname, 'diff' => round($diff, 2)];
        }
        if (!$items) continue;
        $out[] = ['group' => $name, 'type' => $type, 'items' => $items];
    }
    return $out;
}

// Formdan gelen JSON'u doğrulayıp saklanacak normalize JSON'a çevirir ('' = seçenek yok)
function product_options_normalize(?string $json): string {
    $groups = product_options_parse($json);
    return $groups ? json_encode($groups, JSON_UNESCAPED_UNICODE) : '';
}

// Müşterinin gönderdiği seçimleri ([['g'=>grup,'n'=>ad], ...]) ürünün seçenek tanımına
// göre doğrular; birim fiyat farkı + özet döndürür. Tanımda olmayan seçimler yok sayılır;
// single grupta en fazla 1 seçim kabul edilir (fazlası atlanır).
function product_options_apply(array $groups, array $picked): array {
    $diff = 0.0;
    $names = [];
    foreach ($groups as $g) {
        $taken = 0;
        foreach ((array)$g['items'] as $it) {
            foreach ($picked as $sel) {
                if (!is_array($sel)) continue;
                if ((string)($sel['g'] ?? '') !== $g['group'] || (string)($sel['n'] ?? '') !== $it['name']) continue;
                if ($g['type'] === 'single' && $taken >= 1) continue 2; // tek seçim: ilki geçerli
                $taken++;
                $diff += (float)$it['diff'];
                $names[] = $it['name'];
                break; // aynı seçenek bir kez sayılır
            }
        }
    }
    return ['diff' => round($diff, 2), 'summary' => implode(', ', $names), 'count' => count($names)];
}

// Virgüllü "yanında iyi gider" ürün id dizgesi → pozitif, tekil id listesi (en fazla 3)
function pair_ids_parse(?string $ids): array {
    $out = [];
    foreach (explode(',', (string)$ids) as $v) {
        $v = (int)trim($v);
        if ($v > 0 && !in_array($v, $out, true)) $out[] = $v;
    }
    return array_slice($out, 0, 3);
}

// Marka amblemi — turuncu karo + "m" (favicon ile aynı). Wordmark yanına gelir.
function brand_mark(int $s = 22): string {
    // Platform logosu: terracotta yuvarlak kutu içinde çatal-bıçak (lucide "utensils").
    // Admin panelindeki logo ile birebir aynı — tüm sitede tutarlı görünür.
    return '<svg class="brand-mark" width="' . $s . '" height="' . $s . '" viewBox="0 0 64 64" style="flex:none;display:inline-block;vertical-align:middle" aria-hidden="true">'
        . '<rect width="64" height="64" rx="15" fill="#c2410c"/>'
        . '<g transform="translate(17 17) scale(1.25)" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">'
        . '<path d="M3 2v7c0 1.1.9 2 2 2h2c1.1 0 2-.9 2-2V2"/>'
        . '<path d="M7 2v20"/>'
        . '<path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/>'
        . '</g></svg>';
}

// Dil bayrağı — emoji yerine inline SVG (her cihazda aynı görünür)
function flag_svg(string $code, int $w = 18): string {
    $h = (int)round($w * 0.7);
    $r = 'rx="2"';
    $svg = match ($code) {
        'tr' => '<rect width="24" height="17" fill="#E30A17" ' . $r . '/><circle cx="9.5" cy="8.5" r="4.2" fill="#fff"/><circle cx="10.6" cy="8.5" r="3.4" fill="#E30A17"/><path fill="#fff" d="m14.7 8.5 2.6.85-1.6-2.2v2.7l1.6-2.2z"/>',
        'en' => '<rect width="24" height="17" fill="#012169" ' . $r . '/><path stroke="#fff" stroke-width="2.6" d="M0 0l24 17M24 0L0 17"/><path stroke="#C8102E" stroke-width="1.2" d="M0 0l24 17M24 0L0 17"/><path stroke="#fff" stroke-width="4.4" d="M12 0v17M0 8.5h24"/><path stroke="#C8102E" stroke-width="2.6" d="M12 0v17M0 8.5h24"/>',
        'de' => '<rect width="24" height="17" fill="#000" ' . $r . '/><rect y="5.7" width="24" height="5.6" fill="#DD0000"/><rect y="11.3" width="24" height="5.7" fill="#FFCE00" rx="0"/>',
        'ru' => '<rect width="24" height="17" fill="#fff" ' . $r . '/><rect y="5.7" width="24" height="5.6" fill="#0039A6"/><rect y="11.3" width="24" height="5.7" fill="#D52B1E"/>',
        'ar' => '<rect width="24" height="17" fill="#165d31" ' . $r . '/><rect x="4" y="7" width="16" height="1.6" fill="#fff" rx=".8"/><path fill="#fff" d="M5 10.5h14l-1.2 1.4H6.2z"/>',
        default => '<rect width="24" height="17" fill="#94a3b8" ' . $r . '/>',
    };
    return '<svg width="' . $w . '" height="' . $h . '" viewBox="0 0 24 17" style="border-radius:2px;flex:none;box-shadow:0 0 0 1px rgb(0 0 0 / .08)" aria-hidden="true">' . $svg . '</svg>';
}

function ui(string $lang, string $key): string {
    return UI[$lang][$key] ?? UI['tr'][$key] ?? $key;
}

// ---------- Veritabanı ----------
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO('sqlite:' . BASE_DIR . '/data/menuiste.db');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->exec('PRAGMA journal_mode = WAL');
        $pdo->exec('PRAGMA foreign_keys = ON');
    }
    return $pdo;
}

// ---------- Yardımcılar ----------
function e(?string $v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function redirect(string $to): never { header('Location: ' . $to, true, 302); exit; }
function json_out(mixed $data, int $code = 200): never {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
function view(string $name, array $vars = []): void {
    extract($vars, EXTR_SKIP);
    require VIEW_DIR . '/' . $name . '.php';
}
function parse_price(mixed $v): float { return (float)str_replace(',', '.', trim((string)$v)); }
function tl(float $v): string {
    $f = number_format($v, 2, ',', '.');
    return str_ends_with($f, ',00') ? substr($f, 0, -3) : $f;
}

// ---------- Güvenlik: CSRF ----------
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_check(?string $t): bool {
    return is_string($t) && $t !== '' && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $t);
}
function csrf_field(): string {
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}
// POST rotaları için zorunlu CSRF denetimi — token $_POST['csrf'] veya X-CSRF başlığından
// okunur; geçmezse 403 verip çıkar (fetch/JSON isteklerine JSON, formlara kısa HTML sayfa).
function csrf_require(bool $json = false): void {
    $t = $_POST['csrf'] ?? ($_SERVER['HTTP_X_CSRF'] ?? '');
    if (csrf_check(is_string($t) ? $t : null)) return;
    $wantsJson = $json
        || str_contains((string)($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json')
        || str_contains((string)($_SERVER['CONTENT_TYPE'] ?? ''), 'application/json');
    if ($wantsJson) json_out(['ok' => false, 'error' => 'csrf'], 403);
    http_response_code(403);
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html lang="tr"><head><meta charset="UTF-8"><title>403 — Güvenlik doğrulaması</title></head>'
        . '<body style="font-family:system-ui,sans-serif;padding:48px 20px;text-align:center;color:#1f2128">'
        . '<h1 style="font-size:22px">Güvenlik doğrulaması başarısız (403)</h1>'
        . '<p style="color:#666">Oturum doğrulama kodu (CSRF) eksik veya geçersiz. Lütfen sayfayı yenileyip tekrar deneyin.</p>'
        . '<p><a href="javascript:history.back()" style="color:#c2410c">← Geri dön</a></p></body></html>';
    exit;
}

// ---------- Güvenlik: şifre hash ----------
// Değer bilinen bir password_hash() çıktısı değilse (düz metinse) true döner.
function password_needs_hash(string $v): bool {
    return $v !== '' && (password_get_info($v)['algo'] ?? null) === null;
}
// Restoran şifresi doğrulama — kademeli geçiş: hash ise password_verify;
// düz metinse karşılaştır ve doğruysa anında BCRYPT hash'e çevirip DB'ye yaz.
function restaurant_verify_password(array $rest, string $pw): bool {
    $stored = (string)($rest['password'] ?? '');
    if ($stored === '' || $pw === '') return false;
    if (!password_needs_hash($stored)) return password_verify($pw, $stored);
    if (!hash_equals($stored, $pw)) return false;
    db()->prepare('UPDATE restaurants SET password = ? WHERE id = ?')
        ->execute([password_hash($pw, PASSWORD_BCRYPT), (int)$rest['id']]);
    return true;
}

// ---------- Güvenlik: giriş deneme kilidi (session tabanlı) ----------
const LOGIN_MAX_FAILS = 5;      // bu kadar başarısız denemede…
const LOGIN_LOCK_SECONDS = 600; // …10 dk kilit
// Giriş denenebilir mi? Kilitliyse false (kilit süresi dolunca otomatik açılır).
function login_guard(string $key): bool {
    $g = $_SESSION['login_guard'][$key] ?? null;
    if (!$g || (int)($g['count'] ?? 0) < LOGIN_MAX_FAILS) return true;
    if (time() - (int)($g['ts'] ?? 0) < LOGIN_LOCK_SECONDS) return false;
    unset($_SESSION['login_guard'][$key]); // kilit süresi doldu — sayaç sıfırlanır
    return true;
}
function login_fail(string $key): void {
    $g = $_SESSION['login_guard'][$key] ?? ['count' => 0];
    $_SESSION['login_guard'][$key] = ['count' => (int)($g['count'] ?? 0) + 1, 'ts' => time()];
}
function login_ok(string $key): void {
    unset($_SESSION['login_guard'][$key]);
}

// ---------- Platform ayarları ----------
function setting_get(string $key): string {
    $st = db()->prepare('SELECT value FROM settings WHERE key = ?');
    $st->execute([$key]);
    $v = $st->fetchColumn();
    return $v === false ? '' : (string)$v;
}
function setting_set(string $key, string $value): void {
    db()->prepare('INSERT INTO settings (key, value) VALUES (?, ?)
        ON CONFLICT(key) DO UPDATE SET value = excluded.value')->execute([$key, $value]);
}

// Telefonu wa.me formatına çevir: yalnızca rakamlar; başında 0 varsa 90 ile değiştir,
// zaten 90/+90 ile başlıyorsa koru, aksi halde başına 90 ekle. Boşsa '' döner.
function wa_number(string $phone): string {
    $d = preg_replace('/\D+/', '', $phone);
    if ($d === '') return '';
    if (str_starts_with($d, '90')) return $d;
    if (str_starts_with($d, '0')) return '90' . substr($d, 1);
    return '90' . $d;
}

// ---------- Restoranlar ----------
function restaurant_by_slug(string $slug): ?array {
    $st = db()->prepare('SELECT * FROM restaurants WHERE slug = ?');
    $st->execute([$slug]);
    return $st->fetch() ?: null;
}
function restaurant_get(int $id): ?array {
    $st = db()->prepare('SELECT * FROM restaurants WHERE id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}
function restaurants_all(): array {
    return db()->query('SELECT * FROM restaurants ORDER BY id')->fetchAll();
}
function restaurant_create(string $slug, string $name, string $password): int {
    // Şifre daima hash'lenerek saklanır (düz metin yalnız oluşturana bir defalık gösterilir)
    if (password_needs_hash($password)) $password = password_hash($password, PASSWORD_BCRYPT);
    db()->prepare("INSERT INTO restaurants (slug, name, password, theme_color) VALUES (?, ?, ?, '#c2410c')")
        ->execute([$slug, $name, $password]);
    return (int)db()->lastInsertId();
}
function restaurant_update(int $id, array $fields): void {
    $allowed = ['name', 'tagline', 'logo', 'currency', 'phone', 'email', 'address', 'instagram', 'wifi',
        'welcome_message', 'announcement', 'theme_color', 'languages', 'default_lang', 'password', 'ordering_enabled', 'active', 'card_settings', 'google_review_url', 'plan', 'expires_at', 'menu_template',
        'about', 'working_hours', 'iban', 'iban_name', 'whatsapp'];
    $sets = []; $vals = [];
    foreach ($fields as $k => $v) {
        // Şifre daima hash'li saklanır (zaten hash'liyse çift hash'lemeden dokunulmaz)
        if ($k === 'password' && is_string($v) && password_needs_hash($v)) {
            $v = password_hash($v, PASSWORD_BCRYPT);
        }
        if (in_array($k, $allowed, true)) { $sets[] = "$k = ?"; $vals[] = $v; }
    }
    if (!$sets) return;
    $vals[] = $id;
    db()->prepare('UPDATE restaurants SET ' . implode(', ', $sets) . ' WHERE id = ?')->execute($vals);
}
// ---------- Abonelik ----------
// Abonelik süresi dolmuş mu? expires_at dolu ve bugünden eskiyse true.
// NULL / boş expires_at = süresiz (demo) → hiçbir zaman dolmuş sayılmaz.
function subscription_expired(array $rest): bool {
    $exp = trim((string)($rest['expires_at'] ?? ''));
    return $exp !== '' && $exp < date('Y-m-d');
}

// ---------- Paket (abonelik) özellik kilidi ----------
// Profesyonel = tüm özellikler; Standart = yalnız dijital menü (sipariş/adisyon/geçmiş/
// istatistik/AI kapalı). Varsayılan 'profesyonel' → mevcut/demo restoranlar etkilenmez.
function plan_is_pro(array $rest): bool {
    return ($rest['plan'] ?? 'profesyonel') !== 'standart';
}
// Bir panel yolu Profesyonel-only mi?
function pro_only_path(string $path): bool {
    return (bool)preg_match('#^/panel/(siparisler|gecmis|istatistik|adisyon|cagri|ai-menu|ai-besin|ai-cevir|ai-asistan|urun-gorsel-bul)(?![a-z])#', $path);
}
// Standart pakette Profesyonel yollarını engelle (JSON uçlarına JSON, sayfalara yönlendirme).
function pro_guard(array $rest, string $path): void {
    if (plan_is_pro($rest) || !pro_only_path($path)) return;
    // fetch ile çağrılan uçlar JSON bekler → JSON döndür (durum/tamam/kapat/.json/ai-*/görsel)
    if (preg_match('#\.json$|/(durum|tamam|kapat|ai-besin|ai-cevir|urun-gorsel-bul|mesaj)$#', $path)) {
        json_out(['ok' => false, 'error' => 'Bu özellik Profesyonel pakette. Yükseltmek için bize ulaşın.'], 403);
    }
    redirect('/panel?yukselt=1');
}

// Masa QR kartı ayarları (JSON → varsayılanlarla birleştirilmiş dizi)
function card_settings(array $rest): array {
    $d = ['template' => 'butik', 'accent' => ($rest['theme_color'] ?: '#c2410c'), 'bg' => '#fffdf8',
          'text_top' => 'MASANIZ · YOUR TABLE', 'text_bottom' => 'Menü için kodu okutun · Scan for menu',
          'show_logo' => 1, 'show_name' => 1, 'show_wifi' => 0,
          // Genişletilmiş özelleştirme
          'ink' => '',                // yazı/mürekkep rengi; boşsa şablon varsayılanı
          'accent2' => '#C9A227',     // ikincil renk (altın/yıldız/köşe süsleri)
          'head_font' => 'auto',      // auto|cormorant|outfit|anton|caveat
          'title_text' => '',         // kart başlığı; boşsa restoran adı
          'table_size' => 'm',        // masa adı boyutu s|m|l
          'qr_size' => 'm',           // QR panel boyutu s|m|l
          'show_frame' => 1,          // çerçeve / şerit öğeleri
          'show_ornaments' => 1,      // dekoratif süslemeler
          'radius' => 12,             // köşe yuvarlaklığı px (0-24)
          'pos' => []];               // öğe konum ofsetleri: "tpl.key" => ['x'=>px,'y'=>px]
    $j = json_decode($rest['card_settings'] ?? '', true);
    return is_array($j) ? array_merge($d, array_intersect_key($j, $d)) : $d;
}
// Kart başlık fontu paketi — tek kaynak (tasarımcı, render ve doğrulama buradan okur).
// key => [etiket, görünen ad, CSS font-family, Google Fonts spec ('' = sistem)]
function card_head_fonts(): array {
    return [
        'auto'       => ['Otomatik', 'Şablon karakteri', 'inherit', ''],
        'cormorant'  => ['Zarif Serif', 'Cormorant Garamond', "'Cormorant Garamond', serif", 'Cormorant+Garamond:ital,wght@0,500;0,600;1,500;1,600'],
        'playfair'   => ['Klasik Serif', 'Playfair Display', "'Playfair Display', serif", 'Playfair+Display:ital,wght@0,500;0,700;1,600'],
        'outfit'     => ['Modern Sans', 'Outfit', "'Outfit', sans-serif", 'Outfit:wght@400;500;600;700;800'],
        'montserrat' => ['Temiz Sans', 'Montserrat', "'Montserrat', sans-serif", 'Montserrat:wght@500;600;700;800'],
        'poppins'    => ['Yuvarlak Sans', 'Poppins', "'Poppins', sans-serif", 'Poppins:wght@500;600;700;800'],
        'anton'      => ['Kalın Poster', 'Anton', "'Anton', sans-serif", 'Anton'],
        'bebas'      => ['Sıkışık Poster', 'Bebas Neue', "'Bebas Neue', sans-serif", 'Bebas+Neue'],
        'oswald'     => ['Dar Başlık', 'Oswald', "'Oswald', sans-serif", 'Oswald:wght@500;600;700'],
        'caveat'     => ['El Yazısı', 'Caveat', "'Caveat', cursive", 'Caveat:wght@600;700'],
        'dancing'    => ['Zarif El Yazısı', 'Dancing Script', "'Dancing Script', cursive", 'Dancing+Script:wght@600;700'],
        'lobster'    => ['Retro Script', 'Lobster', "'Lobster', cursive", 'Lobster'],
    ];
}
function restaurant_langs(array $rest): array {
    $langs = array_values(array_intersect(array_map('trim', explode(',', $rest['languages'])), array_keys(LANGS)));
    return $langs ?: ['tr'];
}
// Eski görünümlerle uyumluluk: restoran satırı → $s ayar dizisi
function rest_to_s(array $r): array {
    return [
        'restaurant_name' => $r['name'], 'tagline' => $r['tagline'], 'logo' => $r['logo'],
        'currency' => $r['currency'], 'phone' => $r['phone'], 'address' => $r['address'],
        'instagram' => $r['instagram'], 'wifi' => $r['wifi'],
        'about' => $r['about'] ?? '', 'working_hours' => $r['working_hours'] ?? '',
        'iban' => $r['iban'] ?? '', 'iban_name' => $r['iban_name'] ?? '', 'whatsapp' => $r['whatsapp'] ?? '',
    ];
}

// ---------- Masalar ----------
function tables_for(int $rid): array {
    $st = db()->prepare('SELECT * FROM tables WHERE restaurant_id = ? ORDER BY sort, id');
    $st->execute([$rid]);
    return $st->fetchAll();
}
function table_get(int $id): ?array {
    $st = db()->prepare('SELECT * FROM tables WHERE id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}
function table_by_token(string $token): ?array {
    $st = db()->prepare('SELECT * FROM tables WHERE token = ? AND active = 1');
    $st->execute([$token]);
    return $st->fetch() ?: null;
}
function table_create(int $rid, string $name, int $sort = 0): int {
    db()->prepare('INSERT INTO tables (restaurant_id, name, token, sort) VALUES (?, ?, ?, ?)')
        ->execute([$rid, $name, bin2hex(random_bytes(6)), $sort]);
    return (int)db()->lastInsertId();
}
function table_update(int $id, string $name, int $sort, int $active): void {
    db()->prepare('UPDATE tables SET name = ?, sort = ?, active = ? WHERE id = ?')
        ->execute([$name, $sort, $active, $id]);
}
function table_delete(int $id): void {
    db()->prepare('DELETE FROM tables WHERE id = ?')->execute([$id]);
}
function table_url(array $rest, array $table): string {
    return PUBLIC_URL . '/r/' . $rest['slug'] . '/masa/' . $table['token'];
}

// ---------- Kategoriler (restoran kapsamlı) ----------
function categories_all(int $rid): array {
    $st = db()->prepare('SELECT * FROM categories WHERE restaurant_id = ? ORDER BY sort, id');
    $st->execute([$rid]);
    return $st->fetchAll();
}
function category_get(int $id): ?array {
    $st = db()->prepare('SELECT * FROM categories WHERE id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}
function category_create(int $rid, string $name, int $sort): int {
    db()->prepare('INSERT INTO categories (restaurant_id, name, sort) VALUES (?, ?, ?)')->execute([$rid, $name, $sort]);
    return (int)db()->lastInsertId();
}
function category_update(int $id, string $name, int $sort, int $active, string $timeFrom = '', string $timeTo = '', string $station = 'mutfak'): void {
    // 'HH:MM' dışındaki değerler boş sayılır; ikisi de boşsa kategori her zaman görünür
    $hhmm = fn(string $v): string => preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $v) ? $v : '';
    // İstasyon: yalnız mutfak|bar (sipariş panosundaki kalem etiketi/filtresi)
    if (!in_array($station, ['mutfak', 'bar'], true)) $station = 'mutfak';
    db()->prepare('UPDATE categories SET name = ?, sort = ?, active = ?, time_from = ?, time_to = ?, station = ? WHERE id = ?')
        ->execute([$name, $sort, $active, $hhmm($timeFrom), $hhmm($timeTo), $station, $id]);
}
// Kategori şu anki (TR) saatte görünür mü? (gece taşması desteklenir: from > to)
function category_visible_now(array $c): bool {
    $from = (string)($c['time_from'] ?? '');
    $to = (string)($c['time_to'] ?? '');
    if ($from === '' || $to === '') return true;
    $now = date('H:i');
    return $from <= $to
        ? ($now >= $from && $now <= $to)
        : ($now >= $from || $now <= $to); // gece taşması (örn. 22:00–02:00)
}
// Kategori şu anda (Europe/Istanbul) sunuma açık mı? Yapılandırılmış sonuç döndürür.
// time_from/time_to boşsa daima açık; gece yarısını aşan aralık desteklenir (from > to).
function category_available_now(array $c): array {
    $hhmm = fn($v): string => (is_string($v) && preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $v)) ? $v : '';
    $from = $hhmm($c['time_from'] ?? '');
    $to = $hhmm($c['time_to'] ?? '');
    if ($from === '' || $to === '') return ['open' => true, 'from' => '', 'to' => ''];
    try { $now = new DateTime('now', new DateTimeZone('Europe/Istanbul')); }
    catch (\Throwable $e) { $now = new DateTime('now'); }
    $cur = (int)$now->format('H') * 60 + (int)$now->format('i');
    $fm = ((int)explode(':', $from)[0]) * 60 + (int)explode(':', $from)[1];
    $tm = ((int)explode(':', $to)[0]) * 60 + (int)explode(':', $to)[1];
    $open = $tm > $fm ? ($cur >= $fm && $cur < $tm) : ($cur >= $fm || $cur < $tm);
    return ['open' => $open, 'from' => $from, 'to' => $to];
}
function category_delete(int $id): void {
    foreach (products_by_category_any($id) as $p) delete_image($p['image']);
    db()->prepare('DELETE FROM categories WHERE id = ?')->execute([$id]);
}

// ---------- Ürünler ----------
function products_all(int $rid): array {
    $st = db()->prepare('SELECT p.*, c.name AS category_name FROM products p
        JOIN categories c ON c.id = p.category_id WHERE c.restaurant_id = ?
        ORDER BY c.sort, c.id, p.sort, p.id');
    $st->execute([$rid]);
    return $st->fetchAll();
}
function products_by_category_any(int $categoryId): array {
    $st = db()->prepare('SELECT * FROM products WHERE category_id = ?');
    $st->execute([$categoryId]);
    return $st->fetchAll();
}
function product_get(int $id): ?array {
    $st = db()->prepare('SELECT p.*, c.restaurant_id FROM products p JOIN categories c ON c.id = p.category_id WHERE p.id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}
function product_create(array $p): int {
    $p += ['tags' => '', 'badge' => '', 'calories' => null, 'protein' => null, 'carbs' => null, 'fat' => null, 'ingredients' => '', 'allergens' => '', 'pair_ids' => '', 'options' => ''];
    db()->prepare('INSERT INTO products (category_id, name, description, price, image, active, sort, tags, badge, calories, protein, carbs, fat, ingredients, allergens, pair_ids, options)
        VALUES (:category_id, :name, :description, :price, :image, :active, :sort, :tags, :badge, :calories, :protein, :carbs, :fat, :ingredients, :allergens, :pair_ids, :options)')->execute($p);
    return (int)db()->lastInsertId();
}
function product_update(int $id, array $p): void {
    $p += ['tags' => '', 'badge' => '', 'calories' => null, 'protein' => null, 'carbs' => null, 'fat' => null, 'ingredients' => '', 'allergens' => '', 'pair_ids' => '', 'options' => ''];
    $p['id'] = $id;
    db()->prepare('UPDATE products SET category_id = :category_id, name = :name, description = :description,
        price = :price, image = :image, active = :active, sort = :sort, tags = :tags, badge = :badge,
        calories = :calories, protein = :protein, carbs = :carbs, fat = :fat, ingredients = :ingredients, allergens = :allergens, pair_ids = :pair_ids, options = :options WHERE id = :id')->execute($p);
}
function product_set_sold_out(int $id, int $soldOut): void {
    db()->prepare('UPDATE products SET sold_out = ? WHERE id = ?')->execute([$soldOut ? 1 : 0, $id]);
}
function product_delete(int $id): void {
    db()->prepare('DELETE FROM products WHERE id = ?')->execute([$id]);
}
function product_counts(int $rid): array {
    $c = fn(string $q) => (int)db()->query($q)->fetchColumn();
    $st = db()->prepare('SELECT COUNT(*) FROM categories WHERE restaurant_id = ?'); $st->execute([$rid]);
    $cats = (int)$st->fetchColumn();
    $st = db()->prepare('SELECT COUNT(*) FROM products p JOIN categories c ON c.id = p.category_id WHERE c.restaurant_id = ?'); $st->execute([$rid]);
    $prods = (int)$st->fetchColumn();
    $st = db()->prepare('SELECT COUNT(*) FROM products p JOIN categories c ON c.id = p.category_id WHERE c.restaurant_id = ? AND p.active = 1'); $st->execute([$rid]);
    $act = (int)$st->fetchColumn();
    return ['categories' => $cats, 'products' => $prods, 'activeProducts' => $act];
}

// ---------- Çeviriler ----------
function tr_set(int $rid, string $entity, int $entityId, string $lang, string $field, string $value): void {
    if (trim($value) === '') {
        db()->prepare('DELETE FROM translations WHERE entity = ? AND entity_id = ? AND lang = ? AND field = ?')
            ->execute([$entity, $entityId, $lang, $field]);
        return;
    }
    db()->prepare('INSERT INTO translations (restaurant_id, entity, entity_id, lang, field, value) VALUES (?, ?, ?, ?, ?, ?)
        ON CONFLICT(entity, entity_id, lang, field) DO UPDATE SET value = excluded.value')
        ->execute([$rid, $entity, $entityId, $lang, $field, $value]);
}
function tr_get_all(string $entity, int $entityId): array {
    $st = db()->prepare('SELECT lang, field, value FROM translations WHERE entity = ? AND entity_id = ?');
    $st->execute([$entity, $entityId]);
    $out = [];
    foreach ($st as $row) $out[$row['lang']][$row['field']] = $row['value'];
    return $out;
}
// Menü verisi: seçilen dilde ad/açıklama (çeviri yoksa varsayılan)
function menu_data(int $rid, string $lang, string $defaultLang): array {
    $cats = [];
    $stc = db()->prepare('SELECT * FROM categories WHERE restaurant_id = ? AND active = 1 ORDER BY sort, id');
    $stc->execute([$rid]);
    $stp = db()->prepare('SELECT * FROM products WHERE category_id = ? AND active = 1 ORDER BY sort, id');
    foreach ($stc->fetchAll() as $c) {
        // NOT: saat aralığı dışındaki kategori GİZLENMEZ; menü görünümünde soluk gösterilip
        // ürünleri sepete eklenemez yapılır (category_available_now ile). Bkz. views/menu.php.
        if ($lang !== $defaultLang) {
            $t = tr_get_all('category', (int)$c['id']);
            if (!empty($t[$lang]['name'])) $c['name'] = $t[$lang]['name'];
        }
        $stp->execute([$c['id']]);
        $items = $stp->fetchAll();
        foreach ($items as &$p) {
            if ($lang !== $defaultLang) {
                $t = tr_get_all('product', (int)$p['id']);
                if (!empty($t[$lang]['name'])) $p['name'] = $t[$lang]['name'];
                if (!empty($t[$lang]['description'])) $p['description'] = $t[$lang]['description'];
                if (!empty($t[$lang]['ingredients'])) $p['ingredients'] = $t[$lang]['ingredients'];
            }
        }
        unset($p);
        $c['items'] = $items;
        if ($items) $cats[] = $c;
    }
    return $cats;
}

// ---------- Siparişler ----------
function order_create(int $rid, ?int $tableId, array $items, string $note): int {
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $total = 0.0;
        $rows = [];
        foreach ($items as $it) {
            $p = product_get((int)$it['id']);
            if (!$p || (int)$p['restaurant_id'] !== $rid || !(int)$p['active']) continue;
            if ((int)($p['sold_out'] ?? 0)) continue; // tükenen ürün satırı atlanır
            $qty = max(1, min(50, (int)$it['qty']));
            // Birim fiyat SUNUCUDA hesaplanır: taban + doğrulanmış seçenek farkları.
            // Ürün tanımında olmayan seçim yok sayılır — müşteri fiyat gönderemez.
            $unit = (float)$p['price'];
            $summary = '';
            $optCount = 0;
            $groups = product_options_parse((string)($p['options'] ?? ''));
            if ($groups && !empty($it['opts']) && is_array($it['opts'])) {
                $r = product_options_apply($groups, $it['opts']);
                $unit = max(0.0, round($unit + $r['diff'], 2));
                $summary = $r['summary'];
                $optCount = $r['count'];
            }
            $total += $unit * $qty;
            $rows[] = [$p['id'], $p['name'], $unit, $qty, $summary, $optCount > 0 ? $unit : null];
        }
        if (!$rows) { $pdo->rollBack(); return 0; }
        $pdo->prepare('INSERT INTO orders (restaurant_id, table_id, note, total) VALUES (?, ?, ?, ?)')
            ->execute([$rid, $tableId, mb_substr($note, 0, 500), $total]);
        $oid = (int)$pdo->lastInsertId();
        $sti = $pdo->prepare('INSERT INTO order_items (order_id, product_id, name, price, qty, options, unit_price) VALUES (?, ?, ?, ?, ?, ?, ?)');
        foreach ($rows as $r) $sti->execute([$oid, ...$r]);
        $pdo->commit();
        $tbl = $tableId ? table_get($tableId) : null;
        $tblName = $tbl ? (string)$tbl['name'] : ($tableId ? 'Masa #' . $tableId : 'Paket/Gel-al');
        activity_add('order_new', $rid, "Sipariş #{$oid} · {$tblName} · " . count($rows) . ' kalem · ' . number_format($total, 2, ',', '.') . ' ₺', 'customer');
        return $oid;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}
function order_get(int $id): ?array {
    $st = db()->prepare('SELECT o.*, t.name AS table_name FROM orders o LEFT JOIN tables t ON t.id = o.table_id WHERE o.id = ?');
    $st->execute([$id]);
    $o = $st->fetch();
    if (!$o) return null;
    $sti = db()->prepare('SELECT * FROM order_items WHERE order_id = ?');
    $sti->execute([$id]);
    $o['items'] = $sti->fetchAll();
    return $o;
}
function orders_for(int $rid, int $sinceId = 0, int $limit = 100): array {
    $st = db()->prepare('SELECT o.*, t.name AS table_name FROM orders o LEFT JOIN tables t ON t.id = o.table_id
        WHERE o.restaurant_id = ? AND o.id > ? ORDER BY o.id DESC LIMIT ?');
    $st->execute([$rid, $sinceId, $limit]);
    $orders = $st->fetchAll();
    // Kalem istasyonu: ürün → kategori.station (ürün/kategori silinmişse 'mutfak')
    $sti = db()->prepare("SELECT oi.*, COALESCE(NULLIF(c.station, ''), 'mutfak') AS station
        FROM order_items oi
        LEFT JOIN products p ON p.id = oi.product_id
        LEFT JOIN categories c ON c.id = p.category_id
        WHERE oi.order_id = ?");
    foreach ($orders as &$o) { $sti->execute([$o['id']]); $o['items'] = $sti->fetchAll(); }
    return $orders;
}
function order_set_status(int $id, string $status): void {
    if (!in_array($status, ['new', 'preparing', 'done', 'cancelled'], true)) return;
    db()->prepare("UPDATE orders SET status = ?, updated_at = datetime('now') WHERE id = ?")->execute([$status, $id]);
}

// ---------- Çağrılar (garson / hesap) ----------
function call_create(int $rid, ?int $tableId, string $type): void {
    if (!in_array($type, ['waiter', 'bill'], true)) return;
    // Aynı masadan 2 dk içinde tekrarlanan çağrıyı yoksay
    $st = db()->prepare("SELECT COUNT(*) FROM calls WHERE restaurant_id = ? AND table_id IS ? AND type = ? AND status = 'new' AND created_at > datetime('now', '-2 minutes')");
    $st->execute([$rid, $tableId, $type]);
    if ((int)$st->fetchColumn() > 0) return;
    db()->prepare('INSERT INTO calls (restaurant_id, table_id, type) VALUES (?, ?, ?)')->execute([$rid, $tableId, $type]);
}
function calls_for(int $rid): array {
    // open_total: masanın açık adisyon toplamı (closed_at IS NULL, iptaller hariç) — "hesap istiyor" bandında gösterilir
    $st = db()->prepare("SELECT c.*, t.name AS table_name,
        (SELECT COALESCE(SUM(o.total), 0) FROM orders o
          WHERE o.table_id = c.table_id AND o.restaurant_id = c.restaurant_id
            AND o.closed_at IS NULL AND o.status != 'cancelled') AS open_total
        FROM calls c LEFT JOIN tables t ON t.id = c.table_id
        WHERE c.restaurant_id = ? AND c.status = 'new' ORDER BY c.id DESC LIMIT 50");
    $st->execute([$rid]);
    return $st->fetchAll();
}
function call_resolve(int $id): void {
    db()->prepare("UPDATE calls SET status = 'done' WHERE id = ?")->execute([$id]);
}

// Açık adisyonlar: masa başına kapatılmamış (closed_at IS NULL, iptaller hariç) sipariş özeti
// Dönen satırlar: table_id, table_name, count, total
function open_tabs_for(int $rid): array {
    $st = db()->prepare("SELECT o.table_id, t.name AS table_name, COUNT(*) AS count, SUM(o.total) AS total
        FROM orders o LEFT JOIN tables t ON t.id = o.table_id
        WHERE o.restaurant_id = ? AND o.table_id IS NOT NULL AND o.closed_at IS NULL AND o.status != 'cancelled'
        GROUP BY o.table_id ORDER BY t.sort, t.id");
    $st->execute([$rid]);
    return $st->fetchAll();
}

// ---------- Geri bildirimler (Google Yorum Kalkanı) ----------
function feedback_exists(int $orderId): bool {
    $st = db()->prepare('SELECT COUNT(*) FROM feedbacks WHERE order_id = ?');
    $st->execute([$orderId]);
    return (int)$st->fetchColumn() > 0;
}
function feedback_create(int $rid, int $orderId, ?int $tableId, int $rating, string $comment): void {
    db()->prepare('INSERT INTO feedbacks (restaurant_id, order_id, table_id, rating, comment) VALUES (?, ?, ?, ?, ?)')
        ->execute([$rid, $orderId, $tableId, $rating, mb_substr($comment, 0, 400)]);
}
function feedbacks_for(int $rid, int $limit = 50): array {
    $st = db()->prepare('SELECT f.*, t.name AS table_name FROM feedbacks f LEFT JOIN tables t ON t.id = f.table_id
        WHERE f.restaurant_id = ? ORDER BY f.id DESC LIMIT ?');
    $st->execute([$rid, $limit]);
    return $st->fetchAll();
}
function feedback_summary(int $rid): array {
    $st = db()->prepare('SELECT COUNT(*) AS adet, AVG(rating) AS ort FROM feedbacks WHERE restaurant_id = ?');
    $st->execute([$rid]);
    $r = $st->fetch() ?: ['adet' => 0, 'ort' => null];
    return ['count' => (int)$r['adet'], 'avg' => $r['ort'] === null ? null : (float)$r['ort']];
}

// ---------- Görsel yükleme ----------
function delete_image(?string $image): void {
    if (!$image) return;
    $p = UPLOAD_DIR . '/' . basename($image);
    if (is_file($p)) @unlink($p);
}
function handle_image_upload(string $field): ?string {
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) return null;
    $f = $_FILES[$field];
    if ($f['size'] > 8 * 1024 * 1024) return null;
    $mime = mime_content_type($f['tmp_name']);
    $ext = match ($mime) {
        'image/jpeg' => '.jpg', 'image/png' => '.png', 'image/webp' => '.webp', 'image/gif' => '.gif',
        default => null,
    };
    if ($ext === null) return null;
    $name = bin2hex(random_bytes(8)) . $ext;
    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
    if (!move_uploaded_file($f['tmp_name'], UPLOAD_DIR . '/' . $name)) return null;
    return '/uploads/' . $name;
}

// ---------- OpenAI ----------
// API anahtarı: proje kökündeki .env satır bazlı okunur; yoksa ortam değişkenine düşülür.
// Anahtar hiçbir zaman loglanmaz / çıktıya yazılmaz.
function openai_key(): string {
    static $key = null;
    if ($key !== null) return $key;
    $key = '';
    $file = BASE_DIR . '/.env';
    if (is_readable($file)) {
        foreach ((array)@file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            if (preg_match('/^\s*(?:export\s+)?OPENAI_API_KEY\s*=\s*["\']?([^"\'\s#]+)/', (string)$line, $m)) {
                $key = $m[1];
                break;
            }
        }
    }
    if ($key === '') $key = trim((string)(getenv('OPENAI_API_KEY') ?: ''));
    return $key;
}

// OpenAI chat/completions (gpt-4o-mini, JSON modu). Başarıda çözümlenmiş JSON dizisi,
// hata durumunda ['_error' => 'nazik mesaj'] döner — anahtar asla sızdırılmaz.
function openai_json(array $messages, int $maxTokens = 4000, int $timeout = 60): array {
    $key = openai_key();
    if ($key === '') return ['_error' => 'AI yapılandırılmamış: API anahtarı bulunamadı.'];
    $payload = json_encode([
        'model' => 'gpt-4o-mini',
        'messages' => $messages,
        'temperature' => 0.2,
        'max_tokens' => $maxTokens,
        'response_format' => ['type' => 'json_object'],
    ], JSON_UNESCAPED_UNICODE);
    $ch = curl_init('https://api.openai.com/v1/chat/completions');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Authorization: Bearer ' . $key],
        CURLOPT_TIMEOUT => max(5, $timeout),
        CURLOPT_CONNECTTIMEOUT => 10,
    ]);
    $res = curl_exec($ch);
    $curlErr = curl_error($ch);
    $http = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);
    // Hata mesajlarında anahtar benzeri dizgeleri temizle (örn. OpenAI "Incorrect API key: sk-…")
    $scrub = fn(string $s): string => (string)preg_replace('/sk-[A-Za-z0-9_\-*]{8,}/', '[anahtar]', $s);
    if ($res === false) {
        return ['_error' => 'AI bağlantı hatası: ' . $scrub($curlErr ?: 'zaman aşımı')];
    }
    $j = json_decode((string)$res, true);
    if ($http !== 200 || !is_array($j)) {
        $msg = is_array($j) ? (string)($j['error']['message'] ?? '') : '';
        return ['_error' => 'AI yanıt veremedi (HTTP ' . $http . ')' . ($msg !== '' ? ': ' . $scrub(mb_substr($msg, 0, 200)) : '')];
    }
    $content = (string)($j['choices'][0]['message']['content'] ?? '');
    $data = json_decode($content, true);
    if (!is_array($data)) return ['_error' => 'AI geçersiz biçimde yanıt döndürdü, lütfen tekrar deneyin.'];
    return $data;
}

// Ürün/kategori kaydedilince, çevirisi olmayan dilleri yapay zekâ ile otomatik doldurur.
// Yalnız BOŞ çevirileri doldurur (elle girilenleri ezmez). Demo'da ve dil yoksa çalışmaz.
function ai_autotranslate(int $rid, string $entity, int $id, array $fields, array $targetLangs): void {
    if (!empty($_SESSION['is_demo']) || !$targetLangs) return;
    if (trim((string)($fields['name'] ?? '')) === '') return;
    try {
        $existing = tr_get_all($entity, $id);
        $need = [];
        foreach ($targetLangs as $lng) if (empty($existing[$lng]['name'])) $need[] = $lng;
        if (!$need) return;
        $langFull = ['en' => 'İngilizce', 'de' => 'Almanca', 'ru' => 'Rusça', 'ar' => 'Arapça'];
        $wanted = [];
        foreach ($need as $l) $wanted[] = ($langFull[$l] ?? $l) . ' [' . $l . ']';
        $src = ['name' => (string)($fields['name'] ?? ''), 'desc' => (string)($fields['description'] ?? ''), 'ing' => (string)($fields['ingredients'] ?? '')];
        $resp = openai_json([
            ['role' => 'system', 'content' => 'Bir restoran menüsü öğesini şu dillere çevir: ' . implode(', ', $wanted)
                . '. Yemek/içecek adını doğal, iştah açıcı ve o dilde anlaşılır çevir; marka ve özel isimleri koru; boş alanı boş bırak. '
                . 'YALNIZCA JSON döndür: anahtarlar dil kodları (' . implode(', ', $need) . '), her değer {"name":"...","desc":"...","ing":"..."} biçiminde.'],
            ['role' => 'user', 'content' => json_encode($src, JSON_UNESCAPED_UNICODE)],
        ], 1400, 25);
        if (isset($resp['_error'])) return;
        foreach ($need as $lng) {
            $t = $resp[$lng] ?? null;
            if (!is_array($t)) continue;
            $nm = mb_substr(trim((string)($t['name'] ?? '')), 0, 200);
            if ($nm !== '') tr_set($rid, $entity, $id, $lng, 'name', $nm);
            if ($entity === 'product') {
                if (empty($existing[$lng]['description'])) { $ds = mb_substr(trim((string)($t['desc'] ?? '')), 0, 500); if ($ds !== '') tr_set($rid, $entity, $id, $lng, 'description', $ds); }
                if (empty($existing[$lng]['ingredients'])) { $ig = mb_substr(trim((string)($t['ing'] ?? '')), 0, 500); if ($ig !== '') tr_set($rid, $entity, $id, $lng, 'ingredients', $ig); }
            }
        }
    } catch (Throwable $e) { /* çeviri hatası kayıt akışını bozmaz */ }
}

// Verilen alanları (name/description/ingredients) hedef dillere çevirir ve DÖNER (DB'ye YAZMAZ).
// Panel formundaki "AI ile Otomatik Çevir" butonu için. Dönüş: ['en'=>['name','description','ingredients'], ...] veya ['_error'=>...].
function ai_translate_fields(array $fields, array $targetLangs): array {
    $targetLangs = array_values(array_intersect($targetLangs, array_keys(LANGS)));
    if (!$targetLangs || trim((string)($fields['name'] ?? '')) === '') return [];
    $langFull = ['en' => 'İngilizce', 'de' => 'Almanca', 'ru' => 'Rusça', 'ar' => 'Arapça'];
    $wanted = [];
    foreach ($targetLangs as $l) $wanted[] = ($langFull[$l] ?? $l) . ' [' . $l . ']';
    $src = ['name' => (string)($fields['name'] ?? ''), 'desc' => (string)($fields['description'] ?? ''), 'ing' => (string)($fields['ingredients'] ?? '')];
    $resp = openai_json([
        ['role' => 'system', 'content' => 'Bir restoran menüsü öğesini şu dillere çevir: ' . implode(', ', $wanted)
            . '. Yemek/içecek adını doğal, iştah açıcı ve o dilde anlaşılır çevir; marka ve özel isimleri koru; boş alanı boş bırak. '
            . 'YALNIZCA JSON döndür: anahtarlar dil kodları (' . implode(', ', $targetLangs) . '), her değer {"name":"...","desc":"...","ing":"..."} biçiminde.'],
        ['role' => 'user', 'content' => json_encode($src, JSON_UNESCAPED_UNICODE)],
    ], 1400, 30);
    if (isset($resp['_error'])) return ['_error' => $resp['_error']];
    $out = [];
    foreach ($targetLangs as $l) {
        $t = $resp[$l] ?? null;
        if (!is_array($t)) continue;
        $out[$l] = [
            'name'        => mb_substr(trim((string)($t['name'] ?? '')), 0, 200),
            'description' => mb_substr(trim((string)($t['desc'] ?? '')), 0, 500),
            'ingredients' => mb_substr(trim((string)($t['ing'] ?? '')), 0, 500),
        ];
    }
    return $out;
}

// Tüm menüyü (kategori + ürün adları/açıklamaları) etkin ek dillere toplu çevirir.
// Yalnız BOŞ çevirileri doldurur. Kaydedilen çeviri sayısını döner. Demo'da çalışmaz.
function ai_translate_menu(int $rid, array $rest): int {
    if (!empty($_SESSION['is_demo'])) return 0;
    $defaultLang = $rest['default_lang'] ?: 'tr';
    $targets = array_values(array_diff(restaurant_langs($rest), [$defaultLang]));
    if (!$targets) return 0;
    $stc = db()->prepare('SELECT id, name FROM categories WHERE restaurant_id = ?'); $stc->execute([$rid]);
    $stp = db()->prepare('SELECT p.id, p.name, p.description, p.ingredients FROM products p JOIN categories c ON c.id = p.category_id WHERE c.restaurant_id = ?'); $stp->execute([$rid]);
    $items = [];
    foreach ($stc->fetchAll() as $c) $items[] = ['k' => 'c' . (int)$c['id'], 'e' => 'category', 'id' => (int)$c['id'], 'name' => (string)$c['name'], 'desc' => '', 'ing' => ''];
    foreach ($stp->fetchAll() as $p) $items[] = ['k' => 'p' . (int)$p['id'], 'e' => 'product', 'id' => (int)$p['id'], 'name' => (string)$p['name'], 'desc' => (string)$p['description'], 'ing' => (string)($p['ingredients'] ?? '')];
    if (!$items) return 0;
    $langFull = ['en' => 'İngilizceye (English)', 'de' => 'Almancaya (Deutsch)', 'ru' => 'Rusçaya (Русский)', 'ar' => 'Arapçaya (العربية)'];
    $total = 0;
    foreach ($targets as $lng) {
        foreach (array_chunk($items, 35) as $chunk) {
            // bu dilde herhangi bir alanı (ad / açıklama / içindekiler) eksik olanları filtrele
            $todo = array_values(array_filter($chunk, function ($it) use ($lng) {
                $ex = tr_get_all($it['e'], $it['id']);
                if (empty($ex[$lng]['name'])) return true;
                if (($it['desc'] ?? '') !== '' && empty($ex[$lng]['description'])) return true;
                if (($it['ing'] ?? '') !== '' && empty($ex[$lng]['ingredients'])) return true;
                return false;
            }));
            if (!$todo) continue;
            $payload = array_map(fn($it) => ['k' => $it['k'], 'name' => $it['name'], 'desc' => $it['desc'], 'ing' => $it['ing']], $todo);
            $resp = openai_json([
                ['role' => 'system', 'content' => 'Sen bir restoran menüsü çevirmenisin. Öğeleri ' . ($langFull[$lng] ?? $lng) . ' çevir. Yemek/içecek adlarını doğal, iştah açıcı ve o dilde anlaşılır çevir; marka ve özel isimleri koru; "desc" (açıklama) ve "ing" (içindekiler) boşsa boş bırak. YALNIZCA şu JSON ile yanıt ver: {"items":[{"k":"aynen koru","name":"çeviri","desc":"çeviri","ing":"çeviri"}]}. k değerlerini ve sırayı birebir koru.'],
                ['role' => 'user', 'content' => json_encode(['items' => $payload], JSON_UNESCAPED_UNICODE)],
            ], 4000, 45);
            if (isset($resp['_error'])) continue;
            foreach ((array)($resp['items'] ?? []) as $r) {
                $k = (string)($r['k'] ?? '');
                if ($k === '' || !in_array($k[0], ['c', 'p'], true)) continue;
                $entity = $k[0] === 'c' ? 'category' : 'product';
                $id = (int)substr($k, 1);
                if ($id <= 0) continue;
                $nm = mb_substr(trim((string)($r['name'] ?? '')), 0, 200);
                if ($nm !== '') { tr_set($rid, $entity, $id, $lng, 'name', $nm); $total++; }
                if ($entity === 'product') {
                    $ds = mb_substr(trim((string)($r['desc'] ?? '')), 0, 500);
                    if ($ds !== '') tr_set($rid, $entity, $id, $lng, 'description', $ds);
                    $ig = mb_substr(trim((string)($r['ing'] ?? '')), 0, 500);
                    if ($ig !== '') tr_set($rid, $entity, $id, $lng, 'ingredients', $ig);
                }
            }
        }
    }
    return $total;
}

// ---------- Telegram bildirimleri ----------
// Bot token'ı: proje kökündeki .env satır bazlı okunur; yoksa ortam değişkenine düşülür.
// Token hiçbir zaman loglanmaz / çıktıya yazılmaz.
function telegram_token(): string {
    static $token = null;
    if ($token !== null) return $token;
    $token = '';
    $file = BASE_DIR . '/.env';
    if (is_readable($file)) {
        foreach ((array)@file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            if (preg_match('/^\s*(?:export\s+)?TELEGRAM_BOT_TOKEN\s*=\s*["\']?([^"\'\s#]+)/', (string)$line, $m)) {
                $token = $m[1];
                break;
            }
        }
    }
    if ($token === '') $token = trim((string)(getenv('TELEGRAM_BOT_TOKEN') ?: ''));
    return $token;
}

// Platform sahibine Telegram bildirimi gönder (düz metin, parse_mode yok).
// ---------- Cloudflare Turnstile (bot koruması) ----------
const TURNSTILE_SITE_KEY = '0x4AAAAAACxnfDAV4I-ImsX7';
const TURNSTILE_SECRET   = '0x4AAAAAACxnfCMP65qf5NfuJRYuZ5-kkHk';
// Turnstile token'ını Cloudflare siteverify ile doğrular. Anahtar yoksa (boş) engellemez (true).
function turnstile_verify(string $token, string $ip = ''): bool {
    if (TURNSTILE_SECRET === '') return true;   // yapılandırılmamış → geç
    if (trim($token) === '') return false;
    try {
        $post = ['secret' => TURNSTILE_SECRET, 'response' => $token];
        if ($ip !== '') $post['remoteip'] = $ip;
        $ch = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true, CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($post), CURLOPT_TIMEOUT => 10,
        ]);
        $res = curl_exec($ch);
        curl_close($ch);
        $j = json_decode((string)$res, true);
        return !empty($j['success']);
    } catch (\Throwable $e) {
        return false;
    }
}

// Token veya chat_id eksikse ya da gönderim başarısızsa sessizce false döner —
// çağıran akış (kayıt talebi, restoran açma) asla bozulmaz.
function telegram_notify(string $text): bool {
    try {
        $token = telegram_token();
        $chatId = trim(setting_get('telegram_chat_id'));
        if ($token === '' || $chatId === '') return false;
        $ch = curl_init('https://api.telegram.org/bot' . $token . '/sendMessage');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query(['chat_id' => $chatId, 'text' => $text]),
            CURLOPT_TIMEOUT => 5,
            CURLOPT_CONNECTTIMEOUT => 5,
        ]);
        $res = curl_exec($ch);
        $http = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);
        return $res !== false && $http === 200;
    } catch (Throwable $e) {
        return false; // hata sessiz yutulur
    }
}

// ---------- QR ----------
function qr_data_url(string $text, int $scale = 12): string {
    $o = new chillerlan\QRCode\QROptions([
        'outputInterface' => chillerlan\QRCode\Output\QRGdImagePNG::class,
        'scale' => $scale, 'outputBase64' => true,
    ]);
    return (new chillerlan\QRCode\QRCode($o))->render($text);
}
function qr_png(string $text, int $scale = 30): string {
    $o = new chillerlan\QRCode\QROptions([
        'outputInterface' => chillerlan\QRCode\Output\QRGdImagePNG::class,
        'scale' => $scale, 'outputBase64' => false,
    ]);
    return (new chillerlan\QRCode\QRCode($o))->render($text);
}
// Vektörel QR (SVG path). Baskıda kenarları keskin, ölçeklenebilir — PDF için idealdir.
function qr_svg(string $text): string {
    $o = new chillerlan\QRCode\QROptions([
        'outputInterface' => chillerlan\QRCode\Output\QRMarkupSVG::class,
        'outputBase64' => false,           // ham inline SVG (img/base64 değil)
        'drawLightModules' => false,       // açık modülleri çizme (şeffaf zemin)
        'svgUseFillAttributes' => false,   // renk CSS/fill ile
        'cssClass' => 'qrsvg',
        'addQuietzone' => true,
        'quietzoneSize' => 1,
    ]);
    return (new chillerlan\QRCode\QRCode($o))->render($text);
}

// ---------- Canlı Demo (DeepFreeze) ----------
// Demo restoranı = 'menuiste' slug'lı restoran. TÜM verisi 20 dk'da bir temiz
// snapshot'a sıfırlanır. Reset/snapshot YALNIZ bu restoranı etkiler.
const DEMO_SLUG = 'menuiste';
const DEMO_RESET_SECONDS = 1200; // 20 dakika

function demo_restaurant(): ?array {
    return restaurant_by_slug(DEMO_SLUG);
}

// Okunabilir rastgele şifre (benzer karakterler I/O/0/1 hariç)
function demo_random_password(int $len = 10): string {
    $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $max = strlen($alphabet) - 1;
    $out = '';
    for ($i = 0; $i < $len; $i++) $out .= $alphabet[random_int(0, $max)];
    return $out;
}

// Demo restoranının TEMİZ halini JSON'a serialize edip settings['demo_snapshot']'a yazar.
// Görselleri/uploads DAHİL DEĞİL (image kolonu yol olarak snapshot'ta tutulur, dosyalar sabit).
function demo_snapshot_capture(): void {
    $rest = demo_restaurant();
    if (!$rest) return;
    $rid = (int)$rest['id'];
    $pdo = db();
    $stc = $pdo->prepare('SELECT * FROM categories WHERE restaurant_id = ? ORDER BY id');
    $stc->execute([$rid]);
    $categories = $stc->fetchAll();
    $catIds = array_map(static fn($c) => (int)$c['id'], $categories);
    $products = [];
    if ($catIds) {
        $in = implode(',', array_fill(0, count($catIds), '?'));
        $stp = $pdo->prepare("SELECT * FROM products WHERE category_id IN ($in) ORDER BY id");
        $stp->execute($catIds);
        $products = $stp->fetchAll();
    }
    $stt = $pdo->prepare('SELECT * FROM tables WHERE restaurant_id = ? ORDER BY id');
    $stt->execute([$rid]);
    $tables = $stt->fetchAll();
    $str = $pdo->prepare('SELECT * FROM translations WHERE restaurant_id = ? ORDER BY id');
    $str->execute([$rid]);
    $translations = $str->fetchAll();
    $snap = [
        'restaurant'   => $rest,
        'categories'   => $categories,
        'products'     => $products,
        'tables'       => $tables,
        'translations' => $translations,
    ];
    setting_set('demo_snapshot', json_encode($snap, JSON_UNESCAPED_UNICODE));
}

// settings['demo_snapshot'] yoksa mevcut TEMİZ durumu yakalar.
function demo_ensure_snapshot(): void {
    if (setting_get('demo_snapshot') === '') demo_snapshot_capture();
}

// Demo restoranı snapshot'a geri döndürür. YALNIZ menuiste rid'ine dokunur.
// Tümü transaction içinde; hata olursa rollBack ve snapshot bozulmaz. Başarıda true.
function demo_reset(): bool {
    $snapJson = setting_get('demo_snapshot');
    if ($snapJson === '') { demo_snapshot_capture(); $snapJson = setting_get('demo_snapshot'); }
    $snap = json_decode($snapJson, true);
    if (!is_array($snap) || empty($snap['restaurant']) || !is_array($snap['restaurant'])) return false;
    $rest = demo_restaurant();
    if (!$rest) return false;
    $rid = (int)$rest['id'];
    $pdo = db();
    $insertRow = static function (string $table, array $row) use ($pdo): void {
        $cols = array_keys($row);
        $ph = implode(',', array_fill(0, count($cols), '?'));
        $pdo->prepare('INSERT INTO ' . $table . ' (' . implode(',', $cols) . ') VALUES (' . $ph . ')')
            ->execute(array_values($row));
    };
    $pdo->beginTransaction();
    try {
        // Bu restorana ait kategori id'leri (ürün silmek için)
        $stc = $pdo->prepare('SELECT id FROM categories WHERE restaurant_id = ?');
        $stc->execute([$rid]);
        $catIds = array_map('intval', $stc->fetchAll(PDO::FETCH_COLUMN));
        // SİL — bağımlı/operasyonel veriler (yalnız bu restoran)
        $pdo->prepare('DELETE FROM order_items WHERE order_id IN (SELECT id FROM orders WHERE restaurant_id = ?)')->execute([$rid]);
        $pdo->prepare('DELETE FROM feedbacks WHERE restaurant_id = ?')->execute([$rid]);
        $pdo->prepare('DELETE FROM orders WHERE restaurant_id = ?')->execute([$rid]);
        $pdo->prepare('DELETE FROM calls WHERE restaurant_id = ?')->execute([$rid]);
        $pdo->prepare('DELETE FROM menu_views WHERE restaurant_id = ?')->execute([$rid]);
        $pdo->prepare('DELETE FROM product_views WHERE restaurant_id = ?')->execute([$rid]);
        if ($catIds) {
            $in = implode(',', array_fill(0, count($catIds), '?'));
            $pdo->prepare("DELETE FROM products WHERE category_id IN ($in)")->execute($catIds);
        }
        $pdo->prepare('DELETE FROM categories WHERE restaurant_id = ?')->execute([$rid]);
        $pdo->prepare('DELETE FROM tables WHERE restaurant_id = ?')->execute([$rid]);
        $pdo->prepare('DELETE FROM translations WHERE restaurant_id = ?')->execute([$rid]);
        // GERİ YÜKLE — explicit id ile (FK sırası: önce categories, sonra products)
        foreach ((array)($snap['categories'] ?? []) as $c)   { if (is_array($c)) $insertRow('categories', $c); }
        foreach ((array)($snap['products'] ?? []) as $p)      { if (is_array($p)) $insertRow('products', $p); }
        foreach ((array)($snap['tables'] ?? []) as $t)        { if (is_array($t)) $insertRow('tables', $t); }
        foreach ((array)($snap['translations'] ?? []) as $tr) { if (is_array($tr)) $insertRow('translations', $tr); }
        // restaurants satırını snapshot değerlerine döndür (şifre dahil)
        $r = $snap['restaurant'];
        unset($r['id']);
        $cols = array_keys($r);
        if ($cols) {
            $set = implode(', ', array_map(static fn($c) => "$c = ?", $cols));
            $vals = array_values($r);
            $vals[] = $rid;
            $pdo->prepare("UPDATE restaurants SET $set WHERE id = ?")->execute($vals);
        }
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        return false;
    }
    setting_set('demo_last_reset', (string)time());
    return true;
}

// Her istekte hafif çağrı: snapshot garanti + 20 dk dolduysa reset. Hafif, güvenli.
function demo_maybe_reset(): void {
    try {
        demo_ensure_snapshot();
        $last = setting_get('demo_last_reset');
        if ($last === '') { setting_set('demo_last_reset', (string)time()); return; }
        if (time() - (int)$last >= DEMO_RESET_SECONDS) demo_reset();
    } catch (Throwable $e) {
        // Demo altyapısı hazır değilse (tablo yok vb.) sessizce geç — hiçbir rota bozulmaz
    }
}

// Bir sonraki sıfırlamaya kalan saniye (geri sayım için).
function demo_seconds_left(): int {
    $last = (int)setting_get('demo_last_reset');
    if ($last === 0) return DEMO_RESET_SECONDS;
    return max(0, DEMO_RESET_SECONDS - (time() - $last));
}

// ---------- Çoklu demo ----------
// is_demo bayrağı: ana public demo (menuiste, otomatik sıfırlanır) + admin'in
// oluşturduğu müşteriye özel KALICI demolar. Kalıcı demolar sıfırlanmaz.
function demo_ensure_schema(): void {
    if (setting_get('demo_multi_schema_v') === '1') return;
    try {
        $cols = db()->query('PRAGMA table_info(restaurants)')->fetchAll(PDO::FETCH_COLUMN, 1);
        if (!in_array('is_demo', $cols, true)) db()->exec("ALTER TABLE restaurants ADD COLUMN is_demo INTEGER DEFAULT 0");
        // Ana public demoyu işaretle
        db()->prepare('UPDATE restaurants SET is_demo = 1 WHERE slug = ?')->execute([DEMO_SLUG]);
        setting_set('demo_multi_schema_v', '1');
    } catch (\Throwable $e) {
        error_log('[menuiste] demo_ensure_schema: ' . $e->getMessage());
    }
}
demo_ensure_schema();

// Tüm demolar (ana + müşteri demoları). Ana demo ilk sırada.
function demos_all(): array {
    try {
        $rows = db()->query("SELECT * FROM restaurants WHERE is_demo = 1
            ORDER BY CASE WHEN slug = '" . DEMO_SLUG . "' THEN 0 ELSE 1 END, id DESC")->fetchAll();
        return $rows ?: [];
    } catch (\Throwable $e) { return []; }
}
function is_primary_demo(array $rest): bool { return ($rest['slug'] ?? '') === DEMO_SLUG; }

// Bir demonun menüsünü (kategori+ürün+çeviri+masa) başka restorana kopyalar.
// pair_ids sıfırlanır (kaynak ürün id'lerine referans verir). Dönen: sayaçlar.
function demo_clone_menu(int $fromRid, int $toRid): array {
    $pdo = db();
    $catMap = []; $nCats = 0; $nProds = 0; $nTr = 0; $nTables = 0;
    $stc = $pdo->prepare('SELECT * FROM categories WHERE restaurant_id = ? ORDER BY id');
    $stc->execute([$fromRid]);
    foreach ($stc->fetchAll() as $c) {
        $pdo->prepare('INSERT INTO categories (name,sort,active,restaurant_id,time_from,time_to,station) VALUES (?,?,?,?,?,?,?)')
            ->execute([$c['name'], $c['sort'], $c['active'], $toRid, $c['time_from'], $c['time_to'], $c['station']]);
        $catMap[(int)$c['id']] = (int)$pdo->lastInsertId(); $nCats++;
    }
    $prodMap = [];
    if ($catMap) {
        $in = implode(',', array_fill(0, count($catMap), '?'));
        $stp = $pdo->prepare("SELECT * FROM products WHERE category_id IN ($in) ORDER BY id");
        $stp->execute(array_keys($catMap));
        foreach ($stp->fetchAll() as $p) {
            $newCat = $catMap[(int)$p['category_id']] ?? null;
            if (!$newCat) continue;
            $pdo->prepare('INSERT INTO products (category_id,name,description,price,image,active,sort,tags,badge,sold_out,calories,protein,carbs,fat,ingredients,allergens,pair_ids,options)
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)')
                ->execute([$newCat, $p['name'], $p['description'], $p['price'], $p['image'], $p['active'], $p['sort'], $p['tags'], $p['badge'], $p['sold_out'],
                    $p['calories'], $p['protein'], $p['carbs'], $p['fat'], $p['ingredients'], $p['allergens'], '', $p['options']]);
            $prodMap[(int)$p['id']] = (int)$pdo->lastInsertId(); $nProds++;
        }
    }
    $str = $pdo->prepare('SELECT * FROM translations WHERE restaurant_id = ?');
    $str->execute([$fromRid]);
    foreach ($str->fetchAll() as $t) {
        $map = $t['entity'] === 'category' ? $catMap : ($t['entity'] === 'product' ? $prodMap : null);
        if ($map === null || !isset($map[(int)$t['entity_id']])) continue;
        $pdo->prepare('INSERT INTO translations (restaurant_id,entity,entity_id,lang,field,value) VALUES (?,?,?,?,?,?)')
            ->execute([$toRid, $t['entity'], $map[(int)$t['entity_id']], $t['lang'], $t['field'], $t['value']]);
        $nTr++;
    }
    $stt = $pdo->prepare('SELECT name,active,sort FROM tables WHERE restaurant_id = ? ORDER BY id');
    $stt->execute([$fromRid]);
    foreach ($stt->fetchAll() as $t) {
        $pdo->prepare('INSERT INTO tables (restaurant_id,name,token,active,sort) VALUES (?,?,?,?,?)')
            ->execute([$toRid, $t['name'], bin2hex(random_bytes(8)), $t['active'], $t['sort']]);
        $nTables++;
    }
    return ['categories' => $nCats, 'products' => $nProds, 'translations' => $nTr, 'tables' => $nTables];
}

// ---------- Oturumlar ----------
// Restoran (firma) paneli
function panel_restaurant(): ?array {
    if (empty($_SESSION['panel_rid'])) return null;
    $r = restaurant_get((int)$_SESSION['panel_rid']);
    if (!$r) return null;
    // Yönetici (impersonate) pasif panele de girebilir — destek/hata müdahalesi için
    if (!empty($_SESSION['admin_impersonate'])) return $r;
    return (int)$r['active'] ? $r : null;
}
function require_panel(): array {
    $r = panel_restaurant();
    if (!$r) redirect('/panel/login');
    return $r;
}
// Platform yönetimi
function is_platform(): bool { return !empty($_SESSION['platform']); }
function require_platform(): void { if (!is_platform()) redirect('/admin/login'); }

// Web Push (PWA bildirimleri) modülü
require_once __DIR__ . '/push.php';

// E-posta (SMTP) + SMS (NetGSM) modülleri
require_once __DIR__ . '/mailer.php';
require_once __DIR__ . '/sms.php';

// Otomatik ürün görseli (Unsplash + gpt-image-1) — Profesyonel pakete özel
require_once __DIR__ . '/product-image.php';

// AI Asistan (gpt-4o-mini, talimat tabanlı JSON komut) — Profesyonel pakete özel
require_once __DIR__ . '/ai-assistant.php';

// E-posta/SMS/ödeme şeması: restaurants.email + mail_log + payment_notifications (idempotent).
function mail_ensure_schema(): void
{
    if (setting_get('mail_schema_v') === '3') return;
    try {
        $cols = db()->query('PRAGMA table_info(restaurants)')->fetchAll(PDO::FETCH_COLUMN, 1);
        if (!in_array('email', $cols, true)) {
            db()->exec("ALTER TABLE restaurants ADD COLUMN email TEXT DEFAULT ''");
        }
        if (!in_array('menu_template', $cols, true)) {
            db()->exec("ALTER TABLE restaurants ADD COLUMN menu_template TEXT DEFAULT 'list'");
        }
        db()->exec('CREATE TABLE IF NOT EXISTS mail_log (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            channel TEXT NOT NULL DEFAULT "mail",
            recipient TEXT NOT NULL,
            subject TEXT,
            ok INTEGER NOT NULL DEFAULT 0,
            error TEXT,
            created_at TEXT NOT NULL DEFAULT (datetime(\'now\'))
        )');
        // Ödeme bildirimleri: restoran "ödedim" der → admin onaylar → abonelik uzar
        db()->exec('CREATE TABLE IF NOT EXISTS payment_notifications (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            restaurant_id INTEGER NOT NULL,
            amount TEXT DEFAULT "",
            note TEXT DEFAULT "",
            status TEXT NOT NULL DEFAULT "pending",
            created_at TEXT NOT NULL DEFAULT (datetime(\'now\')),
            resolved_at TEXT
        )');
        setting_set('mail_schema_v', '3');
    } catch (\Throwable $e) {
        error_log('[menuiste] mail_ensure_schema: ' . $e->getMessage());
    }
}
mail_ensure_schema();

// İşletme profili şeması: hakkımızda + çalışma saatleri + IBAN + WhatsApp (idempotent).
function profile_ensure_schema(): void
{
    if (setting_get('profile_schema_v') === '1') return;
    try {
        $cols = db()->query('PRAGMA table_info(restaurants)')->fetchAll(PDO::FETCH_COLUMN, 1);
        foreach ([
            'about'         => "TEXT DEFAULT ''",   // işletme hikayesi / hakkımızda
            'working_hours' => "TEXT DEFAULT ''",   // JSON: {"mon":["09:00","23:00"],...} — [] veya yok = kapalı
            'iban'          => "TEXT DEFAULT ''",
            'iban_name'     => "TEXT DEFAULT ''",   // hesap sahibi
            'whatsapp'      => "TEXT DEFAULT ''",   // WhatsApp no; boşsa phone kullanılır
        ] as $col => $def) {
            if (!in_array($col, $cols, true)) db()->exec("ALTER TABLE restaurants ADD COLUMN $col $def");
        }
        setting_set('profile_schema_v', '1');
    } catch (\Throwable $e) {
        error_log('[menuiste] profile_ensure_schema: ' . $e->getMessage());
    }
}
profile_ensure_schema();

// ---------- Aktivite / denetim günlüğü ----------
// Tek tablo tüm olayları toplar: giriş (başarılı/başarısız), platform işlemleri,
// restoran panel hareketleri. Mail/SMS ise mail_log'ta. Platform panelinde birleşik gösterilir.
function activity_ensure_schema(): void
{
    if (setting_get('activity_schema_v') === '1') return;
    try {
        db()->exec('CREATE TABLE IF NOT EXISTS activity_log (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            actor TEXT NOT NULL DEFAULT "system",   -- platform | restaurant | customer | system
            restaurant_id INTEGER,                  -- ilgili restoran (NULL = platform geneli)
            event TEXT NOT NULL,                    -- login | login_fail | product_add | ...
            detail TEXT NOT NULL DEFAULT "",
            ip TEXT NOT NULL DEFAULT "",
            created_at TEXT NOT NULL DEFAULT (datetime(\'now\'))
        )');
        db()->exec('CREATE INDEX IF NOT EXISTS idx_activity_rest ON activity_log(restaurant_id)');
        db()->exec('CREATE INDEX IF NOT EXISTS idx_activity_created ON activity_log(created_at)');
        // Restoran satırına hızlı "son giriş" bilgisi
        $cols = db()->query('PRAGMA table_info(restaurants)')->fetchAll(PDO::FETCH_COLUMN, 1);
        if (!in_array('last_login', $cols, true)) db()->exec("ALTER TABLE restaurants ADD COLUMN last_login TEXT DEFAULT ''");
        setting_set('activity_schema_v', '1');
    } catch (\Throwable $e) {
        error_log('[menuiste] activity_ensure_schema: ' . $e->getMessage());
    }
}
activity_ensure_schema();

// İstemci IP'si (Cloudflare arkasında CF-Connecting-IP önceliklidir).
function client_ip(): string
{
    foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'] as $k) {
        $v = $_SERVER[$k] ?? '';
        if ($v !== '') return mb_substr(trim(explode(',', $v)[0]), 0, 45);
    }
    return '';
}

// Aktivite kaydı ekle (sessiz: hata olsa akışı bozmaz).
// $event: kısa anahtar; $rid: ilgili restoran; $actor: platform|restaurant|customer|system
function activity_add(string $event, ?int $rid = null, string $detail = '', string $actor = 'system'): void
{
    try {
        db()->prepare('INSERT INTO activity_log (actor, restaurant_id, event, detail, ip) VALUES (?,?,?,?,?)')
            ->execute([$actor, $rid, $event, mb_substr($detail, 0, 500), client_ip()]);
    } catch (\Throwable $e) {
        error_log('[menuiste] activity_add: ' . $e->getMessage());
    }
}

// ---------- Ödeme / dekont (OCR ile otomatik onay) ----------
define('RECEIPT_DIR', BASE_DIR . '/data/receipts'); // webroot dışı — dekontlar gizli

// Ödeme şeması: restoran ödeme referans kodu + dekont/OCR alanları (idempotent).
function payment_ensure_schema(): void
{
    if (setting_get('payment_schema_v') === '1') return;
    try {
        $cols = db()->query('PRAGMA table_info(restaurants)')->fetchAll(PDO::FETCH_COLUMN, 1);
        if (!in_array('pay_code', $cols, true)) db()->exec("ALTER TABLE restaurants ADD COLUMN pay_code TEXT DEFAULT ''");
        $pc = db()->query('PRAGMA table_info(payment_notifications)')->fetchAll(PDO::FETCH_COLUMN, 1);
        foreach ([
            'receipt'     => "TEXT DEFAULT ''",   // dekont dosya adı (data/receipts içinde)
            'method'      => "TEXT DEFAULT 'manual'", // manual | auto
            'ocr_amount'  => "TEXT DEFAULT ''",
            'ocr_matched' => "INTEGER DEFAULT 0",
            'ocr_raw'     => "TEXT DEFAULT ''",    // OCR ham özet (banka/tarih/açıklama)
        ] as $col => $def) {
            if (!in_array($col, $pc, true)) db()->exec("ALTER TABLE payment_notifications ADD COLUMN $col $def");
        }
        setting_set('payment_schema_v', '1');
    } catch (\Throwable $e) {
        error_log('[menuiste] payment_ensure_schema: ' . $e->getMessage());
    }
}
payment_ensure_schema();

// Kodları karşılaştırmak için normalize: büyük harf + yalnız harf/rakam.
function pay_code_norm(string $s): string
{
    return preg_replace('/[^A-Z0-9]/', '', mb_strtoupper($s, 'UTF-8'));
}

// Restoranın benzersiz ödeme referans kodu (açıklamaya yazılır). Yoksa üretip saklar.
// Biçim: MI + 6 karakter (karışması zor alfabe). Örn. MI7K3P9R.
function restaurant_pay_code(array $rest): string
{
    $code = trim((string)($rest['pay_code'] ?? ''));
    if ($code !== '') return $code;
    $alpha = 'ACDEFGHJKLMNPRTUVWXY34679';
    for ($try = 0; $try < 12; $try++) {
        $c = 'MI';
        for ($i = 0; $i < 6; $i++) $c .= $alpha[random_int(0, strlen($alpha) - 1)];
        $st = db()->prepare('SELECT COUNT(*) FROM restaurants WHERE pay_code = ?');
        $st->execute([$c]);
        if ((int)$st->fetchColumn() === 0) {
            db()->prepare('UPDATE restaurants SET pay_code = ? WHERE id = ?')->execute([$c, (int)$rest['id']]);
            return $c;
        }
    }
    return 'MI' . str_pad((string)(int)$rest['id'], 6, '0', STR_PAD_LEFT);
}

// Dekont yüklemesini doğrula, GÜVENLİ hale getir ve webroot dışına kaydet.
// Güvenlik: yalnız gerçekten çözülebilen görüntüler kabul edilir; dosya GD ile
// piksel piksel YENİDEN KODLANIR — böylece gömülü betik/polyglot/kötü amaçlı yük
// (EXIF içindeki PHP, sahte uzantılı dosyalar vb.) tamamen nötralize olur.
// Sonuç her zaman temiz bir JPEG'dir; çalıştırılamaz konumda (data/ altı) saklanır.
function receipt_store(string $field): ?array
{
    if (empty($_FILES[$field]) || ($_FILES[$field]['error'] ?? 1) !== UPLOAD_ERR_OK) return null;
    $f = $_FILES[$field];
    if (($f['size'] ?? 0) <= 0 || $f['size'] > 8 * 1024 * 1024) return null;
    if (!is_uploaded_file($f['tmp_name'])) return null;
    // Uzantı/MIME'e GÜVENME — gerçekten görüntü mü, piksel boyutları makul mü?
    $info = @getimagesize($f['tmp_name']);
    if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) return null;
    if ($info[0] < 1 || $info[1] < 1 || $info[0] > 8000 || $info[1] > 8000) return null;
    $raw = @file_get_contents($f['tmp_name']);
    if ($raw === false) return null;
    $src = @imagecreatefromstring($raw); // bozuk/kötü amaçlı dosya burada başarısız olur
    if (!$src) return null;
    $w = imagesx($src); $h = imagesy($src);
    // Beyaz zemine düzleştir (alfa güvenliği) ve TEMİZ JPEG olarak yeniden kodla
    $canvas = imagecreatetruecolor($w, $h);
    $white = imagecolorallocate($canvas, 255, 255, 255);
    imagefilledrectangle($canvas, 0, 0, $w, $h, $white);
    imagecopy($canvas, $src, 0, 0, 0, 0, $w, $h);
    imagedestroy($src);
    if (!is_dir(RECEIPT_DIR)) @mkdir(RECEIPT_DIR, 0700, true);
    $name = date('Ymd') . '_' . bin2hex(random_bytes(8)) . '.jpg';
    $abs = RECEIPT_DIR . '/' . $name;
    $ok = imagejpeg($canvas, $abs, 90);
    imagedestroy($canvas);
    if (!$ok) return null;
    @chmod($abs, 0600);
    return ['name' => $name, 'abs' => $abs, 'mime' => 'image/jpeg'];
}

// Dekontu gpt-4o-mini vision ile oku; referans kodu eşleşiyor mu?
// Dönen: ['matched'=>bool, 'amount'=>string, 'summary'=>string, 'error'=>?string]
function receipt_ocr(string $absPath, string $mime, string $payCode): array
{
    if (openai_key() === '') return ['matched' => false, 'amount' => '', 'summary' => '', 'error' => 'OCR yapılandırılmamış.'];
    $bytes = @file_get_contents($absPath);
    if ($bytes === false) return ['matched' => false, 'amount' => '', 'summary' => '', 'error' => 'Dekont okunamadı.'];
    $dataUrl = 'data:' . $mime . ';base64,' . base64_encode($bytes);
    $resp = openai_json([
        ['role' => 'system', 'content' =>
            'Bir banka havale/EFT dekontunun görüntüsünü okuyorsun (OCR). Şu JSON alanlarını doldur, yalnız JSON döndür: '
            . '{"aciklama":"dekonttaki açıklama/referans/description alanının tam metni","tutar":"tutar (rakam ve para birimi)","tarih":"işlem tarihi","banka":"banka adı","alici":"alıcı ad/ünvan"}. '
            . 'Okuyamadığın alanı boş bırak, uydurma.'],
        ['role' => 'user', 'content' => [
            ['type' => 'text', 'text' => 'Bu dekontu oku ve alanları çıkar.'],
            ['type' => 'image_url', 'image_url' => ['url' => $dataUrl]],
        ]],
    ], 800, 45);
    if (isset($resp['_error'])) return ['matched' => false, 'amount' => '', 'summary' => '', 'error' => $resp['_error']];
    $aciklama = (string)($resp['aciklama'] ?? '');
    $tutar    = mb_substr(trim((string)($resp['tutar'] ?? '')), 0, 40);
    $banka    = mb_substr(trim((string)($resp['banka'] ?? '')), 0, 60);
    $tarih    = mb_substr(trim((string)($resp['tarih'] ?? '')), 0, 40);
    $alici    = mb_substr(trim((string)($resp['alici'] ?? '')), 0, 80);
    // Eşleşme: tüm metinleri birleştir, normalize et, kod geçiyor mu?
    $blob = pay_code_norm($aciklama . ' ' . $tutar . ' ' . $banka . ' ' . $alici);
    $matched = $payCode !== '' && str_contains($blob, pay_code_norm($payCode));
    $summary = trim(($banka !== '' ? $banka : '') . ($tarih !== '' ? ' · ' . $tarih : '')
        . ($aciklama !== '' ? ' · Açıklama: ' . mb_substr($aciklama, 0, 80) : ''), ' ·');
    return ['matched' => $matched, 'amount' => $tutar, 'summary' => $summary, 'error' => null];
}

// ---------- İşletme profili yardımcıları ----------
/** Haftanın günleri (JSON anahtarı → görünen ad). Pazartesi başlangıç. */
function wh_days(): array
{
    return ['mon' => 'Pazartesi', 'tue' => 'Salı', 'wed' => 'Çarşamba', 'thu' => 'Perşembe',
            'fri' => 'Cuma', 'sat' => 'Cumartesi', 'sun' => 'Pazar'];
}
/** working_hours JSON'unu normalize et: her gün için ['09:00','23:00'] ya da null (kapalı). */
function working_hours_parse(?string $json): array
{
    $j = json_decode((string)$json, true);
    $out = [];
    foreach (array_keys(wh_days()) as $d) {
        $v = is_array($j) ? ($j[$d] ?? null) : null;
        if (is_array($v) && count($v) === 2 && preg_match('/^\d{1,2}:\d{2}$/', (string)$v[0]) && preg_match('/^\d{1,2}:\d{2}$/', (string)$v[1])) {
            $out[$d] = [(string)$v[0], (string)$v[1]];
        } else {
            $out[$d] = null; // kapalı
        }
    }
    return $out;
}
function working_hours_has(array $wh): bool
{
    foreach ($wh as $v) if ($v !== null) return true;
    return false;
}
/** Şu anki (Europe/Istanbul) duruma göre açık mı + bugünün aralığı. */
function wh_status_now(array $wh): array
{
    try { $now = new DateTime('now', new DateTimeZone('Europe/Istanbul')); }
    catch (\Throwable $e) { $now = new DateTime('now'); }
    $map = [1 => 'mon', 2 => 'tue', 3 => 'wed', 4 => 'thu', 5 => 'fri', 6 => 'sat', 7 => 'sun'];
    $todayKey = $map[(int)$now->format('N')];
    $today = $wh[$todayKey] ?? null;
    if (!$today) return ['open' => false, 'today' => null, 'day' => $todayKey];
    $cur = (int)$now->format('H') * 60 + (int)$now->format('i');
    [$f, $t] = $today;
    $fm = ((int)explode(':', $f)[0]) * 60 + (int)explode(':', $f)[1];
    $tm = ((int)explode(':', $t)[0]) * 60 + (int)explode(':', $t)[1];
    // Gece yarısını aşan aralık desteği (ör. 18:00–02:00)
    $open = $tm > $fm ? ($cur >= $fm && $cur < $tm) : ($cur >= $fm || $cur < $tm);
    return ['open' => $open, 'today' => $today, 'day' => $todayKey];
}
