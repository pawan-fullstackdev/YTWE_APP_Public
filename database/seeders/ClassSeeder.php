<?php

namespace Database\Seeders;

use App\Models\ClassModel;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ClassSeeder extends Seeder
{
    public function run()
    {
        // Create some yoga classes if none exist
        if (ClassModel::count() === 0) {
            $classes = [
                ['name' => 'Hatha Yoga', 'description' => 'A gentle introduction to the most basic yoga postures.', 'duration' => 60],
                ['name' => 'Vinyasa Flow', 'description' => 'A dynamic sequence of postures that flow from one to the next.', 'duration' => 75],
                ['name' => 'Yin Yoga', 'description' => 'A slow-paced style of yoga with postures that are held for longer periods of time.', 'duration' => 60],
                ['name' => 'Ashtanga Yoga', 'description' => 'A rigorous style of yoga that follows a specific sequence of postures.', 'duration' => 90],
                ['name' => 'Restorative Yoga', 'description' => 'A restful practice that is all about slowing down and opening your body through passive stretching.', 'duration' => 60],
            ];

            foreach ($classes as $class) {
                ClassModel::create($class);
            }
        }

        // Create an instructor if none exists
        if (User::where('role', 'instructor')->count() === 0) {
            User::create([
                'name' => 'Yoga Instructor',
                'email' => 'instructor@example.com',
                'password' => Hash::make('password'),
                'role' => 'instructor',
                'email_verified_at' => now(),
            ]);
        }
    }
}
