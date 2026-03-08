<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attempt extends Model
{
    protected $fillable = [
    'quiz_id',
    'student_name',
    'score'
];
}
