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
                    ->collapsed()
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
            Actions\Action::make('add_payment')
                ->label('Add Payment')
                ->icon('heroicon-o-credit-card')
                ->color('success')
                ->form([
                    \Filament\Forms\Components\TextInput::make('amount')
                        ->required()
                        ->numeric()
                        ->prefix('₹')
                        ->step(0.01)
                        ->minValue(0),

                    \Filament\Forms\Components\DatePicker::make('payment_date')
                        ->required()
                        ->native(false)
                        ->default(now()),

                    \Filament\Forms\Components\Select::make('payment_method')
                        ->required()
                        ->options([
                            'cash' => 'Cash',
                            'card' => 'Card',
                            'upi' => 'UPI',
                            'bank_transfer' => 'Bank Transfer',
                            'other' => 'Other',
                        ])
                        ->default('cash')
                        ->native(false),

                    \Filament\Forms\Components\TextInput::make('total_meetings')
                        ->label('Number of Visits')
                        ->required()
                        ->numeric()
                        ->default(4)
                        ->minValue(1)
                        ->maxValue(20)
                        ->helperText('Total number of visits included in this payment. These visits will be added to remaining balance.')
                        ->suffix('visits'),

                    \Filament\Forms\Components\Select::make('status')
                        ->required()
                        ->options([
                            'pending' => 'Pending',
                            'completed' => 'Completed',
                            'cancelled' => 'Cancelled',
                        ])
                        ->default('pending')
                        ->native(false),

                    \Filament\Forms\Components\Textarea::make('notes')
                        ->rows(3)
                        ->columnSpanFull(),
                ])
                ->action(function (array $data, $record) {
                    // Store the number of visits before creating payment
                    $totalVisits = $data['total_meetings'];

                    // Create the payment record
                    $record->payments()->create($data);

                    // Add the visits to remaining balance
                    $record->increment('remaining_visits', $totalVisits);

                    \Filament\Notifications\Notification::make()
                        ->title('Payment added successfully')
                        ->body("{$totalVisits} visits added to remaining balance.")
                        ->success()
                        ->send();
                })
                ->modalWidth('2xl'),

            Actions\Action::make('add_visit')
                ->label('Add Visit')
                ->icon('heroicon-o-calendar-days')
                ->color('info')
                ->form([
                    \Filament\Forms\Components\Section::make('Visit Information')
                        ->schema([
                            \Filament\Forms\Components\TextInput::make('meeting_number')
                                ->label('Visit Number')
                                ->required()
                                ->numeric()
                                ->minValue(1)
                                ->default(fn ($record) => $record->meetings()->count() + 1),

                            \Filament\Forms\Components\DateTimePicker::make('meeting_date')
                                ->label('Visit Date & Time')
                                ->required()
                                ->native(false)
                                ->default(now()),

                            \Filament\Forms\Components\Select::make('status')
                                ->required()
                                ->options([
                                    'scheduled' => 'Scheduled',
                                    'completed' => 'Completed',
                                    'cancelled' => 'Cancelled',
                                    'missed' => 'Missed',
                                ])
                                ->default('completed')
                                ->native(false)
                                ->helperText('Select "Completed" if the visit has already happened'),
                        ])
                        ->columns(3),

                    \Filament\Forms\Components\Section::make('Measurements')
                        ->schema([
                            \Filament\Forms\Components\TextInput::make('weight')
                                ->numeric()
                                ->step(0.1)
                                ->suffix('kg'),

                            \Filament\Forms\Components\TextInput::make('height')
                                ->numeric()
                                ->step(0.1)
                                ->suffix('cm'),
                        ])
                        ->columns(2),

                    \Filament\Forms\Components\Section::make('Visit Notes')
                        ->schema([
                            \Filament\Forms\Components\Textarea::make('difficulties')
                                ->label('Difficulties')
                                ->rows(2),

                            \Filament\Forms\Components\Textarea::make('changes_needed')
                                ->label('Changes Needed')
                                ->rows(2),

                            \Filament\Forms\Components\Textarea::make('weakness_notes')
                                ->label('Weakness Notes')
                                ->rows(2),

                            \Filament\Forms\Components\Textarea::make('general_notes')
                                ->rows(2),
                        ]),

                    \Filament\Forms\Components\Section::make('Add Payment (Optional)')
                        ->description(fn ($record) => $record->remaining_visits === 0
                            ? '⚠️ Patient has no remaining visits. Payment is required to continue.'
                            : "Patient has {$record->remaining_visits} remaining visits. Add payment to add 3 more visits.")
                        ->schema([
                            \Filament\Forms\Components\Toggle::make('add_payment')
                                ->label('Add Payment')
                                ->live()
                                ->default(fn ($record) => $record->remaining_visits === 0),

                            \Filament\Forms\Components\TextInput::make('payment_amount')
                                ->label('Amount')
                                ->numeric()
                                ->prefix('₹')
                                ->step(0.01)
                                ->minValue(0)
                                ->required(fn (\Filament\Forms\Get $get) => $get('add_payment'))
                                ->visible(fn (\Filament\Forms\Get $get) => $get('add_payment')),

                            \Filament\Forms\Components\DatePicker::make('payment_date')
                                ->label('Payment Date')
                                ->native(false)
                                ->default(now())
                                ->visible(fn (\Filament\Forms\Get $get) => $get('add_payment')),

                            \Filament\Forms\Components\Select::make('payment_method')
                                ->label('Payment Method')
                                ->options([
                                    'cash' => 'Cash',
                                    'card' => 'Card',
                                    'upi' => 'UPI',
                                    'bank_transfer' => 'Bank Transfer',
                                    'other' => 'Other',
                                ])
                                ->default('cash')
                                ->native(false)
                                ->visible(fn (\Filament\Forms\Get $get) => $get('add_payment')),

                            \Filament\Forms\Components\Textarea::make('payment_notes')
                                ->label('Payment Notes')
                                ->rows(2)
                                ->visible(fn (\Filament\Forms\Get $get) => $get('add_payment')),
                        ])
                        ->columns(2)
                        ->collapsible(),
                ])
                ->action(function (array $data, $record) {
                    // Check if patient has remaining visits for completed visits
                    if ($data['status'] === 'completed' && $record->remaining_visits <= 0 && !($data['add_payment'] ?? false)) {
                        \Filament\Notifications\Notification::make()
                            ->danger()
                            ->title('No Remaining Visits')
                            ->body('Patient has no remaining visits. Please add a payment to continue.')
                            ->send();
                        return;
                    }

                    // Store payment data before processing
                    $shouldAddPayment = $data['add_payment'] ?? false;
                    $visitStatus = $data['status'];

                    // If payment was added, create payment record and add 3 visits
                    if ($shouldAddPayment && !empty($data['payment_amount'])) {
                        $record->payments()->create([
                            'amount' => $data['payment_amount'],
                            'payment_date' => $data['payment_date'],
                            'payment_method' => $data['payment_method'],
                            'total_meetings' => 3,
                            'completed_meetings' => 0,
                            'status' => 'pending',
                            'notes' => $data['payment_notes'] ?? null,
                        ]);

                        // Add 3 visits to remaining balance
                        $record->increment('remaining_visits', 3);
                        $record->refresh();

                        \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('Payment Added')
                            ->body('Payment recorded and 3 visits added to balance.')
                            ->send();
                    }

                    // Remove payment fields from visit data
                    unset($data['add_payment'], $data['payment_amount'], $data['payment_date'], $data['payment_method'], $data['payment_notes']);

                    // Create the visit
                    $visit = $record->meetings()->create($data);

                    // Decrement remaining visits if this visit is completed
                    if ($visitStatus === 'completed' && $record->remaining_visits > 0) {
                        $record->decrement('remaining_visits');
                    }

                    \Filament\Notifications\Notification::make()
                        ->title('Visit added successfully')
                        ->success()
                        ->send();
                })
                ->modalWidth('3xl'),

            Actions\Action::make('view_payments')
                ->label('View Payments')
                ->icon('heroicon-o-banknotes')
                ->color('warning')
                ->url(fn ($record) => PatientResource::getUrl('payments', ['record' => $record])),

            Actions\Action::make('view_visits')
                ->label('View Visits')
                ->icon('heroicon-o-clipboard-document-list')
                ->color('primary')
                ->url(fn ($record) => PatientResource::getUrl('visits', ['record' => $record])),

            Actions\Action::make('view_diet_plans')
                ->label('View Diet Plans')
                ->icon('heroicon-o-document-text')
                ->color('info')
                ->url(fn ($record) => PatientResource::getUrl('diet-plans', ['record' => $record])),

            Actions\EditAction::make()
                ->label('Edit Patient'),

            Actions\DeleteAction::make(),
        ];
    }
}
