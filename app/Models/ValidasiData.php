<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ValidasiData extends Model
{
    protected $table = 'validasi_data';
    protected $primaryKey = 'id_validasi';

    protected $fillable = [
        'nik',
        'status_validasi',
        'tanggal_validasi'
    ];

    public function penduduk()
    {
        return $this->belongsTo(Penduduk::class, 'nik', 'nik');
    }
}
