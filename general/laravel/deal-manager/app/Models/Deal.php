<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Deal extends Model
{
    protected $table = 'deal_records';
    protected $fillable = ['title', 'value', 'stage'];
}
