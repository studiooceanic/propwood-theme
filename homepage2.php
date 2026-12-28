<?php
/*
Template Name: Home Page-2
*/
  ?>

  
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
  <!-- Bootstrap 5.3 CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />

  <!-- Google Fonts: Montserrat (thin display heading & tracked nav) + Inter (clean body) -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Noto+Sans:ital,wght@0,100..900;1,100..900&family=Outfit:wght@100..900&display=swap" rel="stylesheet">
  <!-- <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Montserrat:wght@200;300;400;500;600&display=swap"
    rel="stylesheet" /> -->
    <?php wp_head(); ?>
 

  </head>
<body >
 

  <!-- =========================================================
       NAVBAR
  ========================================================= -->
  <nav id="pwNavbar" class="navbar navbar-expand-lg fixed-top pw-navbar">
    <div class="container-fluid px-4 px-lg-5">
      <a class="navbar-brand" href="#home">
        <img src="https://propwood.in/beta/wp-content/uploads/2026/12/logo.png" alt="Propwood Logo">
         
      </a>

      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#pwNavMenu"
        aria-controls="pwNavMenu"
        aria-expanded="false"
        aria-label="Toggle navigation"
      >
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-end" id="pwNavMenu">
        <ul class="navbar-nav align-items-lg-center">
          <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#about">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="#solutions">Solutions</a></li>
          <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
          <li class="nav-item"><a class="nav-link" href="#insights">Insights</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- =========================================================
       HERO SECTION (Autoplay Muted Video + Bottom Gradient)
  ========================================================= -->
  <header id="home" class="pw-hero">
    <video class="pw-hero-video" autoplay muted loop playsinline poster="">
      <source
        src="https://propwood.in/beta/wp-content/uploads/2026/12/main-video.mp4"
        type="video/mp4"
      />
      Your browser does not support the video tag.
    </video>

    <div class="pw-hero-overlay"></div>

    <div class="pw-hero-content">
      <div class="container-fluid px-4 px-lg-5">
        <div class="row align-items-end g-3">
          <div class="col-12 col-lg-7">
            <p class="pw-hero-eyebrow">Exhibitions &bull; Events &bull; Production</p>
            <h1 class="pw-hero-title pw-expanded">Propwood</h1>
          </div>
          <div class="col-12 col-lg-5 d-flex justify-content-lg-end">
            <p class="pw-hero-desc">
              Crafting bespoke exhibition booths, experiential corporate events,
              and grand wedding productions with precision and craftsmanship.
            </p>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- =========================================================
       SERVICES /  SECTION (Sticky Left, Scrollable Right)
  ========================================================= -->
  <!--  -->
  <section id="solutions" class="pw-services">
    <div class="container-fluid px-4 px-lg-5">
        
      <div class="row gx-lg-5 align-items-start">

        <!-- LEFT COLUMN: Sticky Heading & Intro -->
        <div class="col-12 col-lg-5 pw-services-sticky">
          <div class="left-side-heading">
            <p class="pw-section-eyebrow">What we Build</p>
            <h2 class="pw-section-title pw-expanded">
              Our<br />Services.
            </h2>
            <p class="pw-section-subtitle">
              Expertise across the spectrum of exhibition fabrication,
              corporate environments, and bespoke event production.
            </p>
          </div>
        </div>

        <!-- RIGHT COLUMN: Scrollable Services List -->
        <div class="col-12 col-lg-7">
          <div class="pw-service-list">

            <!-- SERVICE 01 -->
            <article class="pw-service-card">
              <div class="pw-service-media">
                <img
                  src="https://propwood.in/beta/wp-content/uploads/2026/12/service-exhibitions.webp"
                  alt="Exhibition Stands Fabrication"
                  loading="lazy"
                />
              </div>
              <div class="row g-3 align-items-start">
                <div class="col-12 col-md-6">
                  <p class="pw-service-index">Service // 01</p>
                  <h3 class="pw-service-heading pw-expanded">Exhibition Stands</h3>
                  <a href="#contact" class="pw-btn-accent">
                    Explore Service <span>&rarr;</span>
                  </a>
                </div>
                <div class="col-12 col-md-6 pt-md-4">
                  <p class="pw-service-desc">
                    Custom stands for trade shows across India, from compact 36 sqm booths to double-storey builds over 200 sqm.
                  </p>
                </div>
              </div>
            </article>

            <!-- SERVICE 02 -->
            <article class="pw-service-card">
              <div class="pw-service-media">
                <img
                  src="https://propwood.in/beta/wp-content/uploads/2026/12/service-international.webp"
                  alt="Corporate Events Production"
                  loading="lazy"
                />
              </div>
              <div class="row g-3 align-items-start">
                <div class="col-12 col-md-6">
                  <p class="pw-service-index">Service // 02</p>
                  <h3 class="pw-service-heading pw-expanded">International exhibitions</h3>
                  <a href="#contact" class="pw-btn-accent">
                    Explore Service <span>&rarr;</span>
                  </a>
                </div>
                <div class="col-12 col-md-6 pt-md-4">
                  <p class="pw-service-desc">
                  Stands for shows in Europe and Dubai, built with our production unit in Frankfurt.
                  </p>
                </div>
              </div>
            </article>

            <!-- SERVICE 03 -->
            <article class="pw-service-card">
              <div class="pw-service-media">
                <img
                  src="https://propwood.in/beta/wp-content/uploads/2026/12/service-events.webp"
                  alt="Wedding Production and Set Design"
                  loading="lazy"
                />
              </div>
              <div class="row g-3 align-items-start">
                <div class="col-12 col-md-6">
                  <p class="pw-service-index">Service // 03</p>
                  <h3 class="pw-service-heading pw-expanded">Events</h3>
                  <a href="#contact" class="pw-btn-accent">
                    Explore Service <span>&rarr;</span>
                  </a>
                </div>
                <div class="col-12 col-md-6 pt-md-4">
                  <p class="pw-service-desc">
                    Brand events, launches and corporate experiences, handled by one team from first idea to final setup.
                  </p>
                </div>
              </div>
            </article>


            <!-- SERVICE 04 -->
            <article class="pw-service-card">
              <div class="pw-service-media">
                <img
                  src="https://propwood.in/beta/wp-content/uploads/2026/12/work-etrav.webp"
                  alt="Wedding Production and Set Design"
                  loading="lazy"
                />
              </div>
              <div class="row g-3 align-items-start">
                <div class="col-12 col-md-6">
                  <p class="pw-service-index">Service // 04</p>
                  <h3 class="pw-service-heading pw-expanded">Weddings</h3>
                  <a href="#contact" class="pw-btn-accent">
                    Explore Service <span>&rarr;</span>
                  </a>
                </div>
                <div class="col-12 col-md-6 pt-md-4">
                  <p class="pw-service-desc">
                    Stages, mandaps and venue design, planned, built and installed by the same team so nothing is lost between ideas and execution.
                  </p>
                </div>
              </div>
            </article>

          </div>
        </div>

      </div>
    </div>
  </section>


  <!-- =========================================================
     WHY BRANDS CHOOSE US SECTION
========================================================= -->
<section id="why-us" class="pw-why-us">
  <!-- Background Image & Dark Overlay -->
  <div class="pw-why-bg"></div>
  <div class="pw-why-overlay"></div>

  <div class="container-fluid px-4 px-lg-5 pw-why-inner">
    <!-- Left-Aligned Section Header -->
    <p class="pw-why-eyebrow">The Propwood Advantage</p>
    <h2 class="pw-why-title pw-expanded">
      Why brands<br />choose us
    </h2>
    <p class="pw-why-lead">
      Plan your next exhibition, event or wedding with a team that designs,
      fabricates and installs everything under one roof. Every detail is crafted
      in our own workshop, blending professional precision with over 20 years of
      hands-on experience.
    </p>

    <!-- 5 Frosted Dark Cards -->
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-5 g-3 g-xl-4">

      <!-- Card 01 -->
      <div class="col">
        <div class="pw-why-card">
          <div class="pw-why-num">01</div>
          <div>
            <h3 class="pw-why-card-title pw-expanded">In-house workshop</h3>
            <p class="pw-why-card-text">
              A 6,000 sq.ft workshop where our own team fabricates every stand.
            </p>
          </div>
        </div>
      </div>

      <!-- Card 02 -->
      <div class="col">
        <div class="pw-why-card">
          <div class="pw-why-num">02</div>
          <div>
            <h3 class="pw-why-card-title pw-expanded">Free 3D design</h3>
            <p class="pw-why-card-text">
              See your stand in 3D, with a quote, before a single panel is built.
            </p>
          </div>
        </div>
      </div>

      <!-- Card 03 -->
      <div class="col">
        <div class="pw-why-card">
          <div class="pw-why-num">03</div>
          <div>
            <h3 class="pw-why-card-title pw-expanded">20+ years of experience</h3>
            <p class="pw-why-card-text">
              Over two decades of exhibitions, with 1,000+ clients served.
            </p>
          </div>
        </div>
      </div>

      <!-- Card 04 -->
      <div class="col">
        <div class="pw-why-card">
          <div class="pw-why-num">04</div>
          <div>
            <h3 class="pw-why-card-title pw-expanded">India and Europe</h3>
            <p class="pw-why-card-text">
             Stands across India, backed by a production unit in Frankfurt.
            </p>
          </div>
        </div>
      </div>

      <!-- Card 05 -->
      <div class="col">
        <div class="pw-why-card">
          <div class="pw-why-num">05</div>
          <div>
            <h3 class="pw-why-card-title pw-expanded">Dedicated project support</h3>
            <p class="pw-why-card-text">
              One accountable team from first brief to final handover.
            </p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


  <!-- Bootstrap 5.3 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Navbar Scroll & Mobile Glass Effect -->
  <script>
    (function () {
      const navbar = document.getElementById('pwNavbar');
      const navCollapse = document.getElementById('pwNavMenu');

      function handleScroll() {
        if (window.scrollY > 40) {
          navbar.classList.add('scrolled');
        } else {
          navbar.classList.remove('scrolled');
        }
      }

      window.addEventListener('scroll', handleScroll, { passive: true });
      handleScroll();

      navCollapse.addEventListener('show.bs.collapse', () => navbar.classList.add('menu-open'));
      navCollapse.addEventListener('hide.bs.collapse', () => navbar.classList.remove('menu-open'));
    })();
  </script>
 






    <?php wp_footer(); ?>
</body>
</html>
 
 
  
 
