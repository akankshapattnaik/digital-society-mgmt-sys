<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tower extends Model
{
    public function society() {
    return $this->belongsTo(Society::class);
}
}
