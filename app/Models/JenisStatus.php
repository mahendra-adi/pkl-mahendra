<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisStatus extends Model
{
    protected $table = 'jenis_status';
    protected $primaryKey = 'id_jenis_status';

    protected $fillable = [
        'nama_status'
    ];

    public function statusPenduduk()
    {
        return $this->hasOne(StatusPenduduk::class, 'nik', 'nik');
    }
}
