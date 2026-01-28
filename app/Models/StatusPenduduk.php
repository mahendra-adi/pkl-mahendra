<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusPenduduk extends Model
{
    protected $table = 'status_penduduk';
    protected $primaryKey = 'id_status';

    protected $fillable = [
        'nik',
        'jenis_status',
        'tanggal_status',
        'keterangan'
    ];

    public function penduduk()
    {
        return $this->belongsTo(Penduduk::class, 'nik', 'nik');
    }

    public function jenis()
    {
        return $this->belongsTo(JenisStatus::class, 'jenis_status', 'id_jenis_status');
    }
}
