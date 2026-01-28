<?php

namespace App\Http\Controllers;

use App\Models\Kecamatan;
use App\Models\Kelurahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WilayahController extends Controller
{
    public function index()
    {
        $nama = Auth::user()->name;
        $inisial = collect(explode(' ', $nama))
                ->map(fn($kata) => strtoupper(substr($kata, 0, 1)))
                ->implode('');
        $kecamatan = Kecamatan::with('kelurahan')->latest()->paginate(5, ['*'], 'kecamatan_page');
        $kelurahan = Kelurahan::with('kecamatan')->latest()->paginate(5, ['*'], 'kelurahan_page');

        return view('wilayah.index', compact('nama', 'inisial', 'kecamatan', 'kelurahan'));
    }

    public function store_kelurahan(Request $request)
    {
        $request->validate([
            'id_kecamatan' => 'required',
            'nama_kelurahan' => 'required'
        ]);

        Kelurahan::create([
            'id_kecamatan' => $request->id_kecamatan,
            'nama_kelurahan' => $request->nama_kelurahan
        ]);

        return response()->json(['success' => 'Data berhasil ditambahkan']);
    }

    public function update_kelurahan(Request $request, $id)
    {
        $request->validate([
            'id_kecamatan' => 'required',
            'nama_kelurahan' => 'required'
        ]);

        $item = Kelurahan::findOrFail($id);
        $item->update([
            'id_kecamatan' => $request->id_kecamatan,
            'nama_kelurahan' => $request->nama_kelurahan
        ]);

        return response()->json(['success' => 'Data berhasil diubah']);
    }

    public function destroy_kelurahan($id)
    {
        Kelurahan::find($id)->delete();
        return response()->json(['success' => 'Data berhasil dihapus']);
    }

    public function update_kecamatan(Request $request, $id)
    {
        $request->validate([
            'nama_kecamatan' => 'required'
        ]);

        $item = Kecamatan::findOrFail($id);
        $item->update([
            'nama_kecamatan' => $request->nama_kecamatan
        ]);

        return response()->json(['success' => 'Data berhasil diubah']);
    }

    public function destroy_kecamatan($id)
    {
        Kecamatan::find($id)->delete();
        return response()->json(['success' => 'Data berhasil dihapus']);
    }
}
