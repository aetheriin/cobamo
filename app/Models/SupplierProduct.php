<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SupplierProduct extends Model
{
    use HasFactory;
    protected $table = 'supplier_products';

    protected $fillable = [
        'article_number', 'nama_produk', 'unit', 'harga', 'supplier_id'
    ];
    public function products()
    {
        return $this->hasMany(SupplierProduct::class);
    }
}
