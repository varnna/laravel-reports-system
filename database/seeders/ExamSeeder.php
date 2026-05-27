<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Exam;

class ExamSeeder extends Seeder
{
    public function run(): void
    {
        $examIds = DB::table('exam_attempt')
            ->distinct()
            ->pluck('exam_id');

        foreach ($examIds as $id) {

            Exam::updateOrCreate(

                ['id' => $id],

                [
                    'exam_name' => 'Exam '.$id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}