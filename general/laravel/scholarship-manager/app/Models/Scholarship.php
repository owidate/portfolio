<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scholarship extends Model
{
    protected $table = 'scholarship_records';
    protected $fillable = ['title', 'amount', 'deadline'];
}
