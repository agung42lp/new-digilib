{{-- Widget Chatbot Perpustakaan — disisipkan otomatis oleh InjectChatbotWidget. Mandiri: tanpa Bootstrap/jQuery. --}}
<div id="cbw-root" style="--cbw-accent: {{ config('chatbot.accent', '#0a7f8c') }}">
<style>
#cbw-root{--cbw-bg:#fbfaf7;--cbw-fg:#0e2229;--cbw-mut:#4f6670;--cbw-line:#d6e8ec;--cbw-bot:#fff;--cbw-soft:#e3f6f8;--cbw-deep:#08616d;font-family:'DM Sans',system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;font-size:14px;line-height:1.5}
#cbw-root *{box-sizing:border-box}
#cbw-root button{font-family:inherit}

/* ── tombol melayang ── */
#cbw-fab{position:fixed;right:18px;bottom:calc(18px + env(safe-area-inset-bottom,0px));height:54px;padding:0 6px;border-radius:99px;border:0;background:linear-gradient(135deg,var(--cbw-deep),var(--cbw-accent));color:#fff;cursor:pointer;box-shadow:0 10px 28px rgba(8,97,109,.38),inset 0 1px 0 rgba(255,255,255,.18);z-index:1050;display:flex;align-items:center;gap:0;transition:transform .2s,box-shadow .2s}
#cbw-fab:hover{transform:translateY(-2px);box-shadow:0 14px 32px rgba(8,97,109,.45),inset 0 1px 0 rgba(255,255,255,.18)}
#cbw-fab .ic{width:42px;height:42px;border-radius:50%;background:rgba(255,255,255,.14);display:flex;align-items:center;justify-content:center;flex-shrink:0;position:relative}
#cbw-fab .ic::after{content:'';position:absolute;inset:-4px;border-radius:50%;border:2px solid rgba(105,223,232,.7);animation:cbwPulse 2.4s ease-out 3}
#cbw-fab .lb{font-family:'Syne',system-ui,sans-serif;font-weight:700;font-size:12px;letter-spacing:.02em;max-width:150px;overflow:hidden;white-space:nowrap;padding:0 14px 0 10px;transition:max-width .35s ease,padding .35s ease,opacity .25s}
#cbw-fab.mini .lb{max-width:0;padding:0;opacity:0}
@keyframes cbwPulse{0%{transform:scale(.9);opacity:1}100%{transform:scale(1.5);opacity:0}}

/* ── panel ── */
#cbw-panel{position:fixed;right:18px;bottom:calc(84px + env(safe-area-inset-bottom,0px));width:392px;max-width:calc(100vw - 16px);height:min(620px,calc(100vh - 112px));background:var(--cbw-bg);color:var(--cbw-fg);border:1px solid var(--cbw-line);border-radius:22px;box-shadow:0 24px 60px rgba(8,97,109,.28),0 2px 8px rgba(0,0,0,.06);z-index:1051;display:flex;flex-direction:column;overflow:hidden;transform-origin:100% 100%;animation:cbwIn .26s cubic-bezier(.2,.85,.25,1)}
#cbw-panel[hidden]{display:none}
@keyframes cbwIn{from{opacity:0;transform:translateY(14px) scale(.96)}to{opacity:1;transform:none}}
@media (max-width:640px){#cbw-fab{right:12px;bottom:calc(12px + env(safe-area-inset-bottom,0px));height:50px;padding:0 4px}#cbw-fab .ic{width:42px;height:42px}#cbw-fab .lb{max-width:0;padding:0;opacity:0}}
@media (max-width:480px){#cbw-panel{left:8px;right:8px;width:auto;bottom:calc(80px + env(safe-area-inset-bottom,0px));height:min(80vh,640px)}}

/* ── header ── */
.cbw-head{position:relative;background:linear-gradient(135deg,var(--cbw-deep) 0%,var(--cbw-accent) 120%);color:#fff;padding:16px 16px 18px;display:flex;align-items:center;justify-content:space-between;gap:10px;overflow:hidden}
.cbw-head::after{content:'';position:absolute;right:-30px;top:-50px;width:150px;height:150px;border-radius:50%;background:rgba(255,255,255,.07);pointer-events:none}
.cbw-who{display:flex;align-items:center;gap:11px;position:relative;z-index:1;min-width:0}
.cbw-ava{width:40px;height:40px;border-radius:13px;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.22);display:flex;align-items:center;justify-content:center;flex-shrink:0}
.cbw-head strong{display:block;font-family:'Instrument Serif',Georgia,serif;font-weight:400;font-size:19px;letter-spacing:-.01em;line-height:1.1}
.cbw-head small{display:flex;align-items:center;gap:6px;opacity:.82;font-size:11.5px;margin-top:3px}
.cbw-head small i{width:7px;height:7px;border-radius:50%;background:#69dfe8;box-shadow:0 0 0 3px rgba(105,223,232,.25)}
.cbw-tools{display:flex;gap:6px;position:relative;z-index:1}
.cbw-head button{background:rgba(255,255,255,.14);border:0;color:#fff;width:32px;height:32px;border-radius:10px;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background .15s}
.cbw-head button:hover{background:rgba(255,255,255,.28)}

/* ── percakapan ── */
#cbw-log{flex:1;overflow-y:auto;padding:16px 14px 6px;display:flex;flex-direction:column;gap:10px;scroll-behavior:smooth;background:radial-gradient(circle at 100% 0,var(--cbw-soft),transparent 55%)}
#cbw-log::-webkit-scrollbar{width:6px}#cbw-log::-webkit-scrollbar-thumb{background:var(--cbw-line);border-radius:6px}
.cbw-row,.cbw-hero,.cbw-user{flex-shrink:0}
.cbw-row{display:flex;align-items:flex-end;gap:8px;animation:cbwUp .28s ease both}
.cbw-mini{width:26px;height:26px;border-radius:9px;background:var(--cbw-accent);color:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-bottom:2px}
.cbw-msg{max-width:84%;padding:10px 13px;border-radius:16px;word-wrap:break-word;overflow-wrap:anywhere}
.cbw-user{align-self:flex-end;background:linear-gradient(135deg,var(--cbw-accent),#076671);color:#fff;border-bottom-right-radius:5px;box-shadow:0 4px 12px rgba(10,127,140,.22);animation:cbwUp .28s ease both}
.cbw-bot{background:var(--cbw-bot);border:1px solid var(--cbw-line);border-bottom-left-radius:5px;box-shadow:0 1px 2px rgba(14,34,41,.04)}
.cbw-degraded{border-left:3px solid #e0a020}
.cbw-ln{display:inline;animation:cbwFade .5s ease both}
.cbw-typing{display:flex;gap:4px;align-items:center;padding:13px 14px}
.cbw-typing span{display:inline-block;width:6px;height:6px;border-radius:50%;background:var(--cbw-accent);opacity:.4;animation:cbwb 1s infinite}
.cbw-typing span:nth-child(2){animation-delay:.15s}.cbw-typing span:nth-child(3){animation-delay:.3s}
@keyframes cbwb{0%,60%,100%{transform:translateY(0);opacity:.35}30%{transform:translateY(-4px);opacity:1}}
@keyframes cbwUp{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:none}}
@keyframes cbwFade{from{opacity:0}to{opacity:1}}

/* ── sambutan ── */
.cbw-hero{padding:18px 6px 6px;animation:cbwUp .35s ease both}
.cbw-hero .big{width:50px;height:50px;border-radius:16px;background:linear-gradient(135deg,var(--cbw-deep),var(--cbw-accent));color:#fff;display:flex;align-items:center;justify-content:center;box-shadow:0 8px 20px rgba(10,127,140,.3);margin-bottom:14px}
.cbw-hero h3{font-family:'Instrument Serif',Georgia,serif;font-weight:400;font-size:27px;line-height:1.08;letter-spacing:-.02em;margin:0 0 6px}
.cbw-hero h3 em{color:var(--cbw-accent)}
.cbw-hero p{margin:0;color:var(--cbw-mut);font-size:13px}

/* ── kartu buku ── */
.cbw-cards{display:flex;flex-shrink:0;gap:10px;overflow-x:auto;padding:8px 2px 12px 36px;margin-right:-14px;scroll-snap-type:x proximity;animation:cbwUp .35s ease both}
.cbw-cards::-webkit-scrollbar{height:0}
.cbw-card{flex:0 0 148px;scroll-snap-align:start;background:var(--cbw-bot);border:1px solid var(--cbw-line);border-radius:14px;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 2px 8px rgba(14,34,41,.06);transition:transform .2s,box-shadow .2s}
.cbw-card:hover{transform:translateY(-3px);box-shadow:0 10px 22px rgba(14,34,41,.12)}
.cbw-cover{width:100%;aspect-ratio:2/2.5;object-fit:cover;background:var(--cbw-soft);display:block}
.cbw-ci{padding:9px 10px 10px;display:flex;flex-direction:column;gap:3px;flex:1}
.cbw-ct{font-weight:600;font-size:12.5px;line-height:1.3;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.cbw-ca{color:var(--cbw-mut);font-size:11.5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.cbw-meta{display:flex;gap:6px;align-items:center;font-size:11px;color:var(--cbw-mut);margin:3px 0 5px}
.cbw-meta b{color:#d99a1d;font-weight:400}
.cbw-badge{padding:1px 8px;border-radius:99px;font-weight:600;font-size:10.5px}
.cbw-badge.ok{background:var(--cbw-soft);color:#076671}.cbw-badge.no{background:#fdecea;color:#a1291c}
.cbw-actions{display:flex;gap:6px;margin-top:auto}
.cbw-actions a{flex:1;text-align:center;padding:6px 0;border-radius:9px;border:1px solid var(--cbw-line);color:var(--cbw-fg);text-decoration:none;font-size:11.5px;font-weight:600;transition:background .15s}
.cbw-actions a:hover{background:var(--cbw-soft)}
.cbw-actions a.p{background:var(--cbw-accent);border-color:var(--cbw-accent);color:#fff}
.cbw-actions a.p:hover{background:#076671}

/* ── saran cepat ── */
#cbw-chips{padding:4px 14px 10px;display:grid;grid-template-columns:1fr 1fr;gap:8px}
#cbw-chips[hidden]{display:none}
#cbw-chips button{display:flex;align-items:center;gap:9px;text-align:left;border:1px solid var(--cbw-line);color:var(--cbw-fg);background:var(--cbw-bot);border-radius:13px;padding:10px 11px;font-size:12.5px;font-weight:500;line-height:1.25;cursor:pointer;transition:transform .15s,border-color .15s,box-shadow .15s}
#cbw-chips button:hover{transform:translateY(-2px);border-color:var(--cbw-accent);box-shadow:0 6px 14px rgba(10,127,140,.14)}
#cbw-chips .ci{width:28px;height:28px;border-radius:9px;background:var(--cbw-soft);color:var(--cbw-accent);display:flex;align-items:center;justify-content:center;flex-shrink:0}

/* ── input ── */
#cbw-form{display:flex;gap:8px;padding:10px 12px 6px;background:var(--cbw-bg)}
#cbw-input{flex:1;min-width:0;border:1px solid var(--cbw-line);background:#fff;color:var(--cbw-fg);border-radius:99px;padding:11px 16px;font-size:14px;font-family:inherit;outline:none;transition:border-color .15s,box-shadow .15s}
#cbw-input:focus{border-color:var(--cbw-accent);box-shadow:0 0 0 3px rgba(10,127,140,.14)}
#cbw-send{border:0;background:var(--cbw-accent);color:#fff;width:42px;height:42px;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:transform .15s,background .15s}
#cbw-send:hover{background:#076671;transform:scale(1.06)}
#cbw-send:disabled{opacity:.45;cursor:default;transform:none}
.cbw-note{font-size:10.5px;color:var(--cbw-mut);text-align:center;padding:2px 12px 10px;background:var(--cbw-bg)}
@media (prefers-reduced-motion:reduce){.cbw-row,.cbw-user,.cbw-cards,.cbw-hero{animation:cbwFade .3s ease both}#cbw-fab .ic::after{animation:none}}
@media print{#cbw-root{display:none}}
</style>

<button id="cbw-fab" type="button" aria-label="Buka asisten perpustakaan" aria-expanded="false">
  <span class="ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 4h6a4 4 0 0 1 4 4v13a3 3 0 0 0-3-3H2z"/><path d="M22 4h-6a4 4 0 0 0-4 4v13a3 3 0 0 1 3-3h7z"/></svg></span>
  <span class="lb">Tanya Asisten</span>
</button>

<section id="cbw-panel" role="dialog" aria-label="Asisten Perpus" hidden>
  <div class="cbw-head">
    <div class="cbw-who">
      <div class="cbw-ava"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 4h6a4 4 0 0 1 4 4v13a3 3 0 0 0-3-3H2z"/><path d="M22 4h-6a4 4 0 0 0-4 4v13a3 3 0 0 1 3-3h7z"/></svg></div>
      <div><strong>Asisten Perpus</strong><small><i></i>Tanya buku, pinjaman &amp; denda</small></div>
    </div>
    <div class="cbw-tools">
      <button id="cbw-clear" type="button" title="Hapus percakapan" aria-label="Hapus percakapan"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg></button>
      <button id="cbw-close" type="button" title="Tutup" aria-label="Tutup"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    </div>
  </div>
  <div id="cbw-log" aria-live="polite"></div>
  <div id="cbw-chips"></div>
  <form id="cbw-form" autocomplete="off">
    <input id="cbw-input" type="text" maxlength="500" placeholder="Tulis pertanyaanmu…" aria-label="Pesan">
    <button id="cbw-send" type="submit" aria-label="Kirim"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg></button>
  </form>
  <div class="cbw-note">Dijawab AI. Bisa keliru, cek kembali info penting.</div>
</section>

<script>
(function () {
  var root = document.getElementById('cbw-root');
  if (!root || root.dataset.ready) return;
  root.dataset.ready = '1';

  var CFG = {
    csrf: @json(csrf_token()),
    msg:  @json(route('chatbot.message')),
    hist: @json(route('chatbot.history')),
    staff: @json((bool) $isStaff),
    first: @json($first)
  };

  var IC = {
    star:   '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>',
    list:   '<line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><circle cx="3.5" cy="6" r="1"/><circle cx="3.5" cy="12" r="1"/><circle cx="3.5" cy="18" r="1"/>',
    shield: '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
    search: '<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
    clock:  '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
    inbox:  '<polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/>',
    trend:  '<polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>',
    box:    '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>'
  };
  function svg(name, s) {
    return '<svg width="' + s + '" height="' + s + '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + IC[name] + '</svg>';
  }
  var BOOK = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 4h6a4 4 0 0 1 4 4v13a3 3 0 0 0-3-3H2z"/><path d="M22 4h-6a4 4 0 0 0-4 4v13a3 3 0 0 1 3-3h7z"/></svg>';
  var BOOK_L = BOOK.replace(/14/g, '24');

  var CHIPS = CFG.staff
    ? [['Siapa yang telat balikin?', 'clock'], ['Permintaan yang menunggu', 'inbox'], ['Buku terlaris bulan ini', 'trend'], ['Stok menipis', 'box']]
    : [['Rekomendasi buat aku', 'star'], ['Pinjaman saya', 'list'], ['Aturan & denda', 'shield'], ['Cari buku novel', 'search']];
  var SUB = CFG.staff
    ? 'Aku bisa bantu ringkasan operasional perpustakaan. Mau lihat apa?'
    : 'Aku bisa carikan buku, kasih rekomendasi, cek status pinjamanmu, atau jelaskan aturan dan denda.';

  var $ = function (id) { return document.getElementById(id); };
  var fab = $('cbw-fab'), panel = $('cbw-panel'), log = $('cbw-log'), chips = $('cbw-chips'),
      form = $('cbw-form'), input = $('cbw-input'), send = $('cbw-send');
  var loaded = false, busy = false;

  // label tombol melayang: tampil sebentar lalu mengecil
  var seen = false;
  try { seen = sessionStorage.getItem('cbwSeen') === '1'; } catch (e) {}
  if (seen) { fab.classList.add('mini'); }
  else { setTimeout(function () { fab.classList.add('mini'); try { sessionStorage.setItem('cbwSeen', '1'); } catch (e) {} }, 6000); }

  function esc(s) {
    return String(s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }
  function fmt(t, animate) {
    var h = esc(t).replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
    h = h.replace(/^\s*[-*]\s+/gm, '• ');
    var lines = h.split('\n');
    if (animate) {
      lines = lines.map(function (l, i) { return '<span class="cbw-ln" style="animation-delay:' + Math.min(i * 90, 900) + 'ms">' + l + '</span>'; });
    }
    return lines.join('<br>');
  }
  function safeUrl(u) { return /^(https?:)?\/\//i.test(u || '') || /^\//.test(u || '') ? u : '#'; }
  function toBottom() { log.scrollTop = log.scrollHeight; }

  function addMsg(role, text, animate) {
    var d = document.createElement('div');
    d.className = 'cbw-msg cbw-' + role;
    d.innerHTML = fmt(text, animate);
    if (role === 'bot') {
      var row = document.createElement('div');
      row.className = 'cbw-row';
      row.innerHTML = '<div class="cbw-mini">' + BOOK + '</div>';
      row.appendChild(d);
      log.appendChild(row);
    } else {
      log.appendChild(d);
    }
    toBottom();
    return d;
  }
  function addCards(cards) {
    if (!cards || !cards.length) return;
    var wrap = document.createElement('div');
    wrap.className = 'cbw-cards';
    cards.forEach(function (c) {
      var el = document.createElement('div');
      el.className = 'cbw-card';
      var stock = c.stock > 0 ? '<span class="cbw-badge ok">Stok ' + esc(c.stock) + '</span>' : '<span class="cbw-badge no">Habis</span>';
      var rate = c.rating ? '<span><b>★</b> ' + esc(c.rating) + '</span>' : '';
      el.innerHTML =
        '<img class="cbw-cover" loading="lazy" alt="" src="' + esc(safeUrl(c.cover)) + '" onerror="this.style.visibility=\'hidden\'">' +
        '<div class="cbw-ci"><div class="cbw-ct">' + esc(c.title) + '</div>' +
        '<div class="cbw-ca">' + esc(c.author || '') + '</div>' +
        '<div class="cbw-meta">' + stock + rate + '</div>' +
        '<div class="cbw-actions"><a href="' + esc(safeUrl(c.url)) + '">Detail</a>' +
        (c.borrow_url ? '<a class="p" href="' + esc(safeUrl(c.borrow_url)) + '">Pinjam</a>' : '') + '</div></div>';
      wrap.appendChild(el);
    });
    log.appendChild(wrap); toBottom();
    wrap.querySelectorAll('img').forEach(function (im) { im.addEventListener('load', toBottom); });
    setTimeout(toBottom, 350);
  }
  function typing() {
    var row = document.createElement('div');
    row.className = 'cbw-row';
    row.innerHTML = '<div class="cbw-mini">' + BOOK + '</div><div class="cbw-msg cbw-bot cbw-typing"><span></span><span></span><span></span></div>';
    log.appendChild(row); toBottom();
    return row;
  }
  function renderChips() {
    chips.innerHTML = '';
    CHIPS.forEach(function (c) {
      var b = document.createElement('button');
      b.type = 'button';
      b.innerHTML = '<span class="ci">' + svg(c[1], 15) + '</span><span>' + esc(c[0]) + '</span>';
      b.addEventListener('click', function () { ask(c[0]); });
      chips.appendChild(b);
    });
    chips.hidden = false;
  }
  function welcome() {
    log.innerHTML = '';
    var h = document.createElement('div');
    h.className = 'cbw-hero';
    h.innerHTML = '<div class="big">' + BOOK_L + '</div><h3>Halo, <em>' + esc(CFG.first) + '</em>.<br>Mau cari bacaan apa?</h3><p>' + esc(SUB) + '</p>';
    log.appendChild(h);
    renderChips();
  }

  function loadHistory() {
    if (loaded) return; loaded = true;
    fetch(CFG.hist, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
      .then(function (r) { return r.ok ? r.json() : { messages: [] }; })
      .then(function (j) {
        var ms = (j && j.messages) || [];
        if (!ms.length) { welcome(); return; }
        log.innerHTML = '';
        ms.forEach(function (m) {
          addMsg(m.role === 'user' ? 'user' : 'bot', m.content, false);
          if (m.role !== 'user') addCards(m.cards);
        });
        chips.hidden = true;
      })
      .catch(function () { welcome(); });
  }

  function ask(text) {
    text = (text || '').trim();
    if (busy || !text) return;
    busy = true; send.disabled = true; input.value = '';
    chips.hidden = true;
    var hero = log.querySelector('.cbw-hero'); if (hero) hero.remove();
    addMsg('user', text);
    var t = typing();
    fetch(CFG.msg, {
      method: 'POST', credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CFG.csrf, 'X-Requested-With': 'XMLHttpRequest' },
      body: JSON.stringify({ message: text })
    })
      .then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) { return { ok: r.ok, status: r.status, j: j }; }); })
      .then(function (x) {
        t.remove();
        if (x.ok) {
          var m = addMsg('bot', x.j.reply, true);
          if (x.j.degraded) m.classList.add('cbw-degraded');
          addCards(x.j.cards);
        } else if (x.status === 419) {
          addMsg('bot', 'Sesi habis. Muat ulang halaman lalu coba lagi ya.', true);
        } else {
          addMsg('bot', (x.j && x.j.message) || 'Maaf, ada gangguan. Coba lagi ya.', true);
        }
      })
      .catch(function () { t.remove(); addMsg('bot', 'Tidak bisa terhubung ke server. Periksa koneksimu.', true); })
      .then(function () { busy = false; send.disabled = false; input.focus(); });
  }

  function open(v) {
    panel.hidden = !v;
    fab.setAttribute('aria-expanded', v ? 'true' : 'false');
    if (v) { fab.classList.add('mini'); loadHistory(); setTimeout(function () { input.focus(); toBottom(); }, 30); }
  }
  fab.addEventListener('click', function () { open(panel.hidden); });
  $('cbw-close').addEventListener('click', function () { open(false); fab.focus(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !panel.hidden) open(false); });
  form.addEventListener('submit', function (e) { e.preventDefault(); ask(input.value); });
  $('cbw-clear').addEventListener('click', function () {
    if (!confirm('Hapus semua percakapan dengan asisten?')) return;
    fetch(CFG.hist, { method: 'DELETE', credentials: 'same-origin', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CFG.csrf, 'X-Requested-With': 'XMLHttpRequest' } })
      .then(function () { welcome(); });
  });
})();
</script>
</div>
