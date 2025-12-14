<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Supplier extends Model
{
    use HasFactory;
    protected $table = 'suppliers';

    protected $fillable = [
        'no_skk','tanggal_skk','nama_supplier','alamat_supplier','telepon_supplier','produk_kerja'
    ];

    protected $casts = [
        'tanggal_skk' => 'date',
    ];
}
