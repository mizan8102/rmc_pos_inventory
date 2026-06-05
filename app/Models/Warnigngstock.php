<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warnigngstock extends Model
{
    use HasFactory;
    protected $fillable = [
        'pid',
        'stock',

    ];
}
