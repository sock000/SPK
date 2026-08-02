<x-app-layout>
    <div class="max-w-[90rem] mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8 pb-32">

        <!-- Page Title -->
        <div class="text-center">
        <h1 class="mb-4 text-3xl font-bold text-heading md:text-5xl lg:text-6xl">
            SISTEM <span class="text-transparent bg-clip-text bg-gradient-to-r to-red-600 from-yellow-400">PENUNJANG </span> KEPUTUSAN
        </h1>
        <p class="text-lg font-normal text-body lg:text-xl text-slate-600">
            Halaman Ini merupakan halaman untuk melakukan Analisa
        </p>
        </div>
            
        <!-- Main Content (Livewire Input System) -->
        @livewire('analisis-input')
    </div>

    <style>
        /* Smooth page entrance */
        body {
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
    <footer class="py-12">
        <div class="container mx-auto px-6 text-center">
            <p class="text-slate-400 text-sm font-medium">
                &copy; {{ date('Y') }} SMKN 2 Cikarang Barat.
            </p>
            <p class="mt-2 text-slate-1000 text-[12.5px] tracking-widest uppercase">dibuat dengan penuh dedikasi oleh Mahasiswa UBSI</p>
        </div>
    </footer>
</x-app-layout>