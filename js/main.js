 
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
        pauseOnMouseEnter: true,
        reverseDirection: reverse
      }
    });
  }
  logoRow('.pw-clients__row--1', false);
  logoRow('.pw-clients__row--2', true);

});


  // Services timeline: line fills as you scroll
  var timeline = document.querySelector('.pw-timeline');
  if (timeline) {
    var tLine = timeline.querySelector('.pw-timeline__line');
    var tFill = timeline.querySelector('.pw-timeline__fill');
    var tDots = timeline.querySelectorAll('.pw-dot');

    var dotCenter = function (dot) {      // dot position inside the timeline
      var t = timeline.getBoundingClientRect();
      var d = dot.getBoundingClientRect();
      return d.top - t.top + d.height / 2;
    };

    var layoutTimeline = function () {
      var first = dotCenter(tDots[0]);
      var last = dotCenter(tDots[tDots.length - 1]);
      tLine.style.top = first + 'px';
      tLine.style.height = (last - first) + 'px';
      updateTimeline();
    };

    var updateTimeline = function () {
      var t = timeline.getBoundingClientRect();
      var ref = window.innerHeight * 0.6;               // the "reading line" on screen
      var first = dotCenter(tDots[0]);
      var total = dotCenter(tDots[tDots.length - 1]) - first;
      var y = ref - t.top;                              // reading line, inside the timeline
      var fill = Math.max(0, Math.min(total, y - first));
      tFill.style.height = fill + 'px';
      tDots.forEach(function (dot) {
        dot.classList.toggle('is-active', dotCenter(dot) <= y);
      });
    };

    window.addEventListener('scroll', updateTimeline, { passive: true });
    window.addEventListener('resize', layoutTimeline);
    window.addEventListener('load', layoutTimeline);    // after images have loaded
    if ('ResizeObserver' in window) new ResizeObserver(layoutTimeline).observe(timeline);
    layoutTimeline();
  }
