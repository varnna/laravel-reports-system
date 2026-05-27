<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamAttempt extends Model
{
    //
    protected $table = 'exam_attempt';
    protected $fillable = [
        'user_id',
        'exam_id',
        'score'
    ];
    public function user()
{
    return $this->belongsTo(User::class);
}

public function answers()
{
    return $this->hasMany(
        ExamAnswer::class,
        'attempt_id'
    );
}


public function exam()
{
    return $this->belongsTo(Exam::class);
}


}
