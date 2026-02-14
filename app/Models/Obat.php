<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    use HasFactory;

    // Menghubungkan ke tabel yang ada di screenshot kamu
    protected $table = 'tabel_obat';

    // Primary key di screenshot kamu adalah kd_obat
    protected $primaryKey = 'kd_obat';

    // Karena kd_obat kemungkinan bukan angka auto-increment (tapi string/varchar)
    public $incrementing = false;
    protected $keyType = 'string';

    // Matikan timestamps jika di tabelmu tidak ada kolom created_at & updated_at
    public $timestamps = false;

    protected $fillable = [
        'kd_obat', 'nm_obat', 'jenis', 'satuan', 'harga_beli', 'harga_jual', 'stok', 'kd_supplier'
    ];
}