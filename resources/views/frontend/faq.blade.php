@extends('frontend.elements.header')

@section('content')

    <!-- ========== FAQ ========== -->
    <section class="faq-hero faq-page" id="faq">
      <div class="container-fluid page-pad">

        <header class="faq-head">
          <h1 class="faq-head__title" data-aos="fade-up">Frequently Asked Questions <span>(FAQ&rsquo;s)</span></h1>
          <p class="faq-head__lead" data-aos="fade-up" data-aos-delay="100">Get your most common questions around website and web app development answered.</p>
        </header>

        <div class="faq-tabs-wrap" data-aos="fade-up" data-aos-delay="160">
          <div class="faq-tabs" role="tablist" aria-label="FAQ categories">
            <span class="faq-tabs__thumb" aria-hidden="true"></span>
            <button type="button" class="faq-tab is-active" role="tab" id="tab-general" data-tab="general" aria-selected="true" aria-controls="panel-general">General</button>
            <button type="button" class="faq-tab" role="tab" id="tab-pricing" data-tab="pricing" aria-selected="false" aria-controls="panel-pricing" tabindex="-1">Pricing</button>
            <button type="button" class="faq-tab" role="tab" id="tab-process" data-tab="process" aria-selected="false" aria-controls="panel-process" tabindex="-1">Process</button>
            <button type="button" class="faq-tab" role="tab" id="tab-support" data-tab="support" aria-selected="false" aria-controls="panel-support" tabindex="-1">Support</button>
          </div>
        </div>

        <div class="faq-list">
        <div class="faq-panel" role="tabpanel" id="panel-general" aria-labelledby="tab-general">
          <div class="faq-item is-open" data-aos="fade-up" data-aos-delay="0" style="--n: 0">
            <h3 class="faq-q"><button type="button" id="g1-btn" aria-expanded="true" aria-controls="g1"><span>What do you build?</span><i class="bi bi-arrow-up-right faq-icon" aria-hidden="true"></i></button></h3>
            <div class="faq-a" id="g1" role="region" aria-labelledby="g1-btn"><div><p>We design and develop custom websites and web apps for growing businesses: business sites, landing pages, online stores, dashboards and admin panels, built with Laravel and modern front-end tools. See real examples on the <a href="{{ url('work') }}">work page</a>.</p></div></div>
          </div>
          <div class="faq-item" data-aos="fade-up" data-aos-delay="50" style="--n: 1">
            <h3 class="faq-q"><button type="button" id="g2-btn" aria-expanded="false" aria-controls="g2"><span>Which technologies do you use?</span><i class="bi bi-arrow-up-right faq-icon" aria-hidden="true"></i></button></h3>
            <div class="faq-a" id="g2" role="region" aria-labelledby="g2-btn"><div><p>Mostly Laravel and PHP on the back end, with modern JavaScript, Bootstrap and clean, hand-written CSS on the front end. We pick the simplest stack that fits your project, so it stays fast and easy to maintain.</p></div></div>
          </div>
          <div class="faq-item" data-aos="fade-up" data-aos-delay="100" style="--n: 2">
            <h3 class="faq-q"><button type="button" id="g3-btn" aria-expanded="false" aria-controls="g3"><span>Do I own the website and code?</span><i class="bi bi-arrow-up-right faq-icon" aria-hidden="true"></i></button></h3>
            <div class="faq-a" id="g3" role="region" aria-labelledby="g3-btn"><div><p>Yes. You own the finished website, its content and the source code. Everything is handed over at launch, and we explain how it is set up so you are never locked in.</p></div></div>
          </div>
          <div class="faq-item" data-aos="fade-up" data-aos-delay="150" style="--n: 3">
            <h3 class="faq-q"><button type="button" id="g4-btn" aria-expanded="false" aria-controls="g4"><span>Can you work with my existing tools?</span><i class="bi bi-arrow-up-right faq-icon" aria-hidden="true"></i></button></h3>
            <div class="faq-a" id="g4" role="region" aria-labelledby="g4-btn"><div><p>Usually, yes. We can connect your site to tools you already use, such as payment gateways, email services, CRMs, WhatsApp or booking systems, as long as they offer an API or an integration.</p></div></div>
          </div>
          <div class="faq-item" data-aos="fade-up" data-aos-delay="200" style="--n: 4">
            <h3 class="faq-q"><button type="button" id="g5-btn" aria-expanded="false" aria-controls="g5"><span>Will my site work on mobile and load fast?</span><i class="bi bi-arrow-up-right faq-icon" aria-hidden="true"></i></button></h3>
            <div class="faq-a" id="g5" role="region" aria-labelledby="g5-btn"><div><p>Yes. Every site is built mobile-first and checked on common phones, tablets and desktop browsers, with light pages that load quickly.</p></div></div>
          </div>
          <div class="faq-item" data-aos="fade-up" data-aos-delay="250" style="--n: 5">
            <h3 class="faq-q"><button type="button" id="g6-btn" aria-expanded="false" aria-controls="g6"><span>Can you redesign or improve my existing website?</span><i class="bi bi-arrow-up-right faq-icon" aria-hidden="true"></i></button></h3>
            <div class="faq-a" id="g6" role="region" aria-labelledby="g6-btn"><div><p>Yes. We review what you have, then either refresh the design, fix speed and SEO issues, or rebuild it properly. You get a clear recommendation before any work begins.</p></div></div>
          </div>
        </div>
        <div class="faq-panel" role="tabpanel" id="panel-pricing" aria-labelledby="tab-pricing" hidden>
          <div class="faq-item is-open" data-aos="fade-up" data-aos-delay="0" style="--n: 0">
            <h3 class="faq-q"><button type="button" id="p1-btn" aria-expanded="true" aria-controls="p1"><span>How is pricing decided?</span><i class="bi bi-arrow-up-right faq-icon" aria-hidden="true"></i></button></h3>
            <div class="faq-a" id="p1" role="region" aria-labelledby="p1-btn"><div><p>After a short discovery call we agree on the pages, features and timeline, then send a fixed-price quote. There are no surprise invoices, and anything outside the plan is quoted before work starts.</p></div></div>
          </div>
          <div class="faq-item" data-aos="fade-up" data-aos-delay="50" style="--n: 1">
            <h3 class="faq-q"><button type="button" id="p2-btn" aria-expanded="false" aria-controls="p2"><span>Is it a fixed price or hourly?</span><i class="bi bi-arrow-up-right faq-icon" aria-hidden="true"></i></button></h3>
            <div class="faq-a" id="p2" role="region" aria-labelledby="p2-btn"><div><p>Projects are quoted at a fixed price, so you know the total cost up front. Ongoing work such as updates, SEO or social media handling is agreed as a simple monthly plan.</p></div></div>
          </div>
          <div class="faq-item" data-aos="fade-up" data-aos-delay="100" style="--n: 2">
            <h3 class="faq-q"><button type="button" id="p3-btn" aria-expanded="false" aria-controls="p3"><span>What does the quote include?</span><i class="bi bi-arrow-up-right faq-icon" aria-hidden="true"></i></button></h3>
            <div class="faq-a" id="p3" role="region" aria-labelledby="p3-btn"><div><p>Design, development, testing on real devices and handover, with the pages and features we agreed written down clearly. Domain, hosting and paid third-party services are separate costs, and we tell you what to expect before you commit.</p></div></div>
          </div>
          <div class="faq-item" data-aos="fade-up" data-aos-delay="150" style="--n: 3">
            <h3 class="faq-q"><button type="button" id="p4-btn" aria-expanded="false" aria-controls="p4"><span>Are there any hidden costs?</span><i class="bi bi-arrow-up-right faq-icon" aria-hidden="true"></i></button></h3>
            <div class="faq-a" id="p4" role="region" aria-labelledby="p4-btn"><div><p>No. Anything outside the agreed plan is explained and approved by you before work starts, so the final invoice always matches the quote.</p></div></div>
          </div>
          <div class="faq-item" data-aos="fade-up" data-aos-delay="200" style="--n: 4">
            <h3 class="faq-q"><button type="button" id="p5-btn" aria-expanded="false" aria-controls="p5"><span>How do payments work?</span><i class="bi bi-arrow-up-right faq-icon" aria-hidden="true"></i></button></h3>
            <div class="faq-a" id="p5" role="region" aria-labelledby="p5-btn"><div><p>We agree the payment schedule in the quote, usually split into milestones so you pay as the project moves forward.</p></div></div>
          </div>
          <div class="faq-item" data-aos="fade-up" data-aos-delay="250" style="--n: 5">
            <h3 class="faq-q"><button type="button" id="p6-btn" aria-expanded="false" aria-controls="p6"><span>Can I start small and add features later?</span><i class="bi bi-arrow-up-right faq-icon" aria-hidden="true"></i></button></h3>
            <div class="faq-a" id="p6" role="region" aria-labelledby="p6-btn"><div><p>Yes. Many clients launch with the essentials and add pages, integrations or a CRM later. We build with clean, organised code, so growing the project does not mean starting over.</p></div></div>
          </div>
        </div>
        <div class="faq-panel" role="tabpanel" id="panel-process" aria-labelledby="tab-process" hidden>
          <div class="faq-item is-open" data-aos="fade-up" data-aos-delay="0" style="--n: 0">
            <h3 class="faq-q"><button type="button" id="r1-btn" aria-expanded="true" aria-controls="r1"><span>What happens after I contact you?</span><i class="bi bi-arrow-up-right faq-icon" aria-hidden="true"></i></button></h3>
            <div class="faq-a" id="r1" role="region" aria-labelledby="r1-btn"><div><p>We reply with a few questions about your goals, audience and timeline, then book a short discovery call. After that you receive a clear plan and a fixed-price quote. Every step is explained on the <a href="{{ url('process') }}">process page</a>.</p></div></div>
          </div>
          <div class="faq-item" data-aos="fade-up" data-aos-delay="50" style="--n: 1">
            <h3 class="faq-q"><button type="button" id="r2-btn" aria-expanded="false" aria-controls="r2"><span>How long does a website take?</span><i class="bi bi-arrow-up-right faq-icon" aria-hidden="true"></i></button></h3>
            <div class="faq-a" id="r2" role="region" aria-labelledby="r2-btn"><div><p>Most business websites take about 2 to 4 weeks from kickoff to launch, depending on the number of pages and features. Larger web apps are scoped and planned separately.</p></div></div>
          </div>
          <div class="faq-item" data-aos="fade-up" data-aos-delay="100" style="--n: 2">
            <h3 class="faq-q"><button type="button" id="r3-btn" aria-expanded="false" aria-controls="r3"><span>What do you need from me?</span><i class="bi bi-arrow-up-right faq-icon" aria-hidden="true"></i></button></h3>
            <div class="faq-a" id="r3" role="region" aria-labelledby="r3-btn"><div><p>Mainly your goals, brand assets such as your logo and colours, and the text and images for each page. Do not have content yet? We can guide you on what to prepare and help you shape it.</p></div></div>
          </div>
          <div class="faq-item" data-aos="fade-up" data-aos-delay="150" style="--n: 3">
            <h3 class="faq-q"><button type="button" id="r4-btn" aria-expanded="false" aria-controls="r4"><span>How will I follow progress?</span><i class="bi bi-arrow-up-right faq-icon" aria-hidden="true"></i></button></h3>
            <div class="faq-a" id="r4" role="region" aria-labelledby="r4-btn"><div><p>You get regular updates by email or WhatsApp and a preview link, so you can watch the site take shape and share feedback before anything goes live.</p></div></div>
          </div>
          <div class="faq-item" data-aos="fade-up" data-aos-delay="200" style="--n: 4">
            <h3 class="faq-q"><button type="button" id="r5-btn" aria-expanded="false" aria-controls="r5"><span>Can I ask for changes during the project?</span><i class="bi bi-arrow-up-right faq-icon" aria-hidden="true"></i></button></h3>
            <div class="faq-a" id="r5" role="region" aria-labelledby="r5-btn"><div><p>Yes. Feedback is part of the process, and reasonable revisions within the agreed scope are included. Bigger changes that affect the scope are discussed and quoted first.</p></div></div>
          </div>
          <div class="faq-item" data-aos="fade-up" data-aos-delay="250" style="--n: 5">
            <h3 class="faq-q"><button type="button" id="r6-btn" aria-expanded="false" aria-controls="r6"><span>How does launch work?</span><i class="bi bi-arrow-up-right faq-icon" aria-hidden="true"></i></button></h3>
            <div class="faq-a" id="r6" role="region" aria-labelledby="r6-btn"><div><p>Before launch we test on real phones, tablets and browsers. Then we connect your domain, go live and walk you through how everything is set up, with full ownership handed over to you.</p></div></div>
          </div>
        </div>
        <div class="faq-panel" role="tabpanel" id="panel-support" aria-labelledby="tab-support" hidden>
          <div class="faq-item is-open" data-aos="fade-up" data-aos-delay="0" style="--n: 0">
            <h3 class="faq-q"><button type="button" id="s1-btn" aria-expanded="true" aria-controls="s1"><span>Do you offer support after launch?</span><i class="bi bi-arrow-up-right faq-icon" aria-hidden="true"></i></button></h3>
            <div class="faq-a" id="s1" role="region" aria-labelledby="s1-btn"><div><p>Yes. We stay available after launch for questions, small fixes and updates, and can set up a monthly plan if you want ongoing care.</p></div></div>
          </div>
          <div class="faq-item" data-aos="fade-up" data-aos-delay="50" style="--n: 1">
            <h3 class="faq-q"><button type="button" id="s2-btn" aria-expanded="false" aria-controls="s2"><span>Can I update the content myself?</span><i class="bi bi-arrow-up-right faq-icon" aria-hidden="true"></i></button></h3>
            <div class="faq-a" id="s2" role="region" aria-labelledby="s2-btn"><div><p>Yes. Sites are built to be easy to manage, and we show you how to edit text, images and pages yourself. Where it makes sense, we add a simple admin panel.</p></div></div>
          </div>
          <div class="faq-item" data-aos="fade-up" data-aos-delay="100" style="--n: 2">
            <h3 class="faq-q"><button type="button" id="s3-btn" aria-expanded="false" aria-controls="s3"><span>What if something stops working?</span><i class="bi bi-arrow-up-right faq-icon" aria-hidden="true"></i></button></h3>
            <div class="faq-a" id="s3" role="region" aria-labelledby="s3-btn"><div><p>Message us by email or WhatsApp with what you are seeing and we will look into it quickly. We tell you what caused it and what the fix involves.</p></div></div>
          </div>
          <div class="faq-item" data-aos="fade-up" data-aos-delay="150" style="--n: 3">
            <h3 class="faq-q"><button type="button" id="s4-btn" aria-expanded="false" aria-controls="s4"><span>Do you help with hosting and domains?</span><i class="bi bi-arrow-up-right faq-icon" aria-hidden="true"></i></button></h3>
            <div class="faq-a" id="s4" role="region" aria-labelledby="s4-btn"><div><p>Yes. We can advise on hosting and domains, set them up for you and make sure everything is secure and registered in your own name.</p></div></div>
          </div>
          <div class="faq-item" data-aos="fade-up" data-aos-delay="200" style="--n: 4">
            <h3 class="faq-q"><button type="button" id="s5-btn" aria-expanded="false" aria-controls="s5"><span>Can you also handle SEO and social media?</span><i class="bi bi-arrow-up-right faq-icon" aria-hidden="true"></i></button></h3>
            <div class="faq-a" id="s5" role="region" aria-labelledby="s5-btn"><div><p>Yes. Along with development we offer SEO, from technical fixes to on-page optimisation and local search setup, and social media handling with content calendars, creatives and monthly reports. Details are on the <a href="{{ url('services') }}">services page</a>.</p></div></div>
          </div>
          <div class="faq-item" data-aos="fade-up" data-aos-delay="250" style="--n: 5">
            <h3 class="faq-q"><button type="button" id="s6-btn" aria-expanded="false" aria-controls="s6"><span>What if I am not sure what I need?</span><i class="bi bi-arrow-up-right faq-icon" aria-hidden="true"></i></button></h3>
            <div class="faq-a" id="s6" role="region" aria-labelledby="s6-btn"><div><p>That is fine. Tell us about your business and what you want to achieve on a short call, and we will suggest the simplest solution. You can <a href="{{ url('contact') }}#message">start the conversation here</a>.</p></div></div>
          </div>
        </div>
        </div>

        <div class="faq-cta" data-aos="fade-up">
          <p>Still have a question? We usually reply within one business day.</p>
          <a href="{{ url('contact') }}#message" class="faq-cta__btn">Chat to our friendly team <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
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
        "text": "We design and develop custom websites and web apps for growing businesses: business sites, landing pages, online stores, dashboards and admin panels, built with Laravel and modern front-end tools. See real examples on the work page."
      }
    },
    {
      "@@type": "Question",
      "name": "Which technologies do you use?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Mostly Laravel and PHP on the back end, with modern JavaScript, Bootstrap and clean, hand-written CSS on the front end. We pick the simplest stack that fits your project, so it stays fast and easy to maintain."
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
      "name": "Can you redesign or improve my existing website?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Yes. We review what you have, then either refresh the design, fix speed and SEO issues, or rebuild it properly. You get a clear recommendation before any work begins."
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
      "name": "Is it a fixed price or hourly?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Projects are quoted at a fixed price, so you know the total cost up front. Ongoing work such as updates, SEO or social media handling is agreed as a simple monthly plan."
      }
    },
    {
      "@@type": "Question",
      "name": "What does the quote include?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Design, development, testing on real devices and handover, with the pages and features we agreed written down clearly. Domain, hosting and paid third-party services are separate costs, and we tell you what to expect before you commit."
      }
    },
    {
      "@@type": "Question",
      "name": "Are there any hidden costs?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "No. Anything outside the agreed plan is explained and approved by you before work starts, so the final invoice always matches the quote."
      }
    },
    {
      "@@type": "Question",
      "name": "How do payments work?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "We agree the payment schedule in the quote, usually split into milestones so you pay as the project moves forward."
      }
    },
    {
      "@@type": "Question",
      "name": "Can I start small and add features later?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Yes. Many clients launch with the essentials and add pages, integrations or a CRM later. We build with clean, organised code, so growing the project does not mean starting over."
      }
    },
    {
      "@@type": "Question",
      "name": "What happens after I contact you?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "We reply with a few questions about your goals, audience and timeline, then book a short discovery call. After that you receive a clear plan and a fixed-price quote. Every step is explained on the process page."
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
      "name": "What do you need from me?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Mainly your goals, brand assets such as your logo and colours, and the text and images for each page. Do not have content yet? We can guide you on what to prepare and help you shape it."
      }
    },
    {
      "@@type": "Question",
      "name": "How will I follow progress?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "You get regular updates by email or WhatsApp and a preview link, so you can watch the site take shape and share feedback before anything goes live."
      }
    },
    {
      "@@type": "Question",
      "name": "Can I ask for changes during the project?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Yes. Feedback is part of the process, and reasonable revisions within the agreed scope are included. Bigger changes that affect the scope are discussed and quoted first."
      }
    },
    {
      "@@type": "Question",
      "name": "How does launch work?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Before launch we test on real phones, tablets and browsers. Then we connect your domain, go live and walk you through how everything is set up, with full ownership handed over to you."
      }
    },
    {
      "@@type": "Question",
      "name": "Do you offer support after launch?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Yes. We stay available after launch for questions, small fixes and updates, and can set up a monthly plan if you want ongoing care."
      }
    },
    {
      "@@type": "Question",
      "name": "Can I update the content myself?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Yes. Sites are built to be easy to manage, and we show you how to edit text, images and pages yourself. Where it makes sense, we add a simple admin panel."
      }
    },
    {
      "@@type": "Question",
      "name": "What if something stops working?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Message us by email or WhatsApp with what you are seeing and we will look into it quickly. We tell you what caused it and what the fix involves."
      }
    },
    {
      "@@type": "Question",
      "name": "Do you help with hosting and domains?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Yes. We can advise on hosting and domains, set them up for you and make sure everything is secure and registered in your own name."
      }
    },
    {
      "@@type": "Question",
      "name": "Can you also handle SEO and social media?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Yes. Along with development we offer SEO, from technical fixes to on-page optimisation and local search setup, and social media handling with content calendars, creatives and monthly reports. Details are on the services page."
      }
    },
    {
      "@@type": "Question",
      "name": "What if I am not sure what I need?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "That is fine. Tell us about your business and what you want to achieve on a short call, and we will suggest the simplest solution. You can start the conversation here."
      }
    }
  ]
}
      </script>
    </section>


    @push('scripts')
      <script src="{{ url('public/assets/js/faq.js') }}"></script>
    @endpush

@endsection
