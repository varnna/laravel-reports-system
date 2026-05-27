<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamAnswer extends Model
{
    //
    protected $table = 'exam_answer';

    protected $fillable = [
    'exam_attempt_id',
    'question_id',
    'selected_answer'
];




public function question()
{
    return $this->belongsTo(
        QuestionBank::class,
        'question_id'
    );
}
public function attempt()
{
    return $this->belongsTo(ExamAttempt::class, 'exam_attempt_id');
}
}
