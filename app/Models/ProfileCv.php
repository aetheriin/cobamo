<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfileCv extends Model
{
    use HasFactory;

    protected $table = 'profile_cvs';

    protected $fillable = [
        'name', 'address', 'email', 'fax'
    ];
}
