<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackingItem extends Model
{
    protected $table = 'packing_item_records';
    protected $fillable = ['item', 'quantity', 'category'];
}
