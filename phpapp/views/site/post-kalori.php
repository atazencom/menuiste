<?php /* Blog yazısı — scope: $post, $postSlug, $lang, $t, $L, $nav, $demoUrl, $isEn, $base */
$title    = $isEn ? $post['en'][0] : $post['tr'][0];
$dateStr  = $isEn ? date('M j, Y', strtotime($post['date'])) : date('d.m.Y', strtotime($post['date']));
$nutritionUrl = $isEn ? '/en/features/calorie-allergen' : '/ozellikler/kalori-alerjen';
$aiUrl        = $isEn ? '/en/features/ai-menu' : '/ozellikler/yapay-zeka-menu';
$zorunlulukPost = $isEn ? '/en/blog/is-qr-menu-mandatory-2026' : '/blog/qr-menu-zorunlu-mu-2026';
$secimPost      = $isEn ? '/en/blog/how-to-choose-qr-menu' : '/blog/en-iyi-qr-menu-nasil-secilir';
?>
<section class="sec" style="padding-top:44px;padding-bottom:0">
  <div class="wrap" style="max-width:760px">
    <a href="<?= $nav['blog'] ?>" style="font-size:13px;color:#c2410c;font-weight:600;text-decoration:none">&larr; <?= $L('Tüm yazılar', 'All articles') ?></a>
    <div style="margin-top:16px"><span class="kicker-line"><?= $L('Yönetmelik', 'Regulation') ?></span></div>
    <h1 class="h1" style="margin-top:12px;font-size:clamp(28px,4.2vw,40px)"><?= e($title) ?></h1>
    <div style="margin-top:14px;font-size:13.5px;color:#a8a29e"><?= $L('Yayın', 'Published') ?>: <?= $dateStr ?> &middot; <?= $L('menüiste ekibi', 'menüiste team') ?> &middot; <?= $L('8 dk okuma', '8 min read') ?></div>
  </div>
</section>

<section class="sec" style="padding-top:26px">
  <div class="wrap prose">
    <p><?= $L(
      "Restoran ve kafeler için 2026, menülerin sadece fiyatı değil; <strong>ne yediğimizi de şeffaf biçimde göstermesi</strong> gereken bir yıl olacak. Tarım ve Orman Bakanlığı'nın gıda etiketleme ve tüketici bilgilendirme yaklaşımı doğrultusunda, menülerde kalori ve alerjen bilgisinin gösterilmesi kademeli olarak yaygınlaşıyor. Bu rehberde kapsamı, tarihleri, menüde tam olarak neyin bulunması gerektiğini ve QR/dijital menüyle bu yükü nasıl kolayca taşıyacağınızı anlatıyoruz.",
      "For restaurants and cafés, 2026 will be a year in which menus must transparently show not only the price but also <strong>what we are eating</strong>. In line with the Ministry of Agriculture and Forestry's approach to food labeling and consumer information, displaying calorie and allergen data on menus is being phased in gradually. In this guide we cover the scope, the dates, exactly what must appear on the menu, and how to carry this burden easily with a QR/digital menu."
    ) ?></p>

    <h2><?= $L('1 Temmuz 2026: neler değişiyor?', '1 July 2026: what is changing?') ?></h2>
    <p><?= $L(
      "Güncel düzenlemeye göre, 1 Temmuz 2026 itibarıyla belirli işletmelerin menülerinde sundukları yiyecek ve içeceklere dair besin ve alerjen bilgilerini tüketiciye sunması bekleniyor. Amaç, tüketicinin sipariş vermeden önce kalori ve olası alerjenler hakkında bilgi sahibi olmasını sağlamak. Bu, özellikle porsiyon büyüklüğü ve içerik konusunda müşteriye net bir görünürlük getiriyor.",
      "According to the current regulation, as of 1 July 2026 certain businesses are expected to provide consumers with nutrition and allergen information about the foods and drinks they serve on their menus. The aim is to let the consumer know about calories and potential allergens before ordering. This brings clear visibility for the guest, especially regarding portion size and content."
    ) ?></p>

    <h2><?= $L('Kimler kapsamda? Kademeli geçiş', 'Who is in scope? A phased transition') ?></h2>
    <p><?= $L(
      "Düzenlemenin bir defada tüm işletmeleri kapsaması beklenmiyor. Genel yaklaşım, <strong>zincir ve büyük ölçekli işletmelerle başlayıp</strong> zamanla kapsamı genişletmek yönünde. Uygulamanın 2027 sonuna doğru daha küçük işletmeleri de kapsayacak şekilde kademeli olarak yaygınlaşması öngörülüyor.",
      "The regulation is not expected to cover all businesses at once. The general approach is to <strong>start with chains and larger-scale businesses</strong> and expand the scope over time. Adoption is expected to broaden gradually toward the end of 2027 to include smaller businesses as well."
    ) ?></p>
    <p><?= $L(
      "Bu kademeli yapı, küçük işletmelere hazırlık için zaman tanısa da erken hazırlanmanın avantajı büyük: menü verilerini bir kez düzgün girdiğinizde, kapsam size ulaştığında ek bir efor gerekmez. Kısacası “sıra bana gelince yaparım” yerine “altyapıyı şimdiden hazır tutayım” demek daha akıllıca.",
      "While this phased structure gives smaller businesses time to prepare, the advantage of preparing early is significant: once you enter your menu data properly, no extra effort is needed when the scope reaches you. In short, “I'll do it when it's my turn” is less wise than “let me keep the infrastructure ready now.”"
    ) ?></p>

    <h2><?= $L('Menüde hangi bilgiler gösterilmeli?', 'What must be shown on the menu?') ?></h2>
    <p><?= $L('Kapsamdaki işletmeler için menüde ürün bazında şu bilgilerin bulunması bekleniyor:', 'For businesses in scope, the following per-item information is expected on the menu:') ?></p>
    <ul>
      <li><?= $L('Enerji değeri (kalori) — porsiyon başına net biçimde.', 'Energy value (calories) — clearly, per portion.') ?></li>
      <li><?= $L('Temel besin değerleri: protein, karbonhidrat ve yağ.', 'Core nutrition values: protein, carbohydrate and fat.') ?></li>
      <li><?= $L('İçindekiler / temel bileşenler.', 'Ingredients / core components.') ?></li>
      <li><?= $L('Alerjen uyarıları: gluten, süt, yumurta, fındık-fıstık, kabuklu deniz ürünleri, soya, susam gibi başlıca alerjenler.', 'Allergen warnings: major allergens such as gluten, milk, egg, nuts, shellfish, soy and sesame.') ?></li>
    </ul>
    <p><?= $L(
      "Bu bilgilerin okunaklı, doğru ve güncel olması esastır. Menüde alan sınırlı olduğu için, birçok işletme bu detayları ürünün yanındaki bir bağlantı veya genişleyen bir alanda göstermeyi tercih ediyor — dijital menünün en güçlü olduğu nokta da tam burası.",
      "It is essential that this information is legible, accurate and up to date. Because space on a menu is limited, many businesses prefer to show these details in a link next to the item or in an expandable area — and this is exactly where a digital menu is strongest."
    ) ?></p>

    <h2><?= $L('QR ve dijital ekranla gösterim geçerli mi?', 'Is display via QR and digital screens valid?') ?></h2>
    <p><?= $L(
      "Evet. Bilgilerin mutlaka basılı menüde yer alması gerekmez; tüketicinin kolayca, ek uygulama indirmeden erişebildiği bir <strong>QR menü veya dijital ekran</strong> üzerinden sunum genel olarak kabul gören bir yöntemdir. Önemli olan, müşterinin sipariş anında bu bilgilere pratik biçimde ulaşabilmesidir. QR menünün yasal bağlamını daha geniş ele aldığımız yazımıza da bakabilirsiniz: <a href=\"{$zorunlulukPost}\">QR Menü Zorunlu mu? 2026 Yönetmeliği</a>.",
      "Yes. The information does not have to appear on a printed menu; presentation via a <strong>QR menu or a digital screen</strong> that the consumer can access easily, without downloading an app, is a generally accepted method. What matters is that the guest can reach this information practically at the moment of ordering. You can also read our broader article on the legal context of QR menus: <a href=\"{$zorunlulukPost}\">Is a QR Menu Mandatory? The 2026 Regulation</a>."
    ) ?></p>

    <h2><?= $L('Denetim ve olası yaptırımlar', 'Inspection and possible sanctions') ?></h2>
    <p><?= $L(
      "Gıda güvenliği ve tüketici bilgilendirme kuralları düzenli denetime tabidir. Eksik, yanlış ya da yanıltıcı bilgi verilmesi hem idari yaptırım hem de itibar riski doğurabilir. Özellikle alerjen bilgisinin hatalı olması, sağlık açısından ciddi sonuçlar doğurabileceği için en hassas başlıklardan biridir. Bu nedenle verilerin ürün reçeteleriyle tutarlı ve güncel tutulması kritik önemdedir.",
      "Food safety and consumer information rules are subject to regular inspection. Providing incomplete, incorrect or misleading information can create both administrative sanctions and reputational risk. Incorrect allergen information in particular is one of the most sensitive topics, as it can have serious health consequences. For this reason, keeping the data consistent with product recipes and up to date is critical."
    ) ?></p>

    <h2><?= $L('Nasıl hazırlanmalı? Adım adım', 'How to prepare: step by step') ?></h2>
    <ul>
      <li><?= $L('1. Menünüzdeki tüm ürünleri ve reçete/porsiyon bilgilerini listeleyin.', '1. List all items on your menu with their recipe/portion details.') ?></li>
      <li><?= $L('2. Her ürün için kalori, protein, karbonhidrat ve yağ değerlerini belirleyin.', '2. Determine calorie, protein, carbohydrate and fat values for each item.') ?></li>
      <li><?= $L('3. İçindekileri ve alerjenleri işaretleyin; şüpheli durumları tedarikçi bilgisiyle doğrulayın.', '3. Mark ingredients and allergens; verify uncertain cases with supplier information.') ?></li>
      <li><?= $L('4. Bu verileri dijital menünüze işleyin ve müşterinin kolayca görebileceği bir yerde gösterin.', '4. Enter this data into your digital menu and show it where the guest can easily see it.') ?></li>
      <li><?= $L('5. Reçete değiştikçe bilgileri güncel tutun — özellikle mevsimsel ürünlerde.', '5. Keep the data current as recipes change — especially for seasonal items.') ?></li>
    </ul>

    <h2><?= $L('Yapay zekâ ile hızlı doldurma', 'Fast filling with AI') ?></h2>
    <p><?= $L(
      "Onlarca ürün için kalori ve alerjen alanlarını elle doldurmak yorucu görünebilir. menüiste'nin <a href=\"{$aiUrl}\">yapay zekâ ile menü kurulumu</a> özelliği bu süreci hızlandırır: kağıt menünüzün fotoğrafından ürünleri çıkarır, her ürün için makul kalori, besin değeri ve alerjen önerileri sunar. Siz yalnızca kontrol edip onaylarsınız — sıfırdan yazmak yerine hazır bir taslağı düzenlersiniz.",
      "Filling calorie and allergen fields by hand for dozens of items can look exhausting. menüiste's <a href=\"{$aiUrl}\">AI menu setup</a> feature speeds this up: it extracts items from a photo of your paper menu and offers reasonable calorie, nutrition and allergen suggestions for each. You simply review and approve — editing a ready draft instead of writing from scratch."
    ) ?></p>
    <p><?= $L(
      "Tüm bu alanları yönetmeliğe uygun biçimde sunmak için tasarlanmış <a href=\"{$nutritionUrl}\">kalori &amp; alerjen özelliğimizi</a> inceleyebilir; doğru sistemi seçerken nelere dikkat edeceğinizi <a href=\"{$secimPost}\">8 kriterlik rehberimizden</a> okuyabilirsiniz.",
      "You can explore our <a href=\"{$nutritionUrl}\">calorie &amp; allergen feature</a>, designed to present all these fields in a regulation-compliant way; and read what to watch for when choosing the right system in our <a href=\"{$secimPost}\">8-criteria guide</a>."
    ) ?></p>

    <div style="margin-top:26px;background:rgba(120,113,108,.08);border-radius:14px;padding:18px 20px">
      <p style="margin:0;font-size:14px"><strong><?= $L('Not:', 'Note:') ?></strong> <?= $L(
        "Bu içerik genel bilgilendirme amaçlıdır, hukuki veya beslenme danışmanlığı yerine geçmez. Kapsam, tarih ve gereklilikler güncellenebilir; işletmenizi bağlayan yürürlükteki metinleri Tarım ve Orman Bakanlığı ile ilgili resmî kaynaklardan teyit etmenizi öneririz.",
        "This content is for general information only and does not replace legal or nutritional advice. Scope, dates and requirements may be updated; we recommend confirming the texts in force that bind your business from the Ministry of Agriculture and Forestry and relevant official sources."
      ) ?></p>
    </div>
  </div>
</section>

<?php require VIEW_DIR . '/site/_post-tail.php'; ?>
