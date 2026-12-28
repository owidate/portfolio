<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicineStock extends Model
{
    protected $table = 'medicine_stock_records';
    protected $fillable = ['name', 'quantity', 'expires_on'];
}
