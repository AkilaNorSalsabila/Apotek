<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    // 1. Nama tabel di database kamu
    protected $table = 'pelanggan';

    // 2. Tentukan Primary Key (Default Laravel adalah 'id')
    protected $primaryKey = 'kd_pelanggan';

    // 3. Karena kd_pelanggan bukan angka auto_increment (biasanya string seperti PLG001)
    public $incrementing = false;

    // 4. Tipe data Primary Key adalah string
    protected $keyType = 'string';

    // 5. Matikan timestamps jika tabelmu tidak punya kolom created_at dan updated_at
    public $timestamps = false;

    // 6. Daftar kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'kd_pelanggan',
        'nm_pelanggan',
        'alamat',
        'kota',
        'telpon'
    ];
}