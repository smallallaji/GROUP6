<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TeamBoardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hr = Department::create(['name' => 'Human Resources', 'description' => 'People, benefits, and workplace support']);
        $engineering = Department::create(['name' => 'Engineering', 'description' => 'Product and platform engineering']);

        $admin = User::factory()->create([
            'name' => 'TeamBoard Admin',
            'email' => 'admin@teamboard.local',
            'password' => Hash::make('password'),
            'department_id' => $hr->id,
            'role' => 'administrator',
            'job_title' => 'System Administrator',
            'is_active' => true,
        ]);

        $manager = User::factory()->create([
            'name' => 'Morgan Manager',
            'email' => 'manager@teamboard.local',
            'password' => Hash::make('password'),
            'department_id' => $engineering->id,
            'role' => 'manager',
            'job_title' => 'Engineering Manager',
            'is_active' => true,
        ]);

        User::factory()->create([
            'name' => 'Alex Employee',
            'email' => 'employee@teamboard.local',
            'password' => Hash::make('password'),
            'department_id' => $engineering->id,
            'role' => 'employee',
            'job_title' => 'Software Engineer',
            'is_active' => true,
        ]);

        Announcement::create([
            'author_id' => $admin->id,
            'department_id' => null,
            'title' => 'Welcome to TeamBoard',
            'body' => 'Use this notice board to find company announcements, employee profiles, and shared documents.',
            'published_at' => now(),
        ]);

        Announcement::create([
            'author_id' => $manager->id,
            'department_id' => $engineering->id,
            'title' => 'Engineering stand-up update',
            'body' => 'The engineering team stand-up will begin at 9:30 AM on weekdays.',
            'published_at' => now(),
        ]);
    }
}
