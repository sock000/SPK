<?php
require 'vendor/autoload.php';
require 'bootstrap/app.php';

use App\Models\Alternatif;
use App\Models\Kriteria;

$kriterias = Kriteria::all();
$alternatifs = Alternatif::with('penilaians')->get();

foreach($alternatifs->take(4) as $alt) {
    echo "=== " . $alt->nama . " ===\n";
    $skor = 0;
    
    $totalBobot = $kriterias->sum('bobot');
    
    foreach($alt->penilaians as $pen) {
        $nilai = $pen->nilai;
        $kriteria = $kriterias->find($pen->kriteria_id);
        $bobot = $kriteria->bobot;
        
        // Normalisasi
        $normalisasi = $nilai / 100;
        
        // Bobot ternormalisasi
        $bobot_norm = $bobot / $totalBobot;
        
        // Kontribusi = bobot ternormalisasi × normalisasi
        $kontribusi = $bobot_norm * $normalisasi;
        
        $skor += $kontribusi;
        
        echo "{$kriteria->nama}: {$nilai} → Norm: " . number_format($normalisasi, 4) . 
             ", W: " . number_format($bobot_norm, 4) . 
             ", Kontribusi: " . number_format($kontribusi, 4) . "\n";
    }
    
    echo "TOTAL Vi: " . number_format($skor, 4) . " (3 desimal: " . number_format($skor, 3) . ")\n\n";
}
