<?php

namespace App\Livewire;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Cache;

class AnalisisInput extends Component
{
    public mixed $kriterias;
    public mixed $alternatifs;
    public $inputScores = [];

    // Add 
    public $showAdd = false;
    public $newKode = '';
    public $newNama = '';
    public $newScores = [];

    // Edit  for alternatif
    public $showEdit = false;
    public ?int $editId = null;
    public $editKode = '';
    public $editNama = '';
    public $editScores = [];

    // Edit  for kriteria
    public $showEditKriteria = false;
    public ?int $editKriteriaId = null;
    public $editKriteriaNama = '';
    public $editKriteriaBobot = '';
    public $editKriteriaJenis = 'benefit';

    // Add kriteria 
    public $showAddKriteria = false;
    public $newKriteriaNama = '';
    public $newKriteriaBobot = '';
    public $newKriteriaJenis = 'benefit';

    // Active tab
    public $activeTab = 'input-data';

    public function mount()
    {
        $this->ensureDefaultKriterias();
        $this->loadData();
        
        // Ambil query parameter 'tab' jika ada
        $tab = request()->query('tab');
        
        if ($tab && in_array($tab, ['input-data', 'kriteria-bobot', 'analisis-data'])) {
            $this->activeTab = $tab;
        }
    }

    public function loadData()
    {
        $this->kriterias = Kriteria::all();
        $this->alternatifs = Alternatif::with('penilaians')->get();

        // Populate inputScores for the grid
        $this->inputScores = [];
        foreach ($this->alternatifs as $alt) {
            foreach ($alt->penilaians as $pen) {
                $this->inputScores[$alt->id][$pen->kriteria_id] = $pen->nilai;
            }
        }
    }

    public function ensureDefaultKriterias()
    {
        if (Kriteria::count() === 0) {
            $defaults = [];
            foreach ($defaults as $d) {
                Kriteria::create($d);
            }
        }
    }

    /* ─── ALTERNATIF CRUD ─── */

    public function openAdd()
    {
        $lastAlt = Alternatif::orderBy('id', 'desc')->first();
        if (!$lastAlt) {
            $this->newKode = 'A01';
        } else {
            $lastId = $lastAlt->id;
            if ($lastId < 9) {
                $this->newKode = 'A0' . ($lastId + 1);
            } else {
                $this->newKode = 'A' . ($lastId + 1);
            }
        }
        $this->newNama = '';
        $this->newScores = [];
        $this->resetErrorBag();
        $this->showAdd = true;
    }

    public function addAlternatif()
    {
        $this->validate([
            'newKode' => 'required',
            'newNama' => 'required'
        ]);

        $alt = Alternatif::create([
            'kode' => $this->newKode,
            'nama' => $this->newNama
        ]);

        if (is_array($this->newScores)) {
            foreach ($this->kriterias as $kriteria) {
                $nilaiInput = $this->newScores[$kriteria->id] ?? 0;
                if ($nilaiInput !== '' && $nilaiInput !== null) {
                    Penilaian::create([
                        'alternatif_id' => $alt->id,
                        'kriteria_id' => $kriteria->id,
                        'nilai' => (float) $nilaiInput
                    ]);
                }
            }
        }

        $this->showAdd = false;
        $this->newKode = '';
        $this->newNama = '';
        $this->newScores = [];
        $this->loadData();
        $this->dispatch('notify', message: 'Data Berhasil Disimpan');
    }

    public function openEdit(int $id)
    {
        $alt = Alternatif::with('penilaians')->findOrFail($id);
        $this->editId   = $alt->id;
        $this->editKode = $alt->kode;
        $this->editNama = $alt->nama;
        $this->editScores = [];
        foreach ($alt->penilaians as $pen) {
            $this->editScores[$pen->kriteria_id] = $pen->nilai;
        }
        $this->resetErrorBag();
        $this->showEdit = true;
    }

    public function updateAlternatif()
    {
        $this->validate([
            'editKode' => 'required',
            'editNama' => 'required|min:2'
        ]);

        $alt = Alternatif::findOrFail($this->editId);
        $alt->update([
            'kode' => $this->editKode,
            'nama' => $this->editNama
        ]);

        if (is_array($this->editScores)) {
            foreach ($this->kriterias as $kriteria) {
                $nilaiInput = $this->editScores[$kriteria->id] ?? 0;
                if ($nilaiInput !== '' && $nilaiInput !== null) {
                    Penilaian::updateOrCreate(
                        ['alternatif_id' => $alt->id, 'kriteria_id' => $kriteria->id],
                        ['nilai' => (float) $nilaiInput]
                    );
                }
            }
        }

        $this->showEdit = false;
        $this->editId = null;
        $this->editScores = [];
        $this->loadData();
        $this->dispatch('notify', message: 'Data Berhasil Disimpan');
    }

    public function deleteAlternatif(int $id)
    {
        $alt = Alternatif::findOrFail($id);
        $alt->penilaians()->delete();
        $alt->delete();
        $this->loadData();
        $this->dispatch('notify', message: 'Data Berhasil Dihapus');
    }

    /* ─── KRITERIA CRUD ─── */

    public function openAddKriteria()
    {
        $this->newKriteriaNama  = '';
        $this->newKriteriaBobot = '';
        $this->newKriteriaJenis = 'benefit';
        $this->resetErrorBag();
        $this->showAddKriteria = true;
    }

    public function addKriteria()
    {
        $this->validate([
            'newKriteriaNama'  => 'required|min:2',
            'newKriteriaBobot' => 'required|integer|min:1|max:100',
            'newKriteriaJenis' => 'required|in:benefit,cost',
        ]);

        $totalSekarang = Kriteria::sum('bobot');
        if ($totalSekarang + $this->newKriteriaBobot > 100) {
            $sisa = 100 - $totalSekarang;
            $this->addError('newKriteriaBobot', "Total bobot melebihi 100%. Sisa kuota bobot: $sisa%");
            return;
        }

        $lastKriteria = Kriteria::orderBy('id', 'desc')->first();
        $nextNumber = 1;
        if ($lastKriteria) {
            if (preg_match('/(\d+)$/', $lastKriteria->kode, $matches)) {
                $nextNumber = intval($matches[1]) + 1;
            } else {
                $nextNumber = $lastKriteria->id + 1;
            }
        }
        
        $newKode = 'C' . $nextNumber;
        while(Kriteria::where('kode', $newKode)->exists()) {
            $nextNumber++;
            $newKode = 'C' . $nextNumber;
        }

        Kriteria::create([
            'kode'  => $newKode,
            'nama'  => $this->newKriteriaNama,
            'bobot' => $this->newKriteriaBobot,
            'jenis' => $this->newKriteriaJenis,
        ]);

        $this->showAddKriteria = false;
        $this->loadData();
        $this->dispatch('notify', message: 'Kriteria berhasil ditambahkan');
    }

    public function openEditKriteria(int $id)
    {
        $k = Kriteria::findOrFail($id);
        $this->editKriteriaId    = $k->id;
        $this->editKriteriaNama  = $k->nama;
        $this->editKriteriaBobot = $k->bobot;
        $this->editKriteriaJenis = $k->jenis;
        $this->resetErrorBag();
        $this->showEditKriteria = true;
    }

    public function updateKriteria()
    {
        $this->validate([
            'editKriteriaNama'  => 'required|min:2',
            'editKriteriaBobot' => 'required|integer|min:1|max:100',
            'editKriteriaJenis' => 'required|in:benefit,cost',
        ]);

        $totalLainnya = Kriteria::where('id', '!=', $this->editKriteriaId)->sum('bobot');
        if ($totalLainnya + $this->editKriteriaBobot > 100) {
            $sisa = 100 - $totalLainnya;
            $this->addError('editKriteriaBobot', "Total bobot melebihi 100%. Sisa kuota bobot: $sisa%");
            return;
        }

        Kriteria::findOrFail($this->editKriteriaId)->update([
            'nama'  => $this->editKriteriaNama,
            'bobot' => $this->editKriteriaBobot,
            'jenis' => $this->editKriteriaJenis,
        ]);

        $this->showEditKriteria = false;
        $this->editKriteriaId = null;
        $this->loadData();
        $this->dispatch('notify', message: 'Kriteria berhasil diperbarui');
    }

    public function deleteKriteria(int $id)
    {
        Penilaian::where('kriteria_id', $id)->delete();
        Kriteria::findOrFail($id)->delete();
        $this->loadData();
        $this->dispatch('notify', message: 'Kriteria berhasil dihapus');
    }

    /* ─── SCORE UPDATE ─── */

    public function updateScore(int $alternatifId, int $kriteriaId, mixed $value)
    {
        if ($value === '' || $value === null) return;

        Penilaian::updateOrCreate(
            ['alternatif_id' => $alternatifId, 'kriteria_id' => $kriteriaId],
            ['nilai' => (float) $value]
        );

        $this->inputScores[$alternatifId][$kriteriaId] = (float) $value;
        $this->dispatch('notify', message: 'Nilai diperbarui');
    }

    /* ─── PERHITUNGAN SAW ─── */

    public function getSawResults()
    {
        if ($this->alternatifs->isEmpty() || $this->kriterias->isEmpty()) {
            return [];
        }

        $kriterias   = $this->kriterias;
        $alternatifs = $this->alternatifs;

        // Bangun matriks awal
        $matriks = [];
        foreach ($alternatifs as $alt) {
            $baris = [];
            foreach ($kriterias as $kriteria) {
                $baris[$kriteria->id] = $this->inputScores[$alt->id][$kriteria->id] ?? 0;
            }
            $matriks[$alt->id] = $baris;
        }

        // Hitung maksimal & minimal tiap kriteria
        $maksimal = [];
        $minimal = [];
        foreach ($kriterias as $kriteria) {
            $kolom = array_column($matriks, $kriteria->id);
            $maksimal[$kriteria->id] = max($kolom) ?: 1;
            $minimal[$kriteria->id] = min($kolom) ?: 1;
        }

        // Normalisasi (Tanpa pembulatan terlalu dini untuk menjaga akurasi rumus r_ij)
        $normalisasi = [];
        foreach ($alternatifs as $alt) {
            $baris = [];
            foreach ($kriterias as $kriteria) {
                $nilai = $matriks[$alt->id][$kriteria->id];
                if ($kriteria->jenis === 'benefit') {
                    $baris[$kriteria->id] = $maksimal[$kriteria->id] > 0 ? ($nilai / $maksimal[$kriteria->id]) : 0;
                } else {
                    $baris[$kriteria->id] = $nilai > 0 ? ($minimal[$kriteria->id] / $nilai) : 0;
                }
            }
            $normalisasi[$alt->id] = $baris;
        }

        // Normalisasi bobot (wj) agar total bobot relatif = 1
        $totalBobot = $kriterias->sum('bobot') ?: 1;
        $bobot = [];
        foreach ($kriterias as $kriteria) {
            $bobot[$kriteria->id] = $kriteria->bobot / $totalBobot;
        }

        // Nilai preferensi (Vi = sum(wj * rij))
        $daftarHasil = [];
        foreach ($alternatifs as $alt) {
            $skor = 0;
            $komponen = [];
            foreach ($kriterias as $kriteria) {
                $nilaiNormal = $normalisasi[$alt->id][$kriteria->id];
                // Kalikan bobot dengan nilai normalisasi tanpa pembulatan antara
                $nilaiBobot = $bobot[$kriteria->id] * $nilaiNormal;
                $skor += $nilaiBobot;
                $komponen[$kriteria->id] = ['rij' => $nilaiNormal, 'wij' => $nilaiBobot];
            }
            $daftarHasil[$alt->id] = [
                'alternatif'  => $alt,
                'normalized'  => $normalisasi[$alt->id],
                'components'  => $komponen,
                'vi'          => $skor, // Pembulatan dilakukan di akhir penjumlahan dengan 3 desimal
            ];
        }

        // Urutkan menurun
        usort($daftarHasil, fn($a, $b) => $b['vi'] <=> $a['vi']);

        $rank = 1;
        foreach ($daftarHasil as &$r) {
            $r['rank'] = $rank++;
        }

        return [
            'matrix'     => $matriks,
            'maxVal'     => $maksimal,
            'minVal'     => $minimal,
            'normalized' => $normalisasi,
            'weights'    => $bobot,
            'results'    => $daftarHasil,
            'kriterias'  => $kriterias,
            'alternatifs' => $alternatifs,
        ];
    }

    public function hitungUlang()
    {
        $this->loadData();
        Cache::put('saw_last_calculated', now(), now()->addDays(30));
        $this->dispatch('notify', message: 'Data perhitungan SAW berhasil diperbarui!');
    }

    public function setTab(string $tab)
    {
        $this->activeTab = $tab;
    }

    public function render()
    {
        // Ensure data is loaded if properties are empty
        if (!$this->kriterias || $this->kriterias->isEmpty()) {
            $this->loadData();
        }

        return view('livewire.analisis-input', [
            'sawResults' => $this->activeTab === 'analisis-data' ? $this->getSawResults() : [],
        ]);
    }
}
