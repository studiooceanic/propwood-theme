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

<section>
   <div class="pw-clients" aria-label="Brands we have worked with">

  <!-- Row 1: moves left -->
  <div class="swiper pw-clients__row pw-clients__row--1">
    <div class="swiper-wrapper">
      <div class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-1.webp" alt="LG"></div>
      <div class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-2.webp" alt="DuPont"></div>
      <div class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-3.webp" alt="Brother"></div>
      <div class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-4.webp" alt="Axitec"></div>
      <div class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-5.webp" alt="Kerry"></div>
      <div class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-6.webp" alt="Da Vinci Gourmet"></div>
      <div class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-7.webp" alt="Rezlive"></div>
      <div class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-8.webp" alt="Gautam Solar"></div>
      <div class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-9.webp" alt="Woodland"></div>
      <div class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-10.webp" alt="LEAP"></div> 
    </div>
  </div>

  <!-- Row 2: moves right (different order so the rows don't look the same) -->
  <div class="swiper pw-clients__row pw-clients__row--2">
    <div class="swiper-wrapper">
      <div class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-1.webp" alt="Farmley"></div>
      <div class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-2.webp" alt="etrav"></div>
      <div class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-3.webp" alt="LEAP"></div>
      <div class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-4.webp" alt="Woodland"></div>
      <div class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-5.webp" alt="Gautam Solar"></div>
      <div class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-6.webp" alt="Rezlive"></div>
      <div class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-7.webp" alt="Da Vinci Gourmet"></div>
      <div class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-8.webp" alt="Kerry"></div>
      <div class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-9.webp" alt="Axitec"></div>
      <div class="swiper-slide"><img src="https://propwood.in/beta/wp-content/uploads/2026/12/client-10.webp" alt="Brother"></div> 
    </div>
  </div>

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
        <p class="pw-lead">An exhibitions, events and wedding production company with over 20 years of experience, in India and internationally. We take your idea from concept and design to fabrication and on-site execution.</p>

        <dl class="pw-stats">
          <!-- repeat: about_stats -->
          <div><dt>20+</dt><dd>Years of experience</dd></div>
          <div><dt>1,000+</dt><dd>Clients served</dd></div>
          <div><dt>70+</dt><dd>Exhibition booths built in India</dd></div>
          <div><dt>6,000</dt><dd>Sq.ft in-house workshop</dd></div>
          <!-- /repeat -->
        </dl>
      </div>

      <div class="col-lg-7">
        <div class="pw-collage">
          <img class="pw-collage__a" src="https://propwood.in/beta/wp-content/uploads/2026/12/about-1.webp" alt="Exhibition stand built by Propwood with warm lighting" loading="lazy">
          <img class="pw-collage__b" src="https://propwood.in/beta/wp-content/uploads/2026/12/about-2.webp" alt="Food exhibition stand with a feature wall" loading="lazy">
          <img class="pw-collage__c" src="https://propwood.in/beta/wp-content/uploads/2026/12/about-3.webp" alt="Solar exhibition stand in orange and white" loading="lazy">
        </div>
      </div>

    </div>
  </div>
</section>

</main>

<?php get_footer(); ?>