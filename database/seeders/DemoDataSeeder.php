<?php

namespace Database\Seeders;

use App\Models\School;
use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\ClassModel;
use App\Models\Subject;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create demo school
        $school = School::create([
            'name' => 'Demo High School',
            'code' => 'DHS001',
            'email' => 'admin@demohighschool.com',
            'phone' => '+1234567890',
            'address' => '123 Education Street, Learning City, 12345',
            'is_active' => true,
            'subscription_start' => now(),
            'subscription_end' => now()->addYear(),
            'subscription_status' => 'active',
        ]);

        // Create super admin
        $superAdmin = User::create([
            'name' => 'Super Administrator',
            'email' => 'superadmin@schoolsystem.com',
            'password' => Hash::make('password'),
            'status' => 'active',
        ]);
        $superAdmin->syncRoles(['super-admin']);

        // Create school admin
        $admin = User::create([
            'school_id' => $school->id,
            'name' => 'School Administrator',
            'email' => 'admin@demohighschool.com',
            'password' => Hash::make('password'),
            'phone' => '+1234567890',
            'status' => 'active',
        ]);
        $admin->syncRoles(['admin']);

        // Create classes
        $classes = [
            ['name' => 'Grade 1', 'section' => 'A', 'capacity' => 30],
            ['name' => 'Grade 1', 'section' => 'B', 'capacity' => 30],
            ['name' => 'Grade 2', 'section' => 'A', 'capacity' => 30],
            ['name' => 'Grade 3', 'section' => 'A', 'capacity' => 30],
            ['name' => 'Grade 4', 'section' => 'A', 'capacity' => 30],
            ['name' => 'Grade 5', 'section' => 'A', 'capacity' => 30],
        ];

        $createdClasses = [];
        foreach ($classes as $classData) {
            $createdClasses[] = ClassModel::create([
                'school_id' => $school->id,
                'name' => $classData['name'],
                'section' => $classData['section'],
                'capacity' => $classData['capacity'],
                'status' => 'active',
            ]);
        }

        // Create subjects
        $subjects = [
            ['name' => 'Mathematics', 'code' => 'MATH101', 'type' => 'core'],
            ['name' => 'English', 'code' => 'ENG101', 'type' => 'core'],
            ['name' => 'Science', 'code' => 'SCI101', 'type' => 'core'],
            ['name' => 'History', 'code' => 'HIST101', 'type' => 'core'],
            ['name' => 'Geography', 'code' => 'GEO101', 'type' => 'core'],
            ['name' => 'Physical Education', 'code' => 'PE101', 'type' => 'optional'],
            ['name' => 'Art', 'code' => 'ART101', 'type' => 'elective'],
            ['name' => 'Music', 'code' => 'MUS101', 'type' => 'elective'],
        ];

        $createdSubjects = [];
        foreach ($subjects as $subjectData) {
            $createdSubjects[] = Subject::create([
                'school_id' => $school->id,
                'name' => $subjectData['name'],
                'code' => $subjectData['code'],
                'type' => $subjectData['type'],
                'credits' => 1,
                'status' => 'active',
            ]);
        }

        // Create teachers
        $teachers = [
            ['first_name' => 'John', 'last_name' => 'Smith', 'email' => 'john.smith@demohighschool.com', 'specialization' => 'Mathematics'],
            ['first_name' => 'Sarah', 'last_name' => 'Johnson', 'email' => 'sarah.johnson@demohighschool.com', 'specialization' => 'English'],
            ['first_name' => 'Michael', 'last_name' => 'Williams', 'email' => 'michael.williams@demohighschool.com', 'specialization' => 'Science'],
            ['first_name' => 'Emily', 'last_name' => 'Brown', 'email' => 'emily.brown@demohighschool.com', 'specialization' => 'History'],
            ['first_name' => 'David', 'last_name' => 'Jones', 'email' => 'david.jones@demohighschool.com', 'specialization' => 'Geography'],
        ];

        foreach ($teachers as $teacherData) {
            $user = User::create([
                'school_id' => $school->id,
                'name' => $teacherData['first_name'] . ' ' . $teacherData['last_name'],
                'email' => $teacherData['email'],
                'password' => Hash::make('password'),
                'status' => 'active',
            ]);
            $user->assignRole('teacher');

            Teacher::create([
                'school_id' => $school->id,
                'user_id' => $user->id,
                'employee_id' => 'EMP' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT),
                'first_name' => $teacherData['first_name'],
                'last_name' => $teacherData['last_name'],
                'email' => $teacherData['email'],
                'phone' => '+1' . rand(1000000000, 9999999999),
                'date_of_birth' => now()->subYears(rand(25, 50)),
                'gender' => rand(0, 1) ? 'male' : 'female',
                'qualification' => 'Bachelor of Education',
                'specialization' => $teacherData['specialization'],
                'joining_date' => now()->subMonths(rand(1, 60)),
                'salary' => rand(30000, 60000),
                'employment_type' => 'full-time',
                'status' => 'active',
            ]);
        }

        // Create students
        $firstNames = ['James', 'Mary', 'Robert', 'Patricia', 'Michael', 'Jennifer', 'William', 'Linda', 'David', 'Elizabeth'];
        $lastNames = ['Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis', 'Rodriguez', 'Martinez'];

        for ($i = 1; $i <= 50; $i++) {
            $firstName = $firstNames[array_rand($firstNames)];
            $lastName = $lastNames[array_rand($lastNames)];
            $class = $createdClasses[array_rand($createdClasses)];

            $student = Student::create([
                'school_id' => $school->id,
                'admission_number' => 'STU' . str_pad($i, 5, '0', STR_PAD_LEFT),
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => strtolower($firstName . '.' . $lastName . $i . '@student.com'),
                'phone' => '+1' . rand(1000000000, 9999999999),
                'date_of_birth' => now()->subYears(rand(6, 18)),
                'gender' => rand(0, 1) ? 'male' : 'female',
                'address' => rand(100, 999) . ' Student Street, City',
                'blood_group' => ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'][array_rand(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'])],
                'admission_date' => now()->subMonths(rand(1, 24)),
                'status' => 'active',
                'parent_name' => 'Parent of ' . $firstName . ' ' . $lastName,
                'parent_phone' => '+1' . rand(1000000000, 9999999999),
                'parent_email' => 'parent.' . strtolower($firstName . $lastName) . '@email.com',
            ]);

            // Enroll in class
            $student->classes()->attach($class->id, [
                'academic_year' => date('Y'),
                'roll_number' => $i,
                'enrollment_date' => now(),
                'status' => 'active',
            ]);
        }

        $this->command->info('Demo data created successfully!');
        $this->command->info('Super Admin: superadmin@schoolsystem.com / password');
        $this->command->info('School Admin: admin@demohighschool.com / password');
        $this->command->info('Teacher: john.smith@demohighschool.com / password');
    }
}
