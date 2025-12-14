<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Skk extends Model
{
    protected $table = 'skks';
    protected $fillable = [
        'supplier_id',
        'code',
        'tanggal_skk',
        'batas_waktu_produksi',
        'pi_id',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SkkItem::class);
    }
    public function pi()
    {
        return $this->belongsTo(Pi::class, 'pi_id');
    }
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }


}
