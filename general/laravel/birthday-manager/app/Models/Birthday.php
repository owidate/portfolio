<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Birthday extends Model
{
    protected $table = 'birthday_records';
    protected $fillable = ['name', 'date', 'gift_idea'];
}
