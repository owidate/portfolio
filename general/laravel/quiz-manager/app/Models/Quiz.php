<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $table = 'quiz_records';
    protected $fillable = ['question', 'answer', 'points'];
}
