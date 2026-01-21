<?php

namespace App\Filament\Widgets;

use App\Models\ButtonClick;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class TopPlacesWidget extends BaseWidget
{
    protected static ?int $sort = 5;
    
    protected function getStats(): array
    {
        $topPlaces = ButtonClick::where('button_type', 'google_map')
            ->whereNotNull('related_name')
            ->select('related_name', DB::raw('count(*) as clicks'))
            ->groupBy('related_name')
            ->orderByDesc('clicks')
            ->limit(10)
            ->get();
        
        $stats = [];
        foreach ($topPlaces as $index => $place) {
            $stats[] = Stat::make($place->related_name, number_format($place->clicks) . ' clicks')
                ->description('Rank #' . ($index + 1))
                ->color(match(true) {
                    $index === 0 => 'success',
                    $index === 1 => 'warning',
                    $index === 2 => 'info',
                    default => 'gray',
                });
        }
        
        return $stats;
    }
}
