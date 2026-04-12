<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warpcore extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'serial_no',
        'output',
        'overhauled_at',
    ];
}
