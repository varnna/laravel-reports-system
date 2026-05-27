<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $userIds = DB::table('exam_attempt')
            ->distinct()
            ->pluck('user_id');

        foreach ($userIds as $id) {

            User::updateOrCreate(
                ['id' => $id],

                [
                    'name' => 'Student '.$id,
                    'email' => 'student'.$id.'@gmail.com',
                    'password' => Hash::make('12345678'),
                ]
            );
        }
    }
}