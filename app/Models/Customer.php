<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    // kolom yang boleh diisi massal
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
    ];
}
