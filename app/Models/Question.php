<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
    'quiz_id',
    'question_text',
    'question_type',
    'option_a',
    'option_b',
    'option_c',
    'option_d',
    'correct_answer'
];
}
