@extends('frontend.elements.header')

@section('content')

    <!-- ========== HERO WITH INTERACTIVE DOT FIELD ========== -->
    <section class="h-hero" id="home">
      <canvas id="field" aria-hidden="true"></canvas>
      <div class="container-fluid page-pad h-hero__inner">
        <p class="badge-pill" data-aos="fade-down"><span></span> Open for new projects</p>
        <h1 class="h-title">
          <span class="line"><span>We craft</span> <span class="pic pic--1" aria-hidden="true"><i
                class="bi bi-palette"></i></span> <span>websites</span></span>
          <span class="line"><span>that</span> <span class="pic pic--2" aria-hidden="true"><i
                class="bi bi-lightning-charge-fill"></i></span> <span>move</span> <span class="amp">&amp;</span></span>
          <span class="line"><em>mean something</em></span>
        </h1>
        <p class="h-lead" data-aos="fade-up" data-aos-delay="500">Design and development for businesses that want to look
          clear, modern and easy to trust.</p>
        <div class="d-flex flex-wrap justify-content-center gap-3" data-aos="fade-up" data-aos-delay="600">
          <a href="#brief" class="btn btn-pill btn-brand magnetic"><i class="bi bi-stars"></i> Plan your website</a>
          <a href="work.html" class="btn btn-pill btn-chat magnetic"><i class="bi bi-grid"></i> See our work</a>
        </div>
      </div>
    </section>

    <!-- ========== CONCEPT BRAND STRIP ========== -->
    <div class="strip" aria-hidden="true">
      <div class="strip__track">
        <div><span><i class="bi bi-flower1"></i> Bloom</span><span><i class="bi bi-heart-half"></i> Kindred
            Circle</span><span><i class="bi bi-sun"></i> Sunmoss</span><span><i class="bi bi-water"></i>
            Tidewell</span><span><i class="bi bi-triangle"></i> Northpeak</span><span><i class="bi bi-bag-heart"></i>
            Plumcart</span></div>
        <div><span><i class="bi bi-flower1"></i> Bloom</span><span><i class="bi bi-heart-half"></i> Kindred
            Circle</span><span><i class="bi bi-sun"></i> Sunmoss</span><span><i class="bi bi-water"></i>
            Tidewell</span><span><i class="bi bi-triangle"></i> Northpeak</span><span><i class="bi bi-bag-heart"></i>
            Plumcart</span></div>
      </div>
    </div>

    <!-- ========== HOW WE WORK (3 feature cards) ========== -->
    <section class="wwd section container-fluid page-pad" id="approach">
      <div class="wwd__head">
        <p class="wwd__tag" data-aos="fade-down"><i class="bi bi-stars" aria-hidden="true"></i> How we work</p>
        <h2 class="wwd__title" data-aos="fade-up">How we actually <em>work.</em></h2>
        <p class="wwd__lead" data-aos="fade-up" data-aos-delay="100">We build clear, fast websites and web apps for
          growing businesses. <strong>One experienced developer</strong> works directly with you, from the first sketch to
          launch and the updates that follow.</p>
      </div>

      <div class="wwd__grid">
        <!-- Card 1 -->
        <article class="wwd-card wwd-card--peach" data-aos="fade-up">
          <span class="wwd-card__icon" aria-hidden="true"><i class="bi bi-person-gear"></i></span>
          <h3>A hands-on developer</h3>
          <p>Not a faceless agency or a ticket queue. One experienced builder who joins your conversation, learns how your
            business works and owns the result.</p>
          <div class="wwd-card__visual wwd-people" aria-hidden="true">
            <span class="wwd-people__stack">
              <i class="bi bi-palette"></i><i class="bi bi-code-slash"></i><i class="bi bi-chat-dots"></i><i
                class="bi bi-shield-check"></i>
            </span>
            <span class="wwd-people__text"><b>1</b> point of contact</span>
          </div>
        </article>

        <!-- Card 2 -->
        <article class="wwd-card wwd-card--blue" data-aos="fade-up" data-aos-delay="120">
          <span class="wwd-card__icon" aria-hidden="true"><i class="bi bi-stars"></i></span>
          <h3>Modern tools, clean code</h3>
          <p>We use proven technology like Laravel, Bootstrap and JavaScript, plus smart tooling, to ship faster without
            cutting corners on quality.</p>
          <div class="wwd-card__visual wwd-tools" aria-hidden="true">
            <span class="wwd-tools__chips">
              <i class="bi bi-filetype-php"></i><i class="bi bi-bootstrap-fill"></i><i class="bi bi-filetype-js"></i><i
                class="bi bi-filetype-css"></i><i class="bi bi-git"></i>
            </span>
            <span class="wwd-tools__more">+ more tools</span>
          </div>
        </article>

        <!-- Card 3 -->
        <article class="wwd-card wwd-card--green" data-aos="fade-up" data-aos-delay="240">
          <span class="wwd-card__icon" aria-hidden="true"><i class="bi bi-layers"></i></span>
          <h3>Built around your business</h3>
          <p>No need to start over. We fit the website around the tools, content and data you already use, and connect
            everything together.</p>
          <div class="wwd-card__visual wwd-flow" aria-hidden="true">
            <span class="wwd-flow__node"><i class="bi bi-cloud"></i></span>
            <span class="wwd-flow__dots"><i></i><i></i><i></i></span>
            <span class="wwd-flow__hub"><i class="bi bi-diagram-3-fill"></i></span>
            <span class="wwd-flow__dots wwd-flow__dots--r"><i></i><i></i><i></i></span>
            <span class="wwd-flow__node"><i class="bi bi-database"></i></span>
          </div>
        </article>
      </div>
    </section>

    <!-- ========== BENTO SERVICES ========== -->
    <section class="section container-fluid page-pad">
      <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4" data-aos="fade-up">
        <div>
          <p class="eyebrow">What we do</p>
          <h2 class="section-title mb-0">Everything your site <em>needs</em></h2>
        </div>
        <a href="about.html" class="link-arrow">Who are we? <i class="bi bi-arrow-right"></i></a>
      </div>
      <div class="bento">
        <article class="box box--design" data-aos="fade-up">
          <div class="swatches" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></div>
          <h3>Design</h3>
          <p>A visual style built around your brand and your content.</p>
        </article>
        <article class="box box--code" data-aos="fade-up" data-aos-delay="100">
          <pre aria-hidden="true"><code id="typed"></code><span class="caret"></span></pre>
          <h3>Development</h3>
          <p>Clean, responsive code that is easy to update.</p>
        </article>
        <article class="box box--speed" data-aos="fade-up">
          <svg class="gauge" viewBox="0 0 120 70" aria-hidden="true">
            <path d="M10 64a50 50 0 0 1 100 0" />
            <path class="gauge__fill" d="M10 64a50 50 0 0 1 100 0" pathLength="100" />
            <line class="gauge__needle" x1="60" y1="64" x2="24" y2="64" />
          </svg>
          <h3>Speed</h3>
          <p>Light pages that respect your visitor’s time.</p>
        </article>
        <article class="box box--mobile" data-aos="fade-up" data-aos-delay="100">
          <div class="phone" aria-hidden="true">
            <div><s></s><s></s><s></s><s></s><s></s><s></s></div>
          </div>
          <h3>Mobile first</h3>
          <p>Comfortable on every screen size.</p>
        </article>
        <article class="box box--care" data-aos="fade-up" data-aos-delay="200">
          <div class="rings" aria-hidden="true"><i class="bi bi-shield-check"></i></div>
          <h3>Care</h3>
          <p>Updates and support after launch.</p>
        </article>
      </div>
    </section>

    <!-- ========== WHY NOW (numbered points + sticky profile card) ========== -->
    <section class="why section" id="why-now">
      <div class="container-fluid page-pad">
        <div class="why__grid">
          <div class="why__main">
            <p class="wwd__tag" data-aos="fade-down"><i class="bi bi-stars" aria-hidden="true"></i> Why now</p>
            <h2 class="why__title" data-aos="fade-up">Why a custom website finally makes sense for <em>growing
                businesses</em></h2>
            <p class="why__lead" data-aos="fade-up" data-aos-delay="100">For years, a custom website meant a big agency, a
              long wait and an even bigger bill, so many businesses settled for a template. Three things changed that.</p>

            <div class="why__list">
              <article class="why__item is-active" tabindex="0" data-aos="fade-up">
                <span class="why__num">01</span>
                <div>
                  <h3>Modern tooling</h3>
                  <p>Modern frameworks and AI-assisted workflows let one developer ship in weeks what used to take months,
                    so a custom site fits a growing-business budget.</p>
                </div>
              </article>
              <article class="why__item" tabindex="0" data-aos="fade-up" data-aos-delay="100">
                <span class="why__num">02</span>
                <div>
                  <h3>Clean code you own</h3>
                  <p>Your site is built on Laravel and standard web technology, so it stays fast, easy to update and never
                    locked to a single platform.</p>
                </div>
              </article>
              <article class="why__item" tabindex="0" data-aos="fade-up" data-aos-delay="200">
                <span class="why__num">03</span>
                <div>
                  <h3>Direct collaboration</h3>
                  <p>No specs thrown over a wall. You work with the person building your site and see real progress from
                    the first week.</p>
                </div>
              </article>
            </div>
          </div>

          <aside class="why__aside" data-aos="fade-up" data-aos-delay="150">
            <div class="why__card">
              <div class="why__photo">
                <div class="why__who"><b>Hardik Prajapati</b><span>Web Designer &amp; Developer</span></div>
                <span class="why__glow" aria-hidden="true"></span>
                <span class="why__chip why__chip--1" aria-hidden="true"><i class="bi bi-code-slash"></i></span>
                <span class="why__chip why__chip--2" aria-hidden="true"><i class="bi bi-palette"></i></span>
                <span class="why__chip why__chip--3" aria-hidden="true"><i class="bi bi-lightning-charge-fill"></i></span>
                <!-- To use your own photo, replace the <svg> below with:
                           <img src="{{ url('public/assets/images/hardik.jpg') }}" alt="Hardik Prajapati"> -->
                <div class="why__figure">
                  <svg viewBox="0 0 320 380" role="img" aria-label="Portrait placeholder">
                    <defs>
                      <linearGradient id="whyBody" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#6153e6" />
                        <stop offset="1" stop-color="#3c2fb4" />
                      </linearGradient>
                    </defs>
                    <path d="M24 380c0-86 56-136 136-136s136 50 136 136z" fill="url(#whyBody)" />
                    <rect x="138" y="196" width="44" height="60" rx="18" fill="#cfc9fa" />
                    <circle cx="160" cy="146" r="64" fill="#ddd8fc" />
                    <text x="160" y="330" text-anchor="middle" font-family="Inter Tight, Inter, sans-serif"
                      font-weight="600" font-size="34" fill="#fff" opacity=".9">&lt;/&gt;</text>
                  </svg>
                </div>
              </div>
              <div class="why__quotes" aria-live="polite">
                <p class="why__quote is-active">&ldquo;Modern tools mean faster launches, not lower quality. You get a
                  site built properly in weeks, not quarters.&rdquo;</p>
                <p class="why__quote">&ldquo;Clean code you own: fast pages, easy updates and no platform lock-in.&rdquo;
                </p>
                <p class="why__quote">&ldquo;You talk to the person building your site. No middlemen, no lost
                  messages.&rdquo;</p>
              </div>
              <div class="why__dots" aria-hidden="true"><i class="is-active"></i><i></i><i></i></div>
            </div>
          </aside>
        </div>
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
                      <span class="mock__hero"><span><strong>Grow with calm</strong><em></em><em></em><u></u></span><span
                          class="mock__art"><i class="bi bi-flower1"></i></span></span>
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
                      <span class="mock__hero"><span><strong>Goodness in a
                            jar</strong><em></em><em></em><u></u></span><span class="mock__art"><i
                            class="bi bi-sun"></i></span></span>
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
                      <span class="mock__nav"><b><i class="bi bi-triangle"></i>
                          Northpeak</b><em></em><em></em><em></em></span>
                      <span class="mock__hero"><span><strong>Plan your next
                            climb</strong><em></em><em></em><u></u></span><span class="mock__art"><i
                            class="bi bi-triangle"></i></span></span>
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
                      <span class="mock__hero"><span><strong>Grow with calm</strong><em></em><em></em><u></u></span><span
                          class="mock__art"><i class="bi bi-flower1"></i></span></span>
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
                      <span class="mock__hero"><span><strong>Goodness in a
                            jar</strong><em></em><em></em><u></u></span><span class="mock__art"><i
                            class="bi bi-sun"></i></span></span>
                      <span class="mock__row"><s></s><s></s><s></s></span>
                      <span class="mock__band"></span>
                      <span class="mock__row mock__row--two"><s></s><s></s></span>
                      <span class="mock__foot"></span>
                    </span></span>
                </span></div>
              <div class="show__screen"><span class="mock mock--northpeak" aria-hidden="true">
                  <span class="mock__bar"><i></i><i></i><i></i></span>
                  <span class="mock__screen"><span class="mock__page">
                      <span class="mock__nav"><b><i class="bi bi-triangle"></i>
                          Northpeak</b><em></em><em></em><em></em></span>
                      <span class="mock__hero"><span><strong>Plan your next
                            climb</strong><em></em><em></em><u></u></span><span class="mock__art"><i
                            class="bi bi-triangle"></i></span></span>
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

    <!-- ========== HOW IT WORKS (centered intro + animated 3-step timeline) ========== -->
    <section class="how section" id="how-it-works">
      <div class="container-fluid page-pad">
        <div class="how__head">
          <p class="wwd__tag" data-aos="fade-down"><i class="bi bi-signpost-split" aria-hidden="true"></i> How it works
          </p>
          <h2 class="how__title" data-aos="fade-up">No guesswork, no delays.<br> <em>Just results.</em></h2>
          <p class="how__lead" data-aos="fade-up" data-aos-delay="100">Design, development and launch are handled by one
            experienced developer. You bring the idea, we bring the working website.</p>
          <a href="#brief" class="how__cta magnetic" data-aos="fade-up" data-aos-delay="200">Get a quote <span
              class="how__cta-icon" aria-hidden="true"><i class="bi bi-arrow-right"></i></span></a>
        </div>

        <div class="how__card" data-aos="fade-up" data-aos-delay="100">
          <ol class="how__steps">
            <li class="how__step" tabindex="0" data-aos="fade-up" data-aos-delay="250">
              <span class="how__icon" aria-hidden="true"><i class="bi bi-search"></i></span>
              <h3>Discover &amp; Plan</h3>
              <p>We learn about your business, goals and audience, then agree on the pages, features and a clear plan. You
                finish week one with a fixed-price quote.</p>
            </li>
            <li class="how__step" tabindex="0" data-aos="fade-up" data-aos-delay="400">
              <span class="how__icon" aria-hidden="true"><i class="bi bi-window-sidebar"></i></span>
              <h3>Design &amp; Build · Weeks&nbsp;1–3</h3>
              <p>Your site is designed and built in stages, with working previews you can click through early. Feedback is
                folded in quickly so nothing drifts.</p>
            </li>
            <li class="how__step" tabindex="0" data-aos="fade-up" data-aos-delay="550">
              <span class="how__icon" aria-hidden="true"><i class="bi bi-rocket-takeoff"></i></span>
              <h3>Launch &amp; Own</h3>
              <p>We go live, hand over full ownership and explain everything. After launch you can run the site yourself
                or keep us on for updates and support.</p>
            </li>
          </ol>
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
              <fieldset class="my-4">
                <legend>Project type</legend>
                <div class="d-flex flex-wrap gap-2"><input type="radio" class="btn-check" name="type" id="t0"
                    value="Website design" checked><label class="chip" for="t0">Website design</label><input type="radio"
                    class="btn-check" name="type" id="t1" value="Web development"><label class="chip" for="t1">Web
                    development</label><input type="radio" class="btn-check" name="type" id="t2" value="E-commerce"><label
                    class="chip" for="t2">E-commerce</label><input type="radio" class="btn-check" name="type" id="t3"
                    value="Redesign"><label class="chip" for="t3">Redesign</label></div>
              </fieldset>
              <fieldset>
                <legend>Features</legend>
                <div class="d-flex flex-wrap gap-2"><input type="checkbox" class="btn-check" name="feature" id="f0"
                    value="Contact form"><label class="chip" for="f0">Contact form</label><input type="checkbox"
                    class="btn-check" name="feature" id="f1" value="Animations"><label class="chip"
                    for="f1">Animations</label><input type="checkbox" class="btn-check" name="feature" id="f2"
                    value="Online payments"><label class="chip" for="f2">Online payments</label><input type="checkbox"
                    class="btn-check" name="feature" id="f3" value="Blog"><label class="chip" for="f3">Blog</label><input
                    type="checkbox" class="btn-check" name="feature" id="f4" value="Admin panel"><label class="chip"
                    for="f4">Admin panel</label><input type="checkbox" class="btn-check" name="feature" id="f5"
                    value="SEO basics"><label class="chip" for="f5">SEO basics</label></div>
              </fieldset>
            </form>
          </div>
          <div class="col-lg-5" data-aos="fade-left">
            <div class="ticket" aria-live="polite">
              <small>Your project brief</small>
              <h3 id="briefType">Website design</h3>
              <ul id="briefList"></ul>
              <a href="contact.html#message" id="briefSend" class="btn btn-pill btn-light">Continue to contact <i
                  class="bi bi-arrow-right"></i></a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== PROCESS TEASER ========== -->
    <section class="container-fluid page-pad">
      <div class="text-center mb-4" data-aos="fade-up">
        <p class="eyebrow">How it works</p>
        <h2 class="section-title">Five steps, <em>no confusion</em></h2>
      </div>
      <ol class="flow">
        <li data-aos="fade-up" data-aos-delay="0"><a href="process.html"><span>01</span>Discover<i
              class="bi bi-arrow-up-right"></i></a></li>
        <li data-aos="fade-up" data-aos-delay="100"><a href="process.html"><span>02</span>Plan<i
              class="bi bi-arrow-up-right"></i></a></li>
        <li data-aos="fade-up" data-aos-delay="200"><a href="process.html"><span>03</span>Design<i
              class="bi bi-arrow-up-right"></i></a></li>
        <li data-aos="fade-up" data-aos-delay="300"><a href="process.html"><span>04</span>Develop<i
              class="bi bi-arrow-up-right"></i></a></li>
        <li data-aos="fade-up" data-aos-delay="400"><a href="process.html"><span>05</span>Launch<i
              class="bi bi-arrow-up-right"></i></a></li>
      </ol>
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
                    site work on mobile and load fast?</span><i class="bi bi-chevron-down"
                    aria-hidden="true"></i></button></h3>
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