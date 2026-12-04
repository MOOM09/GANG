@props(['interactive' => true])

@if ($interactive)
    <script src="{{ asset('assets/js/gang-theme.js') }}"></script>
@endif
<link rel="stylesheet" href="{{ asset('assets/css/gang-theme.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/gang-password-toggle.css') }}">
<script defer src="{{ asset('assets/js/gang-password-toggle.js') }}"></script>
{{-- GANG RTL and currency presentation --}}
<link rel="stylesheet" href="{{ asset('assets/css/gang-rtl-price.css') }}?v=1">
<script defer src="{{ asset('assets/js/gang-rtl-price.js') }}?v=1"></script>
