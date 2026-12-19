
  // Navbar: expand to full width after scrolling
  var header = document.querySelector('.pw-header');
  function onScroll() {
    header.classList.toggle('is-scrolled', window.scrollY > 40);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
