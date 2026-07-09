<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Job;
use App\Models\Resume;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@careerconnectbd.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $employer = User::create([
            'name' => 'Employer One',
            'email' => 'employer@careerconnectbd.com',
            'password' => Hash::make('password123'),
            'role' => 'employer',
        ]);

        $jobSeeker = User::create([
            'name' => 'Job Seeker One',
            'email' => 'seeker@careerconnectbd.com',
            'password' => Hash::make('password123'),
            'role' => 'job_seeker',
        ]);

        Resume::create([
            'user_id' => $jobSeeker->id,
            'headline' => 'Software Developer',
            'summary' => 'Passionate about Laravel and full-stack development.',
            'experience' => 'Worked on multiple web applications and SaaS products.',
            'skills' => 'PHP, Laravel, MySQL, Bootstrap',
        ]);

        $company = Company::create([
            'user_id' => $employer->id,
            'name' => 'BrightLabs Ltd.',
            'industry' => 'Software',
            'location' => 'Dhaka',
            'description' => 'A fast-growing digital product company.',
            'website' => 'https://example.com',
        ]);

        Job::create([
            'company_id' => $company->id,
            'title' => 'Senior Laravel Developer',
            'location' => 'Dhaka',
            'type' => 'Full-time',
            'salary' => '$1200',
            'description' => 'Build scalable web applications with Laravel and Vue.',
            'requirements' => 'PHP, Laravel, MySQL, problem-solving skills.',
        ]);

        Job::create([
            'company_id' => $company->id,
            'title' => 'UI/UX Designer',
            'location' => 'Remote',
            'type' => 'Contract',
            'salary' => '$900',
            'description' => 'Create intuitive interfaces for modern recruitment products.',
            'requirements' => 'Figma, responsive design, product thinking.',
        ]);
    }
}
