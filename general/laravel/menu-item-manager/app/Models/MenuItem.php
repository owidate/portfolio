<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $table = 'menu_item_records';
    protected $fillable = ['name', 'category', 'price'];
}
