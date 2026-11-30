
@extends('frontend.elements.header')

@section('content')

  <main>
    <!-- ========== HERO + ANIMATED ROADMAP ========== -->
    <section class="p-hero container-fluid page-pad text-center">
      <p class="eyebrow" data-aos="fade-up">Process</p>
      <h1 class="p-title" data-aos="fade-up" data-aos-delay="100">From first idea to <em>live website</em></h1>
      <p class="p-lead" data-aos="fade-up" data-aos-delay="200">Five clear steps, so you always know where your project stands.</p>

      <div class="roadmap" data-aos="fade-up" data-aos-delay="300">
        <svg viewBox="0 0 1200 240" role="group" aria-label="Project roadmap">
          <path class="road road--base" d="M80 150 C180 150 240 62 340 62 S500 150 600 150 S760 62 860 62 S1020 150 1120 150"/>
          <path class="road road--draw" d="M80 150 C180 150 240 62 340 62 S500 150 600 150 S760 62 860 62 S1020 150 1120 150" pathLength="1"/>
          <circle class="traveller" r="9"><animateMotion dur="7s" repeatCount="indefinite" path="M80 150 C180 150 240 62 340 62 S500 150 600 150 S760 62 860 62 S1020 150 1120 150"/></circle>
          <a href="#journey" class="node" data-step="0" style="--d:0.5s" aria-label="Go to step 1: Discover">
            <circle cx="80" cy="150" r="30"/>
            <text x="80" y="157">1</text>
            <text x="80" y="218" class="node__name">Discover</text>
          </a>
          <a href="#journey" class="node" data-step="1" style="--d:0.9s" aria-label="Go to step 2: Plan">
            <circle cx="340" cy="62" r="30"/>
            <text x="340" y="69">2</text>
            <text x="340" y="130" class="node__name">Plan</text>
          </a>
          <a href="#journey" class="node" data-step="2" style="--d:1.3s" aria-label="Go to step 3: Design">
            <circle cx="600" cy="150" r="30"/>
            <text x="600" y="157">3</text>
            <text x="600" y="218" class="node__name">Design</text>
          </a>
          <a href="#journey" class="node" data-step="3" style="--d:1.7000000000000002s" aria-label="Go to step 4: Develop">
            <circle cx="860" cy="62" r="30"/>
            <text x="860" y="69">4</text>
            <text x="860" y="130" class="node__name">Develop</text>
          </a>
          <a href="#journey" class="node" data-step="4" style="--d:2.1s" aria-label="Go to step 5: Launch">
            <circle cx="1120" cy="150" r="30"/>
            <text x="1120" y="157">5</text>
            <text x="1120" y="218" class="node__name">Launch</text>
          </a>
        </svg>
      </div>

      <a href="#journey" class="scroll-cue" aria-label="Scroll to the steps"><i class="bi bi-arrow-down"></i></a>
    </section>

    <!-- ========== HORIZONTAL SCROLL JOURNEY ========== -->
    <section class="journey" id="journey">
      <div class="journey__pin">
        <div class="journey__head page-pad">
          <h2 class="section-title text-white">The <em>journey</em></h2>
          <div class="journey__nav"><button type="button" data-step="0">Discover</button><button type="button" data-step="1">Plan</button><button type="button" data-step="2">Design</button><button type="button" data-step="3">Develop</button><button type="button" data-step="4">Launch</button></div>
          <div class="journey__bar"><span></span></div>
        </div>
        <div class="journey__view">
          <div class="journey__track page-pad">
          <article class="slide">
            <span class="slide__big" aria-hidden="true">01</span>
            <span class="slide__icon"><i class="bi bi-search"></i></span>
            <h3>Discover</h3>
            <p>We understand your business, visitors and goals.</p>
            <ul><li><i class="bi bi-check2"></i>Kick-off conversation</li><li><i class="bi bi-check2"></i>Audience and competitor review</li><li><i class="bi bi-check2"></i>Page list and priorities</li></ul>
            <div class="slide__out"><small>You receive</small><strong>Project brief</strong></div>
          </article>
          <article class="slide">
            <span class="slide__big" aria-hidden="true">02</span>
            <span class="slide__icon"><i class="bi bi-diagram-3"></i></span>
            <h3>Plan</h3>
            <p>We organise content and map how visitors move through the site.</p>
            <ul><li><i class="bi bi-check2"></i>Sitemap</li><li><i class="bi bi-check2"></i>Content outline</li><li><i class="bi bi-check2"></i>Wireframes</li></ul>
            <div class="slide__out"><small>You receive</small><strong>Sitemap and wireframes</strong></div>
          </article>
          <article class="slide">
            <span class="slide__big" aria-hidden="true">03</span>
            <span class="slide__icon"><i class="bi bi-palette"></i></span>
            <h3>Design</h3>
            <p>We turn the plan into a visual style that matches your brand.</p>
            <ul><li><i class="bi bi-check2"></i>Colours and typography</li><li><i class="bi bi-check2"></i>Page designs</li><li><i class="bi bi-check2"></i>Feedback rounds</li></ul>
            <div class="slide__out"><small>You receive</small><strong>Approved design</strong></div>
          </article>
          <article class="slide">
            <span class="slide__big" aria-hidden="true">04</span>
            <span class="slide__icon"><i class="bi bi-code-slash"></i></span>
            <h3>Develop</h3>
            <p>We build the approved design into a fast, responsive website.</p>
            <ul><li><i class="bi bi-check2"></i>Responsive front-end</li><li><i class="bi bi-check2"></i>Animations and forms</li><li><i class="bi bi-check2"></i>Content setup</li></ul>
            <div class="slide__out"><small>You receive</small><strong>Working preview link</strong></div>
          </article>
          <article class="slide">
            <span class="slide__big" aria-hidden="true">05</span>
            <span class="slide__icon"><i class="bi bi-rocket-takeoff"></i></span>
            <h3>Launch</h3>
            <p>We test everything, publish the site and hand it over.</p>
            <ul><li><i class="bi bi-check2"></i>Browser and mobile testing</li><li><i class="bi bi-check2"></i>Speed and SEO basics</li><li><i class="bi bi-check2"></i>Go live</li></ul>
            <div class="slide__out"><small>You receive</small><strong>Live website and handover</strong></div>
          </article>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== WHO DOES WHAT ========== -->
    <section class="section container-fluid page-pad">
      <div class="text-center mb-4" data-aos="fade-up">
        <p class="eyebrow">Teamwork</p>
        <h2 class="section-title">Who does <em>what</em></h2>
      </div>
      <div class="duo mx-auto" data-aos="fade-up" data-aos-delay="100">
        <ul class="nav nav-pills justify-content-center gap-2 mb-4" role="tablist">
          <li class="nav-item" role="presentation"><button class="nav-link active" id="tab0" data-bs-toggle="pill" data-bs-target="#pane0" type="button" role="tab" aria-controls="pane0" aria-selected="true">Discover</button></li>
          <li class="nav-item" role="presentation"><button class="nav-link" id="tab1" data-bs-toggle="pill" data-bs-target="#pane1" type="button" role="tab" aria-controls="pane1" aria-selected="false">Plan</button></li>
          <li class="nav-item" role="presentation"><button class="nav-link" id="tab2" data-bs-toggle="pill" data-bs-target="#pane2" type="button" role="tab" aria-controls="pane2" aria-selected="false">Design</button></li>
          <li class="nav-item" role="presentation"><button class="nav-link" id="tab3" data-bs-toggle="pill" data-bs-target="#pane3" type="button" role="tab" aria-controls="pane3" aria-selected="false">Develop</button></li>
          <li class="nav-item" role="presentation"><button class="nav-link" id="tab4" data-bs-toggle="pill" data-bs-target="#pane4" type="button" role="tab" aria-controls="pane4" aria-selected="false">Launch</button></li>
        </ul>
        <div class="tab-content">
          <div class="tab-pane fade show active" id="pane0" role="tabpanel" aria-labelledby="tab0" tabindex="0">
            <div class="row g-4">
              <div class="col-md-6"><div class="role role--you"><h3><i class="bi bi-person"></i> Your part</h3><ul><li><i class="bi bi-arrow-right-circle"></i>Share your goals</li><li><i class="bi bi-arrow-right-circle"></i>Send examples you like</li></ul></div></div>
              <div class="col-md-6"><div class="role role--we"><h3><i class="bi bi-tools"></i> Our part</h3><ul><li><i class="bi bi-arrow-right-circle"></i>Ask the right questions</li><li><i class="bi bi-arrow-right-circle"></i>Write the brief</li></ul></div></div>
            </div>
          </div>
          <div class="tab-pane fade" id="pane1" role="tabpanel" aria-labelledby="tab1" tabindex="0">
            <div class="row g-4">
              <div class="col-md-6"><div class="role role--you"><h3><i class="bi bi-person"></i> Your part</h3><ul><li><i class="bi bi-arrow-right-circle"></i>Gather text and images</li><li><i class="bi bi-arrow-right-circle"></i>Approve the page structure</li></ul></div></div>
              <div class="col-md-6"><div class="role role--we"><h3><i class="bi bi-tools"></i> Our part</h3><ul><li><i class="bi bi-arrow-right-circle"></i>Draw the wireframes</li><li><i class="bi bi-arrow-right-circle"></i>Suggest content order</li></ul></div></div>
            </div>
          </div>
          <div class="tab-pane fade" id="pane2" role="tabpanel" aria-labelledby="tab2" tabindex="0">
            <div class="row g-4">
              <div class="col-md-6"><div class="role role--you"><h3><i class="bi bi-person"></i> Your part</h3><ul><li><i class="bi bi-arrow-right-circle"></i>Give clear feedback</li><li><i class="bi bi-arrow-right-circle"></i>Approve the final look</li></ul></div></div>
              <div class="col-md-6"><div class="role role--we"><h3><i class="bi bi-tools"></i> Our part</h3><ul><li><i class="bi bi-arrow-right-circle"></i>Design key screens</li><li><i class="bi bi-arrow-right-circle"></i>Refine from your notes</li></ul></div></div>
            </div>
          </div>
          <div class="tab-pane fade" id="pane3" role="tabpanel" aria-labelledby="tab3" tabindex="0">
            <div class="row g-4">
              <div class="col-md-6"><div class="role role--you"><h3><i class="bi bi-person"></i> Your part</h3><ul><li><i class="bi bi-arrow-right-circle"></i>Review the preview</li><li><i class="bi bi-arrow-right-circle"></i>Report anything unclear</li></ul></div></div>
              <div class="col-md-6"><div class="role role--we"><h3><i class="bi bi-tools"></i> Our part</h3><ul><li><i class="bi bi-arrow-right-circle"></i>Write the code</li><li><i class="bi bi-arrow-right-circle"></i>Connect forms and features</li></ul></div></div>
            </div>
          </div>
          <div class="tab-pane fade" id="pane4" role="tabpanel" aria-labelledby="tab4" tabindex="0">
            <div class="row g-4">
              <div class="col-md-6"><div class="role role--you"><h3><i class="bi bi-person"></i> Your part</h3><ul><li><i class="bi bi-arrow-right-circle"></i>Give the final approval</li><li><i class="bi bi-arrow-right-circle"></i>Share hosting access</li></ul></div></div>
              <div class="col-md-6"><div class="role role--we"><h3><i class="bi bi-tools"></i> Our part</h3><ul><li><i class="bi bi-arrow-right-circle"></i>Publish the site</li><li><i class="bi bi-arrow-right-circle"></i>Show you how to update it</li></ul></div></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== STACKING CARDS ========== -->
    <section class="container-fluid page-pad">
      <div class="row g-4 g-lg-5">
        <div class="col-lg-5">
          <div class="stack__intro" data-aos="fade-right">
            <p class="eyebrow">Our promise</p>
            <h2 class="section-title">How we keep it <em>stress free</em></h2>
            <p class="text-secondary">Simple habits that keep every project on track.</p>
          </div>
        </div>
        <div class="col-lg-7 stack">
          <article class="stack__card" style="--n:0">
            <i class="bi bi-chat-dots"></i>
            <div><h3>Clear updates</h3><p>You know what is done, what is next and what we need from you.</p></div>
          </article>
          <article class="stack__card" style="--n:1">
            <i class="bi bi-check2-circle"></i>
            <div><h3>Approval at every step</h3><p>We move to the next phase only after you are happy with the current one.</p></div>
          </article>
          <article class="stack__card" style="--n:2">
            <i class="bi bi-phone"></i>
            <div><h3>Mobile from day one</h3><p>Every layout is planned for small screens, not squeezed in at the end.</p></div>
          </article>
          <article class="stack__card" style="--n:3">
            <i class="bi bi-life-preserver"></i>
            <div><h3>Help after launch</h3><p>Questions do not stop on launch day, and neither do we.</p></div>
          </article>
        </div>
      </div>
    </section>

    <!-- ========== CTA ========== -->
    <section class="section container-fluid page-pad pb-0">
      <div class="cta" data-aos="zoom-in">
        <h2>Ready for <em>step one?</em></h2>
        <a href="contact.html#message" class="btn btn-pill btn-light"><i class="bi bi-send"></i> Start your project</a>
      </div>
    </section>
  </main>

@endsection
