<?php /* Özellikler hub — $lang, $t, $L, $nav, $demoUrl, $isEn, $base scope'ta */
$p = fn(string $tr, string $en): string => $isEn ? "/en/features/$en" : "/ozellikler/$tr";
$main = [
  ['qr-code',   $p('qr-menu','qr-menu')],
  ['bell-ring', $p('masadan-siparis','table-ordering')],
  ['sparkles',  $p('yapay-zeka-menu','ai-menu')],
  ['languages', $p('coklu-dil','multilingual')],
  ['leaf',      $p('kalori-alerjen','calorie-allergen')],
  ['printer',   $p('masa-kartlari','table-cards')],
];
?>
<section class="sec" style="padding-top:52px">
  <div class="wrap">
    <div style="max-width:720px">
      <span class="kicker-line"><?= $L('Özellikler','Features') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Menünün ötesinde, <span class="d">eksiksiz bir sistem</span>','A complete system, <span class="d">beyond a menu</span>') ?></h1>
      <p class="lead" style="margin-top:16px">
        <?php if ($isEn): ?>
          menüiste is more than a QR menu. From the moment a guest scans the code at the table to the order landing on your live board, from AI menu setup to regulation-ready calorie and allergen info, every step of the dining experience runs on a single, connected system. No app to install, no hardware to buy, no commission per order.
        <?php else: ?>
          menüiste yalnızca bir QR menü değil. Müşterinin masadaki karekodu okuttuğu andan siparişin canlı panonuza düştüğü ana, yapay zekâ ile menü kurulumundan yönetmeliğe uygun kalori ve alerjen bilgisine kadar yemek deneyiminin her adımı tek ve bağlantılı bir sistemde çalışır. Uygulama indirmeye, cihaz almaya, sipariş başına komisyon ödemeye gerek yok.
        <?php endif; ?>
      </p>
      <div style="margin-top:22px;display:flex;flex-wrap:wrap;gap:8px 18px">
        <?php foreach ([$L('Kurulum gerekmez','No setup needed'), $L('Komisyon yok','No commission'), $L('Aynı gün yayında','Live the same day'), $L('Her telefonda çalışır','Works on any phone')] as $tp): ?>
          <span class="trust-item"><span class="check"><i data-lucide="check"></i></span> <?= e($tp) ?></span>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php
$sections = [
  [
    'ic' => 'qr-code', 'href' => $main[0][1],
    'kick' => $L('QR menü','QR menu'),
    'h2' => $L('Karekod ile dijital menü','A digital menu via QR code'),
    'tr' => '<p>Her masaya yerleştirdiğiniz karekod, müşteriyi saniyeler içinde menünüze taşır. Telefonun kamerası kodu okutur, uygulama indirmeye gerek kalmaz; menü tarayıcıda, ürün fotoğrafları ve güncel fiyatlarla açılır.</p>
      <p>Fiyat değişikliğini, tükenen ürünü ya da yeni bir kampanyayı panelden düzenlediğiniz an menü güncellenir. Baskı, yeniden basım ve yıpranan menü kartı derdi ortadan kalkar; menünüz her zaman güncel, temiz ve şık görünür.</p>',
    'en' => '<p>A QR code placed on each table brings guests to your menu in seconds. The phone camera scans the code with no app to install, and the menu opens in the browser with item photos and up-to-date prices.</p>
      <p>The moment you edit a price, mark an item as sold out or launch a promotion from the panel, the menu updates. No printing, no reprints, no worn-out menu cards — your menu always looks current, clean and elegant.</p>',
  ],
  [
    'ic' => 'bell-ring', 'href' => $main[1][1],
    'kick' => $L('Masadan sipariş','Table ordering'),
    'h2' => $L('Sipariş masa bilgisiyle canlı panoya düşer','Orders reach the live board with the table'),
    'tr' => '<p>Müşteri menüden seçtiğini sepete ekler ve siparişi doğrudan gönderir. Sipariş, masa numarasıyla birlikte canlı sipariş panonuza sesli bildirimle anında düşer. Yeni → Hazırlanıyor → Servis edildi akışıyla her masanın durumunu tek ekrandan görürsünüz.</p>
      <p>Garson çağırma ve hesap isteme aynı ekrandan yapılır; mutfak ve bar siparişleri ayrı istasyonlara yönlenir. Adisyon açık kalır, masa boyunca eklenen ürünler tek hesapta toplanır, gün sonunda ciro ve sipariş geçmişi elinizin altındadır.</p>',
    'en' => '<p>Guests add their picks to the cart and send the order directly. It lands on your live order board with the table number and a sound alert. With a New → Preparing → Served flow, you track every table from a single screen.</p>
      <p>Calling a waiter or asking for the bill happens on the same screen; kitchen and bar orders route to separate stations. The tab stays open, items added throughout the meal roll into one bill, and end-of-day revenue and order history are right at hand.</p>',
  ],
  [
    'ic' => 'sparkles', 'href' => $main[2][1],
    'kick' => $L('Yapay zekâ','Artificial intelligence'),
    'h2' => $L('Menünüzü fotoğraftan dakikalar içinde kurun','Build your menu from a photo in minutes'),
    'tr' => '<p>Elinizdeki kağıt menünün fotoğrafını yükleyin; yapay zekâ kategorileri, ürün adlarını ve fiyatları okuyup menünüze aktarsın. Sıfırdan tek tek yazma zahmeti olmadan, dakikalar içinde yayına hazır bir menü elde edersiniz.</p>
      <p>Yapay zekâ ayrıca her ürün için kalori, protein, karbonhidrat, yağ ve olası alerjenleri önerir. Önerileri onaylar ya da düzeltirsiniz; son söz her zaman sizde. Böylece yönetmeliğe uygun besin bilgisini saatler değil, dakikalar içinde tamamlarsınız.</p>',
    'en' => '<p>Upload a photo of your paper menu and let AI read categories, item names and prices, then import them into your menu. You get a launch-ready menu in minutes, without typing everything from scratch.</p>
      <p>AI also suggests calories, protein, carbs, fat and likely allergens for each item. You approve or correct the suggestions — the final call is always yours. That turns regulation-ready nutrition info from hours of work into minutes.</p>',
  ],
  [
    'ic' => 'languages', 'href' => $main[3][1],
    'kick' => $L('Çok dilli menü','Multilingual menu'),
    'h2' => $L('Turist menüyü kendi dilinde görür','Guests see the menu in their own language'),
    'tr' => '<p>Menünüz Türkçe, İngilizce, Almanca, Rusça ve Arapça olarak hazır. Turist QR kodu okuttuğunda menü, telefonunun diline göre otomatik açılır; Arapça için sağdan sola yerleşim desteklenir.</p>
      <p>Çevirileri panelden yönetir, dilediğiniz metni elle düzenlersiniz. Turizm yoğun bölgelerdeki işletmeler için dil bariyerini kaldırmak, sepet ortalamasını ve müşteri memnuniyetini doğrudan yükseltir.</p>',
    'en' => '<p>Your menu ships in Turkish, English, German, Russian and Arabic. When a guest scans the QR, the menu opens automatically in their phone\'s language, with right-to-left layout supported for Arabic.</p>
      <p>You manage translations from the panel and edit any text by hand. For businesses in tourism-heavy areas, removing the language barrier directly lifts average check and guest satisfaction.</p>',
  ],
  [
    'ic' => 'leaf', 'href' => $main[4][1],
    'kick' => $L('Kalori & alerjen','Calorie & allergen'),
    'h2' => $L('Yönetmeliğe uygun besin ve alerjen bilgisi','Regulation-ready nutrition and allergen info'),
    'tr' => '<p>1 Temmuz 2026\'da yürürlüğe giren düzenlemeyle menülerde kalori, besin değeri ve alerjen bilgisi gösterimi gündemde. menüiste her ürüne kalori, protein, karbonhidrat, yağ, içindekiler ve 10 temel alerjen bilgisini eklemenizi sağlar; bilgiler QR menü üzerinden gösterilir.</p>
      <p>Yapay zekâ desteğiyle bu alanları hızla doldurur, tek tek yazma yükünden kurtulursunuz. Düzenleme yaptığınızda menü anında güncellenir; uyum sürecinizi baskı maliyeti olmadan yönetirsiniz.</p>',
    'en' => '<p>With the rules taking effect on 1 July 2026, showing calorie, nutrition and allergen info on menus is on the agenda. menüiste lets you add calories, protein, carbs, fat, ingredients and 10 core allergens to each item, displayed through the QR menu.</p>
      <p>With AI assistance you fill these fields quickly and skip the manual typing. Any edit updates the menu instantly, so you manage compliance without printing costs.</p>',
  ],
  [
    'ic' => 'printer', 'href' => $main[5][1],
    'kick' => $L('Masa kartları','Table cards'),
    'h2' => $L('Baskıya hazır, her masaya özel QR kartları','Print-ready QR cards for every table'),
    'tr' => '<p>Dört farklı şablon (Butik, Lokanta, Kemer, Editoryal), tam özelleştirilebilir renk, yazı tipi ve metinlerle her masaya özel QR kartı tasarlarsınız. Tek tıkla baskıya hazır PDF alır, yazdırıp masalara koyarsınız.</p>
      <p>Her kart, ilgili masanın koduyla eşleşir; böylece sipariş doğru masaya bağlanır. Google yorum kalkanı entegrasyonuyla memnun müşterileri değerlendirmeye yönlendirir, olumsuz geri bildirimi önce size ulaştırırsınız.</p>',
    'en' => '<p>With four templates (Boutique, Bistro, Arch, Editorial) and fully customizable colors, fonts and text, you design a QR card tailored to each table. Get a print-ready PDF in one click, print it and place it on the tables.</p>
      <p>Each card is matched to its table\'s code, so every order links to the right table. With the Google review shield integration, you guide happy guests to leave a review while surfacing negative feedback to you first.</p>',
  ],
];
foreach ($sections as $i => $s): $alt = $i % 2 === 1; ?>
<section class="sec" style="padding-top:10px;padding-bottom:10px<?= $alt ? ';background:#fff' : '' ?>">
  <div class="wrap">
    <div style="display:grid;grid-template-columns:52px 1fr;gap:18px;align-items:start;max-width:820px">
      <span class="ic" style="width:52px;height:52px;border-radius:14px;background:rgba(194,65,12,.1);color:#c2410c;display:grid;place-items:center"><i data-lucide="<?= $s['ic'] ?>" style="width:24px;height:24px"></i></span>
      <div class="prose" style="max-width:none">
        <span class="kicker-line"><?= e($s['kick']) ?></span>
        <h2 style="margin-top:8px"><?= e($s['h2']) ?></h2>
        <?= $isEn ? $s['en'] : $s['tr'] ?>
        <p style="margin-top:6px"><a href="<?= $s['href'] ?>" style="font-weight:700"><?= $L('Detaya git','Learn more') ?> <i data-lucide="arrow-right" style="width:14px;height:14px;display:inline-block;vertical-align:-2px"></i></a></p>
      </div>
    </div>
  </div>
</section>
<?php endforeach; ?>

<section class="sec">
  <div class="wrap">
    <div style="text-align:center;max-width:640px;margin:0 auto 30px">
      <span class="kicker-line two"><?= $L('Dahası da var','And there\'s more') ?></span>
      <h2 style="font-size:clamp(24px,3.4vw,32px);font-weight:800;letter-spacing:-.02em;margin-top:12px"><?= $L('Servisi kolaylaştıran onlarca ayrıntı','Dozens of details that ease service') ?></h2>
      <p class="lead" style="margin:14px auto 0"><?= $L('Her paket, günlük işleyişinizi hızlandıran küçük ama önemli araçlarla gelir.','Every plan comes with small but meaningful tools that speed up your day-to-day.') ?></p>
    </div>
    <div class="grid-feat">
      <?php
      $extra = [
        ['hand-platter', $L('Garson & hesap çağırma','Waiter & bill calls'), $L('Müşteri masadan garson çağırır ya da hesap ister; bildirim panoya düşer.','Guests call a waiter or ask for the bill from the table; the alert hits the board.')],
        ['chef-hat', $L('Mutfak / bar ayrımı','Kitchen / bar routing'), $L('Yiyecek ve içecek siparişleri ilgili istasyona ayrı ayrı yönlenir.','Food and drink orders route separately to the right station.')],
        ['receipt', $L('Adisyon & masa hesabı','Open tabs & table bill'), $L('Masa boyunca eklenen ürünler tek adisyonda toplanır.','Items added through the meal roll into a single tab.')],
        ['shield-check', $L('Google yorum kalkanı','Google review shield'), $L('Memnun müşteriyi değerlendirmeye yönlendirir, olumsuzu önce size iletir.','Send happy guests to reviews; surface negatives to you first.')],
        ['trending-up', $L('Üst satış önerileri','Upsell suggestions'), $L('Sepete uygun ek ürün ve menü önerileriyle sepet ortalamasını artırın.','Lift average check with smart add-on and combo suggestions.')],
        ['history', $L('Sipariş geçmişi & ciro','Order history & revenue'), $L('Geçmiş siparişleri ve günlük ciroyu tek ekrandan izleyin.','Track past orders and daily revenue from one screen.')],
        ['bar-chart-3', $L('Analitik & raporlar','Analytics & reports'), $L('En çok satan ürünler ve yoğun saatlerle menünüzü optimize edin.','Optimize your menu with best-sellers and peak-hour insights.')],
        ['palette', $L('Tema & karşılama','Theme & welcome'), $L('Marka renkleri, karşılama ekranı ve kampanya bandıyla menüyü kişiselleştirin.','Personalize with brand colors, a welcome screen and a promo banner.')],
        ['smartphone', $L('Uygulama gerekmez','No app required'), $L('Her şey tarayıcıda çalışır; müşteri hiçbir şey indirmez.','Everything runs in the browser; guests install nothing.')],
      ];
      foreach ($extra as $x): ?>
        <div class="fcard" style="cursor:default">
          <span class="ic"><i data-lucide="<?= $x[0] ?>" style="width:21px;height:21px"></i></span>
          <h3><?= e($x[1]) ?></h3>
          <p><?= e($x[2]) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:30px">
      <a class="lift btn-primary" href="<?= $nav['pricing'] ?>" style="height:48px;padding:0 24px;border-radius:14px;display:inline-flex;align-items:center;gap:8px;font-weight:600;text-decoration:none"><?= $L('Paketleri ve fiyatları gör','See plans & pricing') ?> <i data-lucide="arrow-right" style="width:16px;height:16px"></i></a>
    </div>
  </div>
</section>
