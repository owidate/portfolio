<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Flight extends Model
{
    protected $table = 'flight_records';
    protected $fillable = ['code', 'destination', 'departs_on'];
}
