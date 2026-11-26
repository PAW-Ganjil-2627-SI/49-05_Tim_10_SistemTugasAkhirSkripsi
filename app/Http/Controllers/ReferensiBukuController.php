<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class ReferensiBukuController extends Controller
{
    public function index()
    {
        $response = Http::timeout(30)->get('https://openlibrary.org/search.json', [
            'q' => 'sistem informasi',
        ]);

        $json = $response->json();

        $totalBuku = $json['numFound'] ?? 0;
        $daftarBuku = array_slice($json['docs'] ?? [], 0, 10);

        return view('dosen.referensi', compact('totalBuku', 'daftarBuku'));
    }
}