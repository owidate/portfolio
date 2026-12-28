<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $table = 'campaign_records';
    protected $fillable = ['title', 'budget', 'starts_on'];
}
