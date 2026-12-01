<?php /* Blog yazısı — scope: $post, $postSlug, $lang, $t, $L, $nav, $demoUrl, $isEn, $base */
$title    = $isEn ? $post['en'][0] : $post['tr'][0];
$dateStr  = $isEn ? date('M j, Y', strtotime($post['date'])) : date('d.m.Y', strtotime($post['date']));
$orderingUrl  = $isEn ? '/en/features/table-ordering' : '/ozellikler/masadan-siparis';
$solutionsUrl = $nav['solutions'];
$demo         = $demoUrl;
$secimPost    = $isEn ? '/en/blog/how-to-choose-qr-menu' : '/blog/en-iyi-qr-menu-nasil-secilir';
?>
<section class="sec" style="padding-top:44px;padding-bottom:0">
  <div class="wrap" style="max-width:760px">
    <a href="<?= $nav['blog'] ?>" style="font-size:13px;color:#c2410c;font-weight:600;text-decoration:none">&larr; <?= $L('Tüm yazılar', 'All articles') ?></a>
    <div style="margin-top:16px"><span class="kicker-line"><?= $L('Operasyon', 'Operations') ?></span></div>
    <h1 class="h1" style="margin-top:12px;font-size:clamp(28px,4.2vw,40px)"><?= e($title) ?></h1>
    <div style="margin-top:14px;font-size:13.5px;color:#a8a29e"><?= $L('Yayın', 'Published') ?>: <?= $dateStr ?> &middot; <?= $L('menüiste ekibi', 'menüiste team') ?> &middot; <?= $L('7 dk okuma', '7 min read') ?></div>
  </div>
</section>

<section class="sec" style="padding-top:26px">
  <div class="wrap prose">
    <p><?= $L(
      "QR menüyle tanışan pek çok işletme bir sonraki adımı merak ediyor: müşteri menüyü zaten telefonunda görüyorsa, siparişi de oradan verse ne olur? <strong>Masadan QR ile sipariş</strong>, müşterinin masadaki karekodu okutup seçtiği ürünleri doğrudan mutfağa/panele iletmesidir. Garsonun not alması gerekmez; sipariş masa numarasıyla anında düşer. Bu yazıda, masadan siparişin restoran, kafe ve barlara sağladığı 7 somut faydayı ele alıyoruz.",
      "Many businesses that adopt a QR menu wonder about the next step: if the guest already sees the menu on their phone, what if they order from there too? <strong>Table-side QR ordering</strong> means the guest scans the code on the table and sends their selected items directly to the kitchen/panel. The waiter doesn't need to take notes; the order drops in instantly with the table number. In this article we cover the 7 concrete benefits table ordering brings to restaurants, cafés and bars."
    ) ?></p>

    <h2><?= $L('Masadan siparişin 7 somut faydası', 'The 7 concrete benefits of table ordering') ?></h2>

    <h3><?= $L('1. Daha hızlı servis', '1. Faster service') ?></h3>
    <p><?= $L(
      "Klasik akışta müşteri garsonu bekler, garson siparişi alır, mutfağa iletir. Her adım zaman ve olası gecikme demek. Masadan siparişte müşteri hazır olduğu an gönderir; sipariş saniyeler içinde mutfağa ulaşır. Bekleme süresi kısalır, masa devir hızı artar — özellikle yoğun saatlerde bu doğrudan ciroya yansır.",
      "In the classic flow the guest waits for the waiter, the waiter takes the order and passes it to the kitchen. Every step means time and possible delay. With table ordering, the guest sends it the moment they are ready; the order reaches the kitchen within seconds. Wait time shrinks and table turnover rises — which, especially during peak hours, directly reflects on revenue."
    ) ?></p>

    <h3><?= $L('2. Daha yüksek sepet ortalaması', '2. Higher average check') ?></h3>
    <p><?= $L(
      "Dijital menü, fotoğraflı ürünler ve akıllı öneriler (“yanına patates?”, “tatlı ister misiniz?”) üst satışı doğal biçimde artırır. Müşteri acele ettirilmeden, iştah açıcı görsellerle menüyü rahatça inceler. Araştırmalar ve saha deneyimleri, görselli ve önerili dijital menülerde sepet ortalamasının belirgin şekilde yükseldiğini gösteriyor — üstelik personelin ekstra çaba göstermesine gerek kalmadan.",
      "A digital menu, photo-rich items and smart suggestions (“fries with that?”, “would you like dessert?”) naturally increase upselling. Without being rushed, the guest browses the menu comfortably with appetizing visuals. Studies and field experience show that average check rises noticeably on visual, suggestion-driven digital menus — and without staff needing to make extra effort."
    ) ?></p>

    <h3><?= $L('3. Sipariş hatalarında azalma', '3. Fewer order errors') ?></h3>
    <p><?= $L(
      "Sözlü sipariş, gürültü ve el yazısı notlar yanlış anlaşılmalara yol açar: eksik ürün, yanlış pişirme derecesi, unutulan not. Müşteri seçimini kendi eliyle yaptığında sipariş tam olarak istediği gibi mutfağa ulaşır. Özel istekler (acısız, soğansız vb.) de yazılı ve net iletilir. Daha az hata, daha az iade ve daha az israf demektir.",
      "Verbal orders, noise and handwritten notes lead to misunderstandings: a missing item, the wrong cooking level, a forgotten note. When the guest makes the selection themselves, the order reaches the kitchen exactly as intended. Special requests (no spice, no onion, etc.) are also communicated in writing and clearly. Fewer errors mean fewer returns and less waste."
    ) ?></p>

    <h3><?= $L('4. Personel verimliliği', '4. Staff efficiency') ?></h3>
    <p><?= $L(
      "Sipariş almak için masa masa dolaşmak yerine, garsonlar servise, sunuma ve misafir ilişkisine odaklanır. Bir garson daha fazla masaya yetişir; sipariş alma yükü sistemin üzerine geçtiği için hizmet kalitesi düşmeden operasyon büyür. Bu, personel bulmakta zorlanan işletmeler için özellikle değerli bir kaldıraçtır.",
      "Instead of walking table to table to take orders, waiters focus on service, presentation and guest relations. One waiter can cover more tables; as the order-taking load shifts onto the system, operations scale without service quality dropping. This is an especially valuable lever for businesses struggling to find staff."
    ) ?></p>

    <h3><?= $L('5. Müşteri memnuniyeti ve kontrol', '5. Guest satisfaction and control') ?></h3>
    <p><?= $L(
      "Müşteri “garson nerede?” diye beklemez; hazır olduğunda sipariş verir, dilediğinde ekler, hesabı görüntüler ve gerektiğinde tek dokunuşla garson veya hesap çağırır. Kontrolün müşteride olması, özellikle kalabalık günlerde memnuniyeti belirgin biçimde artırır. Memnun müşteri hem daha iyi puan bırakır hem tekrar gelir.",
      "The guest doesn't wait wondering “where is the waiter?”; they order when ready, add items whenever they like, view the bill and, when needed, call a waiter or the bill with a single tap. Putting control in the guest's hands noticeably increases satisfaction, especially on crowded days. A satisfied guest leaves a better rating and comes back."
    ) ?></p>

    <h3><?= $L('6. Veri ve analitik', '6. Data and analytics') ?></h3>
    <p><?= $L(
      "Her dijital sipariş bir veridir. Hangi ürün ne kadar satıyor, hangi saatler yoğun, hangi kampanya işe yarıyor? Bu bilgiler menüyü optimize etmenizi, düşük performanslı ürünleri gözden geçirmenizi ve stok/personel planlamasını sağlıklı yapmanızı sağlar. Kağıt sipariş bu görünürlüğü asla vermez; masadan sipariş ise raporlamayı otomatik hâle getirir.",
      "Every digital order is data. Which item sells how much, which hours are busy, which campaign works? This information lets you optimize the menu, review low-performing items and plan stock/staff soundly. Paper orders never give this visibility; table ordering makes reporting automatic."
    ) ?></p>

    <h3><?= $L('7. Yoğun saat yönetimi', '7. Rush-hour management') ?></h3>
    <p><?= $L(
      "En çok kazandıran saatler aynı zamanda kaosun en yüksek olduğu saatlerdir. Siparişler dijital ve sıralı geldiğinde mutfak akışı düzenli kalır, hiçbir masa unutulmaz, öncelikler net görünür. Canlı pano üzerinde “yeni → hazırlanıyor → servis” akışı ve sesli bildirim, en yoğun anda bile kontrolü elinizde tutar.",
      "The most profitable hours are also the hours with the highest chaos. When orders arrive digitally and in sequence, the kitchen flow stays orderly, no table is forgotten and priorities are clear. The “new → preparing → served” flow on the live board, plus sound alerts, keep you in control even at the busiest moment."
    ) ?></p>

    <h2><?= $L('Başlamak için ne gerekiyor?', 'What do you need to get started?') ?></h2>
    <p><?= $L(
      "Ekstra cihaz ya da pahalı kurulum gerekmez. Her masaya bir QR kart, panelinizde açık bir sipariş modülü ve güncel bir menü yeterli. menüiste'de <a href=\"{$orderingUrl}\">masadan sipariş</a> ve canlı pano hazır gelir; dilerseniz önce sadece menüyle başlayıp siparişi sonradan açabilirsiniz. Restoranlara özel kurulumu <a href=\"{$solutionsUrl}\">restoran çözümleri sayfasında</a> görebilir, doğru sistemi seçmek için <a href=\"{$secimPost}\">8 kriterlik rehberimize</a> göz atabilirsiniz.",
      "No extra hardware or expensive setup is needed. A QR card on each table, an ordering module enabled in your panel and an up-to-date menu are enough. In menüiste, <a href=\"{$orderingUrl}\">table ordering</a> and the live board come ready; if you wish, you can start with just the menu and open ordering later. See the setup tailored to restaurants on our <a href=\"{$solutionsUrl}\">restaurant solutions page</a>, and check our <a href=\"{$secimPost}\">8-criteria guide</a> to choose the right system."
    ) ?></p>
    <p><?= $L(
      "En hızlı yol denemek: <a href=\"{$demo}\">canlı demoda</a> bir masayı seçip sipariş akışını kendiniz deneyimleyin — müşterinizin gözünden nasıl göründüğünü birkaç dakikada görürsünüz.",
      "The fastest way is to try it: pick a table in the <a href=\"{$demo}\">live demo</a> and experience the ordering flow yourself — you'll see how it looks through your guest's eyes in a few minutes."
    ) ?></p>
  </div>
</section>

<?php require VIEW_DIR . '/site/_post-tail.php'; ?>
