<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Podcast extends Model
{
    protected $table = 'podcast_records';
    protected $fillable = ['title', 'host', 'episodes'];
}
