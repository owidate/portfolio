<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class License extends Model
{
    protected $table = 'license_records';
    protected $fillable = ['product', 'license_key', 'expires_on'];
}
