{{-- Banners for one page, managed in Admin → Banners.   Usage:  @include('frontend.elements.banners', ['type' => 'home'])
     type: home | about | services | work | blog | contact. Prints nothing when there is no active banner. --}}
@php($banners = \App\Models\Banner::active()->forType($type ?? 'home')->with('news')->get())
@if($banners->isNotEmpty())
<link rel="stylesheet" href="{{ url('public/assets/css/news.css') }}?v={{ @filemtime(public_path('assets/css/news.css')) ?: 1 }}">
<section class="site-banners" aria-label="Banners">
  @foreach($banners as $b)
    @php($href = $b->href)
    <div class="site-banner"@if($b->is_animate && $b->animate_name) data-aos="{{ $b->animate_name }}"@endif>
      @if($href && $b->event_action === 'click_image')<a class="site-banner__link" href="{{ $href }}" aria-label="{{ $b->name }}">@endif
        <img class="site-banner__img" src="{{ $b->image_url }}" alt="{{ $b->name }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
      @if($href && $b->event_action === 'click_image')</a>@endif
      @if($href && $b->event_action !== 'click_image')
        <a class="site-banner__btn" href="{{ $href }}">{{ $b->is_news ? 'Read More' : ($b->event_action === 'register' ? 'Register' : 'Learn more') }}</a>
      @endif
    </div>
  @endforeach
</section>
@endif
