<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
   protected $fillable = [
    'exam_name',
];
public function questions()
{
    return $this->hasMany(ExamQuestion::class);
}

public function attempts()
{
    return $this->hasMany(ExamAttempt::class);
}
}
