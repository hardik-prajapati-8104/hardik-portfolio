@extends('frontend.elements.header')

@section('content')

  <!-- ========== HERO (soft light gradient, dotted grid, floating cards, service pills) ========== -->
  <section class="h-hero" id="home">
    <div class="h-hero__bg" aria-hidden="true">
      <i class="hx-blob hx-blob--a"></i>
      <i class="hx-blob hx-blob--b"></i>
      <i class="hx-blob hx-blob--c"></i>
      <span class="hx-dots"></span>
      <span class="hx-spot"></span>
    </div>

    <!-- floating cards (large screens only) -->
    <div class="hx-floats" aria-hidden="true">
      <span class="hx-float hx-float--1" style="--d:18"><span class="hx-float__in">
          <i class="bi bi-palette"></i>
          <span><b>Design</b><small>Approved in round 2</small></span>
        </span></span>
      <span class="hx-float hx-float--2" style="--d:-24"><span class="hx-float__in">
          <i class="bi bi-rocket-takeoff"></i>
          <span><b>Live in 3 weeks</b><small><u></u> Site is online</small></span>
        </span></span>
      <span class="hx-float hx-float--3" style="--d:14"><span class="hx-float__in hx-float__in--code">
          <i class="bi bi-code-slash"></i> Clean Laravel code
        </span></span>
    </div>

    <div class="container-fluid page-pad h-hero__inner">
      <p class="hx-badge" data-aos="fade-down"><i class="hx-badge__dot"></i> Open for new projects<span
          class="hx-badge__more"> &middot; idea to live website in weeks</span></p>

      <h1 class="hx-title">
        <span class="line"><span>We craft</span> <span class="hx-accent">websites
    
          </span></span>
        <span class="line"><span>that move &amp;</span> <em>mean something</em></span>
      </h1>

      <p class="hx-lead" data-aos="fade-up" data-aos-delay="500">Design and development for businesses that want to look
        clear, modern and easy to trust. One experienced developer, a fixed-price quote and a working website in weeks.
      </p>

      <div class="hx-actions" data-aos="fade-up" data-aos-delay="600">
        <a href="{{ url('contact') }}" class="hx-btn hx-btn--primary magnetic">Plan your website <i
            class="bi bi-arrow-right" aria-hidden="true"></i></a>
        <a href="{{ url('work') }}" class="hx-btn hx-btn--ghost magnetic">Explore our work <i class="bi bi-arrow-right"
            aria-hidden="true"></i></a>
      </div>

      <ul class="hx-pills" data-aos="fade-up" data-aos-delay="750">
        <li><a href="{{ url('services') }}"><span class="hx-pills__ico"><i class="bi bi-window-desktop"></i></span>
            Business Websites</a></li>
        <li><a href="{{ url('services') }}"><span class="hx-pills__ico"><i class="bi bi-layers"></i></span> Web Apps &amp;
            Dashboards</a></li>
        <li><a href="{{ url('services') }}"><span class="hx-pills__ico"><i class="bi bi-bag-heart"></i></span> Online
            Stores</a></li>
        <li><a href="{{ url('services') }}"><span class="hx-pills__ico"><i class="bi bi-phone"></i></span> Mobile-first
            Design</a></li>
      </ul>
    </div>
  </section>

  <!-- ========== FAQ ========== -->
  <section class="qa section" id="faq">
    <div class="container-fluid page-pad">
      <div class="qa__grid">
        <div class="qa__intro">
          <p class="wwd__tag" data-aos="fade-down"><i class="bi bi-question-circle" aria-hidden="true"></i> FAQ</p>
          <h2 class="qa__title" data-aos="fade-up">Common <br class="d-none d-lg-block">Questions.</h2>
          <p class="qa__lead" data-aos="fade-up" data-aos-delay="100">The things clients ask before booking a call.</p>
          <a href="{{ url('contact') }}" class="how__cta magnetic" data-aos="fade-up" data-aos-delay="200">Contact us
            <span class="how__cta-icon" aria-hidden="true"><i class="bi bi-arrow-right"></i></span></a>
        </div>

        <div class="qa__list">
          <div class="qa__item is-open" data-aos="fade-up">
            <h3 class="qa__q"><button type="button" id="qa1-btn" aria-expanded="true" aria-controls="qa1"><span>What do
                  you build?</span><i class="bi bi-chevron-down" aria-hidden="true"></i></button></h3>
            <div class="qa__a" id="qa1" role="region" aria-labelledby="qa1-btn">
              <div>
                <p>We design and develop custom websites and web apps for growing businesses: business sites, landing
                  pages, online stores, dashboards and admin panels, built with Laravel and modern front-end tools.</p>
              </div>
            </div>
          </div>
          <div class="qa__item" data-aos="fade-up" data-aos-delay="60">
            <h3 class="qa__q"><button type="button" id="qa2-btn" aria-expanded="false" aria-controls="qa2"><span>How
                  long does a website take?</span><i class="bi bi-chevron-down" aria-hidden="true"></i></button></h3>
            <div class="qa__a" id="qa2" role="region" aria-labelledby="qa2-btn">
              <div>
                <p>Most business websites take about 2 to 4 weeks from kickoff to launch, depending on the number of
                  pages and features. Larger web apps are scoped and planned separately.</p>
              </div>
            </div>
          </div>
          <div class="qa__item" data-aos="fade-up" data-aos-delay="120">
            <h3 class="qa__q"><button type="button" id="qa3-btn" aria-expanded="false" aria-controls="qa3"><span>How is
                  pricing decided?</span><i class="bi bi-chevron-down" aria-hidden="true"></i></button></h3>
            <div class="qa__a" id="qa3" role="region" aria-labelledby="qa3-btn">
              <div>
                <p>After a short discovery call we agree on the pages, features and timeline, then send a fixed-price
                  quote. There are no surprise invoices, and anything outside the plan is quoted before work starts.</p>
              </div>
            </div>
          </div>
          <div class="qa__item" data-aos="fade-up" data-aos-delay="180">
            <h3 class="qa__q"><button type="button" id="qa4-btn" aria-expanded="false" aria-controls="qa4"><span>Do I
                  own the website and code?</span><i class="bi bi-chevron-down" aria-hidden="true"></i></button></h3>
            <div class="qa__a" id="qa4" role="region" aria-labelledby="qa4-btn">
              <div>
                <p>Yes. You own the finished website, its content and the source code. Everything is handed over at
                  launch, and we explain how it is set up so you are never locked in.</p>
              </div>
            </div>
          </div>
          <div class="qa__item" data-aos="fade-up" data-aos-delay="240">
            <h3 class="qa__q"><button type="button" id="qa5-btn" aria-expanded="false" aria-controls="qa5"><span>Can you
                  work with my existing tools?</span><i class="bi bi-chevron-down" aria-hidden="true"></i></button></h3>
            <div class="qa__a" id="qa5" role="region" aria-labelledby="qa5-btn">
              <div>
                <p>Usually, yes. We can connect your site to tools you already use, such as payment gateways, email
                  services, CRMs, WhatsApp or booking systems, as long as they offer an API or an integration.</p>
              </div>
            </div>
          </div>
          <div class="qa__item" data-aos="fade-up" data-aos-delay="300">
            <h3 class="qa__q"><button type="button" id="qa6-btn" aria-expanded="false" aria-controls="qa6"><span>Will my
                  site work on mobile and load fast?</span><i class="bi bi-chevron-down" aria-hidden="true"></i></button>
            </h3>
            <div class="qa__a" id="qa6" role="region" aria-labelledby="qa6-btn">
              <div>
                <p>Yes. Every site is built mobile-first and checked on common phones, tablets and desktop browsers,
                  with light pages that load quickly.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <script type="application/ld+json">
          {
            "@@context": "https://schema.org",
            "@@type": "FAQPage",
            "mainEntity": [
              {
                "@@type": "Question",
                "name": "What do you build?",
                "acceptedAnswer": {
                  "@@type": "Answer",
                  "text": "We design and develop custom websites and web apps for growing businesses: business sites, landing pages, online stores, dashboards and admin panels, built with Laravel and modern front-end tools."
                }
              },
              {
                "@@type": "Question",
                "name": "How long does a website take?",
                "acceptedAnswer": {
                  "@@type": "Answer",
                  "text": "Most business websites take about 2 to 4 weeks from kickoff to launch, depending on the number of pages and features. Larger web apps are scoped and planned separately."
                }
              },
              {
                "@@type": "Question",
                "name": "How is pricing decided?",
                "acceptedAnswer": {
                  "@@type": "Answer",
                  "text": "After a short discovery call we agree on the pages, features and timeline, then send a fixed-price quote. There are no surprise invoices, and anything outside the plan is quoted before work starts."
                }
              },
              {
                "@@type": "Question",
                "name": "Do I own the website and code?",
                "acceptedAnswer": {
                  "@@type": "Answer",
                  "text": "Yes. You own the finished website, its content and the source code. Everything is handed over at launch, and we explain how it is set up so you are never locked in."
                }
              },
              {
                "@@type": "Question",
                "name": "Can you work with my existing tools?",
                "acceptedAnswer": {
                  "@@type": "Answer",
                  "text": "Usually, yes. We can connect your site to tools you already use, such as payment gateways, email services, CRMs, WhatsApp or booking systems, as long as they offer an API or an integration."
                }
              },
              {
                "@@type": "Question",
                "name": "Will my site work on mobile and load fast?",
                "acceptedAnswer": {
                  "@@type": "Answer",
                  "text": "Yes. Every site is built mobile-first and checked on common phones, tablets and desktop browsers, with light pages that load quickly."
                }
              }
            ]
          }
                </script>
  </section>


@endsection