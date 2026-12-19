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
      <source src="https://propwood.in/beta/wp-content/uploads/2026/12/hero-1.mp4" type="video/mp4">
    </video>
    <video autoplay muted loop playsinline preload="metadata" poster="assets/img/hero-poster-2.jpg" aria-hidden="true">
      <source src="https://propwood.in/beta/wp-content/uploads/2026/12/hero-2.mp4" type="video/mp4">
    </video>
    <video autoplay muted loop playsinline preload="metadata" poster="assets/img/hero-poster-3.jpg" aria-hidden="true">
      <source src="https://propwood.in/beta/wp-content/uploads/2026/12/hero-3.mp4" type="video/mp4">
    </video>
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
  

  <button class="pw-hero__pause" type="button" aria-label="Pause background videos">
    <svg class="i-pause" viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M7 5h3.5v14H7zM13.5 5H17v14h-3.5z"/></svg>
    <svg class="i-play" viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
  </button>
</section>

</main>

<?php get_footer(); ?>