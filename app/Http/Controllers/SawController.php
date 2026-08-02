<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\Alternatif;
use Illuminate\Support\Facades\Auth;

class SawController extends Controller
{
    public function analisis()
    {
        // if (!Auth::check()) {
        //     return redirect()->route('login');
        // }
        return view('analisis');
    }
}
