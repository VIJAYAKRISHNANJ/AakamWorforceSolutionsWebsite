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

  // Contact form → FormSubmit (AJAX) with honeypot spam protection
  var form = document.getElementById('contact-form');
  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var msg = document.getElementById('form-msg');
      var btn = form.querySelector('button[type="submit"]');
      if (form.querySelector('[name="_honey"]').value) return; // bot
      var data = {
        Name: form.name.value.trim(),
        Phone: form.phone.value.trim() || 'Not provided',
        Email: form.email.value.trim(),
        Interest: form.interest.value,
        Message: form.message.value.trim(),
        _subject: 'New enquiry — Aakam Workforce Solution website',
        _template: 'table',
        _honey: ''
      };
      btn.disabled = true;
      btn.textContent = 'Sending…';
      msg.className = 'form-msg';
      fetch('https://formsubmit.co/ajax/info@aakamworkforcesolution.com', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify(data)
      })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (res.success === true || res.success === 'true') {
            msg.className = 'form-msg ok';
            msg.textContent = 'Thank you, ' + data.Name + '. We have received your message and will contact you shortly.';
            form.reset();
          } else { throw new Error('failed'); }
        })
        .catch(function () {
          msg.className = 'form-msg err';
          msg.textContent = 'Sorry, your message could not be sent. Please call +91 96294 02221 or email info@aakamworkforcesolution.com.';
        })
        .then(function () {
          btn.disabled = false;
          btn.textContent = 'Send message';
        });
    });
  }
})();
