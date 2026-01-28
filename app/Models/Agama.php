<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agama extends Model
{
    protected $table = 'agama';
    protected $primaryKey = 'id_agama';
    
    protected $fillable = ['nama_agama'];
    
    public function penduduk()
    {
        return $this->hasMany(Penduduk::class, 'id_agama');
    }
}