<?php /* Zetan tasarım sistemi (Teklifcim'den) — terracotta uyarlaması. Login vb. bağımsız sayfalar için ortak stil. */ ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@700;800&family=Outfit:wght@300;400;500;600;700;800&family=Caveat:wght@500;700&display=swap" rel="stylesheet">
<script defer src="https://unpkg.com/lucide@0.462.0/dist/umd/lucide.min.js" onload="lucide.createIcons()"></script>
<style>
  :root {
    --p: 194 65 12;        /* terracotta #c2410c */
    --p-dark: 124 45 18;   /* #7c2d12 */
    --p-soft: 251 146 60;  /* #fb923c */
    --sec: 102 112 120;
    --danger: 220 60 60;
    --app-dark: 50 49 58;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body {
    font-family: 'Outfit', system-ui, sans-serif;
    background: #faf9f7;
    color: rgb(var(--app-dark));
    min-height: 100vh;
    -webkit-font-smoothing: antialiased;
  }
  html.dark body { background: #1f2128; color: #fff; }

  .backdrop-mesh { position: fixed; inset: 0; pointer-events: none; z-index: 0; overflow: hidden; }
  .backdrop-mesh::before, .backdrop-mesh::after, .backdrop-mesh .b3 {
    content: ''; position: absolute; border-radius: 50%; filter: blur(100px); opacity: .3;
  }
  .backdrop-mesh::before { width: 520px; height: 520px; background: radial-gradient(circle, rgb(var(--p)) 0%, transparent 65%); top: -120px; left: -100px; animation: mesh 28s ease-in-out infinite; }
  .backdrop-mesh::after { width: 580px; height: 580px; background: radial-gradient(circle, rgb(var(--p-soft)) 0%, transparent 65%); bottom: -180px; right: -120px; animation: mesh 34s ease-in-out infinite reverse; opacity: .22; }
  .backdrop-mesh .b3 { width: 460px; height: 460px; background: radial-gradient(circle, rgb(var(--p-soft)) 0%, transparent 65%); top: 50%; left: 30%; animation: mesh 32s ease-in-out infinite; opacity: .1; }
  html.dark .backdrop-mesh::before { opacity: .16; }
  html.dark .backdrop-mesh::after { opacity: .1; }
  @keyframes mesh { 0%,100% { transform: translate(0,0) scale(1); } 33% { transform: translate(40px,-30px) scale(1.06); } 66% { transform: translate(-30px,25px) scale(.96); } }

  .glass-card { background: rgba(255,255,255,.85); backdrop-filter: blur(24px) saturate(160%); -webkit-backdrop-filter: blur(24px) saturate(160%); border: 1px solid rgb(var(--p) / .1); border-radius: 1.5rem; box-shadow: 0 20px 60px -10px rgb(var(--p) / .16); }
  html.dark .glass-card { background: rgba(40,42,49,.8); border-color: rgba(255,255,255,.06); }

  .field-wrap { position: relative; border-radius: 1rem; transition: border-color .2s, box-shadow .2s, background .2s; border: 1px solid rgb(var(--p) / .16); background: rgba(255,255,255,.7); }
  .field-wrap:focus-within { border-color: rgb(var(--p) / .7); box-shadow: 0 0 0 4px rgb(var(--p) / .12); background: rgba(255,255,255,.95); }
  html.dark .field-wrap { background: rgba(40,43,55,.55); border-color: rgba(255,255,255,.06); }
  html.dark .field-wrap:focus-within { background: rgba(40,43,55,.8); border-color: rgb(var(--p) / .65); }
  .float-input { width: 100%; background: transparent; outline: none; border: 0; padding: 22px 44px 8px 44px; font-size: 15px; color: #1f2128; font-family: inherit; }
  html.dark .float-input { color: #fff; }
  .float-input + label { position: absolute; left: 44px; top: 50%; transform: translateY(-50%); pointer-events: none; font-size: 14px; color: rgb(var(--sec)); transition: all .2s cubic-bezier(.4,0,.2,1); }
  .float-input:focus + label, .float-input:not(:placeholder-shown) + label { top: 12px; transform: translateY(0); font-size: 11px; color: rgb(var(--p)); font-weight: 600; }
  .field-wrap > .ic { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: rgb(var(--sec)); pointer-events: none; }
  .eye-btn { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: none; border: 0; cursor: pointer; color: rgb(var(--sec)); display: flex; }
  .eye-btn svg { width: 16px; height: 16px; }

  .btn-primary { background: linear-gradient(135deg, rgb(var(--p)) 0%, rgb(var(--p-dark)) 100%); color: #fff; box-shadow: rgb(var(--p) / .35) 0 10px 30px -8px, inset 0 1px 0 rgba(255,255,255,.18); border: 0; cursor: pointer; font-family: inherit; }
  .btn-primary:hover { box-shadow: rgb(var(--p) / .45) 0 16px 40px -8px, inset 0 1px 0 rgba(255,255,255,.18); }
  .lift { transition: transform .2s cubic-bezier(.34,1.56,.64,1), box-shadow .3s; }
  .lift:hover { transform: translateY(-2px); }
  .lift:active { transform: translateY(0) scale(.98); }

  .hand-accent { background-image: linear-gradient(transparent 65%, rgb(var(--p) / .3) 65%); }
  .beta-pill { background: linear-gradient(135deg, rgb(var(--p) / .14), rgb(var(--p-soft) / .16)); color: rgb(var(--p)); border: 1px solid rgb(var(--p) / .22); font-size: 10px; font-weight: 700; letter-spacing: .08em; padding: 2px 8px; border-radius: 999px; }
  .trust-item { display: inline-flex; align-items: center; gap: 6px; color: rgb(var(--sec)); font-size: 13px; font-weight: 500; }
  .trust-item .check { width: 16px; height: 16px; border-radius: 50%; background: rgb(var(--p) / .12); color: rgb(var(--p)); display: grid; place-items: center; }
  .trust-item .check svg { width: 10px; height: 10px; }
  .deco-ring { position: absolute; border: 1.5px dashed rgb(var(--p) / .25); border-radius: 50%; animation: float 8s ease-in-out infinite; }
  @keyframes float { 0%,100% { transform: translateY(0) rotate(0deg); } 50% { transform: translateY(-16px) rotate(4deg); } }
  .animate-slide-up { animation: slideUp .5s cubic-bezier(.16,1,.3,1) both; }
  @keyframes slideUp { from { opacity: 0; transform: translateY(22px); } to { opacity: 1; transform: none; } }
  .err-box { margin-bottom: 16px; padding: 12px 16px; border-radius: .85rem; background: rgb(var(--danger) / .1); color: rgb(var(--danger)); font-size: 14px; border: 1px solid rgb(var(--danger) / .2); }
  .muted { color: rgb(var(--sec)); }
  html.dark .muted { color: #b2bdc8; }
  @media (prefers-reduced-motion: reduce) { * { animation: none !important; transition: none !important; } }
</style>
<script>(function(){try{if(localStorage.theme==='dark')document.documentElement.classList.add('dark')}catch(e){}})();</script>
