<x-guest-layout>
    <div class="bg-gradient-to-br from-slate-950 via-slate-900 to-blue-950 min-h-screen text-slate-100 flex flex-col relative overflow-x-hidden">
        
        {{-- Floating background decorative blobs --}}
        <div class="absolute top-0 left-0 w-full h-full pointer-events-none overflow-hidden">
            <div class="absolute top-1/4 -left-20 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-1/4 -right-20 w-[500px] h-[500px] bg-indigo-500/10 rounded-full blur-3xl"></div>
        </div>

        {{-- Floating semi-transparent Navbar --}}
        <header class="bg-slate-900/60 backdrop-blur-lg border-b border-white/5 sticky top-0 z-40">
            <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
                <!-- Brand logo / title -->
                <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                    <div class="flex flex-col leading-none">
                        <span class="text-white font-black tracking-tight text-lg md:text-xl">
                            SPK UBSI <span class="text-blue-400">PORTAL SISWA</span>
                        </span>
                        <span class="text-slate-400 font-semibold text-[10px] uppercase tracking-wider mt-0.5">
                            SMK NEGERI 2 CIKARANG BARAT
                        </span>
                    </div>
                </a>

                <div class="flex items-center space-x-4">
                    <a href="{{ url('/') }}" 
                       class="flex items-center space-x-2 text-slate-300 hover:text-white bg-white/5 hover:bg-white/10 border border-white/10 px-4 py-2.5 rounded-2xl transition-all duration-200 text-sm font-semibold shadow-md">
                        <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        <span class="hidden md:inline">Kembali ke Halaman Utama</span>
                        <span class="md:hidden">Halaman Utama</span>
                    </a>

                    <!-- Profile Dropdown (Alpine.js) -->
                    <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" @click.away="open = false" 
                            class="flex items-center space-x-3 focus:outline-none bg-white/5 hover:bg-white/10 border border-white/10 px-4 py-2.5 rounded-2xl transition-all duration-200">
                        <!-- Initials Avatar -->
                        <div class="w-8 h-8 rounded-xl bg-blue-600 text-white font-bold flex items-center justify-center text-sm shadow-md">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <span class="text-sm font-semibold text-slate-200 hidden sm:inline">{{ auth()->user()->name }}</span>
                        <svg class="w-4 h-4 text-slate-400 transition-transform duration-200" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="open" 
                         x-transition:enter="transition ease-out duration-100" 
                         x-transition:enter-start="transform opacity-0 scale-95" 
                         x-transition:enter-end="transform opacity-100 scale-100" 
                         x-transition:leave="transition ease-in duration-75" 
                         x-transition:leave-start="transform opacity-100 scale-100" 
                         x-transition:leave-end="transform opacity-0 scale-95" 
                         class="absolute right-0 mt-3 w-60 bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl py-2 z-50"
                         style="display: none;">
                        
                        <div class="px-4 py-3 border-b border-slate-800">
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Masuk Sebagai</p>
                            <p class="text-sm font-bold text-white truncate mt-0.5">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-blue-400 font-medium truncate mt-0.5">{{ auth()->user()->email }}</p>
                            <span class="inline-block px-2 py-0.5 text-[9px] font-black uppercase tracking-wider bg-blue-500/10 text-blue-400 border border-blue-500/20 rounded-md mt-2">
                                {{ auth()->user()->role }}
                            </span>
                        </div>

                        <div class="p-1">
                            <a href="{{ route('profile.edit') }}" 
                               class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-300 hover:bg-white/5 hover:text-white transition-all">
                                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                <span>Ubah Profil</span>
                            </a>
                        </div>

                        <div class="border-t border-slate-800 my-1"></div>

                        <div class="p-1">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" 
                                        class="w-full flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-black text-red-400 hover:bg-red-500/10 hover:text-red-300 transition-all text-left">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                    </svg>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        {{-- Main Dashboard Body --}}
        <main class="flex-grow max-w-7xl w-full mx-auto px-6 py-12 space-y-12 relative z-10">
            
            {{-- Welcome Banner --}}
            <section class="relative bg-white/5 backdrop-blur-md border border-white/10 rounded-[32px] p-8 md:p-12 overflow-hidden shadow-2xl">
                <div class="absolute -right-20 -top-20 w-80 h-80 bg-blue-500/10 rounded-full blur-3xl pointer-events-none animate-pulse"></div>
                <div class="relative z-10 max-w-3xl">
                    <span class="px-3 py-1 text-[10px] font-black uppercase tracking-widest bg-blue-500/20 text-blue-300 border border-blue-400/30 rounded-full">
                        Portal Siswa SMKN 2
                    </span>
                    <h1 class="text-3xl md:text-5xl font-black text-white leading-tight tracking-tight mt-4 mb-4">
                        Selamat Datang, <br class="md:hidden" />
                        <span class="bg-gradient-to-r from-blue-400 to-indigo-300 bg-clip-text text-transparent">
                            {{ auth()->user()->name }}
                        </span>! 👋
                    </h1>
                    <p class="text-slate-300/80 font-medium text-base md:text-lg leading-relaxed">
                        Pantau posisi perangkingan Anda secara real-time berdasarkan data penilaian kriteria sekolah menggunakan metode <span class="text-white font-bold underline decoration-blue-500 decoration-2 underline-offset-4">Simple Additive Weighting (SAW)</span>.
                    </p>
                </div>

                {{-- Statistics Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-10">
                    <!-- Stat 1: Total Kriteria -->
                    <div class="bg-slate-900/50 backdrop-blur-sm border border-white/5 p-6 rounded-2xl flex items-center space-x-4 hover:border-blue-500/20 transition-all duration-300">
                        <div class="w-12 h-12 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center text-blue-400 shadow-inner">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                        </div>
                        <div>
                            <span class="block text-2xl font-black text-white">{{ $totalKriteria }}</span>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wide">Kriteria Penilaian</span>
                        </div>
                    </div>

                    <!-- Stat 2: Total Siswa / Alternatif -->
                    <div class="bg-slate-900/50 backdrop-blur-sm border border-white/5 p-6 rounded-2xl flex items-center space-x-4 hover:border-blue-500/20 transition-all duration-300">
                        <div class="w-12 h-12 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400 shadow-inner">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <span class="block text-2xl font-black text-white">{{ $totalSiswa }}</span>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wide">Siswa Dinilai</span>
                        </div>
                    </div>

                    <!-- Stat 3: Last Update -->
                    <div class="bg-slate-900/50 backdrop-blur-sm border border-white/5 p-6 rounded-2xl flex items-center space-x-4 hover:border-blue-500/20 transition-all duration-300">
                        <div class="w-12 h-12 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 shadow-inner">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <span class="block text-sm font-bold text-white truncate max-w-[180px]">
                                {{ $lastUpdate ? \Carbon\Carbon::parse($lastUpdate)->diffForHumans() : 'Belum Dihitung' }}
                            </span>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wide">Pembaruan Terakhir</span>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Hasil Analisis (Tabel Perankingan) --}}
            <section class="space-y-6">
                <div class="border-l-4 border-blue-500 pl-4">
                    <h2 class="text-2xl font-black text-white tracking-tight">Tabel Hasil Perankingan</h2>
                    <p class="text-slate-400 text-sm font-semibold mt-1">Urutan peringkat berdasarkan nilai preferensi (Vi) tertinggi dari perhitungan SAW.</p>
                </div>
                
                {{-- Livewire component --}}
                <div class="bg-slate-900/40 backdrop-blur-md border border-white/5 rounded-3xl p-6 shadow-2xl">
                    <livewire:hasil-analisis-guest />
                </div>
            </section>

        </main>

        {{-- Footer --}}
        <footer class="py-12 border-t border-white/5 bg-slate-950/80 mt-auto">
            <div class="container mx-auto px-6 text-center">
                <p class="text-slate-500 text-sm font-medium">
                    &copy; {{ date('Y') }} SMKN 2 Cikarang Barat. All rights reserved.
                </p>
                <p class="mt-2 text-blue-500/60 text-xs tracking-widest uppercase font-bold">
                    Dibuat dengan penuh dedikasi oleh Mahasiswa UBSI
                </p>
            </div>
        </footer>

    </div>
</x-guest-layout>