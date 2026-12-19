<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $php = Course::create(['title' => 'PHP', 'description' => 'PHP basics to advanced', 'price' => 1500, 'duration' => 40]);
        $laravel = Course::create(['title' => 'Laravel', 'description' => 'Laravel framework', 'price' => 2500, 'duration' => 60]);

        foreach (['Ahmed', 'Mohamed', 'Sara'] as $n) {
            $php->students()->create(['name' => $n, 'email' => strtolower($n) . '@example.com', 'phone' => '01000000000']);
        }
        foreach (['Omar', 'Ali'] as $n) {
            $laravel->students()->create(['name' => $n, 'email' => strtolower($n) . '@example.com']);
        }
    }
}
