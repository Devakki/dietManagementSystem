<?php

namespace App\Filament\Resources\SiteSettingResource\Pages;

use App\Filament\Resources\SiteSettingResource;
use App\Models\SiteSetting;
use Filament\Resources\Pages\EditRecord;

class EditSiteSetting extends EditRecord
{
    protected static string $resource = SiteSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Ensure we always have a record to edit
        if (empty($data)) {
            $setting = SiteSetting::firstOrCreate([]);
            return $setting->toArray();
        }

        return $data;
    }

    public function mount(int | string $record = null): void
    {
        // Always use the first (and only) record
        $this->record = SiteSetting::firstOrCreate([]);

        $this->fillForm();

        $this->previousUrl = url()->previous();
    }
}
