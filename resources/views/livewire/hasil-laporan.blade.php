<div class="w-full">
    {{-- ═══ HEADER & FILTER ═══ --}}
    <div class="mb-8 space-y-6">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div>
                <h2 class="text-3xl font-black text-gray-900 tracking-tight">Laporan Ranking Siswa</h2>
                <p class="text-gray-600 font-semibold text-sm mt-1">Hasil perhitungan metode SAW dengan statistik lengkap</p>
            </div>

            {{-- Cetak PDF Button --}}
            <div class="flex gap-3 flex-wrap">
                <a href="{{ route('laporan.cetak-pdf') }}" target="_blank"
                   class="px-4 py-2.5 bg-red-600 text-white rounded-xl text-sm font-semibold hover:bg-red-700 transition-all flex items-center gap-2 shadow-md">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                    </svg>
                    Cetak PDF
                </a>
            </div>
        </div>

        {{-- Filter Section --}}
        <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 space-y-4">
            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-widest">Pencarian</h3>

            <div class="w-full">
                {{-- Search --}}
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-2 uppercase">Cari Siswa</label>
                    <input type="text" wire:model.live.debounce.300ms="search" 
                        placeholder="Nama atau kode siswa..." 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
            </div>
        </div>
    </div>

    {{-- ═══ STATISTICS CARDS ═══ --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        {{-- Total Siswa --}}
        <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-xs font-bold uppercase mb-1">Total Siswa</p>
                    <p class="text-2xl font-black text-gray-900">{{ count($results) }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Nilai Tertinggi --}}
        <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-xs font-bold uppercase mb-1">Nilai Tertinggi</p>
                    <p class="text-2xl font-black text-gray-900">
                        {{ $results ? number_format(max(array_column($results, 'vi')), 3, '.', '') : '0' }}
                    </p>
                </div>
                <div class="w-12 h-12 bg-green-50 text-green-600 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Nilai Terendah --}}
        <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-xs font-bold uppercase mb-1">Nilai Terendah</p>
                    <p class="text-2xl font-black text-gray-900">
                        {{ $results ? number_format(min(array_column($results, 'vi')), 3, '.', '') : '0' }}
                    </p>
                </div>
                <div class="w-12 h-12 bg-red-50 text-red-600 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 14l-5 5m0 0l-5-5m5 5V5"></path>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Rata-rata --}}
        <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-xs font-bold uppercase mb-1">Rata-rata</p>
                    <p class="text-2xl font-black text-gray-900">
                        {{ $results ? number_format(array_sum(array_column($results, 'vi')) / count($results), 3, '.', '') : '0' }}
                    </p>
                </div>
                <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══ TABLE ═══ --}}
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-700 text-xs font-bold uppercase tracking-wider border-b border-gray-200">
                        <th class="p-4">No</th>
                        <th class="p-4">Kode</th>
                        <th class="p-4">Nama Siswa</th>
                        <th class="p-4 text-center">Nilai Preferensi (Vi)</th>
                        <th class="p-4 text-center">Peringkat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($results as $index => $res)
                        <tr class="hover:bg-gray-50 transition-colors group">
                            <td class="p-4 text-sm font-semibold text-gray-600">{{ $index + 1 }}</td>
                            <td class="p-4 text-sm font-semibold text-blue-600">{{ $res['kode'] }}</td>
                            <td class="p-4 text-sm text-gray-900 font-semibold group-hover:text-blue-600">{{ $res['nama'] }}</td>
                            <td class="p-4 text-center">
                                <span class="inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-bold border border-indigo-200">
                                    {{ number_format($res['vi'], 3, ',', '.') }}
                                </span>
                            </td>
                            <td class="p-4 text-center">
                                @if($res['rank'] === 1)
                                    <span class="inline-block px-4 py-2 bg-gradient-to-r from-yellow-400 to-yellow-500 text-white rounded-lg text-sm font-black shadow-md">
                                        Rank 1
                                    </span>
                                @elseif($res['rank'] === 2)
                                    <span class="inline-block px-4 py-2 bg-gradient-to-r from-gray-300 to-gray-400 text-white rounded-lg text-sm font-black shadow-md">
                                        Rank 2
                                    </span>
                                @elseif($res['rank'] === 3)
                                    <span class="inline-block px-4 py-2 bg-gradient-to-r from-orange-400 to-orange-500 text-white rounded-lg text-sm font-black shadow-md">
                                        Rank 3
                                    </span>
                                @else
                                    <span class="inline-block px-3 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-semibold">
                                        Rank {{ $res['rank'] }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <p class="text-gray-600 font-semibold">Tidak ada data ditemukan</p>
                                    <p class="text-gray-500 text-sm mt-1">Silakan input data alternatif dan kriteria terlebih dahulu</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ═══ RIWAYAT PERUBAHAN ═══ --}}
    <div class="mt-8 bg-white p-6 rounded-2xl shadow-lg border border-gray-100">
        <h3 class="text-lg font-black text-gray-900 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Riwayat Perubahan Data
        </h3>
        
        <div class="space-y-3">
            <div class="flex items-center justify-between p-4 bg-blue-50 rounded-lg border border-blue-100">
                <div>
                    <p class="font-semibold text-gray-900">Data Perhitungan SAW Diperbarui</p>
                    <p class="text-sm text-gray-600">Terakhir dihitung ulang</p>
                </div>
                <span class="text-sm font-bold text-blue-600 bg-white px-3 py-1.5 rounded-lg">Barusan</span>
            </div>
            
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg border border-gray-200">
                <div>
                    <p class="font-semibold text-gray-900">Data Penilaian Diperbarui</p>
                    <p class="text-sm text-gray-600">Nilai alternatif berubah</p>
                </div>
                <span class="text-sm font-bold text-gray-600 bg-white px-3 py-1.5 rounded-lg">1 jam lalu</span>
            </div>
        </div>
    </div>
</div>
