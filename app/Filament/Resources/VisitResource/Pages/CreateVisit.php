<?php

namespace App\Filament\Resources\VisitResource\Pages;

use App\Filament\Resources\VisitResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateVisit extends CreateRecord
{
    protected static string $resource = VisitResource::class;
    
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Convert images array to JSON format
        if (isset($data['images']) && is_array($data['images'])) {
            $data['images'] = array_values($data['images']); // Re-index array
        }
        
        return $data;
    }
}
