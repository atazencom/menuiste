<?php /* Yapay zekâ ile menü — $L, $isEn, $nav vs. scope'ta */
$lnkNutrition = $isEn ? '/en/features/calorie-allergen' : '/ozellikler/kalori-alerjen';
$lnkQr = $isEn ? '/en/features/qr-menu' : '/ozellikler/qr-menu';
$lnkLang = $isEn ? '/en/features/multilingual' : '/ozellikler/coklu-dil';
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:720px">
      <span class="kicker-line"><?= $L('Yapay zekâ','Artificial intelligence') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Yapay zekâ ile <span class="d">menü kurulumu</span>','<span class="d">Menu setup</span> powered by AI') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Kağıt menünüzün fotoğrafını yükleyin; yapay zekâ kategorileri, ürünleri ve fiyatları çıkarıp menünüze aktarsın. Kalori ve alerjenleri de saniyeler içinde önersin — son söz sizde.',
        'Upload a photo of your paper menu and let AI extract categories, items and prices into your menu. It even suggests calories and allergens in seconds — with the final say always yours.'
      ) ?></p>
    </div>
  </div>
</section>

<section class="sec" style="padding-top:8px">
  <div class="wrap prose">
    <?php if ($isEn): ?>
      <h2>Setting up a menu shouldn't take a weekend</h2>
      <p>The slowest part of going digital is usually data entry: typing every category, dish and price by hand. menüiste removes that hurdle. Take a photo of your existing menu — printed card, PDF or even a wall board — and AI reads it for you, turning it into a structured digital menu you can publish the same day.</p>

      <h2>Two ways AI helps</h2>
      <h3>1. Menu import from a photo (OCR)</h3>
      <p>Upload one or more photos of your menu. The AI recognises the text (OCR), understands the structure, and drafts your categories, item names and prices automatically. Instead of a blank screen, you start from a menu that's already 90% there and simply review it.</p>
      <h3>2. Nutrition and allergen suggestions</h3>
      <p>For each dish, AI proposes calories along with protein, carbohydrate and fat, and flags likely allergens based on the item name and typical recipe. What would take hours of research becomes a quick review — a real head start toward regulation compliance.</p>

      <h2>How it works</h2>
      <ul>
        <li><strong>Upload.</strong> Add a clear photo of your menu from the panel.</li>
        <li><strong>AI reads it.</strong> Categories, items and prices are extracted into a draft.</li>
        <li><strong>You review.</strong> Fix any misread text, adjust prices, add photos.</li>
        <li><strong>AI fills nutrition.</strong> Request calorie and allergen suggestions per item.</li>
        <li><strong>Publish.</strong> Approve and your menu goes live behind the QR code.</li>
      </ul>

      <h2>Accuracy and control</h2>
      <p>AI is a fast assistant, not the final authority. Every suggestion — a price, a calorie figure, an allergen — is presented for your approval, and you can edit anything before it's published. You keep full control over what guests see, while skipping the tedious typing. For dishes with special recipes, you refine the numbers; for standard items, the suggestions are usually ready to go.</p>

      <h2>The time you get back</h2>
      <p>What normally takes a day of manual entry can be done in well under an hour: import the menu, review it, let AI draft the nutrition fields, and publish. That time saving matters most when the 1 July 2026 calorie and allergen rules are on the horizon and every item needs its details filled in.</p>
    <?php else: ?>
      <h2>Menü kurmak bütün hafta sonunu almasın</h2>
      <p>Dijitalleşmenin en yavaş kısmı genellikle veri girişidir: her kategoriyi, ürünü ve fiyatı tek tek yazmak. menüiste bu engeli kaldırır. Mevcut menünüzün fotoğrafını çekin — basılı kart, PDF ya da duvardaki pano bile olur — yapay zekâ sizin yerinize okusun ve aynı gün yayımlayabileceğiniz düzenli bir dijital menüye dönüştürsün.</p>

      <h2>Yapay zekânın iki yardımı</h2>
      <h3>1. Fotoğraftan menü aktarma (OCR)</h3>
      <p>Menünüzün bir veya birkaç fotoğrafını yükleyin. Yapay zekâ metni tanır (OCR), yapıyı anlar ve kategorilerinizi, ürün adlarınızı ve fiyatlarınızı otomatik olarak taslağa döker. Boş bir ekran yerine, zaten %90'ı hazır bir menüden başlar, yalnızca gözden geçirirsiniz.</p>
      <h3>2. Besin ve alerjen önerileri</h3>
      <p>Yapay zekâ her ürün için kaloriyi; protein, karbonhidrat ve yağ değerleriyle birlikte önerir ve ürün adına ile tipik tarife göre olası alerjenleri işaretler. Saatlerce araştırma gerektirecek iş, hızlı bir kontrole dönüşür — yönetmelik uyumu için gerçek bir avantaj.</p>

      <h2>Nasıl çalışır?</h2>
      <ul>
        <li><strong>Yükleyin.</strong> Panelden menünüzün net bir fotoğrafını ekleyin.</li>
        <li><strong>Yapay zekâ okur.</strong> Kategoriler, ürünler ve fiyatlar bir taslağa çıkarılır.</li>
        <li><strong>Siz kontrol edersiniz.</strong> Yanlış okunan metni düzeltin, fiyatları ayarlayın, fotoğraf ekleyin.</li>
        <li><strong>Yapay zekâ besin doldurur.</strong> Ürün başına kalori ve alerjen önerisi isteyin.</li>
        <li><strong>Yayımlayın.</strong> Onaylayın; menünüz QR kodun arkasında yayına girsin.</li>
      </ul>

      <h2>Doğruluk ve kontrol</h2>
      <p>Yapay zekâ hızlı bir yardımcıdır, son merci değil. Her öneri — bir fiyat, bir kalori değeri, bir alerjen — onayınıza sunulur; yayımlanmadan önce her şeyi düzenleyebilirsiniz. Sıkıcı yazma işini atlarken müşterinin göreceği içerik üzerinde tam denetimi elde tutarsınız. Özel tarifli yemeklerde değerleri ince ayarlar, standart ürünlerde önerileri çoğunlukla olduğu gibi kullanırsınız.</p>

      <h2>Geri kazandığınız zaman</h2>
      <p>Normalde bir günlük elle giriş gerektiren iş, bir saatin altında biter: menüyü aktarın, gözden geçirin, besin alanlarını yapay zekâya taslaklatın ve yayımlayın. Bu zaman tasarrufu, 1 Temmuz 2026 kalori ve alerjen kuralları yaklaşırken ve her ürünün bilgileri doldurulması gerekirken en çok işe yarar.</p>
    <?php endif; ?>
  </div>
</section>

<section class="sec" style="padding-top:10px">
  <div class="wrap">
    <h2 style="font-size:22px;font-weight:800;letter-spacing:-.02em;margin-bottom:16px"><?= $L('İlgili özellikler','Related features') ?></h2>
    <div class="grid-feat">
      <a class="fcard" href="<?= $lnkNutrition ?>">
        <span class="ic"><i data-lucide="leaf" style="width:21px;height:21px"></i></span>
        <h3><?= $L('Kalori & alerjen','Calorie & allergen') ?></h3>
        <p><?= $L('Yapay zekânın doldurduğu besin bilgisi yönetmeliğe uygun gösterilir.','AI-filled nutrition info displayed to meet the regulation.') ?></p>
      </a>
      <a class="fcard" href="<?= $lnkQr ?>">
        <span class="ic"><i data-lucide="qr-code" style="width:21px;height:21px"></i></span>
        <h3><?= $L('QR menü','QR menu') ?></h3>
        <p><?= $L('Kurduğunuz menü karekodun arkasında yayına girer.','Your menu goes live behind the QR code.') ?></p>
      </a>
      <a class="fcard" href="<?= $lnkLang ?>">
        <span class="ic"><i data-lucide="languages" style="width:21px;height:21px"></i></span>
        <h3><?= $L('5 dilde menü','Menu in 5 languages') ?></h3>
        <p><?= $L('Aktardığınız menüyü beş dilde sunun.','Offer your imported menu in five languages.') ?></p>
      </a>
    </div>
  </div>
</section>
