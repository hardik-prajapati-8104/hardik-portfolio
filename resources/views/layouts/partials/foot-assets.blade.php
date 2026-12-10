{{-- Admin JS (end of <body>). Chart.js / Sortable are lazy-loaded by admin.js only on the pages that need them. --}}
@php
    $asset = fn (string $path): string => url('public/assets/backend/'.$path).'?v='.(@filemtime(public_path('assets/backend/'.$path)) ?: 1);
@endphp
<script src="{{ $asset('lib/bootstrap.bundle.min.js') }}"></script>
<script src="{{ $asset('lib/aos.js') }}"></script>
<script src="{{ $asset('lib/sweetalert2.min.js') }}"></script>
<script src="{{ $asset('js/admin.js') }}"></script>
