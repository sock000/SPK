<?php

namespace App\Livewire;

use App\Models\Alternatif;
use App\Models\Kriteria;
use Livewire\Component;

class HasilAnalisisGuest extends Component
{
    public $search = '';

    public function getSawResults()
    {
        $kriterias = Kriteria::all();
        
        // Load ALL alternatifs for correct SAW calculation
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

        // Bangun matriks awal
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

        // Normalisasi bobot agar total bobot = 1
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
                'nama' => $alt->nama,
                'kode' => $alt->kode,
                'vi'   => $skor,
            ];
        }

        // Urutkan menurun berdasarkan preferensi
        usort($daftarHasil, fn($a, $b) => $b['vi'] <=> $a['vi']);

        $rank = 1;
        foreach ($daftarHasil as &$r) {
            $r['rank'] = $rank++;
        }

        // Filter the results in memory if a search query is set
        if (!empty($this->search)) {
            $searchTerm = strtolower($this->search);
            $daftarHasil = array_filter($daftarHasil, function($item) use ($searchTerm) {
                return str_contains(strtolower($item['nama']), $searchTerm) ||
                       str_contains(strtolower($item['kode']), $searchTerm);
            });
        }

        return $daftarHasil;
    }

    public function render()
    {
        return view('livewire.hasil-analisis-guest', [
            'results' => $this->getSawResults(),
        ]);
    }
}
