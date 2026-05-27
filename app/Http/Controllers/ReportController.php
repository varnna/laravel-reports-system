<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamAttempt;

class ReportController extends Controller
{
    // all exam list
    public function index()
    {
        $exams = Exam::all();
// dd($exams->toArray());
        return view('reports.index', compact('exams'));
    }



public function examData($id)
{
    $attempts = ExamAttempt::with('user')

        ->where('exam_id', $id)

        ->where('submit_status', 1)

        ->get();

    return response()->json($attempts);
}

public function leaderboardData($id)
{
    $leaders = ExamAttempt::with('user')

        ->where('exam_id', $id)

        ->where('submit_status', 1)

        ->orderByDesc('score')

        ->take(10)

        ->get();

    return response()->json($leaders);
}

public function studentResult($id)
{
    $attempt = ExamAttempt::with([
        'user',
        'answers.question'
    ])->findOrFail($id);

    return view(
        'reports.student_result',
        compact('attempt')
    );
}
///////////////////////
    

    
}