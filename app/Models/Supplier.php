<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    // 1. Sesuaikan nama tabel (di gambar PHPMyAdmin kamu namanya 'supplier')
    protected $table = 'supplier'; 

    // 2. Sesuaikan Primary Key (di gambar database kamu namanya 'kd_supplier')
    protected $primaryKey = 'kd_supplier';

    // 3. Karena kode biasanya string, matikan incrementing
    public $incrementing = false;
    protected $keyType = 'string';

    // 4. Sesuaikan fillable dengan kolom di database kamu
    protected $fillable = [
        'kd_supplier',
        'nm_supplier',
        'alamat',
        'kota',
        'telpon'
    ];

    // 5. Matikan timestamps jika tabel tidak punya kolom created_at & updated_at
    public $timestamps = false;
}