<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $table = 'review_records';
    protected $fillable = ['product', 'stars', 'comment'];
}
