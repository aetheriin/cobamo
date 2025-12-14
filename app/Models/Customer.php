<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $table = 'customers';

    protected $fillable = [
        'applicant','address','payment_term','proforma_no',
        'purchase_order_no','date_of_order','cargo_ready',
        'latest_shipment','port_of_loading','port_of_delivery','incoterm'
    ];

    public function pis()
    {
        return $this->hasMany(Pi::class, 'customer_id');
    }
    public function skks()
    {
        return $this->hasMany(Skk::class, 'customer_id');
    }
}
