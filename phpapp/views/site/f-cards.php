<?php /* Masa QR kartları — $L, $isEn, $nav vs. scope'ta */
$lnkQr = $isEn ? '/en/features/qr-menu' : '/ozellikler/qr-menu';
$lnkOrder = $isEn ? '/en/features/table-ordering' : '/ozellikler/masadan-siparis';
$lnkPricing = $nav['pricing'];
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:720px">
      <span class="kicker-line"><?= $L('Masa kartları','Table cards') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Baskıya hazır <span class="d">masa QR kartları</span>','Print-ready <span class="d">table QR cards</span>') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Dört şablon, tam özelleştirme ve her masaya özel QR ile markanıza yakışan kartlar. Tek tıkla baskıya hazır PDF alın; Google yorum kalkanı da dahil.',
        'Four templates, full customization and a QR per table for cards that match your brand. Get a print-ready PDF in one click — Google review shield included.'
      ) ?></p>
    </div>
  </div>
</section>

<section class="sec" style="padding-top:8px">
  <div class="wrap prose">
    <?php if ($isEn): ?>
      <h2>The card that greets every guest</h2>
      <p>The table card is where your digital menu meets the physical table. It's the first thing a guest picks up, so it should look like your restaurant — not a generic sticker. menüiste lets you design that card exactly the way you want and print it yourself, no designer required.</p>

      <h2>Four ready-made templates</h2>
      <p>Start from a template that fits your style, then make it yours:</p>
      <ul>
        <li><strong>Boutique</strong> — soft, modern and minimal, for cafés and specialty spots.</li>
        <li><strong>Bistro</strong> — warm and classic, at home in a traditional restaurant.</li>
        <li><strong>Arch</strong> — a bold, architectural frame that stands out on the table.</li>
        <li><strong>Editorial</strong> — clean typographic layout with a magazine feel.</li>
      </ul>

      <h2>Full customization</h2>
      <p>Every element is editable. Set your brand colors, choose fonts, and write the on-card text — a welcome line, a "Scan to view the menu" prompt, or a short instruction in the language your guests speak. Add your logo and adjust the layout until it looks right. The result is a card that reads as part of your brand, not an afterthought.</p>

      <h2>A unique QR for every table</h2>
      <p>Each card carries a QR code tied to a specific table. When a guest scans it, their order arrives on the live board already linked to that table — no asking "which table are you?", no mix-ups during a rush. Print the set once and every table is correctly mapped.</p>

      <h2>Print-ready in one click</h2>
      <p>When the design is ready, export a print-ready PDF and send it to any printer — or print on your own. Sizes and margins are set up for clean results, so what you see is what lands on the table.</p>

      <h2>Google review shield built in</h2>
      <p>Table cards can double as a reputation tool. With the Google review shield, a happy guest is guided toward leaving a public Google review, while anyone with a complaint is routed to a private channel that reaches you first. You collect more positive reviews and get the chance to fix issues before they become public — turning a simple QR card into steady reputation growth.</p>
    <?php else: ?>
      <h2>Her müşteriyi karşılayan kart</h2>
      <p>Masa kartı, dijital menünüzün fiziksel masayla buluştuğu yerdir. Müşterinin eline aldığı ilk şeydir; bu yüzden sıradan bir etiket gibi değil, restoranınız gibi görünmelidir. menüiste bu kartı tam istediğiniz biçimde tasarlamanızı ve kendiniz bastırmanızı sağlar — tasarımcıya gerek yok.</p>

      <h2>Dört hazır şablon</h2>
      <p>Tarzınıza uyan bir şablonla başlayın, sonra onu size ait kılın:</p>
      <ul>
        <li><strong>Butik</strong> — yumuşak, modern ve sade; kafeler ve butik mekânlar için.</li>
        <li><strong>Lokanta</strong> — sıcak ve klasik; geleneksel restorana yakışan.</li>
        <li><strong>Kemer</strong> — masada öne çıkan, iddialı ve mimari bir çerçeve.</li>
        <li><strong>Editoryal</strong> — dergi hissi veren, temiz ve tipografik bir düzen.</li>
      </ul>

      <h2>Tam özelleştirme</h2>
      <p>Her öğe düzenlenebilir. Marka renklerinizi belirleyin, yazı tiplerini seçin ve kart üzerindeki metni yazın — bir karşılama cümlesi, "Menüyü görmek için okutun" yönlendirmesi ya da müşterinizin dilinde kısa bir yönerge. Logonuzu ekleyin ve düzeni doğru görünene dek ayarlayın. Sonuç, sonradan eklenmiş bir parça değil, markanızın bir parçası gibi okunan bir karttır.</p>

      <h2>Her masaya özel QR</h2>
      <p>Her kart, belirli bir masaya bağlı bir QR kodu taşır. Müşteri okuttuğunda siparişi canlı panoya doğrudan o masaya bağlı olarak düşer — "hangi masadasınız?" sorusu yok, yoğun anlarda karışıklık yok. Seti bir kez basın; her masa doğru eşleşir.</p>

      <h2>Tek tıkla baskıya hazır</h2>
      <p>Tasarım hazır olduğunda baskıya hazır bir PDF çıkarın ve dilediğiniz matbaaya gönderin — ya da kendiniz yazdırın. Boyutlar ve kenar boşlukları temiz sonuç için ayarlıdır; gördüğünüz, masaya gelenin aynısıdır.</p>

      <h2>Google yorum kalkanı dahil</h2>
      <p>Masa kartları aynı zamanda bir itibar aracı olabilir. Google yorum kalkanıyla memnun müşteri, herkese açık bir Google değerlendirmesi bırakmaya yönlendirilir; şikâyeti olan biri ise önce size ulaşan özel bir kanala yönlendirilir. Böylece daha çok olumlu yorum toplar ve sorunları herkese açık hale gelmeden çözme şansı bulursunuz — basit bir QR kartı, istikrarlı bir itibar büyümesine dönüşür.</p>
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
        <p><?= $L('Karttaki kod, müşteriyi dijital menünüze taşır.','The code on the card takes guests to your digital menu.') ?></p>
      </a>
      <a class="fcard" href="<?= $lnkOrder ?>">
        <span class="ic"><i data-lucide="bell-ring" style="width:21px;height:21px"></i></span>
        <h3><?= $L('Masadan sipariş','Table ordering') ?></h3>
        <p><?= $L('Masaya özel QR, siparişi doğru masaya bağlar.','A per-table QR links each order to the right table.') ?></p>
      </a>
      <a class="fcard" href="<?= $lnkPricing ?>">
        <span class="ic"><i data-lucide="tag" style="width:21px;height:21px"></i></span>
        <h3><?= $L('Fiyatlandırma','Pricing') ?></h3>
        <p><?= $L('Masa kartları tüm paketlere dahildir.','Table cards are included in every plan.') ?></p>
      </a>
    </div>
  </div>
</section>
