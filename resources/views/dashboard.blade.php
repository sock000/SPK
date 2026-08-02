<x-app-layout>
    {{-- Isi Konten Utama Dashboard --}}
    <div class="max-w-7xl mx-auto space-y-8">
        <!-- Main Welcome Card -->
        <div class="relative overflow-hidden bg-white rounded-[3rem] p-10 lg:p-16 shadow-xl border border-gray-100 group">
            <!-- Decorative Shapes -->
            <div class="absolute -right-16 -top-16 w-64 h-64 bg-blue-50 rounded-full blur-3xl group-hover:scale-125 transition-transform duration-1000"></div>
            <div class="absolute -left-16 -bottom-16 w-64 h-64 bg-emerald-50 rounded-full blur-3xl group-hover:scale-125 transition-transform duration-1000"></div>

            <div class="relative z-10 flex flex-col-reverse md:flex-row items-center md:items-start gap-8">
                <!-- Text Content -->
                <div class="flex-1 text-center md:text-left">
                    <h3 class="text-4xl lg:text-6xl font-black text-slate-900 leading-tight tracking-tight mb-6">
                        Selamat Datang <br/> 
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#1e3a8a] to-blue-500">
                            {{ explode(' ', auth()->user()->name)[0] }}!
                        </span>
                    </h3>
                    <p class="text-lg text-slate-500 max-w-xl font-medium leading-relaxed mb-10">
                        Sistem Penunjang Keputusan SMKN 2 Cikarang Barat siap membantu Anda mengelola data dengan lebih cerdas dan efisien.
                    </p>
                    <div class="flex flex-wrap justify-center md:justify-start gap-4">
                        <a href="{{ route('analisis') }}" class="px-8 py-4 bg-[#1e3a8a] text-white rounded-2xl font-black shadow-xl shadow-blue-700/30 hover:-translate-y-1 active:translate-y-0 transition-all uppercase tracking-tight flex items-center justify-center">
                            Mulai Analisis
                        </a>

                        <a href="{{ route('laporan') }}" class="px-8 py-4 bg-white text-slate-600 border-2 border-slate-100 rounded-2xl font-bold hover:bg-slate-50 transition-all uppercase tracking-tight">
                            Buka Laporan
                        </a>
                    </div>
                </div>

                <!-- Logo on the right -->
                <div class="shrink-0">
                    <div class="p-4 bg-[#fcffff]">
                        <x-application-logo class="w-36 h-36" />
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-8 rounded-3xl shadow-lg border border-gray-50 group hover:-translate-y-2 transition-transform">
                <div class="w-14 h-14 bg-blue-50 text-[#1e3a8a] rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                </div>
                <h4 class="text-gray-400 font-bold uppercase tracking-widest text-[10px] mb-2">Total Kriteria</h4>
                <div class="text-3xl font-black text-gray-800 tracking-tight">{{ $totalKriteria }}</div>
            </div>

            <div class="bg-white p-8 rounded-3xl shadow-lg border border-gray-50 group hover:-translate-y-2 transition-transform">
                <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7" 
                    fill="none" stroke="currentColor" 
                    viewBox="0 0 24 24"><path stroke-linecap="round" 
                    stroke-linejoin="round" 
                    stroke-width="2" 
                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <h4 class="text-gray-400 font-bold uppercase tracking-widest text-[10px] mb-2">Jumlah Siswa</h4>
                <div class="text-3xl font-black text-gray-800 tracking-tight">{{ $totalSiswa }}</div>
            </div>

            <div class="bg-white p-8 rounded-3xl shadow-lg border border-gray-50 group hover:-translate-y-2 transition-transform">
                <div class="w-14 h-14 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h4 class="text-gray-400 font-bold uppercase tracking-widest text-[10px] mb-2">Update Terakhir</h4>
                <div class="text-3xl font-black text-gray-800 tracking-tight">
                    @if($lastUpdate)
                        @php
                            $diffMins = (int) \Carbon\Carbon::parse($lastUpdate)->diffInMinutes(now());
                            $diffHours = (int) \Carbon\Carbon::parse($lastUpdate)->diffInHours(now());
                        @endphp
                        @if($diffMins < 1)
                            Barusan
                        @elseif($diffMins < 60)
                            {{ $diffMins }} menit lalu
                        @elseif($diffHours < 24)
                            {{ $diffHours }} jam lalu
                        @else
                            {{ \Carbon\Carbon::parse($lastUpdate)->diffForHumans() }}
                        @endif
                    @else
                        —
                    @endif
                </div>
            </div>
        </div>
    </div>
    <footer class="py-12">
        <div class="container mx-auto px-6 text-center">
            <p class="text-slate-400 text-sm font-medium">
                &copy; {{ date('Y') }} SMKN 2 Cikarang Barat.
            </p>
            <p class="mt-2 text-slate-1000 text-[12.5px] tracking-widest uppercase">dibuat dengan penuh dedikasi oleh Mahasiswa UBSI</p>
        </div>
    </footer>
</x-app-layout>
