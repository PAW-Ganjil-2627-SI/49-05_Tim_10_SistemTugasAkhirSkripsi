<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataMahasiswa;

class DataMahasiswaController extends Controller
{
    public function daftar() {
        $dataMahasiswa = DataMahasiswa::orderByDesc('id')->get();
        return view('datamahasiswa.daftar', compact('dataMahasiswa'));
    }

    public function index() {
        return view('datamahasiswa.index');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'nim' => 'required|unique:datamahasiswa,nim',
            'angkatan' => 'required|integer',
            'sks_lulus' => 'required|integer',
            'status_keaktifan' => 'required|string'
        ]);

        $data['status'] = 'Pending';
        DataMahasiswa::create($data);

        return redirect()->route('datamahasiswa.daftar')->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function edit(DataMahasiswa $dataMahasiswa) {
        return view('datamahasiswa.edit', compact('dataMahasiswa'));
    }

    public function update(Request $request, DataMahasiswa $dataMahasiswa) {
        $data = $request->validate([
            'nim' => 'required|unique:datamahasiswa,nim,' . $dataMahasiswa->id,
            'angkatan' => 'required|integer',
            'sks_lulus' => 'required|integer',
            'status_keaktifan' => 'required|string'
        ]);

        $dataMahasiswa->update($data);

        return redirect()->route('datamahasiswa.daftar')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(DataMahasiswa $dataMahasiswa) {
        $dataMahasiswa->delete();
        return redirect()->route('datamahasiswa.daftar')->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
