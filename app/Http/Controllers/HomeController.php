<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\Satwa;
use App\Models\Testimoni;
use App\Models\InformasiUmum;

class HomeController extends Controller
{
    public function index()
    {
        $fasilitas = Fasilitas::all();
        $satwa = Satwa::all();
        $testimoni = Testimoni::all();
        $informasi = InformasiUmum::pluck('nilai', 'kunci')->toArray();

        return view('home', compact('fasilitas', 'satwa', 'testimoni', 'informasi'));
    }

    public function waterboom()
    {
        return view('waterboom');
    }

    public function tamanSatwa()
    {
        $satwa = Satwa::all();
        return view('taman-satwa', compact('satwa'));
    }
}