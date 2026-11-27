{{-- Shared <head> contents + window.FD bootstrap for all layouts. --}}
<meta charset="UTF-8" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.webmanifest" />
<meta name="theme-color" content="#465fff" />
<title>{{ isset($pageTitle) && $pageTitle ? $pageTitle . ' — ' : '' }}Food Truck — Cardápio & Pedidos</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
    // Canonical mock data shared with the Alpine stores (mirrors foodtruck/react src/data + stores).
    window.FD = {
        categories: @json(\App\Support\FdData::categories()),
        menu: @json(\App\Support\FdData::menu()),
        orders: @json(\App\Support\FdData::orders()),
        stops: @json(\App\Support\FdData::stops()),
        statusMeta: @json(\App\Support\FdData::statusMeta()),
        topItems: @json(\App\Support\FdData::topItems()),
        hourSeries: @json(\App\Support\FdData::hourSeries()),
        user: @json(session('user')),
    };
</script>
@stack('head')
