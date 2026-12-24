// Aakam Workforce Solution — shared site behaviour (no dependencies)
(function () {
  'use strict';

  // Mobile menu
  var toggle = document.querySelector('.menu-toggle');
  var links = document.getElementById('nav-links');
  if (toggle && links) {
    toggle.addEventListener('click', function () {
      var open = links.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  // Footer year
  var year = document.getElementById('year');
  if (year) year.textContent = new Date().getFullYear();

  // FAQ category filter
  var tabs = document.querySelectorAll('.faq-tab');
  tabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      var cat = tab.getAttribute('data-cat');
      tabs.forEach(function (t) { t.setAttribute('aria-pressed', t === tab ? 'true' : 'false'); });
      document.querySelectorAll('.faq-item').forEach(function (item) {
        item.hidden = !(cat === 'all' || item.getAttribute('data-cat') === cat);
      });
    });
  });

  // Sign-in audience toggle
  var seg = document.querySelectorAll('[data-audience]');
  seg.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var who = btn.getAttribute('data-audience');
      seg.forEach(function (b) { b.setAttribute('aria-pressed', b === btn ? 'true' : 'false'); });
      document.querySelectorAll('[data-for]').forEach(function (el) {
        el.hidden = el.getAttribute('data-for') !== who;
      });
    });
  });

  // Contact form → WordPress (saved under Dashboard → Enquiries and emailed)
  var form = document.getElementById('contact-form');
  if (form && window.aakamForm) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var msg = document.getElementById('form-msg');
      var btn = form.querySelector('button[type="submit"]');
      if (!form.checkValidity()) { form.reportValidity(); return; }
      var data = new FormData(form);
      data.append('action', 'aakam_contact');
      data.append('nonce', window.aakamForm.nonce);
      var label = btn.textContent;
      btn.disabled = true;
      btn.textContent = 'Sending…';
      msg.className = 'form-msg';
      fetch(window.aakamForm.url, { method: 'POST', body: data, credentials: 'same-origin' })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (res && res.success) {
            msg.className = 'form-msg ok';
            msg.textContent = (res.data && res.data.message) || 'Thank you. We will contact you shortly.';
            form.reset();
          } else {
            var e2 = new Error((res && res.data && res.data.message) || ''); e2.user = true; throw e2;
          }
        })
        .catch(function (err) {
          msg.className = 'form-msg err';
          msg.textContent = (err && err.user && err.message) || window.aakamForm.fail;
        })
        .then(function () {
          btn.disabled = false;
          btn.textContent = label;
        });
    });
  }
})();
