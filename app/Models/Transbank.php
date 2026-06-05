<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transbank extends Model
{
    use HasFactory;
    protected $fillable = [
        'date',
        'amount',
        'cheque',
        'status',
        'event',
        'bank',
        'ac_num',
        'details',
        'debit',
        'credit',
    ];
}
