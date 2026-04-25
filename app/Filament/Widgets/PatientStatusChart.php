<?php

namespace App\Filament\Widgets;

use App\Models\Patient;
use Filament\Widgets\ChartWidget;

class PatientStatusChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected static ?string $heading = 'Patients by Gender';

    protected function getData(): array
    {
        $maleCount = Patient::where('gender', 'male')->count();
        $femaleCount = Patient::where('gender', 'female')->count();
        $otherCount = Patient::whereNotIn('gender', ['male', 'female'])->count();

        return [
            'datasets' => [
                [
                    'label' => 'Patients by Gender',
                    'data' => [$maleCount, $femaleCount, $otherCount],
                    'backgroundColor' => [
                        'rgb(54, 162, 235)',
                        'rgb(255, 99, 132)',
                        'rgb(255, 205, 86)',
                    ],
                ],
            ],
            'labels' => ['Male', 'Female', 'Other'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
