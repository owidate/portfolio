<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $table = 'donation_records';
    protected $fillable = ['donor', 'amount', 'given_on'];
}
