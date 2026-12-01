<?php /* Blog yazısı — scope: $post, $postSlug, $lang, $t, $L, $nav, $demoUrl, $isEn, $base */
$title    = $isEn ? $post['en'][0] : $post['tr'][0];
$dateStr  = $isEn ? date('M j, Y', strtotime($post['date'])) : date('d.m.Y', strtotime($post['date']));
$pricingUrl   = $nav['pricing'];
$featuresUrl  = $nav['features'];
$nutritionUrl = $isEn ? '/en/features/calorie-allergen' : '/ozellikler/kalori-alerjen';
$qrUrl        = $isEn ? '/en/features/qr-menu' : '/ozellikler/qr-menu';
$kaloriPost   = $isEn ? '/en/blog/calorie-allergen-requirement' : '/blog/kalori-alerjen-zorunlulugu';
$secimPost    = $isEn ? '/en/blog/how-to-choose-qr-menu' : '/blog/en-iyi-qr-menu-nasil-secilir';
?>
<section class="sec" style="padding-top:44px;padding-bottom:0">
  <div class="wrap" style="max-width:760px">
    <a href="<?= $nav['blog'] ?>" style="font-size:13px;color:#c2410c;font-weight:600;text-decoration:none">&larr; <?= $L('Tüm yazılar', 'All articles') ?></a>
    <div style="margin-top:16px"><span class="kicker-line"><?= $L('Yönetmelik', 'Regulation') ?></span></div>
    <h1 class="h1" style="margin-top:12px;font-size:clamp(28px,4.2vw,40px)"><?= e($title) ?></h1>
    <div style="margin-top:14px;font-size:13.5px;color:#a8a29e"><?= $L('Yayın', 'Published') ?>: <?= $dateStr ?> &middot; <?= $L('menüiste ekibi', 'menüiste team') ?> &middot; <?= $L('7 dk okuma', '7 min read') ?></div>
  </div>
</section>

<section class="sec" style="padding-top:26px">
  <div class="wrap prose">
    <p><?= $L(
      "Son aylarda restoran ve kafe sahiplerinin en çok sorduğu sorulardan biri şu: <strong>“QR menü artık zorunlu mu?”</strong> Sosyal medyada ve esnaf gruplarında dolaşan kesin ifadelerin aksine, konu göründüğünden biraz daha nüanslı. Bu rehberde, güncel düzenlemeler ışığında sorunun net cevabını, işletmelere düşen sorumlulukları ve 2026 için atmanız gereken pratik adımları özetliyoruz.",
      "One of the most common questions from restaurant and café owners lately is: <strong>“Is a QR menu mandatory now?”</strong> Contrary to the absolute claims circulating on social media and business groups, the reality is a bit more nuanced. In this guide we summarize the clear answer in light of current regulations, the responsibilities that fall on businesses, and the practical steps you should take for 2026."
    ) ?></p>

    <h2><?= $L('Kısa cevap: “QR” değil, “fiyat şeffaflığı” zorunlu', 'The short answer: not “QR” itself, but price transparency') ?></h2>
    <p><?= $L(
      "Türkiye'de tek başına “menünüz mutlaka QR kod olacak” diyen bir madde yoktur. Zorunlu olan şey, tüketiciye <strong>fiyatların açık, okunaklı ve yanıltmayacak biçimde</strong> sunulmasıdır. Yani kağıt menüyle de uyum sağlanabilir. Ancak son dönemdeki düzenlemeler, dijital ve QR tabanlı menüleri hem meşru bir gösterim yöntemi olarak tanımlıyor hem de pratikte çok daha kolay uyum sağlanan bir yol hâline getiriyor.",
      "In Türkiye there is no single clause saying “your menu must be a QR code.” What is mandatory is presenting prices to the consumer in a <strong>clear, legible and non-misleading</strong> way. In other words, you can comply with a paper menu too. However, recent regulations both recognize digital and QR-based menus as a legitimate display method and, in practice, make them a far easier path to compliance."
    ) ?></p>
    <p><?= $L(
      "Bu nedenle doğru soru “QR zorunlu mu?” değil, <strong>“Menümü hangi bilgilerle ve nasıl göstermeliyim ki hem yönetmeliğe uyayım hem işletmemi kolaylaştırayım?”</strong> olmalı.",
      "So the right question is not “Is QR mandatory?” but rather: <strong>“With which information and in what form should I display my menu so that I both meet the regulation and make my operation easier?”</strong>"
    ) ?></p>

    <h2><?= $L('Fiyat Etiketi Yönetmeliği ve dijital menü', 'The Price Tag Regulation and the digital menu') ?></h2>
    <p><?= $L(
      "Ticaret Bakanlığı'nın yürüttüğü Fiyat Etiketi Yönetmeliği kapsamında, mal ve hizmet sunan işletmelerin fiyatları tüketicinin kolayca görebileceği şekilde göstermesi gerekir. 11 Ekim 2025'te gündeme gelen güncellemelerle birlikte, hizmet sektöründe QR kod aracılığıyla erişilen fiyat listelerinin de geçerli bir gösterim yöntemi olarak değerlendirildiği yönünde yaygın bir uygulama pratiği oluştu. Restoran ve kafeler için bu, masadaki bir karekodun menü ve fiyat gösterimi için kabul edilebilir olması anlamına geliyor.",
      "Under the Price Tag Regulation administered by the Ministry of Trade, businesses offering goods and services must display prices where the consumer can easily see them. With the updates that came onto the agenda around 11 October 2025, a widespread practice emerged in which price lists accessed via QR codes are treated as a valid display method in the service sector. For restaurants and cafés this means a QR code on the table can be acceptable for menu and price display."
    ) ?></p>
    <p><?= $L(
      "Burada kritik nokta şudur: QR kodu koymak tek başına yeterli değildir. Karekodun açtığı sayfada fiyatların <strong>güncel, eksiksiz ve net</strong> olması; müşterinin ek bir uygulama indirmeden, üye olmadan menüye ulaşabilmesi beklenir. menüiste'nin <a href=\"{$qrUrl}\">QR menü</a> altyapısı da tam olarak bu mantıkla çalışır: müşteri okutur, menü telefonunun tarayıcısında anında açılır.",
      "The critical point here is that placing a QR code alone is not enough. The page the QR opens must show prices that are <strong>current, complete and clear</strong>; the guest should reach the menu without downloading an app or signing up. menüiste's <a href=\"{$qrUrl}\">QR menu</a> infrastructure works exactly on this logic: the guest scans and the menu opens instantly in their phone's browser."
    ) ?></p>

    <h2><?= $L('1 Ocak 2026: uygulamanın yaygınlaşması', '1 January 2026: wider adoption') ?></h2>
    <p><?= $L(
      "2026 yılına girerken denetimlerin ve tüketici beklentisinin arttığını görüyoruz. Pek çok işletme, kağıt menüyü tamamen bırakmasa bile, güncellemesi kolay ve her masada tutarlı olan dijital menüye geçmeyi tercih ediyor. Bunun iki temel nedeni var: fiyat güncellemelerinin anlık yapılabilmesi ve yanlış/eski fiyat kaynaklı tüketici şikâyetlerinin önüne geçilmesi.",
      "As we enter 2026, both inspections and consumer expectations are rising. Many businesses, even if they don't drop paper menus entirely, prefer to move to a digital menu that is easy to update and consistent across every table. There are two main reasons: prices can be updated instantly, and consumer complaints stemming from wrong or outdated prices are prevented."
    ) ?></p>
    <p><?= $L(
      "Ayrıca 2026, sadece fiyat şeffaflığının değil; <strong>kalori, besin değeri ve alerjen bilgisi</strong> gibi konuların da gündeme geldiği bir yıl. Bu ayrı ama bağlantılı düzenlemeyi ayrıntısıyla ele aldığımız yazımıza göz atın: <a href=\"{$kaloriPost}\">Menülerde Kalori ve Alerjen Zorunluluğu</a>.",
      "2026 is also a year in which not only price transparency but topics such as <strong>calorie, nutrition and allergen information</strong> come onto the agenda. Take a look at our dedicated article on this separate but connected regulation: <a href=\"{$kaloriPost}\">Calorie &amp; Allergen Requirements on Menus</a>."
    ) ?></p>

    <h2><?= $L('Menüde bulunması beklenen bilgiler', 'Information expected on the menu') ?></h2>
    <p><?= $L('Kağıt ya da dijital fark etmeksizin, güncel düzenlemelere göre menünüzde şunların net biçimde yer alması beklenir:', 'Whether paper or digital, current regulations expect the following to appear clearly on your menu:') ?></p>
    <ul>
      <li><?= $L('Her ürünün adı ve güncel satış fiyatı (KDV dâhil).', 'The name and current sale price of each item (VAT included).') ?></li>
      <li><?= $L('Fiyatların okunaklı, yanıltmayan ve tüm masalar için tutarlı olması.', 'Prices that are legible, non-misleading and consistent across all tables.') ?></li>
      <li><?= $L('Servis ücreti/kuver gibi ek bedeller varsa açıkça belirtilmesi.', 'Any extra charges such as service fees / cover must be stated openly.') ?></li>
      <li><?= $L('Uygulanan indirim veya kampanya varsa eski ve yeni fiyatın birlikte gösterilmesi.', 'If a discount or promotion applies, showing the old and new price together.') ?></li>
      <li><?= $L('2026 ile birlikte kademeli gelen kalori ve alerjen bilgileri (kapsamdaki işletmeler için).', 'Calorie and allergen information phased in from 2026 (for businesses in scope).') ?></li>
    </ul>

    <h2><?= $L('QR menü ile uyum neden kolaylaşır?', 'Why does a QR menu make compliance easier?') ?></h2>
    <p><?= $L(
      "Fiyat bir gecede değiştiğinde, onlarca kağıt menüyü yeniden bastırmak hem maliyetli hem yavaştır; bu sırada masada eski fiyatlı menü kalması şikâyet riskidir. Dijital menüde ise fiyatı panelden değiştirdiğiniz an tüm masalarda günceldir. Aynı şekilde kalori/alerjen gibi ek alanları da tek merkezden yönetirsiniz.",
      "When a price changes overnight, reprinting dozens of paper menus is both costly and slow; meanwhile an old-priced menu left on the table is a complaint risk. On a digital menu, the moment you change a price in the panel it is current on every table. In the same way, you manage extra fields such as calorie/allergen from a single center."
    ) ?></p>
    <p><?= $L(
      "menüiste bu ihtiyaçları tek panelde topluyor: fiyat ve stok güncellemesi, çok dilli menü, ve <a href=\"{$nutritionUrl}\">yönetmeliğe uygun kalori &amp; alerjen</a> alanları. Böylece hem şeffaflık hem de yaklaşan düzenlemelere hazır bir menü elde edersiniz.",
      "menüiste gathers these needs in one panel: price and stock updates, multilingual menus, and <a href=\"{$nutritionUrl}\">regulation-ready calorie &amp; allergen</a> fields. This gives you a menu that is both transparent and ready for the upcoming rules."
    ) ?></p>

    <h2><?= $L('Dijital menüye geçiş: 5 adım', 'Moving to a digital menu: 5 steps') ?></h2>
    <ul>
      <li><?= $L('1. Menünüzü dijitalleştirin — ürün, kategori ve güncel fiyatları girin (fotoğraftan yapay zekâ ile hızlıca aktarabilirsiniz).', '1. Digitize your menu — enter items, categories and current prices (you can import quickly from a photo with AI).') ?></li>
      <li><?= $L('2. Fiyatların KDV dâhil ve net olduğundan emin olun; ek ücret varsa belirtin.', '2. Make sure prices are VAT-included and clear; state any extra fees.') ?></li>
      <li><?= $L('3. Kapsamdaysanız kalori ve alerjen alanlarını doldurun.', '3. If you are in scope, fill the calorie and allergen fields.') ?></li>
      <li><?= $L('4. Her masaya okunaklı bir QR kart yerleştirin; kağıt menüyü isterseniz yedek tutun.', '4. Place a legible QR card on each table; keep a paper menu as backup if you wish.') ?></li>
      <li><?= $L('5. Fiyat değişikliklerini panelden anlık uygulayın — tüm masalar otomatik güncellenir.', '5. Apply price changes instantly from the panel — all tables update automatically.') ?></li>
    </ul>

    <h2><?= $L('Hangi sistemi seçmeli?', 'Which system should you choose?') ?></h2>
    <p><?= $L(
      "Sadece “menüyü göstermek” yeterli değil; komisyonsuz olması, çok dil desteği, yönetmelik uyumu ve kolay güncelleme gibi kriterler uzun vadede fark yaratır. Bir QR menü sistemini değerlendirirken nelere bakmanız gerektiğini <a href=\"{$secimPost}\">8 kriterle anlattığımız rehberde</a> bulabilirsiniz.",
      "Simply “showing the menu” is not enough; criteria such as being commission-free, multi-language support, regulatory compliance and easy updates make a difference in the long run. You can find what to look for when evaluating a QR menu system in our <a href=\"{$secimPost}\">guide covering 8 criteria</a>."
    ) ?></p>

    <div style="margin-top:26px;background:rgba(120,113,108,.08);border-radius:14px;padding:18px 20px">
      <p style="margin:0;font-size:14px"><strong><?= $L('Not:', 'Note:') ?></strong> <?= $L(
        "Bu içerik genel bilgilendirme amaçlıdır ve hukuki tavsiye niteliği taşımaz. Yönetmelikler zaman içinde güncellenebilir; işletmenizi bağlayan yürürlükteki metinleri Ticaret Bakanlığı ve ilgili resmî kaynaklardan teyit etmenizi öneririz.",
        "This content is for general information only and does not constitute legal advice. Regulations may be updated over time; we recommend confirming the texts in force that bind your business from the Ministry of Trade and relevant official sources."
      ) ?></p>
    </div>
  </div>
</section>

<?php require VIEW_DIR . '/site/_post-tail.php'; ?>
