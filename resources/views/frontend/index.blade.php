@extends('frontend.elements.header')

@section('content')

      <!-- ========== HERO SLIDER (3 slides: content on the left, video on the right, own background colour per slide) ==========
       HOW TO MANAGE: every slide is one item of $heroSlides. Add, remove or edit items (keep 3 or any number you like).
       LATER (dynamic): replace this array with a database query, for example
           $heroSlides = \App\Models\HeroSlide::where('active', 1)->orderBy('sort')->get()->map->toArray()->all();
       and keep the markup below unchanged. Video + poster files live in public/assets/videos/.
       theme: light | dark | sand (colours are in home.css, search "hv__slide[data-theme"). JS: public/assets/js/hero.js -->
  @php
    $heroSlides = [
      [
        'theme'   => 'light',
        'eyebrow' => 'Business websites',
        'title'   => 'Websites that <mark>look clear</mark> and win customer trust',
        'text'    => 'Design and development for businesses that want to look modern and easy to trust. One experienced developer, a fixed-price quote and a working website in weeks.',
        'buttons' => [
          ['label' => 'Plan your website', 'url' => 'contact', 'style' => 'solid'],
          ['label' => 'Explore our work',  'url' => 'work',    'style' => 'link'],
        ],
        'video'   => 'slide-1.mp4',
        'poster'  => 'slide-1-poster.jpg',
        'alt'     => 'Project cards drifting past a Core Web Vitals report with all checks passed',
      ],
      [
        'theme'   => 'dark',
        'eyebrow' => 'Web apps and CRM',
        'title'   => 'Custom web apps, CRMs and dashboards built around your team',
        'text'    => 'Laravel-based tools that replace spreadsheets and manual follow-ups, with secure logins, clear reports and workflows that fit the way you already work.',
        'note'    => 'Laravel &middot; MySQL &middot; REST APIs',
        'buttons' => [
          ['label' => 'View our services', 'url' => 'services', 'style' => 'solid'],
        ],
        'video'   => 'slide-2.mp4',
        'poster'  => 'slide-2-poster.jpg',
        'alt'     => 'Dashboard tiles with charts, tasks and code floating on a dark background',
      ],
      [
        'theme'   => 'sand',
        'eyebrow' => 'Online stores and SEO',
        'title'   => 'Online stores and <mark>search&#8209;friendly</mark> sites that keep growing',
        'text'    => 'WooCommerce and Shopify stores with secure payments, fast mobile pages and clean SEO foundations, ready for launch day and the months after.',
        'buttons' => [
          ['label' => 'Start your store', 'url' => 'contact', 'style' => 'solid'],
        ],
        'badge'   => ['icon' => 'bi-shield-check', 'title' => 'Fixed-price quotes', 'sub' => 'Clear scope, launch in weeks'],
        'video'   => 'slide-3.mp4',
        'poster'  => 'slide-3-poster.jpg',
        'alt'     => 'An online store where a product is added to the cart and the order is confirmed',
      ],
    ];
  @endphp

  <section class="hv" id="home" data-theme="{{ $heroSlides[0]['theme'] }}" data-interval="7000" aria-roledescription="carousel" aria-label="Introduction">
    <div class="hv__stage">
      @foreach ($heroSlides as $i => $s)
        @php $tag = $i === 0 ? 'h1' : 'h2'; @endphp
        <article class="hv__slide{{ $i === 0 ? ' is-active' : '' }}" data-theme="{{ $s['theme'] }}" role="group" aria-roledescription="slide" aria-label="{{ $i + 1 }} of {{ count($heroSlides) }}"@if ($i > 0) aria-hidden="true"@endif>
          <div class="container-fluid page-pad hv__inner">
            <div class="row align-items-center g-4 g-lg-5">
              <div class="col-lg-6 hv__copy">
                @if (!empty($s['eyebrow']))<p class="hv__eyebrow">{{ $s['eyebrow'] }}</p>@endif
                <{{ $tag }} class="hv__title">{!! $s['title'] !!}</{{ $tag }}>
                <p class="hv__text">{{ $s['text'] }}</p>
                @if (!empty($s['note']))<p class="hv__note">{!! $s['note'] !!}</p>@endif
                <div class="hv__actions">
                  @foreach ($s['buttons'] as $btn)
                    @if (($btn['style'] ?? 'solid') === 'link')
                      <a href="{{ url($btn['url']) }}" class="hv__link">{{ $btn['label'] }} <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                    @else
                      <a href="{{ url($btn['url']) }}" class="btn hv__btn">{{ $btn['label'] }} <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                    @endif
                  @endforeach
                </div>
                @if (!empty($s['badge']))
                  <div class="hv__badge">
                    <span class="hv__badge-ico"><i class="bi {{ $s['badge']['icon'] }}" aria-hidden="true"></i></span>
                    <span><b>{{ $s['badge']['title'] }}</b><small>{{ $s['badge']['sub'] }}</small></span>
                  </div>
                @endif
              </div>

              <div class="col-lg-6 hv__media">
                <div class="hv__video">
                  <video muted loop playsinline preload="{{ $i === 0 ? 'auto' : 'none' }}" poster="{{ url('public/assets/videos/' . $s['poster']) }}" aria-label="{{ $s['alt'] }}">
                    <source src="{{ url('public/assets/videos/' . $s['video']) }}" type="video/mp4">
                  </video>
                </div>
              </div>
            </div>
          </div>
        </article>
      @endforeach

    </div>

    <!-- bullets: outside the hero, bottom centre (auto-slide only, no arrows) -->
    <div class="hv__controls">
      <div class="hv__bars" role="tablist" aria-label="Choose slide">
        @foreach ($heroSlides as $i => $s)
          <button type="button" class="hv__bar{{ $i === 0 ? ' is-current' : '' }}" aria-label="Go to slide {{ $i + 1 }}"@if ($i === 0) aria-current="true"@endif><span></span></button>
        @endforeach
      </div>
    </div>
  </section>

    <!-- ========== TRUST STRIP: intro line + endlessly sliding logos (CSS only, pauses on hover) ==========
         Add or remove logos in the $stripLogos list. Speed: --hvm-speed in home.css. -->
  @php
    $stripLogos = [
      ['laravel', 'Laravel'], ['wordpress', 'WordPress'], ['shopify', 'Shopify'], ['woocommerce', 'WooCommerce'],
      ['react', 'React'], ['nodedotjs', 'Node.js'], ['php', 'PHP'], ['mysql', 'MySQL'],
      ['javascript', 'JavaScript'], ['bootstrap', 'Bootstrap'], ['tailwindcss', 'Tailwind CSS'], ['figma', 'Figma'],
      ['stripe', 'Stripe'], ['razorpay', 'Razorpay'], ['googleanalytics', 'Google Analytics'], ['github', 'GitHub'],
    ];
  @endphp
  <section class="hvm" aria-label="Technologies we build with">
    <p class="hvm__text">
      <strong>Hardik Prajapati is a full-stack web developer focused on business growth.</strong>
      Websites, stores and custom apps are planned, designed and built by one person. These are some of the tools we build with.
    </p>
    <div class="hvm__viewport">
      <div class="hvm__track">
        @foreach ([false, true] as $copy)
          <ul class="hvm__group"@if ($copy) aria-hidden="true"@endif>
            @foreach ($stripLogos as $logo)
              <li class="hvm__item"><img src="{{ url('public/assets/img/tech/' . $logo[0] . '.svg') }}" alt="" width="30" height="30" loading="lazy" decoding="async"><span>{{ $logo[1] }}</span></li>
            @endforeach
          </ul>
        @endforeach
      </div>
    </div>
  </section>


  <!-- ========== ABOUT US (skills | portrait | intro + social links) ==========
         Photo: save your picture as public/assets/img/hardik-prajapati.jpg (portrait, about 800 x 1000 px).
         Until it exists, a monogram card is shown instead.
         Social links: replace the "#" addresses with your own profile URLs. -->
  <section class="ab section" id="about-us" aria-labelledby="ab-title">
    <div class="container-fluid page-pad">
      <div class="ab__head">
        <p class="eyebrow" data-aos="fade-up">About Us</p>
        <h2 class="ab__title" id="ab-title" data-aos="fade-up" data-aos-delay="80">One developer, <em>the whole build</em>
        </h2>
      </div>

      <div class="ab__grid">
        <!-- left: quote -->
        <div class="ab__quote" data-aos="fade-up">
          <blockquote class="ab__big">
            <p>&ldquo;Websites should solve problems, <em>not create new ones</em>.&rdquo;</p>
          </blockquote>
          <p class="ab__sub">With a background spanning design, development and SEO, I bring a complete perspective to
            every project, from the first sketch to a site that is live, fast and easy to manage.</p>
        </div>

        <!-- centre: portrait -->
        <figure class="ab__photo" data-aos="fade-up" data-aos-delay="100">
          <span class="ab__frame">
            <span class="ab__mono" aria-hidden="true">
              <svg viewBox="0 0 34 32" focusable="false">
                <path d="M2 3h7v26H2zM21 3h11L19 29H9z" fill="currentColor" />
              </svg>
              <b>HP</b>
            </span>
            <img src="{{ url('public/assets/img/hardik-prajapati.jpg') }}" alt="Hardik Prajapati, freelance web developer"
              width="800" height="1000" loading="lazy" onerror="this.remove()">
          </span>
          <figcaption class="ab__status"><i aria-hidden="true"></i> Available for new projects</figcaption>
        </figure>

        <!-- right: intro + social -->
        <div class="ab__intro" data-aos="fade-up" data-aos-delay="200">
          <p class="ab__text">I design and build websites, web apps and custom CRM systems on my own, so what is
            planned is exactly what gets built. The goal stays simple: clear, fast products that work well and are easy
            to manage long after launch.</p>

          <h3 class="ab__name">Hardik Prajapati</h3>
          <p class="ab__role">Freelance Web Developer</p>

          <ul class="ab__social" aria-label="Social links">
            <li data-aos="fade-left" data-aos-delay="250"><a href="#" aria-label="LinkedIn"><span class="ab__net"><i
                    class="bi bi-linkedin" aria-hidden="true"></i><b>LinkedIn</b></span><span class="ab__go"
                  aria-hidden="true"><i class="bi bi-arrow-up-right"></i><i class="bi bi-arrow-up-right"></i></span></a>
            </li>
            <li data-aos="fade-left" data-aos-delay="340"><a href="#" aria-label="GitHub"><span class="ab__net"><i
                    class="bi bi-github" aria-hidden="true"></i><b>GitHub</b></span><span class="ab__go"
                  aria-hidden="true"><i class="bi bi-arrow-up-right"></i><i class="bi bi-arrow-up-right"></i></span></a>
            </li>
            <li data-aos="fade-left" data-aos-delay="430"><a href="#" aria-label="Instagram"><span class="ab__net"><i
                    class="bi bi-instagram" aria-hidden="true"></i><b>Instagram</b></span><span class="ab__go"
                  aria-hidden="true"><i class="bi bi-arrow-up-right"></i><i class="bi bi-arrow-up-right"></i></span></a>
            </li>
            <li data-aos="fade-left" data-aos-delay="520"><a href="https://wa.me/+919173307640" target="_blank"
                rel="noopener" aria-label="WhatsApp"><span class="ab__net"><i class="bi bi-whatsapp"
                    aria-hidden="true"></i><b>WhatsApp</b></span><span class="ab__go" aria-hidden="true"><i
                    class="bi bi-arrow-up-right"></i><i class="bi bi-arrow-up-right"></i></span></a></li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- ========== TECHNOLOGIES (dark band, category tabs + tool chips) ========== -->
  <section class="tech section" id="technologies" aria-labelledby="tech-title">
    <div class="container page-pad">
      <p class="tech__tag" data-aos="fade-down"><i class="bi bi-stars" aria-hidden="true"></i> Technologies</p>
      <div class="tech__head">
        <h2 class="tech__title" id="tech-title" data-aos="fade-up">Technologies that power <em>your website</em></h2>
        <p class="tech__lead" data-aos="fade-up" data-aos-delay="100">I build on proven frameworks and modern tools to
          deliver
          fast, secure and easy-to-maintain websites, with one developer owning the whole stack from design to deployment.
        </p>
      </div>

      <div class="tech__body" data-aos="fade-up" data-aos-delay="120">
        <div class="tech__tabs" role="tablist" aria-label="Technology categories" aria-orientation="vertical">
          <button type="button" class="tech__tab is-active" role="tab" id="tech-tab-frontend"
            aria-controls="tech-panel-frontend" aria-selected="true"><b>01</b><span>Frontend</span></button>
          <button type="button" class="tech__tab" role="tab" id="tech-tab-backend" aria-controls="tech-panel-backend"
            aria-selected="false" tabindex="-1"><b>02</b><span>Back-End</span></button>
          <button type="button" class="tech__tab" role="tab" id="tech-tab-cms" aria-controls="tech-panel-cms"
            aria-selected="false" tabindex="-1"><b>03</b><span>CMS &amp; E-commerce</span></button>
          <button type="button" class="tech__tab" role="tab" id="tech-tab-devops" aria-controls="tech-panel-devops"
            aria-selected="false" tabindex="-1"><b>04</b><span>Tools &amp; DevOps</span></button>
          <button type="button" class="tech__tab" role="tab" id="tech-tab-seo" aria-controls="tech-panel-seo"
            aria-selected="false" tabindex="-1"><b>05</b><span>SEO &amp; Marketing</span></button>
        </div>
        <div class="tech__card">
          <div class="tech__panel is-active" role="tabpanel" id="tech-panel-frontend" aria-labelledby="tech-tab-frontend">
            <h3>Frontend Development</h3>
            <p>Fast, responsive interfaces that look sharp on every screen and are easy for you to update.</p>
            <ul class="tech__chips">
              <li style="--i:0"><img src="{{ url('public/assets/img/tech/html5.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>HTML5</span></li>
              <li style="--i:1"><img src="{{ url('public/assets/img/tech/css3.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>CSS3</span></li>
              <li style="--i:2"><img src="{{ url('public/assets/img/tech/javascript.svg') }}" alt="" width="26"
                  height="26" loading="lazy"><span>JavaScript</span></li>
              <li style="--i:3"><img src="{{ url('public/assets/img/tech/bootstrap.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>Bootstrap</span></li>
              <li style="--i:4"><img src="{{ url('public/assets/img/tech/tailwindcss.svg') }}" alt="" width="26"
                  height="26" loading="lazy"><span>Tailwind CSS</span></li>
              <li style="--i:5"><img src="{{ url('public/assets/img/tech/react.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>React</span></li>
              <li style="--i:6"><img src="{{ url('public/assets/img/tech/jquery.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>jQuery</span></li>
              <li style="--i:7"><img src="{{ url('public/assets/img/tech/sass.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>Sass</span></li>
            </ul>
            <a href="{{ url('services') }}" class="tech__btn magnetic">Know more <span class="tech__btn-icon"
                aria-hidden="true"><i class="bi bi-arrow-right"></i></span></a>
          </div>
          <div class="tech__panel" role="tabpanel" id="tech-panel-backend" aria-labelledby="tech-tab-backend"
            aria-hidden="true">
            <h3>Back-End Development</h3>
            <p>Secure, well-structured server code, APIs and databases that stay reliable as your traffic grows.</p>
            <ul class="tech__chips">
              <li style="--i:0"><img src="{{ url('public/assets/img/tech/php.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>PHP</span></li>
              <li style="--i:1"><img src="{{ url('public/assets/img/tech/laravel.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>Laravel</span></li>
              <li style="--i:2"><img src="{{ url('public/assets/img/tech/nodedotjs.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>Node.js</span></li>
              <li style="--i:3"><img src="{{ url('public/assets/img/tech/composer.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>Composer</span></li>
              <li style="--i:4"><img src="{{ url('public/assets/img/tech/mysql.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>MySQL</span></li>
              <li style="--i:5"><img src="{{ url('public/assets/img/tech/postgresql.svg') }}" alt="" width="26"
                  height="26" loading="lazy"><span>PostgreSQL</span></li>
              <li style="--i:6"><img src="{{ url('public/assets/img/tech/mongodb.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>MongoDB</span></li>
              <li style="--i:7"><img src="{{ url('public/assets/img/tech/redis.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>Redis</span></li>
            </ul>
            <a href="{{ url('services') }}" class="tech__btn magnetic" tabindex="-1">Know more <span
                class="tech__btn-icon" aria-hidden="true"><i class="bi bi-arrow-right"></i></span></a>
          </div>
          <div class="tech__panel" role="tabpanel" id="tech-panel-cms" aria-labelledby="tech-tab-cms" aria-hidden="true">
            <h3>CMS &amp; E-commerce</h3>
            <p>Stores and content sites your team can manage without writing a line of code.</p>
            <ul class="tech__chips">
              <li style="--i:0"><img src="{{ url('public/assets/img/tech/wordpress.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>WordPress</span></li>
              <li style="--i:1"><img src="{{ url('public/assets/img/tech/elementor.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>Elementor</span></li>
              <li style="--i:2"><img src="{{ url('public/assets/img/tech/shopify.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>Shopify</span></li>
              <li style="--i:3"><img src="{{ url('public/assets/img/tech/woocommerce.svg') }}" alt="" width="26"
                  height="26" loading="lazy"><span>WooCommerce</span></li>
              <li style="--i:4"><img src="{{ url('public/assets/img/tech/stripe.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>Stripe</span></li>
              <li style="--i:5"><img src="{{ url('public/assets/img/tech/razorpay.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>Razorpay</span></li>
            </ul>
            <a href="{{ url('services') }}" class="tech__btn magnetic" tabindex="-1">Know more <span
                class="tech__btn-icon" aria-hidden="true"><i class="bi bi-arrow-right"></i></span></a>
          </div>
          <div class="tech__panel" role="tabpanel" id="tech-panel-devops" aria-labelledby="tech-tab-devops"
            aria-hidden="true">
            <h3>Tools &amp; DevOps</h3>
            <p>Version control, hosting and deployment set up properly, so every release is calm and repeatable.</p>
            <ul class="tech__chips">
              <li style="--i:0"><img src="{{ url('public/assets/img/tech/git.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>Git</span></li>
              <li style="--i:1"><img src="{{ url('public/assets/img/tech/github.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>GitHub</span></li>
              <li style="--i:2"><img src="{{ url('public/assets/img/tech/docker.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>Docker</span></li>
              <li style="--i:3"><img src="{{ url('public/assets/img/tech/nginx.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>Nginx</span></li>
              <li style="--i:4"><img src="{{ url('public/assets/img/tech/cloudflare.svg') }}" alt="" width="26"
                  height="26" loading="lazy"><span>Cloudflare</span></li>
              <li style="--i:5"><img src="{{ url('public/assets/img/tech/figma.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>Figma</span></li>
              <li style="--i:6"><img src="{{ url('public/assets/img/tech/postman.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>Postman</span></li>
              <li style="--i:7"><img src="{{ url('public/assets/img/tech/npm.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>npm</span></li>
            </ul>
            <a href="{{ url('services') }}" class="tech__btn magnetic" tabindex="-1">Know more <span
                class="tech__btn-icon" aria-hidden="true"><i class="bi bi-arrow-right"></i></span></a>
          </div>
          <div class="tech__panel" role="tabpanel" id="tech-panel-seo" aria-labelledby="tech-tab-seo" aria-hidden="true">
            <h3>SEO &amp; Marketing</h3>
            <p>Tracking, search visibility and campaign tools that show which work brings you customers.</p>
            <ul class="tech__chips">
              <li style="--i:0"><img src="{{ url('public/assets/img/tech/googleanalytics.svg') }}" alt="" width="26"
                  height="26" loading="lazy"><span>Google Analytics</span></li>
              <li style="--i:1"><img src="{{ url('public/assets/img/tech/googlesearchconsole.svg') }}" alt="" width="26"
                  height="26" loading="lazy"><span>Search Console</span></li>
              <li style="--i:2"><img src="{{ url('public/assets/img/tech/googletagmanager.svg') }}" alt="" width="26"
                  height="26" loading="lazy"><span>Tag Manager</span></li>
              <li style="--i:3"><img src="{{ url('public/assets/img/tech/googleads.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>Google Ads</span></li>
              <li style="--i:4"><img src="{{ url('public/assets/img/tech/meta.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>Meta</span></li>
              <li style="--i:5"><img src="{{ url('public/assets/img/tech/semrush.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>Semrush</span></li>
              <li style="--i:6"><img src="{{ url('public/assets/img/tech/yoast.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>Yoast SEO</span></li>
              <li style="--i:7"><img src="{{ url('public/assets/img/tech/mailchimp.svg') }}" alt="" width="26" height="26"
                  loading="lazy"><span>Mailchimp</span></li>
            </ul>
            <a href="{{ url('services') }}" class="tech__btn magnetic" tabindex="-1">Know more <span
                class="tech__btn-icon" aria-hidden="true"><i class="bi bi-arrow-right"></i></span></a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ========== OUR JOURNEY (scroll-driven qualification timeline) ==========
         Sample entries: replace the years, titles, descriptions and facts with your own details. -->
  <section class="jr section" id="journey" aria-labelledby="jr-title">
    <div class="container-fluid page-pad">
      <div class="jr__head">
        <h2 class="jr__title" id="jr-title" data-aos="fade-up">Our <em>Journey</em></h2>
        <p class="jr__lead" data-aos="fade-up" data-aos-delay="100">From the first lines of code to building websites for
          clients: the education, training and experience behind every project, in a short timeline.</p>
      </div>

      <ol class="jr__list">
        <li class="jr__track" aria-hidden="true"><span class="jr__fill"></span></li>
        <li class="jr__item">
          <span class="jr__dot" aria-hidden="true"></span>
          <div class="jr__visual jr__visual--violet" aria-hidden="true">
            <span class="jr__badge">Education</span>
            <span class="jr__icon"><i class="bi bi-book"></i></span>
            <i class="bi bi-book jr__mark"></i>
            <dl class="jr__facts">
              <div>
                <dt>Level</dt>
                <dd>12th, Science</dd>
              </div>
              <div>
                <dt>Focus</dt>
                <dd>Maths &amp; Computer Science</dd>
              </div>
            </dl>
          </div>
          <div class="jr__text">
            <p class="jr__year">2017</p>
            <h3>Higher Secondary, Science</h3>
            <p>Where it started: mathematics, logic and a first look at computer science that turned curiosity about
              websites into a clear goal.</p>
          </div>
        </li>
        <li class="jr__item jr__item--rev">
          <span class="jr__dot" aria-hidden="true"></span>
          <div class="jr__visual jr__visual--orange" aria-hidden="true">
            <span class="jr__badge">Education</span>
            <span class="jr__icon"><i class="bi bi-mortarboard"></i></span>
            <i class="bi bi-mortarboard jr__mark"></i>
            <dl class="jr__facts">
              <div>
                <dt>Duration</dt>
                <dd>3 years</dd>
              </div>
              <div>
                <dt>Focus</dt>
                <dd>Web &amp; Databases</dd>
              </div>
            </dl>
          </div>
          <div class="jr__text">
            <p class="jr__year">2020</p>
            <h3>Bachelor&rsquo;s in Computer Applications</h3>
            <p>Three years of programming fundamentals, databases and web technologies, finished with a complete working
              web application as the final project.</p>
          </div>
        </li>
        <li class="jr__item">
          <span class="jr__dot" aria-hidden="true"></span>
          <div class="jr__visual jr__visual--teal" aria-hidden="true">
            <span class="jr__badge">Certification</span>
            <span class="jr__icon"><i class="bi bi-award"></i></span>
            <i class="bi bi-award jr__mark"></i>
            <dl class="jr__facts">
              <div>
                <dt>Type</dt>
                <dd>Professional course</dd>
              </div>
              <div>
                <dt>Stack</dt>
                <dd>PHP &middot; Laravel &middot; MySQL</dd>
              </div>
            </dl>
          </div>
          <div class="jr__text">
            <p class="jr__year">2021</p>
            <h3>Full Stack Web Development Course</h3>
            <p>Hands-on training in HTML, CSS, JavaScript, PHP and Laravel, building real projects from start to finish
              instead of small exercises.</p>
          </div>
        </li>
        <li class="jr__item jr__item--rev">
          <span class="jr__dot" aria-hidden="true"></span>
          <div class="jr__visual jr__visual--ink" aria-hidden="true">
            <span class="jr__badge">Experience</span>
            <span class="jr__icon"><i class="bi bi-briefcase"></i></span>
            <i class="bi bi-briefcase jr__mark"></i>
            <dl class="jr__facts">
              <div>
                <dt>Role</dt>
                <dd>Web Developer</dd>
              </div>
              <div>
                <dt>Work</dt>
                <dd>Client websites</dd>
              </div>
            </dl>
          </div>
          <div class="jr__text">
            <p class="jr__year">2022</p>
            <h3>Junior Web Developer</h3>
            <p>First professional role: client websites and admin panels built in a team, learning code reviews, deadlines
              and clear communication.</p>
          </div>
        </li>
        <li class="jr__item">
          <span class="jr__dot" aria-hidden="true"></span>
          <div class="jr__visual jr__visual--violet" aria-hidden="true">
            <span class="jr__badge">Experience</span>
            <span class="jr__icon"><i class="bi bi-rocket-takeoff"></i></span>
            <i class="bi bi-rocket-takeoff jr__mark"></i>
            <dl class="jr__facts">
              <div>
                <dt>Services</dt>
                <dd>Web &middot; CRM &middot; SEO</dd>
              </div>
              <div>
                <dt>Clients</dt>
                <dd>Direct, one to one</dd>
              </div>
            </dl>
          </div>
          <div class="jr__text">
            <p class="jr__year">2024</p>
            <h3>Independent Developer</h3>
            <p>Started working directly with business owners, taking each website from the first call to launch: design,
              development, SEO basics and support.</p>
          </div>
        </li>
        <li class="jr__item jr__item--rev">
          <span class="jr__dot" aria-hidden="true"></span>
          <div class="jr__visual jr__visual--orange" aria-hidden="true">
            <span class="jr__badge">Always learning</span>
            <span class="jr__icon"><i class="bi bi-stars"></i></span>
            <i class="bi bi-stars jr__mark"></i>
            <dl class="jr__facts">
              <div>
                <dt>Learning</dt>
                <dd>Performance &amp; Accessibility</dd>
              </div>
              <div>
                <dt>Status</dt>
                <dd>Open for new projects</dd>
              </div>
            </dl>
          </div>
          <div class="jr__text">
            <p class="jr__year">Today</p>
            <h3>Building what comes next</h3>
            <p>Keeping up with new Laravel releases, performance, accessibility and marketing tools, so your website keeps
              getting better after launch.</p>
          </div>
        </li>
      </ol>
    </div>
  </section>

  <!-- ========== CASE STUDIES (staggered project cards) ==========
         Concept projects: edit titles / tags here. Every card links to the Work page. -->
  <section class="cs section" id="case-studies" aria-labelledby="cs-title">
    <div class="container-fluid page-pad">
      <div class="cs__layout">
        <div class="cs__left">
          <div class="cs__head">
            <h2 class="cs__title" id="cs-title" data-aos="fade-up">Where your ambition meets <em>well-built websites</em>
            </h2>
            <p class="cs__lead" data-aos="fade-up" data-aos-delay="100">A selection of projects across design,
              development, e-commerce and CRM.</p>
          </div>
          <div class="cs__cols">
            <div class="cs__col cs__col--one">
              <a href="{{ url('work') }}" class="cs__card cs__card--tall" data-aos="fade-up">
                <span class="cs__mock cs__mock--bloom" aria-hidden="true"><span
                    class="cs__bar"><i></i><i></i><i></i></span><span class="cs__screen"><span
                      class="cs__nav"><b>Bloom</b><em></em><em></em><em></em></span><span
                      class="cs__hero"><span><strong>Calm care, made simple</strong><em></em><em></em><u></u></span><span
                        class="cs__art"><i class="bi bi-flower1"></i></span></span><span
                      class="cs__row"><s></s><s></s><s></s></span></span></span>
                <span class="cs__tag">Website design</span>
                <span class="cs__arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                <h3>A Calm, Easy-to-Read Website for a Wellness Studio</h3>
              </a>
              <a href="{{ url('work') }}" class="cs__card cs__card--tall" data-aos="fade-up">
                <span class="cs__mock cs__mock--tidewell" aria-hidden="true"><span
                    class="cs__bar"><i></i><i></i><i></i></span><span class="cs__screen"><span
                      class="cs__nav"><b>Tidewell</b><em></em><em></em><em></em></span><span
                      class="cs__hero"><span><strong>Home care you can trust</strong><em></em><em></em><u></u></span><span
                        class="cs__art"><i class="bi bi-water"></i></span></span><span
                      class="cs__row"><s></s><s></s><s></s></span></span></span>
                <span class="cs__tag">Website design</span>
                <span class="cs__arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                <h3>Plain-Language Website for a Home Care Provider</h3>
              </a>
            </div>
            <div class="cs__col cs__col--two">
              <a href="{{ url('work') }}" class="cs__card cs__card--wide" data-aos="fade-up">
                <span class="cs__mock cs__mock--sunmoss" aria-hidden="true"><span
                    class="cs__bar"><i></i><i></i><i></i></span><span class="cs__screen"><span
                      class="cs__nav"><b>Sunmoss</b><em></em><em></em><em></em></span><span class="cs__band"></span><span
                      class="cs__row cs__row--shop"><s></s><s></s><s></s></span><span
                      class="cs__row cs__row--shop"><s></s><s></s><s></s></span></span></span>
                <span class="cs__tag">E-commerce</span>
                <span class="cs__arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                <h3>Online Store for a Small Food Brand</h3>
              </a>
              <a href="{{ url('work') }}" class="cs__card cs__card--wide" data-aos="fade-up">
                <span class="cs__mock cs__mock--kindred" aria-hidden="true"><span
                    class="cs__bar"><i></i><i></i><i></i></span><span class="cs__screen"><span
                      class="cs__nav"><b>Kindred</b><em></em><em></em><em></em></span><span
                      class="cs__hero"><span><strong>Care that feels close</strong><em></em><em></em><u></u></span><span
                        class="cs__art"><i class="bi bi-heart-half"></i></span></span><span
                      class="cs__row"><s></s><s></s><s></s></span></span></span>
                <span class="cs__tag">Web development</span>
                <span class="cs__arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                <h3>Community Care Website with Clear Paths to Support</h3>
              </a>
              <a href="{{ url('work') }}" class="cs__card cs__card--wide" data-aos="fade-up">
                <span class="cs__mock cs__mock--plumcart" aria-hidden="true"><span
                    class="cs__bar"><i></i><i></i><i></i></span><span class="cs__screen"><span
                      class="cs__nav"><b>Plumcart</b><em></em><em></em><em></em></span><span class="cs__band"></span><span
                      class="cs__row cs__row--shop"><s></s><s></s><s></s></span><span
                      class="cs__row cs__row--shop"><s></s><s></s><s></s></span></span></span>
                <span class="cs__tag">E-commerce</span>
                <span class="cs__arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                <h3>Fashion Shop with Bold Visuals and Quick Filtering</h3>
              </a>
            </div>
          </div>
        </div>
        <div class="cs__right">
          <a href="{{ url('work') }}" class="cs__card cs__card--feature" data-aos="fade-up" data-aos-delay="100">
            <span class="cs__mock cs__mock--northpeak" aria-hidden="true"><span
                class="cs__bar"><i></i><i></i><i></i></span><span class="cs__screen"><span class="cs__dash"><span
                    class="cs__side"><i></i><i></i><i></i><i></i></span><span class="cs__main"><span
                      class="cs__kpis"><s></s><s></s><s></s></span><span class="cs__chart"><i style="--h:36%"></i><i
                        style="--h:58%"></i><i style="--h:44%"></i><i style="--h:72%"></i><i style="--h:52%"></i><i
                        style="--h:86%"></i><i style="--h:64%"></i></span></span></span></span></span>
            <span class="cs__tag">Web development</span>
            <span class="cs__arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
            <h3>Northpeak Adventure Booking Dashboard</h3>
            <span class="cs__btn" aria-hidden="true">Read case study</span>
          </a>
          <a href="{{ url('work') }}" class="cs__card cs__card--short" data-aos="fade-up" data-aos-delay="150">
            <span class="cs__mock cs__mock--orbit" aria-hidden="true"><span
                class="cs__bar"><i></i><i></i><i></i></span><span class="cs__screen"><span class="cs__dash"><span
                    class="cs__side"><i></i><i></i><i></i><i></i></span><span class="cs__main"><span
                      class="cs__kpis"><s></s><s></s><s></s></span><span class="cs__chart"><i style="--h:36%"></i><i
                        style="--h:58%"></i><i style="--h:44%"></i><i style="--h:72%"></i><i style="--h:52%"></i><i
                        style="--h:86%"></i><i style="--h:64%"></i></span></span></span></span></span>
            <span class="cs__tag">CRM development</span>
            <span class="cs__arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
            <h3>Lead Pipeline and Customer Dashboard for a Sales Team</h3>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- ========== OUR BLOGS (one featured post + two latest posts, "View More Blogs" button) ==========
         Sample posts: replace the titles, dates, categories and links with your own.
         The post and "View More Blogs" links point to url('blog/...') - change them once your blog page exists. -->
  <section class="bl section" id="blogs" aria-labelledby="bl-title">
    <div class="container page-pad">
      <div class="bl__head">
        <h2 class="bl__title" id="bl-title" data-aos="fade-up">Our <em>Blogs</em></h2>
        <p class="bl__lead" data-aos="fade-up" data-aos-delay="100">Practical notes on building fast, clear and
          search-friendly websites, written from real client projects.</p>
      </div>

      <div class="bl__grid">
        <!-- featured post -->
        <a href="{{ url('blog/laravel-core-web-vitals') }}" class="bl__feature" data-aos="fade-up">
          <span class="bl__cover" aria-hidden="true">
            <span class="bl__dots"></span>
            <span class="bl__headline">
              <b>Fast by design</b>
              <span>Core Web Vitals, <br>measured and fixed</span>
              <i></i>
            </span>
            <span class="bl__shot">
              <span class="bl__shot-bar"><u></u><u></u><u></u><s>yoursite.com</s></span>
              <span class="bl__shot-body">
                <span class="bl__score" style="--v:98"><b>98</b><small>Speed</small></span>
                <span class="bl__score" style="--v:100"><b>100</b><small>Access</small></span>
                <span class="bl__score" style="--v:100"><b>100</b><small>SEO</small></span>
                <span class="bl__lines"><i></i><i></i><i></i></span>
              </span>
            </span>
          </span>
          <span class="bl__feature-info">
            <span class="bl__tag">Web Development</span>
            <time class="bl__date" datetime="2026-11-27">Nov 27, 2026</time>
            <h3 class="bl__feature-title">How We Build Laravel Websites That Score 90+ on Core Web Vitals</h3>
          </span>
        </a>

        <!-- latest posts -->
        <div class="bl__side">
          <article class="bl__post" data-aos="fade-up" data-aos-delay="80">
            <div class="bl__meta">
              <span class="bl__tag bl__tag--orange">SEO</span>
              <time class="bl__date" datetime="2026-11-12">Nov 12, 2026</time>
            </div>
            <h3 class="bl__post-title"><a href="{{ url('blog/technical-seo-basics') }}">Technical SEO Basics Every Small
                Business Website Needs in 2026</a></h3>
            <a href="{{ url('blog/technical-seo-basics') }}" class="bl__more">Continue Reading <i
                class="bi bi-arrow-right" aria-hidden="true"></i></a>
          </article>

          <article class="bl__post" data-aos="fade-up" data-aos-delay="160">
            <div class="bl__meta">
              <span class="bl__tag bl__tag--teal">Planning</span>
              <time class="bl__date" datetime="2026-10-21">Oct 21, 2026</time>
            </div>
            <h3 class="bl__post-title"><a href="{{ url('blog/website-redesign-checklist') }}">Website Redesign Checklist:
                12 Things to Review Before You Launch</a></h3>
            <a href="{{ url('blog/website-redesign-checklist') }}" class="bl__more">Continue Reading <i
                class="bi bi-arrow-right" aria-hidden="true"></i></a>
          </article>
        </div>
      </div>

      <div class="bl__foot" data-aos="fade-up">
        <a href="{{ url('blog') }}" class="hx-btn hx-btn--primary">View More Blogs <i class="bi bi-arrow-right"
            aria-hidden="true"></i></a>
      </div>
    </div>
  </section>

  <!-- ========== FAQ ========== -->
  <section class="qa section" id="faq" aria-labelledby="qa-title">
    <div class="container page-pad">
      <div class="qa__head">
        <h2 class="qa__title" id="qa-title" data-aos="fade-up">Frequently Asked <em>Questions</em></h2>
        <a href="{{ url('contact') }}" class="how__cta magnetic" data-aos="fade-up" data-aos-delay="100">Still have a
          question?
          <span class="how__cta-icon" aria-hidden="true"><i class="bi bi-arrow-right"></i></span></a>
      </div>

      <div class="qa__cols">
        <div class="qa__col">
          <div class="qa__item is-open" data-aos="fade-up">
            <h3 class="qa__q"><button type="button" id="qa1-btn" aria-expanded="true" aria-controls="qa1"><span>What do
                  you build?</span><i class="bi bi-chevron-down" aria-hidden="true"></i></button></h3>
            <div class="qa__a" id="qa1" role="region" aria-labelledby="qa1-btn">
              <div>
                <p>We design and develop <strong>custom websites and web apps</strong> for growing businesses: business
                  sites, landing pages, online stores, dashboards and admin panels, built with Laravel and modern
                  front-end tools.</p>
              </div>
            </div>
          </div>
          <div class="qa__item" data-aos="fade-up" data-aos-delay="70">
            <h3 class="qa__q"><button type="button" id="qa2-btn" aria-expanded="false" aria-controls="qa2"><span>How long
                  does a website take?</span><i class="bi bi-chevron-down" aria-hidden="true"></i></button></h3>
            <div class="qa__a" id="qa2" role="region" aria-labelledby="qa2-btn">
              <div>
                <p>Most business websites take <strong>about 2 to 4 weeks</strong> from kickoff to launch, depending on
                  the number of pages and features. Larger web apps are scoped and planned separately.</p>
              </div>
            </div>
          </div>
          <div class="qa__item" data-aos="fade-up" data-aos-delay="140">
            <h3 class="qa__q"><button type="button" id="qa3-btn" aria-expanded="false" aria-controls="qa3"><span>How is
                  pricing decided?</span><i class="bi bi-chevron-down" aria-hidden="true"></i></button></h3>
            <div class="qa__a" id="qa3" role="region" aria-labelledby="qa3-btn">
              <div>
                <p>After a short discovery call we agree on the pages, features and timeline, then send a
                  <strong>fixed-price quote</strong>. There are no surprise invoices, and anything outside the plan is
                  quoted before work starts.</p>
              </div>
            </div>
          </div>
          <div class="qa__item" data-aos="fade-up" data-aos-delay="210">
            <h3 class="qa__q"><button type="button" id="qa4-btn" aria-expanded="false" aria-controls="qa4"><span>Do I own
                  the website and code?</span><i class="bi bi-chevron-down" aria-hidden="true"></i></button></h3>
            <div class="qa__a" id="qa4" role="region" aria-labelledby="qa4-btn">
              <div>
                <p>Yes. You own the finished website, its content and the source code. Everything is handed over at
                  launch, and we explain how it is set up so <strong>you are never locked in</strong>.</p>
              </div>
            </div>
          </div>
        </div>
        <div class="qa__col">
          <div class="qa__item" data-aos="fade-up">
            <h3 class="qa__q"><button type="button" id="qa5-btn" aria-expanded="false" aria-controls="qa5"><span>Can you
                  work with my existing tools?</span><i class="bi bi-chevron-down" aria-hidden="true"></i></button></h3>
            <div class="qa__a" id="qa5" role="region" aria-labelledby="qa5-btn">
              <div>
                <p>Usually, yes. We can connect your site to tools you already use, such as payment gateways, email
                  services, CRMs, WhatsApp or booking systems, as long as they offer an API or an integration.</p>
              </div>
            </div>
          </div>
          <div class="qa__item" data-aos="fade-up" data-aos-delay="70">
            <h3 class="qa__q"><button type="button" id="qa6-btn" aria-expanded="false" aria-controls="qa6"><span>Will my
                  site work on mobile and load fast?</span><i class="bi bi-chevron-down" aria-hidden="true"></i></button>
            </h3>
            <div class="qa__a" id="qa6" role="region" aria-labelledby="qa6-btn">
              <div>
                <p>Yes. Every site is built <strong>mobile-first</strong> and checked on common phones, tablets and
                  desktop browsers, with light pages that load quickly.</p>
              </div>
            </div>
          </div>
          <div class="qa__item" data-aos="fade-up" data-aos-delay="140">
            <h3 class="qa__q"><button type="button" id="qa7-btn" aria-expanded="false" aria-controls="qa7"><span>Can you
                  redesign my existing website?</span><i class="bi bi-chevron-down" aria-hidden="true"></i></button></h3>
            <div class="qa__a" id="qa7" role="region" aria-labelledby="qa7-btn">
              <div>
                <p>Yes. We can refresh the design, speed and structure of your current site, keep the content and pages
                  that work, and move you to a cleaner, faster and easier-to-update build.</p>
              </div>
            </div>
          </div>
          <div class="qa__item" data-aos="fade-up" data-aos-delay="210">
            <h3 class="qa__q"><button type="button" id="qa8-btn" aria-expanded="false" aria-controls="qa8"><span>Do you
                  offer support after launch?</span><i class="bi bi-chevron-down" aria-hidden="true"></i></button></h3>
            <div class="qa__a" id="qa8" role="region" aria-labelledby="qa8-btn">
              <div>
                <p>Yes. After launch you can run the site yourself or keep us on for <strong>updates, fixes and
                    improvements</strong>, so your website keeps working as your business grows.</p>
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
              },
              {
                "@@type": "Question",
                "name": "Can you redesign my existing website?",
                "acceptedAnswer": {
                  "@@type": "Answer",
                  "text": "Yes. We can refresh the design, speed and structure of your current site, keep the content and pages that work, and move you to a cleaner, faster and easier-to-update build."
                }
              },
              {
                "@@type": "Question",
                "name": "Do you offer support after launch?",
                "acceptedAnswer": {
                  "@@type": "Answer",
                  "text": "Yes. After launch you can run the site yourself or keep us on for updates, fixes and improvements, so your website keeps working as your business grows."
                }
              }
            ]
          }
      </script>
  </section>

  <!-- ========== CONTACT (details + quick message form) ========== -->
  <section class="ct section" id="get-in-touch" aria-labelledby="ct-title">
    <div class="container page-pad">
      <div class="ct__grid">

        <div class="ct__info">
          <h2 class="ct__title" id="ct-title" data-aos="fade-up">Get in <em>touch</em><br>with us</h2>
          <p class="ct__lead" data-aos="fade-up" data-aos-delay="80">Have a project in mind, a question about pricing or
            an existing website you want to improve? Send a message and you will hear back from me directly, usually
            within one business day.</p>

          <dl class="ct__details" data-aos="fade-up" data-aos-delay="140">
            <div>
              <dt>Email</dt>
              <dd><a href="mailto:hello@example.com">hello@example.com</a></dd>
            </div>
            <div>
              <dt>Phone</dt>
              <dd><a href="tel:+910000000000">+91 00000 00000</a></dd>
              <dd class="ct__hours">Available Monday to Friday, 10 AM &ndash; 7 PM IST</dd>
            </div>
          </dl>

          <a href="https://wa.me/+919173307640" class="ct__btn magnetic" data-aos="fade-up" data-aos-delay="200"
            target="_blank" rel="noopener">
            Chat on WhatsApp <span class="ct__btn-icon" aria-hidden="true"><i class="bi bi-arrow-right"></i></span></a>
        </div>

        <div class="ct__card" data-aos="fade-up" data-aos-delay="120">
          <form id="homeContactForm" novalidate data-endpoint="" data-email="hello@example.com">
            <div class="ct__row">
              <div class="ct__field">
                <label for="ctFirst">First name</label>
                <input type="text" id="ctFirst" name="first_name" placeholder="Enter your first name" required
                  minlength="2" autocomplete="given-name">
                <small class="ct__error" data-for="ctFirst"></small>
              </div>
              <div class="ct__field">
                <label for="ctLast">Last name</label>
                <input type="text" id="ctLast" name="last_name" placeholder="Enter your last name"
                  autocomplete="family-name">
              </div>
            </div>
            <div class="ct__field">
              <label for="ctEmail">Email</label>
              <input type="email" id="ctEmail" name="email" placeholder="Enter your email address" required
                autocomplete="email">
              <small class="ct__error" data-for="ctEmail"></small>
            </div>
            <fieldset class="ct__field ct__services">
              <legend>Services you are interested in <small>(select one or more)</small></legend>
              <div class="ct__chips">
                <label class="ct__chip"><input type="checkbox" name="service" value="Web Development"><span><i
                      class="bi bi-check2" aria-hidden="true"></i>Web Development</span></label>
                <label class="ct__chip"><input type="checkbox" name="service" value="Web Design"><span><i
                      class="bi bi-check2" aria-hidden="true"></i>Web Design</span></label>
                <label class="ct__chip"><input type="checkbox" name="service" value="CRM Development"><span><i
                      class="bi bi-check2" aria-hidden="true"></i>CRM Development</span></label>
                <label class="ct__chip"><input type="checkbox" name="service" value="SEO Marketing"><span><i
                      class="bi bi-check2" aria-hidden="true"></i>SEO Marketing</span></label>
                <label class="ct__chip"><input type="checkbox" name="service" value="Social Media Marketing"><span><i
                      class="bi bi-check2" aria-hidden="true"></i>Social Media Marketing</span></label>
                <label class="ct__chip"><input type="checkbox" name="service" value="Full Stack Web Development"><span><i
                      class="bi bi-check2" aria-hidden="true"></i>Full Stack Web Development</span></label>
              </div>
            </fieldset>
            <div class="ct__field">
              <label for="ctMsg">How can we help you?</label>
              <textarea id="ctMsg" name="message" rows="5" placeholder="Tell me a little about your project" required
                minlength="10" maxlength="1000"></textarea>
              <small class="ct__error" data-for="ctMsg"></small>
            </div>

            <!-- Spam trap: real visitors leave this empty -->
            <input type="text" name="website" class="ct__trap" tabindex="-1" autocomplete="off" aria-hidden="true">

            <div class="ct__foot">
              <p class="ct__status" role="status" aria-live="polite"></p>
              <button type="submit" class="ct__btn ct__btn--submit">
                <span class="ct__btn-label">Send message</span>
                <span class="ct__btn-icon" aria-hidden="true"><i class="bi bi-arrow-right"></i></span>
              </button>
            </div>
          </form>
        </div>

      </div>
    </div>
  </section>


@endsection