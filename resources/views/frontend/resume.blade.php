@extends('frontend.elements.header')

@section('content')

  @php
    // Your resume PDF lives in public/assets/resume/ . Change the file name here if yours is different.
    $resumeFile = 'Hardik-Prajapati-Resume.pdf';
    $resumePath = 'assets/resume/' . $resumeFile;
    $hasResume  = file_exists(public_path($resumePath));
    $resumeUrl  = url('public/' . $resumePath) . ($hasResume ? '?v=' . filemtime(public_path($resumePath)) : '');
  @endphp

  <link href="{{ url('public/assets/css/resume.css') }}" rel="stylesheet">

    <!-- ========== RESUME HERO: background image, text on the left ========== -->
  <section class="rh" aria-labelledby="resumeHeroTitle">
    <div class="rh__bg" aria-hidden="true"></div>
    <div class="container-fluid page-pad rh__wrap">
      <div class="rh__copy">
        <h1 class="rh__title" id="resumeHeroTitle" data-aos="fade-right" data-aos-duration="1000">
          Hi, I&rsquo;m <b>Hardik Prajapati</b>,<br>
          a freelance web developer building <b>fast, reliable websites</b> for growing businesses
        </h1>
        <div class="rh__actions" data-aos="fade-up" data-aos-delay="250">
          @if ($hasResume)
            <a class="rh__btn" href="{{ $resumeUrl }}" download="{{ $resumeFile }}"><i class="bi bi-download" aria-hidden="true"></i> Download Resume</a>
          @else
            <a class="rh__btn" href="#resume">View Resume</a>
          @endif
          <a class="rh__link" href="#resume">View online <i class="bi bi-arrow-down" aria-hidden="true"></i></a>
        </div>
      </div>
    </div>
  </section>

    <!-- ========== FEATURE BELT: overlaps the bottom of the hero, transparent glass ========== -->
  <div class="rb">
    <div class="container-fluid page-pad">
      <div class="rb__wrap" data-aos="fade-up" data-aos-delay="300" data-aos-duration="900">
        <ul class="rb__belt">
          <li data-aos="fade-up" data-aos-delay="450"><i class="bi bi-graph-up-arrow" aria-hidden="true"></i><span>Custom Laravel<br>Development</span></li>
          <li data-aos="fade-up" data-aos-delay="550"><i class="bi bi-phone" aria-hidden="true"></i><span>Responsive<br>Design</span></li>
          <li data-aos="fade-up" data-aos-delay="650"><i class="bi bi-speedometer2" aria-hidden="true"></i><span>Fast Loading<br>Performance</span></li>
          <li data-aos="fade-up" data-aos-delay="750"><i class="bi bi-telephone-outbound" aria-hidden="true"></i><span>Ongoing<br>Support</span></li>
        </ul>
        <span class="rb__shape rb__shape--a" aria-hidden="true"></span>
        <span class="rb__shape rb__shape--b" aria-hidden="true"></span>
        <span class="rb__shape rb__shape--c" aria-hidden="true"></span>
      </div>
    </div>
  </div>
  
  <!-- ========== RESUME PAGE ========== -->
  <section class="rs" id="resume" aria-labelledby="resumeTitle">
    <div class="container">

      <!-- Heading above the resume frame -->
      <header class="rs__heading">
        <h2 class="rs__h2" id="resumeTitle" data-aos="fade-up" data-aos-delay="80">My Professional <span>Resume</span></h2>
        <p class="rs__sub" data-aos="fade-up" data-aos-delay="220">A quick look at my background, skills and experience. Read it online below or download a copy to keep.</p>
      </header>

      <!-- PDF viewer (desktop / tablet) -->
      <div class="rs__paper" data-aos="fade-up" data-aos-delay="320" data-aos-duration="1000">
        <div class="rs__bar">
          <span class="rs__dots" aria-hidden="true"><i></i><i></i><i></i></span>
          <span class="rs__file"><i class="bi bi-file-earmark-pdf" aria-hidden="true"></i> {{ $resumeFile }}</span>
          @if ($hasResume)
            <a class="rs__mini" href="{{ $resumeUrl }}" download="{{ $resumeFile }}" aria-label="Download resume"><i class="bi bi-download" aria-hidden="true"></i></a>
          @else
            <span class="rs__mini is-disabled" aria-hidden="true"><i class="bi bi-download"></i></span>
          @endif
        </div>

        <div class="rs__stage">
          @if ($hasResume)
            <iframe class="rs__frame" src="{{ $resumeUrl }}#view=FitH&navpanes=0" title="Resume PDF preview" loading="lazy"></iframe>

            <!-- shown instead of the viewer on phones, where PDFs do not preview inside a page -->
            <div class="rs__mobile">
              <span class="rs__mobile-icon" aria-hidden="true"><i class="bi bi-file-earmark-pdf"></i></span>
              <h2>Resume (PDF)</h2>
              <p>Tap below to read it or save a copy to your phone.</p>
              <div class="rs__actions">
                <a class="rs__btn rs__btn--dark" href="{{ $resumeUrl }}" download="{{ $resumeFile }}"><i class="bi bi-download" aria-hidden="true"></i> Download</a>
                <a class="rs__btn rs__btn--ghost" href="{{ $resumeUrl }}" target="_blank" rel="noopener"><i class="bi bi-eye" aria-hidden="true"></i> View</a>
              </div>
            </div>
          @else
            <div class="rs__empty">
              <span class="rs__mobile-icon" aria-hidden="true"><i class="bi bi-file-earmark-arrow-up"></i></span>
              <h2>Resume PDF not added yet</h2>
              <p>Save your PDF as <b>public/assets/resume/{{ $resumeFile }}</b> and refresh this page.</p>
            </div>
          @endif
        </div>
      </div>

      <p class="rs__note" data-aos="fade-up">
        Prefer to talk? <a href="{{ url('contact') }}#message">Get in touch</a> and I will reply within one business day.
      </p>

    </div>
  </section>

  @include('frontend.elements.faq-section')

@endsection
