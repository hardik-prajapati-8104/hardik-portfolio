{{-- ========== SITE FOOTER ==========
CTA card overlapping a white panel (brand + social + link columns + bottom bar).
The home page already ends with its own big "finale" CTA, so the card is skipped there.
Keep <span id="year"> : home.js / about.js / contact.js / process.js / work.js fill it. --}}
  @php $plainFooter = request()->routeIs('home'); @endphp

  <footer class="site-footer{{ $plainFooter ? ' site-footer--plain' : '' }}" id="siteFooter">
    <div class="site-footer__inner">

      @unless ($plainFooter)
        <section class="sf-cta" data-aos="fade-up" aria-labelledby="sfCtaTitle">
          <svg class="sf-cta__art" viewBox="0 0 1000 300" preserveAspectRatio="xMidYMid slice" aria-hidden="true"
            focusable="false">
            <path d="M-40 262C110 118 238 36 384 72S606 252 706 150 902 -22 1060 62" />
            <path d="M120 340C196 196 330 118 472 160S706 306 826 204" />
            <circle cx="884" cy="58" r="112" />
          </svg>

          <p class="sf-cta__eyebrow">Let&rsquo;s work together</p>
          <h2 class="sf-cta__title" id="sfCtaTitle">Have a project in mind? <em>Let&rsquo;s build it.</em></h2>
          <p class="sf-cta__text">Websites, web apps and CRM systems from one dedicated developer, from the first sketch
            to launch and beyond.</p>

          <div class="sf-cta__actions">
            <a href="{{ url('contact') }}#message" class="sf-btn sf-btn--light"><i class="bi bi-send"
                aria-hidden="true"></i> Start your project</a>
            <a href="https://wa.me/+919173307640" class="sf-btn sf-btn--ghost"><i class="bi bi-whatsapp"
                aria-hidden="true"></i> Message on WhatsApp</a>
          </div>
        </section>
      @endunless

      <div class="sf-panel" data-aos="fade-up" data-aos-delay="80">
        <div class="sf-grid">

          <div class="sf-brand">
            <a href="{{ url('/') }}" class="sf-logo" aria-label="Hardik Prajapati, home">
              <svg viewBox="0 0 34 32" aria-hidden="true" focusable="false">
                <path d="M2 3h7v26H2zM21 3h11L19 29H9z" fill="currentColor" />
              </svg>
              <span>Hardik Prajapati</span>
            </a>
            <p class="sf-brand__text">A freelance web developer building fast, clean and easy-to-manage websites, web
              apps and custom CRM systems with Laravel, PHP and modern JavaScript.</p>
            <ul class="sf-social" aria-label="Social links">
              <li><a href="mailto:hello@example.com" aria-label="Email"><i class="bi bi-envelope"
                    aria-hidden="true"></i></a></li>
              <li><a href="javascript:void(0);" aria-label="LinkedIn"><i class="bi bi-linkedin"
                    aria-hidden="true"></i></a></li>
              <li><a href="https://wa.me/910000000000" aria-label="WhatsApp"><i class="bi bi-whatsapp"
                    aria-hidden="true"></i></a></li>
            </ul>
          </div>

          <nav class="sf-col" aria-labelledby="sfExplore">
            <h2 class="sf-col__title" id="sfExplore">Explore</h2>
            <ul class="sf-links">
              <li><a href="{{ url('/') }}">Home</a></li>
              <li><a href="{{ url('work') }}">Work</a></li>
              <li><a href="{{ url('services') }}">Services</a></li>
              <li><a href="{{ url('process') }}">Process</a></li>
              <li><a href="{{ url('faq') }}">FAQ</a></li>
              <li><a href="{{ url('about') }}">Who are we?</a></li>
              <li><a href="{{ url('contact') }}">Contact</a></li>
            </ul>
          </nav>

          <nav class="sf-col" aria-labelledby="sfServices">
            <h2 class="sf-col__title" id="sfServices">Services</h2>
            <ul class="sf-links">
              <li><a href="{{ url('services') }}#offer">Web Development</a></li>
              <li><a href="{{ url('services') }}#offer">Web Design</a></li>
              <li><a href="{{ url('services') }}#offer">CRM Development</a></li>
              <li><a href="{{ url('services') }}#offer">Full Stack Development</a></li>
              <li><a href="{{ url('services') }}#offer">Social Media Handling</a></li>
              <li><a href="{{ url('services') }}#offer">SEO</a></li>
            </ul>
          </nav>

          <div class="sf-col sf-col--contact">
            <h2 class="sf-col__title">Get in touch</h2>
            <ul class="sf-links sf-links--icons">
              <li><a href="mailto:hello@example.com"><i class="bi bi-envelope"
                    aria-hidden="true"></i>hello@example.com</a></li>
              <li><a href="tel:+910000000000"><i class="bi bi-telephone" aria-hidden="true"></i>+91 00000 00000</a></li>
              <li><a href="https://wa.me/910000000000"><i class="bi bi-whatsapp" aria-hidden="true"></i>WhatsApp
                  chat</a></li>
            </ul>
            <p class="sf-status"><span class="sf-status__dot" aria-hidden="true"></span>Available for new projects</p>
          </div>

        </div>

        <div class="sf-bottom">
          <span>&copy; <span id="year"></span> Hardik Prajapati. All rights reserved.</span>
          <a href="#" class="to-top sf-top">Back to top <i class="bi bi-arrow-up" aria-hidden="true"></i></a>
        </div>
      </div>

    </div>
  </footer>