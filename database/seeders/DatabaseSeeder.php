<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\ClassModel;
use App\Models\ClassSchedule;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@yogastudio.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Create Instructor User
        $instructor = User::create([
            'name' => 'Yoga Instructor',
            'email' => 'instructor@yogastudio.com',
            'password' => Hash::make('password123'),
            'role' => 'admin', // Instructors need admin access to view their schedules
        ]);

        // Create Regular Users
        $users = [];
        for ($i = 1; $i <= 10; $i++) {
            $users[] = User::create([
                'name' => "Student $i",
                'email' => "student$i@example.com",
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]);
        }

        // Create Yoga Classes
        $classes = [
            [
                'name' => 'Morning Vinyasa Flow',
                'description' => 'Energizing flow to start your day with breath-synchronized movement',
                'instructor_id' => $instructor->id,
                'duration' => 60,
                'level' => 'Intermediate',
                'price' => 15.00
            ],
            [
                'name' => 'Gentle Hatha Yoga',
                'description' => 'Slow-paced practice focusing on basic postures and relaxation',
                'instructor_id' => $instructor->id,
                'duration' => 75,
                'level' => 'Beginner',
                'price' => 12.00
            ],
            [
                'name' => 'Power Yoga',
                'description' => 'Fast-paced, fitness-based approach to vinyasa-style yoga',
                'instructor_id' => $instructor->id,
                'duration' => 90,
                'level' => 'Advanced',
                'price' => 20.00
            ],
            [
                'name' => 'Yin Yoga',
                'description' => 'Meditative practice with longer-held passive poses',
                'instructor_id' => $instructor->id,
                'duration' => 60,
                'level' => 'All Levels',
                'price' => 15.00
            ],
            [
                'name' => 'Hot Yoga',
                'description' => 'Yoga practice in a heated room to increase flexibility',
                'instructor_id' => $instructor->id,
                'duration' => 60,
                'level' => 'Intermediate',
                'price' => 18.00
            ],
        ];

        $classModels = [];
        foreach ($classes as $classData) {
            $classModels[] = ClassModel::create($classData);
        }

        // Create Class Schedules for the next 2 weeks
        $schedules = [];
        $startDate = Carbon::now()->addDays(1)->setTime(9, 0);
        
        for ($day = 0; $day < 14; $day++) {
            foreach ($classModels as $index => $class) {
                // Create 2-3 schedules per day for different classes
                if ($index % 2 == $day % 2) {
                    $startTime = $startDate->copy()->addDays($day)->setTime(6 + ($index * 2), 0);
                    $endTime = $startTime->copy()->addMinutes($class->duration);
                    
                    $schedule = ClassSchedule::create([
                        'class_id' => $class->id,
                        'instructor_id' => $instructor->id,
                        'start_time' => $startTime,
                        'end_time' => $endTime,
                        'recurring' => false,
                        'day_of_week' => null,
                    ]);
                    
                    $schedules[] = $schedule;
                    
                    // Enroll some random users in each schedule
                    $randomUsers = collect($users)->random(rand(3, 7));
                    foreach ($randomUsers as $user) {
                        $schedule->users()->attach($user->id, [
                            'enrolled_at' => Carbon::now(),
                            'attended' => false,
                        ]);
                    }
                }
            }
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin Email: admin@yogastudio.com');
        $this->command->info('Admin Password: admin123');
        $this->command->info('');
        $this->command->info('Instructor Email: instructor@yogastudio.com');
        $this->command->info('Instructor Password: password123');
        $this->command->info('');
        $this->command->info('Student Emails: student1@example.com to student10@example.com');
        $this->command->info('Student Password: password123');
    }
}
