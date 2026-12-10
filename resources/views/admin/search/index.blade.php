@extends('layouts.admin')
@section('title', 'Search results')
@section('content')
<div data-aos="fade-up">
@if(mb_strlen($q) < 2)
    <div class="card"><div class="card-body"><x-empty-state icon="bi-search" title="Type at least 2 characters" text="Search enquiries, administrators, roles, menus and pages." /></div></div>
@elseif(empty($groups))
    <div class="card"><div class="card-body"><x-empty-state icon="bi-emoji-frown" :title="'No results for “'.$q.'”'" text="Try a different keyword." /></div></div>
@else
    <p class="text-muted">Results for <strong class="text-body">“{{ $q }}”</strong></p>
    <div class="row g-3 g-xl-4">
        @foreach($groups as $g)
            <div class="col-lg-6">
                <div class="card h-100"><div class="card-header"><h5>{{ $g['title'] }}</h5><span class="badge badge-soft-secondary">{{ count($g['items']) }}</span></div>
                    <div class="card-body py-2">
                        @foreach($g['items'] as $it)
                            <a href="{{ $it['url'] }}" class="row-item text-body"><span class="row-ico sm"><i class="bi {{ $it['icon'] }}"></i></span>
                                <div class="min-w-0"><div class="fw-medium text-truncate">{{ $it['label'] }}</div><small class="text-muted text-truncate d-block">{{ $it['sub'] }}</small></div></a>
                        @endforeach
                    </div></div>
            </div>
        @endforeach
    </div>
@endif
</div>
@endsection
