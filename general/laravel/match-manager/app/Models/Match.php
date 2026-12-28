<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Match extends Model
{
    protected $table = 'match_records';
    protected $fillable = ['home', 'away', 'played_on'];
}
