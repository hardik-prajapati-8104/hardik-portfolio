{{-- SEO tags for the current page, managed in Admin → SEO Management. Expects $seo from SeoManager::forRequest(). --}}
@php($seo = array_merge($seo ?? [], \Illuminate\Support\Facades\View::shared('seoOverride', [])))
<title>{{ $seo['title'] ?? 'Hardik Prajapati | Websites made simple' }}</title>
@if(!empty($seo['description']))<meta name="description" content="{{ $seo['description'] }}">@endif
@if(!empty($seo['keywords']))<meta name="keywords" content="{{ $seo['keywords'] }}">@endif
@if(!empty($seo['robots']))<meta name="robots" content="{{ $seo['robots'] }}">@endif
@if(!empty($seo['author']))<meta name="author" content="{{ $seo['author'] }}">@endif
@if(!empty($seo['publisher']))<meta name="publisher" content="{{ $seo['publisher'] }}">@endif
@if(!empty($seo['language']))<meta http-equiv="content-language" content="{{ $seo['language'] }}">@endif
@if(!empty($seo['copyright']))<meta name="copyright" content="{{ $seo['copyright'] }}">@endif
@if(!empty($seo['canonical']))<link rel="canonical" href="{{ $seo['canonical'] }}">@endif
@foreach(($seo['hreflang'] ?? []) as $h)
<link rel="alternate" hreflang="{{ $h['lang'] }}" href="{{ $h['url'] }}">
@endforeach
@foreach(($seo['custom'] ?? []) as $m)
<meta {{ $m['type'] }}="{{ $m['key'] }}" content="{{ $m['content'] }}">
@endforeach
@if(!empty($seo['breadcrumb']))<script type="application/ld+json">{!! $seo['breadcrumb'] !!}</script>@endif
@if(!empty($seo['scripts'])){!! $seo['scripts'] !!}@endif
@foreach(app(\App\Services\AeoManager::class)->forRequest(request()) as $aeoJson)
<script type="application/ld+json">{!! $aeoJson !!}</script>
@endforeach
@foreach(app(\App\Services\GeoManager::class)->forRequest(request()) as $geoJson)
<script type="application/ld+json">{!! $geoJson !!}</script>
@endforeach
@foreach(app(\App\Services\AioManager::class)->forRequest(request()) as $aioJson)
<script type="application/ld+json">{!! $aioJson !!}</script>
@endforeach
@foreach(app(\App\Services\LlmoManager::class)->forRequest(request()) as $llmoJson)
<script type="application/ld+json">{!! $llmoJson !!}</script>
@endforeach
@foreach(app(\App\Services\SchemaManager::class)->forRequest(request()) as $schemaJson)
<script type="application/ld+json">{!! $schemaJson !!}</script>
@endforeach
@php($sxo = app(\App\Services\SxoManager::class)->forRequest(request()))
@foreach($sxo['jsonld'] as $sxoJson)
<script type="application/ld+json">{!! $sxoJson !!}</script>
@endforeach
@if($sxo['monitor'])
<script>window.__sxo={!! json_encode(['endpoint' => $sxo['endpoint'], 'path' => $sxo['path']], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};</script>
<script src="{{ url('public/assets/js/sxo-vitals.js') }}" defer></script>
@endif
