<?php

namespace App\Http\Controllers;

use App\Models\ValidasiData;
use Auth;
use Illuminate\Http\Request;

class ValidasiDataController extends Controller
{
    public function index()
    {
        $nama = Auth::user()->name;
        $inisial = collect(explode(' ', $nama))
                ->map(fn($kata) => strtoupper(substr($kata, 0, 1)))
                ->implode('');
        $validasi = ValidasiData::with('penduduk.kartuKeluarga')->latest()->paginate(5, ['*'], 'validasi_page');

        return view('validasi.index', compact('nama', 'inisial', 'validasi'));
    }

    public function updateStatus(Request $request, $id_validasi)
    {
        $request->validate([
            'status_validasi' => 'required|in:diterima,ditolak',
        ]);

        $validasi = ValidasiData::findOrFail($id_validasi);

        // Cegah validasi ulang (opsional tapi disarankan)
        if ($validasi->status_validasi !== 'pending') {
            return response()->json([
                'message' => 'Data sudah divalidasi'
            ], 422);
        }

        $validasi->update([
            'status_validasi'   => $request->status_validasi,
            'tanggal_validasi'  => now(),
        ]);

        return response()->json([
            'message' => 'Status validasi berhasil diperbarui'
        ]);
    }
}
