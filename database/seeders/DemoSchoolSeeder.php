<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{School, Admin, Student, ParentUser, Term, Subject, Result, FeeRecord, Announcement};

class DemoSchoolSeeder extends Seeder
{
    public function run(): void
    {
        $school = School::create([
            'name'          => 'Nakuru Bright Academy',
            'slug'          => 'bright-academy',
            'primary_color' => '#1A56A0',
        ]);

        Admin::create([
            'school_id' => $school->id,
            'name'      => 'Admin User',
            'email'     => 'admin@brightacademy.com',
            'password'  => Hash::make('password'),
        ]);

        $term = Term::create([
            'school_id' => $school->id,
            'name'      => 'Term 1',
            'year'      => 2025,
            'is_active' => true,
        ]);

        $subjects = collect(['Maths', 'English', 'Science', 'Kiswahili'])->map(
            fn($s) =>
            Subject::create(['school_id' => $school->id, 'name' => $s, 'class' => '4'])
        );

        $studentNames = ['Alice Wanjiku', 'Brian Otieno', 'Carol Njeri', 'David Kimani', 'Eva Achieng'];

        foreach ($studentNames as $i => $name) {
            $student = Student::create([
                'school_id'    => $school->id,
                'name'         => $name,
                'admission_no' => 'ADM00' . ($i + 1),
                'class'        => '4',
                'is_active'    => true,
            ]);

            $parent = ParentUser::create([
                'school_id' => $school->id,
                'name'      => 'Parent of ' . $name,
                'phone' => '070000000' . ($i + 1),
                'pin'       => Hash::make('1234'),
            ]);

            $parent->students()->attach($student->id);

            foreach ($subjects as $subject) {
                $marks = rand(50, 95);
                Result::create([
                    'student_id'  => $student->id,
                    'term_id'     => $term->id,
                    'subject_id'  => $subject->id,
                    'marks'       => $marks,
                    'total_marks' => 100,
                    'grade'       => $marks >= 80 ? 'A' : ($marks >= 65 ? 'B' : 'C'),
                ]);
            }

            FeeRecord::create([
                'student_id'   => $student->id,
                'term_id'      => $term->id,
                'total_fees'   => 15000,
                'amount_paid'  => 8000,
                'payment_date' => now(),
            ]);
        }

        Announcement::create([
            'school_id' => $school->id,
            'title'     => 'Welcome to Term 1 2025',
            'body'      => 'Dear parents, welcome back! Please ensure all fees are paid by end of month.',
        ]);
    }
}
