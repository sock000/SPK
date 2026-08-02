<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Alternatif;
use App\Models\Penilaian;
use Illuminate\Support\Facades\Cache;

class LaporanController extends Controller
{
    public function index()
    {
        $totalKriteria = Kriteria::count();
        $totalSiswa = Alternatif::count();
        $totalPenilaian = Penilaian::count();

        // Hitung waktu update terakhir
        $lastUpdate = Cache::get('saw_last_calculated')
                      ?? Penilaian::latest('updated_at')->value('updated_at')
                      ?? Alternatif::latest('updated_at')->value('updated_at')
                      ?? Kriteria::latest('updated_at')->value('updated_at');

        return view('laporan', compact('totalKriteria', 'totalSiswa', 'totalPenilaian', 'lastUpdate'));
    }

    public function cetakPDF()
    {
        $kriterias   = Kriteria::all();
        $alternatifs = Alternatif::with('penilaians')->get();

        if ($alternatifs->isEmpty() || $kriterias->isEmpty()) {
            return back()->with('error', 'Data alternatif atau kriteria kosong.');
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
                $skor += $bobot[$kriteria->id] * $normalisasi[$alt->id][$kriteria->id];
            }
            $daftarHasil[$alt->id] = [
                'id'         => $alt->id,
                'nama'       => $alt->nama,
                'kode'       => $alt->kode,
                'vi'         => $skor,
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

        // Generate PDF melalui controller (bukan Livewire) sehingga binary response valid
        $pdf = \PDF::loadView('laporan.pdf', ['results' => $daftarHasil])
                   ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-ranking-' . now()->format('Y-m-d-H-i-s') . '.pdf');
    }
}
