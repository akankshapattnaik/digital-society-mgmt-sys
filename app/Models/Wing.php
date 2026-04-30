<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wing extends Model
{
    public function tower() {
    return $this->belongsTo(Tower::class);
}
}
