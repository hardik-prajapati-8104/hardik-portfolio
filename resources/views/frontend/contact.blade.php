 
 @extends('frontend.elements.header')

 @section('content')
 
  <main>
    <!-- ========== CONTACT HERO ========== -->
    <section class="c-hero">
      <span class="blob blob--1" aria-hidden="true"></span>
      <span class="blob blob--2" aria-hidden="true"></span>
      <div class="container-fluid page-pad position-relative">
        <p class="eyebrow" data-aos="fade-up">Contact us</p>
        <h1 class="hero__title">
          <span class="d-block" data-aos="fade-up" data-aos-delay="100">Let’s build something</span>
          <span class="d-block" data-aos="fade-up" data-aos-delay="200">you’ll be <em>proud of</em></span>
        </h1>
        <p class="hero__text" data-aos="fade-up" data-aos-delay="300">
          Have a project in mind or just a question? Send us a message and
          we will get back to you.
        </p>
        <div data-aos="fade-up" data-aos-delay="400">
          <a href="#message" class="btn btn-pill btn-brand"><i class="bi bi-arrow-down-circle"></i> Write to us</a>
        </div>
      </div>
    </section>

    <!-- ========== CONTACT CARDS ========== -->
    <section class="container-fluid page-pad pb-5" aria-label="Ways to reach us">
      <div class="row g-4">
        <div class="col-md-6 col-xl-3" data-aos="fade-up" data-aos-delay="0">
          <a class="info-card" href="mailto:hello@example.com">
            <span class="info-card__icon"><i class="bi bi-envelope"></i></span>
            <h2>Email us</h2>
            <p>hello@example.com</p>
            <span class="info-card__more">Send email <i class="bi bi-arrow-right"></i></span>
          </a>
        </div>
        <div class="col-md-6 col-xl-3" data-aos="fade-up" data-aos-delay="100">
          <a class="info-card" href="tel:+910000000000">
            <span class="info-card__icon"><i class="bi bi-telephone"></i></span>
            <h2>Call us</h2>
            <p>+91 00000 00000</p>
            <span class="info-card__more">Call now <i class="bi bi-arrow-right"></i></span>
          </a>
        </div>
        <div class="col-md-6 col-xl-3" data-aos="fade-up" data-aos-delay="200">
          <a class="info-card" href="https://wa.me/910000000000">
            <span class="info-card__icon"><i class="bi bi-whatsapp"></i></span>
            <h2>WhatsApp</h2>
            <p>Chat with us directly</p>
            <span class="info-card__more">Start chat <i class="bi bi-arrow-right"></i></span>
          </a>
        </div>
        <div class="col-md-6 col-xl-3" data-aos="fade-up" data-aos-delay="300">
          <a class="info-card" href="#map">
            <span class="info-card__icon"><i class="bi bi-geo-alt"></i></span>
            <h2>Visit us</h2>
            <p>Your office address, City</p>
            <span class="info-card__more">View location <i class="bi bi-arrow-right"></i></span>
          </a>
        </div>
      </div>
    </section>

    <!-- ========== FORM ========== -->
    <section class="section container-fluid page-pad" id="message">
      <div class="row g-4 g-xl-5">
        <div class="col-lg-5" data-aos="fade-right">
          <aside class="side-panel">
            <h2 class="section-title text-white">What happens next?</h2>
            <ol class="steps">
              <li data-aos="fade-up" data-aos-delay="100"><span>1</span><div><h3>We read your message</h3><p>We go through your needs and note any questions.</p></div></li>
              <li data-aos="fade-up" data-aos-delay="200"><span>2</span><div><h3>We talk</h3><p>A short call to understand your goals and timeline.</p></div></li>
              <li data-aos="fade-up" data-aos-delay="300"><span>3</span><div><h3>You get a plan</h3><p>A clear scope, schedule and quote for your project.</p></div></li>
            </ol>
            <div class="hours">
              <h3><i class="bi bi-clock"></i> Working hours</h3>
              <p><span>Monday to Friday</span><span>10:00 AM – 7:00 PM</span></p>
              <p><span>Saturday</span><span>10:00 AM – 2:00 PM</span></p>
              <p><span>Sunday</span><span>Closed</span></p>
            </div>
          </aside>
        </div>

        <div class="col-lg-7" data-aos="fade-left">
          <div class="form-card">
            <h2 class="section-title">Send us a message</h2>
            <p class="text-secondary mb-4">Fields marked * are required.</p>

            <!-- Set data-endpoint to your form handler URL. If empty, the visitor's email app opens. -->
            <form id="contactForm" novalidate data-endpoint="" data-email="hello@example.com">
              <fieldset class="mb-4">
                <legend>I need help with</legend>
                <div class="d-flex flex-wrap gap-2">
                  <input type="radio" class="btn-check" name="service" id="s0" value="Website design" checked>
                  <label class="chip" for="s0">Website design</label>
                  <input type="radio" class="btn-check" name="service" id="s1" value="Web development">
                  <label class="chip" for="s1">Web development</label>
                  <input type="radio" class="btn-check" name="service" id="s2" value="E-commerce">
                  <label class="chip" for="s2">E-commerce</label>
                  <input type="radio" class="btn-check" name="service" id="s3" value="Redesign">
                  <label class="chip" for="s3">Redesign</label>
                  <input type="radio" class="btn-check" name="service" id="s4" value="Other">
                  <label class="chip" for="s4">Other</label>
                </div>
              </fieldset>

              <div class="row g-3">
              <div class="col-md-6">
                <div class="form-floating">
                  <input type="text" class="form-control" id="name" name="name" placeholder="Full name *" required minlength="2" autocomplete="name">
                  <label for="name">Full name *</label>
                  <div class="invalid-feedback"></div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-floating">
                  <input type="email" class="form-control" id="email" name="email" placeholder="Email address *" required autocomplete="email" pattern="[^@\s]+@[^@\s]+\.[^@\s]+">
                  <label for="email">Email address *</label>
                  <div class="invalid-feedback"></div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-floating">
                  <input type="tel" class="form-control" id="phone" name="phone" placeholder="Phone number" pattern="[0-9+\-\s\(\)]{7,20}" autocomplete="tel">
                  <label for="phone">Phone number</label>
                  <div class="invalid-feedback"></div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-floating">
                  <input type="text" class="form-control" id="company" name="company" placeholder="Company" autocomplete="organization">
                  <label for="company">Company</label>
                  <div class="invalid-feedback"></div>
                </div>
              </div>
              <div class="col-12">
                <div class="form-floating">
                  <textarea class="form-control" id="msg" name="message" placeholder="Your message *" required minlength="10" maxlength="1000"></textarea>
                  <label for="msg">Your message *</label>
                  <div class="invalid-feedback"></div>
                </div>
                <div class="counter"><span id="count">0</span>/1000</div>
              </div>
              </div>

              <!-- Spam trap: real visitors leave this empty -->
              <input type="text" name="website" class="trap" tabindex="-1" autocomplete="off" aria-hidden="true">

              <button type="submit" class="btn btn-send mt-3">
                <span class="spinner-border spinner-border-sm d-none" aria-hidden="true"></span>
                <span class="btn-send__label">Send message</span>
                <i class="bi bi-send"></i>
              </button>
              <div class="form-status" role="status" aria-live="polite"></div>
            </form>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== MAP (change the q= value to your address) ========== -->
    <section class="container-fluid page-pad" id="map" data-aos="zoom-in-up">
      <iframe class="map" title="Our location" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
        src="https://www.google.com/maps?q=Ahmedabad,Gujarat&output=embed"></iframe>
    </section>

    <!-- ========== FAQ ========== -->
    <section class="section container-fluid page-pad">
      <div class="row g-4">
        <div class="col-lg-5" data-aos="fade-up">
          <p class="eyebrow">FAQ</p>
          <h2 class="section-title">Questions, <em>answered</em></h2>
        </div>
        <div class="col-lg-7" data-aos="fade-up" data-aos-delay="150">
          <div class="accordion accordion-flush" id="faqList">
            <div class="accordion-item">
              <h3 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq0" aria-expanded="false" aria-controls="faq0">How soon will you reply?</button>
              </h3>
              <div id="faq0" class="accordion-collapse collapse" data-bs-parent="#faqList">
                <div class="accordion-body">We aim to reply within one business day.</div>
              </div>
            </div>
            <div class="accordion-item">
              <h3 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="false" aria-controls="faq1">What should I include in my message?</button>
              </h3>
              <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqList">
                <div class="accordion-body">Tell us about your business, what you need, your timeline and any websites you like.</div>
              </div>
            </div>
            <div class="accordion-item">
              <h3 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">How long does a website take?</button>
              </h3>
              <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqList">
                <div class="accordion-body">It depends on the number of pages and features. We share a timeline after the first discussion.</div>
              </div>
            </div>
            <div class="accordion-item">
              <h3 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">Can you redesign my current website?</button>
              </h3>
              <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqList">
                <div class="accordion-body">Yes. Send us the link and tell us what you would like to improve.</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== CTA ========== -->
    <section class="container-fluid page-pad">
      <div class="cta" data-aos="zoom-in">
        <h2>Prefer to talk? <em>Let’s chat.</em></h2>
        <a href="https://wa.me/910000000000" class="btn btn-pill btn-light"><i class="bi bi-whatsapp"></i> Message on WhatsApp</a>
      </div>
    </section>
  </main>

@endsection