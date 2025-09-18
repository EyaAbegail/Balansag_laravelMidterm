<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class books extends Model
{
     public function books()
    {
        return $this->hasMany(books::class);
    }
}
