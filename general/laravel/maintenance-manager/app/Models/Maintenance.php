<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    protected $table = 'maintenance_records';
    protected $fillable = ['unit', 'issue', 'status'];
}
