<?php

namespace App\Filament\Widgets;

use App\Models\PageVisit;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class DevicesWidget extends ChartWidget
{
    protected static ?string $heading = 'Devices';
    
    protected static ?int $sort = 3;
    
    protected function getData(): array
    {
        $devices = PageVisit::select('device_type', DB::raw('count(DISTINCT visitor_id) as count'))
            ->groupBy('device_type')
            ->pluck('count', 'device_type')
            ->toArray();
        
        return [
            'datasets' => [
                [
                    'label' => 'Unique Visitors',
                    'data' => array_values($devices),
                    'backgroundColor' => [
                        'rgba(59, 130, 246, 0.8)',  // desktop - blue
                        'rgba(34, 197, 94, 0.8)',   // mobile - green
                        'rgba(251, 146, 60, 0.8)',  // tablet - orange
                    ],
                ],
            ],
            'labels' => array_map('ucfirst', array_keys($devices)),
        ];
    }
    
    protected function getType(): string
    {
        return 'bar';
    }
}
