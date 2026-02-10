<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        return view('layanan.index');
    }

    public function jokiWebsite()
    {
        return view('layanan.joki-website');
    }

    public function desainGrafis()
    {
        return view('layanan.desain-grafis');
    }

    public function paketBundling()
    {
        return view('layanan.paket-bundling');
    }
}




