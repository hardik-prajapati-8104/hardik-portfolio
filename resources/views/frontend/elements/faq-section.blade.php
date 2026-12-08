{{-- FAQ SECTION (section only, no header/footer). Use on any page:  @include('frontend.elements.faq-section')
     Plain Bootstrap 5 accordion: edit the questions and answers directly below. --}}
<link href="{{ url('public/assets/css/faq-section.css') }}" rel="stylesheet">

<section class="fqs" id="faq-section" aria-labelledby="faqSectionTitle">
  <div class="container-fluid page-pad">

    <header class="fqs__head">
      <h2 class="fqs__title" id="faqSectionTitle" data-aos="fade-up">Frequently Asked Questions</h2>
      <p class="fqs__lead" data-aos="fade-up" data-aos-delay="100">Get your most common questions around website and web app development answered.</p>
    </header>

    <div class="accordion fqs__list" id="faqAccordion">

      <div class="fqs__aos" data-aos="fade-up" data-aos-delay="0">
      <div class="accordion-item fqs__item">
        <h3 class="accordion-header">
          <button class="accordion-button fqs__btn" type="button" data-bs-toggle="collapse" data-bs-target="#faqOne" aria-expanded="true" aria-controls="faqOne">
            <span>What do you build?</span>
            <i class="bi bi-arrow-up-right fqs__icon" aria-hidden="true"></i>
          </button>
        </h3>
        <div id="faqOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
          <div class="accordion-body fqs__body"><p>We design and develop custom websites and web apps for growing businesses: business sites, landing pages, online stores, dashboards and admin panels, built with Laravel and modern front-end tools. See real examples on the <a href="{{ url('work') }}">work page</a>.</p></div>
        </div>
      </div>
      </div>

      <div class="fqs__aos" data-aos="fade-up" data-aos-delay="60">
      <div class="accordion-item fqs__item">
        <h3 class="accordion-header">
          <button class="accordion-button fqs__btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqTwo" aria-expanded="false" aria-controls="faqTwo">
            <span>Which technologies do you use?</span>
            <i class="bi bi-arrow-up-right fqs__icon" aria-hidden="true"></i>
          </button>
        </h3>
        <div id="faqTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body fqs__body"><p>Mostly Laravel and PHP on the back end, with modern JavaScript, Bootstrap and clean, hand-written CSS on the front end. We pick the simplest stack that fits your project, so it stays fast and easy to maintain.</p></div>
        </div>
      </div>
      </div>

      <div class="fqs__aos" data-aos="fade-up" data-aos-delay="120">
      <div class="accordion-item fqs__item">
        <h3 class="accordion-header">
          <button class="accordion-button fqs__btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqThree" aria-expanded="false" aria-controls="faqThree">
            <span>Do I own the website and code?</span>
            <i class="bi bi-arrow-up-right fqs__icon" aria-hidden="true"></i>
          </button>
        </h3>
        <div id="faqThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body fqs__body"><p>Yes. You own the finished website, its content and the source code. Everything is handed over at launch, and we explain how it is set up so you are never locked in.</p></div>
        </div>
      </div>
      </div>

      <div class="fqs__aos" data-aos="fade-up" data-aos-delay="180">
      <div class="accordion-item fqs__item">
        <h3 class="accordion-header">
          <button class="accordion-button fqs__btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqFour" aria-expanded="false" aria-controls="faqFour">
            <span>Can you work with my existing tools?</span>
            <i class="bi bi-arrow-up-right fqs__icon" aria-hidden="true"></i>
          </button>
        </h3>
        <div id="faqFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body fqs__body"><p>Usually, yes. We can connect your site to tools you already use, such as payment gateways, email services, CRMs, WhatsApp or booking systems, as long as they offer an API or an integration.</p></div>
        </div>
      </div>
      </div>

      <div class="fqs__aos" data-aos="fade-up" data-aos-delay="240">
      <div class="accordion-item fqs__item">
        <h3 class="accordion-header">
          <button class="accordion-button fqs__btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqFive" aria-expanded="false" aria-controls="faqFive">
            <span>Will my site work on mobile and load fast?</span>
            <i class="bi bi-arrow-up-right fqs__icon" aria-hidden="true"></i>
          </button>
        </h3>
        <div id="faqFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body fqs__body"><p>Yes. Every site is built mobile-first and checked on common phones, tablets and desktop browsers, with light pages that load quickly.</p></div>
        </div>
      </div>
      </div>

      <div class="fqs__aos" data-aos="fade-up" data-aos-delay="300">
      <div class="accordion-item fqs__item">
        <h3 class="accordion-header">
          <button class="accordion-button fqs__btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqSix" aria-expanded="false" aria-controls="faqSix">
            <span>Can you redesign or improve my existing website?</span>
            <i class="bi bi-arrow-up-right fqs__icon" aria-hidden="true"></i>
          </button>
        </h3>
        <div id="faqSix" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body fqs__body"><p>Yes. We review what you have, then either refresh the design, fix speed and SEO issues, or rebuild it properly. You get a clear recommendation before any work begins.</p></div>
        </div>
      </div>
      </div>

    </div>

    <div class="fqs__cta" data-aos="fade-up">
      <p>Still have a question?</p>
      <a class="fqs__cta-btn" href="{{ url('contact') }}">Get in touch <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
    </div>

  </div>
</section>
