<!-- Modal Popup Pratinjau Berkas & Dokumen Terpadu -->
<div x-data="{
    open: false,
    url: '',
    title: '',
    subtitle: '',
    type: 'image',
    initPreview(data) {
        this.url = data.url || '';
        this.title = data.title || 'Pratinjau Berkas';
        this.subtitle = data.subtitle || '';
        const mime = (data.mime || '').toLowerCase();
        const urlLower = this.url.toLowerCase();

        if (mime.startsWith('image/') || mime === 'image' || urlLower.match(/\.(jpeg|jpg|png|gif|webp|svg)(\?.*)?$/)) {
            this.type = 'image';
        } else if (mime === 'application/pdf' || mime === 'pdf' || urlLower.match(/\.pdf(\?.*)?$/)) {
            this.type = 'pdf';
        } else {
            this.type = 'other';
        }
        this.open = true;
    }
}"
@open-file-preview.window="initPreview($event.detail)"
x-show="open"
x-cloak
class="fixed inset-0 z-50 overflow-y-auto"
aria-labelledby="modal-doc-preview-title" role="dialog" aria-modal="true"
@keydown.escape.window="open = false">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"
         @click="open = false"
         x-show="open"
         x-transition:enter="ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"></div>

    <!-- Modal Content Wrapper -->
    <div class="flex min-h-screen items-center justify-center p-3 sm:p-6 text-center">
        <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all w-full max-w-4xl border border-slate-200"
             x-show="open"
             x-transition:enter="ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">

            <!-- Modal Header -->
            <div class="flex items-center justify-between px-5 py-3.5 border-b border-slate-100 bg-slate-50">
                <div class="flex items-center space-x-3 overflow-hidden pr-2">
                    <div class="w-8 h-8 rounded-lg bg-teal-100 text-teal-700 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </div>
                    <div class="truncate">
                        <h4 class="text-sm font-bold text-slate-900 truncate" id="modal-doc-preview-title" x-text="title">Pratinjau Berkas</h4>
                        <p class="text-[11px] text-slate-500 font-mono truncate" x-text="subtitle"></p>
                    </div>
                </div>
                <div class="flex items-center space-x-2 shrink-0">
                    <a :href="url" target="_blank" download class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition shadow-2xs">
                        <svg class="w-3.5 h-3.5 mr-1 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Unduh File
                    </a>
                    <button type="button" @click="open = false" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer" title="Tutup">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Modal Body / Content -->
            <div class="p-4 bg-slate-100 flex items-center justify-center min-h-[300px] max-h-[75vh] overflow-auto">
                <template x-if="type === 'image'">
                    <img :src="url" :alt="title" class="max-h-[70vh] max-w-full rounded-lg shadow-sm object-contain bg-white">
                </template>
                <template x-if="type === 'pdf'">
                    <iframe :src="url" class="w-full h-[70vh] rounded-lg border border-slate-200 bg-white shadow-sm"></iframe>
                </template>
                <template x-if="type === 'other'">
                    <div class="text-center py-12 px-4 bg-white rounded-xl border border-slate-200 w-full max-w-md shadow-xs">
                        <svg class="w-12 h-12 mx-auto text-slate-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <p class="text-xs text-slate-600 mb-3">Format file ini tidak mendukung pratinjau langsung di dalam jendela browser.</p>
                        <a :href="url" target="_blank" download class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold text-white bg-teal-600 hover:bg-teal-700 shadow-sm transition">
                            Unduh Dokumen
                        </a>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>

