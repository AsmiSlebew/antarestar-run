<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = \App\Models\EventCategory::all();

        // 5K Run
        $category5k = $categories->firstWhere('name', '5K Run');
        if ($category5k) {
            \App\Models\Event::create([
                'title' => 'Sunrise 5K Fun Run',
                'description' => 'A gentle 5k run to start your day with energy. Suitable for beginners.',
                'event_date' => now()->addMonth(),
                'price' => 150000,
                'quota' => 200,
                'event_category_id' => $category5k->id,
            ]);
        }

        // 10K Run
        $category10k = $categories->firstWhere('name', '10K Run');
        if ($category10k) {
            \App\Models\Event::create([
                'title' => 'City Challenge 10K',
                'description' => 'Push your limits with our annual city 10k run through the heart of the district.',
                'event_date' => now()->addMonths(2),
                'price' => 250000,
                'quota' => 150,
                'event_category_id' => $category10k->id,
            ]);
        }

        // Half Marathon
        $categoryHalf = $categories->firstWhere('name', 'Half Marathon');
        if ($categoryHalf) {
            \App\Models\Event::create([
                'title' => 'Mountain View Half Marathon',
                'description' => 'Scenic half marathon with breathtaking mountain views. Challenging terrain.',
                'event_date' => now()->addMonths(3),
                'price' => 450000,
                'quota' => 100,
                'event_category_id' => $categoryHalf->id,
            ]);
        }
    }
}
