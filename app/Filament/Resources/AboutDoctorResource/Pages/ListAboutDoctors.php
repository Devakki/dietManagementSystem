<?php

namespace App\Filament\Resources\AboutDoctorResource\Pages;

use App\Filament\Resources\AboutDoctorResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAboutDoctors extends ListRecords
{
    protected static string $resource = AboutDoctorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
