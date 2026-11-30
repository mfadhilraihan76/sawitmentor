(function () {
  var BASE = '/images/slider', INTERVAL = 5000;

  var css = '' +
  '.sm-banner{position:relative!important;overflow:hidden!important;height:300px!important;min-height:300px!important;padding:0!important;display:block!important;border-radius:24px!important;background:linear-gradient(135deg,#052e16 0%,#14532d 50%,#166534 100%)!important;box-shadow:0 12px 30px rgba(20,83,45,.28)}' +
  '.sm-slide{position:absolute;inset:0;display:flex;align-items:center;justify-content:space-between;gap:24px;padding:28px 78px;color:#fff;opacity:0;visibility:hidden;transition:opacity .8s ease,visibility .8s}' +
  '.sm-slide.aktif{opacity:1;visibility:visible}' +
  '.sm-bg{position:absolute;inset:0;background-size:cover;background-position:center;opacity:.28;transform:scale(1);transition:transform 7s ease}' +
  '.sm-slide.aktif .sm-bg{transform:scale(1.08)}' +
  '.sm-shade{position:absolute;inset:0;background:linear-gradient(90deg,rgba(5,46,22,.92) 0%,rgba(20,83,45,.6) 60%,rgba(22,101,52,.35) 100%)}' +
  '.sm-glow{position:absolute;width:340px;height:340px;right:-80px;top:-120px;border-radius:50%;background:radial-gradient(circle,rgba(134,239,172,.35),transparent 70%)}' +
  '.sm-left,.sm-right{position:relative;z-index:2}' +
  '.sm-left{flex:1;min-width:0;transform:translateY(14px);opacity:0;transition:all .8s ease .15s}' +
  '.sm-right{transform:translateY(14px);opacity:0;transition:all .8s ease .3s}' +
  '.sm-slide.aktif .sm-left,.sm-slide.aktif .sm-right{transform:none;opacity:1}' +
  '.sm-tag{display:inline-block;font-size:11px;font-weight:800;letter-spacing:.14em;padding:5px 12px;border-radius:999px;background:rgba(255,255,255,.16);border:1px solid rgba(255,255,255,.25);margin-bottom:12px}' +
  '.sm-title{font-size:clamp(1.6rem,2.6vw,2.4rem);font-weight:800;line-height:1.15;margin:0 0 8px}' +
  '.sm-sub{font-size:15px;opacity:.9;margin:0 0 12px}' +
  '.sm-date{font-size:13px;opacity:.85}' +
  '.sm-jam{font-size:clamp(2.4rem,4vw,3.6rem);font-weight:800;letter-spacing:.04em;font-variant-numeric:tabular-nums;text-align:right;line-height:1}' +
  '.sm-jam-s{font-size:13px;opacity:.85;text-align:right;margin-top:8px}' +
  '.sm-kpis{display:flex;gap:14px}' +
  '.sm-kpi{min-width:128px;padding:16px 18px;border-radius:18px;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.22);backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);text-align:center}' +
  '.sm-kpi b{display:block;font-size:clamp(1.4rem,2.2vw,2rem);font-weight:800;line-height:1.1}' +
  '.sm-kpi span{display:block;font-size:12px;opacity:.85;margin-top:6px}' +
  '.sm-bar{width:300px;max-width:100%;margin-top:14px}' +
  '.sm-bar small{display:flex;justify-content:space-between;font-size:12px;opacity:.9;margin-bottom:6px}' +
  '.sm-bar div{height:9px;border-radius:99px;background:rgba(255,255,255,.2);overflow:hidden}' +
  '.sm-bar i{display:block;height:100%;border-radius:99px;background:linear-gradient(90deg,#bef264,#4ade80);transition:width .8s}' +
  '.sm-cuaca{display:flex;align-items:center;gap:14px;padding:14px 18px;border-radius:18px;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.22);backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);margin-bottom:10px}' +
  '.sm-cuaca b{font-size:2.3rem;font-weight:800;line-height:1}' +
  '.sm-cuaca span{font-size:13px;opacity:.9;display:block}' +
  '.sm-list{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:6px}' +
  '.sm-list li{font-size:13px;padding:7px 12px;border-radius:12px;background:rgba(255,255,255,.12)}' +
  '.sm-nav{position:absolute;top:50%;transform:translateY(-50%);width:42px;height:42px;border-radius:50%;border:1px solid rgba(255,255,255,.3);background:rgba(255,255,255,.16);color:#fff;font-size:22px;line-height:1;cursor:pointer;z-index:6;display:flex;align-items:center;justify-content:center;transition:background .2s}' +
  '.sm-nav:hover{background:rgba(255,255,255,.32)}' +
  '.sm-prev{left:18px}.sm-next{right:18px}' +
  '.sm-dots{position:absolute;left:50%;bottom:16px;transform:translateX(-50%);display:flex;gap:8px;z-index:6}' +
  '.sm-dots button{width:10px;height:10px;border-radius:999px;border:0;padding:0;cursor:pointer;background:rgba(255,255,255,.45);transition:all .3s}' +
  '.sm-dots button.aktif{width:30px;background:#fff}' +
  '.sm-prog{position:absolute;left:0;bottom:0;height:4px;width:0;background:linear-gradient(90deg,#bef264,#4ade80);z-index:6}' +
  '@keyframes smprog{from{width:0}to{width:100%}}' +
  '@media(max-width:820px){.sm-banner{height:auto!important;min-height:380px!important}.sm-slide{flex-direction:column;align-items:flex-start;justify-content:center;padding:24px 56px 44px}.sm-jam,.sm-jam-s{text-align:left}.sm-kpis{flex-wrap:wrap}.sm-kpi{min-width:100px}}';

  var fmt = function (n, d) { return Number(n || 0).toLocaleString('id-ID', { maximumFractionDigits: d || 0 }); };
  var rp = function (n) {
    n = Number(n) || 0;
    if (n >= 1e9) return 'Rp ' + fmt(n / 1e9, 1) + ' M';
    if (n >= 1e6) return 'Rp ' + fmt(n / 1e6, 1) + ' jt';
    return 'Rp ' + fmt(n);
  };
  var kode = function (c) {
    if (c === 0) return 'Cerah';
    if (c <= 2) return 'Cerah berawan';
    if (c === 3) return 'Berawan';
    if (c === 45 || c === 48) return 'Berkabut';
    if (c >= 51 && c <= 57) return 'Gerimis';
    if (c >= 61 && c <= 67) return 'Hujan';
    if (c >= 80 && c <= 82) return 'Hujan lebat';
    if (c >= 95) return 'Badai petir';
    return 'Berawan';
  };
  function cariTeks(t) {
    var w = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT), n;
    while ((n = w.nextNode())) { if (n.nodeValue.indexOf(t) !== -1) return n.parentElement; }
    return null;
  }
  function sapaan() { var h = new Date().getHours(); return h < 11 ? 'pagi' : h < 15 ? 'siang' : h < 18 ? 'sore' : 'malam'; }
  function slide(n, kiri, kanan) {
    return '<div class="sm-slide"><div class="sm-bg" data-img="' + BASE + '/slide' + n + '.jpg"></div><div class="sm-shade"></div><div class="sm-glow"></div>' +
      '<div class="sm-left">' + kiri + '</div><div class="sm-right">' + kanan + '</div></div>';
  }
  function kpi(a, b) { return '<div class="sm-kpi"><b>' + a + '</b><span>' + b + '</span></div>'; }
  function set(el, t) { if (el) el.textContent = t; }

  function init() {
    if (document.querySelector('.sm-banner')) return;
    var a = cariTeks('Pantau perkembangan kebun'), b = cariTeks('Waktu setempat');
    if (!a) { console.warn('[slider] teks banner tidak ditemukan'); return; }
    var banner = a.parentElement;
    if (b) { while (banner && !banner.contains(b)) banner = banner.parentElement; }
    if (!banner || banner === document.body || banner.offsetHeight > 800) banner = a.parentElement.parentElement;

    var m = (banner.textContent || '').match(/Selamat\s+\w+,\s*([^!]+)!/);
    var nama = m ? m[1].trim() : 'Petani';

    var st = document.createElement('style'); st.textContent = css; document.head.appendChild(st);
    Array.prototype.forEach.call(banner.children, function (c) { c.style.display = 'none'; });
    banner.classList.add('sm-banner');

    var html = '';
    html += slide(1,
      '<h2 class="sm-title">Selamat ' + sapaan() + ', ' + nama + '! \u{1F331}</h2><div class="sm-date" id="smTgl"></div>',
      '<div class="sm-jam" id="smJam">--:--:--</div><div class="sm-jam-s">\u25CF Waktu setempat (GMT+7)</div>');
    html += slide(2,
      '<span class="sm-tag">MONITORING KEBUN</span><h2 class="sm-title">Kondisi Kebun Anda</h2><p class="sm-sub" id="smSub2">Memuat data kebun...</p>',
      '<div class="sm-kpis">' + kpi('...', 'Luas kebun') + kpi('...', 'Jumlah kebun') + kpi('...', 'Total panen') + '</div>');
    html += slide(3,
      '<span class="sm-tag">HASIL PANEN</span><h2 class="sm-title">Monitoring Hasil Panen</h2><p class="sm-sub">Total panen disetujui bulan ini.</p>' +
      '<div class="sm-bar"><small><span>Dibanding bulan lalu</span><span>0%</span></small><div><i style="width:0%"></i></div></div>',
      '<div class="sm-kpis">' + kpi('0 kg', 'Panen bulan ini') + kpi('Rp 0', 'Pendapatan') + '</div>');
    html += slide(4,
      '<span class="sm-tag">CUACA & AKTIVITAS</span><h2 class="sm-title">Rencana Hari Ini</h2><p class="sm-sub">Cek cuaca sebelum kegiatan di kebun.</p>',
      '<div class="sm-cuaca"><b>--</b><div><span>Memuat...</span><span>Peluang hujan -</span></div></div><ul class="sm-list"><li>\u2022 Belum ada jadwal perawatan</li></ul>');

    var wrap = document.createElement('div');
    wrap.innerHTML = html +
      '<button type="button" class="sm-nav sm-prev" aria-label="Sebelumnya">\u2039</button>' +
      '<button type="button" class="sm-nav sm-next" aria-label="Berikutnya">\u203A</button>' +
      '<div class="sm-dots"></div><div class="sm-prog"></div>';
    while (wrap.firstChild) banner.appendChild(wrap.firstChild);

    banner.querySelectorAll('.sm-bg').forEach(function (el) {
      var im = new Image(); im.onload = function () { el.style.backgroundImage = "url('" + el.dataset.img + "')"; }; im.src = el.dataset.img;
    });

    var s = banner.querySelectorAll('.sm-slide'), dots = banner.querySelector('.sm-dots'), prog = banner.querySelector('.sm-prog');
    var idx = 0, timer, btns = [];
    for (var i = 0; i < s.length; i++) {
      var d = document.createElement('button'); d.type = 'button';
      (function (k) { d.onclick = function () { tampil(k); mulai(); }; })(i);
      dots.appendChild(d); btns.push(d);
    }
    function tampil(k) {
      idx = (k + s.length) % s.length;
      for (var j = 0; j < s.length; j++) { s[j].classList.toggle('aktif', j === idx); btns[j].classList.toggle('aktif', j === idx); }
    }
    function mulai() {
      clearInterval(timer);
      prog.style.animation = 'none'; void prog.offsetWidth; prog.style.animation = 'smprog ' + INTERVAL + 'ms linear';
      timer = setInterval(function () { tampil(idx + 1); mulai(); }, INTERVAL);
    }
    banner.querySelector('.sm-prev').onclick = function () { tampil(idx - 1); mulai(); };
    banner.querySelector('.sm-next').onclick = function () { tampil(idx + 1); mulai(); };
    banner.onmouseenter = function () { clearInterval(timer); prog.style.animation = 'none'; };
    banner.onmouseleave = mulai;

    function jam() {
      var n = new Date(), p = function (x) { return String(x).padStart(2, '0'); };
      set(document.getElementById('smJam'), p(n.getHours()) + ':' + p(n.getMinutes()) + ':' + p(n.getSeconds()));
      set(document.getElementById('smTgl'), n.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }));
    }
    jam(); setInterval(jam, 1000);
    tampil(0); mulai();

    // ===== DATA ASLI DARI DATABASE =====
    function muat() {
      fetch('/petani/slider-data?t=' + Date.now(), { cache: 'no-store', credentials: 'same-origin', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
        .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
        .then(function (d) {
          console.log('[slider-data]', d);
          var k = d.kebun || {}, kp = s[1].querySelectorAll('.sm-kpi');
          set(kp[0].querySelector('b'), fmt(k.luas, 2) + ' Ha');
          set(kp[1].querySelector('b'), fmt(k.blok));
          set(kp[2].querySelector('b'), fmt(k.panen_total, 1) + ' kg');
          set(document.getElementById('smSub2'), 'Ringkasan luas, jumlah kebun, dan total panen Anda.');

          var p = d.panen || {}, pk = s[2].querySelectorAll('.sm-kpi');
          set(pk[0].querySelector('b'), fmt(p.berat, 1) + ' kg');
          set(pk[1].querySelector('b'), rp(p.pendapatan));
          var sm = s[2].querySelectorAll('.sm-bar small span');
          set(sm[1], (p.persen || 0) + '%');
          var bar = s[2].querySelector('.sm-bar i'); if (bar) bar.style.width = (p.persen || 0) + '%';

          var ul = s[3].querySelector('.sm-list'); ul.innerHTML = '';
          var list = (d.aktivitas && d.aktivitas.length) ? d.aktivitas : ['Belum ada jadwal perawatan'];
          list.forEach(function (x) { var li = document.createElement('li'); li.textContent = '\u2022 ' + x; ul.appendChild(li); });
        })
        .catch(function (e) {
          console.error('[slider-data] GAGAL:', e);
          set(document.getElementById('smSub2'), 'Data gagal dimuat (' + e.message + ')');
          s[1].querySelectorAll('.sm-kpi b').forEach(function (x) { x.textContent = '!'; });
        });
    }
    muat(); setInterval(muat, 60000);

    function cuaca() {
      fetch('https://api.open-meteo.com/v1/forecast?latitude=0.5071&longitude=101.4478&current=temperature_2m,weather_code&daily=precipitation_probability_max&timezone=Asia%2FJakarta&forecast_days=1')
        .then(function (r) { return r.json(); })
        .then(function (w) {
          var box = s[3].querySelector('.sm-cuaca'), sp = box.querySelectorAll('span');
          set(box.querySelector('b'), Math.round(w.current.temperature_2m) + '\u00B0C');
          set(sp[0], kode(w.current.weather_code));
          set(sp[1], 'Peluang hujan ' + (w.daily.precipitation_probability_max[0] || 0) + '%');
        }).catch(function () {});
    }
    cuaca(); setInterval(cuaca, 600000);
  }
  if (document.readyState === 'complete') init(); else window.addEventListener('load', init);
})();