/**
 * Page Loader
 */
(function () {
  const loader = document.getElementById('pageLoader');
  if (!loader) return;

  window.addEventListener('load', () => {
    setTimeout(() => loader.classList.add('is-done'), 400);
  });

  // Fallback
  setTimeout(() => loader.classList.add('is-done'), 3500);
})();
