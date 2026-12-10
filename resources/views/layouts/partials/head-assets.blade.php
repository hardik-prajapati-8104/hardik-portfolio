{{--
    Admin CSS, in the correct order: vendor first, theme LAST so the theme always wins.
    Everything is served locally from public/assets/backend (no build step, no CDN).
--}}
@php
    $asset = fn (string $path): string => url('public/assets/backend/'.$path).'?v='.(@filemtime(public_path('assets/backend/'.$path)) ?: 1);
@endphp
<link rel="stylesheet" href="{{ $asset('lib/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ $asset('lib/bootstrap-icons/bootstrap-icons.min.css') }}">
<link rel="stylesheet" href="{{ $asset('lib/aos.css') }}">
<link rel="stylesheet" href="{{ $asset('lib/sweetalert2.min.css') }}">
<link rel="stylesheet" href="{{ $asset('css/admin.css') }}">
