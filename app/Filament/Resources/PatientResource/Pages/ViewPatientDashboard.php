<?php

namespace App\Filament\Resources\PatientResource\Pages;

use App\Filament\Resources\PatientResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists;
use Filament\Actions;
use Filament\Support\Enums\FontWeight;

class ViewPatientDashboard extends ViewRecord
{
    protected static string $resource = PatientResource::class;

    protected static ?string $title = 'Patient Dashboard';

    protected function getHeaderWidgets(): array
    {
        return [
            \App\Filament\Widgets\PatientQuickActionsWidget::class,
            \App\Filament\Widgets\PatientWeightProgressWidget::class,
        ];
    }

    protected int $headerWidgetsColumns = 2;

    protected function getHeaderWidgetsData(): array
    {
        return [
            'record' => $this->record,
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Patient Overview')
                    ->schema([
                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('name')
                                    ->size(Infolists\Components\TextEntry\TextEntrySize::Large)
                                    ->weight(FontWeight::Bold)
                                    ->icon('heroicon-o-user'),

                                Infolists\Components\TextEntry::make('gender')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        'male' => 'info',
                                        'female' => 'danger',
                                        'other' => 'warning',
                                    }),

                                Infolists\Components\TextEntry::make('mobile_number')
                                    ->icon('heroicon-o-phone')
                                    ->copyable(),
                            ]),

                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('age')
                                    ->suffix(' years')
                                    ->icon('heroicon-o-calendar'),

                                Infolists\Components\TextEntry::make('weight')
                                    ->suffix(' kg')
                                    ->icon('heroicon-o-scale')
                                    ->color('success'),

                                Infolists\Components\TextEntry::make('height')
                                    ->suffix(' cm')
                                    ->icon('heroicon-o-arrow-up'),
                            ]),
                    ])
                    ->columns(1),

                Infolists\Components\Section::make('Goals')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('goal_type')
                                    ->label('Goal Type')
                                    ->badge()
                                    ->color(fn (?string $state): string => match ($state) {
                                        'weight_loss' => 'success',
                                        'health_related' => 'info',
                                        default => 'gray',
                                    })
                                    ->formatStateUsing(fn (?string $state): string => $state ? ucwords(str_replace('_', ' ', $state)) : 'No goal set')
                                    ->default('No goal set'),

                                Infolists\Components\TextEntry::make('target_weight')
                                    ->suffix(' kg')
                                    ->visible(fn ($record) => $record->goal_type === 'weight_loss'),
                            ]),

                        Infolists\Components\TextEntry::make('health_goal')
                            ->label('Health Goal Description')
                            ->visible(fn ($record) => $record->goal_type === 'health_related'),

                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('goal_start_date')
                                    ->date()
                                    ->visible(fn ($record) => $record->goal_type !== null),

                                Infolists\Components\TextEntry::make('goal_target_date')
                                    ->date()
                                    ->visible(fn ($record) => $record->goal_type !== null),
                            ]),
                    ])
                    ->collapsed(false)
                    ->visible(fn ($record) => $record->goal_type !== null),

                Infolists\Components\Section::make('Quick Stats')
                    ->schema([
                        Infolists\Components\Grid::make(4)
                            ->schema([
                                Infolists\Components\TextEntry::make('payments_count')
                                    ->label('Total Payments')
                                    ->state(fn ($record) => $record->payments()->count())
                                    ->icon('heroicon-o-credit-card')
                                    ->color('success'),

                                Infolists\Components\TextEntry::make('remaining_visits')
                                    ->label('Remaining Visits')
                                    ->state(fn ($record) => $record->remaining_visits)
                                    ->icon('heroicon-o-ticket')
                                    ->badge()
                                    ->color(fn ($record): string => match(true) {
                                        $record->remaining_visits === 0 => 'danger',
                                        $record->remaining_visits <= 2 => 'warning',
                                        default => 'success',
                                    }),

                                Infolists\Components\TextEntry::make('total_visits')
                                    ->label('Total Visits')
                                    ->state(fn ($record) => $record->meetings()->count())
                                    ->icon('heroicon-o-calendar-days')
                                    ->color('info'),

                                Infolists\Components\TextEntry::make('upcoming_visits')
                                    ->label('Upcoming')
                                    ->state(fn ($record) => $record->meetings()->where('status', 'scheduled')->where('meeting_date', '>=', now())->count())
                                    ->icon('heroicon-o-calendar')
                                    ->color('primary'),
                            ]),
                    ]),

                Infolists\Components\Section::make('Notes')
                    ->schema([
                        Infolists\Components\TextEntry::make('remark')
                            ->default('No remarks'),
                    ])
                    ->collapsed()
                    ->visible(fn ($record) => $record->remark !== null),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()
                ->label('Edit Patient'),

            Actions\DeleteAction::make(),
        ];
    }
}
