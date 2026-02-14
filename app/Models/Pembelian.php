<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembelian extends Model
{
    protected $table = 'pembelian';
    protected $primaryKey = 'nota';
    public $incrementing = false; // Karena nota adalah string (NB-xxxx)
    protected $keyType = 'string';

    // BARIS INI WAJIB ADA UNTUK MENGHAPUS ERROR 'updated_at'
    public $timestamps = false; 

    protected $fillable = ['nota', 'tgl_nota', 'kd_supplier', 'diskon'];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'kd_supplier', 'kd_supplier');
    }

    public function detail()
    {
        return $this->hasMany(PembelianDetail::class, 'nota', 'nota');
    }
}