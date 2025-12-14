<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SkkItem extends Model
{
    protected $table = 'skk_items';
    protected $fillable = [
        'skk_id',
        'supplier_product_id',
        'order_qty',
    ];

    public function skk(): BelongsTo
    {
        return $this->belongsTo(Skk::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(SupplierProduct::class, 'supplier_product_id');
    }
}
