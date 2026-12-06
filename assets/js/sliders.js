/**
 * Sliders — Swiper + GLightbox
 */
(function () {
  if (typeof Swiper !== 'undefined' && document.querySelector('.featured-swiper')) {
    new Swiper('.featured-swiper', {
      slidesPerView: 1.15,
      spaceBetween: 20,
      loop: true,
      speed: 700,
      autoplay: { delay: 4000, disableOnInteraction: false },
      navigation: {
        nextEl: '.featured-next',
        prevEl: '.featured-prev',
      },
      breakpoints: {
        576: { slidesPerView: 2 },
        992: { slidesPerView: 3 },
        1200: { slidesPerView: 4 },
      },
    });
  }

  if (typeof GLightbox !== 'undefined') {
    GLightbox({ selector: '.glightbox', touchNavigation: true, loop: true });
  }
})();
