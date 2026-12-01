<?php /* Kalori & alerjen — yönetmelik odaklı — $L, $isEn, $nav vs. scope'ta */
$lnkAi = $isEn ? '/en/features/ai-menu' : '/ozellikler/yapay-zeka-menu';
$lnkQr = $isEn ? '/en/features/qr-menu' : '/ozellikler/qr-menu';
$lnkBlog = $isEn ? '/en/blog/calorie-allergen-requirement' : '/blog/kalori-alerjen-zorunlulugu';
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:720px">
      <span class="beta-pill" style="font-size:11px"><?= $L('1 Temmuz 2026 gıda yönetmeliğine hazır','Ready for the 1 July 2026 food regulation') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('<span class="d">Kalori</span> ve <span class="d">alerjen</span> bilgisi','<span class="d">Calorie</span> and <span class="d">allergen</span> info') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Menülerde kalori, besin değeri ve alerjen bilgisi gösterimi yürürlüğe giriyor. menüiste, bu bilgileri her ürüne ekleyip QR menü üzerinden uyumlu biçimde göstermenizi sağlar — yapay zekâ ile dakikalar içinde.',
        'Showing calorie, nutrition and allergen info on menus is coming into force. menüiste lets you add these details to every item and display them compliantly through the QR menu — filled in minutes with AI.'
      ) ?></p>
    </div>
  </div>
</section>

<section class="sec" style="padding-top:8px">
  <div class="wrap prose">
    <?php if ($isEn): ?>
      <h2>What the regulation requires</h2>
      <p>Under the framework taking effect on <strong>1 July 2026</strong>, overseen by the Ministry of Agriculture and Forestry, food and beverage businesses are expected to present nutrition and allergen information alongside their menus. In practice this means each item should carry:</p>
      <ul>
        <li><strong>Calories</strong> (energy value) per serving;</li>
        <li><strong>Nutritional values</strong> — protein, carbohydrate and fat;</li>
        <li><strong>Ingredients</strong> for the dish;</li>
        <li><strong>The 10 core allergens</strong> where present (such as gluten, eggs, milk, nuts, peanuts, soy, fish, crustaceans, sesame and sulphites).</li>
      </ul>
      <p>The rollout is phased: the requirement widens over time, and by the end of <strong>2027</strong> it is expected to cover essentially all food-serving businesses. Getting your menu ready early avoids a last-minute scramble.</p>

      <h2>A QR menu is an accepted way to show it</h2>
      <p>You don't have to cram calorie tables and allergen lists onto a printed card. Displaying this information through a <a href="<?= $lnkQr ?>">QR menu</a> is accepted: guests scan the code and see full nutrition and allergen details per dish, cleanly laid out. That keeps your printed materials elegant while meeting the disclosure requirement in full.</p>

      <h2>How menüiste handles it</h2>
      <h3>Structured fields for every item</h3>
      <p>Each product has dedicated fields for calories, protein, carbohydrate, fat, ingredients and allergens. Allergens appear as clear tags on the menu, so a guest with an allergy can spot at a glance whether a dish is safe for them.</p>
      <h3>Fill it fast with AI</h3>
      <p>Filling these fields by hand for a large menu is daunting. With <a href="<?= $lnkAi ?>">AI-assisted setup</a>, menüiste proposes calorie, nutrition and allergen values for each dish from its name and typical recipe. You review and approve — turning hours of research into a short check.</p>
      <h3>Update instantly, no reprints</h3>
      <p>Change a recipe or correct a value, and the menu updates immediately behind the QR code. There are no printing costs and no outdated cards on the tables — your disclosure stays accurate as your menu evolves.</p>

      <h2>Why act now</h2>
      <p>Compliance is easier when it isn't rushed. Setting up your calorie and allergen data ahead of the deadline means you're ready the day the rules apply, and it doubles as a trust signal: guests increasingly expect to know what's in their food. For a deeper walkthrough of the rules, scope and dates, read our guide on <a href="<?= $lnkBlog ?>">calorie and allergen requirements on menus</a>.</p>
    <?php else: ?>
      <h2>Yönetmelik ne istiyor?</h2>
      <p><strong>1 Temmuz 2026</strong>'da yürürlüğe giren ve Tarım ve Orman Bakanlığı gözetimindeki çerçeveyle, yiyecek-içecek işletmelerinin menüleriyle birlikte besin ve alerjen bilgisini sunması bekleniyor. Uygulamada bu, her ürünün şunları taşıması demek:</p>
      <ul>
        <li><strong>Kalori</strong> (enerji değeri), porsiyon başına;</li>
        <li><strong>Besin değerleri</strong> — protein, karbonhidrat ve yağ;</li>
        <li>Yemeğin <strong>içindekiler</strong> bilgisi;</li>
        <li>Bulunduğunda <strong>10 temel alerjen</strong> (gluten, yumurta, süt, sert kabuklu yemişler, yer fıstığı, soya, balık, kabuklu deniz ürünleri, susam ve sülfitler gibi).</li>
      </ul>
      <p>Geçiş kademeli: kapsam zamanla genişliyor ve <strong>2027 sonuna</strong> kadar yiyecek sunan neredeyse tüm işletmeleri kapsaması bekleniyor. Menünüzü erkenden hazırlamak, son dakika telaşını önler.</p>

      <h2>QR menü, göstermenin geçerli bir yolu</h2>
      <p>Kalori tablolarını ve alerjen listelerini basılı bir karta sığdırmak zorunda değilsiniz. Bu bilgiyi bir <a href="<?= $lnkQr ?>">QR menü</a> üzerinden göstermek geçerli sayılır: müşteri kodu okutur, her yemek için eksiksiz besin ve alerjen bilgisini düzenli bir biçimde görür. Böylece basılı malzemeleriniz şık kalırken açıklama yükümlülüğünü tam olarak karşılarsınız.</p>

      <h2>menüiste bunu nasıl yapıyor?</h2>
      <h3>Her ürün için yapılandırılmış alanlar</h3>
      <p>Her ürünün kalori, protein, karbonhidrat, yağ, içindekiler ve alerjenler için ayrı alanları vardır. Alerjenler menüde net etiketler olarak görünür; alerjisi olan bir müşteri, bir yemeğin kendisi için güvenli olup olmadığını bir bakışta anlar.</p>
      <h3>Yapay zekâ ile hızlı doldurun</h3>
      <p>Geniş bir menüde bu alanları elle doldurmak göz korkutur. <a href="<?= $lnkAi ?>">Yapay zekâ destekli kurulumla</a> menüiste, her yemek için kalori, besin ve alerjen değerlerini adından ve tipik tarifinden önerir. Siz gözden geçirip onaylarsınız — saatlerce araştırma, kısa bir kontrole dönüşür.</p>
      <h3>Anında güncelleyin, yeniden baskı yok</h3>
      <p>Bir tarifi değiştirin ya da bir değeri düzeltin; menü QR kodun arkasında anında güncellenir. Baskı maliyeti ve masalarda güncelliğini yitirmiş kartlar yoktur — açıklamanız menünüz değiştikçe doğru kalır.</p>

      <h2>Neden şimdi?</h2>
      <p>Uyum, aceleye gelmediğinde daha kolaydır. Kalori ve alerjen verilerinizi son tarihten önce hazırlamak, kurallar yürürlüğe girdiği gün hazır olmanızı sağlar; ayrıca bir güven işareti işlevi görür: müşteriler giderek yediklerinin içinde ne olduğunu bilmek istiyor. Kuralların, kapsamın ve tarihlerin ayrıntılı bir anlatımı için <a href="<?= $lnkBlog ?>">menülerde kalori ve alerjen zorunluluğu</a> rehberimizi okuyun.</p>
    <?php endif; ?>
  </div>
</section>

<section class="sec" style="padding-top:10px">
  <div class="wrap">
    <h2 style="font-size:22px;font-weight:800;letter-spacing:-.02em;margin-bottom:16px"><?= $L('İlgili içerikler','Related content') ?></h2>
    <div class="grid-feat">
      <a class="fcard" href="<?= $lnkAi ?>">
        <span class="ic"><i data-lucide="sparkles" style="width:21px;height:21px"></i></span>
        <h3><?= $L('Yapay zekâ ile menü','AI menu setup') ?></h3>
        <p><?= $L('Kalori ve alerjen alanlarını dakikalar içinde doldurun.','Fill calorie and allergen fields in minutes.') ?></p>
      </a>
      <a class="fcard" href="<?= $lnkQr ?>">
        <span class="ic"><i data-lucide="qr-code" style="width:21px;height:21px"></i></span>
        <h3><?= $L('QR menü','QR menu') ?></h3>
        <p><?= $L('QR üzerinden gösterim yönetmelikçe geçerli sayılır.','QR display is accepted under the regulation.') ?></p>
      </a>
      <a class="fcard" href="<?= $lnkBlog ?>">
        <span class="ic"><i data-lucide="book-open" style="width:21px;height:21px"></i></span>
        <h3><?= $L('Rehber: Kalori & alerjen zorunluluğu','Guide: calorie & allergen rules') ?></h3>
        <p><?= $L('Kapsam, tarihler ve uyum yolu — ayrıntılı yazı.','Scope, dates and the path to compliance — in depth.') ?></p>
      </a>
    </div>
  </div>
</section>
