<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EventCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            '5K Run',
            '10K Run',
            'Half Marathon',
        ];

        foreach ($categories as $category) {
            \App\Models\EventCategory::create(['name' => $category]);
        }
    }
}
