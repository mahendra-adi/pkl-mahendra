<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Log;
use Validator;

class ImportController extends Controller
{
    public function index()
    {
        $nama = Auth::user()->name;
        $inisial = collect(explode(' ', $nama))
            ->map(fn($kata) => strtoupper(substr($kata, 0, 1)))
            ->implode('');
        return view('import.index', compact('nama', 'inisial'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $handle = fopen($request->file('file')->getRealPath(), 'r');
        if (!$handle) {
            return response()->json(['message' => 'File tidak bisa dibaca'], 500);
        }

        $header = fgetcsv($handle, 0, ';');
        $rowNumber = 1;

        $total = $success = $failed = 0;
        $errors = [];

        while (($row = fgetcsv($handle, 0, ';')) !== false) {
            $rowNumber++;
            $total++;

            try {
                if (count($header) !== count($row)) {
                    throw new \Exception('Jumlah kolom tidak sesuai');
                }

                $data = array_combine($header, $row);

                /** ================= TANGGAL ================= */
                $tanggalLahir = null;
                foreach (['d-m-Y', 'Y-m-d', 'd/m/Y'] as $format) {
                    try {
                        $tanggalLahir = Carbon::createFromFormat($format, trim($data['TGL_LHR']));
                        break;
                    } catch (\Exception $e) {
                    }
                }

                if (!$tanggalLahir) {
                    throw new \Exception('Format tanggal lahir tidak valid');
                }

                /** ================= AGAMA ================= */
                $idAgama = DB::table('agama')->where('nama_agama', trim($data['AGAMA']))
                    ->value('id_agama')
                    ?? DB::table('agama')->insertGetId([
                        'nama_agama' => trim($data['AGAMA']),
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);

                /** ================= KK ================= */
                DB::table('kartu_keluarga')->updateOrInsert([
                    'no_kk' => $data['NO_KK'],
                    'id_kelurahan' => 1,
                    'nama_lengkap' => $data['NAMA_LENGKAP_ANGGOTA_KELUARGA'],
                    'alamat' => $data['ALAMAT'],
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                /** ================= PENDUDUK ================= */
                DB::table('penduduk')->insert([
                    'nik' => $data['NIK'],
                    'no_kk' => $data['NO_KK'],
                    'tempat_lahir' => $data['TMPT_LHR'],
                    'tanggal_lahir' => $tanggalLahir->format('Y-m-d'),
                    'jenis_kelamin' => $data['JENIS_KELAMIN'] == "Laki-Laki" ? 'L' : 'P',
                    'status_hubungan_keluarga' => $data['STATUS_HUBUNGAN_DLM_KELUARGA'],
                    'id_agama' => $idAgama,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                DB::table('validasi_data')->insert([
                    'nik' => $data['NIK'],
                    'status_validasi' => 'diterima',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                DB::table('status_penduduk')->insert([
                    'nik' => $data['NIK'],
                    'jenis_status' => 2,
                    'tanggal_status' => now(),
                    'keterangan' => 'Penduduk asli terdaftar',
                ]);

                $success++;

            } catch (\Exception $e) {
                $failed++;
                $errors[] = [
                    'row' => $rowNumber,
                    'error' => $e->getMessage()
                ];
            }
        }

        fclose($handle);

        return response()->json([
            'total' => $total,
            'success' => $success,
            'failed' => $failed,
            'errors' => $errors
        ]);
    }

}
