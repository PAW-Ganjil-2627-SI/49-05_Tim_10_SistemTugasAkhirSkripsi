<?php

namespace App\Http\Controllers;

use App\Models\DataMahasiswa;
use App\Models\Dosen;
use App\Models\Prodi;
use App\Models\Ruang;
use App\Models\TopikBidangIlmu;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $role = $user?->role ?? 'guest';

        $stats = [
            'mahasiswa' => DataMahasiswa::count(),
            'dosen'     => Dosen::count(),
            'topik'     => TopikBidangIlmu::count(),
            'ruang'     => Ruang::count(),
            'prodi'     => Prodi::count(),
        ];

        $mahasiswaTerbaru = DataMahasiswa::with(['prodi', 'dosen', 'topik', 'ruang'])
            ->latest('id')
            ->take(5)
            ->get();

        return view('dashboard', compact('user', 'role', 'stats', 'mahasiswaTerbaru'));
    }
}