<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;
    protected $table = 'products';

    protected $fillable = [
        'article_number','product_description','product_detail','price','cbm','image_path'
    ];
    public function piItems() {
        return $this->hasMany(\App\Models\PiItem::class, 'product_id');
    }

}
