<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ExamController;
use Illuminate\Support\Facades\Route;

// 1. Send users straight to reports when they visit the site
Route::redirect('/', '/reports');

// 2. These routes are now completely public (No login required)
Route::get('/reports', [ReportController::class, 'index'])
    ->name('reports.index');

Route::get('/reports/exam-data/{id}', [ReportController::class, 'examData'])
    ->name('reports.exam.data');

Route::get('/reports/leaderboard/{id}', [ReportController::class, 'leaderboardData'])
    ->name('reports.leaderboard.data');

Route::get('/student-result/{id}', [ReportController::class, 'studentResult'])
    ->name('student.result');

// You can leave this here or delete it if you don't want login at all
// require __DIR__.'/auth.php';