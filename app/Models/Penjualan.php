<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualan';
    protected $primaryKey = 'nota'; // Primary key sesuai database kamu
    public $incrementing = false; // Karena nota adalah string (PJN-...)
    protected $keyType = 'string';
    public $timestamps = false; // Matikan jika tabelmu tidak punya kolom created_at/updated_at

    protected $fillable = [
        'nota', 
        'tgl_nota', 
        'kd_pelanggan', 
        'diskon'
    ];

    // Relasi: Satu Penjualan punya banyak Detail (Obat yang dibeli)
    public function details()
    {
        return $this->hasMany(PenjualanDetail::class, 'nota', 'nota');
    }

    // Relasi: Satu Penjualan dimiliki oleh satu Pelanggan
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'kd_pelanggan', 'kd_pelanggan');
    }
}