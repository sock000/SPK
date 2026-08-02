<!DOCTYPE html>
{{-- Halaman Utama / Beranda Pengunjung --}}
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

    <title>SPK UBSI</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased bg-slate-50 selection:bg-blue-500 selection:text-white overflow-x-hidden">
    {{-- Main Navbar (Loaded via Livewire) --}}
    @if (Route::has('login'))
    <livewire:welcome.navigation />
    @endif

    {{-- Hero Section --}}
    <section class="relative min-h-screen flex flex-col items-center justify-center overflow-hidden">
        {{-- Dynamic Overlay --}}
        <div class="absolute inset-0 bg-gradient-to-br from-blue-900 via-[#1e3a8a]/80 to-slate-900/90"></div>
        {{-- Particles / Decorative Circles --}}
        <div class="absolute top-0 left-0 w-full h-full pointer-events-none">
            <div class="absolute top-1/4 left-10 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-1/4 right-10 w-[500px] h-[500px] bg-indigo-500/10 rounded-full blur-3xl"></div>
        </div>

        {{-- Hero Content --}}
        <div class="relative z-10 container mx-auto px-6 text-center pt-20">
            <h1 class="text-5xl md:text-8xl font-black text-white leading-[1.1] tracking-tighter mb-8 animate-fade-in-up">
                Cerdas Mengelola, <br />
                <span class="bg-gradient-to-r from-blue-400 to-indigo-300 bg-clip-text text-transparent">Bijak Memutuskan.</span>
            </h1>

            <p class="max-w-3xl mx-auto text-xl md:text-2xl text-blue-100/70 leading-relaxed mb-12 animate-fade-in-up" style="animation-delay: 0.2s">
                Sistem Penunjang Keputusan berbasis data untuk masa depan pendidikan yang lebih gemilang di <span class="text-white font-bold underline decoration-blue-500 underline-offset-8">SMKN 2 Cikarang Barat</span>.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center space-y-4 sm:space-y-0 sm:space-x-6 animate-fade-in-up" style="animation-delay: 0.4s">
                <a href="{{ route('login') }}" class="w-full sm:w-auto px-10 py-5 bg-white text-blue-900 font-black text-lg rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.3)] hover:bg-blue-50 transform hover:-translate-y-1 transition-all flex items-center justify-center space-x-3 group text-center">
                    <span>MULAI SEKARANG</span>
                    <svg class="w-6 h-6 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </a>
                <a href="#fitur"
                    x-on:click.prevent="document.getElementById('fitur').scrollIntoView({ behavior: 'smooth' })"
                    class="w-full sm:w-auto px-10 py-5 bg-white/10 backdrop-blur-md text-white font-bold text-lg rounded-2xl border border-white/20 hover:bg-white/20 transition-all text-center cursor-pointer">
                    Lihat Fitur
                </a>
                <a href="#cara-kerja"
                    x-on:click.prevent="document.getElementById('cara-kerja').scrollIntoView({ behavior: 'smooth' })"
                    class="w-full sm:w-auto px-10 py-5 bg-white/10 backdrop-blur-md text-white font-bold text-lg rounded-2xl border border-white/20 hover:bg-white/20 transition-all text-center cursor-pointer">
                    Cara Kerja SAW
                </a>
            </div>
        </div>

        {{-- Scroll Indicator --}}
        <div class="absolute bottom-10 left-1/2 -translate-x-1/2 animate-bounce opacity-50">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7-7v18"></path>
            </svg>
        </div>
    </section>

    {{-- fitur --}}
    <section id="fitur" class="py-32 px-6 bg-slate-50 relative overflow-hidden">
        <div class="container mx-auto max-w-7xl">
            <div class="text-center mb-20 animate-fade-in-up" style="animation-delay: 0.1s">
                <h2 class="text-blue-600 font-black tracking-widest text-xs uppercase mb-4 italic">Keunggulan Sistem</h2>
                <h3 class="text-4xl md:text-5xl font-black text-slate-900 tracking-tight">Dirancang untuk Presisi.</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                {{-- Card 1 --}}
                <div class="group bg-white p-10 rounded-[40px] shadow-2xl shadow-slate-200 border border-slate-100
            hover:bg-blue-900 hover:text-white hover:-translate-y-2 hover:rotate-2 hover:shadow-blue-200
            transition-all duration-700 transform animate-fade-in-up"
                    style="animation-delay: 0.2s">

                    <div class="w-16 h-16 bg-blue-600 group-hover:bg-white/20 rounded-3xl flex items-center justify-center mb-8 shadow-lg shadow-blue-200 transition-all duration-500">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                            </path>
                        </svg>
                    </div>

                    <h4 class="text-2xl font-black text-slate-900 group-hover:text-white mb-4 transition-all duration-500">
                        Analisis Akurat
                    </h4>
                    <p class="text-slate-500 group-hover:text-blue-100/80 leading-relaxed transition-all duration-500">
                        Perhitungan objektif dan transparan menggunakan metode SAW untuk hasil perankingan siswa yang akurat dan bebas bias.
                    </p>
                </div>
                {{-- Card 2 --}}
                <div class="group bg-white p-10 rounded-[40px] shadow-2xl shadow-slate-200 border border-slate-100
            hover:bg-blue-900 hover:text-white hover:-translate-y-2 hover:rotate-2 hover:shadow-blue-200
            transition-all duration-700 transform animate-fade-in-up"
                    style="animation-delay: 0.2s">

                    <div class="w-16 h-16 bg-blue-600 group-hover:bg-white/20 rounded-3xl flex items-center justify-center mb-8 shadow-lg shadow-blue-200 transition-all duration-500">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                            </path>
                        </svg>
                    </div>
                    <h4 class="text-2xl font-black text-slate-900 group-hover:text-white mb-4 transition-all duration-500">Proses Kilat</h4>
                    <p class="text-slate-500 group-hover:text-blue-100/80 leading-relaxed transition-all duration-500">Proses ratusan data kriteria siswa dan dapatkan hasil instan dalam hitungan detik</p>
                </div>

                {{-- Card 3 --}}
                <div class="group bg-white p-10 rounded-[40px] shadow-2xl shadow-slate-200 border border-slate-100
            hover:bg-emerald-900 hover:text-white hover:-translate-y-2 hover:rotate-2 hover:shadow-emerald-200
            transition-all duration-700 transform animate-fade-in-up"
                    style="animation-delay: 0.2s">

                    <div class="w-16 h-16 bg-emerald-500 group-hover:bg-white/20 rounded-3xl flex items-center justify-center mb-8 shadow-lg shadow-emerald-200 transition-all duration-500">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                            </path>
                        </svg>
                    </div>
                    <h4 class="text-2xl font-black text-slate-900 group-hover:text-white mb-4 transition-all duration-500">Sistem Praktis</h4>
                    <p class="text-slate-500 group-hover:text-blue-100/80 leading-relaxed transition-all duration-500">Antarmuka ramah pengguna yang memudahkan pengelolaan data dan kriteria sekolah tanpa memerlukan konfigurasi yang rumit</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Langkah-langkah Cara Kerja SAW --}}
    <section id="cara-kerja" class="py-32 px-6 bg-slate-900 text-white relative overflow-hidden">
        {{-- Decorative Blob --}}
        <div class="absolute -right-20 bottom-0 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-20 top-0 w-[400px] h-[400px] bg-indigo-600/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="container mx-auto max-w-7xl relative z-10">
            <div class="text-center mb-20 animate-fade-in-up" style="animation-delay: 0.1s">
                <h2 class="text-blue-400 font-black tracking-widest text-xs uppercase mb-4 italic">Metodologi</h2>
                <h3 class="text-4xl md:text-5xl font-black text-white tracking-tight">Cara Kerja Metode SAW</h3>
                <p class="text-slate-400 mt-4 max-w-2xl mx-auto font-medium">
                    Simple Additive Weighting (SAW) sering dikenal sebagai metode penjumlahan terbobot. Berikut adalah langkah-langkah sistematis perhitungannya:
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative">
                {{-- Arrow connecting steps on desktop --}}
                <div class="hidden md:block absolute top-1/2 left-0 right-0 h-0.5 bg-gradient-to-r from-blue-500/20 via-indigo-500/20 to-blue-500/20 -translate-y-12 -z-10"></div>

                {{-- Langkah 1 --}}
                <div class="bg-slate-800/50 backdrop-blur-md border border-slate-700/50 p-8 rounded-3xl relative hover:border-blue-500/30 transition-all duration-300 transform hover:-translate-y-1">
                    <div class="absolute -top-6 left-8 w-12 h-12 bg-blue-600 rounded-2xl flex items-center justify-center text-xl font-black shadow-lg shadow-blue-500/30">
                        1
                    </div>
                    <h4 class="text-xl font-bold mt-4 mb-3 text-white">Kriteria & Bobot</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Menentukan kriteria penilaian (C<sub>j</sub>) dan bobot kepentingan (W<sub>j</sub>) untuk setiap kriteria yang telah ditentukan sekolah.
                    </p>
                </div>

                {{-- Langkah 2 --}}
                <div class="bg-slate-800/50 backdrop-blur-md border border-slate-700/50 p-8 rounded-3xl relative hover:border-indigo-500/30 transition-all duration-300 transform hover:-translate-y-1">
                    <div class="absolute -top-6 left-8 w-12 h-12 bg-indigo-600 rounded-2xl flex items-center justify-center text-xl font-black shadow-lg shadow-indigo-500/30">
                        2
                    </div>
                    <h4 class="text-xl font-bold mt-4 mb-3 text-white">Matriks Keputusan</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Menyusun matriks keputusan (X) berdasarkan nilai aktual dari setiap alternatif (siswa) pada masing-masing kriteria.
                    </p>
                </div>

                {{-- Langkah 3 --}}
                <div class="bg-slate-800/50 backdrop-blur-md border border-slate-700/50 p-8 rounded-3xl relative hover:border-emerald-500/30 transition-all duration-300 transform hover:-translate-y-1">
                    <div class="absolute -top-6 left-8 w-12 h-12 bg-emerald-600 rounded-2xl flex items-center justify-center text-xl font-black shadow-lg shadow-emerald-500/30">
                        3
                    </div>
                    <h4 class="text-xl font-bold mt-4 mb-3 text-white">Normalisasi Matriks (R)</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Menghitung nilai normalisasi (r<sub>ij</sub>) berdasarkan kriteria benefit (keuntungan) atau cost (biaya) untuk skala [0,1].
                    </p>
                </div>

                {{-- Langkah 4 --}}
                <div class="bg-slate-800/50 backdrop-blur-md border border-slate-700/50 p-8 rounded-3xl relative hover:border-purple-500/30 transition-all duration-300 transform hover:-translate-y-1">
                    <div class="absolute -top-6 left-8 w-12 h-12 bg-purple-600 rounded-2xl flex items-center justify-center text-xl font-black shadow-lg shadow-purple-500/30">
                        4
                    </div>
                    <h4 class="text-xl font-bold mt-4 mb-3 text-white">Nilai Akhir Preferensi (V)</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Mengalikan matriks ternormalisasi (R) dengan bobot kriteria (W) untuk mendapatkan skor preferensi (V<sub>i</sub>) setiap siswa.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="py-12 bg-slate-800">
        <div class="container mx-auto px-6 text-center">
            <p class="text-slate-400 text-sm font-medium">
                &copy; {{ date('Y') }} SMKN 2 Cikarang Barat.
            </p>
            <p class="mt-2 text-white text-xs tracking-widest uppercase">dibuat dengan penuh dedikasi oleh Mahasiswa UBSI</p>
        </div>
    </footer>

    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            min-width: 320px;
        }

        @keyframes fade-in {
            0% {
                opacity: 0;
            }

            100% {
                opacity: 1;
            }
        }

        @keyframes fade-in-up {
            0% {
                opacity: 0;
                transform: translateY(30px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fade-in 1.2s ease-out forwards;
        }

        .animate-fade-in-up {
            opacity: 0;
            animation: fade-in-up 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
</body>

</html>