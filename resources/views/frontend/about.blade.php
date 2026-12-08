@extends('frontend.elements.header')

@section('content')

  <section class="ah" aria-labelledby="aboutHeroTitle">
    <div class="ah__stage">
      <div class="ah__left">
        <div class="ah__copy">
          <span class="ah__pix" aria-hidden="true"><i></i><i></i></span>
          <h1 class="ah__title" id="aboutHeroTitle">
            <span>Get to know</span>
            <span>Hardik Prajapati</span>
          </h1>
          <p class="ah__text">
            A freelance web developer who goes beyond just building websites &ndash; delivering clear,
            fast and reliable work built on honesty, good communication and a client-first approach,
            to help small businesses grow online.
          </p>
        </div>
      </div>
    </div>

    <div class="container-fluid page-pad ah__wrap">
      <ul class="ah__belt">
        <li><i class="bi bi-graph-up-arrow" aria-hidden="true"></i><span>Custom Laravel<br>Development</span></li>
        <li><i class="bi bi-phone" aria-hidden="true"></i><span>Responsive<br>Design</span></li>
        <li><i class="bi bi-speedometer2" aria-hidden="true"></i><span>Fast Loading<br>Performance</span></li>
        <li><i class="bi bi-telephone-outbound" aria-hidden="true"></i><span>Ongoing<br>Support</span></li>
      </ul>
      <span class="ah__shape ah__shape--a" aria-hidden="true"></span>
      <span class="ah__shape ah__shape--b" aria-hidden="true"></span>
      <span class="ah__shape ah__shape--c" aria-hidden="true"></span>
    </div>
  </section>

  <!-- ========== ABOUT US: heading on top, text left, photo right ========== -->
  <section class="au" id="about-us" aria-labelledby="aboutUsTitle">
    <div class="container-fluid page-pad">
      <header class="au__head">
        <h2 class="au__title" id="aboutUsTitle" data-aos="fade-up">About us</h2>
        <p class="au__sub" data-aos="fade-up" data-aos-delay="100">
          As a web development freelancer I am committed to building custom web solutions<br class="d-none d-md-inline">
          that drive business success.
        </p>
      </header>

      {{-- To show the photo on the left instead, add the class "flex-lg-row-reverse" to the row below --}}
      <div class="row align-items-center g-5">
        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="150">
          <p class="au__text">
            At my web development service I specialize in creating custom web solutions that help
            businesses achieve their online goals. With experience across design, development and
            e-commerce, I work closely with every client to build websites, web applications and online
            stores that meet their unique needs and deliver real results.
          </p>
          <p class="au__text">
            My mission is to provide my clients with the tools they need to succeed in the online
            marketplace. I stay up to date with the latest web technologies and trends so that I can
            always deliver the highest quality work. I believe every business deserves a website that
            reflects its personality and communicates its message clearly to the target audience.
          </p>
          <a class="au__btn" href="{{ url('contact') }}">Get in touch <i class="bi bi-arrow-right"
              aria-hidden="true"></i></a>
        </div>

        <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
          <figure class="au__photo">
            {{-- Replace public/assets/img/about-us.webp to change this photo --}}
            <img
              src="{{ url('public/assets/img/about-us.webp') }}?v={{ @filemtime(public_path('assets/img/about-us.webp')) }}"
              alt="Hardik Prajapati, freelance web developer" width="1000" height="1094" loading="lazy">
            <figcaption><b>Hardik Prajapati</b><small>Freelance Web Developer</small></figcaption>
          </figure>
        </div>
      </div>
    </div>
  </section>

  <!-- ========== WHY CHOOSE US: 6 outlined cards with floating icons ========== -->
  <section class="wc" id="why-choose-us" aria-labelledby="whyChooseTitle">
    <div class="container-fluid page-pad">
      <header class="wc__head">
        <h2 class="wc__title" id="whyChooseTitle" data-aos="fade-up">Why Choose Us</h2>
        <p class="wc__sub" data-aos="fade-up" data-aos-delay="100">One developer. A clear process. A website that works
          for your business.</p>
      </header>

      <div class="row wc__grid">
        <div class="col-md-6 col-xl-4" data-aos="fade-up" data-aos-delay="0">
          <article class="wc__card" tabindex="0">
            <span class="wc__icon wc__icon--tl wc-red" aria-hidden="true"><i class="bi bi-code-slash"></i></span>
            <h3>Custom Built</h3>
            <p>Every website is coded around your goals, with no cookie-cutter templates or bloated page builders.</p>
          </article>
        </div>
        <div class="col-md-6 col-xl-4" data-aos="fade-up" data-aos-delay="120">
          <article class="wc__card" tabindex="0">
            <span class="wc__icon wc__icon--tl wc-amber" aria-hidden="true"><i
                class="bi bi-lightning-charge-fill"></i></span>
            <h3>Fast &amp; Responsive</h3>
            <p>Quick loading pages that look sharp on phones, tablets and desktops, so visitors stay and enquire.</p>
          </article>
        </div>
        <div class="col-md-6 col-xl-4" data-aos="fade-up" data-aos-delay="240">
          <article class="wc__card" tabindex="0">
            <span class="wc__icon wc__icon--tl wc-blue" aria-hidden="true"><i class="bi bi-chat-heart-fill"></i></span>
            <h3>Clear Communication</h3>
            <p>Plain language, regular updates and one direct contact from the first call until launch day.</p>
          </article>
        </div>
        <div class="col-md-6 col-xl-4" data-aos="fade-up" data-aos-delay="0">
          <article class="wc__card" tabindex="0">
            <span class="wc__icon wc__icon--tl wc-teal" aria-hidden="true"><i class="bi bi-cash-coin"></i></span>
            <h3>Fixed-Price Quotes</h3>
            <p>Know the cost before we start. No surprise invoices, no hidden extras, just an honest quote.</p>
          </article>
        </div>
        <div class="col-md-6 col-xl-4" data-aos="fade-up" data-aos-delay="120">
          <article class="wc__card" tabindex="0">
            <span class="wc__icon wc__icon--tl wc-dark" aria-hidden="true"><i class="bi bi-shield-check"></i></span>
            <h3>Secure &amp; Reliable</h3>
            <p>Safe logins, clean Laravel code, backups and updates keep your site protected at all times.</p>
          </article>
        </div>
        <div class="col-md-6 col-xl-4" data-aos="fade-up" data-aos-delay="240">
          <article class="wc__card" tabindex="0">
            <span class="wc__icon wc__icon--tl wc-silver" aria-hidden="true"><i class="bi bi-headset"></i></span>
            <h3>Ongoing Support</h3>
            <p>Help does not stop at launch. Get quick fixes, updates and advice whenever your business needs them.</p>
          </article>
        </div>
      </div>
    </div>
  </section>

    <!-- ========== WHAT WE OFFER (swipeable cards + progress) ========== -->
  <section class="svc-offer svc-page" id="offer">
    <div class="container-fluid page-pad">
      <div class="svc-offer__head">
        <p class="svc-offer__label" data-aos="fade-up">What we offer</p>
        <h2 class="svc-offer__title" data-aos="fade-up" data-aos-delay="80">Our services designed with <b>you</b> in mind
        </h2>
        <p class="svc-offer__lead" data-aos="fade-up" data-aos-delay="160">Benefit from hands-on experience and a clear,
          honest process. One dedicated developer is responsible for building, designing and growing your digital
          presence, from the first sketch to the results you can measure.</p>
      </div>

      <div class="svc-carousel" role="region" aria-roledescription="carousel" aria-label="Our services">
        <ul class="svc-track" tabindex="0" aria-label="Services, scroll horizontally">

          <li class="svc-card" style="--i: 0; --c: #ee5a3c">
            <span class="svc-card__icon" aria-hidden="true"><i class="bi bi-code-slash"></i></span>
            <h3>Web Development</h3>
            <p>We build fast, secure and easy-to-manage websites and web apps with Laravel, PHP and modern JavaScript.
              From business websites and landing pages to custom portals, booking systems and online stores, everything is
              coded cleanly, tested on real devices and handed over with full ownership.</p>
            <a href="{{ url('contact') }}#message" class="svc-card__link"><svg class="svc-card__arrow" viewBox="0 0 38 12" aria-hidden="true" focusable="false"><path d="M0 6h36M31 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="svc-card__label">Discuss this service</span></a>
          </li>

          <li class="svc-card" style="--i: 1; --c: #ee5a3c">
            <span class="svc-card__icon" aria-hidden="true"><i class="bi bi-palette"></i></span>
            <h3>Web Design</h3>
            <p>Clear, modern design that explains your business in seconds. We plan layouts, typography and colour around
              your brand and your customers, design mobile-first, and deliver responsive pages that look consistent on
              every screen, with wireframes and UI/UX that guide visitors towards one clear action.</p>
           
            <a href="{{ url('contact') }}#message" class="svc-card__link"><svg class="svc-card__arrow" viewBox="0 0 38 12" aria-hidden="true" focusable="false"><path d="M0 6h36M31 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="svc-card__label">Discuss this service</span></a>
          </li>

          <li class="svc-card" style="--i: 2; --c: #ee5a3c">
            <span class="svc-card__icon" aria-hidden="true"><i class="bi bi-people"></i></span>
            <h3>CRM Development</h3>
            <p>Custom CRM and admin systems built around the way your team really works. Manage leads, customers,
              follow-ups, quotations, invoices and reports in one place, with role-based access, email and WhatsApp
              notifications, and dashboards that show what needs attention today.</p>
            
            <a href="{{ url('contact') }}#message" class="svc-card__link"><svg class="svc-card__arrow" viewBox="0 0 38 12" aria-hidden="true" focusable="false"><path d="M0 6h36M31 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="svc-card__label">Discuss this service</span></a>
          </li>

          <li class="svc-card" style="--i: 3; --c: #ee5a3c">
            <span class="svc-card__icon" aria-hidden="true"><i class="bi bi-layers"></i></span>
            <h3>Full Stack Development</h3>
            <p>End-to-end development from database design and APIs to the front-end interface. We handle authentication,
              payments, third-party integrations, admin panels and deployment, so you get one accountable developer for
              the whole product instead of several handoffs.</p>
            
            <a href="{{ url('contact') }}#message" class="svc-card__link"><svg class="svc-card__arrow" viewBox="0 0 38 12" aria-hidden="true" focusable="false"><path d="M0 6h36M31 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="svc-card__label">Discuss this service</span></a>
          </li>

          <li class="svc-card" style="--i: 4; --c: #ee5a3c">
            <span class="svc-card__icon" aria-hidden="true"><i class="bi bi-megaphone"></i></span>
            <h3>Social Media Handling</h3>
            <p>A consistent, on-brand social media presence without the daily effort. We plan content calendars, design
              posts and creatives, write captions, schedule publishing and manage your pages, with simple monthly reports
              so you can see reach and engagement.</p>
          
            <a href="{{ url('contact') }}#message" class="svc-card__link"><svg class="svc-card__arrow" viewBox="0 0 38 12" aria-hidden="true" focusable="false"><path d="M0 6h36M31 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="svc-card__label">Discuss this service</span></a>
          </li>

          <li class="svc-card" style="--i: 5; --c: #ee5a3c">
            <span class="svc-card__icon" aria-hidden="true"><i class="bi bi-graph-up-arrow"></i></span>
            <h3>SEO</h3>
            <p>Get found by the customers who are already searching for you. We handle technical SEO, on-page
              optimization, keyword research, page speed, structured data and content improvements, plus Google Business
              Profile and Search Console setup, with clear progress reports.</p>
            
            <a href="{{ url('contact') }}#message" class="svc-card__link"><svg class="svc-card__arrow" viewBox="0 0 38 12" aria-hidden="true" focusable="false"><path d="M0 6h36M31 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="svc-card__label">Discuss this service</span></a>
          </li>
          
        </ul>

        <div class="svc-controls">
          <div class="svc-progress" role="presentation"><span></span></div>
          <button type="button" class="svc-arrow svc-arrow--prev" aria-label="Previous services"><i
              class="bi bi-chevron-left" aria-hidden="true"></i></button>
          <button type="button" class="svc-arrow svc-arrow--next" aria-label="Next services"><i
              class="bi bi-chevron-right" aria-hidden="true"></i></button>
        </div>
      </div>
    </div>
  </section>

    <!-- ========== WEB DEVELOPMENT PROCESS: 7 grey cards, floating icon badge, red hover ========== -->
  <section class="wp" id="web-development-process" aria-labelledby="wpTitle">
    <div class="container-fluid page-pad">
      <header class="wp__head">
        <h2 class="wp__title" id="wpTitle" data-aos="fade-up">Web Development Process</h2>
        <p class="wp__sub" data-aos="fade-up" data-aos-delay="120">A simple, transparent 7-step process, so you always know what happens next.</p>
      </header>

      <ol class="wp__list">
        <li class="wp__item" data-aos="fade-up" data-aos-delay="0">
          <article class="wp__card" tabindex="0">
            <span class="wp__badge" aria-hidden="true"><i class="bi bi-clipboard-check"></i></span>
            <span class="wp__num" aria-hidden="true">01</span>
            <h3>Planning</h3>
            <p>Define goals, audience, scope, timeline and budget before a single line of code.</p>
          </article>
        </li>
        <li class="wp__item" data-aos="fade-up" data-aos-delay="80">
          <article class="wp__card" tabindex="0">
            <span class="wp__badge" aria-hidden="true"><i class="bi bi-card-checklist"></i></span>
            <span class="wp__num" aria-hidden="true">02</span>
            <h3>Requirements Analysis</h3>
            <p>Collect and document every feature, user role and integration the project needs.</p>
          </article>
        </li>
        <li class="wp__item" data-aos="fade-up" data-aos-delay="160">
          <article class="wp__card" tabindex="0">
            <span class="wp__badge" aria-hidden="true"><i class="bi bi-diagram-3"></i></span>
            <span class="wp__num" aria-hidden="true">03</span>
            <h3>System &amp; Software Design</h3>
            <p>Map the architecture, database and UI flow so the build stays clean and scalable.</p>
          </article>
        </li>
        <li class="wp__item" data-aos="fade-up" data-aos-delay="240">
          <article class="wp__card" tabindex="0">
            <span class="wp__badge" aria-hidden="true"><i class="bi bi-code-slash"></i></span>
            <span class="wp__num" aria-hidden="true">04</span>
            <h3>Development (Coding)</h3>
            <p>Build the website or app with clean Laravel, PHP and modern JavaScript code.</p>
          </article>
        </li>
        <li class="wp__item" data-aos="fade-up" data-aos-delay="320">
          <article class="wp__card" tabindex="0">
            <span class="wp__badge" aria-hidden="true"><i class="bi bi-bug"></i></span>
            <span class="wp__num" aria-hidden="true">05</span>
            <h3>Testing &amp; Quality Assurance</h3>
            <p>Test every feature on real devices and browsers, then fix bugs before launch.</p>
          </article>
        </li>
        <li class="wp__item" data-aos="fade-up" data-aos-delay="400">
          <article class="wp__card" tabindex="0">
            <span class="wp__badge" aria-hidden="true"><i class="bi bi-rocket-takeoff"></i></span>
            <span class="wp__num" aria-hidden="true">06</span>
            <h3>Deployment</h3>
            <p>Launch on the live server with SSL, backups and a smooth, zero-surprise go-live.</p>
          </article>
        </li>
        <li class="wp__item" data-aos="fade-up" data-aos-delay="480">
          <article class="wp__card" tabindex="0">
            <span class="wp__badge" aria-hidden="true"><i class="bi bi-gear-wide-connected"></i></span>
            <span class="wp__num" aria-hidden="true">07</span>
            <h3>Maintenance &amp; Optimization</h3>
            <p>Keep it fast, secure and up to date with ongoing support and improvements.</p>
          </article>
        </li>
      </ol>
    </div>
  </section>

  @include('frontend.elements.faq-section')

  @push('scripts')
    <script src="{{ url('public/assets/js/services.js') }}"></script>
  @endpush

@endsection