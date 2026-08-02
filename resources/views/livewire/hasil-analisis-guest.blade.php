<div class="w-full">
    {{-- Search and Info Header --}}
    <div class="flex flex-col md:flex-row items-center justify-between gap-6 mb-8">
        <div>
            <h4 class="text-white font-black text-2xl md:text-3xl tracking-tight">
                Tabel Perankingan Siswa
            </h4>
            <p class="text-white font-bold text-sm mt-1">
                Hasil perhitungan akhir tingkat kesesuaian berdasarkan kriteria & bobot menggunakan metode SAW.
            </p>
        </div>

        {{-- Premium Search Input --}}
        <div class="relative w-full md:w-80 group">
            <span class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                <svg class="w-5 h-5 text-blue-300/70 group-focus-within:text-blue-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </span>
            <input type="text" wire:model.live.debounce.300ms="search"
                placeholder="Cari nama siswa..."
                class="w-full pl-11 pr-4 py-3.5 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl text-sm font-semibold text-white placeholder-blue-300/50 focus:outline-none focus:ring-2 focus:ring-blue-400/40 focus:border-blue-400/60 transition-all shadow-sm">
        </div>
    </div>

    {{-- Table Container --}}
    <div class="bg-white/5 backdrop-blur-sm rounded-[32px] border border-white/10 shadow-[0_30px_100px_rgba(0,0,0,0.2)] overflow-hidden">
        <div class="overflow-x-auto overflow-y-auto max-h-[420px] custom-table-scroll">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-blue-950/90 backdrop-blur-md border-b border-white/10 text-blue-200/60 text-xs font-bold uppercase tracking-wider sticky top-0 z-10">
                        <th class="p-6 font-semibold w-20 text-center">No</th>
                        <th class="p-6 font-semibold">Nama Siswa</th>
                        <th class="p-6 font-semibold text-center">Nilai Preferensi (Vi)</th>
                        <th class="p-6 font-semibold text-right pr-10">Peringkat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($results as $index => $res)
                        <tr class="hover:bg-white/5 transition-colors group">
                            {{-- No --}}
                            <td class="p-6 text-sm text-blue-200/60 font-semibold text-center">
                                {{ $index + 1 }}
                            </td>

                            {{-- Nama Siswa (Alternative) --}}
                            <td class="p-6">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 rounded-xl bg-blue-500/20 text-blue-300 font-bold text-xs flex items-center justify-center border border-blue-400/20 group-hover:scale-105 transition-transform">
                                        {{ $res['kode'] }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-black text-white group-hover:text-blue-300 transition-colors">
                                            {{ $res['nama'] }}
                                        </div>
                                        <div class="text-xs text-blue-300/50 font-medium">Siswa SMKN 2 Cikarang Barat</div>
                                    </div>
                                </div>
                            </td>

                            {{-- Nilai Preferensi (Vi) --}}
                            <td class="p-6 text-center">
                                <span class="inline-flex items-center px-4 py-2 rounded-2xl bg-indigo-500/20 border border-indigo-400/30 text-sm font-bold text-indigo-300 tracking-wide">
                                    {{ number_format($res['vi'], 3, ',', '.') }}
                                </span>
                            </td>

                            {{-- Peringkat / Rank --}}
                            <td class="p-6 text-right pr-10">
                                @if($res['rank'] === 1)
                                    <span class="inline-flex items-center gap-1.5 px-6 py-2.5 rounded-xl bg-gradient-to-r from-amber-400 to-yellow-500 text-white text-sm font-black uppercase tracking-wider shadow-lg shadow-yellow-500/20">
                                        🥇 Peringkat 1
                                    </span>
                                @elseif($res['rank'] === 2)
                                    <span class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-gradient-to-r from-slate-300 to-slate-400 text-slate-900 text-sm font-black uppercase tracking-wider shadow-md">
                                        🥈 Peringkat 2
                                    </span>
                                @elseif($res['rank'] === 3)
                                    <span class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-2xl bg-gradient-to-r from-amber-600 to-amber-700 text-white text-sm font-black uppercase tracking-wider shadow-md shadow-amber-700/20">
                                        🥉 Peringkat 3
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-4 py-2.5 rounded-2xl bg-white/10 border border-white/20 text-blue-100 text-sm font-bold">
                                        Peringkat {{ $res['rank'] }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-12 text-center">
                                <div class="flex flex-col items-center justify-center max-w-sm mx-auto">
                                    <div class="w-16 h-16 bg-white/10 rounded-full flex items-center justify-center text-blue-300/50 mb-4">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <h5 class="text-base font-bold text-white">Tidak ada data ditemukan</h5>
                                    <p class="text-sm text-blue-200/60 mt-1">
                                        {{ empty($search) ? 'Belum ada data alternatif atau kriteria yang diinputkan.' : 'Tidak ada nama siswa yang cocok dengan pencarian Anda.' }}
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <style>
        .custom-table-scroll {
            scrollbar-width: thin;
            scrollbar-color: rgba(99, 157, 255, 0.35) transparent;
        }

        .custom-table-scroll::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }

        .custom-table-scroll::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-table-scroll::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, rgba(99, 157, 255, 0.5), rgba(139, 92, 246, 0.4));
            border-radius: 99px;
        }

        .custom-table-scroll::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, rgba(99, 157, 255, 0.75), rgba(139, 92, 246, 0.65));
        }

        .custom-table-scroll::-webkit-scrollbar-corner {
            background: transparent;
        }
    </style>
</div>
