<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CategoryVisit;
use App\Models\Visit;

class PlacesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // إنشاء Category جديدة للأماكن السياحية
        $touristCategory = CategoryVisit::firstOrCreate([
            'name' => 'Tourist Attractions',
        ]);
        
        // حذف البيانات القديمة لتجنب التكرار
        Visit::where('category', 'Tourist Attractions')->delete();
        
        // أماكن سياحية في البحرين
        $places = [
            [
                'name' => 'Bahrain National Museum',
                'address' => 'Manama, Bahrain',
                'description' => 'Discover the rich history and culture of Bahrain through fascinating artifacts and exhibitions showcasing the ancient Dilmun civilization.',
                'google_map_link' => 'https://maps.google.com/?q=Bahrain+National+Museum',
                'price' => null, // Free Entry
                'category' => 'Tourist Attractions',
                'images' => ['visits/Gemini4.png', 'visits/Gemini13.png', 'visits/Gemini4.png', 'visits/Gemini13.png'],
            ],
            [
                'name' => 'Bahrain Fort (Qal\'at al-Bahrain)',
                'address' => 'Karbabad, Bahrain',
                'description' => 'UNESCO World Heritage Site showcasing ancient Dilmun civilization ruins and fortifications dating back over 4000 years.',
                'google_map_link' => 'https://maps.google.com/?q=Qal+at+al-Bahrain',
                'price' => null,
                'category' => 'Tourist Attractions',
                'images' => ['visits/Gemini13.png', 'visits/Gemini4.png', 'visits/Gemini13.png'],
            ],
            [
                'name' => 'Tree of Life',
                'address' => 'Jebel Dukhan, Bahrain',
                'description' => 'Ancient 400-year-old mesquite tree standing alone in the desert, a natural wonder and symbol of resilience.',
                'google_map_link' => 'https://maps.google.com/?q=Tree+of+Life+Bahrain',
                'price' => null,
                'category' => 'Tourist Attractions',
                'images' => ['visits/Gemini4.png', 'visits/Gemini13.png'],
            ],
            [
                'name' => 'Al Areen Wildlife Park',
                'address' => 'Sakhir, Bahrain',
                'description' => 'Nature reserve and wildlife sanctuary home to Arabian oryx, gazelles, and various bird species in their natural habitat.',
                'google_map_link' => 'https://maps.google.com/?q=Al+Areen+Wildlife+Park',
                'price' => '2 BHD',
                'category' => 'Tourist Attractions',
                'images' => ['visits/Gemini13.png', 'visits/Gemini4.png', 'visits/Gemini13.png'],
            ],
            [
                'name' => 'Bahrain International Circuit',
                'address' => 'Sakhir, Bahrain',
                'description' => 'Home of the Formula 1 Bahrain Grand Prix, featuring world-class racing facilities and motorsport events.',
                'google_map_link' => 'https://maps.google.com/?q=Bahrain+International+Circuit',
                'price' => '5 BHD',
                'category' => 'Tourist Attractions',
                'images' => ['visits/Gemini4.png', 'visits/Gemini13.png', 'visits/Gemini4.png', 'visits/Gemini13.png'],
            ],
            [
                'name' => 'Lost Paradise of Dilmun Water Park',
                'address' => 'Sakhir, Bahrain',
                'description' => 'Family-friendly water park with thrilling slides, pools, and entertainment for all ages.',
                'google_map_link' => 'https://maps.google.com/?q=Lost+Paradise+of+Dilmun+Water+Park',
                'price' => '15 BHD',
                'category' => 'Tourist Attractions',
                'images' => ['visits/Gemini13.png', 'visits/Gemini4.png', 'visits/Gemini13.png'],
            ],
            [
                'name' => 'Bab Al Bahrain',
                'address' => 'Manama Souq, Manama',
                'description' => 'Historic gateway to Manama Souq, a traditional market offering authentic Bahraini crafts, spices, and souvenirs.',
                'google_map_link' => 'https://maps.google.com/?q=Bab+Al+Bahrain',
                'price' => null,
                'category' => 'Tourist Attractions',
                'images' => ['visits/Gemini4.png', 'visits/Gemini13.png'],
            ],
            [
                'name' => 'Al Fateh Grand Mosque',
                'address' => 'Juffair, Manama',
                'description' => 'One of the largest mosques in the world, featuring beautiful Islamic architecture and a massive fiberglass dome.',
                'google_map_link' => 'https://maps.google.com/?q=Al+Fateh+Grand+Mosque',
                'price' => null,
                'category' => 'Tourist Attractions',
                'images' => ['visits/Gemini13.png', 'visits/Gemini4.png', 'visits/Gemini13.png'],
            ],
            [
                'name' => 'Pearl Monument',
                'address' => 'Manama, Bahrain',
                'description' => 'Iconic monument symbolizing Bahrain\'s pearl diving heritage, located in the heart of Manama.',
                'google_map_link' => 'https://maps.google.com/?q=Pearl+Monument+Bahrain',
                'price' => null,
                'category' => 'Tourist Attractions',
                'images' => ['visits/Gemini4.png', 'visits/Gemini13.png'],
            ],
            [
                'name' => 'Dilmun Burial Mounds',
                'address' => 'A\'ali, Bahrain',
                'description' => 'Ancient burial mounds from the Dilmun civilization, offering insights into Bahrain\'s prehistoric past.',
                'google_map_link' => 'https://maps.google.com/?q=Dilmun+Burial+Mounds',
                'price' => null,
                'category' => 'Tourist Attractions',
                'images' => ['visits/Gemini13.png', 'visits/Gemini4.png', 'visits/Gemini13.png'],
            ],
        ];
        
        foreach ($places as $place) {
            Visit::create($place);
        }
    }
}
