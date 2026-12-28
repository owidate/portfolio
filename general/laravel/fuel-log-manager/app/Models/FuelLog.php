<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FuelLog extends Model
{
    protected $table = 'fuel_log_records';
    protected $fillable = ['plate', 'liters', 'filled_on'];
}
