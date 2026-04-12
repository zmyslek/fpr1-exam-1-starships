<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Starship extends Model
{
    use HasFactory;

    public function holodeck()
    {
        return $this->belongsTo(Holodeck::class, 'holodeck_id', 'serial_no');
    }
}
