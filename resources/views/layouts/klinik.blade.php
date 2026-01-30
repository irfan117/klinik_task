<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'KlinikPro' }} - {{ config('app.name', 'KlinikPro') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="antialiased bg-gray-50">
    <div class="min-h-screen">

        {{-- ============================================ --}}
        {{-- ZONA 1: NAVBAR (ATAS - FIXED) --}}
        {{-- ============================================ --}}
        @include('layouts.partials.navbar')

        {{-- ============================================ --}}
        {{-- ZONA 2: SIDEBAR (KIRI - FIXED) --}}
        {{-- ============================================ --}}
        @include('layouts.partials.sidebar')

        {{-- ============================================ --}}
        {{-- ZONA 3: KONTEN (TENGAH - SCROLLABLE) --}}
        {{-- ============================================ --}}
        <main class="sm:ml-64 pt-16">
            {{-- Wrapper untuk spacing & breathing room --}}
            <div class="p-6">

                {{-- Page Header --}}
                @isset($header)
                    <div class="mb-6">
                        <h1 class="text-2xl font-bold text-gray-900">{{ $header }}</h1>
                    </div>
                @endisset

                {{-- Page Content --}}
                <div class="space-y-6">
                    {{ $slot }}
                </div>

            </div>
        </main>

    </div>
</body>

</html>