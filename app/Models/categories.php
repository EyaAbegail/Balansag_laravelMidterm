<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class categories extends Model
{
    protected $fillable = ['category_name', 'description'];

    // Many-to-Many
    public function books()
    {
        return $this->belongsToMany(books::class);
    }

}


