@extends('frontend.elements.header')

@section('content')

  <!-- ========== HERO WITH FLOATING SCREENS ========== -->
  <section class="w-hero container-fluid page-pad">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <p class="eyebrow" data-aos="fade-up">Our work</p>
        <h1 class="w-title">
          <span data-aos="fade-up" data-aos-delay="100">Websites with</span>
          <span data-aos="fade-up" data-aos-delay="200"><em class="swap"><span
                class="swap__word">character</span></em></span>
        </h1>
        <p class="hero__text" data-aos="fade-up" data-aos-delay="300">
          Explore concept projects that show how we approach layout,
          colour and movement for different kinds of business.
        </p>
        <div data-aos="fade-up" data-aos-delay="400">
          <a href="#projects" class="btn btn-pill btn-brand"><i class="bi bi-grid"></i> View projects</a>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="floats" aria-hidden="true">
          <div class="float float--1" data-depth="18">
            <div data-aos="zoom-in" data-aos-delay="200"><span class="mock mock--bloom" aria-hidden="true">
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
          </div>
          <div class="float float--2" data-depth="34">
            <div data-aos="zoom-in" data-aos-delay="350"><span class="mock mock--sunmoss" aria-hidden="true">
                <span class="mock__bar"><i></i><i></i><i></i></span>
                <span class="mock__screen"><span class="mock__page">
                    <span class="mock__nav"><b><i class="bi bi-sun"></i> Sunmoss</b><em></em><em></em><em></em></span>
                    <span class="mock__hero"><span><strong>Goodness in a jar</strong><em></em><em></em><u></u></span><span
                        class="mock__art"><i class="bi bi-sun"></i></span></span>
                    <span class="mock__row"><s></s><s></s><s></s></span>
                    <span class="mock__band"></span>
                    <span class="mock__row mock__row--two"><s></s><s></s></span>
                    <span class="mock__foot"></span>
                  </span></span>
              </span></div>
          </div>
          <div class="float float--3" data-depth="26">
            <div data-aos="zoom-in" data-aos-delay="500"><span class="mock mock--tidewell" aria-hidden="true">
                <span class="mock__bar"><i></i><i></i><i></i></span>
                <span class="mock__screen"><span class="mock__page">
                    <span class="mock__nav"><b><i class="bi bi-water"></i> Tidewell</b><em></em><em></em><em></em></span>
                    <span class="mock__hero"><span><strong>Home care, made
                          easy</strong><em></em><em></em><u></u></span><span class="mock__art"><i
                          class="bi bi-water"></i></span></span>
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

  <!-- ========== OUTLINE MARQUEE ========== -->
  <div class="ticker" aria-hidden="true">
    <div class="ticker__track">
      <div><span>Bloom</span><i class="bi bi-flower1"></i><span>Kindred Circle</span><i
          class="bi bi-heart-half"></i><span>Sunmoss</span><i class="bi bi-sun"></i><span>Tidewell</span><i
          class="bi bi-water"></i><span>Northpeak</span><i class="bi bi-triangle"></i><span>Plumcart</span><i
          class="bi bi-bag-heart"></i></div>
      <div><span>Bloom</span><i class="bi bi-flower1"></i><span>Kindred Circle</span><i
          class="bi bi-heart-half"></i><span>Sunmoss</span><i class="bi bi-sun"></i><span>Tidewell</span><i
          class="bi bi-water"></i><span>Northpeak</span><i class="bi bi-triangle"></i><span>Plumcart</span><i
          class="bi bi-bag-heart"></i></div>
    </div>
  </div>

  <!-- ========== FILTERABLE PROJECTS ========== -->
  <section class="section container-fluid page-pad" id="projects">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-4 mb-5" data-aos="fade-up">
      <h2 class="section-title mb-0">Selected <em>concepts</em></h2>
      <div class="filters" role="group" aria-label="Filter projects"><button type="button" class="filter is-active"
          data-filter="all" aria-pressed="true">All work</button><button type="button" class="filter" data-filter="web"
          aria-pressed="false">Website design</button><button type="button" class="filter" data-filter="dev"
          aria-pressed="false">Development</button><button type="button" class="filter" data-filter="shop"
          aria-pressed="false">E-commerce</button></div>
    </div>
    <p class="visually-hidden" id="filterStatus" role="status"></p>
    <div class="row g-4 g-xl-5 work-grid" data-aos="fade-up">
      <div class="col-md-6 work-item" data-cat="web">
        <button type="button" class="project" data-bs-toggle="modal" data-bs-target="#projectModal" data-theme="bloom"
          data-title="Bloom" data-type="Website design"
          data-text="A gentle, easy-to-read website concept for a wellness studio."
          data-features="Soft colour system|Service pages|Booking enquiry form">
          <span class="mock mock--bloom" aria-hidden="true">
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
          </span>
          <span class="project__info">
            <span><span class="project__name">Bloom</span><span class="project__type">Website design ·
                Concept</span></span>
            <span class="project__arrow"><i class="bi bi-arrow-up-right"></i></span>
          </span>
        </button>
      </div>
      <div class="col-md-6 work-item" data-cat="web dev">
        <button type="button" class="project" data-bs-toggle="modal" data-bs-target="#projectModal" data-theme="kindred"
          data-title="Kindred Circle" data-type="Web development"
          data-text="A community care concept with clear paths to services and support."
          data-features="Accessible layout|Service finder|Contact routing">
          <span class="mock mock--kindred" aria-hidden="true">
            <span class="mock__bar"><i></i><i></i><i></i></span>
            <span class="mock__screen"><span class="mock__page">
                <span class="mock__nav"><b><i class="bi bi-heart-half"></i> Kindred
                    Circle</b><em></em><em></em><em></em></span>
                <span class="mock__hero"><span><strong>Care that connects</strong><em></em><em></em><u></u></span><span
                    class="mock__art"><i class="bi bi-heart-half"></i></span></span>
                <span class="mock__row"><s></s><s></s><s></s></span>
                <span class="mock__band"></span>
                <span class="mock__row mock__row--two"><s></s><s></s></span>
                <span class="mock__foot"></span>
              </span></span>
          </span>
          <span class="project__info">
            <span><span class="project__name">Kindred Circle</span><span class="project__type">Web development ·
                Concept</span></span>
            <span class="project__arrow"><i class="bi bi-arrow-up-right"></i></span>
          </span>
        </button>
      </div>
      <div class="col-md-6 work-item" data-cat="shop">
        <button type="button" class="project" data-bs-toggle="modal" data-bs-target="#projectModal" data-theme="sunmoss"
          data-title="Sunmoss" data-type="E-commerce" data-text="An online store concept for a small food brand."
          data-features="Product grid|Cart-friendly layout|Mobile checkout design">
          <span class="mock mock--sunmoss" aria-hidden="true">
            <span class="mock__bar"><i></i><i></i><i></i></span>
            <span class="mock__screen"><span class="mock__page">
                <span class="mock__nav"><b><i class="bi bi-sun"></i> Sunmoss</b><em></em><em></em><em></em></span>
                <span class="mock__hero"><span><strong>Goodness in a jar</strong><em></em><em></em><u></u></span><span
                    class="mock__art"><i class="bi bi-sun"></i></span></span>
                <span class="mock__row"><s></s><s></s><s></s></span>
                <span class="mock__band"></span>
                <span class="mock__row mock__row--two"><s></s><s></s></span>
                <span class="mock__foot"></span>
              </span></span>
          </span>
          <span class="project__info">
            <span><span class="project__name">Sunmoss</span><span class="project__type">E-commerce · Concept</span></span>
            <span class="project__arrow"><i class="bi bi-arrow-up-right"></i></span>
          </span>
        </button>
      </div>
      <div class="col-md-6 work-item" data-cat="web">
        <button type="button" class="project" data-bs-toggle="modal" data-bs-target="#projectModal" data-theme="tidewell"
          data-title="Tidewell" data-type="Website design"
          data-text="A home care concept that builds confidence with plain language."
          data-features="Simple navigation|Team section|Enquiry form">
          <span class="mock mock--tidewell" aria-hidden="true">
            <span class="mock__bar"><i></i><i></i><i></i></span>
            <span class="mock__screen"><span class="mock__page">
                <span class="mock__nav"><b><i class="bi bi-water"></i> Tidewell</b><em></em><em></em><em></em></span>
                <span class="mock__hero"><span><strong>Home care, made easy</strong><em></em><em></em><u></u></span><span
                    class="mock__art"><i class="bi bi-water"></i></span></span>
                <span class="mock__row"><s></s><s></s><s></s></span>
                <span class="mock__band"></span>
                <span class="mock__row mock__row--two"><s></s><s></s></span>
                <span class="mock__foot"></span>
              </span></span>
          </span>
          <span class="project__info">
            <span><span class="project__name">Tidewell</span><span class="project__type">Website design ·
                Concept</span></span>
            <span class="project__arrow"><i class="bi bi-arrow-up-right"></i></span>
          </span>
        </button>
      </div>
      <div class="col-md-6 work-item" data-cat="dev">
        <button type="button" class="project" data-bs-toggle="modal" data-bs-target="#projectModal" data-theme="northpeak"
          data-title="Northpeak" data-type="Web development"
          data-text="A booking dashboard concept for an adventure company."
          data-features="Trip listings|Date selection|Admin-ready structure">
          <span class="mock mock--northpeak" aria-hidden="true">
            <span class="mock__bar"><i></i><i></i><i></i></span>
            <span class="mock__screen"><span class="mock__page">
                <span class="mock__nav"><b><i class="bi bi-triangle"></i> Northpeak</b><em></em><em></em><em></em></span>
                <span class="mock__hero"><span><strong>Plan your next climb</strong><em></em><em></em><u></u></span><span
                    class="mock__art"><i class="bi bi-triangle"></i></span></span>
                <span class="mock__row"><s></s><s></s><s></s></span>
                <span class="mock__band"></span>
                <span class="mock__row mock__row--two"><s></s><s></s></span>
                <span class="mock__foot"></span>
              </span></span>
          </span>
          <span class="project__info">
            <span><span class="project__name">Northpeak</span><span class="project__type">Web development ·
                Concept</span></span>
            <span class="project__arrow"><i class="bi bi-arrow-up-right"></i></span>
          </span>
        </button>
      </div>
      <div class="col-md-6 work-item" data-cat="shop dev">
        <button type="button" class="project" data-bs-toggle="modal" data-bs-target="#projectModal" data-theme="plumcart"
          data-title="Plumcart" data-type="E-commerce"
          data-text="A fashion shop concept with bold visuals and quick filtering."
          data-features="Category filters|Product detail page|Wishlist layout">
          <span class="mock mock--plumcart" aria-hidden="true">
            <span class="mock__bar"><i></i><i></i><i></i></span>
            <span class="mock__screen"><span class="mock__page">
                <span class="mock__nav"><b><i class="bi bi-bag-heart"></i> Plumcart</b><em></em><em></em><em></em></span>
                <span class="mock__hero"><span><strong>Style, delivered</strong><em></em><em></em><u></u></span><span
                    class="mock__art"><i class="bi bi-bag-heart"></i></span></span>
                <span class="mock__row"><s></s><s></s><s></s></span>
                <span class="mock__band"></span>
                <span class="mock__row mock__row--two"><s></s><s></s></span>
                <span class="mock__foot"></span>
              </span></span>
          </span>
          <span class="project__info">
            <span><span class="project__name">Plumcart</span><span class="project__type">E-commerce ·
                Concept</span></span>
            <span class="project__arrow"><i class="bi bi-arrow-up-right"></i></span>
          </span>
        </button>
      </div>
    </div>
    <div class="cursor" aria-hidden="true">View</div>
  </section>

  <!-- ========== WORK EXPERIENCE (replace the sample details with your own) ========== -->
  <section class="section container-fluid page-pad pt-0" id="experience">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4" data-aos="fade-up">
      <div>
        <p class="eyebrow">Career path</p>
        <h2 class="section-title mb-0">Work <em>Experience</em></h2>
      </div>
      <button type="button" class="xp__play" aria-pressed="false"><i class="bi bi-pause-fill"></i>
        <span>Pause</span></button>
    </div>

    <div class="xp" data-aos="fade-up" data-aos-delay="100">
      <div class="row g-4">
        <div class="col-lg-5">
          <div class="xp__list" role="tablist" aria-label="Roles" aria-orientation="vertical">
            <button class="xp__tab active" id="xpTab0" type="button" role="tab" data-bs-toggle="pill"
              data-bs-target="#xpPane0" aria-controls="xpPane0" aria-selected="true">
              <span class="xp__num">01</span>
              <span class="xp__label"><strong>Senior Web Developer</strong><small>20XX – Present</small></span>
              <span class="xp__progress" aria-hidden="true"></span>
            </button>
            <button class="xp__tab" id="xpTab1" type="button" role="tab" data-bs-toggle="pill" data-bs-target="#xpPane1"
              aria-controls="xpPane1" aria-selected="false">
              <span class="xp__num">02</span>
              <span class="xp__label"><strong>Web Developer</strong><small>20XX – 20XX</small></span>
              <span class="xp__progress" aria-hidden="true"></span>
            </button>
            <button class="xp__tab" id="xpTab2" type="button" role="tab" data-bs-toggle="pill" data-bs-target="#xpPane2"
              aria-controls="xpPane2" aria-selected="false">
              <span class="xp__num">03</span>
              <span class="xp__label"><strong>Web Designer</strong><small>20XX – 20XX</small></span>
              <span class="xp__progress" aria-hidden="true"></span>
            </button>
            <button class="xp__tab" id="xpTab3" type="button" role="tab" data-bs-toggle="pill" data-bs-target="#xpPane3"
              aria-controls="xpPane3" aria-selected="false">
              <span class="xp__num">04</span>
              <span class="xp__label"><strong>Trainee / Intern</strong><small>20XX – 20XX</small></span>
              <span class="xp__progress" aria-hidden="true"></span>
            </button>
          </div>
        </div>
        <div class="col-lg-7">
          <div class="tab-content xp__stage">
            <article class="tab-pane fade xp__pane show active" id="xpPane0" role="tabpanel" aria-labelledby="xpTab0"
              tabindex="0">
              <span class="xp__ghost" aria-hidden="true">01</span>
              <div class="xp__top">
                <span class="xp__icon"><i class="bi bi-code-slash"></i></span>
                <span class="xp__date">20XX – Present</span>
              </div>
              <h3>Senior Web Developer</h3>
              <p class="xp__company"><i class="bi bi-building"></i> Company Name · City</p>
              <ul class="xp__points">
                <li><i class="bi bi-arrow-right-short"></i><span>Describe the main websites or products you build in this
                    role.</span></li>
                <li><i class="bi bi-arrow-right-short"></i><span>Add one result you are proud of, with a real figure if
                    you have one.</span></li>
                <li><i class="bi bi-arrow-right-short"></i><span>Mention how you guide teammates or manage clients.</span>
                </li>
              </ul>
              <ul class="xp__skills" aria-label="Skills used">
                <li>PHP</li>
                <li>Laravel</li>
                <li>Bootstrap 5</li>
                <li>JavaScript</li>
              </ul>
            </article>
            <article class="tab-pane fade xp__pane" id="xpPane1" role="tabpanel" aria-labelledby="xpTab1" tabindex="0">
              <span class="xp__ghost" aria-hidden="true">02</span>
              <div class="xp__top">
                <span class="xp__icon"><i class="bi bi-window-stack"></i></span>
                <span class="xp__date">20XX – 20XX</span>
              </div>
              <h3>Web Developer</h3>
              <p class="xp__company"><i class="bi bi-building"></i> Company Name · City</p>
              <ul class="xp__points">
                <li><i class="bi bi-arrow-right-short"></i><span>Describe the projects you developed and your part in
                    them.</span></li>
                <li><i class="bi bi-arrow-right-short"></i><span>Add a problem you solved and how you solved it.</span>
                </li>
                <li><i class="bi bi-arrow-right-short"></i><span>Mention the tools or integrations you worked with.</span>
                </li>
              </ul>
              <ul class="xp__skills" aria-label="Skills used">
                <li>PHP</li>
                <li>MySQL</li>
                <li>jQuery</li>
                <li>REST APIs</li>
              </ul>
            </article>
            <article class="tab-pane fade xp__pane" id="xpPane2" role="tabpanel" aria-labelledby="xpTab2" tabindex="0">
              <span class="xp__ghost" aria-hidden="true">03</span>
              <div class="xp__top">
                <span class="xp__icon"><i class="bi bi-palette"></i></span>
                <span class="xp__date">20XX – 20XX</span>
              </div>
              <h3>Web Designer</h3>
              <p class="xp__company"><i class="bi bi-building"></i> Company Name · City</p>
              <ul class="xp__points">
                <li><i class="bi bi-arrow-right-short"></i><span>Describe the layouts and interfaces you designed.</span>
                </li>
                <li><i class="bi bi-arrow-right-short"></i><span>Add the kinds of clients or industries you worked
                    with.</span></li>
                <li><i class="bi bi-arrow-right-short"></i><span>Mention how you handed designs over to
                    development.</span></li>
              </ul>
              <ul class="xp__skills" aria-label="Skills used">
                <li>HTML</li>
                <li>CSS</li>
                <li>UI design</li>
                <li>Responsive</li>
              </ul>
            </article>
            <article class="tab-pane fade xp__pane" id="xpPane3" role="tabpanel" aria-labelledby="xpTab3" tabindex="0">
              <span class="xp__ghost" aria-hidden="true">04</span>
              <div class="xp__top">
                <span class="xp__icon"><i class="bi bi-mortarboard"></i></span>
                <span class="xp__date">20XX – 20XX</span>
              </div>
              <h3>Trainee / Intern</h3>
              <p class="xp__company"><i class="bi bi-building"></i> Company Name · City</p>
              <ul class="xp__points">
                <li><i class="bi bi-arrow-right-short"></i><span>Describe what you learned and practised.</span></li>
                <li><i class="bi bi-arrow-right-short"></i><span>Add a first project you contributed to.</span></li>
                <li><i class="bi bi-arrow-right-short"></i><span>Mention any course or certificate from this
                    period.</span></li>
              </ul>
              <ul class="xp__skills" aria-label="Skills used">
                <li>HTML</li>
                <li>CSS</li>
                <li>Basics of PHP</li>
              </ul>
            </article>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ========== BEFORE / AFTER SLIDER ========== -->
  <section class="container-fluid page-pad">
    <div class="compare-wrap">
      <div class="text-center mb-4" data-aos="fade-up">
        <p class="eyebrow">Redesign demo</p>
        <h2 class="section-title text-white">Drag to see the <em>difference</em></h2>
      </div>
      <div class="compare" style="--pos:50%" data-aos="zoom-in">
        <div class="compare__layer"><span class="mock mock--bloom" aria-hidden="true">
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
        <div class="compare__layer compare__before"><span class="mock mock--plain" aria-hidden="true">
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
        <span class="compare__tag compare__tag--l">Before</span>
        <span class="compare__tag compare__tag--r">After</span>
        <span class="compare__handle" aria-hidden="true"><i class="bi bi-arrow-left-right"></i></span>
        <input type="range" min="0" max="100" value="50" aria-label="Compare before and after design">
      </div>
    </div>
  </section>

  <!-- ========== PROJECT DETAILS MODAL ========== -->
  <div class="modal fade" id="projectModal" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <div>
            <p class="eyebrow mb-1" id="modalType"></p>
            <h2 class="modal-title" id="modalTitle"></h2>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div id="modalMock"></div>
          <p class="mt-4" id="modalText"></p>
          <ul class="features" id="modalFeatures"></ul>
          <a href="{{ route('contact') }}#message" class="btn btn-pill btn-brand"><i class="bi bi-chat-dots"></i> I want
            something like this</a>
        </div>
      </div>
    </div>
  </div>

@endsection

@push('scripts')
  <script src="{{ url('public/assets/js/work.js') }}"></script>
  <script src="{{ url('public/assets/js/experience.js') }}"></script>
@endpush