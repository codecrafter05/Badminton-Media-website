<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PageVisit;
use App\Models\ButtonClick;
use Illuminate\Support\Facades\Cookie;

class AnalyticsController extends Controller
{
    public function updateDuration(Request $request)
    {
        $request->validate([
            'page_path' => 'required|string',
            'duration' => 'required|integer|min:0',
        ]);
        
        $visitorId = $request->cookie('visitor_id');
        if (!$visitorId) {
            return response()->json(['error' => 'Visitor ID not found'], 400);
        }
        
        $inputPath = $request->input('page_path') ?: '/';
        // Normalize path (ensure consistency)
        $pagePath = $inputPath === '/' ? '/' : (str_starts_with($inputPath, '/') ? $inputPath : '/' . $inputPath);
        
        // تحديث آخر زيارة لهذا الزائر في هذه الصفحة (check both formats)
        $visit = PageVisit::where('visitor_id', $visitorId)
            ->where(function($query) use ($pagePath) {
                $query->where('page_path', $pagePath)
                      ->orWhere('page_path', ltrim($pagePath, '/'))
                      ->orWhere('page_path', '/' . ltrim($pagePath, '/'));
            })
            ->latest('visited_at')
            ->first();
        
        if ($visit) {
            $visit->update([
                'duration' => $request->input('duration'),
                'is_bounce' => $request->input('duration', 0) < 5, // أقل من 5 ثواني = bounce
            ]);
        }
        
        return response()->json(['success' => true]);
    }
    
    public function trackClick(Request $request)
    {
        $request->validate([
            'button_type' => 'required|string',
            'page_path' => 'required|string',
            'url' => 'nullable|url',
            'related_id' => 'nullable|string',
            'related_name' => 'nullable|string',
        ]);
        
        $visitorId = $request->cookie('visitor_id');
        if (!$visitorId) {
            return response()->json(['error' => 'Visitor ID not found'], 400);
        }
        
        ButtonClick::create([
            'session_id' => session()->getId(),
            'visitor_id' => $visitorId,
            'button_type' => $request->input('button_type'),
            'button_text' => $request->input('button_text'),
            'page_path' => $request->input('page_path') ?: '/',
            'related_id' => $request->input('related_id'),
            'related_name' => $request->input('related_name'),
            'url' => $request->input('url'),
            'ip_address' => $request->ip(),
            'clicked_at' => now(),
        ]);
        
        return response()->json(['success' => true]);
    }
}
