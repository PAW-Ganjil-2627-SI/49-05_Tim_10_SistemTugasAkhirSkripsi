<?php

namespace App\Http\Controllers;

use App\Models\Ruang;
use Illuminate\Http\Request;

class RuangController extends Controller
{
    public function daftar()
    {
        $ruangs = Ruang::all();
        return view('ruang.daftar', compact('ruangs')); // //
    }

    public function index()
    {
        $ruangs = Ruang::all();
        return view('ruang.index', compact('ruangs'));
    }

    public function create()
    {
        return redirect()->route('ruang.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_ruang' => 'required|string|max:20|unique:tb_ruang,kode_ruang',
            'nama_ruang' => 'required|string|max:100',
            'no_gedung'  => 'required|string|max:100',
            'kapasitas'  => 'required|integer|min:1',
            'fasilitas'  => 'nullable',
            //test bla bla //
        ]);

        $validated['fasilitas'] = is_array($request->fasilitas)
            ? implode(', ', $request->fasilitas)
            : ($request->input('fasilitas') ?? '');

        Ruang::create($validated);

        return redirect()->route('ruang.index')->with('success', 'Data ruang sidang berhasil ditambahkan.');
    }

    public function show($kode_ruang)
    {
        return redirect()->route('ruang.index');
    }

    public function edit($kode_ruang)
    {
        $ruang = Ruang::where('kode_ruang', $kode_ruang)->firstOrFail();
        return view('ruang.edit', compact('ruang'));
    }

    public function update(Request $request, $kode_ruang)
    {
        $ruang = Ruang::where('kode_ruang', $kode_ruang)->firstOrFail();

        $validated = $request->validate([
            'kode_ruang' => 'required|string|max:20|unique:tb_ruang,kode_ruang,' . $ruang->kode_ruang . ',kode_ruang',
            'nama_ruang' => 'required|string|max:100',
            'no_gedung'  => 'required|string|max:100',
            'kapasitas'  => 'required|integer|min:1',
            'fasilitas'  => 'nullable',
        ]);

        $validated['fasilitas'] = is_array($request->fasilitas)
            ? implode(', ', $request->fasilitas)
            : ($request->input('fasilitas') ?? '');

        $ruang->update($validated);

        return redirect()->route('ruang.index')->with('success', 'Data ruang sidang berhasil diperbarui.');
    }

    public function destroy($kode_ruang)
    {
        $ruang = Ruang::where('kode_ruang', $kode_ruang)->firstOrFail();
        $ruang->delete();

        return redirect()->route('ruang.index')->with('success', 'Data ruang sidang berhasil dihapus.');
    }
}