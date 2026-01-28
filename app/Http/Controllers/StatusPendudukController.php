<?php

namespace App\Http\Controllers;

use App\Models\JenisStatus;
use App\Models\StatusPenduduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StatusPendudukController extends Controller
{
    public function index()
    {
        $nama = Auth::user()->name;
        $inisial = collect(explode(' ', $nama))
                ->map(fn($kata) => strtoupper(substr($kata, 0, 1)))
                ->implode('');
        $status = StatusPenduduk::with(['penduduk.kartuKeluarga', 'jenis'])->latest()->paginate(5, ['*'], 'status_page');
        $jenis_status = JenisStatus::all();

        return view('status.index', compact('nama', 'inisial', 'status', 'jenis_status'));
    }

    public function update_status(Request $request, $id)
    {
        $request->validate([
            'status' => 'required',
            'keterangan' => 'required'
        ]);

        $item = StatusPenduduk::findOrFail($id);
        $item->update([
            'jenis_status' => $request->status,
            'keterangan' => $request->keterangan
        ]);

        return response()->json(['success' => 'Data berhasil diubah']);
    }
}
