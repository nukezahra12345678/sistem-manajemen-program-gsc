<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel GSC') }}</title>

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

        <script>
            window.autoFilter = function(targetSelector = '#table-container') {
                return {
                    loading: false,
                    filter() {
                        const form = this.$el.tagName === 'FORM' ? this.$el : this.$el.closest('form');
                        if (!form) return;

                        this.loading = true;
                        const targetEl = document.querySelector(targetSelector);
                        if (targetEl) {
                            targetEl.style.opacity = '0.55';
                            targetEl.style.transition = 'opacity 0.15s ease';
                        }

                        const formData = new FormData(form);
                        const cleanParams = new URLSearchParams();
                        for (const [key, value] of formData.entries()) {
                            if (value !== '' && value !== null) {
                                cleanParams.append(key, value);
                            }
                        }

                        const baseUrl = form.getAttribute('action') || window.location.pathname;
                        const queryString = cleanParams.toString();
                        const targetUrl = queryString ? `${baseUrl}?${queryString}` : baseUrl;

                        fetch(targetUrl, {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(res => res.text())
                        .then(html => {
                            const parser = new DOMParser();
                            const doc = parser.parseFromString(html, 'text/html');
                            const newTarget = doc.querySelector(targetSelector);
                            if (newTarget && targetEl) {
                                targetEl.innerHTML = newTarget.innerHTML;
                            }
                            window.history.replaceState({}, '', targetUrl);
                        })
                        .catch(() => {
                            form.submit();
                        })
                        .finally(() => {
                            this.loading = false;
                            if (targetEl) {
                                targetEl.style.opacity = '1';
                            }
                        });
                    }
                };
            };
        </script>
    </head>
    <body class="h-full font-sans antialiased bg-surface-alt text-slate-800 selection:bg-primary-600 selection:text-white">
        <div x-data="{ sidebarOpen: false }" class="min-h-screen">
            <!-- Sidebar Component (Desktop fixed & Mobile drawer) -->
            @include('layouts.sidebar')

            <!-- Main Content Container (offset by sidebar on desktop) -->
            <div class="md:pl-64 flex flex-col min-h-screen">
                @include('layouts.topbar')

                <!-- Page Header Slot -->
                @isset($header)
                    <header class="bg-white border-b border-slate-200">
                        <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content Slot -->
                <main class="flex-1">
                    {{ $slot }}
                </main>
            </div>
        </div>

        <!-- Modal Popup Pratinjau Dokumen -->
        @include('partials.file-preview-modal')
    </body>
</html>
