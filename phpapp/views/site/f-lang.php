<?php /* 5 dilde menü — $L, $isEn, $nav vs. scope'ta */
$lnkQr = $isEn ? '/en/features/qr-menu' : '/ozellikler/qr-menu';
$lnkOrder = $isEn ? '/en/features/table-ordering' : '/ozellikler/masadan-siparis';
$lnkNutrition = $isEn ? '/en/features/calorie-allergen' : '/ozellikler/kalori-alerjen';
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:720px">
      <span class="kicker-line"><?= $L('Çok dilli menü','Multilingual menu') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Menünüz <span class="d">5 dilde</span>','Your menu in <span class="d">5 languages</span>') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Türkçe, İngilizce, Almanca, Rusça ve Arapça. Turist QR okuttuğunda menü telefonunun dilinde açılır; Arapça için sağdan sola yerleşim desteklenir. Çevirileri panelden yönetin.',
        'Turkish, English, German, Russian and Arabic. Guests get the menu in their phone\'s language on scan, with right-to-left layout for Arabic. Manage translations from the panel.'
      ) ?></p>
    </div>
  </div>
</section>

<section class="sec" style="padding-top:8px">
  <div class="wrap prose">
    <?php if ($isEn): ?>
      <h2>Speak your guests' language — literally</h2>
      <p>In a tourism-heavy country, the menu is often the first conversation a visitor has with your restaurant. When it's only in Turkish, guests hesitate, ask more questions and order less. A multilingual QR menu removes that friction: everyone reads comfortably, decides faster and orders with confidence.</p>

      <h2>Five languages, ready out of the box</h2>
      <p>menüiste menus support Turkish (TR), English (EN), German (DE), Russian (RU) and Arabic (AR) — the languages that cover the vast majority of visitors to Türkiye. You maintain one menu; guests choose from five faces of it.</p>

      <h2>Opens automatically in the right language</h2>
      <p>When a guest scans the QR code, the menu detects their phone's browser language and opens in it automatically — no menu-diving to find a flag. A German visitor sees German, a Russian visitor sees Russian. Guests can still switch language manually at any time with a single tap.</p>

      <h2>Full Arabic and right-to-left support</h2>
      <p>Arabic isn't just translated text — it's laid out right-to-left (RTL) so the menu reads naturally for Arabic-speaking guests. Alignment, layout and typography adapt, giving a first-class experience rather than a mirrored afterthought.</p>

      <h2>Manage translations from one panel</h2>
      <ul>
        <li><strong>One source of truth.</strong> Edit a dish once; manage its wording across languages in the same place.</li>
        <li><strong>Your voice, not a robot's.</strong> Adjust any translation by hand so specialities and local names read exactly as you want.</li>
        <li><strong>Instant updates.</strong> A change in any language goes live immediately behind the QR code.</li>
      </ul>

      <h2>Why it matters for tourism</h2>
      <p>Guests spend more when they understand what they're ordering. A clear menu in their own language reduces hesitation, cuts down on back-and-forth with staff, and lifts both average check and satisfaction. For hotels, resort-town restaurants and cafés on the tourist trail, multilingual menus aren't a nice-to-have — they're the difference between a confident order and a skipped course.</p>
    <?php else: ?>
      <h2>Müşterinizin diliyle konuşun — gerçek anlamda</h2>
      <p>Turizmin yoğun olduğu bir ülkede menü, çoğu zaman bir ziyaretçinin restoranınızla kurduğu ilk temastır. Yalnızca Türkçe olduğunda müşteriler tereddüt eder, daha çok soru sorar ve daha az sipariş verir. Çok dilli bir QR menü bu sürtünmeyi kaldırır: herkes rahatça okur, daha hızlı karar verir ve güvenle sipariş eder.</p>

      <h2>Beş dil, kutudan çıktığı gibi hazır</h2>
      <p>menüiste menüleri Türkçe (TR), İngilizce (EN), Almanca (DE), Rusça (RU) ve Arapça (AR) dillerini destekler — Türkiye'ye gelen ziyaretçilerin büyük çoğunluğunu kapsayan diller. Tek bir menü tutarsınız; müşteriler onun beş yüzünden birini seçer.</p>

      <h2>Doğru dilde otomatik açılır</h2>
      <p>Müşteri QR kodu okuttuğunda menü, telefonunun tarayıcı dilini algılar ve otomatik olarak o dilde açılır — bayrak aramak için menüyü kurcalamaya gerek yok. Alman ziyaretçi Almanca, Rus ziyaretçi Rusça görür. Müşteri istediği an tek dokunuşla dili elle değiştirebilir.</p>

      <h2>Tam Arapça ve sağdan sola desteği</h2>
      <p>Arapça yalnızca çevrilmiş metin değildir — sağdan sola (RTL) yerleşimle sunulur; böylece menü Arapça konuşan müşteriler için doğal okunur. Hizalama, düzen ve tipografi uyum sağlar; aynalanmış bir eklenti değil, birinci sınıf bir deneyim sunar.</p>

      <h2>Çevirileri tek panelden yönetin</h2>
      <ul>
        <li><strong>Tek doğru kaynak.</strong> Bir ürünü bir kez düzenleyin; dillerdeki ifadesini aynı yerden yönetin.</li>
        <li><strong>Robotun değil, sizin diliniz.</strong> Her çeviriyi elle ayarlayın; spesyaliteler ve yerel adlar tam istediğiniz gibi okunsun.</li>
        <li><strong>Anında güncelleme.</strong> Herhangi bir dildeki değişiklik QR kodun arkasında hemen yayına girer.</li>
      </ul>

      <h2>Turizm için neden önemli?</h2>
      <p>Müşteriler ne sipariş ettiğini anladığında daha çok harcar. Kendi dilinde net bir menü tereddüdü azaltır, personelle gidip gelmeyi kısar ve hem sepet ortalamasını hem memnuniyeti yükseltir. Oteller, tatil beldelerindeki restoranlar ve turist güzergâhındaki kafeler için çok dilli menü lüks değil — güvenli bir sipariş ile atlanan bir tabak arasındaki farktır.</p>
    <?php endif; ?>
  </div>
</section>

<section class="sec" style="padding-top:10px">
  <div class="wrap">
    <h2 style="font-size:22px;font-weight:800;letter-spacing:-.02em;margin-bottom:16px"><?= $L('İlgili özellikler','Related features') ?></h2>
    <div class="grid-feat">
      <a class="fcard" href="<?= $lnkQr ?>">
        <span class="ic"><i data-lucide="qr-code" style="width:21px;height:21px"></i></span>
        <h3><?= $L('QR menü','QR menu') ?></h3>
        <p><?= $L('Tek karekod, beş dilde menü sunar.','One QR code serves the menu in five languages.') ?></p>
      </a>
      <a class="fcard" href="<?= $lnkOrder ?>">
        <span class="ic"><i data-lucide="bell-ring" style="width:21px;height:21px"></i></span>
        <h3><?= $L('Masadan sipariş','Table ordering') ?></h3>
        <p><?= $L('Turist kendi dilinde inceler, güvenle sipariş verir.','Guests browse in their language and order confidently.') ?></p>
      </a>
      <a class="fcard" href="<?= $lnkNutrition ?>">
        <span class="ic"><i data-lucide="leaf" style="width:21px;height:21px"></i></span>
        <h3><?= $L('Kalori & alerjen','Calorie & allergen') ?></h3>
        <p><?= $L('Alerjen bilgisi her dilde açıkça görünür.','Allergen info stays clear in every language.') ?></p>
      </a>
    </div>
  </div>
</section>
