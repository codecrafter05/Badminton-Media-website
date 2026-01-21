<?php

namespace App\Filament\Widgets;

use App\Models\PageVisit;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class PeakHoursWidget extends ChartWidget
{
    protected static ?string $heading = 'Peak Hours (Last 7 Days)';
    
    protected static ?int $sort = 4;
    
    protected function getData(): array
    {
        $hours = [];
        for ($i = 0; $i < 24; $i++) {
            $hours[$i] = 0;
        }
        
        $visits = PageVisit::where('visited_at', '>=', now()->subDays(7))
            ->select(DB::raw('HOUR(visited_at) as hour'), DB::raw('count(*) as count'))
            ->groupBy('hour')
            ->pluck('count', 'hour')
            ->toArray();
        
        foreach ($visits as $hour => $count) {
            $hours[$hour] = $count;
        }
        
        return [
            'datasets' => [
                [
                    'label' => 'Visits',
                    'data' => array_values($hours),
                    'backgroundColor' => 'rgba(59, 130, 246, 0.8)',
                    'borderColor' => 'rgba(59, 130, 246, 1)',
                ],
            ],
            'labels' => array_map(function($h) {
                return sprintf('%02d:00', $h);
            }, array_keys($hours)),
        ];
    }
    
    protected function getType(): string
    {
        return 'line';
    }
}
