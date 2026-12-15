/* Hospital Response Management System — UI behaviour (no dependencies) */
(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var body = document.body;

  /* Off-canvas sidebar */
  $$('[data-open-side]').forEach(function (b) { b.addEventListener('click', function () { body.classList.add('side-open'); }); });
  $$('[data-close-side]').forEach(function (b) { b.addEventListener('click', function () { body.classList.remove('side-open'); }); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') body.classList.remove('side-open'); });

  /* Theme */
  $$('[data-theme-toggle]').forEach(function (b) {
    b.addEventListener('click', function () {
      var root = document.documentElement;
      var cur = root.getAttribute('data-theme') ||
        (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
      var next = cur === 'dark' ? 'light' : 'dark';
      root.setAttribute('data-theme', next);
      try { localStorage.setItem('hrms-theme', next); } catch (e) {}
    });
  });

  /* Dismiss notices; auto-fade success notices */
  $$('.notice-x').forEach(function (b) { b.addEventListener('click', function () { b.parentNode.remove(); }); });
  $$('.notice.ok').forEach(function (n) { setTimeout(function () { if (n.parentNode) n.remove(); }, 6000); });

  /* Confirm before destructive forms */
  document.addEventListener('submit', function (e) {
    var f = e.target.closest('form[data-confirm]');
    if (f && !window.confirm(f.getAttribute('data-confirm'))) e.preventDefault();
  });

  /* Password show / hide */
  $$('.pw').forEach(function (w) {
    var i = $('input', w), b = $('button', w);
    if (!i || !b) return;
    b.addEventListener('click', function () {
      var show = i.type === 'password';
      i.type = show ? 'text' : 'password';
      b.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
      b.style.color = show ? 'var(--brand)' : '';
    });
  });

  /* Confirm-password matching */
  $$('form[data-match]').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      var a = f.elements[f.getAttribute('data-match').split(',')[0]];
      var b = f.elements[f.getAttribute('data-match').split(',')[1]];
      if (a && b && a.value !== b.value) {
        e.preventDefault(); b.setCustomValidity('Passwords do not match'); b.reportValidity();
      }
    });
    f.addEventListener('input', function (e) { if (e.target.setCustomValidity) e.target.setCustomValidity(''); });
  });

  /* Live table filter */
  $$('[data-filter]').forEach(function (inp) {
    var t = $(inp.getAttribute('data-filter'));
    if (!t) return;
    inp.addEventListener('input', function () {
      var q = inp.value.trim().toLowerCase(), shown = 0;
      $$('tbody tr:not(.no-match)', t).forEach(function (r) {
        var hit = !q || r.textContent.toLowerCase().indexOf(q) > -1;
        r.style.display = hit ? '' : 'none'; if (hit) shown++;
      });
      var nm = $('.no-match', t);
      if (!nm) {
        nm = document.createElement('tr'); nm.className = 'no-match';
        nm.innerHTML = '<td colspan="99">Nothing matches that search.</td>'; $('tbody', t).appendChild(nm);
      }
      nm.style.display = shown ? 'none' : '';
    });
  });

  /* CSV export (skips the Actions column) */
  $$('[data-csv]').forEach(function (b) {
    b.addEventListener('click', function () {
      var t = $(b.getAttribute('data-csv')); if (!t) return;
      var skip = -1, rows = [];
      $$('thead th', t).forEach(function (th, i) { if (th.hasAttribute('data-noexport')) skip = i; });
      $$('tr', t).forEach(function (tr) {
        if (tr.style.display === 'none' || tr.classList.contains('no-match')) return;
        var cells = $$('th,td', tr).filter(function (_, i) { return i !== skip; })
          .map(function (c) { return '"' + c.innerText.replace(/\s+/g, ' ').trim().replace(/"/g, '""') + '"'; });
        rows.push(cells.join(','));
      });
      var blob = new Blob(['﻿' + rows.join('\n')], { type: 'text/csv;charset=utf-8' });
      var a = document.createElement('a');
      a.href = URL.createObjectURL(blob);
      a.download = (b.getAttribute('data-name') || 'export') + '.csv';
      document.body.appendChild(a); a.click(); a.remove();
    });
  });

  /* Print */
  $$('[data-print]').forEach(function (b) { b.addEventListener('click', function () { window.print(); }); });

  /* Small fetch helper used by pages: HRMS.post(url, {k:v}) -> Promise<string> */
  window.HRMS = {
    post: function (url, data) {
      var fd = new URLSearchParams(data || {});
      var tok = $('meta[name=csrf]');
      return fetch(url, {
        method: 'POST', credentials: 'same-origin',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-CSRF-Token': tok ? tok.content : '' },
        body: fd.toString()
      }).then(function (r) { return r.text(); });
    },
    toast: function (msg) {
      var box = $('.toasts'); if (!box) return;
      var t = document.createElement('div'); t.className = 'toast'; t.textContent = msg; box.appendChild(t);
      setTimeout(function () { t.remove(); }, 3500);
    }
  };

  /* Live email availability: <input data-avail="url" data-avail-target="#id"> */
  $$('input[data-avail]').forEach(function (i) {
    var out = $(i.getAttribute('data-avail-target')), timer;
    function check() {
      if (!i.value || !i.validity.valid) { if (out) out.textContent = ''; return; }
      HRMS.post(i.getAttribute('data-avail'), { email: i.value }).then(function (txt) {
        try {
          var j = JSON.parse(txt);
          if (out) { out.textContent = j.message; out.className = 'status-msg ' + (j.available ? 'ok' : 'bad'); }
          var sb = i.form && $('[type=submit]', i.form);
          if (sb) sb.disabled = !j.available;
        } catch (e) {}
      });
    }
    i.addEventListener('input', function () { clearTimeout(timer); timer = setTimeout(check, 350); });
    i.addEventListener('blur', check);
  });
})();
