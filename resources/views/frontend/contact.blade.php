 
 @extends('frontend.elements.header')

 @section('content')
 
    <!-- ========== BOOKING WIZARD ========== -->
    <section class="bk-section" id="message" aria-labelledby="bkHeading">
      <span class="blob blob--1" aria-hidden="true"></span>
      <span class="blob blob--2" aria-hidden="true"></span>
      <div class="container-fluid page-pad position-relative">
        <header class="bk-head">
          <p class="eyebrow" data-aos="fade-up">Contact us</p>
          <h1 class="bk-heading" id="bkHeading" data-aos="fade-up" data-aos-delay="80">Everything we need<br>before we <em>talk</em></h1>
          <p class="bk-lead" data-aos="fade-up" data-aos-delay="160">Share a few details and pick a time that suits you. Four quick steps, and we will take it from there.</p>
          <ul class="bk-trust" data-aos="fade-up" data-aos-delay="240">
            <li><i class="bi bi-lightning-charge"></i> Reply within 1 business day</li>
            <li><i class="bi bi-chat-heart"></i> Free first consultation</li>
            <li><i class="bi bi-shield-check"></i> No spam, ever</li>
          </ul>
        </header>

        <div class="bk-card" id="bookingCard" data-aos="fade-up" data-aos-delay="100">
          <!-- Set data-endpoint to your form handler URL. If empty, the visitor's email app opens. -->
          <form id="contactForm" novalidate data-endpoint="" data-email="hello@example.com">

            <!-- Step tabs -->
            <div class="bk-tabs" role="tablist" aria-label="Contact form steps">
              <button type="button" class="bk-tab is-active" role="tab" id="bkTab0" data-step="0" aria-controls="bkPanel0" aria-selected="true">
                <span class="bk-tab__dot"><b>01</b><i class="bi bi-check-lg"></i></span>
                <span class="bk-tab__label">Personal information</span>
              </button>
              <button type="button" class="bk-tab" role="tab" id="bkTab1" data-step="1" aria-controls="bkPanel1" aria-selected="false" tabindex="-1">
                <span class="bk-tab__dot"><b>02</b><i class="bi bi-check-lg"></i></span>
                <span class="bk-tab__label">Appointment details</span>
              </button>
              <button type="button" class="bk-tab" role="tab" id="bkTab2" data-step="2" aria-controls="bkPanel2" aria-selected="false" tabindex="-1">
                <span class="bk-tab__dot"><b>03</b><i class="bi bi-check-lg"></i></span>
                <span class="bk-tab__label">Project interest</span>
              </button>
              <button type="button" class="bk-tab" role="tab" id="bkTab3" data-step="3" aria-controls="bkPanel3" aria-selected="false" tabindex="-1">
                <span class="bk-tab__dot"><b>04</b><i class="bi bi-check-lg"></i></span>
                <span class="bk-tab__label">Your message</span>
              </button>
            </div>

            <div class="bk-body">

              <!-- STEP 1: Personal information -->
              <div class="bk-panel is-active" id="bkPanel0" role="tabpanel" aria-labelledby="bkTab0" tabindex="-1">
                <div class="bk-panel__intro">
                  <h3 class="bk-title">Tell us who you are</h3>
                  <p>Fields marked * are required. We only use your details to reply to you.</p>
                </div>
                <div class="bk-split">
                  <div class="bk-split__main">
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
                </div>

                    <section class="bk-why" aria-labelledby="bkWhy">
                      <h4 id="bkWhy">Why connect with us?</h4>
                      <ul>
                        <li>
                          <span class="bk-why__icon"><i class="bi bi-chat-dots"></i></span>
                          <div><strong>Clear, honest communication</strong><p>Plain-language updates at every stage, with no jargon and no surprises.</p></div>
                        </li>
                        <li>
                          <span class="bk-why__icon"><i class="bi bi-rocket-takeoff"></i></span>
                          <div><strong>Fast, reliable delivery</strong><p>A defined scope and timeline up front, so your project launches when promised.</p></div>
                        </li>
                        <li>
                          <span class="bk-why__icon"><i class="bi bi-phone"></i></span>
                          <div><strong>Designed for every screen</strong><p>Responsive, fast-loading websites that look sharp on mobile, tablet and desktop.</p></div>
                        </li>
                        <li>
                          <span class="bk-why__icon"><i class="bi bi-tag"></i></span>
                          <div><strong>Transparent pricing</strong><p>A clear quote after our first conversation, with no hidden costs.</p></div>
                        </li>
                      </ul>
                    </section>
                  </div>
                  <aside class="bk-aside">
                    <span class="bk-aside__badge"><i></i> We are online</span>
                    <h4>Prefer to talk directly?</h4>
                    <p>Skip the form and reach us on any of these. We are happy to help.</p>
                    <a href="mailto:hello@example.com"><i class="bi bi-envelope"></i> hello@example.com</a>
                    <a href="tel:+910000000000"><i class="bi bi-telephone"></i> +91 00000 00000</a>
                    <a href="https://wa.me/910000000000"><i class="bi bi-whatsapp"></i> WhatsApp chat</a>
                    <div class="bk-aside__hours">Mon–Fri 10:00 AM – 7:00 PM<br>Sat 10:00 AM – 2:00 PM · Sun closed</div>
                  </aside>
                </div>
              </div>

              <!-- STEP 2: Appointment details -->
              <div class="bk-panel" id="bkPanel1" role="tabpanel" aria-labelledby="bkTab1" tabindex="-1" hidden>
                <div class="bk-schedule">
                  <!-- Left: calendar + scheduling summary -->
                  <div class="bk-schedule__left">
                    <h3 class="bk-subtitle">Select a date &amp; time</h3>

                    <div class="bk-cal" id="bkCal">
                      <div class="bk-cal__head">
                        <button type="button" class="bk-cal__nav" id="calPrev" aria-label="Previous month"><i class="bi bi-chevron-left"></i></button>
                        <span class="bk-cal__month" id="calTitle" aria-live="polite">Month</span>
                        <button type="button" class="bk-cal__nav" id="calNext" aria-label="Next month"><i class="bi bi-chevron-right"></i></button>
                      </div>
                      <div class="bk-cal__week" aria-hidden="true">
                        <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span>
                      </div>
                      <div class="bk-cal__grid" id="calGrid" role="grid" aria-label="Choose a date"></div>
                    </div>

                    <div class="bk-sched">
                      <div class="bk-sched__top">
                        <div>
                          <h4>Scheduling</h4>
                          <p>Notify me one day in advance.</p>
                        </div>
                        <label class="bk-bell" title="Remind me one day before">
                          <input type="checkbox" name="reminder" value="Yes" aria-label="Remind me one day before the call">
                          <i class="bi bi-bell"></i><i class="bi bi-bell-fill"></i>
                        </label>
                      </div>
                      <div class="bk-sched__pill">
                        <i class="bi bi-clock"></i>
                        <span id="schedText">No time selected yet</span>
                        <i class="bi bi-check-circle-fill bk-sched__ok"></i>
                      </div>
                    </div>
                  </div>

                  <!-- Right: time slots + meeting mode -->
                  <div class="bk-schedule__right">
                    <button type="button" class="bk-collapse" id="slotToggle" aria-expanded="true" aria-controls="slotList">
                      <span>Available time</span><i class="bi bi-chevron-up"></i>
                    </button>
                    <div class="bk-slots" id="slotList" role="radiogroup" aria-label="Available times"></div>
                    <p class="bk-hint" id="slotHint">Pick a date to see available times.</p>

                    <div class="bk-modes" role="radiogroup" aria-label="How would you like to meet?">
                      <label class="bk-mode">
                        <input type="radio" name="mode" value="Video call (Google Meet)" checked>
                        <span class="bk-mode__text">
                          <strong>Video call</strong>
                          <small>Google Meet · link sent by email</small>
                          <small>Works from anywhere</small>
                        </span>
                        <span class="bk-radio" aria-hidden="true"></span>
                      </label>
                      <label class="bk-mode">
                        <input type="radio" name="mode" value="Phone call">
                        <span class="bk-mode__text">
                          <strong>Phone call</strong>
                          <small>We call the number you shared</small>
                          <small>Mon–Fri · 10:00 AM – 7:00 PM</small>
                        </span>
                        <span class="bk-radio" aria-hidden="true"></span>
                      </label>
                      <label class="bk-mode">
                        <input type="radio" name="mode" value="In person (Ahmedabad)">
                        <span class="bk-mode__text">
                          <strong>In person</strong>
                          <small>Your office address, Ahmedabad</small>
                          <small>Saturday · 10:00 AM – 2:00 PM</small>
                        </span>
                        <span class="bk-radio" aria-hidden="true"></span>
                      </label>
                    </div>
                  </div>
                </div>
                <input type="hidden" name="date" id="dateValue">
              </div>

              <!-- STEP 3: Project interest -->
              <div class="bk-panel" id="bkPanel2" role="tabpanel" aria-labelledby="bkTab2" tabindex="-1" hidden>
                <div class="bk-panel__intro">
                  <h3 class="bk-title">What are you looking for?</h3>
                  <p>Choose everything that applies. You can change this later.</p>
                </div>

                <fieldset class="bk-group">
                  <legend>I need help with</legend>
                  <div class="bk-options">
                    <input type="checkbox" class="btn-check" name="service" id="s0" value="Website design" checked>
                    <label class="bk-chip" for="s0"><i class="bi bi-palette"></i> Website design</label>
                    <input type="checkbox" class="btn-check" name="service" id="s1" value="Web development">
                    <label class="bk-chip" for="s1"><i class="bi bi-code-slash"></i> Web development</label>
                    <input type="checkbox" class="btn-check" name="service" id="s2" value="E-commerce">
                    <label class="bk-chip" for="s2"><i class="bi bi-bag"></i> E-commerce</label>
                    <input type="checkbox" class="btn-check" name="service" id="s3" value="Redesign">
                    <label class="bk-chip" for="s3"><i class="bi bi-arrow-repeat"></i> Redesign</label>
                    <input type="checkbox" class="btn-check" name="service" id="s4" value="Other">
                    <label class="bk-chip" for="s4"><i class="bi bi-three-dots"></i> Other</label>
                  </div>
                </fieldset>

                <div class="row g-4">
                  <div class="col-md-6">
                    <fieldset class="bk-group">
                      <legend>Estimated budget</legend>
                      <div class="bk-options">
                        <input type="radio" class="btn-check" name="budget" id="b0" value="Not sure yet" checked>
                        <label class="bk-chip" for="b0">Not sure yet</label>
                        <input type="radio" class="btn-check" name="budget" id="b1" value="Under ₹25,000">
                        <label class="bk-chip" for="b1">Under ₹25k</label>
                        <input type="radio" class="btn-check" name="budget" id="b2" value="₹25,000 – ₹75,000">
                        <label class="bk-chip" for="b2">₹25k – ₹75k</label>
                        <input type="radio" class="btn-check" name="budget" id="b3" value="₹75,000+">
                        <label class="bk-chip" for="b3">₹75k+</label>
                      </div>
                    </fieldset>
                  </div>
                  <div class="col-md-6">
                    <fieldset class="bk-group">
                      <legend>Timeline</legend>
                      <div class="bk-options">
                        <input type="radio" class="btn-check" name="timeline" id="t0" value="Flexible" checked>
                        <label class="bk-chip" for="t0">Flexible</label>
                        <input type="radio" class="btn-check" name="timeline" id="t1" value="Within 1 month">
                        <label class="bk-chip" for="t1">Within 1 month</label>
                        <input type="radio" class="btn-check" name="timeline" id="t2" value="1–3 months">
                        <label class="bk-chip" for="t2">1–3 months</label>
                        <input type="radio" class="btn-check" name="timeline" id="t3" value="Urgent">
                        <label class="bk-chip" for="t3">Urgent</label>
                      </div>
                    </fieldset>
                  </div>
                </div>
              </div>

              <!-- STEP 4: Message + review -->
              <div class="bk-panel" id="bkPanel3" role="tabpanel" aria-labelledby="bkTab3" tabindex="-1" hidden>
                <div class="row g-4 g-xl-5">
                  <div class="col-lg-7">
                    <div class="bk-panel__intro">
                      <h3 class="bk-title">Anything else we should know?</h3>
                      <p>Tell us about your business, goals and any websites you like.</p>
                    </div>
                    <div class="form-floating">
                      <textarea class="form-control" id="msg" name="message" placeholder="Your message *" required minlength="10" maxlength="1000"></textarea>
                      <label for="msg">Your message *</label>
                      <div class="invalid-feedback"></div>
                    </div>
                    <div class="bk-counter"><span id="count">0</span>/1000</div>
                  </div>
                  <div class="col-lg-5">
                    <aside class="bk-review" aria-label="Summary of your request">
                      <h4>Your request</h4>
                      <dl id="reviewList"></dl>
                    </aside>
                  </div>
                </div>

                <!-- Spam trap: real visitors leave this empty -->
                <input type="text" name="website" class="bk-trap" tabindex="-1" autocomplete="off" aria-hidden="true">
              </div>

              <div class="bk-status form-status" role="status" aria-live="polite"></div>

              <!-- Footer controls -->
              <div class="bk-actions">
                <button type="button" class="bk-btn bk-btn--ghost" id="bkBack" hidden><i class="bi bi-arrow-left"></i> Back</button>
                <div class="bk-progress" id="bkProgress" role="img" aria-label="Step 1 of 4">
                  <span class="bk-dot is-active"></span><span class="bk-dot"></span><span class="bk-dot"></span><span class="bk-dot"></span>
                </div>
                <button type="button" class="bk-btn" id="bkNext"><span>Continue</span> <i class="bi bi-arrow-right"></i></button>
                <button type="submit" class="bk-btn btn-send" id="bkSubmit" hidden>
                  <span class="spinner-border spinner-border-sm d-none" aria-hidden="true"></span>
                  <span class="btn-send__label">Send message</span>
                  <i class="bi bi-send"></i>
                </button>
              </div>
            </div>
          </form>

          <!-- Success state -->
          <div class="bk-done" id="bkDone" hidden tabindex="-1">
            <span class="bk-done__icon"><i class="bi bi-check-lg"></i></span>
            <h3>Thank you, <span id="doneName">friend</span>!</h3>
            <p id="doneText">Your message has been sent. We aim to reply within one business day.</p>
            <button type="button" class="bk-btn bk-btn--ghost" id="bkAgain">Send another message</button>
          </div>
        </div>

        <!-- What happens next -->
        <ol class="bk-next" aria-label="What happens next">
          <li data-aos="fade-up" data-aos-delay="0"><span>1</span><div><h3>We read your message</h3><p>We go through your needs and note any questions.</p></div></li>
          <li data-aos="fade-up" data-aos-delay="100"><span>2</span><div><h3>We talk</h3><p>A short call to understand your goals and timeline.</p></div></li>
          <li data-aos="fade-up" data-aos-delay="200"><span>3</span><div><h3>You get a plan</h3><p>A clear scope, schedule and quote for your project.</p></div></li>
        </ol>
      </div>
    </section>

    <!-- ========== CONTACT CARDS ========== -->
    <section class="container-fluid page-pad bk-ways" aria-label="Ways to reach us">
      <div class="bk-ways__head" data-aos="fade-up"><p class="eyebrow">Other ways to reach us</p><h2 class="section-title">Prefer a <em>direct</em> line?</h2></div>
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

@endsection