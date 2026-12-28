<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parking extends Model
{
    protected $table = 'parking_records';
    protected $fillable = ['plate', 'slot', 'entered_on'];
}
