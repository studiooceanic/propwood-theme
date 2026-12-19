 



  // Navbar: expand to full width after scrolling
  var header = document.querySelector('.pw-header');
  function onScroll() {
    header.classList.toggle('is-scrolled', window.scrollY > 40);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();


    // Client logos: two Swiper rows moving in opposite directions
  function logoRow(selector, reverse) {
    var el = document.querySelector(selector);
    if (!el || typeof Swiper === 'undefined') return;

    new Swiper(el, {
      slidesPerView: 'auto',
      spaceBetween: 0,
      loop: true,
      loopAdditionalSlides: 6,
      speed: 6000,                  // larger = slower
      allowTouchMove: false,
      autoplay: {
        delay: 0,
        disableOnInteraction: false,
        reverseDirection: reverse   // true = moves right
      }
    });
  }
  logoRow('.pw-clients__row--1', false);
  logoRow('.pw-clients__row--2', true);
