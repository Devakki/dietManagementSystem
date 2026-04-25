<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Patient;

class PatientWeightProgressWidget extends ChartWidget
{
    protected static ?string $heading = 'Weight Progress';

    protected static ?int $sort = 1;

    protected static bool $isDiscoverable = false;

    public ?Patient $record = null;

    protected function getData(): array
    {
        if (!$this->record) {
            return [
                'datasets' => [],
                'labels' => [],
            ];
        }

        // Get weight history from meetings
        $weightHistory = $this->record->meetings()
            ->orderBy('meeting_date', 'asc')
            ->get()
            ->map(function($meeting) {
                return [
                    'date' => $meeting->meeting_date->format('M d, Y'),
                    'weight' => $meeting->weight
                ];
            });

        if ($weightHistory->isEmpty()) {
            return [
                'datasets' => [],
                'labels' => [],
            ];
        }

        return [
            'datasets' => [
                [
                    'label' => 'Weight (kg)',
                    'data' => $weightHistory->pluck('weight')->toArray(),
                    'borderColor' => 'rgb(75, 192, 192)',
                    'backgroundColor' => 'rgba(75, 192, 192, 0.2)',
                    'tension' => 0.4,
                    'fill' => true,
                ],
            ],
            'labels' => $weightHistory->pluck('date')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'beginAtZero' => false,
                    'title' => [
                        'display' => true,
                        'text' => 'Weight (kg)',
                    ],
                ],
                'x' => [
                    'title' => [
                        'display' => true,
                        'text' => 'Visit Date',
                    ],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'display' => true,
                ],
            ],
        ];
    }
}
