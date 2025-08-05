<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KarangTaruna;
use App\Models\Bpd;
use App\Models\Lpmd;

class OrganisasiController extends Controller
{
    public function index()
    {
        $karangTaruna = KarangTaruna::all();
        $bpds = Bpd::all();
        $lpmds = Lpmd::all();

        return view('organisasi.index', compact('karangTaruna', 'bpds', 'lpmds'));
    }
}
