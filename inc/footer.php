<?php
/**
 * Layout Footer Wrapper
 */
?>
</main>
<?php include BASE_PATH . '/components/footer.php'; ?>

<!-- Libraries -->
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@studio-freight/lenis@1.0.42/bundled/lenis.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/glightbox@3.3.0/dist/js/glightbox.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/countup.js@2.8.0/dist/countUp.umd.js"></script>

<!-- App Scripts -->
<script src="<?= asset_ver('assets/js/loader.js') ?>"></script>
<script src="<?= asset_ver('assets/js/cursor.js') ?>"></script>
<script src="<?= asset_ver('assets/js/navigation.js') ?>"></script>
<script src="<?= asset_ver('assets/js/animations.js') ?>"></script>
<script src="<?= asset_ver('assets/js/sliders.js') ?>"></script>
<script src="<?= asset_ver('assets/js/main.js') ?>"></script>
<script>
  // If AOS CDN fails, unhide animated sections (prevents "blank / broken" live pages)
  window.addEventListener('load', function () {
    if (typeof AOS === 'undefined') {
      document.documentElement.classList.add('aos-fallback');
    }
  });
  setTimeout(function () {
    if (!document.documentElement.classList.contains('aos-ready')) {
      document.documentElement.classList.add('aos-fallback');
    }
  }, 2500);
</script>
</body>
</html>
