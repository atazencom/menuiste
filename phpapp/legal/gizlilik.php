<?php
/* Gizlilik Politikası — legal.php şablonuyla gösterilir. $title + $content tanımlar. */
$title = 'Gizlilik Politikası';
$subtitle = 'Verilerinizi nasıl topladığımız, kullandığımız ve koruduğumuz';

ob_start(); ?>

<section>
  <h2>1. Genel</h2>
  <p>Bu Gizlilik Politikası, <b>Menü İste</b> tarafından işletilen QR menü ve sipariş yönetimi platformunu kullanırken kişisel verilerinizin nasıl toplandığını, işlendiğini, saklandığını ve korunduğunu açıklar. Kişisel verileriniz 6698 sayılı Kişisel Verilerin Korunması Kanunu (KVKK) ve ilgili mevzuata uygun olarak işlenir. Haklarınızın ayrıntısı için <a href="/kvkk">KVKK Aydınlatma Metni</a> sayfamızı inceleyebilirsiniz.</p>
</section>

<section>
  <h2>2. Topladığımız Veriler</h2>
  <ul>
    <li><b>Kayıt talebi bilgileri:</b> Ana sayfadaki başvuru formunda paylaştığınız ad soyad, telefon numarası, e-posta adresi (isteğe bağlı), restoran adı, paket tercihi ve mesajınız. Bu bilgiler yalnızca başvurunuzu değerlendirmek ve sizinle iletişime geçmek için kullanılır.</li>
    <li><b>Restoran hesap ve işletme bilgileri:</b> Abone restoranların panele girdiği işletme adı, logo, menü kategorileri ve ürünleri, çeviriler, masa tanımları ile panel giriş bilgileri. Şifreler geri döndürülemez biçimde özetlenerek (hash) saklanır.</li>
    <li><b>Sipariş ve servis verileri:</b> Müşterilerin QR menü üzerinden verdiği siparişlerin içeriği, masa bilgisi ve zamanı ile garson/hesap çağrıları. Sipariş sırasında müşteriden ad, telefon veya ödeme bilgisi istenmez; ödeme restoran ile müşteri arasında gerçekleşir.</li>
    <li><b>Teknik veriler:</b> IP adresi, oturum bilgileri ve güvenlik amaçlı erişim kayıtları.</li>
  </ul>
</section>

<section>
  <h2>3. Çerezler ve Yerel Depolama</h2>
  <p>Panel oturumlarını sürdürmek için zorunlu oturum çerezi kullanılır. Müşteri tarafındaki menü ekranında; dil tercihi, açık/koyu tema tercihi, sepet içeriği ve aktif sipariş takibi bilgileri kullanıcının kendi cihazındaki tarayıcı yerel depolamasında (localStorage) tutulur. Bu veriler reklam veya davranışsal izleme amacıyla kullanılmaz; üçüncü taraf reklam çerezi bulunmaz. Tarayıcı ayarlarınızdan bu verileri temizleyebilirsiniz; ancak zorunlu çerezlerin engellenmesi hizmetin bazı bölümlerinin çalışmamasına yol açabilir.</p>
</section>

<section>
  <h2>4. Verileri Kullanma Amaçlarımız</h2>
  <ul>
    <li>Kayıt taleplerini değerlendirmek ve başvuru sahipleriyle iletişime geçmek,</li>
    <li>Restoranların dijital menülerini yayınlamak ve yönetim panelini sunmak,</li>
    <li>Siparişleri masadan alıp restoranın canlı sipariş panosuna iletmek,</li>
    <li>Abonelik ve faturalandırma süreçlerini yürütmek,</li>
    <li>Güvenliği sağlamak, kötüye kullanımı önlemek ve yasal yükümlülükleri yerine getirmek.</li>
  </ul>
</section>

<section>
  <h2>5. Verilerin Paylaşımı</h2>
  <p>Kişisel verilerinizi pazarlama amacıyla üçüncü kişilere satmayız veya kiralamayız. Verileriniz yalnızca; hizmetin sunulması için gerekli tedarikçilerle (barındırma ve iletişim altyapısı sağlayıcıları) ve yasal olarak yetkili kamu kurumlarıyla, gerektiği ölçüde paylaşılır. Sipariş verileri, yalnızca ilgili restoranın kendi panelinde görüntülenir.</p>
</section>

<section>
  <h2>6. Veri Güvenliği</h2>
  <p>Verilerinizi korumak için makul teknik ve idari tedbirler uygularız: şifreler geri döndürülemez biçimde özetlenir, panel erişimleri yetkilendirme ile sınırlanır ve her restoran yalnızca kendi verilerine erişebilir. Hiçbir sistemin yüzde yüz güvenli olmadığını hatırlatırız; olası bir ihlal durumunda mevzuatın gerektirdiği bildirimler yapılır.</p>
</section>

<section>
  <h2>7. Saklama Süresi</h2>
  <p>Kişisel verileriniz, işleme amacının gerektirdiği süre boyunca ve ilgili mevzuatta öngörülen yasal saklama süreleri kadar saklanır. Sonuçlanan kayıt talepleri ve sona eren aboneliklere ait veriler, saklama sürelerinin dolmasının ardından silinir, yok edilir veya anonim hâle getirilir.</p>
</section>

<section>
  <h2>8. Haklarınız ve İletişim</h2>
  <p>KVKK kapsamında verilerinize erişme, düzeltme, silme, işlenmesine itiraz etme ve diğer haklara sahipsiniz; ayrıntılar için <a href="/kvkk">KVKK Aydınlatma Metni</a>'ne bakınız. Gizlilikle ilgili her türlü soru ve talebiniz için: <a href="mailto:info@menuiste.com.tr">info@menuiste.com.tr</a></p>
</section>

<?php $content = ob_get_clean();
