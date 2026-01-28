<?php

namespace App\Http\Controllers;

use App\Models\KartuKeluarga;
use App\Models\Kelurahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KartuKeluargaController extends Controller
{
    public function index()
    {
        $nama = Auth::user()->name;
        $inisial = collect(explode(' ', $nama))
            ->map(fn($kata) => strtoupper(substr($kata, 0, 1)))
            ->implode('');
        $kelurahan = Kelurahan::with('kecamatan')->get();
        $kartuKeluarga = KartuKeluarga::with('kelurahan.kecamatan')->latest()->paginate(5, ['*'], 'kk_page');

        return view('kk.index', compact('nama', 'inisial', 'kelurahan', 'kartuKeluarga'));
    }

    public function store_kk(Request $request)
    {
        $request->validate([
            'no_kk' => 'required|numeric|min:1',
            'id_kelurahan' => 'required',
            'nama_lengkap' => 'required',
            'alamat' => 'required'
        ]);

        KartuKeluarga::create([
            'no_kk' => $request->no_kk,
            'id_kelurahan' => $request->id_kelurahan,
            'nama_lengkap' => $request->nama_lengkap,
            'alamat' => $request->alamat
        ]);

        return response()->json(['success' => 'Data berhasil ditambahkan']);
    }

    public function update_kk(Request $request, $id)
    {
        $request->validate([
            'no_kk' => 'required|numeric|min:1',
            'id_kelurahan' => 'required',
            'nama_lengkap' => 'required',
            'alamat' => 'required'
        ]);

        $item = KartuKeluarga::findOrFail($id);
        $item->update([
            'no_kk' => $request->no_kk,
            'id_kelurahan' => $request->id_kelurahan,
            'nama_lengkap' => $request->nama_lengkap,
            'alamat' => $request->alamat
        ]);

        return response()->json(['success' => 'Data berhasil diubah']);
    }

    public function destroy_kk($id)
    {
        KartuKeluarga::find($id)->delete();
        return response()->json(['success' => 'Data berhasil dihapus']);
    }
}
