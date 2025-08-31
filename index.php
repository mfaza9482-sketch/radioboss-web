<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Hits Unikom Radio </title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
:root{
  --accent:#ff9900;
  --bg-dark:#0b0b0c;
  --card:rgba(255,255,255,0.04);
  --muted:#9aa6b2;
  --text:#eef2f7;
  --glass-blur:12px;
}

/* Base */
*{box-sizing:border-box}
html,body{height:100%}
body{
  margin:0;
  font-family:'Inter',system-ui,-apple-system,Segoe UI,Roboto,"Helvetica Neue",Arial;
  background:linear-gradient(180deg,#060708 0%, #0f1720 100%);
  color:var(--text);
  display:flex;
  align-items:center;
  justify-content:center;
  padding:28px;
  transition:background .35s ease,color .35s ease;
  overflow:hidden;
}

/* background photo (big, blurred) */
.bg-photo{
  position:fixed;
  inset:0;
  z-index:-2;
  background-image: url('https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?q=80&w=1920&auto=format&fit=crop');
  background-size:cover;
  background-position:center;
  filter: saturate(.7);
  transform:scale(1.04);
}
.bg-overlay{
  position:fixed;
  inset:0;
  z-index:-1;
  background:linear-gradient(180deg, rgba(6,7,8,0.6), rgba(10,12,14,0.75));
  backdrop-filter: blur(6px);
}

/* container card */
.app {
  width:100%;
  max-width:1100px;
  display:grid;
  grid-template-columns: 420px 1fr;
  gap:28px;
  align-items:center;
  padding:34px;
  border-radius:20px;
  background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
  box-shadow: 0 30px 80px rgba(2,6,23,0.6);
  backdrop-filter: blur(var(--glass-blur));
}

/* left column (cover + controls) */
.left {
  display:flex;
  flex-direction:column;
  gap:18px;
  align-items:center;
  text-align:center;
}

/* circular cover */
.cover {
  width:320px;
  height:320px;
  border-radius:50%;
  overflow:hidden;
  display:flex;
  align-items:center;
  justify-content:center;
  background:linear-gradient(135deg,var(--accent) 0%, rgba(0,0,0,0.2) 60%);
  box-shadow: 0 14px 40px rgba(0,0,0,0.6), 0 6px 18px rgba(255,153,0,0.06) inset;
  position:relative;
}
.cover img {
  width:100%;
  height:100%;
  object-fit:cover;
  display:block;
  transform:scale(1.02);
  transition: transform .9s cubic-bezier(.2,.9,.2,1);
}
.cover.loading img{ filter:grayscale(.6) blur(2px) ; transform:scale(1); }

/* small accent ring */
.cover::after{
  content:'';
  position:absolute;
  inset:8px;
  border-radius:50%;
  box-shadow: 0 0 0 6px rgba(255,153,0,0.04);
  pointer-events:none;
}

/* Now playing text + animations */
.now {
  font-weight:600;
  font-size:16px;
  color:var(--muted);
}
.title {
  font-size:20px;
  font-weight:700;
  margin-top:6px;
  min-height:52px;
  transition:opacity .45s ease;
}
.title.fade { opacity:0; transform: translateY(6px); }

/* live badge */
.badge {
  display:inline-block;
  margin-top:10px;
  padding:8px 16px;
  border-radius:999px;
  font-weight:700;
  letter-spacing:.4px;
  background:rgba(255,255,255,0.06);
  color:var(--muted);
}
.badge.live {
  background:var(--accent);
  color:#0b0b0b;
  box-shadow: 0 6px 24px rgba(255,153,0,0.18);
}

/* audio controls card */
.controls {
  width:100%;
  max-width:420px;
  background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
  padding:14px;
  border-radius:14px;
  box-shadow: 0 8px 30px rgba(2,6,23,0.45);
  display:flex;
  flex-direction:column;
  gap:12px;
  align-items:center;
}

/* right column info + nav */
.right {
  padding:8px 6px;
}

/* top nav simple */
.topbar {
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:12px;
  margin-bottom:18px;
}
.brand { font-weight:800; font-size:18px; color:var(--accent); letter-spacing:.6px; }
.navlinks { display:flex; gap:10px; align-items:center; }
.navlinks a { color:var(--muted); text-decoration:none; padding:8px 14px; border-radius:999px; font-size:14px; }
.navlinks a:hover { color:var(--text); background: rgba(255,255,255,0.02); }

/* feature cards row */
.cards {
  display:flex;
  gap:12px;
  margin-top:12px;
  flex-wrap:wrap;
}
.card {
  background: rgba(255,255,255,0.02);
  padding:12px;
  border-radius:12px;
  min-width:170px;
  flex:1 1 180px;
  box-shadow: 0 8px 30px rgba(2,6,23,0.35);
}
.card h4{ margin:0 0 6px 0; font-size:15px; }
.card p{ margin:0; color:var(--muted); font-size:13px; }

/* misc */
.small{ font-size:13px; color:var(--muted) }
.footer { margin-top:18px; font-size:12px; color:var(--muted) }

/* toggle */
.toggle {
  background:transparent;
  border:1px solid rgba(255,255,255,0.06);
  color:var(--text);
  padding:8px 12px;
  border-radius:999px;
  cursor:pointer;
  font-weight:600;
}

/* light mode adjustments */
body.light{
  color:#0f1720;
  background: linear-gradient(180deg,#f6f7f9,#eef3fb);
}
body.light .bg-overlay{ background: linear-gradient(180deg, rgba(255,255,255,0.75), rgba(245,245,248,0.9)); backdrop-filter: blur(2px) }
body.light .app{ background: linear-gradient(180deg, rgba(255,255,255,0.9), rgba(255,255,255,0.86)); box-shadow: 0 18px 45px rgba(10,20,40,0.06) }
body.light .card, body.light .controls { background: #fff; color:#111 }
body.light .navlinks a{ color:#4b5563 }
body.light .title{ color:#111 }
body.light .small{ color:#6b7280 }

/* responsive */
@media (max-width:980px){
  .app{ grid-template-columns: 1fr; padding:22px; gap:18px; }
  .cover{ width:260px;height:260px }
}
</style>
</head>
<body>
  <div class="bg-photo" aria-hidden="true"></div>
  <div class="bg-overlay" aria-hidden="true"></div>

  <main class="app" role="main" aria-label="RadioKU Player">
    <!-- LEFT: Cover + controls -->
    <section class="left" aria-live="polite">
      <div class="cover loading" id="coverWrap">
        <img id="coverImg" src="" alt="Cover art / Radio visual">
      </div>

      <div class="now">Now Playing</div>
      <div id="title" class="title">Memuat...</div>
      <div id="badge" class="badge">Memuat...</div>

      <div class="controls" aria-hidden="false">
        <audio id="player" controls autoplay preload="none">
          <source src="http://78.129.237.51:23479/stream" type="audio/mpeg">
          Browser Anda tidak mendukung audio.
        </audio>
        <div class="small">Radio <span id="mount">Live Streaming</span></div>
      </div>
    </section>

    <!-- RIGHT: Nav + info -->
    <aside class="right">
      <div class="topbar">
        <div class="brand">Hits Unikom Radio </div>
        <div style="display:flex;gap:8px;align-items:center">
          <nav class="navlinks" aria-label="Main navigation">
            <a href="#">Home</a>
            <a href="#">Tracks</a>
            <a href="#">About</a>
          </nav>
          <button id="themeBtn" class="toggle" aria-pressed="false" title="Toggle light / dark">Light</button>
        </div>
      </div>

      <div class="cards" aria-hidden="false">
        <div class="card">
          <h4>Profile Station</h4>
          <p id="stationName">Hits Unikom Radio</p>
        </div>
        <div class="card">
          <h4>Listeners</h4>
          <p id="listeners">-</p>
        </div>
        <div class="card">
          <h4>Genre</h4>
          <p id="genre">Various</p>
        </div>
      </div>

      <div style="margin-top:18px">
        <div class="card">
          <h4>About</h4>
          <p class="small">Hits Unikom Radio adalah radio anak muda terpopuler di Bandung, berlokasi di Jalan Dipatiukur No.103 dengan frekuensi 103.9 FM. Sebelumnya dikenal sebagai HITS RADIO, stasiun ini diakuisisi oleh Universitas Komputer Indonesia pada tahun 2018 dan berganti nama.

Programnya dirancang untuk anak muda Bandung, menampilkan topik viral dalam pendidikan, teknologi, seni, olahraga, fashion, dan makanan. Hits Unikom Radio dapat didengar melalui FM, streaming internet, YouTube, Instagram, Twitter, dan Facebook, memastikan informasi terkini selalu tersedia di mana saja.</p>
        </div>
      </div>

      <div class="footer">© 2025 Hits Unikom Radio </div>
    </aside>
  </main>

<script>
/*
  Behavior:
  - Polls get_status.php for JSON { current_song, artist, title, is_live, cover, listeners, mount }
  - Fade animation when song changes
  - If cover image provided, show; otherwise use blurred fallback
  - Light/Dark toggle saved in localStorage
*/

const titleEl = document.getElementById('title');
const badgeEl = document.getElementById('badge');
const coverImg = document.getElementById('coverImg');
const coverWrap = document.getElementById('coverWrap');
const listenersEl = document.getElementById('listeners');
const stationEl = document.getElementById('stationName');
const mountEl = document.getElementById('mount');
const themeBtn = document.getElementById('themeBtn');

let lastSong = '';
let fadeTimeout = null;

function setTheme(mode){
  if(mode === 'light') document.body.classList.add('light');
  else document.body.classList.remove('light');
  themeBtn.innerText = (mode === 'light') ? 'Light' : 'Dark';
  themeBtn.setAttribute('aria-pressed', mode === 'light');
}

themeBtn.addEventListener('click', () => {
  const mode = document.body.classList.contains('light') ? 'dark' : 'light';
  setTheme(mode);
  localStorage.setItem('theme', mode);
});

// apply saved theme
const saved = localStorage.getItem('theme') || 'dark';
setTheme(saved);

// helper to safely set text
function safeText(el, txt){ if(el) el.textContent = txt ?? ''; }

// update cover (with smooth load)
function updateCover(url){
  if(!url){
    coverWrap.classList.add('loading');
    coverImg.src = 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="800" height="800"></svg>';
    return;
  }
  coverWrap.classList.add('loading');
  const tmp = new Image();
  tmp.crossOrigin = 'anonymous';
  tmp.onload = () => {
    coverImg.src = url;
    coverWrap.classList.remove('loading');
  };
  tmp.onerror = () => {
    coverWrap.classList.add('loading');
    coverWrap.classList.remove('loading');
    // fallback: keep previous or blank
  };
  tmp.src = url;
}

// fetch and update UI
async function fetchStatus(){
  try{
    const res = await fetch('get_status.php?_=' + Date.now(), {cache:'no-store'});
    const data = await res.json();

    if(data.error){
      safeText(titleEl, 'Gagal memuat metadata');
      badgeEl.className = 'badge';
      badgeEl.textContent = 'Offline';
      listenersEl.textContent = '-';
      return;
    }

    const current = data.current_song ?? ((data.artist && data.title) ? `${data.artist} — ${data.title}` : 'Tidak diketahui');

    // fade when song changes
    if(current !== lastSong){
      titleEl.classList.add('fade');
      clearTimeout(fadeTimeout);
      fadeTimeout = setTimeout(()=>{
        titleEl.textContent = current;
        titleEl.classList.remove('fade');
      }, 420);
      lastSong = current;
    }

    // badge
    if(data.is_live){
      badgeEl.className = 'badge live';
      badgeEl.textContent = 'LIVE ON AIR';
    } else {
      badgeEl.className = 'badge';
      badgeEl.textContent = 'AUTO PLAY';
    }

    // other meta
    listenersEl.textContent = (typeof data.listeners !== 'undefined') ? data.listeners : '-';
    stationEl.textContent = data.station_name ?? 'RadioKU';
    mountEl.textContent = data.mount ?? '/stream';

    // cover (optional)
    if(data.cover && data.cover.length){
      updateCover(data.cover);
    } else {
      // if server returns no cover, use blurred static background by leaving blank
      updateCover('');
    }
  }catch(err){
    console.error('fetchStatus err',err);
    safeText(titleEl, 'Terjadi kesalahan');
  }
}

// initial + polling
fetchStatus();
setInterval(fetchStatus, 5000);
</script>
</body>
</html>
