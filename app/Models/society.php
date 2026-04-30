<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class society extends Model
{
    // Society.php
public function towers() {
    return $this->hasMany(Tower::class);
}
}
