<?php /* Hakkımızda — $lang, $t, $L, $nav, $demoUrl, $isEn scope'ta */ ?>
<section class="sec" style="padding-bottom:24px">
  <div class="wrap" style="max-width:760px">
    <span class="kicker-line two"><?= $L('Hakkımızda', 'About') ?></span>
    <h1 class="h1" style="margin-top:14px"><?= $L('Dijital menü geçişini <span class="d">basit, hızlı ve şık</span> kılıyoruz', 'We make going digital <span class="d">simple, fast and elegant</span>') ?></h1>
    <p class="lead" style="margin-top:16px"><?= $L('menüiste; restoran, kafe ve barlar için QR menü ve sipariş yönetim platformudur. Amacımız, işletmelerin kağıt menüden dijitale geçişini teknik bilgi gerektirmeden, tek bir günde ve kendi markalarıyla tamamlamasını sağlamak.', 'menüiste is a QR menu and order management platform for restaurants, cafés and bars. Our goal is to let businesses move from paper to digital in a single day, under their own brand, with no technical know-how required.') ?></p>
  </div>
</section>

<!-- MİSYON & YÖNETMELİK -->
<section class="sec" style="padding-top:8px">
  <div class="wrap prose">
    <h2><?= $L('Misyonumuz', 'Our mission') ?></h2>
    <?php if ($isEn): ?>
      <p>Menus went digital, but most tools made the switch complicated: separate apps, hardware to buy, commissions on every order. We built menüiste to remove all of that. A business should be able to open the panel, build its menu — or let AI build it from a photo — print the table cards and start taking orders the same day. Simple to set up, fast to launch, and elegant enough to feel like part of the brand rather than a bolt-on.</p>
    <?php else: ?>
      <p>Menüler dijitalleşti, ama çoğu araç geçişi karmaşık hale getirdi: ayrı uygulamalar, satın alınacak cihazlar, her siparişte komisyon. menüiste'yi tam da bunları ortadan kaldırmak için kurduk. Bir işletme paneli açabilmeli, menüsünü oluşturabilmeli — ya da yapay zekânın fotoğraftan oluşturmasına izin verebilmeli — masa kartlarını yazdırıp aynı gün sipariş almaya başlayabilmeli. Kurulumu basit, yayına alması hızlı ve sonradan eklenmiş bir parça gibi değil, markanın bir parçası gibi hissettirecek kadar şık.</p>
    <?php endif; ?>

    <h2><?= $L('2026 yönetmeliği ve dijital menü', 'The 2026 regulation and digital menus') ?></h2>
    <?php if ($isEn): ?>
      <p>From 1 July 2026, Türkiye's food regulation asks businesses to present calorie, nutrition and allergen information to guests, and display over a QR menu is accepted. This turned the digital menu from a nice-to-have into a practical necessity. menüiste is built for it: every item can carry calorie, nutrition and allergen fields, and you can fill them quickly with AI instead of typing each one by hand.</p>
    <?php else: ?>
      <p>1 Temmuz 2026'dan itibaren gıda yönetmeliği, işletmelerin kalori, besin değeri ve alerjen bilgisini misafire sunmasını ister; QR menü üzerinden gösterim geçerli sayılır. Bu da dijital menüyü "olsa iyi olur"dan pratik bir zorunluluğa dönüştürdü. menüiste bunun için tasarlandı: her ürün kalori, besin değeri ve alerjen alanları taşıyabilir; bunları tek tek yazmak yerine yapay zekâ ile hızlıca doldurabilirsiniz.</p>
    <?php endif; ?>
  </div>
</section>

<!-- NEDEN MENUISTE -->
<section class="sec" style="padding-top:8px">
  <div class="wrap">
    <div style="text-align:center;max-width:560px;margin:0 auto 26px">
      <span class="kicker-line two"><?= $L('Neden menüiste', 'Why menüiste') ?></span>
      <h2 style="font-size:clamp(24px,3.4vw,30px);font-weight:800;letter-spacing:-.02em;margin-top:12px"><?= $L('İşletmeler için tasarlandı', 'Built for hospitality businesses') ?></h2>
    </div>
    <div class="grid-feat">
      <?php foreach ([
        ['package', $L('Tek pakette her şey', 'Everything in one plan'), $L('Dijital menü, sipariş yönetimi, servis çağrıları, masa kartları ve çok dilli yayın tek sistemde.', 'Digital menu, order management, service calls, table cards and multilingual publishing in one system.')],
        ['percent', $L('Komisyon yok', 'No commission'), $L('Ciro üzerinden pay almıyoruz; sipariş doğrudan işletme ile müşteri arasında gerçekleşir.', 'We take no revenue share; orders happen directly between the business and the guest.')],
        ['store', $L('Kendi markanızla', 'Under your own brand'), $L('Menü, logonuz, renkleriniz ve karşılama mesajınızla yayınlanır; başkasının markası görünmez.', 'The menu is published with your logo, colors and welcome message — no one else\'s brand shows.')],
        ['headset', $L('Yerli ekip ve destek', 'Local team and support'), $L('Türkiye\'de geliştiren ve destekleyen bir ekip; kurulumdan kullanıma yanınızda.', 'A team that builds and supports from Türkiye; with you from setup to daily use.')],
      ] as [$ic, $h, $p]): ?>
      <div class="fcard" style="cursor:default">
        <span class="ic"><i data-lucide="<?= $ic ?>" style="width:21px;height:21px"></i></span>
        <h3><?= e($h) ?></h3>
        <p><?= e($p) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- DEĞERLER -->
<section class="sec" style="padding-top:8px">
  <div class="wrap prose">
    <h2><?= $L('Değerlerimiz', 'Our values') ?></h2>
    <ul>
      <li><?= $L('Sadelik: kurulum ve kullanım, teknik bilgi gerektirmeden herkes için anlaşılır olmalı.', 'Simplicity: setup and daily use should be clear for everyone, with no technical knowledge required.') ?></li>
      <li><?= $L('Şeffaflık: net aylık fiyat, gizli ücret ve komisyon yok.', 'Transparency: a clear monthly price, no hidden fees and no commission.') ?></li>
      <li><?= $L('İşletmenin kontrolü: veriniz, markanız ve müşteri ilişkiniz size ait.', 'Business ownership: your data, your brand and your guest relationship stay yours.') ?></li>
      <li><?= $L('Süreklilik: yönetmelik ve ihtiyaçlar değiştikçe platform da gelişir.', 'Continuity: the platform evolves as regulations and needs change.') ?></li>
    </ul>
    <p style="margin-top:20px"><?= $L('Restoranınızı, kafenizi ya da barınızı dijital menüye taşımaya hazırsanız,', 'If you are ready to bring your restaurant, café or bar to a digital menu,') ?> <a href="<?= $nav['contact'] ?>"><?= $L('bizimle iletişime geçin', 'get in touch with us') ?></a> — <?= $L('aynı gün dönüş yapalım.', 'we will get back to you the same day.') ?></p>
  </div>
</section>
