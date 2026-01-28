<?php

namespace App\Http\Controllers;

use App\Models\Agama;
use App\Models\JenisStatus;
use App\Models\KartuKeluarga;
use App\Models\Penduduk;
use App\Models\StatusPenduduk;
use App\Models\ValidasiData;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PendudukExport;

class PendudukController extends Controller
{
    public function index()
    {
        $nama = Auth::user()->name;
        $inisial = collect(explode(' ', $nama))
            ->map(fn($kata) => strtoupper(substr($kata, 0, 1)))
            ->implode('');
        $agama = Agama::all();
        $jenis_status = JenisStatus::all();
        $kartuKeluarga = KartuKeluarga::all();
        $penduduks = Penduduk::with('agama', 'kartuKeluarga', 'validasi')->latest()->paginate(5, ['*'], 'penduduk_page');

        return view('penduduk.index', compact('nama', 'inisial', 'penduduks', 'agama', 'kartuKeluarga', 'jenis_status'));
    }

    public function store_penduduk(Request $request)
    {
        $request->validate([
            'nik' => 'required|numeric|min:1',
            'no_kk' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'jenis_kelamin' => 'required',
            'status_hubungan_keluarga' => 'required',
            'id_agama' => 'required'
        ]);

        if ($request->status_hubungan_keluarga === 'Suami' && $request->jenis_kelamin !== 'L') {
            return response()->json(['error' => 'Status Suami hanya untuk Laki-laki'], 422);
        }

        if ($request->status_hubungan_keluarga === 'Istri' && $request->jenis_kelamin !== 'P') {
            return response()->json(['error' => 'Status Istri hanya untuk Perempuan'], 422);
        }

        DB::beginTransaction();

        try {
            $penduduk = Penduduk::create([
                'nik' => $request->nik,
                'no_kk' => $request->no_kk,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'jenis_kelamin' => $request->jenis_kelamin,
                'status_hubungan_keluarga' => $request->status_hubungan_keluarga,
                'id_agama' => $request->id_agama,
                'nik_ibu' => $request->nik_ibu,
                'nik_ayah' => $request->nik_ayah,
            ]);

            if ($request->jenis_status == 1) {
                StatusPenduduk::create([
                    'nik' => $penduduk->nik,
                    'jenis_status' => 1,
                    'tanggal_status' => now(),
                    'keterangan' => 'Penduduk baru terdaftar',
                ]);
            } else if($request->jenis_status == 2) {
                StatusPenduduk::create([
                    'nik' => $penduduk->nik,
                    'jenis_status' => 2,
                    'tanggal_status' => now(),
                    'keterangan' => 'Penduduk asli terdaftar',
                ]);
            }

            ValidasiData::create([
                'nik' => $penduduk->nik,
                'status_validasi' => 'pending',
                'tanggal_validasi' => now()
            ]);

            DB::commit();

            return response()->json([
                'success' => 'Data penduduk & status berhasil disimpan'
            ]);
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'error' => 'Gagal menyimpan data',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function update_penduduk(Request $request, $id)
    {
        $request->validate([
            'nik' => 'required|numeric|min:1',
            'no_kk' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'jenis_kelamin' => 'required',
            'status_hubungan_keluarga' => 'required',
            'id_agama' => 'required'
        ]);

        $item = Penduduk::findOrFail($id);
        $item->update([
            'nik' => $request->nik,
            'no_kk' => $request->no_kk,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'status_hubungan_keluarga' => $request->status_hubungan_keluarga,
            'id_agama' => $request->id_agama,
            'nik_ibu' => $request->nik_ibu,
            'nik_ayah' => $request->nik_ayah,
        ]);

        return response()->json(['success' => 'Data berhasil diubah']);
    }

    public function destroy_penduduk($id)
    {
        Penduduk::find($id)->delete();
        return response()->json(['success' => 'Data berhasil dihapus']);
    }

    public function getByKK($no_kk)
    {
        $ayah = Penduduk::where('no_kk', $no_kk)
            ->where('status_hubungan_keluarga', 'Kepala Keluarga')
            ->where('jenis_kelamin', 'L')
            ->first();

        $ibu = Penduduk::where('no_kk', $no_kk)
            ->where(function ($q) {
                $q->where('status_hubungan_keluarga', 'Istri')
                    ->orWhere(function ($q2) {
                        $q2->where('status_hubungan_keluarga', 'Kepala Keluarga')
                            ->where('jenis_kelamin', 'P');
                    });
            })
            ->first();

        return response()->json([
            'ayah' => $ayah ? ['nik' => $ayah->nik, 'nama' => $ayah->nama_lengkap] : null,
            'ibu' => $ibu ? ['nik' => $ibu->nik, 'nama' => $ibu->nama_lengkap] : null,
        ]);
    }

    public function exportPdf()
    {
        $penduduks = Penduduk::with([
            'kartuKeluarga.kelurahan.kecamatan',
            'agama',
            'validasi'
        ])
            ->whereHas('validasi', function ($query) {
                $query->where('status_validasi', 'diterima');
            })
            ->orderBy('nik')
            ->get();

        $pdf = Pdf::loadView('exports.penduduk-pdf', compact('penduduks'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('Data_Penduduk_' . date('Y-m-d_His') . '.pdf');
    }

    public function exportExcel()
    {
        return Excel::download(
            new PendudukExport,
            'Data_Penduduk_' . date('Y-m-d_His') . '.xlsx'
        );
    }
}
