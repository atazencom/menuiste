<?php
/** AI Asistan — sohbetle menü yönetimi (Profesyonel). Zetan chat düzeni. */
$pageTitle = 'AI Asistan';
$pageSub = 'Yapay Zeka';
require VIEW_DIR . '/panel/_head.php';
$restName = $rest['name'] ?? 'restoranınız';
?>
<style>
  /* Panel içerik alanını tam-ekran sohbete çevir — sadece bu sayfa (_head'de .ai-fullpage). Drawer'a dokunmaz. */
  .app-scroll.ai-fullpage { overflow: hidden; display: flex; flex-direction: column; }
  .app-scroll.ai-fullpage > div { flex: 1; min-height: 0; max-width: none !important; padding: 0 !important; margin: 0 !important; display: flex; flex-direction: column; }

  .ai-col { flex: 1; min-height: 0; display: flex; flex-direction: column; }
  .ai-chat { flex: 1; min-height: 0; overflow-y: auto; padding: 18px 0 8px; }
  .ai-chat-in { max-width: 760px; margin: 0 auto; padding: 0 16px; display: flex; flex-direction: column; gap: 14px; }

  .msg { display: flex; gap: 10px; max-width: 90%; }
  .msg.user { align-self: flex-end; flex-direction: row-reverse; }
  .msg-ava { width: 32px; height: 32px; border-radius: 10px; flex-shrink: 0; display: grid; place-items: center; }
  .msg.ai .msg-ava { background: linear-gradient(135deg,#c2410c,#9a3412); }
  .msg.ai .msg-ava svg { width: 17px; height: 17px; color: #fff; }
  .msg.user .msg-ava { background: rgb(194 65 12 / .12); color: #c2410c; font-weight: 800; font-size: 13px; }
  .bubble { padding: 11px 15px; font-size: 15px; line-height: 1.55; white-space: pre-wrap; word-break: break-word; }
  .msg.ai .bubble { background: rgba(255,255,255,.9); border: 1px solid rgb(194 65 12 / .1); border-radius: 4px 16px 16px 16px; color: #1c1917; box-shadow: 0 4px 14px -8px rgba(0,0,0,.1); }
  html.dark .msg.ai .bubble { background: rgba(40,42,49,.85); color: #f5f4f2; border-color: rgba(255,255,255,.07); }
  .msg.user .bubble { background: linear-gradient(135deg,#c2410c,#9a3412); color: #fff; border-radius: 16px 4px 16px 16px; }
  .acts { margin-top: 8px; display: flex; flex-direction: column; gap: 4px; }
  .act { font-size: 12.5px; font-weight: 600; color: #15803d; background: rgb(22 163 74 / .1); padding: 4px 9px; border-radius: 8px; display: inline-flex; gap: 5px; }
  .act.err { color: #b45309; background: rgb(245 165 75 / .14); }
  .ai-typing { display: inline-flex; gap: 3px; padding: 3px 0; }
  .ai-typing span { width: 6px; height: 6px; border-radius: 50%; background: #c2410c; opacity: .5; animation: aiblink 1.2s infinite; }
  .ai-typing span:nth-child(2){ animation-delay: .2s; } .ai-typing span:nth-child(3){ animation-delay: .4s; }
  @keyframes aiblink { 0%,100%{opacity:.3;transform:translateY(0)} 50%{opacity:1;transform:translateY(-3px)} }

  .ai-chips { max-width: 760px; margin: 0 auto; padding: 0 16px 8px; display: flex; flex-wrap: wrap; gap: 7px; }
  .ai-chip { font-size: 12.5px; font-weight: 600; color: #c2410c; background: rgb(194 65 12 / .08); border: 1px solid rgb(194 65 12 / .18); border-radius: 999px; padding: 7px 13px; cursor: pointer; font-family: inherit; }
  .ai-chip:hover { background: rgb(194 65 12 / .14); }

  /* Sabit alt yazma çubuğu */
  .ai-bar { flex-shrink: 0; border-top: 1px solid rgb(194 65 12 / .08); background: color-mix(in srgb, var(--surface,#fff) 92%, transparent); backdrop-filter: blur(12px); padding: 10px 16px max(12px, env(safe-area-inset-bottom)); }
  html.dark .ai-bar { background: rgba(31,33,40,.92); }
  .ai-bar-in { max-width: 760px; margin: 0 auto; display: flex; gap: 8px; align-items: flex-end; }
  .ai-input { flex: 1; resize: none; min-height: 58px; max-height: 140px; padding: 16px 16px; border-radius: 16px; border: 1px solid rgb(194 65 12 / .2); background: rgba(255,255,255,.8); font-family: inherit; font-size: 16px; line-height: 1.4; outline: none; }
  .ai-input:focus { border-color: rgb(194 65 12 / .6); box-shadow: 0 0 0 4px rgb(194 65 12 / .1); }
  html.dark .ai-input { background: rgba(40,43,55,.6); color: #fff; border-color: rgba(255,255,255,.1); }
  .ai-btn { width: 52px; height: 52px; border-radius: 15px; border: 0; cursor: pointer; display: grid; place-items: center; flex-shrink: 0; }
  .ai-btn svg { width: 20px; height: 20px; }
  .ai-mic { border: 1px solid rgb(194 65 12 / .22); background: rgba(255,255,255,.7); color: #c2410c; }
  html.dark .ai-mic { background: rgba(40,43,55,.6); border-color: rgba(255,255,255,.12); }
  .ai-mic.rec { background: #dc2626; border-color: #dc2626; color: #fff; animation: micpulse 1.2s ease-in-out infinite; }
  @keyframes micpulse { 0%,100% { box-shadow: 0 0 0 0 rgba(220,38,38,.45); } 50% { box-shadow: 0 0 0 8px rgba(220,38,38,0); } }
  .ai-send { background: linear-gradient(135deg,#c2410c,#9a3412); color: #fff; }
  .ai-send:disabled { opacity: .5; cursor: default; }
  .ai-btn:active { transform: scale(.94); }
  .ai-hint { max-width: 760px; margin: 6px auto 0; text-align: center; font-size: 11px; color: var(--secondary,#78716c); }
  @media (max-width: 640px) { .ai-hint { display: none; } }
</style>

<div class="ai-col">
  <div class="ai-chat" id="chat"><div class="ai-chat-in" id="chatIn"></div></div>
  <div class="ai-chips" id="chips">
    <button type="button" class="ai-chip">Menüde ne var?</button>
    <button type="button" class="ai-chip">Bugün kaç sipariş geldi?</button>
    <button type="button" class="ai-chip">Masa 3'e 2 çay ekle</button>
    <button type="button" class="ai-chip">Bir ürünün fiyatını 120 TL yap</button>
  </div>
  <div class="ai-bar">
    <form class="ai-bar-in" id="aiForm" autocomplete="off">
      <input type="file" id="aiImg" accept="image/*" class="sr-only" style="position:absolute;width:1px;height:1px;opacity:0">
      <button type="button" class="ai-btn ai-mic" id="aiClip" aria-label="Menü fotoğrafı ekle" title="Menü fotoğrafı ekle — ürünleri çıkarıp ekler">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
      </button>
      <textarea class="ai-input" id="aiInput" rows="1" placeholder="Buraya yazın…" maxlength="600"></textarea>
      <button type="button" class="ai-btn ai-mic" id="aiMic" aria-label="Sesle söyle" title="Sesle söyle">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2M12 19v3"/></svg>
      </button>
      <button type="submit" class="ai-btn ai-send" id="aiSend" aria-label="Gönder">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2 11 13M22 2 15 22l-4-9-9-4Z"/></svg>
      </button>
    </form>
    <p class="ai-hint"><?= e($restName) ?> için yapay zeka asistanı · değişiklikler menünüze anında yansır</p>
  </div>
</div>

<script>
(function () {
  // İçeriği .max-w-6xl sarmalayıcıdan çıkarıp doğrudan .app-scroll'a taşı + inline flex (Tailwind'i ezer).
  // Böylece header + sohbet + yazma çubuğu tam ekrana oturur, SAYFA KAYMAZ.
  (function () {
    var sc = document.querySelector('.app-scroll.ai-fullpage');
    var col = document.querySelector('.ai-col');
    if (!sc || !col) return;
    sc.style.overflow = 'hidden';
    sc.style.display = 'flex';
    sc.style.flexDirection = 'column';
    sc.style.padding = '0';
    if (col.parentElement !== sc) sc.appendChild(col); // sarmalayıcıyı bypass
    col.style.flex = '1';
    col.style.minHeight = '0';
    // Kesin yükseklik: header'ın altından ekranın (klavye-duyarlı) altına kadar
    function fit() {
      var vh = window.visualViewport ? window.visualViewport.height : window.innerHeight;
      var top = sc.getBoundingClientRect().top;
      sc.style.flex = 'none';
      sc.style.height = Math.max(220, vh - top) + 'px';
    }
    fit();
    window.addEventListener('resize', fit);
    window.addEventListener('orientationchange', fit);
    if (window.visualViewport) window.visualViewport.addEventListener('resize', fit);
  })();

  var chat = document.getElementById('chat');
  var chatIn = document.getElementById('chatIn');
  var form = document.getElementById('aiForm');
  var input = document.getElementById('aiInput');
  var sendBtn = document.getElementById('aiSend');
  var chips = document.getElementById('chips');
  var csrf = (document.querySelector('meta[name="csrf"]') || {}).content || '';
  var REST = <?= json_encode($restName, JSON_UNESCAPED_UNICODE) ?>;
  var history = [];
  var busy = false;
  var isDesktop = window.matchMedia('(min-width: 641px)').matches;
  var AI_AVA = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8V4H8"/><rect width="16" height="12" x="4" y="8" rx="2"/><path d="M2 14h2M20 14h2M15 13v2M9 13v2"/></svg>';

  function esc(t) { var d = document.createElement('div'); d.textContent = t == null ? '' : t; return d.innerHTML; }
  function scrollDown() { chat.scrollTop = chat.scrollHeight; }

  function addMsg(role, text, results) {
    var wrap = document.createElement('div');
    wrap.className = 'msg ' + (role === 'user' ? 'user' : 'ai');
    var ava = role === 'user' ? '<span class="msg-ava">S</span>' : '<span class="msg-ava">' + AI_AVA + '</span>';
    var acts = '';
    if (results && results.length) {
      acts = '<div class="acts">' + results.map(function (r) {
        return '<span class="act' + (r.indexOf('✓') === 0 ? '' : ' err') + '">' + esc(r) + '</span>';
      }).join('') + '</div>';
    }
    wrap.innerHTML = ava + '<div><div class="bubble">' + esc(text) + '</div>' + acts + '</div>';
    chatIn.appendChild(wrap);
    scrollDown();
  }
  function addTyping() {
    var w = document.createElement('div');
    w.className = 'msg ai'; w.id = 'typing';
    w.innerHTML = '<span class="msg-ava">' + AI_AVA + '</span><div class="bubble"><span class="ai-typing"><span></span><span></span><span></span></span></div>';
    chatIn.appendChild(w); scrollDown();
  }
  function rmTyping() { var t = document.getElementById('typing'); if (t) t.remove(); }

  addMsg('ai', 'Merhaba 👋 Ben ' + REST + ' için menüiste yapay zeka asistanınızım. Menünüzü buradan yönetebilirim — fiyat değiştirme, ürün ekleme, tükendi işaretleme, masaya manuel sipariş, duyuru ve daha fazlası. Ne yapmamı istersiniz?');

  function autoGrow() { input.style.height = 'auto'; input.style.height = Math.min(input.scrollHeight, 140) + 'px'; }
  input.addEventListener('input', autoGrow);

  async function send(text, image) {
    text = (text || '').trim();
    if ((!text && !image) || busy) return;
    busy = true; sendBtn.disabled = true;
    if (chips) chips.style.display = 'none';
    addMsg('user', text || '📷 Menü fotoğrafı');
    if (!image) history.push({ role: 'user', content: text });
    input.value = ''; autoGrow();
    addTyping();
    try {
      var payload = { history: history.slice(-10) };
      if (image) payload.image = image;
      var r = await fetch('/panel/ai-asistan/mesaj', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF': csrf },
        body: JSON.stringify(payload)
      });
      var j = await r.json();
      rmTyping();
      if (j && j.ok) {
        addMsg('ai', j.reply, j.results);
        history.push({ role: 'assistant', content: j.reply });
      } else {
        addMsg('ai', (j && j.error) ? j.error : 'Bir sorun oluştu, tekrar deneyin.');
      }
    } catch (e) { rmTyping(); addMsg('ai', 'Bağlantı hatası. Tekrar deneyin.'); }
    finally { busy = false; sendBtn.disabled = false; if (isDesktop) input.focus(); }
  }

  form.addEventListener('submit', function (e) { e.preventDefault(); send(input.value); });
  input.addEventListener('keydown', function (e) {
    if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); send(input.value); }
  });
  document.querySelectorAll('#chips .ai-chip').forEach(function (c) {
    c.addEventListener('click', function () { input.value = c.textContent; autoGrow(); if (isDesktop) input.focus(); });
  });

  // Sesle söyle (Web Speech API, tr-TR)
  var mic = document.getElementById('aiMic');
  var SR = window.SpeechRecognition || window.webkitSpeechRecognition;
  if (mic && SR) {
    var rec = new SR(); rec.lang = 'tr-TR'; rec.interimResults = true; rec.continuous = false;
    var listening = false, finalTxt = '';
    mic.addEventListener('click', function () { if (listening) { rec.stop(); return; } finalTxt = ''; try { rec.start(); } catch (e) {} });
    rec.onstart = function () { listening = true; mic.classList.add('rec'); };
    rec.onend = function () { listening = false; mic.classList.remove('rec'); if (finalTxt.trim()) send(finalTxt.trim()); };
    rec.onerror = function () { listening = false; mic.classList.remove('rec'); };
    rec.onresult = function (e) { var t = ''; for (var i = 0; i < e.results.length; i++) t += e.results[i][0].transcript; input.value = t; autoGrow(); finalTxt = t; };
  } else if (mic) { mic.style.display = 'none'; }

  // Menü fotoğrafı ekle → ürünleri çıkarıp ekler
  var clip = document.getElementById('aiClip');
  var imgInput = document.getElementById('aiImg');
  if (clip && imgInput) {
    clip.addEventListener('click', function () { imgInput.click(); });
    imgInput.addEventListener('change', function () {
      var f = imgInput.files && imgInput.files[0];
      if (!f) return;
      if (f.size > 7 * 1024 * 1024) { addMsg('ai', 'Fotoğraf çok büyük (en fazla ~7 MB). Daha küçük bir fotoğraf deneyin.'); imgInput.value = ''; return; }
      var r = new FileReader();
      r.onload = function () { send('📷 Menü fotoğrafı gönderdim, ürünleri ekler misin?', r.result); imgInput.value = ''; };
      r.readAsDataURL(f);
    });
  }
})();
</script>
<?php require VIEW_DIR . '/panel/_foot.php'; ?>
