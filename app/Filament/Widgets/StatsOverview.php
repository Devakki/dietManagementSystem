<?php

namespace App\Filament\Widgets;

use App\Models\Patient;
use App\Models\Payment;
use App\Models\Meeting;
use App\Models\Recipe;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        return [
            Stat::make('Total Patients', Patient::count())
                ->description('All registered patients')
                ->descriptionIcon('heroicon-m-users')
                ->color('success')
                ->chart([7, 3, 4, 5, 6, 3, 5, 3]),

            Stat::make('Total Meetings', Meeting::count())
                ->description('All scheduled meetings')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('info')
                ->chart([3, 2, 5, 3, 7, 4, 6, 8]),

            Stat::make('Total Payments', 'Rs. ' . number_format(Payment::sum('amount'), 2))
                ->description('Revenue generated')
                ->descriptionIcon('heroicon-m-currency-rupee')
                ->color('warning')
                ->chart([4, 8, 5, 6, 9, 7, 10, 12]),

            Stat::make('Total Recipes', Recipe::count())
                ->description('Available recipes')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary')
                ->chart([2, 4, 3, 5, 4, 6, 5, 7]),
        ];
    }
}
