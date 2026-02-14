<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembelianDetail extends Model
{
    protected $table = 'pembelian_detail';
    
    // BARIS INI JUGA WAJIB ADA
    public $timestamps = false;

    protected $fillable = ['nota', 'kd_obat', 'jumlah'];

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'kd_obat', 'kd_obat');
    }
}