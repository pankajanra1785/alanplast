/**
 * Animations — Lenis, GSAP, AOS, Counters (v2)
 */
(function () {
  if (typeof Lenis !== 'undefined' && !window.matchMedia('(max-width: 991px), (pointer: coarse)').matches) {
    const lenis = new Lenis({
      duration: 1.15,
      easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
      smoothWheel: true,
    });
    function raf(time) {
      lenis.raf(time);
      requestAnimationFrame(raf);
    }
    requestAnimationFrame(raf);

    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
      gsap.registerPlugin(ScrollTrigger);
      lenis.on('scroll', ScrollTrigger.update);
      gsap.ticker.add((time) => lenis.raf(time * 1000));
      gsap.ticker.lagSmoothing(0);
    }
    window.alanLenis = lenis;
  }

  if (typeof AOS !== 'undefined') {
    AOS.init({ duration: 750, easing: 'ease-out-cubic', once: true, offset: 50 });
    document.documentElement.classList.add('aos-ready');
  } else {
    document.documentElement.classList.add('aos-fallback');
  }

  if (typeof gsap !== 'undefined') {
    const hero = document.querySelector('.v2-hero');
    if (hero) {
      const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });
      gsap.set('.v2-hero__img', { scale: 1.16 });
      tl.to('.v2-hero__img', { scale: 1.06, duration: 1.6, ease: 'power2.out' }, 0)
        .from('.v2-kicker-row', { y: 16, opacity: 0, duration: 0.5 }, 0.2)
        .from('.v2-brand', { y: 40, opacity: 0, duration: 0.8 }, 0.3)
        .from('.v2-headline', { y: 20, opacity: 0, duration: 0.55 }, 0.48)
        .from('.v2-lead', { y: 16, opacity: 0, duration: 0.5 }, 0.58)
        .from('.v2-hero__actions', { y: 14, opacity: 0, duration: 0.45 }, 0.68)
        .from('.v2-stat, .v2-stat__link', { y: 18, opacity: 0, duration: 0.45, stagger: 0.06 }, 0.72)
        .from('.v2-hero__bottom', { opacity: 0, duration: 0.5 }, 0.9);

      if (typeof ScrollTrigger !== 'undefined') {
        gsap.to('.v2-hero__img', {
          scale: 1.12,
          ease: 'none',
          scrollTrigger: {
            trigger: '.v2-hero',
            start: 'top top',
            end: 'bottom top',
            scrub: true,
          },
        });
      }
    }

    if (typeof ScrollTrigger !== 'undefined') {
      gsap.utils.toArray('.v2-story__visual img').forEach((img) => {
        gsap.from(img, {
          scrollTrigger: { trigger: img, start: 'top 85%' },
          scale: 1.12,
          duration: 1.3,
          ease: 'power2.out',
        });
      });
    }
  }

  // CountUp fallback for any remaining counters
  const counters = document.querySelectorAll('.countup');
  if (counters.length) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        const target = parseInt(el.dataset.target || '0', 10);
        if (typeof countUp !== 'undefined' && countUp.CountUp) {
          const anim = new countUp.CountUp(el, target, { duration: 2, separator: ',' });
          if (!anim.error) anim.start();
        } else {
          let current = 0;
          const step = Math.max(1, Math.floor(target / 50));
          const timer = setInterval(() => {
            current += step;
            if (current >= target) { current = target; clearInterval(timer); }
            el.textContent = String(current);
          }, 28);
        }
        io.unobserve(el);
      });
    }, { threshold: 0.35 });
    counters.forEach((c) => io.observe(c));
  }
})();
