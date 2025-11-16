<?php

namespace App\Filament\Resources\PatientResource\Pages;

use App\Filament\Resources\PatientResource;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions;

class ManagePayments extends ManageRelatedRecords
{
    protected static string $resource = PatientResource::class;

    protected static string $relationship = 'payments';

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';

    protected static ?string $title = 'Manage Payments';

    public function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('amount')
                    ->required()
                    ->numeric()
                    ->prefix('₹')
                    ->step(0.01)
                    ->minValue(0),

                Forms\Components\DatePicker::make('payment_date')
                    ->required()
                    ->native(false)
                    ->default(now()),

                Forms\Components\Select::make('payment_method')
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

                Forms\Components\TextInput::make('total_meetings')
                    ->label('Number of Visits')
                    ->required()
                    ->numeric()
                    ->default(4)
                    ->minValue(1)
                    ->maxValue(20)
                    ->helperText('Total number of visits included in this payment. These visits will be added to remaining balance.')
                    ->suffix('visits'),

                Forms\Components\Select::make('status')
                    ->required()
                    ->options([
                        'pending' => 'Pending',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ])
                    ->default('pending')
                    ->native(false),

                Forms\Components\Textarea::make('notes')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('amount')
                    ->money('INR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('payment_date')
                    ->date('M d, Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('payment_method')
                    ->badge()
                    ->colors([
                        'success' => 'cash',
                        'info' => 'card',
                        'warning' => 'upi',
                        'primary' => 'bank_transfer',
                        'gray' => 'other',
                    ])
                    ->formatStateUsing(fn (string $state): string => ucwords(str_replace('_', ' ', $state))),

                Tables\Columns\TextColumn::make('completed_meetings')
                    ->label('Progress')
                    ->formatStateUsing(fn ($record): string => "{$record->completed_meetings}/{$record->total_meetings}")
                    ->badge()
                    ->color(fn ($record): string => $record->isCompleted() ? 'success' : 'warning'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'completed',
                        'danger' => 'cancelled',
                    ])
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ]),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Add Payment')
                    ->mutateFormDataUsing(function (array $data): array {
                        // Update helper text to be clearer
                        return $data;
                    })
                    ->after(function (array $data, $record) {
                        $patient = $this->getOwnerRecord();
                        $totalVisits = $data['total_meetings'] ?? 0;

                        // Add the visits to remaining balance
                        if ($totalVisits > 0) {
                            $patient->increment('remaining_visits', $totalVisits);

                            \Filament\Notifications\Notification::make()
                                ->success()
                                ->title('Visits Added')
                                ->body("{$totalVisits} visits added to remaining balance.")
                                ->send();
                        }
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getNavigationLabel(): string
    {
        return 'Payments';
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('back_to_dashboard')
                ->label('Back to Dashboard')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->url(fn () => PatientResource::getUrl('view', ['record' => $this->getOwnerRecord()])),
        ];
    }
}
