<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Idea extends Model
{
    protected $table = 'idea_records';
    protected $fillable = ['title', 'category', 'score'];
}
