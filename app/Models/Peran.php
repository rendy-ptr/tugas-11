<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peran extends Model
{
    public function film()
    {
        return $this->belongsTo(Film::class, 'film_id', 'id');
    }
    public function cast()
    {
        return $this->belongsTo(Cast::class, 'cast_id', 'id');
    }
}
