@props(['on'])

<div x-data="{ shown: false, timeout: null }"
     x-init="@this.on('{{ $on }}', () => { clearTimeout(timeout); shown = true; timeout = setTimeout(() => { shown = false }, 3000); })"
     x-show="shown"
     x-transition:enter="transition ease-out duration-300 transform"
     x-transition:enter-start="opacity-0 translate-y-4 scale-95"
     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
     x-transition:leave="transition ease-in duration-300 transform"
     x-transition:leave-start="opacity-100 translate-y-0 scale-100"
     x-transition:leave-end="opacity-0 translate-y-4 scale-95"
     style="display: none;"
     class="fixed bottom-10 right-10 z-[100]"
>
    <div class="bg-white border-l-4 border-emerald-500 shadow-2xl rounded-xl p-4 flex items-center space-x-4 min-w-[240px]">
        <div class="bg-emerald-100 p-2 rounded-full">
            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>
        <div>
            <p class="font-bold text-slate-800">Berhasil!</p>
            <p class="text-sm text-slate-500">{{ $slot->isEmpty() ? 'Perubahan telah disimpan.' : $slot }}</p>
        </div>
    </div>
</div>
