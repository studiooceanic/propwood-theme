 



  // Navbar: expand to full width after scrolling
  var header = document.querySelector('.pw-header');
  function onScroll() {
    header.classList.toggle('is-scrolled', window.scrollY > 40);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();


    // Client logos: two Swiper rows moving in opposite directions
 document.addEventListener('DOMContentLoaded', function () {

  // Navbar scroll effect
  var header = document.querySelector('.pw-header');
  if (header) {
    var onScroll = function () {
      header.classList.toggle('is-scrolled', window.scrollY > 40);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // Client logos: two Swiper rows in opposite directions
  function logoRow(selector, reverse) {
    var el = document.querySelector(selector);
    if (!el || typeof Swiper === 'undefined') return;

    new Swiper(el, {
      slidesPerView: 'auto',
      spaceBetween: 0,
      loop: true,
      loopAdditionalSlides: 6,
      speed: 6000,
      allowTouchMove: false,
      autoplay: {
        delay: 0,
        disableOnInteraction: false,
        reverseDirection: reverse
      }
    });
  }
  logoRow('.pw-clients__row--1', false);
  logoRow('.pw-clients__row--2', true);

});
