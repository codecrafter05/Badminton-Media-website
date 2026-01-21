<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Media;

class MediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // حذف البيانات القديمة لتجنب التكرار
        Media::truncate();
        
        // Day 1 - 15 images (mix of both)
        $day1Images = [];
        for ($i = 0; $i < 15; $i++) {
            $day1Images[] = 'media/' . ($i % 2 === 0 ? 'Gemini4.png' : 'Gemini13.png');
        }
        Media::create([
            'day' => 1,
            'images' => $day1Images,
        ]);
        
        // Day 2 - 8 images
        $day2Images = [];
        for ($i = 0; $i < 8; $i++) {
            $day2Images[] = 'media/' . ($i % 2 === 0 ? 'Gemini13.png' : 'Gemini4.png');
        }
        Media::create([
            'day' => 2,
            'images' => $day2Images,
        ]);
        
        // Day 3 - 12 images
        $day3Images = [];
        for ($i = 0; $i < 12; $i++) {
            $day3Images[] = 'media/' . ($i % 2 === 0 ? 'Gemini4.png' : 'Gemini13.png');
        }
        Media::create([
            'day' => 3,
            'images' => $day3Images,
        ]);
        
        // Day 4 - 20 images
        $day4Images = [];
        for ($i = 0; $i < 20; $i++) {
            $day4Images[] = 'media/' . ($i % 2 === 0 ? 'Gemini4.png' : 'Gemini13.png');
        }
        Media::create([
            'day' => 4,
            'images' => $day4Images,
        ]);
        
        // Day 5 - 6 images
        $day5Images = [];
        for ($i = 0; $i < 6; $i++) {
            $day5Images[] = 'media/' . ($i % 2 === 0 ? 'Gemini4.png' : 'Gemini13.png');
        }
        Media::create([
            'day' => 5,
            'images' => $day5Images,
        ]);
        
        // Day 6 - 18 images
        $day6Images = [];
        for ($i = 0; $i < 18; $i++) {
            $day6Images[] = 'media/' . ($i % 2 === 0 ? 'Gemini4.png' : 'Gemini13.png');
        }
        Media::create([
            'day' => 6,
            'images' => $day6Images,
        ]);
        
        // Day 7 - 10 images
        $day7Images = [];
        for ($i = 0; $i < 10; $i++) {
            $day7Images[] = 'media/' . ($i % 2 === 0 ? 'Gemini13.png' : 'Gemini4.png');
        }
        Media::create([
            'day' => 7,
            'images' => $day7Images,
        ]);
    }
}
