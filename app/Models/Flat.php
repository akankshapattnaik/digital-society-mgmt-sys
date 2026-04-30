<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Flat extends Model
{
    
public function wing() {
    return $this->belongsTo(Wing::class);
}
}
