<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use App\Models\Patient;

class PatientQuickActionsWidget extends Widget
{
    protected static string $view = 'filament.widgets.patient-quick-actions-widget';

    protected static bool $isDiscoverable = false;

    public ?Patient $record = null;

    protected int | string | array $columnSpan = 1;
}
