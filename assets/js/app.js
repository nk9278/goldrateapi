(function () {
  'use strict';
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  function inr(n) { return n == null ? '—' : '₹' + Number(n).toLocaleString('en-IN', { maximumFractionDigits: 2 }); }
  function get(o, p) { return p.split('.').reduce(function (a, k) { return a == null ? a : a[k]; }, o); }

  /* Rate board: tabs + live refresh */
  $$('[data-board]').forEach(function (board) {
    $$('[data-tab]', board).forEach(function (b) {
      b.addEventListener('click', function () {
        $$('[data-tab]', board).forEach(function (x) { x.classList.toggle('on', x === b); x.setAttribute('aria-selected', x === b); });
        $$('[data-panel]', board).forEach(function (p) { p.classList.toggle('on', p.getAttribute('data-panel') === b.getAttribute('data-tab')); });
      });
    });
    var busy = false;
    function tick() {
      if (busy || document.hidden) return; busy = true;
      fetch('/api/demo.php', { credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (j) {
        if (!j.success) return;
        ['spot', 'mcx'].forEach(function (t) {
          var d = j[t]; if (!d) return;
          $$('[data-panel="' + t + '"] [data-path]', board).forEach(function (el) {
            var v = get(d, el.getAttribute('data-path')); if (v == null) return;
            var old = parseFloat(el.getAttribute('data-v') || '0');
            el.textContent = inr(v);
            if (old && v !== old) {
              el.classList.remove('up', 'down'); el.classList.add(v > old ? 'up' : 'down');
              setTimeout(function () { el.classList.remove('up', 'down'); }, 2500);
            }
            el.setAttribute('data-v', v);
          });
        });
        var up = board.querySelector('[data-updated]');
        if (up && j.spot) up.textContent = new Date(j.spot.updated_at).toLocaleTimeString('en-IN');
      }).catch(function () {}).then(function () { busy = false; });
    }
    setInterval(tick, 5000);
  });

  /* Generic tabs: <div data-tabs> <div class="tabs"><button data-t="x"> ... <div class="tab-panel" data-p="x"> */
  $$('[data-tabs]').forEach(function (box) {
    $$('.tabs [data-t]', box).forEach(function (b) {
      b.addEventListener('click', function () {
        $$('.tabs [data-t]', box).forEach(function (x) { x.classList.toggle('on', x === b); });
        $$('.tab-panel', box).forEach(function (p) { p.classList.toggle('on', p.getAttribute('data-p') === b.getAttribute('data-t')); });
      });
    });
  });

  /* Copy buttons: data-copy="#id" or data-copy-text="..." */
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-copy],[data-copy-text]'); if (!b) return;
    var txt = b.getAttribute('data-copy-text');
    if (txt == null) { var t = document.querySelector(b.getAttribute('data-copy')); txt = t ? (t.value || t.textContent) : ''; }
    navigator.clipboard.writeText(txt).then(function () {
      var o = b.textContent; b.textContent = 'Copied ✓'; setTimeout(function () { b.textContent = o; }, 1500);
    });
  });

  /* Pricing monthly / yearly */
  $$('[data-billing]').forEach(function (b) {
    b.addEventListener('click', function () {
      var c = b.getAttribute('data-billing');
      $$('[data-billing]').forEach(function (x) { x.classList.toggle('on', x === b); });
      $$('[data-price-month]').forEach(function (el) {
        el.innerHTML = el.getAttribute(c === 'year' ? 'data-price-year' : 'data-price-month');
      });
      $$('[data-cycle-input]').forEach(function (i) { i.value = c; });
    });
  });
})();

/* GA4 events: data-ev="name" data-ev-label="where" ; tel: and wa.me links tracked automatically */
(function () {
  function send(name, label) { if (typeof window.gtag === 'function') window.gtag('event', name, { event_label: label || '', page_path: location.pathname }); }
  document.addEventListener('click', function (e) {
    var a = e.target.closest('a,button'); if (!a) return;
    var ev = a.getAttribute('data-ev');
    var href = a.getAttribute('href') || '';
    if (!ev && href.indexOf('tel:') === 0) ev = 'call_click';
    if (!ev && href.indexOf('wa.me') > -1) ev = 'whatsapp_click';
    if (ev) send(ev, a.getAttribute('data-ev-label') || a.textContent.trim().slice(0, 40));
  });
  window.graTrack = send;
})();
