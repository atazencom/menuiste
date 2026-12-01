<?php /* Masadan sipariş + canlı pano — $L, $isEn, $nav vs. scope'ta */
$lnkPricing = $nav['pricing'];
$lnkQr = $isEn ? '/en/features/qr-menu' : '/ozellikler/qr-menu';
$lnkCards = $isEn ? '/en/features/table-cards' : '/ozellikler/masa-kartlari';
?>
<section class="sec" style="padding-top:52px;padding-bottom:14px">
  <div class="wrap">
    <div style="max-width:720px">
      <span class="kicker-line"><?= $L('Masadan sipariş','Table ordering') ?></span>
      <h1 class="h1" style="margin-top:14px"><?= $L('Masadan sipariş ve <span class="d">canlı sipariş panosu</span>','Table ordering and a <span class="d">live order board</span>') ?></h1>
      <p class="lead" style="margin-top:16px"><?= $L(
        'Müşteri menüden seçtiğini gönderir, sipariş masa bilgisiyle canlı panonuza sesli bildirimle düşer. Yeni → Hazırlanıyor → Servis akışıyla her masayı tek ekrandan yönetin.',
        'Guests send what they picked from the menu, and the order lands on your live board with the table number and a sound alert. Manage every table from one screen with a New → Preparing → Served flow.'
      ) ?></p>
    </div>
  </div>
</section>

<section class="sec" style="padding-top:8px">
  <div class="wrap prose">
    <?php if ($isEn): ?>
      <h2>From table to kitchen, without the back-and-forth</h2>
      <p>Table-side ordering turns the QR menu into a full restaurant ordering system. Instead of flagging a waiter, repeating the order and waiting for it to reach the kitchen, the guest taps what they want and sends it. The order appears on your live board in real time — complete, legible and tied to the exact table.</p>

      <h2>The order flow</h2>
      <h3>1. The guest builds the order</h3>
      <p>Browsing your QR menu, the guest adds items to the cart, adjusts quantities and leaves notes ("no onions", "extra spicy"). When ready, they place the order in one tap.</p>
      <h3>2. It drops onto the live board</h3>
      <p>A sound alert plays and a new card appears on your order board with the table number, the items and any notes. Nothing is misheard and nothing is forgotten.</p>
      <h3>3. Status tracking</h3>
      <p>Your team moves the order through clear stages — <strong>New → Preparing → Served</strong>. Everyone sees the same state, so the floor and the kitchen stay in sync during a rush.</p>

      <h2>Waiter and bill calls</h2>
      <p>Guests don't have to catch anyone's eye. From the same screen they can call a waiter or request the bill; the call lands on your board instantly, marked with the table. Service feels attentive even when the room is full.</p>

      <h2>Kitchen and bar routing</h2>
      <p>Food and drink rarely come from the same place. menüiste routes each item to the right station, so the kitchen sees the food and the bar sees the drinks. No printed tickets shuttling across the room, no orders lost between stations.</p>

      <h2>Open tabs, history and revenue</h2>
      <p>Each table keeps an open tab. Items added over the course of the meal roll into a single bill, so settling up is quick and accurate. Every order is stored in your history, and end-of-day revenue, best-selling items and busy hours are visible from the panel — useful data for pricing and staffing decisions.</p>

      <h2>Why it pays off</h2>
      <ul>
        <li><strong>Faster service.</strong> Orders reach the kitchen the moment they're placed, not after a round trip.</li>
        <li><strong>Fewer errors.</strong> Written orders and notes remove "I thought you said…" mistakes.</li>
        <li><strong>Higher average check.</strong> Guests browse at their own pace and add more when they aren't waiting.</li>
        <li><strong>No commission.</strong> Unlike delivery marketplaces, menüiste never takes a cut of your orders.</li>
      </ul>
      <p>Ready to see the numbers? Explore the <a href="<?= $lnkPricing ?>">plans and pricing</a> — no setup fee and no per-order commission.</p>
    <?php else: ?>
      <h2>Masadan mutfağa, gidip gelmeden</h2>
      <p>Masadan sipariş, QR menüyü eksiksiz bir restoran sipariş sistemine dönüştürür. Garsonu durdurup siparişi tekrarlamak ve mutfağa ulaşmasını beklemek yerine, müşteri istediğini seçip gönderir. Sipariş, canlı panonuza gerçek zamanlı olarak düşer — eksiksiz, okunaklı ve tam olarak doğru masaya bağlı.</p>

      <h2>Sipariş akışı</h2>
      <h3>1. Müşteri siparişi oluşturur</h3>
      <p>QR menünüzü inceleyen müşteri ürünleri sepete ekler, adetleri ayarlar ve not bırakır ("soğansız", "acılı olsun"). Hazır olduğunda tek dokunuşla siparişi verir.</p>
      <h3>2. Canlı panoya düşer</h3>
      <p>Sesli bildirim çalar ve sipariş panonuzda masa numarası, ürünler ve varsa notlarla yeni bir kart belirir. Hiçbir şey yanlış duyulmaz, hiçbir şey unutulmaz.</p>
      <h3>3. Durum takibi</h3>
      <p>Ekibiniz siparişi net aşamalardan geçirir — <strong>Yeni → Hazırlanıyor → Servis edildi</strong>. Herkes aynı durumu görür; yoğun anlarda salon ve mutfak uyum içinde kalır.</p>

      <h2>Garson ve hesap çağırma</h2>
      <p>Müşterinin kimseyle göz göze gelmesine gerek yok. Aynı ekrandan garson çağırabilir ya da hesap isteyebilir; çağrı, masa bilgisiyle işaretlenip anında panonuza düşer. Salon dolu olsa bile servis ilgili hissettirir.</p>

      <h2>Mutfak ve bar ayrımı</h2>
      <p>Yiyecek ve içecek genelde aynı yerden çıkmaz. menüiste her ürünü doğru istasyona yönlendirir; mutfak yiyeceği, bar içeceği görür. Salonda dolaşan basılı fişler yok, istasyonlar arasında kaybolan sipariş yok.</p>

      <h2>Adisyon, geçmiş ve ciro</h2>
      <p>Her masa bir adisyon tutar. Yemek boyunca eklenen ürünler tek hesapta toplanır; ödeme hızlı ve hatasız olur. Her sipariş geçmişinizde saklanır; gün sonu cirosu, en çok satan ürünler ve yoğun saatler panelden görünür — fiyatlandırma ve personel kararları için değerli veri.</p>

      <h2>Neden kazandırır?</h2>
      <ul>
        <li><strong>Daha hızlı servis.</strong> Siparişler verildiği an mutfağa ulaşır, gidip gelmenin ardından değil.</li>
        <li><strong>Daha az hata.</strong> Yazılı sipariş ve notlar "sen şöyle demiştin" hatalarını ortadan kaldırır.</li>
        <li><strong>Daha yüksek sepet ortalaması.</strong> Müşteri kendi temposunda inceler; beklemeyince daha fazla ekler.</li>
        <li><strong>Komisyon yok.</strong> Teslimat pazaryerlerinin aksine menüiste siparişlerinizden pay almaz.</li>
      </ul>
      <p>Rakamları görmek ister misiniz? <a href="<?= $lnkPricing ?>">Paketleri ve fiyatları</a> inceleyin — kurulum ücreti ve sipariş başına komisyon yok.</p>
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
        <p><?= $L('Siparişin başladığı yer: masadaki karekod.','Where ordering begins: the QR code on the table.') ?></p>
      </a>
      <a class="fcard" href="<?= $lnkCards ?>">
        <span class="ic"><i data-lucide="printer" style="width:21px;height:21px"></i></span>
        <h3><?= $L('Masa QR kartları','Table QR cards') ?></h3>
        <p><?= $L('Her masaya özel kod, siparişi doğru masaya bağlar.','A code per table links each order to the right table.') ?></p>
      </a>
      <a class="fcard" href="<?= $lnkPricing ?>">
        <span class="ic"><i data-lucide="tag" style="width:21px;height:21px"></i></span>
        <h3><?= $L('Fiyatlandırma','Pricing') ?></h3>
        <p><?= $L('Komisyonsuz aylık paketleri karşılaştırın.','Compare commission-free monthly plans.') ?></p>
      </a>
    </div>
  </div>
</section>
