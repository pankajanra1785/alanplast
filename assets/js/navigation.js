/**
 * Navigation — sticky header, mobile menu accordion, magnetic buttons
 */
(function () {
  const header = document.getElementById('siteHeader');
  const toggle = document.getElementById('navToggle');
  const closeBtn = document.getElementById('navClose');
  const mobileNav = document.getElementById('mobileNav');
  const scrollTop = document.getElementById('scrollTop');

  function onScroll() {
    const y = window.scrollY || window.pageYOffset;
    if (header) {
      header.classList.toggle('is-scrolled', y > 40);
      header.classList.toggle('is-solid', y > 80);
    }
    if (scrollTop) {
      scrollTop.classList.toggle('is-visible', y > 500);
    }
  }

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  function openNav() {
    if (!mobileNav) return;
    mobileNav.hidden = false;
    // Force reflow so CSS transition runs after un-hiding
    void mobileNav.offsetWidth;
    mobileNav.classList.add('is-open');
    toggle?.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
  }

  function closeNav() {
    if (!mobileNav) return;
    mobileNav.classList.remove('is-open');
    toggle?.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
    window.setTimeout(() => {
      if (!mobileNav.classList.contains('is-open')) {
        mobileNav.hidden = true;
      }
    }, 400);
  }

  toggle?.addEventListener('click', () => {
    if (mobileNav?.classList.contains('is-open')) {
      closeNav();
    } else {
      openNav();
    }
  });
  closeBtn?.addEventListener('click', closeNav);
  mobileNav?.querySelectorAll('[data-nav-close]')?.forEach((el) => {
    el.addEventListener('click', closeNav);
  });

  function closeDesktopMenus() {
    document.querySelectorAll('.main-nav__item.is-open').forEach((item) => {
      item.classList.remove('is-open');
      item.querySelector('.main-nav__link')?.setAttribute('aria-expanded', 'false');
    });
  }

  // Desktop mega / dropdown: click-toggle + outside click + ESC
  document.querySelectorAll('.main-nav__item.has-mega, .main-nav__item').forEach((item) => {
    if (!item.classList.contains('has-mega') && !item.querySelector('.dropdown-menu-custom')) return;
    const link = item.querySelector(':scope > .main-nav__link');
    if (!link) return;
    link.setAttribute('aria-haspopup', 'true');
    link.setAttribute('aria-expanded', 'false');
    link.addEventListener('click', (e) => {
      // Allow hover on desktop; on touch / narrow viewports toggle
      if (window.matchMedia('(hover: hover) and (pointer: fine)').matches && window.innerWidth > 991) {
        return;
      }
      e.preventDefault();
      const willOpen = !item.classList.contains('is-open');
      closeDesktopMenus();
      item.classList.toggle('is-open', willOpen);
      link.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
    });
  });

  document.addEventListener('click', (e) => {
    if (!e.target.closest?.('.main-nav')) {
      closeDesktopMenus();
    }
  });

  document.addEventListener('keydown', (e) => {
    if (e.key !== 'Escape') return;
    if (mobileNav?.classList.contains('is-open')) {
      closeNav();
      return;
    }
    closeDesktopMenus();
  });

  // Close drawer after choosing a real destination link
  mobileNav?.querySelectorAll('a[href]')?.forEach((a) => {
    a.addEventListener('click', () => {
      window.setTimeout(closeNav, 0);
    });
  });

  scrollTop?.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });

  document.querySelectorAll('.magnetic-btn').forEach((btn) => {
    btn.addEventListener('mousemove', (e) => {
      const rect = btn.getBoundingClientRect();
      const x = e.clientX - rect.left - rect.width / 2;
      const y = e.clientY - rect.top - rect.height / 2;
      btn.style.transform = `translate(${x * 0.18}px, ${y * 0.18}px)`;
    });
    btn.addEventListener('mouseleave', () => {
      btn.style.transform = '';
    });
  });

  document.querySelectorAll('.btn').forEach((btn) => {
    btn.addEventListener('click', function (e) {
      const ripple = document.createElement('span');
      const rect = this.getBoundingClientRect();
      const size = Math.max(rect.width, rect.height);
      ripple.style.cssText = `
        position:absolute;border-radius:50%;pointer-events:none;
        width:${size}px;height:${size}px;
        left:${e.clientX - rect.left - size / 2}px;
        top:${e.clientY - rect.top - size / 2}px;
        background:rgba(255,255,255,0.35);
        transform:scale(0);animation:ripple .6s ease-out forwards;
      `;
      this.appendChild(ripple);
      setTimeout(() => ripple.remove(), 600);
    });
  });

  const style = document.createElement('style');
  style.textContent = `@keyframes ripple{to{transform:scale(2.4);opacity:0}}`;
  document.head.appendChild(style);
})();
