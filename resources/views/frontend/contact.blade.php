@extends('frontend.elements.header')

@section('needs_phone', '1')

@section('content')

  @php
    // Change these once: used by the contact chips on this page.
    $contactEmail   = 'hello@example.com';
    $contactWhatsapp = '919173307640';
    $contactPhone    = '+919173307640';
    $contactPhoneTxt = '+91 91733 07640';
    // Social profiles: replace each '#' with the real profile URL (rows with '#' still render).
    $socials = [
      ['LinkedIn',  'bi-linkedin',    '#'],
      ['GitHub',    'bi-github',      '#'],
      ['Instagram', 'bi-instagram',   '#'],
      ['Facebook',  'bi-facebook',    '#'],
      ['X',         'bi-twitter-x',   '#'],
      ['YouTube',   'bi-youtube',     '#'],
    ];
  @endphp

  <!-- ========== CONTACT: dark header band + form card that overlaps into the white area ========== -->
  <section class="cx" id="message" aria-labelledby="cxHeading">
    <div class="container page-pad position-relative">
      <div class="cx__grid">

        <!-- left column -->
        <div class="cx__left">
          <div class="cx__intro">
            <div>
              <h1 class="cx__title" id="cxHeading" data-aos="fade-up"><span>Contact Us</span></h1>
              <p class="cx__lead" data-aos="fade-up" data-aos-delay="80">Tell me about your project and I will get back to you within 1 business day. From a fast business website to a custom web app, let&rsquo;s turn your idea into something that works and grows with you.</p>
            </div>
            <div class="cx__stat d-none" data-aos="fade-up" data-aos-delay="160">
              <b>1 day</b>
              <span>Typical reply time, plus a free first consultation and a clear, fixed-price quote</span>
            </div>
          </div>

          <div class="cx__reach" data-aos="fade-up" data-aos-delay="120">
            <h2>Let&rsquo;s Start a Conversation</h2>
            <ul class="cx-lines">
              <li><a class="cx-line" href="mailto:{{ $contactEmail }}">
                <span class="cx-line__ico"><i class="bi bi-envelope-fill" aria-hidden="true"></i></span>
                <span class="cx-line__txt"><small>Email me</small><b>{{ $contactEmail }}</b></span>
               </a></li>
              <li><a class="cx-line" href="tel:{{ $contactPhone }}">
                <span class="cx-line__ico"><i class="bi bi-telephone-fill" aria-hidden="true"></i></span>
                <span class="cx-line__txt"><small>Call me</small><b>{{ $contactPhoneTxt }}</b></span>
               </a></li>
              <li><a class="cx-line" href="https://wa.me/{{ $contactWhatsapp }}" target="_blank" rel="noopener">
                <span class="cx-line__ico"><i class="bi bi-whatsapp" aria-hidden="true"></i></span>
                <span class="cx-line__txt"><small>WhatsApp</small><b>Chat on WhatsApp</b></span>
               </a></li>
            </ul>

            <div class="cx-social">
              <span class="cx-social__label">Follow me</span>
              <ul class="cx-social__list" aria-label="Social links">
                @foreach ($socials as [$label, $icon, $url])
                  <li><a href="{{ $url }}" aria-label="{{ $label }}" title="{{ $label }}" @if($url !== '#') target="_blank" rel="noopener" @endif><i class="bi {{ $icon }}" aria-hidden="true"></i></a></li>
                @endforeach
              </ul>
            </div>
          </div>
        </div>

        <!-- right column: the form card -->
        <div class="cx-card" id="cxCard" data-aos="fade-up" data-aos-delay="100">

          <div class="cx-head" id="cxHead">
            <h2>Start your project</h2>
          </div>

          <div class="cx-body">

            <form class="cx-form" id="cxForm" action="{{ route('contact.send') }}" method="post" enctype="multipart/form-data" novalidate>
              @csrf
              <input type="text" name="website" class="cx-trap" tabindex="-1" autocomplete="off" aria-hidden="true">

              <div class="cx-field">
                <input type="text" name="name" placeholder="Your Name*" aria-label="Your name" required minlength="2" maxlength="100" autocomplete="name">
              </div>
              <div class="cx-field">
                <input type="email" name="email" placeholder="Email Address*" aria-label="Email address" required maxlength="150" autocomplete="email">
              </div>
              <div class="cx-field cx-field--tel">
                <input type="tel" name="phone" id="cxPhone" placeholder="Phone / WhatsApp Number*" aria-label="Phone or WhatsApp number" required inputmode="tel" autocomplete="tel-national" maxlength="20">
                <input type="hidden" name="phone_code" id="cxPhoneCode" value="+91">
              </div>

              <div class="cx-row">
                <div class="cx-field">
                  <input type="text" name="company" placeholder="Company / Business Name" aria-label="Company or business name" maxlength="120" autocomplete="organization">
                </div>
                <div class="cx-field">
                  <input type="text" name="current_site" placeholder="Current Website (if any)" aria-label="Current website" maxlength="200" inputmode="url" autocomplete="url">
                </div>
              </div>

              <div class="cx-field cx-field--select">
                <select name="project_type" aria-label="Type of project" required>
                  <option value="">What do you need?*</option>
                  <option>New business website</option>
                  <option>Website redesign</option>
                  <option>Landing page</option>
                  <option>Web application / CRM / dashboard</option>
                  <option>E-commerce store (WooCommerce / Shopify)</option>
                  <option>WordPress website</option>
                  <option>Laravel / custom development</option>
                  <option>SEO &amp; speed optimisation</option>
                  <option>Maintenance &amp; support</option>
                  <option>Something else</option>
                </select>
              </div>

              <div class="cx-row">
                <div class="cx-field cx-field--select">
                  <select name="budget" aria-label="Project budget">
                    <option value="">Project Budget</option>
                    <option>Under &#8377;25,000</option>
                    <option>&#8377;25,000 &ndash; &#8377;75,000</option>
                    <option>&#8377;75,000 &ndash; &#8377;1,50,000</option>
                    <option>&#8377;1,50,000+</option>
                    <option>Not sure yet</option>
                  </select>
                </div>
                <div class="cx-field cx-field--select">
                  <select name="timeline" aria-label="Timeline">
                    <option value="">Timeline</option>
                    <option>As soon as possible</option>
                    <option>Within 1 month</option>
                    <option>1 &ndash; 3 months</option>
                    <option>Flexible</option>
                  </select>
                </div>
              </div>

              <div class="cx-field">
                <textarea name="message" rows="4" placeholder="Tell me about your project: goals, pages or features, and any sites you like*" aria-label="Project requirements" required minlength="10" maxlength="2000"></textarea>
              </div>

              <div class="cx-row">
                <div class="cx-field cx-field--select">
                  <select name="contact_method" aria-label="Preferred way to reach you">
                    <option value="">Preferred Contact</option>
                    <option>Email</option>
                    <option>WhatsApp</option>
                    <option>Phone call</option>
                  </select>
                </div>
                <div class="cx-field">
                  <label class="cx-file">
                    <input type="file" name="attachment" accept=".pdf,.doc,.docx,.png,.jpg,.jpeg,.txt">
                    <i class="bi bi-paperclip" aria-hidden="true"></i><span data-file-label>Attach Brief</span>
                  </label>
                </div>
              </div>

              <div class="cx-field cx-check">
                <label><input type="checkbox" name="consent" value="1" required><span>I consent to the processing of my personal data so you can reply to my enquiry. <b aria-hidden="true">*</b></span></label>
              </div>
              <div class="cx-field cx-check">
                <label><input type="checkbox" name="nda" value="1"><span>I would like to sign a Non-Disclosure Agreement (NDA) before sharing details.</span></label>
              </div>

              <p class="cx-status" role="status" aria-live="polite"></p>

              <button type="submit" class="cx-submit">
                <svg class="cx-submit__arrow" viewBox="0 0 38 12" aria-hidden="true" focusable="false"><path d="M0 6h36M31 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span class="cx-submit__spin spinner-border spinner-border-sm" aria-hidden="true"></span>
                <span class="cx-submit__label">Submit</span>
              </button>
            </form>

            <!-- success state -->
            <div class="cx-done" id="cxDone" hidden tabindex="-1">
              <span class="cx-done__icon"><i class="bi bi-check-lg" aria-hidden="true"></i></span>
              <h3>Thank you, <span id="cxDoneName">friend</span>!</h3>
              <p id="cxDoneText">Your message has been sent.</p>
              <button type="button" class="cx-done__again" id="cxAgain">Send another message</button>
            </div>

          </div>
        </div>

      </div>
    </div>
  </section>

    <!-- ========== MAP (change the q= value to your address) ========== -->
    <section class="container-fluid page-pad" id="map" data-aos="zoom-in-up">
      <iframe class="map" title="Our location" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
        src="https://www.google.com/maps?q=Ahmedabad,Gujarat&output=embed"></iframe>
    </section>

{{-- contact-page.js is already loaded once by the layout (header.blade.php), after intl-tel-input.
     Do not push it again here: a second copy would build a second phone widget and send the form twice. --}}

@endsection