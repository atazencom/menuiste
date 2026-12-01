      </div>
    </div>
  </main>
</div>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    if (window.lucide) lucide.createIcons();
    // Mobil çekmece
    var sb = document.getElementById('left-sidebar');
    var bd = document.getElementById('left-backdrop');
    var op = document.getElementById('open-left');
    if (op) op.addEventListener('click', function () { sb.classList.add('open'); bd.classList.add('show'); });
    if (bd) bd.addEventListener('click', function () { sb.classList.remove('open'); bd.classList.remove('show'); });
    // Tema
    document.querySelectorAll('[data-theme-toggle]').forEach(function (b) {
      b.addEventListener('click', function () {
        var d = document.documentElement.classList.toggle('dark');
        try { localStorage.theme = d ? 'dark' : 'light'; } catch (e) {}
      });
    });
  });
</script>
<?php if (!empty($extraFoot)) echo $extraFoot; ?>
</body>
</html>
