<?php

namespace Database\Seeders;

use App\Models\Agama;
use App\Models\JenisStatus;
use App\Models\Kecamatan;
use App\Models\Kelurahan;
use Illuminate\Database\Seeder;

class DBSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $agamas = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
        $jenis_status = ['pendatang baru', 'asli'];
        $kecamatan = 'Teweh Timur';
        $kelurahan = 'Benangin 1';
        
        foreach ($agamas as $agama) {
            Agama::create(['nama_agama' => $agama]);
        }

        foreach ($jenis_status as $jenis) {
            JenisStatus::create(['nama_status' => $jenis]);
        }

        $kec = Kecamatan::create(['nama_kecamatan' => $kecamatan]);

        Kelurahan::create([
            'id_kecamatan' => $kec->id_kecamatan,
            'nama_kelurahan' => $kelurahan
        ]);
    }
}
