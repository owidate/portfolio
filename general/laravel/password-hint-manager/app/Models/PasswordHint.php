<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PasswordHint extends Model
{
    protected $table = 'password_hint_records';
    protected $fillable = ['site', 'username', 'hint'];
}
