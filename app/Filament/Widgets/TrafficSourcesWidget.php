<?php

namespace App\Filament\Widgets;

use App\Models\PageVisit;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class TrafficSourcesWidget extends ChartWidget
{
    protected static ?string $heading = 'Traffic Sources';
    
    protected static ?int $sort = 2;
    
    protected function getData(): array
    {
        $sources = PageVisit::select('traffic_source', DB::raw('count(*) as count'))
            ->groupBy('traffic_source')
            ->pluck('count', 'traffic_source')
            ->toArray();
        
        return [
            'datasets' => [
                [
                    'label' => 'Visitors',
                    'data' => array_values($sources),
                    'backgroundColor' => [
                        'rgba(34, 197, 94, 0.8)',  // direct - green
                        'rgba(59, 130, 246, 0.8)', // search - blue
                        'rgba(168, 85, 247, 0.8)', // social - purple
                        'rgba(251, 146, 60, 0.8)', // referral - orange
                    ],
                ],
            ],
            'labels' => array_map('ucfirst', array_keys($sources)),
        ];
    }
    
    protected function getType(): string
    {
        return 'doughnut';
    }
}
