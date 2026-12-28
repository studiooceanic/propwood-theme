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
    <video autoplay muted loop playsinline preload="metadata" poster="assets/img/hero-poster-1.jpg" aria-hidden="true">
      <source src="https://propwood.in/beta/wp-content/uploads/2026/12/main-video.mp4" type="video/mp4">
    </video> 
  </div>

  <div class="container pw-hero__content">
    <h1>Exhibition stands, events and weddings.</h1>
    <p class="pw-hero__lead">Designed, built and delivered by one team, from our own workshop.</p>
    <div class="d-flex flex-wrap gap-3">
      <a class="btn pw-btn" href="https://propwood.in/beta/contact-us/">Get a free 3D design</a>
      <a class="btn pw-btn pw-btn--ghost" href="#work">See our work</a>
    </div>
  </div>
  <!-- -->

   <!-- <button class="pw-hero__pause" type="button" aria-label="Pause background videos">
    <svg class="i-pause" viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M7 5h3.5v14H7zM13.5 5H17v14h-3.5z"/></svg>
    <svg class="i-play" viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
  </button>  -->
</section>

<!-- ======== Client logo slider ============= -->
<!-- ===================== -->
<!-- ===================== -->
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
          <a class="btn pw-btn" href="https://propwood.in/beta/contact-us/">Talk to our team</a>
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
        <div class="pw-about__collage-frame">
          <div class="pw-collage pw-about__swiper swiper" aria-label="About Propwood gallery">
            <div class="swiper-wrapper">
              <figure class="pw-frame pw-collage__a swiper-slide">
                <img class="pw-collage__a" src="https://propwood.in/beta/wp-content/uploads/2026/12/about-1.webp" alt="Exhibition stand built by Propwood with warm lighting" loading="lazy">
              </figure>
              <figure class="pw-frame pw-collage__a swiper-slide">
                <img class="pw-collage__b" src="https://propwood.in/beta/wp-content/uploads/2026/12/about-1.webp" alt="Food exhibition stand with a feature wall" loading="lazy">
              </figure>
              <figure class="pw-frame pw-collage__a swiper-slide">
                <img class="pw-collage__c" src="https://propwood.in/beta/wp-content/uploads/2026/12/about-1.webp" alt="Solar exhibition stand in orange and white" loading="lazy">
              </figure>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>



<!-- ============= Milestone section stats ================ -->
<!-- ============================= -->
<!-- ============================= -->
<section class="pw-milestones" id="milestones">
  <div class="container">
    <h2 class="pw-milestones__title">Our Milestones</h2>

    <div class="row g-0 pw-milestones__row">

      <div class="col-6 col-md-3 pw-stat">
        <p class="pw-stat__num"><span data-count="20">20</span><i>+</i></p>
        <p class="pw-stat__label">Years of experience</p>
      </div>

      <div class="col-6 col-md-3 pw-stat">
        <p class="pw-stat__num"><span data-count="1000">1,000</span><i>+</i></p>
        <p class="pw-stat__label">Clients served</p>
      </div>

      <div class="col-6 col-md-3 pw-stat">
        <p class="pw-stat__num"><span data-count="70">70</span><i>+</i></p>
        <p class="pw-stat__label">Exhibition booths built in India</p>
      </div>

      <div class="col-6 col-md-3 pw-stat">
        <p class="pw-stat__num"><span data-count="9">9</span><i>+</i></p>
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
    <div class="main-title">
        <h2 class="text-center pw-section__title">What we <span>build</span></h2>
    </div>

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
        <!-- <a class="pw-link" href="https://propwood.in/beta/contact-us/"> -->
          <a class="pw-link" href="#" data-bs-toggle="modal" data-bs-target="#enquiryModal" data-service="Exhibition stand">
          Get a free 3D design</a>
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
        <!-- <a class="pw-link" href="https://propwood.in/beta/contact-us/"> -->
        <a class="pw-link" href="#" data-bs-toggle="modal" data-bs-target="#enquiryModal" data-service="Exhibition stand">
          Plan an overseas stand</a>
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
        <!-- <a class="pw-link" href="https://propwood.in/beta/contact-us/"> -->
        <a class="pw-link" href="#" data-bs-toggle="modal" data-bs-target="#enquiryModal" data-service="Exhibition stand">
          Talk to us about your event</a>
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
        <!-- <a class="pw-link" href="https://propwood.in/beta/contact-us/"> -->
        <a class="pw-link" href="#" data-bs-toggle="modal" data-bs-target="#enquiryModal" data-service="Exhibition stand">
          Plan your wedding setup</a>
      </div>
    </article> 

    </div>

  </div>
</section>




<!-- =====================================================
     5. OUR WORK
     ACF repeater: works -> image, client (text), show (text), link
     ===================================================== -->
<!-- =========================================== -->
<section class="pw-section  " id="work">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 pw-section__title-row">
      <h2 class="mb-0">Selected work</h2>
      <a class="pw-link" href="https://propwood.in/beta/contact-us/">Start your project</a>
    </div>

    <div class="row g-3"> 
      <div class="col-md-7">
        <a class="pw-work" href="https://propwood.in/beta/contact-us/">
          <img src="https://propwood.in/beta/wp-content/uploads/2026/12/work-leap.webp" alt="LEAP India stand" loading="lazy">
          <span class="pw-work__text"><strong>LEAP India</strong><small>Bharat Mobility Global Expo</small></span>
        </a>
      </div>
      <div class="col-md-5">
        <a class="pw-work" href="https://propwood.in/beta/contact-us/">
          <img src="https://propwood.in/beta/wp-content/uploads/2026/12/work-gautam.webp" alt="Gautam Solar stand" loading="lazy">
          <span class="pw-work__text"><strong>Gautam Solar</strong><small>REI Expo · 228 sqm</small></span>
        </a>
      </div>
      <div class="col-md-5">
        <a class="pw-work" href="https://propwood.in/beta/contact-us/">
          <img src="https://propwood.in/beta/wp-content/uploads/2026/12/work-kerry.webp" alt="Kerry Ingredients stand" loading="lazy">
          <span class="pw-work__text"><strong>Kerry Ingredients</strong><small>AAHAR · 120 sqm</small></span>
        </a>
      </div>
      <div class="col-md-7">
        <a class="pw-work" href="https://propwood.in/beta/contact-us/">
          <img src="https://propwood.in/beta/wp-content/uploads/2026/12/work-kehem.webp" alt="Kehems Technologies stand" loading="lazy">
          <span class="pw-work__text"><strong>Kehems Technologies</strong><small>ACREX India</small></span>
        </a>
      </div>
      <div class="col-md-7">
        <a class="pw-work" href="https://propwood.in/beta/contact-us/">
          <img src="https://propwood.in/beta/wp-content/uploads/2026/12/work-davinci.webp" alt="Da Vinci Gourmet stand" loading="lazy">
          <span class="pw-work__text"><strong>Da Vinci Gourmet</strong><small>AAHAR · 60 sqm</small></span>
        </a>
      </div>
      <div class="col-md-5">
        <a class="pw-work" href="https://propwood.in/beta/contact-us/">
          <img src="https://propwood.in/beta/wp-content/uploads/2026/12/work-etrav.webp" alt="etrav stand" loading="lazy">
          <span class="pw-work__text"><strong>etrav and Eagle Crest</strong><small>SATTE India · 108 sqm</small></span>
        </a>
      </div>
      <!-- /repeat -->
    </div>
  </div>
</section>



 

<!--================== Section Why choose us =======================-->
<!-- =============================================== -->
<!-- =============================================== -->
<!-- =============================================== -->
<section class="why-choose-section">
  <div class="container">
    <div class="main-title">
      <h2 class="text-center why-choose-title">Why brands <span>choose us </span></h2>
      <p>Plan your next exhibition, event or wedding with a team that designs, fabricates and installs everything under one roof. Every detail is crafted in our own workshop, blending professional precision with over 20 years of hands-on experience.</p>
    </div>
    
    <div class="accordion-cards-container">
      <!-- Card 01 -->
      <div class="why-card card-dark">
        <div class="why-card-num">01</div>
        <div class="why-card-content">
          <div class="why-icon">
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
              <path d="M3 21V9l6 4V9l6 4V6l6 3v12H3Z"></path>
              <path d="M7 17h2m3 0h2m3 0h2"></path>
            </svg>
          </div>
          <h3 class="why-card-heading">In-house workshop</h3>
          <p class="why-card-desc">
            A 6,000 sq.ft workshop where our own team fabricates every stand.
          </p>
        </div>
      </div>

      <!-- Card 02 -->
      <div class="why-card card-sand">
        <div class="why-card-num">02</div>
        <div class="why-card-content">
          <div class="why-icon">
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
              <path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"></path>
              <path d="m4.3 7.7 7.7 4.4 7.7-4.4M12 12v9"></path>
            </svg>
          </div>
          <h3 class="why-card-heading">Free 3D design</h3>
          <p class="why-card-desc">
            See your stand in 3D, with a quote, before a single panel is built.
          </p>
        </div>
      </div>

      <!-- Card 03 -->
      <div class="why-card card-light">
        <div class="why-card-num">03</div>
        <div class="why-card-content">
          <div class="why-icon">
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
              <circle cx="12" cy="12" r="9"></circle>
              <path d="M12 7v5l3 2"></path>
            </svg>
          </div>
          <h3 class="why-card-heading">20+ years of experience</h3>
          <p class="why-card-desc">
            Over two decades of exhibitions, with 1,000+ clients served.
          </p>
        </div>
      </div>

      <!-- Card 04 -->
      <div class="why-card card-accent">
        <div class="why-card-num">04</div>
        <div class="why-card-content">
          <div class="why-icon">
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
              <circle cx="12" cy="12" r="9"></circle>
              <path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"></path>
            </svg>
          </div>
          <h3 class="why-card-heading">India and Europe</h3>
          <p class="why-card-desc">
            Stands across India, backed by a production unit in Frankfurt.
          </p>
        </div>
      </div>

      <!-- Card 05 -->
      <div class="why-card card-light5">
        <div class="why-card-num">05</div>
        <div class="why-card-content">
          <div class="why-icon">
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
              <path d="M4 13v-2a8 8 0 0 1 16 0v2"></path>
              <path d="M4 13h3v6H6a2 2 0 0 1-2-2v-4Zm16 0h-3v6h1a2 2 0 0 0 2-2v-4ZM9 20h6"></path>
            </svg>
          </div>
          <!--  -->
          <h3 class="why-card-heading">Dedicated project support</h3>
          <p class="why-card-desc">
            One accountable team from first brief to final handover.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>
 




<!-- ================ Video swiper section (step inside) ================ -->
<!-- ================================ -->
<!-- ================================ -->
<section class="pw-section pw-videos" id="videos">
  <div class="container-fluid">

  <div class="row">
    <div class="col-lg-3 left-side-content">
          <div class="main-title">
              <h2 class="text-center pw-videos__title">Step inside.</h2>
            <p class="  ">Walk through stands we have built, straight from the show floor.</p>

            <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Quos assumenda quidem commodi debitis rem excepturi maiores nostrum. Voluptatum numquam, eligendi nemo, at doloribus consectetur ipsa suscipit, autem aperiam obcaecati repellendus?</p>
          </div>
    </div>
    <div class="col-lg-9">
            <div class="swiper pw-vswiper">
      <div class="swiper-wrapper">

        <!-- repeat this slide for every video -->
        <div class="swiper-slide">
          <figure class="pw-vcard">
            <div class="pw-vcard__media">
              <video playsinline preload="metadata">
                <source src="https://propwood.in/beta/wp-content/uploads/2026/12/hero-1-1.mp4" type="video/mp4">
              </video>
              <button class="pw-vcard__btn" type="button" aria-label="Play video">
                <svg class="i-play" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                <svg class="i-pause" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 5h3.5v14H7zM13.5 5H17v14h-3.5z"/></svg>
              </button>
            </div>
            <figcaption>
              <strong>Kerry Ingredients</strong>
              <span>AAHAR · 120 sqm</span>
            </figcaption>
          </figure>
        </div>

        <div class="swiper-slide">
          <figure class="pw-vcard">
            <div class="pw-vcard__media">
              <video playsinline preload="metadata">
                <source src="https://propwood.in/beta/wp-content/uploads/2026/12/hero-2-1.mp4" type="video/mp4">
              </video>
              <button class="pw-vcard__btn" type="button" aria-label="Play video">
                <svg class="i-play" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                <svg class="i-pause" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 5h3.5v14H7zM13.5 5H17v14h-3.5z"/></svg>
              </button>
            </div>
            <figcaption>
              <strong>Da Vinci Gourmet</strong>
              <span>AAHAR · 60 sqm</span>
            </figcaption>
          </figure>
        </div>

        <div class="swiper-slide">
          <figure class="pw-vcard">
            <div class="pw-vcard__media">
              <video playsinline preload="metadata">
                <source src="https://propwood.in/beta/wp-content/uploads/2026/12/hero-1-1.mp4" type="video/mp4">
              </video>
              <button class="pw-vcard__btn" type="button" aria-label="Play video">
                <svg class="i-play" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                <svg class="i-pause" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 5h3.5v14H7zM13.5 5H17v14h-3.5z"/></svg>
              </button>
            </div>
            <figcaption>
              <strong>Kerry Ingredients</strong>
              <span>AAHAR · 120 sqm</span>
            </figcaption>
          </figure>
        </div>

        <div class="swiper-slide">
          <figure class="pw-vcard">
            <div class="pw-vcard__media">
              <video playsinline preload="metadata">
                <source src="https://propwood.in/beta/wp-content/uploads/2026/12/hero-2-1.mp4" type="video/mp4">
              </video>
              <button class="pw-vcard__btn" type="button" aria-label="Play video">
                <svg class="i-play" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                <svg class="i-pause" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 5h3.5v14H7zM13.5 5H17v14h-3.5z"/></svg>
              </button>
            </div>
            <figcaption>
              <strong>Da Vinci Gourmet</strong>
              <span>AAHAR · 60 sqm</span>
            </figcaption>
          </figure>
        </div>

        <div class="swiper-slide">
          <figure class="pw-vcard">
            <div class="pw-vcard__media">
              <video playsinline preload="metadata">
                <source src="https://propwood.in/beta/wp-content/uploads/2026/12/hero-1-1.mp4" type="video/mp4">
              </video>
              <button class="pw-vcard__btn" type="button" aria-label="Play video">
                <svg class="i-play" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                <svg class="i-pause" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 5h3.5v14H7zM13.5 5H17v14h-3.5z"/></svg>
              </button>
            </div>
            <figcaption>
              <strong>Kerry Ingredients</strong>
              <span>AAHAR · 120 sqm</span>
            </figcaption>
          </figure>
        </div>

        <div class="swiper-slide">
          <figure class="pw-vcard">
            <div class="pw-vcard__media">
              <video playsinline preload="metadata">
                <source src="https://propwood.in/beta/wp-content/uploads/2026/12/hero-2-1.mp4" type="video/mp4">
              </video>
              <button class="pw-vcard__btn" type="button" aria-label="Play video">
                <svg class="i-play" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                <svg class="i-pause" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 5h3.5v14H7zM13.5 5H17v14h-3.5z"/></svg>
              </button>
            </div>
            <figcaption>
              <strong>Da Vinci Gourmet</strong>
              <span>AAHAR · 60 sqm</span>
            </figcaption>
          </figure>
        </div>

        <div class="swiper-slide">
          <figure class="pw-vcard">
            <div class="pw-vcard__media">
              <video playsinline preload="metadata">
                <source src="https://propwood.in/beta/wp-content/uploads/2026/12/hero-1-1.mp4" type="video/mp4">
              </video>
              <button class="pw-vcard__btn" type="button" aria-label="Play video">
                <svg class="i-play" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                <svg class="i-pause" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 5h3.5v14H7zM13.5 5H17v14h-3.5z"/></svg>
              </button>
            </div>
            <figcaption>
              <strong>Kerry Ingredients</strong>
              <span>AAHAR · 120 sqm</span>
            </figcaption>
          </figure>
        </div>

        <div class="swiper-slide">
          <figure class="pw-vcard">
            <div class="pw-vcard__media">
              <video playsinline preload="metadata">
                <source src="https://propwood.in/beta/wp-content/uploads/2026/12/hero-2-1.mp4" type="video/mp4">
              </video>
              <button class="pw-vcard__btn" type="button" aria-label="Play video">
                <svg class="i-play" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                <svg class="i-pause" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 5h3.5v14H7zM13.5 5H17v14h-3.5z"/></svg>
              </button>
            </div>
            <figcaption>
              <strong>Da Vinci Gourmet</strong>
              <span>AAHAR · 60 sqm</span>
            </figcaption>
          </figure>
        </div>
        <!-- /repeat -->

      </div>

      <!-- <div class="swiper-scrollbar pw-vswiper__bar"></div> -->
    </div>

    <div class="pw-vnav">
      <button class="pw-vnav__btn pw-vprev" type="button" aria-label="Previous videos">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>
      </button>
      <button class="pw-vnav__btn pw-vnext" type="button" aria-label="Next videos">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
      </button>
    </div>

    </div>
  </div>

    
    
    


  </div>
</section>




<!-- ==================================== -->
<!-- ==================================== -->
<!-- ==================================== -->
 <!-- =====================================================
     7. GLOBAL PRESENCE  (dotted world map)
     ACF group: global
       global_title (text), global_text (textarea)
       global_stats (repeater) -> number, label
       global_locations (repeater) -> name, country, type (hub / office), left_percent, top_percent
     The map picture is assets/img/world-dots.svg. Each pin is placed with
     left/top percentages (inline style), so a new pin only needs two numbers.
     ===================================================== -->
<section class="pw-section pw-section--white pw-global" id="global">
  <div class="container">
    <div class="main-title">
        <h2 class="text-center">Our presence across <span>India, Europe and Dubai </span></h2>
    <p class="pw-lead text-center mx-auto pw-global__lead">One team, nine locations. We build stands where your show is, and run them from our hubs in Delhi NCR and Frankfurt.</p>

    </div>
    
    <div class="pw-map">
      <img src="https://propwood.in/beta/wp-content/themes/propwood-theme/assets/img/world-dots.svg" alt="" width="1000" height="394" loading="lazy">

      <ul class="pw-map__pins">
        <!-- repeat: global_locations   (left / top are percentages of the map) -->
        <li class="pw-pin pw-pin--hub pw-pin--label pw-pin--right" style="left:70.46%;top:37.49%" tabindex="0"><span>Delhi NCR · Head office</span></li>
        <li class="pw-pin" style="left:69.22%;top:44.44%" tabindex="0"><span>Mumbai</span></li>
        <li class="pw-pin" style="left:70.83%;top:45.67%" tabindex="0"><span>Hyderabad</span></li>
        <li class="pw-pin" style="left:70.57%;top:48.89%" tabindex="0"><span>Bangalore</span></li>
        <li class="pw-pin" style="left:71.34%;top:48.81%" tabindex="0"><span>Chennai</span></li>

        <li class="pw-pin pw-pin--hub pw-pin--label pw-pin--left" style="left:50.77%;top:21.8%" tabindex="0"><span>Frankfurt · Production unit</span></li>
        <li class="pw-pin" style="left:50.92%;top:25.19%" tabindex="0"><span>Milan</span></li>
        <li class="pw-pin" style="left:48.9%;top:28.16%" tabindex="0"><span>Barcelona</span></li>

        <li class="pw-pin pw-pin--label pw-pin--left" style="left:64.16%;top:39.97%" tabindex="0"><span>Dubai</span></li>
        <!-- /repeat -->
      </ul>
    </div>

    <ul class="pw-legend">
      <li><i class="pw-legend__hub"></i>Hub</li>
      <li><i class="pw-legend__dot"></i>Location</li>
    </ul>

    <dl class="pw-global__stats">
      <!-- repeat: global_stats -->
      <div><dt>9</dt><dd>Locations</dd></div>
      <div><dt>5</dt><dd>Countries</dd></div>
      <div><dt>2</dt><dd>Continents</dd></div>
      <!-- /repeat -->
    </dl>

    <div class="row g-4 pw-places">
      <div class="col-md-5">
        <h3>India</h3>
        <p>Delhi NCR (Delhi and Uttar Pradesh), Mumbai (Maharashtra), Hyderabad (Telangana), Bangalore (Karnataka), Chennai (Tamil Nadu)</p>
      </div>
      <div class="col-md-4">
        <h3>Europe</h3>
        <p>Frankfurt (Germany), Milan (Italy), Barcelona (Spain)</p>
      </div>
      <div class="col-md-3">
        <h3>Middle East</h3>
        <p>Dubai (UAE)</p>
      </div>
    </div>

    <p class="pw-global__address text-center"><strong>Frankfurt production unit:</strong> LTS GmbH, Voltastr. 7, 63128 Dietzenbach, Germany</p>
  </div>
</section>




<!-- =============== Glance section (bar section) ================== -->
<!-- =========================================== -->
<!-- ====================================== -->
<!-- ========================================= -->
 <section class="pw-section pw-glance" id="glance">
  <div class="container">
    <div class="main-title">
    <h2 class="text-center pw-glance__title">Selected stands <span>at a glance.</span></h2>
    </div>

    <div class="pw-glance__list">

      <!-- repeat: one row per stand. --w = size ÷ biggest size × 100 -->
      <div class="row align-items-center gx-4 pw-bar" style="--w:100%; --i:0">
        <div class="col-md-4">
          <h3>Gautam Solar</h3>
          <span>REI Expo</span>
        </div>
        <div class="col-md-6"><div class="pw-bar__track"><i class="pw-bar__fill"></i></div></div>
        <div class="col-md-2 pw-bar__val"><b data-count="228">228</b> sqm</div>
      </div>

      <div class="row align-items-center gx-4 pw-bar" style="--w:63.2%; --i:1">
        <div class="col-md-4">
          <h3>LEAP India</h3>
          <span>Bharat Mobility Global Expo</span>
        </div>
        <div class="col-md-6"><div class="pw-bar__track"><i class="pw-bar__fill"></i></div></div>
        <div class="col-md-2 pw-bar__val"><b data-count="144">144</b> sqm</div>
      </div>

      <div class="row align-items-center gx-4 pw-bar" style="--w:52.6%; --i:2">
        <div class="col-md-4">
          <h3>Kerry Ingredients</h3>
          <span>AAHAR</span>
        </div>
        <div class="col-md-6"><div class="pw-bar__track"><i class="pw-bar__fill"></i></div></div>
        <div class="col-md-2 pw-bar__val"><b data-count="120">120</b> sqm</div>
      </div>

      <div class="row align-items-center gx-4 pw-bar" style="--w:31.6%; --i:3">
        <div class="col-md-4">
          <h3>Smartgrid Analytics</h3>
          <span>REI Expo</span>
        </div>
        <div class="col-md-6"><div class="pw-bar__track"><i class="pw-bar__fill"></i></div></div>
        <div class="col-md-2 pw-bar__val"><b data-count="72">72</b> sqm</div>
      </div>

      <div class="row align-items-center gx-4 pw-bar" style="--w:26.3%; --i:4">
        <div class="col-md-4">
          <h3>Da Vinci Gourmet</h3>
          <span>AAHAR</span>
        </div>
        <div class="col-md-6"><div class="pw-bar__track"><i class="pw-bar__fill"></i></div></div>
        <div class="col-md-2 pw-bar__val"><b data-count="60">60</b> sqm</div>
      </div>
      <!-- /repeat -->

    </div>
  </div>
</section>







<!-- ============== CTA section ================= -->
<!-- =============================== -->
<!-- =============================== -->
 <section class="pw-cta" id="cta">
  <div class="container">
    <div class="row align-items-center g-5">

      <div class="col-lg-7">
        <h2 class="pw-cta__title">Let’s build a stand people remember.</h2>
        <p class="pw-cta__text">Share your show, stand size and dates. We will send you a free 3D design and quote within one working day.</p>

        <div class="d-flex flex-wrap gap-3">
          <a class="btn pw-btn" href="https://propwood.in/beta/contact-us/">Get a free 3D design</a>
          <!-- <a class="btn pw-btn pw-btn--ghost" href="https://propwood.in/beta/wp-content/uploads/2026/12/Propwood-Portfolio-2026.pdf" target="_blank" rel="noopener">Download portfolio</a> -->
        </div>
      </div>

      <div class="col-lg-5">
        <div class="pw-cta__card">
          <p class="pw-cta__label">Prefer to talk?</p>

          <a class="pw-cta__row" href="tel:+919819159957">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/></svg>
            <span><small>Call us</small>+91 98191 59957</span>
          </a>

          <a class="pw-cta__row" href="https://api.whatsapp.com/send/?phone=9372604624" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20l1.3-4.2A8 8 0 1 1 8.4 19L4 20Z"/><path d="M9 9c0 3 3 6 6 6l1-1.5-2-1-1 .8c-1-.4-2-1.4-2.4-2.4l.8-1-1-2L9 9Z"/></svg>
            <span><small>WhatsApp</small>Chat with our team</span>
          </a>

          <a class="pw-cta__row" href="mailto:marketing@propwood.in">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
            <span><small>Email</small>marketing@propwood.in</span>
          </a>
        </div>
      </div>

    </div>
  </div>
</section>






<!-- ================== Testimonial section ============================= -->
<!-- =============================================== -->
<!-- =============================================== -->
<section class="pw-section pw-reviews" id="reviews">
  <div class="container">
  <div class="main-title">
        <h2 class="text-center pw-reviews__title">Trusted by the brands <span>we build for.</span></h2>
    <p class="pw-reviews__rating text-center">
      <span class="pw-stars" aria-hidden="true">★★★★★</span>
      Rated 4.7 out of 5 on Google, from 28 reviews
    </p>
  </div>
  
    <div class="swiper pw-rswiper">
      <div class="swiper-wrapper">

        <!-- repeat: one slide per testimonial -->
        <div class="swiper-slide">
          <figure class="pw-rcard">
            <div class="pw-rcard__top">
              <span class="pw-stars" aria-label="5 out of 5 stars">★★★★★</span>
              <svg class="pw-rcard__mark" viewBox="0 0 48 36" aria-hidden="true"><path d="M0 36V20C0 8 7 1 19 0v7c-6 1-9 5-9 10h9v19H0Zm29 0V20C29 8 36 1 48 0v7c-6 1-9 5-9 10h9v19H29Z"/></svg>
            </div>
            <blockquote>Our product was featured elegantly at our booth, thanks to Propwood’s thoughtful design and execution. The branding, aesthetics and attention to detail left a lasting impression.</blockquote>
            <figcaption>
              <span class="pw-avatar">MA</span>
              <span><strong>Mansi Arora</strong><small>Marketing Manager, Kerry</small></span>
            </figcaption>
          </figure>
        </div>

        <div class="swiper-slide">
          <figure class="pw-rcard">
            <div class="pw-rcard__top">
              <span class="pw-stars" aria-label="5 out of 5 stars">★★★★★</span>
              <svg class="pw-rcard__mark" viewBox="0 0 48 36" aria-hidden="true"><path d="M0 36V20C0 8 7 1 19 0v7c-6 1-9 5-9 10h9v19H0Zm29 0V20C29 8 36 1 48 0v7c-6 1-9 5-9 10h9v19H29Z"/></svg>
            </div>
            <blockquote>The café-style booth design was a complete crowd-puller. Propwood handled every detail with precision, making the entire experience feel seamless and premium.</blockquote>
            <figcaption>
              <span class="pw-avatar">DJ</span>
              <span><strong>Divya Jain</strong><small>Marketing Manager, DaVinci Gourmet</small></span>
            </figcaption>
          </figure>
        </div>

        <div class="swiper-slide">
          <figure class="pw-rcard">
            <div class="pw-rcard__top">
              <span class="pw-stars" aria-label="5 out of 5 stars">★★★★★</span>
              <svg class="pw-rcard__mark" viewBox="0 0 48 36" aria-hidden="true"><path d="M0 36V20C0 8 7 1 19 0v7c-6 1-9 5-9 10h9v19H0Zm29 0V20C29 8 36 1 48 0v7c-6 1-9 5-9 10h9v19H29Z"/></svg>
            </div>
            <blockquote>Propwood’s attention to detail and execution were truly impressive. The team went above and beyond to deliver exactly what we envisioned.</blockquote>
            <figcaption>
              <span class="pw-avatar">PV</span>
              <span><strong>Priti Vinchhi</strong><small>Marketing Manager, LEAP India</small></span>
            </figcaption>
          </figure>
        </div>

        <div class="swiper-slide">
          <figure class="pw-rcard">
            <div class="pw-rcard__top">
              <span class="pw-stars" aria-label="5 out of 5 stars">★★★★★</span>
              <svg class="pw-rcard__mark" viewBox="0 0 48 36" aria-hidden="true"><path d="M0 36V20C0 8 7 1 19 0v7c-6 1-9 5-9 10h9v19H0Zm29 0V20C29 8 36 1 48 0v7c-6 1-9 5-9 10h9v19H29Z"/></svg>
            </div>
            <blockquote>The double-story mezzanine booth built by Propwood was brilliant. It gave our brand an elevated presence, both literally and figuratively.</blockquote>
            <figcaption>
              <span class="pw-avatar">HR</span>
              <span><strong>Heniel Rupaarelia</strong><small>Founder &amp; Managing Director, ETrav</small></span>
            </figcaption>
          </figure>
        </div>

        <div class="swiper-slide">
          <figure class="pw-rcard">
            <div class="pw-rcard__top">
              <span class="pw-stars" aria-label="5 out of 5 stars">★★★★★</span>
              <svg class="pw-rcard__mark" viewBox="0 0 48 36" aria-hidden="true"><path d="M0 36V20C0 8 7 1 19 0v7c-6 1-9 5-9 10h9v19H0Zm29 0V20C29 8 36 1 48 0v7c-6 1-9 5-9 10h9v19H29Z"/></svg>
            </div>
            <blockquote>Propwood’s booth design for Woodland perfectly reflected our rugged aesthetic. The team nailed the visual appeal while keeping the setup highly functional.</blockquote>
            <figcaption>
              <span class="pw-avatar">JG</span>
              <span><strong>Jayprakash Goutam</strong><small>Assistant Manager, Woodland</small></span>
            </figcaption>
          </figure>
        </div>

        <div class="swiper-slide">
          <figure class="pw-rcard">
            <div class="pw-rcard__top">
              <span class="pw-stars" aria-label="5 out of 5 stars">★★★★★</span>
              <svg class="pw-rcard__mark" viewBox="0 0 48 36" aria-hidden="true"><path d="M0 36V20C0 8 7 1 19 0v7c-6 1-9 5-9 10h9v19H0Zm29 0V20C29 8 36 1 48 0v7c-6 1-9 5-9 10h9v19H29Z"/></svg>
            </div>
            <blockquote>Extremely high-quality service provider with timely deliverables. Every aspect was taken care of by the Propwood team. Highly satisfied with the overall experience.</blockquote>
            <figcaption>
              <span class="pw-avatar">RC</span>
              <span><strong>Rachit Choudhary</strong><small>Google review</small></span>
            </figcaption>
          </figure>
        </div>
        <!-- /repeat -->

      </div>
    </div>

    <!-- <div class="pw-rswiper__bar"></div> -->
  </div>
</section>





<!-- =================== Contact us section ======================== -->
<!-- =========================================== -->
<!-- =========================================== -->
<section class="pw-section pw-contact" id="contact">
  <div class="container">
    <div class="main-title">
      <h2 class="text-center pw-contact__title">Let’s build your <span>next stand.</span></h2>
    <p class=" text-center mx-auto  ">Tell us about your show, stand size and dates. We will reply with a free 3D design and quote.</p>

    </div>
    
    <div class="row g-0 pw-contact__wrap">

      <!-- LEFT: form -->
      <div class="col-lg-7">
        <form class="pw-form" action="#" method="post">
          <div class="row g-4">
            <div class="col-md-6">
              <label for="cf-name">Full name</label>
              <input id="cf-name" name="name" type="text" required autocomplete="name">
            </div>
            <div class="col-md-6">
              <label for="cf-phone">Phone</label>
              <input id="cf-phone" name="phone" type="tel" required autocomplete="tel">
            </div>
            <div class="col-md-6">
              <label for="cf-email">Email</label>
              <input id="cf-email" name="email" type="email" required autocomplete="email">
            </div>
            <div class="col-md-6">
              <label for="cf-type">I am interested in</label>
              <select id="cf-type" name="service">
                <option>Exhibition stand</option>
                <option>International exhibition</option>
                <option>Event</option>
                <option>Wedding</option>
                <option>Something else</option>
              </select>
            </div>
            <div class="col-12">
              <label for="cf-msg">Tell us about your project</label>
              <textarea id="cf-msg" name="message" rows="4" placeholder="Show name, stand size, dates"></textarea>
            </div>
            <div class="col-12 d-flex flex-wrap align-items-center gap-3">
              <button class="btn pw-btn" type="submit">Request free 3D design</button>
              <small class="pw-form__note">We reply within one working day.</small>
            </div>
          </div>
        </form>
      </div>

      <!-- RIGHT: offices -->
      <div class="col-lg-5">
        
        <aside class="pw-offices">

          <div class="pw-office">
            <h3>Noida <small>Head office</small></h3>
            <address>NX One Tech Zone - 4, 3rd Floor, Unit No - 301, Greater Noida West, Uttar Pradesh</address>
            <a href="tel:+919819159957">+91 98191 59957</a>
            <a href="mailto:marketing@propwood.in">marketing@propwood.in</a>
          </div>

          <div class="pw-office">
            <h3>Mumbai</h3>
            <address>B-213, 2nd Floor, Crystal Plaza, Andheri (W), Mumbai 400053</address>
            <a href="tel:+919311847224">+91 93118 47224</a>
            <a href="mailto:propwoodmumbai@gmail.com">propwoodmumbai@gmail.com</a>
          </div>

          <div class="pw-office">
            <h3>Frankfurt <small>Germany</small></h3>
            <address>LTS GmbH, Voltastr. 7, 63128 Dietzenbach</address>
            <a href="mailto:info@propwood.in">info@propwood.in</a>
          </div>

          <a class="pw-offices__wa" href="https://api.whatsapp.com/send/?phone=9372604624" target="_blank" rel="noopener">Chat on WhatsApp</a>
        </aside>
      </div>

    </div>
  </div>
</section>






</main>


<!-- ========== pop up form ================== -->
<!-- ============================ -->
<!-- ============================ -->
<!-- ============================ -->
 <div class="modal fade pw-modal" id="enquiryModal" tabindex="-1" aria-labelledby="enquiryTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">

      <button type="button" class="pw-modal__close" data-bs-dismiss="modal" aria-label="Close">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
      </button>

      <div class="row g-0">

        <!-- left: short pitch -->
        <div class="col-md-5 pw-modal__side">
          <h2 id="enquiryTitle">Get a free 3D design and quote.</h2>
          <p>Tell us about your project. We will reply within one working day.</p>
          <ul>
            <li>Free 3D design</li>
            <li>Built in our own workshop</li>
            <li>20+ years of experience</li>
          </ul>
        </div>

        <!-- right: form -->
        <div class="col-md-7 pw-modal__body">
          <form class="pw-form" action="#" method="post">
            <div class="row g-4">
              <div class="col-12">
                <label for="eq-service">I am interested in</label>
                <select id="eq-service" name="service">
                  <option>Exhibition stand</option>
                  <option>International exhibition</option>
                  <option>Event</option>
                  <option>Wedding</option>
                </select>
              </div>
              <div class="col-sm-6">
                <label for="eq-name">Full name</label>
                <input id="eq-name" name="name" type="text" required autocomplete="name">
              </div>
              <div class="col-sm-6">
                <label for="eq-phone">Phone</label>
                <input id="eq-phone" name="phone" type="tel" required autocomplete="tel">
              </div>
              <div class="col-12">
                <label for="eq-email">Email</label>
                <input id="eq-email" name="email" type="email" required autocomplete="email">
              </div>
              <div class="col-12">
                <label for="eq-msg">Project details</label>
                <textarea id="eq-msg" name="message" rows="3" placeholder="Show name, stand size, dates"></textarea>
              </div>
              <div class="col-12">
                <button class="btn pw-btn w-100" type="submit">Request free 3D design</button>
              </div>
            </div>
          </form>
        </div>

      </div>
    </div>
  </div>
</div>

<?php get_footer(); ?>