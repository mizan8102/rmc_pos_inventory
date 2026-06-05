<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'voucher_id',
        'sup_id',
        'date',
        'pid',
        'pu_price',
        'a_price',
        'm_price',
        'quant',
        'expire_date',
        'ref_id',
        'dipo',
     
    ];
}
