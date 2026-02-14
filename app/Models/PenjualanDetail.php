<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenjualanDetail extends Model
{
    protected $table = 'penjualan_detail';
    public $timestamps = false;
    // Karena tabel detail biasanya tidak punya id tunggal atau menggunakan composite key
    protected $guarded = []; 

    // Relasi: Detail ini merujuk ke satu Obat
    public function obat()
    {
        return $this->belongsTo(Obat::class, 'kd_obat', 'kd_obat');
    }

    // Relasi: Detail ini merujuk ke satu Penjualan (Induk)
    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'nota', 'nota');
    }
}