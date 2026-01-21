<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function index()
    {
        // Get all media grouped by day
        $mediaByDay = [];
        $daysWithImages = [];
        
        for ($day = 1; $day <= 10; $day++) {
            $images = Media::where('day', $day)
                ->get()
                ->pluck('images')
                ->flatten()
                ->filter()
                ->values()
                ->toArray();
            
            $mediaByDay[$day] = $images;
            
            // Track which days have images
            if (count($images) > 0) {
                $daysWithImages[] = $day;
            }
        }
        
        return view('media', compact('mediaByDay', 'daysWithImages'));
    }
}
