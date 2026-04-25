<?php

namespace App\Filament\Resources\AboutDoctorResource\Pages;

use App\Filament\Resources\AboutDoctorResource;
use App\Models\AboutDoctor;
use Filament\Resources\Pages\EditRecord;

class EditAboutDoctor extends EditRecord
{
    protected static string $resource = AboutDoctorResource::class;

    protected static ?string $title = 'About Doctor';

    protected function getHeaderActions(): array
    {
        return [
            // Remove delete action - we always need this record
        ];
    }

    public function mount(int | string $record = null): void
    {
        // Get the first record or create a new one if none exists
        $record = AboutDoctor::first();

        if (!$record) {
            $record = AboutDoctor::create([
                'title' => 'Dt. Zalak Vaghasia',
                'subtitle' => 'Expert Dietician & Clinical Nutritionist',
                'description' => 'Add description here...',
                'rating' => 5.0,
                'total_reviews' => 91,
                'is_active' => true,
            ]);
        }

        parent::mount($record->id);
    }
}
