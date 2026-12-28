<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorQuote extends Model
{
    protected $table = 'vendor_quote_records';
    protected $fillable = ['vendor', 'item', 'price'];
}
