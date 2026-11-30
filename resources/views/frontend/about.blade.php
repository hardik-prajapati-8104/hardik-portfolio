@extends('frontend.elements.header')

@section('content')

  <main>
    <!-- ========== HERO ========== -->
    <section class="a-hero container-fluid page-pad">
      <div class="row align-items-center g-5">
        <div class="col-lg-7">
          <p class="eyebrow" data-aos="fade-up">Who are we?</p>
          <h1 class="a-title">
            <span data-aos="fade-up" data-aos-delay="100">Small team spirit,</span>
            <span data-aos="fade-up" data-aos-delay="200"><em>big attention</em></span>
            <span data-aos="fade-up" data-aos-delay="300">to detail.</span>
          </h1>
          <p class="hero__text" data-aos="fade-up" data-aos-delay="400">
            We design and build websites that explain your business clearly
            and feel good to use.
          </p>
          <div class="d-flex flex-wrap gap-3" data-aos="fade-up" data-aos-delay="500">
            <a href="#story" class="btn btn-pill btn-brand"><i class="bi bi-arrow-down-circle"></i> Our story</a>
            <a href="contact.html" class="btn btn-pill btn-chat"><i class="bi bi-chat-dots"></i> Say hello</a>
          </div>
        </div>

        <div class="col-lg-5" data-aos="zoom-in" data-aos-delay="300">
          <div class="orbit" aria-hidden="true">
            <div class="orbit__core">HP</div>
            <div class="orbit__ring orbit__ring--1">
              <span><i class="bi bi-palette"></i></span><span><i class="bi bi-code-slash"></i></span>
            </div>
            <div class="orbit__ring orbit__ring--2">
              <span><i class="bi bi-phone"></i></span><span><i class="bi bi-rocket-takeoff"></i></span><span><i class="bi bi-search"></i></span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== MARQUEE ========== -->
    <div class="marquee" aria-hidden="true">
      <div class="marquee__track"><div><span>Design</span><i class="bi bi-asterisk"></i><span>Development</span><i class="bi bi-asterisk"></i><span>Branding</span><i class="bi bi-asterisk"></i><span>E-commerce</span><i class="bi bi-asterisk"></i><span>Support</span><i class="bi bi-asterisk"></i><span>Design</span><i class="bi bi-asterisk"></i><span>Development</span><i class="bi bi-asterisk"></i><span>Branding</span><i class="bi bi-asterisk"></i><span>E-commerce</span><i class="bi bi-asterisk"></i><span>Support</span><i class="bi bi-asterisk"></i></div><div><span>Design</span><i class="bi bi-asterisk"></i><span>Development</span><i class="bi bi-asterisk"></i><span>Branding</span><i class="bi bi-asterisk"></i><span>E-commerce</span><i class="bi bi-asterisk"></i><span>Support</span><i class="bi bi-asterisk"></i><span>Design</span><i class="bi bi-asterisk"></i><span>Development</span><i class="bi bi-asterisk"></i><span>Branding</span><i class="bi bi-asterisk"></i><span>E-commerce</span><i class="bi bi-asterisk"></i><span>Support</span><i class="bi bi-asterisk"></i></div></div>
    </div>

    <!-- ========== STORY: words light up on scroll ========== -->
    <section class="section container-fluid page-pad" id="story">
      <p class="eyebrow" data-aos="fade-up">Our story</p>
      <p class="reveal">We believe a website should not be a long, painful project. It should be an honest picture of your business: who you are, what you offer and why people can trust you. So we keep the process simple, speak in plain language and care about every pixel until it feels right.</p>
    </section>

    <!-- ========== VALUES: expanding panels ========== -->
    <section class="container-fluid page-pad" id="values">
      <h2 class="section-title mb-4" data-aos="fade-up">What we <em>stand for</em></h2>
      <div class="panels" data-aos="fade-up" data-aos-delay="100">
        <article class="panel is-open" tabindex="0">
          <span class="panel__num">01</span>
          <i class="bi bi-chat-square-heart panel__icon" aria-hidden="true"></i>
          <div class="panel__body"><h3>Listen first</h3><p>We start with your goals, your audience and your words, before we draw a single screen.</p></div>
        </article>
        <article class="panel" tabindex="0">
          <span class="panel__num">02</span>
          <i class="bi bi-gem panel__icon" aria-hidden="true"></i>
          <div class="panel__body"><h3>Keep it clear</h3><p>Simple layouts, readable text and pages that guide visitors to the next step.</p></div>
        </article>
        <article class="panel" tabindex="0">
          <span class="panel__num">03</span>
          <i class="bi bi-lightning-charge panel__icon" aria-hidden="true"></i>
          <div class="panel__body"><h3>Build it fast</h3><p>Light code, tidy structure and layouts that work on phones, tablets and desktops.</p></div>
        </article>
        <article class="panel" tabindex="0">
          <span class="panel__num">04</span>
          <i class="bi bi-people panel__icon" aria-hidden="true"></i>
          <div class="panel__body"><h3>Stay with you</h3><p>Launch is not the end. We help you update and improve your website.</p></div>
        </article>
      </div>
    </section>

    <!-- ========== SERVICES ========== -->
    <section class="section container-fluid page-pad">
      <h2 class="section-title mb-4" data-aos="fade-up">What we <em>do best</em></h2>
      <div class="row g-4">
        <div class="col-lg-4" data-aos="flip-left" data-aos-delay="0">
          <article class="skill">
            <span class="skill__icon"><i class="bi bi-palette"></i></span>
            <h3>UI / UX Design</h3><p>Wireframes, visual style and page layouts made around your content.</p>
            <ul><li>Wireframes</li><li>Prototypes</li><li>Style guide</li></ul>
          </article>
        </div>
        <div class="col-lg-4" data-aos="flip-left" data-aos-delay="150">
          <article class="skill">
            <span class="skill__icon"><i class="bi bi-code-slash"></i></span>
            <h3>Web Development</h3><p>Clean front-end and back-end code that is easy to maintain.</p>
            <ul><li>HTML & Bootstrap</li><li>JavaScript</li><li>PHP</li></ul>
          </article>
        </div>
        <div class="col-lg-4" data-aos="flip-left" data-aos-delay="300">
          <article class="skill">
            <span class="skill__icon"><i class="bi bi-graph-up-arrow"></i></span>
            <h3>Care & Growth</h3><p>Updates, speed checks and search-friendly basics after launch.</p>
            <ul><li>Maintenance</li><li>Performance</li><li>SEO basics</li></ul>
          </article>
        </div>
      </div>
    </section>

    <!-- ========== STATS ========== -->
    <section class="container-fluid page-pad">
      <div class="stats">
        <div class="row g-4 text-center">
          <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="0">
            <strong class="stat__num"><span data-count="100">100</span>%</strong>
            <span class="stat__label">Responsive layouts</span>
          </div>
          <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
            <strong class="stat__num"><span data-count="4">4</span></strong>
            <span class="stat__label">Clear project steps</span>
          </div>
          <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
            <strong class="stat__num"><span data-count="1">1</span></strong>
            <span class="stat__label">Direct point of contact</span>
          </div>
          <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
            <strong class="stat__num"><span data-count="6">6</span></strong>
            <span class="stat__label">Days a week available</span>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== TIMELINE ========== -->
    <section class="section container-fluid page-pad" id="process">
      <div class="text-center mb-5" data-aos="fade-up">
        <p class="eyebrow">Process</p>
        <h2 class="section-title">How we <em>work together</em></h2>
      </div>
      <ol class="tl">
        <li class="tl__line" aria-hidden="true"><span></span></li>
        <li class="tl__item">
          <span class="tl__dot">1</span>
          <div class="tl__card" data-aos="fade-right"><h3>Discover</h3><p>We learn about your business, your visitors and what the website must achieve.</p></div>
        </li>
        <li class="tl__item">
          <span class="tl__dot">2</span>
          <div class="tl__card" data-aos="fade-left"><h3>Design</h3><p>You see the layout and style, give feedback, and we refine it together.</p></div>
        </li>
        <li class="tl__item">
          <span class="tl__dot">3</span>
          <div class="tl__card" data-aos="fade-right"><h3>Develop</h3><p>The approved design becomes a responsive, animated website.</p></div>
        </li>
        <li class="tl__item">
          <span class="tl__dot">4</span>
          <div class="tl__card" data-aos="fade-left"><h3>Launch</h3><p>We test, publish and show you how to keep it up to date.</p></div>
        </li>
      </ol>
    </section>

    <!-- ========== FOUNDER ========== -->
    <section class="container-fluid page-pad pb-5">
      <div class="founder">
        <div class="row align-items-center g-4 g-lg-5">
          <div class="col-md-4" data-aos="fade-right">
            <!-- Replace this block with: <img src="images/photo.jpg" alt="Hardik Prajapati" class="founder__photo"> -->
            <div class="founder__photo" aria-hidden="true">HP</div>
          </div>
          <div class="col-md-8" data-aos="fade-left">
            <p class="eyebrow">Meet the person behind it</p>
            <h2 class="section-title">Hardik Prajapati</h2>
            <p class="founder__quote">“Tell me what you want your visitors to feel. I will help turn that into a website.”</p>
            <a href="contact.html" class="btn btn-pill btn-brand"><i class="bi bi-envelope"></i> Get in touch</a>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== CTA ========== -->
    <section class="container-fluid page-pad pt-4">
      <div class="cta" data-aos="zoom-in">
        <h2>Have an idea? <em>Let’s shape it.</em></h2>
        <a href="contact.html#message" class="btn btn-pill btn-light"><i class="bi bi-send"></i> Start a project</a>
      </div>
    </section>
  </main>

@endsection