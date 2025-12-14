<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PiItem extends Model
{
    use HasFactory;
    protected $table = 'pi_items';

    protected $fillable = [
        'pi_id',
        'product_id',
        'number_of_product',
        'parcel',
        'total_cbm',
    ];

    public function pi()
    {
        return $this->belongsTo(Pi::class, 'pi_id');
    }

    // app/Models/PiItem.php
    public function product()
    {
        return $this->belongsTo(\App\Models\Product::class, 'product_id');
    }

}
