<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    public function film()
    {
        return $this->hasMany(Film::class, 'genre_id', 'id');
    }
}
