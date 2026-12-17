<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Portal Laporan Santri & Wali' }} &mdash; LAZ GSC</title>

    <!-- Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />

    <style>
        body, button, input, select, textarea {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface-alt text-slate-800 antialiased min-h-screen flex flex-col selection:bg-primary-600 selection:text-white pb-16">

    <!-- Top Navigation Bar -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-2xs rounded-none">
        <div class="max-w-2xl mx-auto px-4 h-16 flex items-center justify-between">
            <div class="flex items-center space-x-2.5">
                <a href="{{ route('anak.portal') }}" class="flex items-center space-x-2">
                    <img src="{{ asset('images/logo-gsc-full.webp') }}" alt="LAZ Gerak Sedekah Cilacap" class="h-9 w-auto object-contain">
                </a>
            </div>

            <div class="flex items-center space-x-2">
                @auth
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="p-2 rounded-xl text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition text-xs font-semibold flex items-center" title="Keluar">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-1 max-w-2xl w-full mx-auto px-4 py-5 space-y-4">
        {{ $slot }}
    </main>

    <!-- Footer Copyright -->
    <footer class="mt-auto py-4 text-center text-xs text-slate-400">
        <p>&copy; {{ date('Y') }} LAZ Gerak Sedekah Cilacap &bull; Layanan Care Report Anak Asuh</p>
    </footer>

    @stack('scripts')
</body>
</html>

