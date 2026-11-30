(function () {
  var css = '@media(min-width:900px){' +
    '.kb-grid{display:grid!important;grid-template-columns:minmax(0,1fr) minmax(0,1.35fr);column-gap:32px;row-gap:16px;align-items:start}' +
    '.kb-grid>*{grid-column:1}' +
    '.kb-grid>.kb-map{grid-column:2;grid-row:1/span var(--kbn,3)}' +
    '.kb-grid>.kb-act{grid-column:1/-1}}' +
    '.kb-map .leaflet-container{height:420px!important;border-radius:14px}';

  function susun() {
    var lat = document.querySelector('input[name="latitude"]');
    var nama = document.querySelector('input[name="nama_kebun"]');
    var map = document.querySelector('.leaflet-container');
    if (!lat || !nama || !map) return false;
    var form = lat.closest('form'); if (!form) return false;
    if (form.dataset.kbDone) return true;

    // cari blok peta = anak dari wadah yang juga memuat kolom nama kebun
    var blok = map;
    while (blok.parentElement && !blok.parentElement.contains(nama)) blok = blok.parentElement;
    var wadah = blok.parentElement;
    if (!wadah || wadah === document.body) return false;

    var anak = Array.prototype.filter.call(wadah.children, function (c) {
      return c.tagName !== 'SCRIPT' && c.tagName !== 'STYLE' && getComputedStyle(c).display !== 'none';
    });
    var i = anak.indexOf(blok);
    if (i < 0) return false;

    var st = document.createElement('style'); st.textContent = css; document.head.appendChild(st);
    wadah.classList.add('kb-grid');
    blok.classList.add('kb-map');
    blok.style.setProperty('min-width', '0');
    wadah.style.setProperty('--kbn', Math.max(i, 1));
    anak.slice(i + 1).forEach(function (c) { c.classList.add('kb-act'); });

    // lebarkan kartu agar sisi kanan terpakai
    for (var el = form; el && el !== document.body; el = el.parentElement) {
      if (/(^|\s)col-/.test(el.className)) { el.style.flex = '0 0 100%'; el.style.maxWidth = '100%'; el.style.width = '100%'; }
      var mw = getComputedStyle(el).maxWidth;
      if (mw !== 'none' && parseFloat(mw) < 1200 && el.offsetWidth < window.innerWidth * 0.8) el.style.maxWidth = 'none';
    }
    form.dataset.kbDone = '1';
    [100, 400, 900].forEach(function (t) { setTimeout(function () { window.dispatchEvent(new Event('resize')); }, t); });
    return true;
  }

  var n = 0;
  (function coba() { if (susun() || ++n > 30) return; setTimeout(coba, 250); })();
})();