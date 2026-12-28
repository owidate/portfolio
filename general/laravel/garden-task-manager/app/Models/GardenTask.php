<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GardenTask extends Model
{
    protected $table = 'garden_task_records';
    protected $fillable = ['title', 'season', 'due_date'];
}
