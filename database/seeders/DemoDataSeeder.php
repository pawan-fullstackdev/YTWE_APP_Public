<?php

namespace Database\Seeders;

use App\Models\ClassModel;
use App\Models\ClassSchedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoDataSeeder extends Seeder
{
    public function run()
    {
        // Create demo instructor if not exists
        $instructor = User::firstOrCreate(
            ['email' => 'prachi@yogastudio.com'],
            [
                'name' => 'Prachi Dhillon',
                'password' => bcrypt('password'),
                'role' => 'instructor',
                'email_verified_at' => now(),
            ]
        );

        // Create demo students
        $students = [
            ['name' => 'Rahul Sharma', 'email' => 'rahul@example.com'],
            ['name' => 'Priya Patel', 'email' => 'priya@example.com'],
            ['name' => 'Amit Singh', 'email' => 'amit@example.com'],
            ['name' => 'Neha Gupta', 'email' => 'neha@example.com'],
            ['name' => 'Vikram Mehta', 'email' => 'vikram@example.com'],
        ];

        foreach ($students as $student) {
            User::firstOrCreate(
                ['email' => $student['email']],
                [
                    'name' => $student['name'],
                    'password' => bcrypt('password'),
                    'role' => 'user',
                    'email_verified_at' => now(),
                ]
            );
        }

        // Create demo yoga class
        $yogaClass = \App\Models\YogaClass::firstOrCreate(
            ['name' => 'Hatha Yoga'],
            [
                'description' => 'A traditional form of yoga that focuses on physical postures and breathing techniques.',
                'instructor_id' => $instructor->id,
                'duration' => 60,
                'level' => 'Beginner',
                'price' => 25.00,
                'status' => 'active',
            ]
        );
        
        $this->command->info('Created class: ' . $yogaClass->name);

        // Create class schedules for the next 2 weeks
        $startDate = Carbon::tomorrow()->setTime(8, 0, 0); // Start tomorrow at 8 AM
        
        for ($i = 0; $i < 14; $i++) {
            $scheduleDate = $startDate->copy()->addDays($i);
            
            // Skip weekends (Saturday = 6, Sunday = 0)
            if (in_array($scheduleDate->dayOfWeek, [0, 6])) {
                continue;
            }
            
            $schedule = ClassSchedule::create([
                'class_id' => $yogaClass->id,
                'instructor_id' => $instructor->id,
                'start_time' => $scheduleDate->copy()->setTime(8, 0, 0),
                'end_time' => $scheduleDate->copy()->setTime(9, 0, 0),
                'recurring' => false,
                'day_of_week' => $scheduleDate->dayOfWeek,
            ]);
            
            $this->command->info('Created schedule: ' . $schedule->start_time . ' to ' . $schedule->end_time);
            
            // Enroll random students in each class
            $studentIds = User::where('role', 'user')
                ->inRandomOrder()
                ->limit(rand(1, 5))
                ->pluck('id')
                ->toArray();
                
            $schedule->users()->syncWithoutDetaching($studentIds);
            
            // Create an afternoon class on Mondays, Wednesdays, and Fridays
            if (in_array($scheduleDate->dayOfWeek, [1, 3, 5])) {
                $afternoonSchedule = ClassSchedule::create([
                    'class_id' => $yogaClass->id,
                    'instructor_id' => $instructor->id,
                    'start_time' => $scheduleDate->copy()->setTime(17, 30, 0),
                    'end_time' => $scheduleDate->copy()->setTime(18, 30, 0),
                    'recurring' => false,
                ]);
                
                // Enroll random students in afternoon class
                $afternoonStudentIds = User::where('role', 'user')
                    ->inRandomOrder()
                    ->limit(rand(1, 5))
                    ->pluck('id')
                    ->toArray();
                    
                $afternoonSchedule->users()->syncWithoutDetaching($afternoonStudentIds);
            }
        }
        
        $this->command->info('Demo data created successfully!');
        $this->command->info('Instructor: prachi@yogastudio.com / password');
        $this->command->info('Student: rahul@example.com / password');
    }
}
