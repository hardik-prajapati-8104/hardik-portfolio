@extends('frontend.elements.header')

@section('content')


  <!-- ========== BLOG HERO: dark band, title, category filters ========== -->
  <section class="bl-hero" aria-labelledby="blogTitle">
    <div class="container">
      <div class="bl-hero__inner">
        <p class="bl-hero__tag" data-aos="fade-down"><i class="bi bi-journal-richtext" aria-hidden="true"></i> Insights
          &amp; Articles</p>
        <h1 class="bl-hero__title" id="blogTitle" data-aos="fade-up" data-aos-delay="60"><span>Our Blog</span></h1>
        <p class="bl-hero__lead" data-aos="fade-up" data-aos-delay="140">
          Practical tips on Laravel, web design, performance and SEO, written to help you build faster,
          better and more profitable websites.
        </p>

        <!-- Search bar: works together with the topic chips and the pagination (public/assets/js/blog.js) -->
        <form class="bl-search" id="blSearch" role="search" action="{{ url('blog') }}" method="get" novalidate
          data-aos="fade-up" data-aos-delay="190">
          <label class="visually-hidden" for="blSearchInput">Search articles</label>
          <i class="bi bi-search bl-search__icon" aria-hidden="true"></i>
          <input class="bl-search__input" id="blSearchInput" name="q" type="search" placeholder="Search articles, e.g. Laravel, SEO&hellip;"
            autocomplete="off" autocapitalize="off" spellcheck="false" enterkeyhint="search" maxlength="80">
          <button class="bl-search__clear" id="blSearchClear" type="button" aria-label="Clear search" hidden><i class="bi bi-x-lg" aria-hidden="true"></i></button>
          <span class="bl-search__count" id="blCount" hidden></span>
          <button class="bl-search__btn" type="submit" aria-label="Search">
            <i class="bi bi-search" aria-hidden="true"></i><span class="bl-search__btn-text">Search</span>
          </button>
        </form>
        <p class="visually-hidden" id="blStatus" role="status" aria-live="polite"></p>

        <div class="bl-filters" role="group" aria-label="Filter articles by topic" data-aos="fade-up"
          data-aos-delay="220">
          <button type="button" class="bl-chip is-active" data-bl-filter="all" aria-pressed="true">All</button>
          <button type="button" class="bl-chip" data-bl-filter="laravel" aria-pressed="false">Laravel</button>
          <button type="button" class="bl-chip" data-bl-filter="web-design" aria-pressed="false">Web Design</button>
          <button type="button" class="bl-chip" data-bl-filter="development" aria-pressed="false">Development</button>
          <button type="button" class="bl-chip" data-bl-filter="seo" aria-pressed="false">SEO</button>
          <button type="button" class="bl-chip" data-bl-filter="performance" aria-pressed="false">Performance</button>
        </div>
      </div>
    </div>
  </section>

  <!-- ========== BLOG CARDS: image overlaps the top of each card ========== -->
  <section class="bl-list" aria-label="Latest articles">
    <div class="container">
      <div class="bl-grid" id="blGrid">

        <div class="bl-item" data-cat="performance" data-aos="fade-up" data-aos-delay="0">
          <article class="bl-card">
            <figure class="bl-card__media">
              <img
                src="{{ url('public/assets/img/blog/speed.webp') }}"
                alt="Speed gauge showing a fast website" width="1200" height="632" loading="lazy">
              <span class="bl-card__cat">Performance</span>
            </figure>
            <time class="bl-card__date" datetime="2026-12-06">December 6, 2026</time>
            <h2 class="bl-card__title"><a href="#">How to Speed Up Your Laravel Application: 10 Practical Tips</a></h2>
            <p class="bl-card__text">Learn how caching, query tuning, queues and asset optimisation can cut load times, so
              your Laravel site feels fast for every visitor and ranks better too.</p>
            <span class="bl-card__more" aria-hidden="true">
              <svg class="bl-card__more-arrow" viewBox="0 0 38 12" focusable="false"><path d="M0 6h36M31 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
              <span class="bl-card__more-label">Read article</span>
            </span>
          </article>
        </div>

        <div class="bl-item" data-cat="web-design" data-aos="fade-up" data-aos-delay="120">
          <article class="bl-card">
            <figure class="bl-card__media">
              <img
                src="{{ url('public/assets/img/blog/responsive.webp') }}"
                alt="Website shown on desktop, tablet and phone" width="1200" height="632" loading="lazy">
              <span class="bl-card__cat">Web Design</span>
            </figure>
            <time class="bl-card__date" datetime="2026-12-01">December 1, 2026</time>
            <h2 class="bl-card__title"><a href="#">Responsive Web Design in 2027: A Mobile-First Checklist</a></h2>
            <p class="bl-card__text">A simple checklist for building layouts that look sharp on phones, tablets and
              desktops, from flexible grids and fluid type to touch-friendly buttons.</p>
            <span class="bl-card__more" aria-hidden="true">
              <svg class="bl-card__more-arrow" viewBox="0 0 38 12" focusable="false"><path d="M0 6h36M31 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
              <span class="bl-card__more-label">Read article</span>
            </span>
          </article>
        </div>

        <div class="bl-item" data-cat="development" data-aos="fade-up" data-aos-delay="240">
          <article class="bl-card">
            <figure class="bl-card__media">
              <img
                src="{{ url('public/assets/img/blog/framework.webp') }}"
                alt="Code brackets illustration" width="1200" height="632" loading="lazy">
              <span class="bl-card__cat">Development</span>
            </figure>
            <time class="bl-card__date" datetime="2026-11-26">November 26, 2026</time>
            <h2 class="bl-card__title"><a href="#">How to Choose the Right Framework for Your Web Project</a></h2>
            <p class="bl-card__text">Compare Laravel, WordPress and front-end frameworks by cost, speed and long-term
              maintenance, so you pick a stack that fits your business and budget.</p>
            <span class="bl-card__more" aria-hidden="true">
              <svg class="bl-card__more-arrow" viewBox="0 0 38 12" focusable="false"><path d="M0 6h36M31 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
              <span class="bl-card__more-label">Read article</span>
            </span>
          </article>
        </div>

        <div class="bl-item" data-cat="seo" data-aos="fade-up" data-aos-delay="0">
          <article class="bl-card">
            <figure class="bl-card__media">
              <img
                src="{{ url('public/assets/img/blog/seo.webp') }}"
                alt="Magnifying glass over a growth chart" width="1200" height="632" loading="lazy">
              <span class="bl-card__cat">SEO</span>
            </figure>
            <time class="bl-card__date" datetime="2026-11-18">November 18, 2026</time>
            <h2 class="bl-card__title"><a href="#">On-Page SEO Basics Every Business Website Should Get Right</a></h2>
            <p class="bl-card__text">Titles, headings, page speed, internal links and clean URLs: the essential on-page
              basics that help search engines understand and rank your pages.</p>
            <span class="bl-card__more" aria-hidden="true">
              <svg class="bl-card__more-arrow" viewBox="0 0 38 12" focusable="false"><path d="M0 6h36M31 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
              <span class="bl-card__more-label">Read article</span>
            </span>
          </article>
        </div>

        <div class="bl-item" data-cat="laravel" data-aos="fade-up" data-aos-delay="120">
          <article class="bl-card">
            <figure class="bl-card__media">
              <img
                src="{{ url('public/assets/img/blog/api.webp') }}"
                alt="Connected API nodes illustration" width="1200" height="632" loading="lazy">
              <span class="bl-card__cat">Laravel</span>
            </figure>
            <time class="bl-card__date" datetime="2026-11-10">November 10, 2026</time>
            <h2 class="bl-card__title"><a href="#">Building a Secure REST API with Laravel: Where to Start</a></h2>
            <p class="bl-card__text">A beginner-friendly walkthrough of routes, resources, validation and token
              authentication for building a clean and secure Laravel API.</p>
            <span class="bl-card__more" aria-hidden="true">
              <svg class="bl-card__more-arrow" viewBox="0 0 38 12" focusable="false"><path d="M0 6h36M31 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
              <span class="bl-card__more-label">Read article</span>
            </span>
          </article>
        </div>

        <div class="bl-item" data-cat="laravel" data-aos="fade-up" data-aos-delay="240">
          <article class="bl-card">
            <figure class="bl-card__media">
              <img
                src="{{ url('public/assets/img/blog/database.webp') }}"
                alt="Database stack illustration" width="1200" height="632" loading="lazy">
              <span class="bl-card__cat">Laravel</span>
            </figure>
            <time class="bl-card__date" datetime="2026-11-03">November 3, 2026</time>
            <h2 class="bl-card__title"><a href="#">Eloquent Relationships Explained with Real Project Examples</a></h2>
            <p class="bl-card__text">Understand one-to-many, many-to-many and has-many-through relationships with simple
              examples taken from real business websites and dashboards.</p>
            <span class="bl-card__more" aria-hidden="true">
              <svg class="bl-card__more-arrow" viewBox="0 0 38 12" focusable="false"><path d="M0 6h36M31 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
              <span class="bl-card__more-label">Read article</span>
            </span>
          </article>
        </div>

        
      </div>

      <!-- Pagination (6 blogs per page) - built by public/assets/js/blog.js -->
      <nav class="bl-pager" id="blPager" aria-label="Blog pagination">
        <ul class="pagination bl-pagination"></ul>
      </nav>

      <p class="bl-empty" id="blEmpty" hidden>No articles in this topic yet. Please check back soon.</p>
    </div>
  </section>


@endsection
