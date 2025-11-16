<?php

namespace App\Filament\Widgets;

use App\Models\Patient;
use App\Models\DietPlan;
use Filament\Widgets\ChartWidget;
use Carbon\Carbon;

class PatientWeightProgressChart extends ChartWidget
{
    protected static ?string $heading = 'Weight Progress Over Time';

    protected static ?int $sort = 3;

    protected static bool $isDiscoverable = false;

    public ?int $patientId = null;

    protected function getData(): array
    {
        if (!$this->patientId) {
            return [
                'datasets' => [],
                'labels' => [],
            ];
        }

        $patient = Patient::find($this->patientId);

        if (!$patient) {
            return [
                'datasets' => [],
                'labels' => [],
            ];
        }

        // Get all diet plans for this patient ordered by date
        $dietPlans = DietPlan::where('patient_id', $this->patientId)
            ->orderBy('plan_date')
            ->get();

        if ($dietPlans->isEmpty()) {
            return [
                'datasets' => [],
                'labels' => [],
            ];
        }

        $labels = [];
        $actualWeights = [];
        $targetWeights = [];

        foreach ($dietPlans as $plan) {
            $labels[] = Carbon::parse($plan->plan_date)->format('M d, Y');
            $actualWeights[] = $plan->patient_weight;
            $targetWeights[] = $patient->target_weight;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Actual Weight',
                    'data' => $actualWeights,
                    'borderColor' => 'rgba(54, 162, 235, 1)',
                    'backgroundColor' => 'rgba(54, 162, 235, 0.1)',
                    'borderWidth' => 2,
                    'tension' => 0.4,
                    'fill' => true,
                ],
                [
                    'label' => 'Target Weight',
                    'data' => $targetWeights,
                    'borderColor' => 'rgba(255, 99, 132, 1)',
                    'backgroundColor' => 'rgba(255, 99, 132, 0.1)',
                    'borderWidth' => 2,
                    'borderDash' => [5, 5],
                    'tension' => 0,
                    'fill' => false,
                ],
            ],
            'labels' => $labels,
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
                    'ticks' => [
                        'callback' => 'function(value) { return value + " kg"; }',
                    ],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'top',
                ],
                'tooltip' => [
                    'callbacks' => [
                        'label' => 'function(context) { return context.dataset.label + ": " + context.parsed.y + " kg"; }',
                    ],
                ],
            ],
        ];
    }
}
