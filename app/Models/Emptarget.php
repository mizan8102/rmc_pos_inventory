<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Emptarget extends Model
{
    use HasFactory;
    protected $fillable = [
        'emp_id',
        'date',
        'month',
        'catagory',
        'price',
        'total',
        'qty',
    ];
}
