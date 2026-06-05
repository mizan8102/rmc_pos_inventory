<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class bkash extends Model
{
    use HasFactory;
    protected $fillable = [
        'date',
        'amount',
        'status',
        'event',
        'bkash_ac',
        'bkash_num',
        'details',
        'debit',
        'credit',
    ];
}
