<?php

namespace App\Filament\Widgets;

use App\Models\PageVisit;
use App\Models\ButtonClick;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class AnalyticsStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        // Unique Visitors (based on visitor_id) - نفس الزائر يحسب مرة واحدة فقط
        $uniqueVisitors = PageVisit::distinct('visitor_id')->count('visitor_id');
        
        // Total Unique Page Views (زوار فريدين لكل صفحة - نفس الزائر في نفس الصفحة يحسب مرة واحدة)
        $totalUniquePageViews = PageVisit::select('visitor_id', 'page_name')
            ->distinct('visitor_id', 'page_name')
            ->count();
        
        // Total Page Views (جميع الزيارات)
        $totalPageViews = PageVisit::count();
        
        // Returning Visitors (زوار زاروا أكثر من صفحة واحدة)
        $returningVisitors = PageVisit::select('visitor_id')
            ->groupBy('visitor_id')
            ->havingRaw('COUNT(DISTINCT page_name) > 1')
            ->count();
        
        // Average Session Duration (in seconds)
        $avgDuration = PageVisit::where('duration', '>', 0)
            ->avg('duration');
        $avgDurationFormatted = $avgDuration ? gmdate('H:i:s', (int)$avgDuration) : '0:00:00';
        
        // Bounce Rate
        $totalVisits = PageVisit::count();
        $bounces = PageVisit::where('is_bounce', true)->count();
        $bounceRate = $totalVisits > 0 ? round(($bounces / $totalVisits) * 100, 1) : 0;
        
        // Page-specific stats (use page_name for accuracy) - زوار فريدين فقط
        $homeVisits = PageVisit::where('page_name', 'Home')
            ->distinct('visitor_id')
            ->count('visitor_id');
        
        $mediaVisits = PageVisit::where('page_name', 'Media')
            ->distinct('visitor_id')
            ->count('visitor_id');
        
        $placesVisits = PageVisit::where('page_name', 'Places')
            ->distinct('visitor_id')
            ->count('visitor_id');
        
        // Google Map Clicks
        $mapClicks = ButtonClick::where('button_type', 'google_map')->count();
        
        // Conversion Rate (Map Clicks / Places Visitors)
        $conversionRate = $placesVisits > 0 ? round(($mapClicks / $placesVisits) * 100, 1) : 0;
        
        return [
            Stat::make('Total Unique Visitors', number_format($uniqueVisitors))
                ->description('All time unique visitors (same device = 1 visitor)')
                ->descriptionIcon('heroicon-o-users')
                ->color('success'),
            
            Stat::make('Total Unique Page Views', number_format($totalUniquePageViews))
                ->description('Unique visitors per page (same visitor = 1 view per page)')
                ->descriptionIcon('heroicon-o-eye')
                ->color('info'),
            
            Stat::make('Total Page Views', number_format($totalPageViews))
                ->description('All page visits (including repeats)')
                ->descriptionIcon('heroicon-o-chart-bar')
                ->color('gray'),
            
            Stat::make('Returning Visitors', number_format($returningVisitors))
                ->description(number_format(max(0, $uniqueVisitors - $returningVisitors)) . ' new visitors')
                ->descriptionIcon('heroicon-o-arrow-path')
                ->color('warning'),
            
            Stat::make('Avg. Session Duration', $avgDurationFormatted)
                ->description('Average time on site')
                ->descriptionIcon('heroicon-o-clock')
                ->color('primary'),
            
            Stat::make('Bounce Rate', $bounceRate . '%')
                ->description($bounces . ' bounces out of ' . $totalVisits . ' visits')
                ->descriptionIcon('heroicon-o-arrow-trending-down')
                ->color($bounceRate > 50 ? 'danger' : 'success'),
            
            Stat::make('Home Page Visitors', number_format($homeVisits))
                ->description('Unique visitors (same visitor = 1 count)')
                ->descriptionIcon('heroicon-o-home')
                ->color('info'),
            
            Stat::make('Media Page Visitors', number_format($mediaVisits))
                ->description('Unique visitors (same visitor = 1 count)')
                ->descriptionIcon('heroicon-o-photo')
                ->color('info'),
            
            Stat::make('Places Page Visitors', number_format($placesVisits))
                ->description('Unique visitors (same visitor = 1 count)')
                ->descriptionIcon('heroicon-o-map-pin')
                ->color('info'),
            
            Stat::make('Google Map Clicks', number_format($mapClicks))
                ->description($conversionRate . '% conversion rate')
                ->descriptionIcon('heroicon-o-map')
                ->color('success'),
        ];
    }
}
