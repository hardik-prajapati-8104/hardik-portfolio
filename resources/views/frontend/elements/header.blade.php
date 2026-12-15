@php($seo = app(\App\Services\SeoManager::class)->forRequest(request()))<!doctype html>

<html lang="{{ $seo['language'] ?? 'en' }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  @include('frontend.elements.seo')

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Gloock&family=Inter+Tight:wght@500;600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

   <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&family=Merienda:wght@300..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Merienda:wght@300..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">

  <link href="{{ url('public/assets/files/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ url('public/assets/files/bootstrap-icons.min.css') }}" rel="stylesheet">
  <link href="{{ url('public/assets/files/aos.css') }}" rel="stylesheet">
  <link href="{{ url('public/assets/css/style.css') }}" rel="stylesheet">
  <link href="{{ url('public/assets/css/home.css') }}" rel="stylesheet">
  <link href="{{ url('public/assets/css/home-slider.css') }}" rel="stylesheet">
  <link href="{{ url('public/assets/css/about.css') }}" rel="stylesheet">
  <link href="{{ url('public/assets/css/contact.css') }}" rel="stylesheet">
  <link href="{{ url('public/assets/css/process.css') }}" rel="stylesheet">
  <link href="{{ url('public/assets/css/work.css') }}" rel="stylesheet">
  <link href="{{ url('public/assets/css/experience.css') }}" rel="stylesheet">
  <link href="{{ url('public/assets/css/services.css') }}" rel="stylesheet">
  <link href="{{ url('public/assets/css/services-list.css') }}" rel="stylesheet">
  <link href="{{ url('public/assets/css/footer.css') }}" rel="stylesheet">
  <link href="{{ url('public/assets/css/faq.css') }}" rel="stylesheet">
  <link href="{{ url('public/assets/css/blog.css') }}" rel="stylesheet">
  <link rel="stylesheet" href="{{ url('public/assets/css/services-list.css') }}">

  @hasSection('needs_phone')
    <link href="{{ url('public/assets/files/intl-tel-input/css/intlTelInput.min.css') }}" rel="stylesheet">
  @endif 
</head>
<body>

    @include('frontend.elements.header-menu')

    <main>

        @yield('content')

    </main>

    @include('frontend.elements.footer')

    <script src="{{ url('public/assets/files/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ url('public/assets/files/aos.js') }}"></script>
    <script src="{{ url('public/assets/js/main.js') }}"></script>
    <script src="{{ url('public/assets/js/home.js') }}"></script> 
    <script src="{{ url('public/assets/js/home-slider.js') }}"></script>
    <script src="{{ url('public/assets/js/about.js') }}"></script>
    <script src="{{ url('public/assets/js/contact.js') }}"></script>
    <script src="{{ url('public/assets/js/process.js') }}"></script>
    <script src="{{ url('public/assets/js/hero.js') }}"></script>
    <script src="{{ url('public/assets/js/blog.js') }}"></script>
    <script src="{{ url('public/assets/js/typing.js') }}"></script>
    @hasSection('needs_phone')
      <script src="{{ url('public/assets/files/intl-tel-input/js/intlTelInputWithUtils.min.js') }}"></script>
    @endif
    <script src="{{ url('public/assets/js/contact-page.js') }}"></script>


    @stack('scripts')
   
</body>

</html>
