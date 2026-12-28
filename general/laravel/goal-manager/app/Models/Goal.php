<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Goal extends Model
{
    protected $table = 'goal_records';
    protected $fillable = ['title', 'progress', 'deadline'];
}
