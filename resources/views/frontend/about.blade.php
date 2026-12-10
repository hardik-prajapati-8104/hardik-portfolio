@extends('frontend.elements.header')

@section('content')

  <link  rel="stylesheet" href="{{ url('public/assets/css/about-profile.css') }}">
  
  {{-- <section class="ah" aria-labelledby="aboutHeroTitle">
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
  </section> --}}

      <!-- ========== ABOUT HERO: dark band + profile card that overlaps into the white area ========== -->
  <section class="ab" id="about-hero" aria-labelledby="aboutHeroTitle">
    <div class="container page-pad position-relative">
      <div class="ab__grid">

        <!-- left column -->
        <div class="ab__left">
          <div class="ab__intro">
            <div>
              <h1 class="ab__title" id="aboutHeroTitle" data-aos="fade-up"><span>About Us</span></h1>
              <p class="ab__lead" data-aos="fade-up" data-aos-delay="80">
                I design and build fast, high-performance websites and web apps that help businesses grow and succeed.
                From business websites to custom Laravel applications, I turn ambitious ideas into reliable, scalable products.
              </p>
            </div>

            <ul class="ab__stats" data-aos="fade-up" data-aos-delay="160">
              <li><b>4+</b><span>Projects Built</span></li>
              <li><b>2025</b><span>BE - IT Graduate</span></li>
              <li><b>1 Day</b><span>Reply Time</span></li>
            </ul>
          </div>

          <div class="ab__journey">
            <h2 class="ab__h2" data-aos="fade-up">The Journey So Far</h2>

            <ol class="ab-steps">
              <li class="ab-step" data-aos="fade-up" data-aos-delay="80">
                <span class="ab-step__dot">1</span>
                <div>
                  <span class="ab-step__year">Sal Engineering and Technical Institute | 2021 – 2025</span>
                  <h3>Bachelor of Technology (B.Tech) – Information Technology</h3>
                  <p>Completed my Bachelor's degree in Information Technology, developing a strong foundation in software development, programming, database management, and modern web technologies.</p>
                </div>
              </li>
              <li class="ab-step" data-aos="fade-up" data-aos-delay="160">
                <span class="ab-step__dot">2</span>
                <div>
                  <span class="ab-step__year">Laravel Web Developer – Internship</span>
                  <h3>Devotion Technology | 7-Month Internship | 2025</h3>
                  <p>Gained hands-on industry experience developing dynamic web applications using Laravel, PHP, MySQL, and modern front-end technologies. Worked on real-world projects, database integration, and responsive web solutions.</p>
                </div>
              </li>
              <li class="ab-step is-now" data-aos="fade-up" data-aos-delay="240">
                <span class="ab-step__dot">3</span>
                <div>
                  <span class="ab-step__year">Laravel Web Developer</span>
                  <h3>Devotion Technology | Present</h3>
                  <p>Currently developing and maintaining scalable web applications, business websites, and custom management systems. Focused on writing clean code, building responsive interfaces, optimizing application performance, and delivering reliable digital solutions.</p>
                </div>
              </li>
            </ol>

          </div>
        </div>

        <!-- right column: profile card + social icons -->
        <div class="ab__right">
          <aside class="ab-card" data-aos="fade-up" data-aos-delay="100" aria-label="Profile">
            <figure class="ab-card__photo">
              {{-- Replace public/assets/img/about-us.webp to change this photo --}}
              <img src="{{ url('public/assets/img/about-us.webp') }}?v={{ @filemtime(public_path('assets/img/about-us.webp')) }}"
                alt="Hardik Prajapati, full-stack web developer" width="1000" height="1094">
            </figure>

            <h2 class="ab-card__name">Hardik Prajapati</h2>
            <p class="ab-card__role">Full-Stack Web Developer</p>
            <p class="ab-card__bio">
              I believe websites should be as fast as they are beautiful. I build custom websites and web apps with
              Laravel, PHP, MySQL and modern front-end tools, from business sites and tourism portals to real estate
              listings and admin panels.
            </p>

            <ul class="ab-card__checks">
              <li><i class="bi bi-check2" aria-hidden="true"></i> Clean, Fast Code</li>
              <li><i class="bi bi-check2" aria-hidden="true"></i> Responsive Design</li>
              <li><i class="bi bi-check2" aria-hidden="true"></i> Scalable Laravel Builds</li>
              <li><i class="bi bi-check2" aria-hidden="true"></i> Ongoing Support</li>
            </ul>

            <ul class="ab-card__tags" aria-label="Skills">
              <li>Laravel</li><li>PHP</li><li>MySQL</li><li>Bootstrap 5</li><li>JavaScript</li><li>HTML5 &amp; CSS3</li>
            </ul>

            <a class="ab-card__cta" href="{{ url('work') }}">
              <svg class="ab-card__arrow" viewBox="0 0 50 26" aria-hidden="true" focusable="false"><circle cx="13" cy="13" r="12" fill="none" stroke="currentColor" stroke-width="1.3"/><path d="M13 13h34M42 8l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
              <span>Let's Work Together</span>
            </a>

          

          </aside>

          <!-- social icons under the profile card -->
          <div class="ab-social">
            <span class="ab-social__label" data-aos="fade-up" data-aos-delay="200">Follow me</span>
            <ul class="ab-social__list" aria-label="Social links">
              {{-- Replace each # with your real profile link (add target="_blank" rel="noopener" if you like) --}}
              <li data-aos="zoom-in" data-aos-delay="250"><a class="is-linkedin" href="#" aria-label="LinkedIn" title="LinkedIn"><i class="bi bi-linkedin" aria-hidden="true"></i></a></li>
              <li data-aos="zoom-in" data-aos-delay="300"><a class="is-github" href="#" aria-label="GitHub" title="GitHub"><i class="bi bi-github" aria-hidden="true"></i></a></li>
              <li data-aos="zoom-in" data-aos-delay="350"><a class="is-instagram" href="#" aria-label="Instagram" title="Instagram"><i class="bi bi-instagram" aria-hidden="true"></i></a></li>
              <li data-aos="zoom-in" data-aos-delay="400"><a class="is-facebook" href="#" aria-label="Facebook" title="Facebook"><i class="bi bi-facebook" aria-hidden="true"></i></a></li>
              <li data-aos="zoom-in" data-aos-delay="450"><a class="is-x" href="#" aria-label="X" title="X"><i class="bi bi-twitter-x" aria-hidden="true"></i></a></li>
              <li data-aos="zoom-in" data-aos-delay="500"><a class="is-youtube" href="#" aria-label="YouTube" title="YouTube"><i class="bi bi-youtube" aria-hidden="true"></i></a></li>
            </ul>
          </div>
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