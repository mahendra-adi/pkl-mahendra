<?php

namespace App\Http\Controllers;

use App\Models\KartuKeluarga;
use App\Models\Kecamatan;
use App\Models\Kelurahan;
use App\Models\Penduduk;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $nama = Auth::user()->name;
        $inisial = collect(explode(' ', $nama))
            ->map(fn($kata) => strtoupper(substr($kata, 0, 1)))
            ->implode('');
        $totalPenduduk = Penduduk::with('validasi')->whereHas('validasi', function ($q) {
            $q->where('status_validasi', 'diterima');
        })->count();
        $totalKelurahan = Kelurahan::all()->count();
        $totalKecamatan = Kecamatan::all()->count();
        $newDataPenduduk = Penduduk::with('kartuKeluarga', 'statusPenduduk.jenis')->latest()->limit(4)->whereHas('validasi', function ($q) {
            $q->where('status_validasi', 'diterima');
        })->get();

        return view('dashboard.index', compact(
            'nama',
            'inisial',
            'totalPenduduk',
            'totalKelurahan',
            'totalKecamatan',
            'newDataPenduduk'
        ));
    }
}
