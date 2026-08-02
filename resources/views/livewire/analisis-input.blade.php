<div class="min-h-screen" 
    x-data="{ tab: 'input-data', notification: '', notifType: 'success' }"
    @notify.window="notification = $event.detail.message; setTimeout(() => notification = '', 3000)">

    {{-- ═══ TOAST NOTIFICATION ═══ --}}
    <div x-show="notification" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 scale-95"
        class="fixed bottom-8 right-8 z-[999] flex items-center gap-3 bg-gray-900 text-white px-5 py-3.5 rounded-2xl shadow-2xl text-sm font-semibold">
        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
        <span x-text="notification"></span>
    </div>

    {{-- ═══ HEADER ═══ --}}
    <div class="mb-8">
        <div class="flex items-center gap-3 mb-1">
            <div class="w-1 h-8 rounded-full bg-gradient-to-b from-blue-500 to-indigo-600"></div>
            <h1 class="text-2xl font-black text-gray-900 tracking-tight">SPK Metode SAW</h1>
            <span class="ml-2 px-3 py-1 text-[10px] font-black uppercase tracking-widest bg-blue-50 text-blue-600 rounded-full border border-blue-100">Simple Additive Weighting</span>
        </div>
        <p class="text-black-900 text-sm font-bold ml-4 pl-3">Menentukan produk terbaik berdasarkan kriteria &amp; bobot yang telah ditentukan</p>
    </div>

    {{-- ═══ TAB NAV ═══ --}}
    <div class="flex gap-2 mb-8 bg-gray-100 p-1.5 rounded-2xl w-fit">
        <!-- Tab Input Data -->
        <button wire:click="setTab('input-data')" @click="tab = 'input-data'"
            :class="tab === 'input-data' ? 'bg-white text-blue-700 shadow-md shadow-blue-100' : 'text-gray-500 hover:text-gray-700'"
            class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all duration-200">
            Input Data
        </button>


        <!-- Tab Kriteria & Bobot -->
        <button wire:click="setTab('kriteria-bobot')" @click="tab = 'kriteria-bobot'"
            :class="tab === 'kriteria-bobot' ? 'bg-white text-blue-700 shadow-md shadow-blue-100' : 'text-gray-500 hover:text-gray-700'"
            class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all duration-200">
            Kriteria &amp; Bobot
        </button>

        <button wire:click="setTab('analisis-data')" @click="tab = 'analisis-data'"
            :class="tab === 'analisis-data' ? 'bg-white text-indigo-700 shadow-md shadow-indigo-100' : 'text-gray-500 hover:text-gray-700'"
            class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all duration-200">
            Analisis Data
        </button>
    </div>

    {{-- ═══ TAB CONTENT ═══ --}}
    <div class="mt-4">
        <!-- Content Input Data -->
        <div x-show="tab === 'input-data'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between gap-4">
                <h2 class="text-lg font-bold text-gray-800">Data Input Alternatif</h2>
                <button wire:click="openAdd" class="bg-blue-600 text-white hover:bg-blue-700 shadow-sm flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14M12 5v14" />
                    </svg>
                    <span>Tambah</span>
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                            <th class="p-4 font-semibold">No</th>
                            <th class="p-4 font-semibold">Nama Alternatif</th>
                            @foreach($kriterias as $kriteria)
                            <th class="p-4 font-semibold">{{ $kriteria->nama }}</th>
                            @endforeach
                            <th class="p-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($alternatifs as $index => $alt)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="p-4 text-sm text-gray-600">{{ $index + 1 }}</td>
                            <td class="p-4 text-sm text-gray-800 font-medium">{{ $alt->kode }} - {{ $alt->nama }}</td>
                            @foreach($kriterias as $kriteria)
                            <td class="p-4 text-sm text-gray-600">
                                {{ isset($inputScores[$alt->id][$kriteria->id]) ? number_format((float)$inputScores[$alt->id][$kriteria->id], 2, ',', '.') : '-' }}
                            </td>
                            @endforeach
                            <td class="p-4 text-sm text-right min-w-[120px]">
                                <button wire:click="openEdit({{ $alt->id }})" class="text-blue-500 hover:text-blue-700 font-semibold mr-3">Edit</button>
                                <button wire:click="deleteAlternatif({{ $alt->id }})" wire:confirm="Yakin ingin menghapus data ini?" class="text-red-500 hover:text-red-700 font-semibold">Hapus</button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ 3 + count($kriterias) }}" class="p-4 text-sm text-center text-gray-500">Belum ada data alternatif</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Content Kriteria & Bobot -->
        <div x-show="tab === 'kriteria-bobot'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between gap-4">
                <h2 class="text-lg font-bold text-gray-800">Kriteria &amp; Bobot</h2>
                <button wire:click="openAddKriteria" class="bg-blue-600 text-white hover:bg-blue-700 shadow-sm flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14M12 5v14" />
                    </svg>
                    <span>Tambah</span>
                </button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                            <th class="p-4 font-semibold">No</th>
                            <th class="p-4 font-semibold">Kode</th>
                            <th class="p-4 font-semibold">Nama Kriteria</th>
                            <th class="p-4 font-semibold">Tipe</th>
                            <th class="p-4 font-semibold">Bobot</th>
                            <th class="p-4 font-semibold">Persentase</th>
                            <th class="p-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($kriterias as $index => $kriteria)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="p-4 text-sm text-gray-600">{{ $index + 1 }}</td>
                            <td class="p-4 text-sm text-gray-800 font-medium">{{ $kriteria->kode }}</td>
                            <td class="p-4 text-sm text-gray-600">{{ $kriteria->nama }}</td>
                            <td class="p-4 text-sm text-gray-600">
                                <span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase {{ $kriteria->jenis === 'benefit' ? 'bg-green-50 text-green-600 border border-green-100' : 'bg-orange-50 text-orange-600 border border-orange-100' }}">
                                    {{ $kriteria->jenis }}
                                </span>
                            </td>
                            <td class="p-4 text-sm text-gray-600">{{ number_format((float)$kriteria->bobot / 100, 2, ',', '.') }}</td>
                            <td class="p-4 text-sm text-gray-600">{{ number_format((float)$kriteria->bobot, 0, ',', '.') }}%</td>
                            <td class="p-4 text-sm text-right min-w-[120px]">
                                <button wire:click="openEditKriteria({{ $kriteria->id }})" class="text-blue-500 hover:text-blue-700 font-semibold mr-3">Edit</button>
                                <button wire:click="deleteKriteria({{ $kriteria->id }})" wire:confirm="Yakin ingin menghapus kriteria ini?" class="text-red-500 hover:text-red-700 font-semibold">Hapus</button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="p-4 text-sm text-center text-gray-500">Belum ada data kriteria</td>
                        </tr>
                        @endforelse
                    </tbody>
                    @if($kriterias->isNotEmpty())
                    <tfoot class="bg-gray-50/50 border-t border-gray-100">
                        <tr class="font-bold text-gray-800">
                            <td colspan="7" class="p-4 text-sm text-right">Total Bobot:</td>
                            <td class="p-4 text-sm {{ $kriterias->sum('bobot') > 100 ? 'text-red-600' : 'text-blue-600' }}">
                                {{ number_format((float)$kriterias->sum('bobot') / 100, 2, ',', '.') }} = {{ number_format((float)$kriterias->sum('bobot'), 0, ',', '.') }}%
                            </td>
                            <td class="p-4 text-sm text-right"></td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>

        <!-- Content Analisis Data -->
        <div x-show="tab === 'analisis-data'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between gap-4">
                <h2 class="text-lg font-bold text-gray-800">Analisis Data</h2>
                <button wire:click="hitungUlang" class="bg-indigo-600 text-white hover:bg-indigo-700 shadow-sm flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4" />
                        <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4" />
                    </svg>
                    <span>Hitung Ulang</span>
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                            <th class="p-4 font-semibold">No</th>
                            <th class="p-4 font-semibold">Alternatif</th>
                            <th class="p-4 font-semibold">Nilai Preferensi (Vi)</th>
                            <th class="p-4 font-semibold">Peringkat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @if(!empty($sawResults) && !empty($sawResults['results']))
                        @foreach($sawResults['results'] as $index => $res)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="p-4 text-sm text-gray-600">{{ $index + 1 }}</td>
                            <td class="p-4 text-sm text-gray-800 font-medium">{{ $res['alternatif']->kode }} - {{ $res['alternatif']->nama }}</td>
                            <td class="p-4 text-sm text-gray-600">{{ number_format($res['vi'], 3, ',', '.') }}</td>
                            <td class="p-4 text-sm font-bold text-indigo-600">Ke - {{ $res['rank'] }}</td>
                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td colspan="4" class="p-4 text-sm text-center text-gray-500">Silakan lengkapi data alternatif dan kriteria terlebih dahulu</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ═══ MODALS ═══ --}}

    <!-- Modal Tambah Alternatif -->
    @if($showAdd)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="text-lg font-bold text-gray-800">Tambah Alternatif</h3>
                <button wire:click="$set('showAdd', false)" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <form wire:submit.prevent="addAlternatif" class="p-6">
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Alternatif</label>
                    <input type="text" wire:model="newNama" class="block w-full rounded-xl border-gray-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="Contoh: Produk A">
                </div>
                <div class="grid grid-cols-2 gap-4 mb-6">
                    @foreach($kriterias as $kriteria)
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">{{ $kriteria->nama }}</label>
                        <input type="text" wire:model="newScores.{{ $kriteria->id }}" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="Nilai">
                    </div>
                    @endforeach
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" wire:click="$set('showAdd', false)" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-gray-600 hover:bg-gray-100 transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-xl text-sm font-semibold hover:bg-blue-700 transition-colors shadow-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Modal Edit Alternatif -->
    @if($showEdit)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="text-lg font-bold text-gray-800">Edit Alternatif</h3>
                <button wire:click="$set('showEdit', false)" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <form wire:submit.prevent="updateAlternatif" class="p-6">
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Alternatif</label>
                    <input type="text" wire:model="editNama" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    @error('editNama') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div class="grid grid-cols-2 gap-4 mb-6">
                    @foreach($kriterias as $kriteria)
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">{{ $kriteria->nama }}</label>
                        <input type="text" wire:model="editScores.{{ $kriteria->id }}" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    @endforeach
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" wire:click="$set('showEdit', false)" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-gray-600 hover:bg-gray-100 transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-xl text-sm font-semibold hover:bg-blue-700 transition-colors shadow-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Modal Tambah Kriteria -->
    @if($showAddKriteria)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="text-lg font-bold text-gray-800">Tambah Kriteria</h3>
                <button wire:click="$set('showAddKriteria', false)" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <form wire:submit.prevent="addKriteria" class="p-6">
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Kriteria</label>
                    <input type="text" wire:model="newKriteriaNama" class="w-full rounded-xl border-gray-500 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="Masukkan nama kriteria">
                    @error('newKriteriaNama') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tipe</label>
                        <select wire:model="newKriteriaJenis" class="w-full rounded-xl border-gray-500 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            <option value="benefit">Benefit</option>
                            <option value="cost">Cost</option>
                        </select>
                        @error('newKriteriaJenis') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Bobot</label>
                        <input type="number" step="1" wire:model="newKriteriaBobot" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="Contoh: 10">
                        @error('newKriteriaBobot') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" wire:click="$set('showAddKriteria', false)" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-gray-600 hover:bg-gray-100 transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-xl text-sm font-semibold hover:bg-blue-700 transition-colors shadow-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Modal Edit Kriteria -->
    @if($showEditKriteria)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="text-lg font-bold text-gray-800">Edit Kriteria</h3>
                <button wire:click="$set('showEditKriteria', false)" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <form wire:submit.prevent="updateKriteria" class="p-6">
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Kriteria</label>
                    <input type="text" wire:model="editKriteriaNama" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    @error('editKriteriaNama') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tipe</label>
                        <select wire:model="editKriteriaJenis" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            <option value="benefit">Benefit</option>
                            <option value="cost">Cost</option>
                        </select>
                        @error('editKriteriaJenis') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Bobot</label>
                        <input type="number" step="1" wire:model="editKriteriaBobot" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                        @error('editKriteriaBobot') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" wire:click="$set('showEditKriteria', false)" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-gray-600 hover:bg-gray-100 transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-xl text-sm font-semibold hover:bg-blue-700 transition-colors shadow-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>