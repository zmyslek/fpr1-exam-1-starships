<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Starship extends Model
{
//    public function holodecks(){
//        return $this->belongsTo(Holodeck::class);
//    }
    use HasFactory;
}
