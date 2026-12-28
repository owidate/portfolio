<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meal extends Model
{
    protected $table = 'meal_records';
    protected $fillable = ['name', 'calories', 'eaten_on'];
}
