<?php

namespace App\Filament\Resources\CategoryVisitResource\Pages;

use App\Filament\Resources\CategoryVisitResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCategoryVisits extends ListRecords
{
    protected static string $resource = CategoryVisitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
