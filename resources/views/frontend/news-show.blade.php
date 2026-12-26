@extends('frontend.elements.header')

@section('content')
<link rel="stylesheet" href="{{ url('public/assets/css/news.css') }}?v={{ @filemtime(public_path('assets/css/news.css')) ?: 1 }}">
@if($news->ld_json_safe)<script type="application/ld+json">{!! $news->ld_json_safe !!}</script>@endif

<article class="news-page news-detail" id="news">
  <div class="container-fluid page-pad">
    <a class="news-back" href="{{ route('news') }}"><i class="bi bi-arrow-left" aria-hidden="true"></i> All news</a>

    <header class="news-detail__head">
      <h1 class="news-head__title" data-aos="fade-up">{{ $news->name }}</h1>
      <p class="news-detail__meta">
        @if($news->start_date)<time datetime="{{ $news->start_date->toDateString() }}">{{ $news->start_date->format('d M Y') }}</time>@endif
        @if($news->company_name)<span>{{ $news->company_name }}</span>@endif
      </p>
      @if($news->short_description)<p class="news-detail__lead">{{ $news->short_description }}</p>@endif
    </header>

    @if($news->image_url)
      <figure class="news-detail__img"><img src="{{ $news->image_url }}" alt="{{ $news->image_alt_text }}"></figure>
    @endif

    @if($news->analyst_view)
      <p class="news-detail__analyst"><strong>Analyst view:</strong> {{ $news->analyst_view }}</p>
    @endif

    {{-- sanitised with App\Support\HtmlSanitizer when it was saved in the admin --}}
    <div class="news-detail__body">{!! $news->description !!}</div>
  </div>
</article>
@endsection
