<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    protected $table = 'movie_records';
    protected $fillable = ['title', 'genre', 'year'];
}
