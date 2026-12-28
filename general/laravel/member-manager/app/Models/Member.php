<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $table = 'member_records';
    protected $fillable = ['name', 'plan', 'joined_on'];
}
