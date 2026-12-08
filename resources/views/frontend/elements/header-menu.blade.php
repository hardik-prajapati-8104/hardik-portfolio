  <!-- ========== FLOATING NAV (pill that expands into a card) ========== -->
  <header class="site-nav" id="siteNav">
    <div class="site-nav__shell">
      <div class="site-nav__bar">
        <a href="{{ url('/') }}" class="site-nav__brand" aria-label="Hardik Prajapati, home">
          <svg class="site-nav__mark" viewBox="0 0 34 32" aria-hidden="true"><path d="M2 3h7v26H2zM21 3h11L19 29H9z" fill="currentColor"/></svg>
          <span class="site-nav__name" aria-hidden="true"><span>Hardik</span><span>Prajapati</span></span>
        </a>

        <button class="site-nav__toggle" type="button" aria-expanded="false" aria-controls="menuPanel" aria-label="Open menu">
          <i aria-hidden="true"></i><i aria-hidden="true"></i>
        </button>
      </div>

      <div class="site-nav__panel">
        <div class="site-nav__inner" id="menuPanel" inert>
          <div class="site-nav__body">
            <nav aria-label="Main navigation">
              <ul class="site-nav__list">
                <li><a class="site-nav__link" href="{{ url('/') }}">Home</a></li>
                <li><a class="site-nav__link" href="{{ url('work') }}">Work</a></li>
                <li><a class="site-nav__link" href="{{ url('services') }}">Services</a></li>
                <li><a class="site-nav__link" href="{{ url('process') }}">Process</a></li>
                <li><a class="site-nav__link" href="{{ url('faq') }}">FAQ</a></li>
                <li><a class="site-nav__link" href="{{ url('resume') }}">Resume</a></li>
                <li><a class="site-nav__link" href="{{ url('about') }}">Who are we?</a></li>
                <li><a class="site-nav__link" href="{{ url('blog') }}">Blogs</a></li>
                <li><a class="site-nav__link" href="{{ url('contact') }}">Contact</a></li>
              </ul>
            </nav>

            <div class="site-nav__intro">
              <h2>Let&rsquo;s get started!</h2>
              <p>Share a few details and we&rsquo;ll start the conversation.</p>
              <a class="site-nav__cta" href="{{ url('contact') }}#message">Start a Project <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
              <div class="site-nav__social">
                <a href="mailto:hello@example.com" aria-label="Email"><i class="bi bi-envelope"></i></a>
                <a href="javascript:void(0);" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                <a href="javascript:void(0);" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Blurred backdrop behind the open menu -->
  <div class="nav-overlay" data-menu-close></div>
