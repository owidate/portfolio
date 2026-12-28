<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Score extends Model
{
    protected $table = 'score_records';
    protected $fillable = ['player', 'points', 'scored_on'];
}
