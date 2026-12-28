<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $table = 'subscription_records';
    protected $fillable = ['service', 'cost', 'renews_on'];
}
