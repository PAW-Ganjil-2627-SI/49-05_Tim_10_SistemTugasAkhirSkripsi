<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class CuacaSidangController extends Controller
{
    public function index()
    {
        $response = Http::get('https://api.bmkg.go.id/publik/prakiraan-cuaca', [
            'adm4' => '32.04.12.2005',
        ]);

        $json = $response->json();

        $lokasi = $json['lokasi']['desa'] . ', Kec. ' . $json['lokasi']['kecamatan'] . ', ' . $json['lokasi']['kotkab'];
        $daftarCuaca = $json['data'][0]['cuaca'][0];

        return view('ruang.cuaca', compact('lokasi', 'daftarCuaca'));
    }
}