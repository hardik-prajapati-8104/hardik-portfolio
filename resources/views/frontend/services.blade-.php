@extends('frontend.elements.header')

@section('content')

    <!-- ========== WHAT WE OFFER (swipeable cards + progress) ========== -->
    <section class="svc-offer svc-page" id="offer">
      <div class="container-fluid page-pad">
        <div class="svc-offer__head">
          <p class="svc-offer__label" data-aos="fade-up">What we offer</p>
          <h2 class="svc-offer__title" data-aos="fade-up" data-aos-delay="80">Our services designed with <b>you</b> in mind</h2>
          <p class="svc-offer__lead" data-aos="fade-up" data-aos-delay="160">Benefit from hands-on experience and a clear, honest process. One dedicated developer is responsible for building, designing and growing your digital presence, from the first sketch to the results you can measure.</p>
        </div>

        <div class="svc-carousel" role="region" aria-roledescription="carousel" aria-label="Our services">
          <ul class="svc-track" tabindex="0" aria-label="Services, scroll horizontally">
          <li class="svc-card" style="--i: 0">
            <span class="svc-card__icon" aria-hidden="true"><i class="bi bi-code-slash"></i></span>
            <h3>Web Development</h3>
            <p>We build fast, secure and easy-to-manage websites and web apps with Laravel, PHP and modern JavaScript. From business websites and landing pages to custom portals, booking systems and online stores, everything is coded cleanly, tested on real devices and handed over with full ownership.</p>
            <ul class="svc-card__tags"><li>Laravel & PHP</li><li>E-commerce</li><li>Landing pages</li></ul>
            <a href="{{ url('contact') }}#message" class="svc-card__link">Discuss this service <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
          </li>
          <li class="svc-card" style="--i: 1">
            <span class="svc-card__icon" aria-hidden="true"><i class="bi bi-palette"></i></span>
            <h3>Web Design</h3>
            <p>Clear, modern design that explains your business in seconds. We plan layouts, typography and colour around your brand and your customers, design mobile-first, and deliver responsive pages that look consistent on every screen, with wireframes and UI/UX that guide visitors towards one clear action.</p>
            <ul class="svc-card__tags"><li>UI / UX</li><li>Responsive</li><li>Brand-led</li></ul>
            <a href="{{ url('contact') }}#message" class="svc-card__link">Discuss this service <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
          </li>
          <li class="svc-card" style="--i: 2">
            <span class="svc-card__icon" aria-hidden="true"><i class="bi bi-people"></i></span>
            <h3>CRM Development</h3>
            <p>Custom CRM and admin systems built around the way your team really works. Manage leads, customers, follow-ups, quotations, invoices and reports in one place, with role-based access, email and WhatsApp notifications, and dashboards that show what needs attention today.</p>
            <ul class="svc-card__tags"><li>Lead tracking</li><li>Dashboards</li><li>Role-based access</li></ul>
            <a href="{{ url('contact') }}#message" class="svc-card__link">Discuss this service <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
          </li>
          <li class="svc-card" style="--i: 3">
            <span class="svc-card__icon" aria-hidden="true"><i class="bi bi-layers"></i></span>
            <h3>Full Stack Development</h3>
            <p>End-to-end development from database design and APIs to the front-end interface. We handle authentication, payments, third-party integrations, admin panels and deployment, so you get one accountable developer for the whole product instead of several handoffs.</p>
            <ul class="svc-card__tags"><li>APIs</li><li>Integrations</li><li>Deployment</li></ul>
            <a href="{{ url('contact') }}#message" class="svc-card__link">Discuss this service <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
          </li>
          <li class="svc-card" style="--i: 4">
            <span class="svc-card__icon" aria-hidden="true"><i class="bi bi-megaphone"></i></span>
            <h3>Social Media Handling</h3>
            <p>A consistent, on-brand social media presence without the daily effort. We plan content calendars, design posts and creatives, write captions, schedule publishing and manage your pages, with simple monthly reports so you can see reach and engagement.</p>
            <ul class="svc-card__tags"><li>Content calendar</li><li>Creatives</li><li>Reporting</li></ul>
            <a href="{{ url('contact') }}#message" class="svc-card__link">Discuss this service <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
          </li>
          <li class="svc-card" style="--i: 5">
            <span class="svc-card__icon" aria-hidden="true"><i class="bi bi-graph-up-arrow"></i></span>
            <h3>SEO</h3>
            <p>Get found by the customers who are already searching for you. We handle technical SEO, on-page optimization, keyword research, page speed, structured data and content improvements, plus Google Business Profile and Search Console setup, with clear progress reports.</p>
            <ul class="svc-card__tags"><li>Technical SEO</li><li>On-page</li><li>Local SEO</li></ul>
            <a href="{{ url('contact') }}#message" class="svc-card__link">Discuss this service <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
          </li>
          </ul>

          <div class="svc-controls">
            <div class="svc-progress" role="presentation"><span></span></div>
            <button type="button" class="svc-arrow svc-arrow--prev" aria-label="Previous services"><i class="bi bi-chevron-left" aria-hidden="true"></i></button>
            <button type="button" class="svc-arrow svc-arrow--next" aria-label="Next services"><i class="bi bi-chevron-right" aria-hidden="true"></i></button>
          </div>
        </div>
      </div>
    </section>

@push('scripts')
  <script src="{{ url('public/assets/js/services.js') }}"></script>
@endpush

@endsection
