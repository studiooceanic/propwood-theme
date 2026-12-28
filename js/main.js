 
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

  var aboutGallery = document.querySelector('.pw-about__swiper');
  if (aboutGallery && typeof Swiper !== 'undefined') {
    new Swiper(aboutGallery, {
      slidesPerView: 1,
      loop: true,
      speed: 800,
      autoplay: {
        delay: 3500,
        disableOnInteraction: false
      }
    });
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




  // Homepage scroll reveal: remove this block and its CSS to disable.
  if (document.querySelector('.pw-hero')) {
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if ('IntersectionObserver' in window && !reduceMotion) {
      var revealTargets = document.querySelectorAll(
        '.pw-hero__content > *, #services .pw-service > .col-lg-5, ' +
        'main > section:not(.pw-hero):not(.pw-clients) .container > :not(.row), ' +
        'main > section:not(.pw-hero):not(.pw-clients) .container > .row > *, ' +
        'main > section:not(.pw-hero):not(.pw-clients) .container-fluid > :not(.row), ' +
        'main > section:not(.pw-hero):not(.pw-clients) .container-fluid > .row > *'
      );
      var revealObserver = new IntersectionObserver(function (entries, observer) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

      revealTargets.forEach(function (target) {
        target.classList.add('pw-scroll-reveal');
        revealObserver.observe(target);
      });
    }
  }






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




// =======================
// =======================
  // Video swiper
  var vSwiperEl = document.querySelector('.pw-vswiper');
  if (vSwiperEl && typeof Swiper !== 'undefined') {

    new Swiper(vSwiperEl, {
      slidesPerView: 1.4,
      spaceBetween: 18,
      grabCursor: true,
      freeMode: { enabled: true, sticky: false },     // smooth drag scroll
      scrollbar: { el: '.pw-vswiper__bar', draggable: true },
      navigation: { nextEl: '.pw-vnext', prevEl: '.pw-vprev' },
      breakpoints: {
        576:  { slidesPerView: 2.4, spaceBetween: 22 },
        992:  { slidesPerView: 3.4, spaceBetween: 26 },
        1200: { slidesPerView: 4, spaceBetween: 28, freeMode: false }
      }
    });

    var cards = vSwiperEl.querySelectorAll('.pw-vcard');

    function setPlaying(card, playing) {
      card.classList.toggle('is-playing', playing);
      card.querySelector('.pw-vcard__btn').setAttribute('aria-label', playing ? 'Pause video' : 'Play video');
    }

    cards.forEach(function (card) {
      var video = card.querySelector('video');
      var media = card.querySelector('.pw-vcard__media');

      function toggle() {
        if (video.paused) {
          cards.forEach(function (other) {            // only one video plays at a time
            var v = other.querySelector('video');
            if (other !== card && !v.paused) { v.pause(); }
          });
          video.play();
        } else {
          video.pause();
        }
      }

      media.addEventListener('click', toggle);        // click the video or the button
      video.addEventListener('play',  function () { setPlaying(card, true); });
      video.addEventListener('pause', function () { setPlaying(card, false); });
      video.addEventListener('ended', function () { video.currentTime = 0; setPlaying(card, false); });
    });
  }




  // Stands at a glance: bars grow and numbers count up when scrolled into view
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var countUp = function (el, delay, format) {
    var end = parseInt(el.getAttribute('data-count'), 10);
    var start = null, duration = 1400;
    var step = function (ts) {
      if (!start) start = ts;
      var p = Math.min((ts - start) / duration, 1);
      var eased = 1 - Math.pow(1 - p, 3);
      var value = Math.round(end * eased);
      el.textContent = format ? value.toLocaleString('en-IN') : value;
      if (p < 1) requestAnimationFrame(step);
    };
    el.textContent = '0';
    setTimeout(function () { requestAnimationFrame(step); }, delay);
  };

  var bars = document.querySelectorAll('.pw-bar');
  if (bars.length) {
    var barObserver = new IntersectionObserver(function (entries, obs) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        var row = entry.target;
        row.classList.add('is-in');
        var num = row.querySelector('[data-count]');
        var i = parseInt(getComputedStyle(row).getPropertyValue('--i'), 10) || 0;
        if (num && !reduce) countUp(num, i * 120);
        obs.unobserve(row);                             // play once
      });
    }, { threshold: 0.4 });

    bars.forEach(function (row) {
      if (reduce) { row.classList.add('is-in'); return; }
      barObserver.observe(row);
    });
  }

  var milestoneNumbers = document.querySelectorAll('.pw-stat__num [data-count]');
  if (milestoneNumbers.length && !reduce && 'IntersectionObserver' in window) {
    var milestoneObserver = new IntersectionObserver(function (entries, obs) {
      entries.forEach(function (entry, index) {
        if (!entry.isIntersecting) return;
        countUp(entry.target, index * 100, true);
        obs.unobserve(entry.target);
      });
    }, { threshold: 0.4 });

    milestoneNumbers.forEach(function (number) {
      milestoneObserver.observe(number);
    });
  }






  // Testimonials: auto-scrolling Swiper
  var rEl = document.querySelector('.pw-rswiper');
  if (rEl && typeof Swiper !== 'undefined') {
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    new Swiper(rEl, {
      loop: true,
      loopAdditionalSlides: 3,
      slidesPerView: 1.08,
      spaceBetween: 18,
      speed: 900,
      grabCursor: true,
      autoplay: reduceMotion ? false : {
        delay: 3800,
        disableOnInteraction: false,
        pauseOnMouseEnter: true
      },
      pagination: { el: '.pw-rswiper__bar', type: 'progressbar' },
      breakpoints: {
        768:  { slidesPerView: 2.1, spaceBetween: 22 },
        1100: { slidesPerView: 3,   spaceBetween: 28 }
      }
    });
  }



    // Enquiry popup: pre-select the service from the clicked button
  var enquiry = document.getElementById('enquiryModal');
  if (enquiry) {
    enquiry.addEventListener('show.bs.modal', function (event) {
      var trigger = event.relatedTarget;                       // the button that was clicked
      var service = trigger && trigger.getAttribute('data-service');
      var select = enquiry.querySelector('#eq-service');
      if (service && select) {
        Array.prototype.forEach.call(select.options, function (opt) {
          if (opt.text === service) select.value = opt.value;
        });
      }
    });
  }

});