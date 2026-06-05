<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dipo extends Model
{
    use HasFactory;

    protected $fillable = [
        'dipo_name',
        'location',
    ];
}
