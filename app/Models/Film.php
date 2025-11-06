<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    public function kritik()
    {
        return $this->hasMany(Kritik::class, 'film_id', 'id');
    }
    public function genre()
    {
        return $this->belongsTo(Genre::class, 'genre_id', 'id');
    }
    public function peran()
    {
        return $this->hasMany(Peran::class, 'film_id', 'id');
    }
}
