<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'LAZ GSC') }} &mdash; Masuk Sistem</title>

        <!-- Fonts: Plus Jakarta Sans (Resmi Design System) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />

        <style>
            body, button, input, select, textarea {
                font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            }
        </style>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-800 antialiased bg-surface-alt min-h-screen selection:bg-primary-600 selection:text-white">
        <div class="min-h-screen flex flex-col justify-center items-center py-10 px-4 sm:px-6">
            <div class="w-full sm:max-w-md bg-white border border-slate-200 rounded shadow-xs p-6 sm:p-8">
                {{ $slot }}
            </div>

            <p class="mt-6 text-center text-xs text-slate-400 font-medium">
                &copy; {{ date('Y') }} LAZ Gerak Sedekah Cilacap. Seluruh hak cipta dilindungi.
            </p>
        </div>
    </body>
</html>

