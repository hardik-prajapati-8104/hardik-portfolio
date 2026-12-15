@extends('frontend.elements.header')

@section('content')

    <!-- ========== OUR SERVICES (6 gradient-outlined cards: text, icon + title, arrow button) ========== -->
    <section class="sl" id="our-services" aria-labelledby="ourServicesTitle">

      <div class="container-fluid page-pad">
        <header class="sl__head">
          <h2 class="sl__title" id="ourServicesTitle" data-aos="fade-up">Our <span>Services</span></h2>
          <p class="sl__sub" data-aos="fade-up" data-aos-delay="80">Gain a competitive edge with custom development services for businesses with a unique approach.</p>
        </header>
        <div class="row sl__grid">
        <div class="col-md-6 col-xl-4 sl__item" data-sl-item data-aos="fade-up" data-aos-delay="0">
          <article class="sl-card">
            <a class="sl-card__cover" href="{{ url('contact') }}#message" tabindex="-1" aria-hidden="true"></a>
              <div class="sl-card__title"><i class="bi bi-code-slash sl-card__icon" style="--c: #2f7de1" aria-hidden="true"></i>
              <h3>Web Development</h3></div>
            <p>I build fast, secure and easy-to-manage websites and web apps with Laravel, PHP and modern JavaScript. From business websites and landing pages to custom portals, booking systems and online stores, everything is coded cleanly, tested on real devices and handed over with full ownership.</p>
            <div class="sl-card__foot">
              <a class="sl-card__go" href="{{ url('contact') }}#message" aria-label="Discuss Web Development"><svg class="sl-card__arrow" viewBox="0 0 38 12" aria-hidden="true" focusable="false"><path d="M0 6h36M31 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="sl-card__label">Learn more</span></a>
            </div>
          </article>
        </div>
        <div class="col-md-6 col-xl-4 sl__item" data-sl-item data-aos="fade-up" data-aos-delay="110">
          <article class="sl-card">
            <a class="sl-card__cover" href="{{ url('contact') }}#message" tabindex="-1" aria-hidden="true"></a>
              <div class="sl-card__title"><i class="bi bi-palette sl-card__icon" style="--c: #ee5a3c" aria-hidden="true"></i>
              <h3>Web Design</h3></div>
            <p>Clear, modern, mobile-first design that explains your business in seconds. I plan layouts, typography and colour around your brand and your customers, and deliver responsive pages with wireframes and UI/UX that guide every visitor towards one clear action.</p>
            <div class="sl-card__foot">
              <a class="sl-card__go" href="{{ url('contact') }}#message" aria-label="Discuss Web Design"><svg class="sl-card__arrow" viewBox="0 0 38 12" aria-hidden="true" focusable="false"><path d="M0 6h36M31 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="sl-card__label">Learn more</span></a>
            </div>
          </article>
        </div>
        <div class="col-md-6 col-xl-4 sl__item" data-sl-item data-aos="fade-up" data-aos-delay="220">
          <article class="sl-card">
            <a class="sl-card__cover" href="{{ url('contact') }}#message" tabindex="-1" aria-hidden="true"></a>
              <div class="sl-card__title"><i class="bi bi-people sl-card__icon" style="--c: #7a4fe0" aria-hidden="true"></i>
              <h3>CRM Development</h3></div>
            <p>Custom CRM and admin systems built around the way your team really works. Manage leads, customers, follow-ups, quotations, invoices and reports in one place, with role-based access, email and WhatsApp notifications and dashboards that show what needs attention today.</p>
            <div class="sl-card__foot">
              <a class="sl-card__go" href="{{ url('contact') }}#message" aria-label="Discuss CRM Development"><svg class="sl-card__arrow" viewBox="0 0 38 12" aria-hidden="true" focusable="false"><path d="M0 6h36M31 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="sl-card__label">Learn more</span></a>
            </div>
          </article>
        </div>
        <div class="col-md-6 col-xl-4 sl__item" data-sl-item data-aos="fade-up" data-aos-delay="0">
          <article class="sl-card">
            <a class="sl-card__cover" href="{{ url('contact') }}#message" tabindex="-1" aria-hidden="true"></a>
              <div class="sl-card__title"><i class="bi bi-layers sl-card__icon" style="--c: #12a58a" aria-hidden="true"></i>
              <h3>Full Stack Development</h3></div>
            <p>End-to-end development from database design and APIs to the front-end interface. I handle authentication, payments, third-party integrations, admin panels and deployment, so you get one accountable developer for the whole product instead of several handoffs.</p>
            <div class="sl-card__foot">
              <a class="sl-card__go" href="{{ url('contact') }}#message" aria-label="Discuss Full Stack Development"><svg class="sl-card__arrow" viewBox="0 0 38 12" aria-hidden="true" focusable="false"><path d="M0 6h36M31 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="sl-card__label">Learn more</span></a>
            </div>
          </article>
        </div>
        <div class="col-md-6 col-xl-4 sl__item" data-sl-item data-aos="fade-up" data-aos-delay="110">
          <article class="sl-card">
            <a class="sl-card__cover" href="{{ url('contact') }}#message" tabindex="-1" aria-hidden="true"></a>
              <div class="sl-card__title"><i class="bi bi-megaphone sl-card__icon" style="--c: #d6409f" aria-hidden="true"></i>
              <h3>Social Media Handling</h3></div>
            <p>A consistent, on-brand social media presence without the daily effort. I plan content calendars, design posts and creatives, write captions, schedule publishing and manage your pages, with simple monthly reports so you can see reach and engagement.</p>
            <div class="sl-card__foot">
              <a class="sl-card__go" href="{{ url('contact') }}#message" aria-label="Discuss Social Media Handling"><svg class="sl-card__arrow" viewBox="0 0 38 12" aria-hidden="true" focusable="false"><path d="M0 6h36M31 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="sl-card__label">Learn more</span></a>
            </div>
          </article>
        </div>
        <div class="col-md-6 col-xl-4 sl__item" data-sl-item data-aos="fade-up" data-aos-delay="220">
          <article class="sl-card">
            <a class="sl-card__cover" href="{{ url('contact') }}#message" tabindex="-1" aria-hidden="true"></a>
              <div class="sl-card__title"><i class="bi bi-graph-up-arrow sl-card__icon" style="--c: #2e9b4f" aria-hidden="true"></i>
              <h3>SEO</h3></div>
            <p>Get found by the customers who are already searching for you. I handle technical SEO, on-page optimization, keyword research, page speed, structured data and content improvements, plus Google Business Profile and Search Console setup with clear progress reports.</p>
            <div class="sl-card__foot">
              <a class="sl-card__go" href="{{ url('contact') }}#message" aria-label="Discuss SEO"><svg class="sl-card__arrow" viewBox="0 0 38 12" aria-hidden="true" focusable="false"><path d="M0 6h36M31 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="sl-card__label">Learn more</span></a>
            </div>
          </article>
        </div>
        <div class="col-md-6 col-xl-4 sl__item" data-sl-item data-aos="fade-up" data-aos-delay="0">
          <article class="sl-card">
            <a class="sl-card__cover" href="{{ url('contact') }}#message" tabindex="-1" aria-hidden="true"></a>
              <div class="sl-card__title"><i class="bi bi-cart3 sl-card__icon" style="--c: #e8890c" aria-hidden="true"></i>
              <h3>E-commerce Development</h3></div>
            <p>Online stores that are simple to manage and easy to buy from. I set up product catalogues, carts, secure checkout, payment gateways, order emails and an admin panel, all tuned for speed on mobile so more visitors turn into paying customers.</p>
            <div class="sl-card__foot">
              <a class="sl-card__go" href="{{ url('contact') }}#message" aria-label="Discuss E-commerce Development"><svg class="sl-card__arrow" viewBox="0 0 38 12" aria-hidden="true" focusable="false"><path d="M0 6h36M31 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="sl-card__label">Learn more</span></a>
            </div>
          </article>
        </div>
        <div class="col-md-6 col-xl-4 sl__item" data-sl-item data-aos="fade-up" data-aos-delay="110">
          <article class="sl-card">
            <a class="sl-card__cover" href="{{ url('contact') }}#message" tabindex="-1" aria-hidden="true"></a>
              <div class="sl-card__title"><i class="bi bi-plug sl-card__icon" style="--c: #0891b2" aria-hidden="true"></i>
              <h3>API &amp; Third-Party Integration</h3></div>
            <p>Connect your website with the tools your business already uses. I build and consume REST APIs, and integrate payment gateways, WhatsApp and email services, CRMs, maps and booking systems so your data flows without copy and paste.</p>
            <div class="sl-card__foot">
              <a class="sl-card__go" href="{{ url('contact') }}#message" aria-label="Discuss API &amp; Third-Party Integration"><svg class="sl-card__arrow" viewBox="0 0 38 12" aria-hidden="true" focusable="false"><path d="M0 6h36M31 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="sl-card__label">Learn more</span></a>
            </div>
          </article>
        </div>
        <div class="col-md-6 col-xl-4 sl__item" data-sl-item data-aos="fade-up" data-aos-delay="220">
          <article class="sl-card">
            <a class="sl-card__cover" href="{{ url('contact') }}#message" tabindex="-1" aria-hidden="true"></a>
              <div class="sl-card__title"><i class="bi bi-speedometer2 sl-card__icon" style="--c: #dc2626" aria-hidden="true"></i>
              <h3>Performance Optimization</h3></div>
            <p>Make a slow website fast. I audit load time and Core Web Vitals, then fix heavy images, slow queries, caching and render-blocking scripts, so your pages open quickly for visitors and rank better in search.</p>
            <div class="sl-card__foot">
              <a class="sl-card__go" href="{{ url('contact') }}#message" aria-label="Discuss Performance Optimization"><svg class="sl-card__arrow" viewBox="0 0 38 12" aria-hidden="true" focusable="false"><path d="M0 6h36M31 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="sl-card__label">Learn more</span></a>
            </div>
          </article>
        </div>
        <div class="col-md-6 col-xl-4 sl__item" data-sl-item data-aos="fade-up" data-aos-delay="0">
          <article class="sl-card">
            <a class="sl-card__cover" href="{{ url('contact') }}#message" tabindex="-1" aria-hidden="true"></a>
              <div class="sl-card__title"><i class="bi bi-tools sl-card__icon" style="--c: #475569" aria-hidden="true"></i>
              <h3>Maintenance &amp; Support</h3></div>
            <p>Ongoing care for your website after launch. I handle updates, backups, security checks, bug fixes and small content or feature changes, with quick replies so your site stays online, secure and up to date.</p>
            <div class="sl-card__foot">
              <a class="sl-card__go" href="{{ url('contact') }}#message" aria-label="Discuss Maintenance &amp; Support"><svg class="sl-card__arrow" viewBox="0 0 38 12" aria-hidden="true" focusable="false"><path d="M0 6h36M31 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="sl-card__label">Learn more</span></a>
            </div>
          </article>
        </div>
        </div>

        <!-- Pagination: 6 services per page, switches without reloading (public/assets/js/services-list.js) -->
        <nav class="sl-pager" id="slPager" aria-label="Services pagination">
          <p class="sl-pager__info" id="slInfo" aria-live="polite"></p>
          <ul class="pagination sl-pagination"></ul>
        </nav>
      </div>
    </section>

    @include('frontend.elements.faq-section')


    @push('scripts')
      <script src="{{ url('public/assets/js/services-list.js') }}?v={{ @filemtime(public_path('assets/js/services-list.js')) }}"></script>
    @endpush

@endsection
