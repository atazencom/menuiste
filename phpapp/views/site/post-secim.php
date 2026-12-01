<?php /* Blog yazısı — scope: $post, $postSlug, $lang, $t, $L, $nav, $demoUrl, $isEn, $base */
$title    = $isEn ? $post['en'][0] : $post['tr'][0];
$dateStr  = $isEn ? date('M j, Y', strtotime($post['date'])) : date('d.m.Y', strtotime($post['date']));
$featuresUrl  = $nav['features'];
$pricingUrl   = $nav['pricing'];
$nutritionUrl = $isEn ? '/en/features/calorie-allergen' : '/ozellikler/kalori-alerjen';
$orderingUrl  = $isEn ? '/en/features/table-ordering' : '/ozellikler/masadan-siparis';
$langUrl      = $isEn ? '/en/features/multilingual' : '/ozellikler/coklu-dil';
$aiUrl        = $isEn ? '/en/features/ai-menu' : '/ozellikler/yapay-zeka-menu';
$zorunlulukPost = $isEn ? '/en/blog/is-qr-menu-mandatory-2026' : '/blog/qr-menu-zorunlu-mu-2026';
?>
<section class="sec" style="padding-top:44px;padding-bottom:0">
  <div class="wrap" style="max-width:760px">
    <a href="<?= $nav['blog'] ?>" style="font-size:13px;color:#c2410c;font-weight:600;text-decoration:none">&larr; <?= $L('Tüm yazılar', 'All articles') ?></a>
    <div style="margin-top:16px"><span class="kicker-line"><?= $L('Rehber', 'Guide') ?></span></div>
    <h1 class="h1" style="margin-top:12px;font-size:clamp(28px,4.2vw,40px)"><?= e($title) ?></h1>
    <div style="margin-top:14px;font-size:13.5px;color:#a8a29e"><?= $L('Yayın', 'Published') ?>: <?= $dateStr ?> &middot; <?= $L('menüiste ekibi', 'menüiste team') ?> &middot; <?= $L('9 dk okuma', '9 min read') ?></div>
  </div>
</section>

<section class="sec" style="padding-top:26px">
  <div class="wrap prose">
    <p><?= $L(
      "Piyasada onlarca QR menü uygulaması var ve çoğu ilk bakışta birbirine benziyor: bir karekod, bir ürün listesi. Ama günlük operasyonda fark yaratan şey menünün göründüğü ekran değil; <strong>arkasındaki sistem</strong>. Yanlış seçim, gizli komisyonlar, eksik özellikler ve zahmetli güncellemelerle aylarca uğraşmak demek. Bu rehberde, doğru QR menü sistemini seçerken bakmanız gereken 8 kriteri sıraladık.",
      "There are dozens of QR menu apps on the market and most look alike at first glance: a QR code, a list of items. But what makes a difference in daily operations is not the screen the menu appears on; it is the <strong>system behind it</strong>. The wrong choice means months of dealing with hidden commissions, missing features and tedious updates. In this guide we list the 8 criteria you should look at when choosing the right QR menu system."
    ) ?></p>

    <h2><?= $L('Seçim yaparken bakılacak 8 kriter', 'The 8 criteria to consider when choosing') ?></h2>

    <h3><?= $L('1. Sadece menü mü, sipariş de var mı?', '1. Menu only, or ordering too?') ?></h3>
    <p><?= $L(
      "Birçok sistem yalnızca menüyü gösterir. Oysa asıl değer, müşterinin masadan doğrudan sipariş verebilmesi ve bu siparişin masa bilgisiyle mutfağa/panele düşmesidir. Sipariş özelliği servis hızını artırır, garson yükünü azaltır. Sadece bugünkü ihtiyacınıza değil, altı ay sonrasına da bakın: menüyle başlayıp sipariş modülünü sorunsuz açabileceğiniz bir sistem tercih edin. menüiste'de <a href=\"{$orderingUrl}\">masadan sipariş</a> baştan tümleşiktir.",
      "Many systems only display the menu. Yet the real value is the guest ordering directly from the table and that order dropping into the kitchen/panel with the table number. An ordering feature increases service speed and reduces waiter load. Look not only at today's need but six months ahead: choose a system where you can start with the menu and open the ordering module seamlessly. In menüiste, <a href=\"{$orderingUrl}\">table ordering</a> is integrated from the start."
    ) ?></p>

    <h3><?= $L('2. Çok dilli menü desteği', '2. Multilingual menu support') ?></h3>
    <p><?= $L(
      "Turistik bir bölgedeyseniz menünün ziyaretçinin dilinde açılması ciddi bir avantajdır. Otomatik ama denetlenebilir çeviri, telefon diline göre otomatik dil seçimi ve panelden çeviri düzenleme aranması gereken özellikler. menüiste menüyü <a href=\"{$langUrl}\">5 dilde</a> sunar ve turist QR okuttuğunda menü telefonunun dilinde açılır.",
      "If you are in a tourist area, the menu opening in the visitor's language is a serious advantage. Automatic yet reviewable translation, automatic language selection based on the phone's language, and editing translations from the panel are features to look for. menüiste presents the menu in <a href=\"{$langUrl}\">5 languages</a>, and when a tourist scans, the menu opens in their phone's language."
    ) ?></p>

    <h3><?= $L('3. Yönetmelik uyumu: kalori ve alerjen', '3. Regulatory compliance: calorie and allergen') ?></h3>
    <p><?= $L(
      "2026 ile birlikte menülerde kalori, besin değeri ve alerjen bilgisi giderek önem kazanıyor. Seçtiğiniz sistemin bu alanlar için hazır yapıya sahip olması, ileride ek maliyet ve panik yaşamamanızı sağlar. menüiste'nin <a href=\"{$nutritionUrl}\">kalori &amp; alerjen</a> özelliği bu bilgileri ürün bazında düzenli göstermek için tasarlanmıştır. Konunun ayrıntısı için <a href=\"{$zorunlulukPost}\">2026 yönetmeliği yazımıza</a> bakabilirsiniz.",
      "With 2026, calorie, nutrition and allergen information on menus is becoming increasingly important. A system with a ready structure for these fields saves you from extra cost and panic later. menüiste's <a href=\"{$nutritionUrl}\">calorie &amp; allergen</a> feature is designed to present this information neatly per item. For details, see our <a href=\"{$zorunlulukPost}\">2026 regulation article</a>."
    ) ?></p>

    <h3><?= $L('4. Komisyon ve gizli ücretler', '4. Commissions and hidden fees') ?></h3>
    <p><?= $L(
      "Bazı platformlar aylık ücrete ek olarak her siparişten komisyon alır. Yoğun bir işletmede bu, yılda ciddi bir tutara ulaşabilir. Sözleşmeyi imzalamadan önce şu soruları sorun: sipariş başına komisyon var mı? Kurulum ücreti? Ekstra masa/dil/kullanıcı için ek ödeme? menüiste sabit aylık ücretle çalışır — <strong>sipariş komisyonu yoktur</strong> ve fiyatlar <a href=\"{$pricingUrl}\">fiyatlandırma sayfasında</a> açıktır.",
      "Some platforms take a commission on every order on top of the monthly fee. In a busy business this can reach a significant amount per year. Before signing, ask: is there a per-order commission? A setup fee? Extra charges for additional tables/languages/users? menüiste works on a fixed monthly fee — there is <strong>no order commission</strong> and prices are transparent on the <a href=\"{$pricingUrl}\">pricing page</a>."
    ) ?></p>

    <h3><?= $L('5. Kurulum kolaylığı ve yapay zekâ', '5. Ease of setup and AI') ?></h3>
    <p><?= $L(
      "Menüyü sisteme aktarmak günler sürmemeli. Onlarca ürünü elle girmek yerine, kağıt menünün fotoğrafından otomatik içe aktarma büyük zaman kazandırır. menüiste'nin <a href=\"{$aiUrl}\">yapay zekâ ile menü kurulumu</a> kategori, ürün ve fiyatları fotoğraftan çıkarır; kalori ve alerjen için de öneri sunar. Böylece dakikalar içinde yayına hazır olursunuz.",
      "Getting the menu into the system shouldn't take days. Instead of entering dozens of items by hand, automatic import from a photo of the paper menu saves major time. menüiste's <a href=\"{$aiUrl}\">AI menu setup</a> extracts categories, items and prices from a photo and offers suggestions for calorie and allergen too. So you are ready to go live within minutes."
    ) ?></p>

    <h3><?= $L('6. Markalaşma ve özelleştirme', '6. Branding and customization') ?></h3>
    <p><?= $L(
      "Menü, markanızın bir uzantısıdır. Logo, renk, yazı tipi ve ürün fotoğraflarıyla kendi kimliğinizi yansıtabilmelisiniz. Rakip logosuyla dolu, tek tip görünen bir menü profesyonel durmaz. Baskıya hazır, düzenlenebilir masa QR kartları da markanızı masada tamamlar. Menünüzün sizin gibi görünmesine izin veren bir sistem seçin.",
      "The menu is an extension of your brand. You should be able to reflect your own identity with logo, color, font and product photos. A generic-looking menu full of a competitor's logo does not look professional. Print-ready, editable table QR cards also complete your brand on the table. Choose a system that lets your menu look like you."
    ) ?></p>

    <h3><?= $L('7. Canlı pano ve operasyon yönetimi', '7. Live board and operations management') ?></h3>
    <p><?= $L(
      "Sipariş alıyorsanız, bunları yönetecek bir arka ofis şarttır: yeni → hazırlanıyor → servis akışı, sesli bildirim, mutfak/bar ayrımı, garson ve hesap çağırma, adisyon takibi. İyi bir canlı pano yoğun saatte kaosu düzene çevirir. Sistemi seçerken sadece müşteri ekranını değil, personelin göreceği paneli de mutlaka deneyin.",
      "If you take orders, a back office to manage them is essential: new → preparing → served flow, sound alerts, kitchen/bar routing, waiter and bill calls, open-tab tracking. A good live board turns rush-hour chaos into order. When choosing, be sure to try not only the guest screen but also the panel your staff will see."
    ) ?></p>

    <h3><?= $L('8. Destek ve fiyat', '8. Support and price') ?></h3>
    <p><?= $L(
      "Bir sorun çıktığında ulaşabileceğiniz, sizinle aynı dili konuşan bir destek ekibi paha biçilmezdir. Kurulumda yardım, hızlı yanıt ve düzenli güncellemeler sunan bir sağlayıcı tercih edin. Fiyatı değerlendirirken toplam sahip olma maliyetine bakın: aylık ücret + kurulum + komisyon + ekstra modüller. menüiste'de kurulum desteği dâhildir ve <a href=\"{$pricingUrl}\">fiyatlar nettir</a>; dilediğiniz zaman iptal edebilirsiniz.",
      "When something goes wrong, a support team you can reach that speaks your language is priceless. Choose a provider that offers setup help, quick responses and regular updates. When evaluating price, look at total cost of ownership: monthly fee + setup + commission + extra modules. In menüiste, setup support is included and <a href=\"{$pricingUrl}\">prices are transparent</a>; you can cancel anytime."
    ) ?></p>

    <h2><?= $L('Özet: kontrol listesi', 'Summary: a checklist') ?></h2>
    <ul>
      <li><?= $L('Menüyle birlikte gerçek sipariş yönetimi sunuyor mu?', 'Does it offer real order management along with the menu?') ?></li>
      <li><?= $L('Çok dil ve otomatik dil seçimi var mı?', 'Is there multi-language and automatic language selection?') ?></li>
      <li><?= $L('Kalori/alerjen gibi yönetmelik alanlarına hazır mı?', 'Is it ready for regulatory fields like calorie/allergen?') ?></li>
      <li><?= $L('Sipariş komisyonu ve gizli ücret yok mu?', 'Is it free of order commissions and hidden fees?') ?></li>
      <li><?= $L('Kurulum hızlı ve yapay zekâ destekli mi?', 'Is setup fast and AI-assisted?') ?></li>
      <li><?= $L('Markanıza göre özelleştirilebiliyor mu?', 'Can it be customized to your brand?') ?></li>
      <li><?= $L('Canlı pano ile operasyonu yönetiyor mu?', 'Does it manage operations with a live board?') ?></li>
      <li><?= $L('Destek ve toplam maliyet makul mü?', 'Are support and total cost reasonable?') ?></li>
    </ul>
    <p><?= $L(
      "Bu sekiz başlığı bir tabloya döküp adaylarınızı yan yana koyduğunuzda karar netleşir. menüiste'nin tüm bu maddelere nasıl yaklaştığını <a href=\"{$featuresUrl}\">özellikler sayfasında</a> inceleyebilir, canlı demoyu deneyebilirsiniz.",
      "Once you put these eight items in a table and line your candidates up side by side, the decision becomes clear. You can see how menüiste approaches all of these on the <a href=\"{$featuresUrl}\">features page</a> and try the live demo."
    ) ?></p>
  </div>
</section>

<?php require VIEW_DIR . '/site/_post-tail.php'; ?>
