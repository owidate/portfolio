<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $table = 'project_records';
    protected $fillable = ['name', 'owner', 'deadline'];
}
