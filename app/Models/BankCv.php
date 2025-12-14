<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankCv extends Model
{
    use HasFactory;
    protected $table = 'bank_cvs';

    protected $fillable = [
        'bank_name', 'account_no', 'account_name', 'swift_code', 'bank_address'
    ];

    public function pis()
    {
        return $this->hasMany(Pi::class, 'bankcv_id');
    }
}
