<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $table = 'asset_records';
    protected $fillable = ['name', 'serial', 'value'];
}
