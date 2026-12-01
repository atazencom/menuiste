<?php $pageTitle = 'QR Kod'; $pageSub = 'Menü'; require VIEW_DIR . '/panel/_head.php'; ?>

<div class="max-w-xl mx-auto">
  <div class="glass-card rounded-app p-6 sm:p-8 text-center shadow-app-lg">
    <div class="w-10 h-10 rounded-xl bg-primary/15 grid place-items-center mx-auto mb-3"><i data-lucide="qr-code" class="w-5 h-5 text-primary"></i></div>
    <h1 class="text-xl font-bold text-app-dark dark:text-white mb-1">Menünüzün QR Kodu</h1>
    <p class="text-sm text-secondary dark:text-darkSecondary mb-6">Müşterileriniz bu kodu telefon kamerasıyla okutarak menünüze anında ulaşır.</p>

    <!-- QR görseli -->
    <div class="inline-block bg-white p-4 rounded-2xl mb-6" style="box-shadow:0 8px 32px rgba(0,0,0,.08);border:1px solid rgba(194,65,12,.1)">
      <img src="<?= e($qrDataUrl) ?>" alt="Menü QR kodu" class="w-64" style="image-rendering:pixelated">
    </div>

    <!-- Bağlantı + kopyala -->
    <div class="flex items-center gap-2 mb-5">
      <input id="qr-public-url" type="text" readonly value="<?= e($publicUrl) ?>" class="zinput font-mono" aria-label="Menü bağlantısı" onclick="this.select()">
      <button id="qr-copy" type="button" class="btn-ghost h-11 px-3 rounded-xl inline-flex items-center gap-2 text-sm font-semibold flex-shrink-0" title="Bağlantıyı kopyala">
        <i data-lucide="copy" class="w-4 h-4"></i><span class="hidden sm:inline" data-copy-label>Kopyala</span>
      </button>
    </div>

    <a href="/panel/qr.png" class="lift btn-primary h-11 px-6 rounded-app text-white font-semibold inline-flex items-center gap-2"><i data-lucide="download" class="w-4 h-4"></i> QR Kodu İndir (PNG)</a>

    <p class="text-xs text-secondary dark:text-darkSecondary mt-6 flex items-center justify-center gap-1.5"><i data-lucide="printer" class="w-3.5 h-3.5 flex-shrink-0"></i> İpucu: PNG dosyasını yazdırıp masalarınıza yerleştirin; parlak olmayan kağıt tercih edin.</p>
  </div>
</div>

<?php $extraFoot = <<<'HTML'
<script>
document.addEventListener('DOMContentLoaded', function () {
  var btn = document.getElementById('qr-copy');
  if (!btn) return;
  btn.addEventListener('click', function () {
    var input = document.getElementById('qr-public-url');
    navigator.clipboard.writeText(input.value).then(function () {
      var lbl = btn.querySelector('[data-copy-label]');
      var old = lbl ? lbl.textContent : '';
      if (lbl) lbl.textContent = 'Kopyalandı ✓';
      btn.classList.add('text-success');
      setTimeout(function () {
        if (lbl) lbl.textContent = old;
        btn.classList.remove('text-success');
      }, 1600);
    });
  });
});
</script>
HTML;
require VIEW_DIR . '/panel/_foot.php'; ?>
