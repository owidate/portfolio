<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $table = 'announcement_records';
    protected $fillable = ['title', 'audience', 'posted_on'];
}
