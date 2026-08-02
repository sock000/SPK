<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8 pb-20">
        
        {{-- Page Header --}}
        <div class="text-center mb-8">
            <h1 class="text-5xl font-black text-gray-900 mb-3">
                📊 Laporan Sistem Penunjang Keputusan
            </h1>
            <p class="text-lg text-gray-600 font-semibold">
                SMKN 2 Cikarang Barat - Perankingan Siswa Berdasarkan Metode SAW
            </p>
        </div>

        {{-- Livewire Component --}}
        @livewire('hasil-laporan')

    </div>

    <footer class="py-12 border-t border-gray-200 mt-20 bg-gray-50">
        <div class="container mx-auto px-6 text-center">
            <p class="text-slate-600 text-sm font-medium">
                &copy; {{ date('Y') }} SMKN 2 Cikarang Barat. All rights reserved.
            </p>
            <p class="mt-2 text-slate-500 text-xs tracking-widest uppercase">
                Dibuat dengan penuh dedikasi oleh Mahasiswa UBSI
            </p>
        </div>
    </footer>
</x-app-layout>
