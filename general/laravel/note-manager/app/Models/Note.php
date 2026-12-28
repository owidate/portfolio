<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    protected $table = 'note_records';
    protected $fillable = ['title', 'body'];
}
