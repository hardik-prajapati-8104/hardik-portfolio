 
@extends('frontend.elements.header')

@section('content')

  <main>
    <!-- ========== HERO WITH INTERACTIVE DOT FIELD ========== -->
    <section class="h-hero" id="home">
      <canvas id="field" aria-hidden="true"></canvas>
      <div class="container-fluid page-pad h-hero__inner">
        <p class="badge-pill" data-aos="fade-down"><span></span> Open for new projects</p>
        <h1 class="h-title">
          <span class="line"><span>We craft</span> <span class="pic pic--1" aria-hidden="true"><i class="bi bi-palette"></i></span> <span>websites</span></span>
          <span class="line"><span>that</span> <span class="pic pic--2" aria-hidden="true"><i class="bi bi-lightning-charge-fill"></i></span> <span>move</span> <span class="amp">&amp;</span></span>
          <span class="line"><em>mean something</em></span>
        </h1>
        <p class="h-lead" data-aos="fade-up" data-aos-delay="500">Design and development for businesses that want to look clear, modern and easy to trust.</p>
        <div class="d-flex flex-wrap justify-content-center gap-3" data-aos="fade-up" data-aos-delay="600">
          <a href="#brief" class="btn btn-pill btn-brand magnetic"><i class="bi bi-stars"></i> Plan your website</a>
          <a href="work.html" class="btn btn-pill btn-chat magnetic"><i class="bi bi-grid"></i> See our work</a>
        </div>
      </div>
    </section>

    <!-- ========== CONCEPT BRAND STRIP ========== -->
    <div class="strip" aria-hidden="true"><div class="strip__track"><div><span><i class="bi bi-flower1"></i> Bloom</span><span><i class="bi bi-heart-half"></i> Kindred Circle</span><span><i class="bi bi-sun"></i> Sunmoss</span><span><i class="bi bi-water"></i> Tidewell</span><span><i class="bi bi-triangle"></i> Northpeak</span><span><i class="bi bi-bag-heart"></i> Plumcart</span></div><div><span><i class="bi bi-flower1"></i> Bloom</span><span><i class="bi bi-heart-half"></i> Kindred Circle</span><span><i class="bi bi-sun"></i> Sunmoss</span><span><i class="bi bi-water"></i> Tidewell</span><span><i class="bi bi-triangle"></i> Northpeak</span><span><i class="bi bi-bag-heart"></i> Plumcart</span></div></div></div>

    <!-- ========== BENTO SERVICES ========== -->
    <section class="section container-fluid page-pad">
      <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4" data-aos="fade-up">
        <div><p class="eyebrow">What we do</p><h2 class="section-title mb-0">Everything your site <em>needs</em></h2></div>
        <a href="about.html" class="link-arrow">Who are we? <i class="bi bi-arrow-right"></i></a>
      </div>
      <div class="bento">
        <article class="box box--design" data-aos="fade-up">
          <div class="swatches" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></div>
          <h3>Design</h3><p>A visual style built around your brand and your content.</p>
        </article>
        <article class="box box--code" data-aos="fade-up" data-aos-delay="100">
          <pre aria-hidden="true"><code id="typed"></code><span class="caret"></span></pre>
          <h3>Development</h3><p>Clean, responsive code that is easy to update.</p>
        </article>
        <article class="box box--speed" data-aos="fade-up">
          <svg class="gauge" viewBox="0 0 120 70" aria-hidden="true"><path d="M10 64a50 50 0 0 1 100 0"/><path class="gauge__fill" d="M10 64a50 50 0 0 1 100 0" pathLength="100"/><line class="gauge__needle" x1="60" y1="64" x2="24" y2="64"/></svg>
          <h3>Speed</h3><p>Light pages that respect your visitor’s time.</p>
        </article>
        <article class="box box--mobile" data-aos="fade-up" data-aos-delay="100">
          <div class="phone" aria-hidden="true"><div><s></s><s></s><s></s><s></s><s></s><s></s></div></div>
          <h3>Mobile first</h3><p>Comfortable on every screen size.</p>
        </article>
        <article class="box box--care" data-aos="fade-up" data-aos-delay="200">
          <div class="rings" aria-hidden="true"><i class="bi bi-shield-check"></i></div>
          <h3>Care</h3><p>Updates and support after launch.</p>
        </article>
      </div>
    </section>

    <!-- ========== SCROLL SHOWCASE ========== -->
    <section class="show">
      <div class="container-fluid page-pad">
        <div class="row g-5">
          <div class="col-lg-5">
          <article class="show__item" data-index="0">
            <span class="show__num">01</span>
            <p class="eyebrow">Website design · Concept</p>
            <h3>Calm layouts that explain</h3>
            <p>A wellness studio concept with soft colour, clear services and a simple booking enquiry.</p>
            <a href="work.html#projects" class="link-arrow">See the work <i class="bi bi-arrow-right"></i></a>
            <div class="show__inline"><span class="mock mock--bloom" aria-hidden="true">
              <span class="mock__bar"><i></i><i></i><i></i></span>
              <span class="mock__screen"><span class="mock__page">
                <span class="mock__nav"><b><i class="bi bi-flower1"></i> Bloom</b><em></em><em></em><em></em></span>
                <span class="mock__hero"><span><strong>Grow with calm</strong><em></em><em></em><u></u></span><span class="mock__art"><i class="bi bi-flower1"></i></span></span>
                <span class="mock__row"><s></s><s></s><s></s></span>
                <span class="mock__band"></span>
                <span class="mock__row mock__row--two"><s></s><s></s></span>
                <span class="mock__foot"></span>
              </span></span>
            </span></div>
          </article>
          <article class="show__item" data-index="1">
            <span class="show__num">02</span>
            <p class="eyebrow">E-commerce · Concept</p>
            <h3>Stores that feel easy</h3>
            <p>A food brand concept with a product-first layout planned for mobile shoppers.</p>
            <a href="work.html#projects" class="link-arrow">See the work <i class="bi bi-arrow-right"></i></a>
            <div class="show__inline"><span class="mock mock--sunmoss" aria-hidden="true">
              <span class="mock__bar"><i></i><i></i><i></i></span>
              <span class="mock__screen"><span class="mock__page">
                <span class="mock__nav"><b><i class="bi bi-sun"></i> Sunmoss</b><em></em><em></em><em></em></span>
                <span class="mock__hero"><span><strong>Goodness in a jar</strong><em></em><em></em><u></u></span><span class="mock__art"><i class="bi bi-sun"></i></span></span>
                <span class="mock__row"><s></s><s></s><s></s></span>
                <span class="mock__band"></span>
                <span class="mock__row mock__row--two"><s></s><s></s></span>
                <span class="mock__foot"></span>
              </span></span>
            </span></div>
          </article>
          <article class="show__item" data-index="2">
            <span class="show__num">03</span>
            <p class="eyebrow">Web development · Concept</p>
            <h3>Tools that do the work</h3>
            <p>A booking dashboard concept with trip listings and date selection.</p>
            <a href="work.html#projects" class="link-arrow">See the work <i class="bi bi-arrow-right"></i></a>
            <div class="show__inline"><span class="mock mock--northpeak" aria-hidden="true">
              <span class="mock__bar"><i></i><i></i><i></i></span>
              <span class="mock__screen"><span class="mock__page">
                <span class="mock__nav"><b><i class="bi bi-triangle"></i> Northpeak</b><em></em><em></em><em></em></span>
                <span class="mock__hero"><span><strong>Plan your next climb</strong><em></em><em></em><u></u></span><span class="mock__art"><i class="bi bi-triangle"></i></span></span>
                <span class="mock__row"><s></s><s></s><s></s></span>
                <span class="mock__band"></span>
                <span class="mock__row mock__row--two"><s></s><s></s></span>
                <span class="mock__foot"></span>
              </span></span>
            </span></div>
          </article>
          </div>
          <div class="col-lg-7 d-none d-lg-block">
            <div class="show__stage" aria-hidden="true">
            <div class="show__screen is-active"><span class="mock mock--bloom" aria-hidden="true">
              <span class="mock__bar"><i></i><i></i><i></i></span>
              <span class="mock__screen"><span class="mock__page">
                <span class="mock__nav"><b><i class="bi bi-flower1"></i> Bloom</b><em></em><em></em><em></em></span>
                <span class="mock__hero"><span><strong>Grow with calm</strong><em></em><em></em><u></u></span><span class="mock__art"><i class="bi bi-flower1"></i></span></span>
                <span class="mock__row"><s></s><s></s><s></s></span>
                <span class="mock__band"></span>
                <span class="mock__row mock__row--two"><s></s><s></s></span>
                <span class="mock__foot"></span>
              </span></span>
            </span></div>
            <div class="show__screen"><span class="mock mock--sunmoss" aria-hidden="true">
              <span class="mock__bar"><i></i><i></i><i></i></span>
              <span class="mock__screen"><span class="mock__page">
                <span class="mock__nav"><b><i class="bi bi-sun"></i> Sunmoss</b><em></em><em></em><em></em></span>
                <span class="mock__hero"><span><strong>Goodness in a jar</strong><em></em><em></em><u></u></span><span class="mock__art"><i class="bi bi-sun"></i></span></span>
                <span class="mock__row"><s></s><s></s><s></s></span>
                <span class="mock__band"></span>
                <span class="mock__row mock__row--two"><s></s><s></s></span>
                <span class="mock__foot"></span>
              </span></span>
            </span></div>
            <div class="show__screen"><span class="mock mock--northpeak" aria-hidden="true">
              <span class="mock__bar"><i></i><i></i><i></i></span>
              <span class="mock__screen"><span class="mock__page">
                <span class="mock__nav"><b><i class="bi bi-triangle"></i> Northpeak</b><em></em><em></em><em></em></span>
                <span class="mock__hero"><span><strong>Plan your next climb</strong><em></em><em></em><u></u></span><span class="mock__art"><i class="bi bi-triangle"></i></span></span>
                <span class="mock__row"><s></s><s></s><s></s></span>
                <span class="mock__band"></span>
                <span class="mock__row mock__row--two"><s></s><s></s></span>
                <span class="mock__foot"></span>
              </span></span>
            </span></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== BRIEF BUILDER ========== -->
    <section class="section container-fluid page-pad" id="brief">
      <div class="brief">
        <div class="row g-4 g-lg-5">
          <div class="col-lg-7" data-aos="fade-right">
            <p class="eyebrow">Plan your website</p>
            <h2 class="section-title">Tell us what you <em>need</em></h2>
            <form id="briefForm">
              <fieldset class="my-4"><legend>Project type</legend><div class="d-flex flex-wrap gap-2"><input type="radio" class="btn-check" name="type" id="t0" value="Website design" checked><label class="chip" for="t0">Website design</label><input type="radio" class="btn-check" name="type" id="t1" value="Web development"><label class="chip" for="t1">Web development</label><input type="radio" class="btn-check" name="type" id="t2" value="E-commerce"><label class="chip" for="t2">E-commerce</label><input type="radio" class="btn-check" name="type" id="t3" value="Redesign"><label class="chip" for="t3">Redesign</label></div></fieldset>
              <fieldset><legend>Features</legend><div class="d-flex flex-wrap gap-2"><input type="checkbox" class="btn-check" name="feature" id="f0" value="Contact form"><label class="chip" for="f0">Contact form</label><input type="checkbox" class="btn-check" name="feature" id="f1" value="Animations"><label class="chip" for="f1">Animations</label><input type="checkbox" class="btn-check" name="feature" id="f2" value="Online payments"><label class="chip" for="f2">Online payments</label><input type="checkbox" class="btn-check" name="feature" id="f3" value="Blog"><label class="chip" for="f3">Blog</label><input type="checkbox" class="btn-check" name="feature" id="f4" value="Admin panel"><label class="chip" for="f4">Admin panel</label><input type="checkbox" class="btn-check" name="feature" id="f5" value="SEO basics"><label class="chip" for="f5">SEO basics</label></div></fieldset>
            </form>
          </div>
          <div class="col-lg-5" data-aos="fade-left">
            <div class="ticket" aria-live="polite">
              <small>Your project brief</small>
              <h3 id="briefType">Website design</h3>
              <ul id="briefList"></ul>
              <a href="contact.html#message" id="briefSend" class="btn btn-pill btn-light">Continue to contact <i class="bi bi-arrow-right"></i></a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== PROCESS TEASER ========== -->
    <section class="container-fluid page-pad">
      <div class="text-center mb-4" data-aos="fade-up">
        <p class="eyebrow">How it works</p><h2 class="section-title">Five steps, <em>no confusion</em></h2>
      </div>
      <ol class="flow">
        <li data-aos="fade-up" data-aos-delay="0"><a href="process.html"><span>01</span>Discover<i class="bi bi-arrow-up-right"></i></a></li><li data-aos="fade-up" data-aos-delay="100"><a href="process.html"><span>02</span>Plan<i class="bi bi-arrow-up-right"></i></a></li><li data-aos="fade-up" data-aos-delay="200"><a href="process.html"><span>03</span>Design<i class="bi bi-arrow-up-right"></i></a></li><li data-aos="fade-up" data-aos-delay="300"><a href="process.html"><span>04</span>Develop<i class="bi bi-arrow-up-right"></i></a></li><li data-aos="fade-up" data-aos-delay="400"><a href="process.html"><span>05</span>Launch<i class="bi bi-arrow-up-right"></i></a></li>
      </ol>
    </section>

    <!-- ========== BIG CTA ========== -->
    <section class="section container-fluid page-pad pb-0">
      <div class="finale" data-aos="zoom-in">
        <h2>Let’s make it <em>happen.</em></h2>
        <a href="contact.html" class="spin" aria-label="Contact us">
          <svg viewBox="0 0 200 200" aria-hidden="true"><path id="circle" d="M100 100m-76 0a76 76 0 1 1 152 0a76 76 0 1 1-152 0" fill="none"/><text><textPath href="#circle" textLength="472">GET IN TOUCH • START A PROJECT •</textPath></text></svg>
          <i class="bi bi-arrow-up-right"></i>
        </a>
      </div>
    </section>
  </main>

@endsection