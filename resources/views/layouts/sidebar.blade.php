<!-- Mobile Sidebar Backdrop -->
<div x-show="sidebarOpen" x-cloak x-effect="if (sidebarOpen) $nextTick(() => window.restoreSidebarScroll?.())" class="fixed inset-0 z-40 flex md:hidden" role="dialog" aria-modal="true">
    <div x-show="sidebarOpen"
         x-transition:enter="transition-opacity ease-linear duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="sidebarOpen = false"
         class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"></div>

    <div x-show="sidebarOpen"
         x-transition:enter="transition ease-in-out duration-200 transform"
         x-transition:enter-start="-translate-x-full"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transition ease-in-out duration-200 transform"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="-translate-x-full"
         class="relative flex-1 flex flex-col max-w-xs w-full bg-gsc-sidebar border-r border-primary-700/60 shadow-xl">
        
        <div class="absolute top-0 right-0 -mr-12 pt-4">
            <button type="button" @click="sidebarOpen = false" class="ml-1 flex items-center justify-center h-10 w-10 rounded-full focus:outline-hidden text-white hover:text-slate-200">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        @include('layouts.sidebar-content')
    </div>
</div>

<!-- Desktop Sidebar (Fixed Left) -->
<aside class="hidden md:flex md:w-64 md:flex-col md:fixed md:inset-y-0 z-30 bg-gsc-sidebar border-r border-primary-700/50 shadow-sm">
    @include('layouts.sidebar-content')
</aside>

<script>
    (function () {
        const STORAGE_KEY = 'gsc_sidebar_scroll_top';
        let isLoggingOut = false;
        const getContainers = () => Array.from(document.querySelectorAll('[data-sidebar-scroll]'));

        const readSavedScroll = () => {
            try {
                const raw = sessionStorage.getItem(STORAGE_KEY);
                if (raw === null) return null;
                const parsed = parseInt(raw, 10);
                return Number.isNaN(parsed) ? null : parsed;
            } catch (e) {
                return null;
            }
        };

        const saveScroll = (value) => {
            try {
                sessionStorage.setItem(STORAGE_KEY, String(Math.max(0, Math.round(value))));
            } catch (e) {
                // Ignore storage errors
            }
        };

        const restoreSidebarScroll = () => {
            const saved = readSavedScroll();
            if (saved === null) return;

            getContainers().forEach((el) => {
                el.scrollTop = saved;
            });
        };

        window.restoreSidebarScroll = restoreSidebarScroll;

        // Restore immediately before paint to prevent flicker
        restoreSidebarScroll();

        const bindSidebarEvents = () => {
            const containers = getContainers();

            containers.forEach((el) => {
                el.addEventListener('scroll', () => {
                    if (el.offsetParent !== null) {
                        saveScroll(el.scrollTop);
                    }
                }, { passive: true });

                el.addEventListener('click', (event) => {
                    if (event.target.closest('a, button')) {
                        saveScroll(el.scrollTop);
                    }
                });
            });

            document.querySelectorAll('[data-sidebar-logout]').forEach((form) => {
                form.addEventListener('submit', () => {
                    isLoggingOut = true;
                    try {
                        sessionStorage.removeItem(STORAGE_KEY);
                    } catch (e) {
                        // Ignore storage errors
                    }
                });
            });
        };

        bindSidebarEvents();

        // Also re-apply after DOM/fonts finish loading in case layout height shifts slightly
        window.addEventListener('DOMContentLoaded', restoreSidebarScroll);
        window.addEventListener('load', restoreSidebarScroll);

        // Persist visible sidebar scroll right before navigating away
        window.addEventListener('pagehide', () => {
            if (isLoggingOut) return;
            const visible = getContainers().find((el) => el.offsetParent !== null);
            if (visible) {
                saveScroll(visible.scrollTop);
            }
        });
    })();
</script>
