<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use App\Models\CategoryVisit;
use Illuminate\Http\Request;

class PlacesController extends Controller
{
    public function index()
    {
        $places = Visit::orderBy('created_at', 'desc')->get();
        
        // Get categories that have places (using category names from places)
        $categoriesWithPlaces = $places->pluck('category')->unique()->values()->toArray();
        
        // Get all categories from database
        $allCategories = CategoryVisit::pluck('name')->toArray();
        
        return view('places', compact('places', 'categoriesWithPlaces', 'allCategories'));
    }
}
