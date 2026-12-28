<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GradeBook extends Model
{
    protected $table = 'grade_book_records';
    protected $fillable = ['student', 'subject', 'score'];
}
