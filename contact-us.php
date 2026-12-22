<?php
/*
Template Name: Contact Us
*/
get_header(); ?>

<main class="pw-contact-page">
  <section class="pw-contact-page__banner" aria-labelledby="pw-contact-title">
    <div class="container">
      
      <p class="pw-contact-page__eyebrow">Let's make something remarkable</p>
      <h1 id="pw-contact-title">Get in touch</h1>
      <p>Tell us about your exhibition, event or wedding. Our team will help bring your idea to life.</p>
      <a class="btn pw-btn" href="#pw-contact-form">Start a conversation</a>
    </div>
  </section>

  <section class="pw-contact-page__content">
    <div class="container">
      <div class="main-title pw-contact-page__intro text-center">
        <p class="pw-contact-page__eyebrow">We'd love to hear from you</p>
        <h2>Let's build your <span>next experience.</span></h2>
        <p>Share a few details and the right person from our team will be in touch within one working day.</p>
      </div>

      <div class="row g-0 pw-contact-page__panels">
        <div class="col-lg-7">
          <form class="pw-contact-page__form" id="pw-contact-form" action="#" method="post">
            <h3>Tell us about your project</h3>
            <p class="pw-contact-page__form-intro">Fields marked with <span aria-hidden="true">*</span> are required.</p>

            <div class="row g-4">
              <div class="col-md-6">
                <label for="pw-contact-name">Full name <span aria-hidden="true">*</span></label>
                <input id="pw-contact-name" name="name" type="text" autocomplete="name" required>
              </div>
              <div class="col-md-6">
                <label for="pw-contact-phone">Phone number <span aria-hidden="true">*</span></label>
                <input id="pw-contact-phone" name="phone" type="tel" autocomplete="tel" required>
              </div>
              <div class="col-md-6">
                <label for="pw-contact-email">Email address <span aria-hidden="true">*</span></label>
                <input id="pw-contact-email" name="email" type="email" autocomplete="email" required>
              </div>
              <div class="col-md-6">
                <label for="pw-contact-service">What can we help with?</label>
                <select id="pw-contact-service" name="service">
                  <option value="">Select a service</option>
                  <option value="exhibition-stand">Exhibition stand</option>
                  <option value="international-exhibition">International exhibition</option>
                  <option value="event">Event</option>
                  <option value="wedding">Wedding</option>
                  <option value="other">Something else</option>
                </select>
              </div>
              <div class="col-12">
                <label for="pw-contact-message">Project details</label>
                <textarea id="pw-contact-message" name="message" rows="4" placeholder="Show or event name, location, size and dates"></textarea>
              </div>
              <div class="col-12 d-flex flex-wrap align-items-center gap-3">
                <button class="btn pw-btn" type="submit">Send your enquiry <i class="bi bi-arrow-right" aria-hidden="true"></i></button>
                <span class="pw-contact-page__form-note">We usually reply within one working day.</span>
              </div>
            </div>
          </form>
        </div>

        <aside class="col-lg-5 pw-contact-page__details" aria-labelledby="pw-contact-details-title">
          <div class="pw-contact-page__details-inner">
            <p class="pw-contact-page__eyebrow">Visit or call us</p>
            <h3 id="pw-contact-details-title">Our offices</h3>
            <p class="pw-contact-page__details-intro">A local team, backed by the experience and production capabilities to deliver across India and Europe.</p>

            <section class="pw-contact-page__office">
              <h4>Noida <span>Head office</span></h4>
              <address>NX One Tech Zone - 4, 3rd Floor, Unit No - 301, Greater Noida West, Uttar Pradesh</address>
              <a href="tel:+919819159957"><i class="bi bi-telephone" aria-hidden="true"></i> +91 98191 59957</a>
              <a href="mailto:marketing@propwood.in"><i class="bi bi-envelope" aria-hidden="true"></i> marketing@propwood.in</a>
            </section>

            <section class="pw-contact-page__office">
              <h4>Mumbai</h4>
              <address>B-213, 2nd Floor, Crystal Plaza, Andheri (W), Mumbai 400053</address>
              <a href="tel:+919311847224"><i class="bi bi-telephone" aria-hidden="true"></i> +91 93118 47224</a>
              <a href="mailto:propwoodmumbai@gmail.com"><i class="bi bi-envelope" aria-hidden="true"></i> propwoodmumbai@gmail.com</a>
            </section>

            <section class="pw-contact-page__office">
              <h4>Frankfurt <span>Germany</span></h4>
              <address>LTS GmbH, Voltastr. 7, 63128 Dietzenbach</address>
              <a href="mailto:info@propwood.in"><i class="bi bi-envelope" aria-hidden="true"></i> info@propwood.in</a>
            </section>

            <a class="pw-contact-page__whatsapp" href="https://api.whatsapp.com/send/?phone=9372604624" target="_blank" rel="noopener">
              <i class="bi bi-whatsapp" aria-hidden="true"></i> Chat with us on WhatsApp
              <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
            </a>
          </div>
        </aside>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>
