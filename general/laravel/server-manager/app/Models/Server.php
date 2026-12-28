<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Server extends Model
{
    protected $table = 'server_records';
    protected $fillable = ['name', 'ip_address', 'region'];
}
