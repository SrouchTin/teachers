<?php

namespace Database\Seeders;

use App\Models\TeacherModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
  
    public function run(): void
    {
        $teachers = [
            [
                'full_name' => 'Ty Poly',
                'gender' => 'male',
                'skill' => 'Accounting',
                'dob'   => '1980-05-15',
                'salary' => 5000,
            ],
             [
                'full_name' => 'Pov Dara',
                'gender' => 'male',
                'skill' => 'DevOps',
                'dob'   => '2001-06-15',
                'salary' => 4000,
            ],
        ];
        TeacherModel::insert($teachers);

    }
}
