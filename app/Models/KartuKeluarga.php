<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KartuKeluarga extends Model
{
    protected $table = 'kartu_keluarga';
    protected $primaryKey = 'no_kk';
    public $incrementing = false;
    protected $keyType = 'string';
    
    protected $fillable = [
        'no_kk',
        'id_kelurahan',
        'nama_lengkap',
        'alamat'
    ];
    
    public function kelurahan()
    {
        return $this->belongsTo(Kelurahan::class, 'id_kelurahan');
    }
    
    public function anggotaKeluarga()
    {
        return $this->hasMany(Penduduk::class, 'no_kk', 'no_kk');
    }
    
    public function kepalaKeluarga()
    {
        return $this->hasOne(Penduduk::class, 'no_kk', 'no_kk')
                    ->where('status_hubungan_keluarga', 'Kepala Keluarga');
    }
}