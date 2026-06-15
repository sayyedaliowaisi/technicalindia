<?php

namespace Database\Seeders;

use App\Models\JobListing;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       JobListing::create([
    'title' => 'Laravel Developer',
    'slug' => 'laravel-developer',
    'location' => 'Remote',
    'type' => 'Full Time',
    'description' => 'We are looking for Laravel developers...',
    'requirements' => 'PHP, Laravel, MySQL'
]);
    }
}
