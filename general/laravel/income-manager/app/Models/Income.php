<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Income extends Model
{
    protected $table = 'income_records';
    protected $fillable = ['source', 'amount', 'received_on'];
}
