<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MobileBankt extends Model
{
    use HasFactory;
    protected $fillable = [
        'date',
        'amount',
        'status',
        'event',
        'type',
        'ac_num',
        'details',
        'debit',
        'credit',
    ];
}
