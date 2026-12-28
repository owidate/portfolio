<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $table = 'room_records';
    protected $fillable = ['number', 'type', 'price'];
}
