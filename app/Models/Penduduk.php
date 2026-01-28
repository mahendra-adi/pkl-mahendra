<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penduduk extends Model
{
    protected $table = 'penduduk';
    protected $primaryKey = 'nik';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nik',
        'no_kk',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'status_hubungan_keluarga',
        'id_agama',
        'nik_ayah',
        'nik_ibu'
    ];

    public function kartuKeluarga()
    {
        return $this->belongsTo(KartuKeluarga::class, 'no_kk', 'no_kk');
    }

    public function agama()
    {
        return $this->belongsTo(Agama::class, 'id_agama');
    }

    public function ibu()
    {
        return $this->belongsTo(Penduduk::class, 'nik_ibu', 'nik');
    }

    public function ayah()
    {
        return $this->belongsTo(Penduduk::class, 'nik_ayah', 'nik');
    }

    public function anak()
    {
        return $this->hasMany(Penduduk::class, 'nik_ibu', 'nik')
            ->orWhere('nik_ayah', $this->nik);
    }

    public function statusPenduduk()
    {
        return $this->hasOne(StatusPenduduk::class, 'nik', 'nik');
    }

    public function validasi()
    {
        return $this->hasOne(ValidasiData::class, 'nik', 'nik');
    }
}