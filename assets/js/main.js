/**
 * Main App — contact + product enquiry (WhatsApp), validation, utilities
 */
(function () {
  const WA_FALLBACK = 'https://wa.me/919667865253';

  function waBase() {
    const float = document.querySelector('.float-whatsapp');
    if (float?.href) return float.href.split('?')[0];
    return document.body?.dataset?.whatsapp || WA_FALLBACK;
  }

  function digitsOnly(value) {
    return String(value || '').replace(/\D+/g, '');
  }

  function isValidIndianMobile(value) {
    const d = digitsOnly(value);
    // Allow 10 digits, or 12 starting with 91, or 11 starting with 0
    if (d.length === 10) return /^[6-9]\d{9}$/.test(d);
    if (d.length === 11 && d.startsWith('0')) return /^[6-9]\d{9}$/.test(d.slice(1));
    if (d.length === 12 && d.startsWith('91')) return /^[6-9]\d{9}$/.test(d.slice(2));
    return false;
  }

  function setFieldError(form, name, message) {
    const el = form.querySelector(`[data-error-for="${name}"]`);
    const input = form.querySelector(`[name="${name}"]`);
    if (el) {
      el.textContent = message || '';
      el.hidden = !message;
    }
    if (input) {
      input.classList.toggle('is-invalid', Boolean(message));
      input.setAttribute('aria-invalid', message ? 'true' : 'false');
    }
  }

  function clearErrors(form) {
    form.querySelectorAll('[data-error-for]').forEach((el) => {
      el.hidden = true;
      el.textContent = '';
    });
    form.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
  }

  function openWhatsApp(text) {
    const url = waBase() + '?text=' + encodeURIComponent(text);
    window.open(url, '_blank', 'noopener');
  }

  // Lazy load images with data-src
  document.querySelectorAll('img[data-src]').forEach((img) => {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        img.src = img.dataset.src;
        img.removeAttribute('data-src');
        io.unobserve(img);
      });
    });
    io.observe(img);
  });

  // Smooth anchor scroll for same-page links
  document.querySelectorAll('a[href*="#"]').forEach((link) => {
    link.addEventListener('click', (e) => {
      const href = link.getAttribute('href') || '';
      const hashIndex = href.indexOf('#');
      if (hashIndex === -1) return;
      const hash = href.slice(hashIndex);
      if (hash.length < 2) return;

      const path = href.slice(0, hashIndex);
      const current = window.location.pathname.split('/').pop() || 'index.php';
      const targetPath = path.split('/').pop() || current;
      if (path && targetPath !== current && !path.endsWith(current) && path !== '' && !href.startsWith('#')) {
        return;
      }

      const target = document.querySelector(hash);
      if (!target) return;
      e.preventDefault();
      const top = target.getBoundingClientRect().top + window.pageYOffset - 90;
      if (window.alanLenis) {
        window.alanLenis.scrollTo(top);
      } else {
        window.scrollTo({ top, behavior: 'smooth' });
      }
    });
  });

  // Contact form → WhatsApp with validation
  window.handleContactSubmit = function (e) {
    if (e) e.preventDefault();
    const form = document.getElementById('contactForm');
    if (!form) return false;

    const name = document.getElementById('username')?.value?.trim() || '';
    const email = document.getElementById('email')?.value?.trim() || '';
    const phone = document.getElementById('phone')?.value?.trim() || '';
    const subject = document.getElementById('subject')?.value?.trim() || '';
    const message = document.getElementById('message')?.value?.trim() || '';
    const errBox = document.getElementById('contactFormError');

    let error = '';
    if (name.length < 2) error = 'Please enter your full name.';
    else if (!isValidIndianMobile(phone)) error = 'Please enter a valid 10-digit Indian mobile number.';
    else if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) error = 'Please enter a valid email address.';
    else if (!subject) error = 'Please enter a subject.';
    else if (!message) error = 'Please enter your message.';

    if (errBox) {
      errBox.textContent = error;
      errBox.hidden = !error;
    }
    if (error) return false;

    openWhatsApp(
      'Hello AlanPlast,\n\nName: ' + name +
      '\nPhone: ' + phone +
      '\nEmail: ' + email +
      '\nSubject: ' + subject +
      '\n\n' + message
    );
    return false;
  };

  // Product lead forms
  document.addEventListener('submit', (e) => {
    const form = e.target?.closest?.('[data-lead-form]');
    if (!form) return;
    e.preventDefault();
    clearErrors(form);

    const fd = new FormData(form);
    const product = form.dataset.product || 'product';
    const name = String(fd.get('name') || '').trim();
    const phone = String(fd.get('phone') || '').trim();
    const city = String(fd.get('city') || '').trim();
    const qty = String(fd.get('qty') || '').trim();
    const message = String(fd.get('message') || '').trim();

    let valid = true;
    if (name.length < 2) {
      setFieldError(form, 'name', 'Please enter your name.');
      valid = false;
    }
    if (!isValidIndianMobile(phone)) {
      setFieldError(form, 'phone', 'Enter a valid 10-digit mobile number.');
      valid = false;
    }
    if (!valid) {
      form.querySelector('.is-invalid')?.focus();
      return;
    }

    openWhatsApp(
      'Hello AlanPlast,\n\nProduct: ' + product +
      '\nName: ' + name +
      '\nPhone: ' + phone +
      (city ? '\nCity: ' + city : '') +
      (qty ? '\nQty / Size: ' + qty : '') +
      '\n\n' + (message || ('I need a quotation for ' + product + '.'))
    );
  });

  // Keep legacy global for any old onsubmit attributes
  window.handleProductEnquiry = function (e, form) {
    if (e) e.preventDefault();
    if (form) {
      form.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
    }
    return false;
  };
})();
