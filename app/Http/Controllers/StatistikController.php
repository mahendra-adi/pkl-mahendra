<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use Auth;
use DB;

class StatistikController extends Controller
{
    public function penduduk()
    {
        $nama = Auth::user()->name;
        $inisial = collect(explode(' ', $nama))
            ->map(fn($kata) => strtoupper(substr($kata, 0, 1)))
            ->implode('');

        $totalPria = Penduduk::where('jenis_kelamin', 'L')->whereHas('validasi', function ($q) {
            $q->where('status_validasi', 'diterima');
        })->count();
        $totalWanita = Penduduk::where('jenis_kelamin', 'P')->whereHas('validasi', function ($q) {
            $q->where('status_validasi', 'diterima');
        })->count();

        $jenisKelamin = DB::table('penduduk')
            ->join('validasi_data', 'penduduk.nik', '=', 'validasi_data.nik')
            ->select('jenis_kelamin', DB::raw('COUNT(*) as total'))
            ->where('validasi_data.status_validasi', 'diterima')
            ->groupBy('jenis_kelamin')
            ->get();

        $statusHubungan = DB::table('penduduk')
            ->join('validasi_data', 'penduduk.nik', '=', 'validasi_data.nik')
            ->select('status_hubungan_keluarga', DB::raw('COUNT(*) as total'))
            ->where('validasi_data.status_validasi', 'diterima')
            ->groupBy('status_hubungan_keluarga')
            ->get();

        $agama = DB::table('penduduk')
            ->join('validasi_data', 'penduduk.nik', '=', 'validasi_data.nik')
            ->join('agama', 'penduduk.id_agama', '=', 'agama.id_agama')
            ->select('agama.nama_agama', DB::raw('COUNT(*) as total'))
            ->where('validasi_data.status_validasi', 'diterima')
            ->groupBy('agama.nama_agama')
            ->get();

        return view('statistik.penduduk', compact('nama', 'inisial', 'totalPria', 'totalWanita', 'jenisKelamin', 'statusHubungan', 'agama'));
    }

    public function dinamikaPenduduk()
    {
        $nama = Auth::user()->name;
        $inisial = collect(explode(' ', $nama))
            ->map(fn($kata) => strtoupper(substr($kata, 0, 1)))
            ->implode('');

        $statistikKematian = Penduduk::whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) >= 65')->whereHas('validasi', function ($q) {
            $q->where('status_validasi', 'diterima');
        })->count();

        $statistikKelahiran = Penduduk::join('validasi_data', 'penduduk.nik', '=', 'validasi_data.nik')
            ->where('validasi_data.status_validasi', 'diterima')
            ->whereYear('penduduk.tanggal_lahir', '>=', 2020)
            ->selectRaw('YEAR(penduduk.tanggal_lahir) as tahun, COUNT(*) as jumlah')
            ->groupBy(DB::raw('YEAR(penduduk.tanggal_lahir)'))
            ->orderBy(DB::raw('YEAR(penduduk.tanggal_lahir)'))
            ->get();

        $kelahirans = Penduduk::with(['agama', 'kartuKeluarga', 'validasi'])
            ->whereYear('tanggal_lahir', '>=', 2020)
            ->whereHas('validasi', function ($q) {
                $q->where('status_validasi', 'diterima');
            })
            ->orderBy('tanggal_lahir', 'desc')
            ->paginate(5, ['*'], 'kelahiran_page');

        $kematians = Penduduk::with(['agama', 'kartuKeluarga', 'validasi'])
            ->whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) >= 65')
            ->whereHas('validasi', function ($q) {
                $q->where('status_validasi', 'diterima');
            })
            ->orderBy('tanggal_lahir', 'asc')
            ->paginate(5, ['*'], 'kematian_page');

        return view('statistik.dinamika', compact('nama', 'inisial', 'kelahirans', 'kematians', 'statistikKelahiran', 'statistikKematian'));
    }
}
