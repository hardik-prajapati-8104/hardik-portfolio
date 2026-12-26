@extends('frontend.elements.header')

@section('content')
<link rel="stylesheet" href="{{ url('public/assets/css/news.css') }}?v={{ @filemtime(public_path('assets/css/news.css')) ?: 1 }}">

<section class="news-page" id="news">
  <div class="container-fluid page-pad">
    <header class="news-head">
      <h1 class="news-head__title" data-aos="fade-up">News</h1>
      <p class="news-head__lead" data-aos="fade-up" data-aos-delay="100">Latest news and updates.</p>
    </header>

    @if($items->isEmpty())
      <p class="news-empty">No news yet. Please check back soon.</p>
    @else
      <div class="news-grid">
        @foreach($items as $n)
          <article class="news-card" data-aos="fade-up">
            <a class="news-card__media" href="{{ route('news.show', $n->slug) }}" tabindex="-1" aria-hidden="true">
              @if($n->image_url)<img src="{{ $n->image_url }}" alt="" loading="lazy">@else<span class="news-card__ph"><i class="bi bi-newspaper"></i></span>@endif
            </a>
            <div class="news-card__body">
              @if($n->start_date)<time class="news-card__date" datetime="{{ $n->start_date->toDateString() }}">{{ $n->start_date->format('d M Y') }}</time>@endif
              <h2 class="news-card__title"><a href="{{ route('news.show', $n->slug) }}">{{ $n->name }}</a></h2>
              @if($n->company_name)<p class="news-card__company">{{ $n->company_name }}</p>@endif
              @if($n->short_description)<p class="news-card__text">{{ \Illuminate\Support\Str::limit($n->short_description, 140) }}</p>@endif
              <a class="news-card__more" href="{{ route('news.show', $n->slug) }}">Read more <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
            </div>
          </article>
        @endforeach
      </div>
      <div class="news-pager">{{ $items->links() }}</div>
    @endif
  </div>
</section>
@endsection
