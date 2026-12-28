<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveRequest extends Model
{
    protected $table = 'leave_request_records';
    protected $fillable = ['employee', 'reason', 'from_date'];
}
