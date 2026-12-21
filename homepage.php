<?php
/*
Template Name: Home Page
*/
get_header(); ?>

<main> 
   <!-- =====================================================
     1. HERO  (video background)
     ACF group: hero
       hero_videos (repeater, max 3) -> video (file, mp4), poster (image)
       hero_headline (text), hero_text (textarea)
       hero_button_1 (link), hero_button_2 (link)
     ===================================================== -->
<section class="pw-hero" id="home">
  <div class="pw-hero__videos">
    <!-- repeat: hero_videos -->
    <video autoplay muted loop playsinline preload="metadata" poster="assets/img/hero-poster-1.jpg" aria-hidden="true">
      <source src="https://propwood.in/beta/wp-content/uploads/2026/12/main-video.mp4" type="video/mp4">
    </video>
    <!-- <video autoplay muted loop playsinline preload="metadata" poster="assets/img/hero-poster-2.jpg" aria-hidden="true">
      <source src="https://propwood.in/beta/wp-content/uploads/2026/12/hero-2.mp4" type="video/mp4">
    </video>
    <video autoplay muted loop playsinline preload="metadata" poster="assets/img/hero-poster-3.jpg" aria-hidden="true">
      <source src="https://propwood.in/beta/wp-content/uploads/2026/12/hero-3.mp4" type="video/mp4">
    </video> -->
    <!-- /repeat -->
  </div>

  <div class="container pw-hero__content">
    <h1>Exhibition stands, events and weddings.</h1>
    <p class="pw-hero__lead">Designed, built and delivered by one team, from our own workshop.</p>
    <div class="d-flex flex-wrap gap-3">
      <a class="btn pw-btn" href="#contact">Get a free 3D design</a>
      <a class="btn pw-btn pw-btn--ghost" href="#work">See our work</a>
    </div>
  </div>


  <!-- <button class="pw-hero__pause" type="button" aria-label="Pause background videos">
    <svg class="i-pause" viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M7 5h3.5v14H7zM13.5 5H17v14h-3.5z"/></svg>
    <svg class="i-play" viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
  </button> -->


  

</section>

<section class="pw-clients" aria-label="Brands we have worked with">
  <div class="swiper pw-clients__row pw-clients__row--1">
    <ul class="swiper-wrapper pw-clients__list">
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-1.webp" alt="LG"></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-2.webp" alt="DuPont"></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-3.webp" alt="Brother"></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-4.webp" alt="Axitec"></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-5.webp" alt="Kerry"></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-6.webp" alt="Da Vinci Gourmet"></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-7.webp" alt="Rezlive"></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-8.webp" alt="Gautam Solar"></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-9.webp" alt="Woodland"></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-10.webp" alt="LEAP"></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-5.webp" alt="Kerry"></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-6.webp" alt="Da Vinci Gourmet"></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-7.webp" alt="Rezlive"></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-8.webp" alt="Gautam Solar"></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-9.webp" alt="Woodland"></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-10.webp" alt="LEAP"></li></ul>
    </ul>
  </div>

  <div class="swiper pw-clients__row pw-clients__row--2" aria-hidden="true">
    <ul class="swiper-wrapper pw-clients__list">
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-1.webp" alt=""></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-2.webp" alt=""></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-3.webp" alt=""></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-4.webp" alt=""></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-5.webp" alt=""></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-6.webp" alt=""></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-7.webp" alt=""></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-8.webp" alt=""></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-9.webp" alt=""></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-10.webp" alt=""></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-5.webp" alt="Kerry"></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-6.webp" alt="Da Vinci Gourmet"></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-7.webp" alt="Rezlive"></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-8.webp" alt="Gautam Solar"></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-9.webp" alt="Woodland"></li>
      <li class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-10.webp" alt="LEAP"></li>
    </ul>
  </div>
</section>



<!-- =====================================================
     2. ABOUT
     ACF group: about
       about_title (text), about_text (textarea)
       about_stats (repeater) -> number (text), label (text)
       about_images (gallery, 3 images)
     ===================================================== -->
<section class="pw-section pw-about" id="about">
  <div class="container">
    <div class="row align-items-center g-4 g-lg-5">

      <div class="col-lg-5">
        <h2>We are Propwood.</h2>
        <p class="pw-lead">An exhibitions, events and wedding production company with over 20 years of experience, in India and internationally.  </p>
        <p class="pw-about__text">We take your idea from concept and design to fabrication and on-site execution. Everything is planned, built and installed by one team, so every detail arrives the way you imagined it.</p>

        <ul class="pw-points">
          <li>One team from concept to installation</li>
          <li>Built in our own 6,000 sq.ft workshop</li>
          <li>Official booth contractor of Informa Markets for 7 years</li>
        </ul>

        <div class="d-flex flex-wrap gap-3 mt-4">
          <a class="btn pw-btn" href="#contact">Talk to our team</a>
          <!-- <a class="btn pw-btn pw-btn--outline" href="https://propwood.in/beta/wp-content/uploads/2026/12/Propwood-Portfolio-2026.pdf" target="_blank" rel="noopener">Download portfolio</a> -->
        </div>
        <!-- <dl class="pw-stats"> 
          <div><dt>20+</dt><dd>Years of experience</dd></div>
          <div><dt>1,000+</dt><dd>Clients served</dd></div>
          <div><dt>70+</dt><dd>Exhibition booths built in India</dd></div>
          <div><dt>6,000</dt><dd>Sq.ft in-house workshop</dd></div> 
        </dl> -->
      </div>

      <div class="col-lg-7">
        <div class="pw-collage">
           <figure class="pw-frame pw-collage__a">
          <img class="pw-collage__a" src="https://propwood.in/beta/wp-content/uploads/2026/12/about-1.webp" alt="Exhibition stand built by Propwood with warm lighting" loading="lazy">

           </figure>
            <!-- <figure class="pw-frame pw-collage__a">
          <img class="pw-collage__b" src="https://propwood.in/beta/wp-content/uploads/2026/12/about-2.webp" alt="Food exhibition stand with a feature wall" loading="lazy">

            </figure>
             <figure class="pw-frame pw-collage__a">
          <img class="pw-collage__c" src="https://propwood.in/beta/wp-content/uploads/2026/12/about-3.webp" alt="Solar exhibition stand in orange and white" loading="lazy">

             </figure> -->
        </div>
      </div>

    </div>
  </div>
</section>

<section class="pw-milestones" id="milestones">
  <div class="container">
    <h2 class="pw-milestones__title">Our Milestones</h2>

    <div class="row g-0 pw-milestones__row">

      <div class="col-6 col-md-3 pw-stat">
        <p class="pw-stat__num"><span>20</span><i>+</i></p>
        <p class="pw-stat__label">Years of experience</p>
      </div>

      <div class="col-6 col-md-3 pw-stat">
        <p class="pw-stat__num"><span>1,000</span><i>+</i></p>
        <p class="pw-stat__label">Clients served</p>
      </div>

      <div class="col-6 col-md-3 pw-stat">
        <p class="pw-stat__num"><span>70</span><i>+</i></p>
        <p class="pw-stat__label">Exhibition booths built in India</p>
      </div>

      <div class="col-6 col-md-3 pw-stat">
        <p class="pw-stat__num"><span>9</span><i>+</i></p>
        <p class="pw-stat__label">Locations across India, Europe and Dubai</p>
      </div>

    </div>
  </div>
</section>


<!-- =====================================================
     3. SERVICES  (alternating image / text rows)
     ACF repeater: services
       image (image), title (text), text (textarea),
       points (repeater -> point text), link (link)
     ===================================================== -->
<section class="pw-section pw-section--white" id="services">
  <div class="container">
    <h2 class="text-center pw-section__title">What we build</h2>
 

<div class="pw-timeline">
  <div class="pw-timeline__line"><span class="pw-timeline__fill"></span></div>


    <!-- repeat: services -->
    <article class="row align-items-center g-4 g-lg-5 pw-service">
      <span class="pw-dot  " aria-hidden="true"> </span>
      <div class="col-lg-5">
        <img src="https://propwood.in/beta/wp-content/uploads/2026/12/service-exhibitions.webp" alt="Custom exhibition stand for Smartgrid Analytics" loading="lazy">
      </div>
      <div class="col-lg-5 offset-lg-2">
        <h3>Exhibition stands</h3>
        <p>Custom stands for trade shows across India, from compact 36 sqm booths to double-storey builds over 200 sqm.</p>
        <ul class="pw-list">
          <li>Free 3D design and quote</li>
          <li>Fabricated in our own workshop</li>
          <li>On-site installation and dismantling</li>
        </ul>
        <a class="pw-link" href="#contact">Get a free 3D design</a>
      </div>
    </article>

    <article class="row align-items-center g-4 g-lg-5 pw-service pw-service--flip">
      <span class="pw-dot " aria-hidden="true"></span>
      <div class="col-lg-5 offset-lg-2 order-lg-2">
        <img src="https://propwood.in/beta/wp-content/uploads/2026/12/service-international.webp" alt="International exhibition stand for SteriMax" loading="lazy">
      </div>
      <div class="col-lg-5 order-lg-1">
        <h3>International exhibitions</h3>
        <p>Stands for shows in Europe and Dubai, built with our production unit in Frankfurt.</p>
        <ul class="pw-list">
          <li>Hanover, Frankfurt, Milan, Cologne, Paris, Berlin</li>
          <li>Local build team on the ground</li>
          <li>One point of contact from India</li>
        </ul>
        <a class="pw-link" href="#contact">Plan an overseas stand</a>
      </div>
    </article>

    <article class="row align-items-center g-4 g-lg-5 pw-service">
      <span class="pw-dot " aria-hidden="true"></span>
      <div class="col-lg-5">
        <img src="https://propwood.in/beta/wp-content/uploads/2026/12/service-events.webp" alt="Event setup with warm lighting and styled seating" loading="lazy">
      </div> 
      <div class="col-lg-5 offset-lg-2">
        <h3>Events</h3>
        <p>Brand events, launches and corporate experiences, handled by one team from first idea to final setup.</p>
        <ul class="pw-list">
          <li>Concept and creative direction</li>
          <li>Custom design and fabrication</li>
          <li>Run on site by our crew</li>
        </ul>
        <a class="pw-link" href="#contact">Talk to us about your event</a>
      </div>
    </article>

    <article class="row align-items-center g-4 g-lg-5 pw-service pw-service--flip">
      <span class="pw-dot " aria-hidden="true"></span>
      <div class="col-lg-5 offset-lg-2 order-lg-2">
        <img src="https://propwood.in/beta/wp-content/uploads/2026/12/service-weddings.webp" alt="Pastel styled setup with flowers and soft lighting" loading="lazy">
      </div>
      <div class="col-lg-5 order-lg-1">
        <h3>Weddings</h3>
        <p>Stages, mandaps and venue design, planned, built and installed by the same team so nothing is lost between ideas and execution.</p>
        <ul class="pw-list">
          <li>Design that follows your theme</li>
          <li>Built in-house, not outsourced</li>
          <li>Planning through to final setup</li>
        </ul>
        <a class="pw-link" href="#contact">Plan your wedding setup</a>
      </div>
    </article>
    <!-- /repeat -->

    </div>

  </div>
</section>

</main>

<?php get_footer(); ?>