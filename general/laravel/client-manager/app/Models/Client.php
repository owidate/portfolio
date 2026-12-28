<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $table = 'client_records';
    protected $fillable = ['name', 'company', 'email'];
}
