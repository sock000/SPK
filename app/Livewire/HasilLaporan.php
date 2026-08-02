<?php

namespace App\Livewire;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use Livewire\Component;
use Livewire\WithPagination;

class HasilLaporan extends Component
{
    use WithPagination;

    public $search = '';
    public $filterKriteria = '';
    public $sortBy = 'rank';

    protected $queryString = [
        'search' => ['except' => ''],
        'filterKriteria' => ['except' => ''],
        'sortBy' => ['except' => 'rank'],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function getSawResults()
    {
        $kriterias = Kriteria::all();
        $alternatifs = Alternatif::with('penilaians')->get();

        if ($alternatifs->isEmpty() || $kriterias->isEmpty()) {
            return [];
        }

        // Populate inputScores
        $inputScores = [];
        foreach ($alternatifs as $alt) {
            foreach ($alt->penilaians as $pen) {
                $inputScores[$alt->id][$pen->kriteria_id] = $pen->nilai;
            }
        }

        // Bangun matriks
        $matriks = [];
        foreach ($alternatifs as $alt) {
            $baris = [];
            foreach ($kriterias as $kriteria) {
                $baris[$kriteria->id] = $inputScores[$alt->id][$kriteria->id] ?? 0;
            }
            $matriks[$alt->id] = $baris;
        }

        // Normalisasi (Benefit: nilai/100, Cost: (100-nilai)/100)
        $normalisasi = [];
        foreach ($alternatifs as $alt) {
            $baris = [];
            foreach ($kriterias as $kriteria) {
                $nilai = $matriks[$alt->id][$kriteria->id];
                if ($kriteria->jenis === 'benefit') {
                    $baris[$kriteria->id] = $nilai / 100;
                } else {
                    $baris[$kriteria->id] = (100 - $nilai) / 100;
                }
            }
            $normalisasi[$alt->id] = $baris;
        }

        // Normalisasi bobot
        $totalBobot = $kriterias->sum('bobot') ?: 1;
        $bobot = [];
        foreach ($kriterias as $kriteria) {
            $bobot[$kriteria->id] = $kriteria->bobot / $totalBobot;
        }

        // Nilai preferensi (Vi)
        $daftarHasil = [];
        foreach ($alternatifs as $alt) {
            $skor = 0;
            foreach ($kriterias as $kriteria) {
                $nilaiNormal = $normalisasi[$alt->id][$kriteria->id];
                $skor += $bobot[$kriteria->id] * $nilaiNormal;
            }
            $daftarHasil[$alt->id] = [
                'id' => $alt->id,
                'nama' => $alt->nama,
                'kode' => $alt->kode,
                'vi' => $skor,
                'alternatif' => $alt,
            ];
        }

        // Urutkan menurun
        usort($daftarHasil, fn($a, $b) => $b['vi'] <=> $a['vi']);

        // Tambah rank
        $rank = 1;
        foreach ($daftarHasil as &$r) {
            $r['rank'] = $rank++;
        }

        // Filter berdasarkan search
        if (!empty($this->search)) {
            $searchTerm = strtolower($this->search);
            $daftarHasil = array_filter($daftarHasil, function($item) use ($searchTerm) {
                return str_contains(strtolower($item['nama']), $searchTerm) ||
                       str_contains(strtolower($item['kode']), $searchTerm);
            });
        }

        return $daftarHasil;
    }

    public function cetakPDF()
    {
        $results = $this->getSawResults();
        
        // Pastikan sudah install: composer require barryvdh/laravel-dompdf
        $pdf = \PDF::loadView('laporan.pdf', ['results' => $results])
                   ->setPaper('a4', 'landscape');
        
        return $pdf->download('laporan-ranking-' . now()->format('Y-m-d-H-i-s') . '.pdf');
    }

    public function render()
    {
        return view('livewire.hasil-laporan', [
            'results' => $this->getSawResults(),
            'kriterias' => Kriteria::all(),
        ]);
    }
}
