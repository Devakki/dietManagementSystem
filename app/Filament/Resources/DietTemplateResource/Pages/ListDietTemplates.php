<?php

namespace App\Filament\Resources\DietTemplateResource\Pages;

use App\Filament\Resources\DietTemplateResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDietTemplates extends ListRecords
{
    protected static string $resource = DietTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
