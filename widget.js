/*!
 * GoldRateAPI.in embeddable live rate widget
 * Usage:
 *   <div data-goldrate-widget data-key="YOUR_API_KEY" data-type="spot" data-theme="light"></div>
 *   <script src="https://goldrateapi.in/widget.js" async></script>
 * data-type: spot | mcx      data-theme: light | dark      data-refresh: seconds (min 30, default 60)
 * Tip: lock your key to your domain in the dashboard before using it in a browser.
 */
(function () {
  var API = (document.currentScript && document.currentScript.src.replace(/\/widget\.js.*$/, '')) || 'https://goldrateapi.in';
  var CSS = '.grw{font:14px/1.4 -apple-system,Segoe UI,Roboto,Arial,sans-serif;border-radius:14px;padding:16px 18px;max-width:380px;box-shadow:0 2px 12px rgba(0,0,0,.08)}' +
    '.grw-light{background:#fff;color:#1c1917;border:1px solid #eee6d6}.grw-dark{background:#14110d;color:#f5efe2;border:1px solid #3a3024}' +
    '.grw h4{margin:0 0 10px;font-size:13px;letter-spacing:.04em;text-transform:uppercase;color:#b07d1a;display:flex;justify-content:space-between}' +
    '.grw-row{display:flex;justify-content:space-between;padding:7px 0;border-bottom:1px dashed rgba(176,125,26,.25)}.grw-row:last-of-type{border:0}' +
    '.grw-v{font-weight:700;font-variant-numeric:tabular-nums}.grw-f{margin-top:8px;font-size:11px;opacity:.65;display:flex;justify-content:space-between}' +
    '.grw-f a{color:inherit}.grw-dot{width:7px;height:7px;border-radius:50%;background:#16a34a;display:inline-block;margin-right:5px}';
  function inr(n) { return n == null ? '—' : '₹' + Number(n).toLocaleString('en-IN', { maximumFractionDigits: 2 }); }
  function boot() {
    if (!document.getElementById('grw-css')) {
      var s = document.createElement('style'); s.id = 'grw-css'; s.textContent = CSS; document.head.appendChild(s);
    }
    var nodes = document.querySelectorAll('[data-goldrate-widget]:not([data-grw-ready])');
    for (var i = 0; i < nodes.length; i++) init(nodes[i]);
  }
  function init(el) {
    el.setAttribute('data-grw-ready', '1');
    var key = el.getAttribute('data-key') || '', type = el.getAttribute('data-type') === 'mcx' ? 'mcx' : 'spot';
    var theme = el.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
    var every = Math.max(30, parseInt(el.getAttribute('data-refresh') || '60', 10)) * 1000;
    el.className += ' grw grw-' + theme;
    el.innerHTML = '<h4><span>' + (type === 'mcx' ? 'MCX Exchange Rate' : 'Bullion Spot Rate') + '</span><span><i class="grw-dot"></i>Live</span></h4><div class="grw-b">Loading…</div>';
    function load() {
      fetch(API + '/api/v1/rates?type=' + type, { headers: { 'X-API-Key': key } })
        .then(function (r) { return r.json(); })
        .then(function (j) {
          if (!j.success) { el.querySelector('.grw-b').textContent = j.message || 'Rates unavailable'; return; }
          var d = j.data, h = '';
          h += row('Gold 24K / ' + d.gold.unit, d.gold['24k']) + row('Gold 22K / ' + d.gold.unit, d.gold['22k']) + row('Gold 18K / ' + d.gold.unit, d.gold['18k']);
          h += row('Silver / ' + d.silver.unit, d.silver.rate);
          if (d.platinum) h += row('Platinum / ' + d.platinum.unit, d.platinum.rate);
          var t = new Date(d.updated_at);
          h += '<div class="grw-f"><span>Excl. GST · ' + t.toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit' }) + '</span><a href="https://goldrateapi.in" target="_blank" rel="noopener">GoldRateAPI.in</a></div>';
          el.querySelector('.grw-b').innerHTML = h;
        })
        .catch(function () { });
    }
    function row(l, v) { return '<div class="grw-row"><span>' + l + '</span><span class="grw-v">' + inr(v) + '</span></div>'; }
    load(); setInterval(load, every);
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot); else boot();
})();
