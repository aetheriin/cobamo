<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Pi extends Model
{
    use HasFactory;

    protected $table = 'pi';

    protected $fillable = [
        'customer_id',
        'bankcv_id',
        'code',
        'deposit',
        
    ];

    protected $casts = [
        'deposit' => 'decimal:2',
    ];

    // Relasi ke Customer
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    // Relasi ke Bank CV
    public function bankcv()
    {
        return $this->belongsTo(BankCv::class, 'bankcv_id');
    }

    // Relasi ke item PI
    public function items()
    {
        return $this->hasMany(PiItem::class, 'pi_id');
    }
        public function recalcDeposit(): void
    {
        $total = DB::table('pi_items')
            ->join('products', 'products.id', '=', 'pi_items.product_id')
            ->where('pi_items.pi_id', $this->id)
            ->sum(DB::raw('COALESCE(pi_items.number_of_product,0) * COALESCE(products.price,0)'));

        // Ambil 28.97% dari total
        $deposit = $total * 0.2897;

        // Simpan ke kolom deposit
        $this->deposit = round($deposit, 2);
        $this->save();
    }

}
