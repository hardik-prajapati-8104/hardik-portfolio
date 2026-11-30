  <!-- ========== HEADER ========== -->
  <header class="site-header">
    <div class="container-fluid page-pad header__row">
      <a href="{{ url('/') }}" class="brand" data-aos="fade-down">Hardik Prajapati<sup>™</sup></a>
      <!-- Reserves the toggle's spot so logo + toggle form one row (the toggle itself lives in the nav below) -->
      <span class="header__slot" aria-hidden="true"></span>
    </div>
  </header>

  <!-- Dark overlay behind the open menu -->
  <div class="nav-overlay" data-menu-close></div>

  <!-- ========== EXPANDING MENU CARD ========== -->
  <nav class="menu" aria-label="Main navigation">
    <div class="menu__bg"></div>

    <button class="menu__toggle" type="button" aria-expanded="false" aria-controls="menuPanel" aria-label="Open menu">
      <!-- 9 dots: the 4 "plus" dots hide on open, leaving an X shape -->
      <span class="dots" aria-hidden="true">
        <i></i><i class="edge up"></i><i></i>
        <i class="edge left"></i><i></i><i class="edge right"></i>
        <i></i><i class="edge down"></i><i></i>
      </span>
    </button>

    <div class="menu__panel" id="menuPanel">
      <svg class="menu__mark menu__fade" viewBox="0 0 34 32" aria-hidden="true">
        <path d="M2 3h7v26H2zM21 3h11L19 29H9z" fill="currentColor"/>
      </svg>

      <ul class="menu__list">
        <li><a class="menu__link is-active" href="{{ url('/') }}" aria-current="page">Home</a></li>
        <li><a class="menu__link" href="{{ url('work') }}">Work</a></li>
        <li><a class="menu__link" href="{{ url('process') }}">Process</a></li>
        <li><a class="menu__link" href="{{ url('about') }}">Who are we?</a></li>
        <li><a class="menu__link" href="{{ url('contact') }}">Contact</a></li>
        <li><a class="menu__link" href="{{ url('contact') }}#message">Book a call</a></li>
      </ul>

      <div class="menu__social menu__fade">
        <a href="mailto:hello@example.com" aria-label="Email"><i class="bi bi-envelope"></i></a>
        <a href="javascript:void(0);" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
        <a href="javascript:void(0);" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
      </div>
    </div>
  </nav>