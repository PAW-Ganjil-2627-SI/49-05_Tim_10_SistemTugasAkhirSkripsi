<?php

namespace App\Http\Controllers;

use App\Models\TopikBidangIlmu;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Http;

class TopikBidangIlmuController extends Controller implements HasMiddleware
{
    
    public static function middleware(): array
    {
        return 
        [
        new Middleware('auth', except: ['index', 'create', 'store', 'publikApi']),
        ];
    }

    //Read
    public function index()
    {
        $topik_bidang_ilmu = TopikBidangIlmu::all();
        return view('topik.index', compact('topik_bidang_ilmu'));

    }

   //create
    public function create()
    {
        return view('topik.tambah');
    }

    public function store(Request $request)
    {
        $request->validate([
        'Rumpun_Ilmu' => 'required',
        'Pengelolaan_Taksonomi_Topik_Riset' => 'required',
        'Deskripsi_Fokus' => 'required',
        'Kata_Kunci_Penelitian' => 'required',
        ]);

        TopikBidangIlmu::create($request->all());

        return redirect()->route('topik.index')->with('success', 'Data topik berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    //update
    public function edit(string $id)
    {
        $topik = TopikBidangIlmu::findOrFail($id);
        return view('topik.edit', compact('topik'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $topikBidangIlmu = TopikBidangIlmu::findOrFail($id);
        if ($request->user()->can('update', $topikBidangIlmu)) {
            // Jika Admin atau Operator dengan hak penuh, validasi semua kolom
            $data = $request->validate([
                'Rumpun_Ilmu' => 'required|string|max:255',
                'Pengelolaan_Taksonomi_Topik_Riset' => 'required|string',
                'Deskripsi_Fokus' => 'required|string',
                'Kata_Kunci_Penelitian' => 'required|string',
            ]);
        } else {
            // Jika ada batasan kolom tertentu untuk role lain
            $data = $request->validate([
            'Deskripsi_Fokus' => 'required|string',
            ]);
        }
        $topikBidangIlmu->update($data);
        return redirect()->route('topik.index')->with('success', 'Data berhasil diperbarui.');
    }
    
    //delate
    public function destroy(string $id)
    {
    if (! auth()->user()?->hasRole('admin')) {
        abort(403, 'Akses ditolak! Operator tidak memiliki izin menghapus data.');
    }

    $topik = TopikBidangIlmu::findOrFail($id);
    $topik->delete();

    return redirect()->route('topik.index')->with('success', 'Data topik berhasil dihapus!');
    }

    public function publikApi()
    {
        $response = Http::timeout(30)->get('https://api.openalex.org/topics');
        $json = $response->json();
        //dd($json);
        $total = $json['meta']['count'] ?? 0;
        $daftar = $json['results'] ?? [];

        return view('topik.api', compact('total', 'daftar'));
    }
}