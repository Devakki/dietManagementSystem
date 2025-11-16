<?php

namespace App\Filament\Resources\PatientResource\Pages;

use App\Filament\Resources\PatientResource;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Actions;

class ManageVisits extends ManageRelatedRecords
{
    protected static string $resource = PatientResource::class;

    protected static string $relationship = 'meetings';

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $title = 'Manage Visits';

    public function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Visit Information')
                    ->schema([
                        Forms\Components\TextInput::make('meeting_number')
                            ->label('Visit Number')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->default(fn () => $this->getOwnerRecord()->meetings()->count() + 1),

                        Forms\Components\DateTimePicker::make('meeting_date')
                            ->label('Visit Date & Time')
                            ->required()
                            ->native(false)
                            ->default(now()),

                        Forms\Components\Select::make('status')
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

                Forms\Components\Section::make('Measurements')
                    ->schema([
                        Forms\Components\TextInput::make('weight')
                            ->numeric()
                            ->step(0.1)
                            ->suffix('kg'),

                        Forms\Components\TextInput::make('height')
                            ->numeric()
                            ->step(0.1)
                            ->suffix('cm'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Visit Notes')
                    ->schema([
                        Forms\Components\Textarea::make('difficulties')
                            ->label('Difficulties')
                            ->rows(2),

                        Forms\Components\Textarea::make('changes_needed')
                            ->label('Changes Needed')
                            ->rows(2),

                        Forms\Components\Textarea::make('weakness_notes')
                            ->label('Weakness Notes')
                            ->rows(2),

                        Forms\Components\Textarea::make('general_notes')
                            ->rows(2),
                    ]),

                Forms\Components\Section::make('Add Payment (Optional)')
                    ->description('Add payment if patient is paying during this visit. Payment will add 3 visits to remaining balance.')
                    ->schema([
                        Forms\Components\Toggle::make('add_payment')
                            ->label('Add Payment')
                            ->live()
                            ->default(false),

                        Forms\Components\TextInput::make('payment_amount')
                            ->label('Amount')
                            ->numeric()
                            ->prefix('₹')
                            ->step(0.01)
                            ->minValue(0)
                            ->required(fn (Forms\Get $get) => $get('add_payment'))
                            ->visible(fn (Forms\Get $get) => $get('add_payment')),

                        Forms\Components\DatePicker::make('payment_date')
                            ->label('Payment Date')
                            ->native(false)
                            ->default(now())
                            ->visible(fn (Forms\Get $get) => $get('add_payment')),

                        Forms\Components\Select::make('payment_method')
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
                            ->visible(fn (Forms\Get $get) => $get('add_payment')),

                        Forms\Components\Textarea::make('payment_notes')
                            ->label('Payment Notes')
                            ->rows(2)
                            ->visible(fn (Forms\Get $get) => $get('add_payment')),
                    ])
                    ->columns(2)
                    ->collapsible(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('meeting_number')
                    ->label('#')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('meeting_date')
                    ->label('Date & Time')
                    ->dateTime('M d, Y h:i A')
                    ->sortable(),

                Tables\Columns\TextColumn::make('weight')
                    ->suffix(' kg'),

                Tables\Columns\TextColumn::make('height')
                    ->suffix(' cm'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'warning' => 'scheduled',
                        'success' => 'completed',
                        'danger' => 'cancelled',
                        'gray' => 'missed',
                    ]),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'scheduled' => 'Scheduled',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                        'missed' => 'Missed',
                    ]),
            ])
            ->defaultSort('meeting_date', 'desc')
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Add Visit')
                    ->mutateFormDataUsing(function (array $data): array {
                        $patient = $this->getOwnerRecord();

                        // Store payment data before removing it
                        $paymentData = [
                            'add_payment' => $data['add_payment'] ?? false,
                            'payment_amount' => $data['payment_amount'] ?? null,
                            'payment_date' => $data['payment_date'] ?? null,
                            'payment_method' => $data['payment_method'] ?? null,
                            'payment_notes' => $data['payment_notes'] ?? null,
                        ];

                        // Check if patient has remaining visits for completed visits
                        if ($data['status'] === 'completed' && $patient->remaining_visits <= 0 && !$paymentData['add_payment']) {
                            \Filament\Notifications\Notification::make()
                                ->danger()
                                ->title('No Remaining Visits')
                                ->body('Patient has no remaining visits. Please add a payment to continue.')
                                ->send();

                            throw new \Exception('No remaining visits available');
                        }

                        // Store in a way we can access it later
                        $data['_payment_data'] = $paymentData;

                        // Remove payment fields from visit data
                        unset($data['add_payment'], $data['payment_amount'], $data['payment_date'], $data['payment_method'], $data['payment_notes']);

                        return $data;
                    })
                    ->after(function (array $data, $record) {
                        $patient = $this->getOwnerRecord();
                        $paymentData = $data['_payment_data'] ?? [];

                        // If payment was added, create payment record and add 3 visits
                        if (($paymentData['add_payment'] ?? false) && !empty($paymentData['payment_amount'])) {
                            $patient->payments()->create([
                                'amount' => $paymentData['payment_amount'],
                                'payment_date' => $paymentData['payment_date'],
                                'payment_method' => $paymentData['payment_method'],
                                'total_meetings' => 3,
                                'completed_meetings' => 0,
                                'status' => 'pending',
                                'notes' => $paymentData['payment_notes'] ?? null,
                            ]);

                            // Add 3 visits to remaining balance
                            $patient->increment('remaining_visits', 3);

                            \Filament\Notifications\Notification::make()
                                ->success()
                                ->title('Payment Added')
                                ->body('Payment recorded and 3 visits added to balance.')
                                ->send();
                        }

                        // Decrement remaining visits if this visit is completed
                        if ($record->status === 'completed' && $patient->remaining_visits > 0) {
                            $patient->decrement('remaining_visits');
                        }
                    }),
            ])
            ->actions([
                Tables\Actions\Action::make('generate_diet_plan')
                    ->label('Diet Plan')
                    ->icon('heroicon-o-document-plus')
                    ->color('success')
                    ->url(fn ($record): string =>
                        PatientResource::getUrl('create-diet-plan', [
                            'record' => $this->getOwnerRecord()->id,
                        ]) . '?meeting=' . $record->id
                    )
                    ->visible(fn ($record) => $record->status === 'completed'),

                Tables\Actions\Action::make('old_modal_form')
                    ->label('OLD')
                    ->hidden()
                    ->form(function ($record) {
                        $patient = $this->getOwnerRecord();
                        $mealCategories = \App\Models\MealCategory::where('is_active', true)
                            ->orderBy('display_order')
                            ->get();

                        $recipeFields = [];
                        foreach ($mealCategories as $category) {
                            $recipeFields[] = Forms\Components\Select::make("recipes_{$category->id}")
                                ->label($category->name)
                                ->multiple()
                                ->options(function () use ($category) {
                                    return \App\Models\Recipe::where('meal_category_id', $category->id)
                                        ->where('is_active', true)
                                        ->get()
                                        ->mapWithKeys(fn (\App\Models\Recipe $recipe) => [
                                            $recipe->id => "{$recipe->name} ({$recipe->calories} kcal)"
                                        ]);
                                })
                                ->searchable()
                                ->preload()
                                ->helperText("Select recipes for {$category->name}")
                                ->columnSpanFull();
                        }

                        return [
                            Forms\Components\Section::make('Visit Information')
                                ->schema([
                                    Forms\Components\TextInput::make('plan_name')
                                        ->label('Diet Plan Name')
                                        ->required()
                                        ->default("Diet Plan - Visit #{$record->meeting_number} - " . now()->format('M d, Y'))
                                        ->columnSpanFull(),

                                    Forms\Components\DatePicker::make('plan_date')
                                        ->label('Plan Date')
                                        ->required()
                                        ->native(false)
                                        ->default($record->meeting_date)
                                        ->maxDate(now()->addYear()),

                                    Forms\Components\TextInput::make('patient_weight')
                                        ->label('Patient Weight')
                                        ->numeric()
                                        ->suffix('kg')
                                        ->default($record->weight ?? $patient->weight)
                                        ->helperText('Weight at time of plan creation'),
                                ])
                                ->columns(2),

                            Forms\Components\Section::make('Select Recipes by Meal Category')
                                ->description('Choose recipes for each meal category. Total calories will be calculated automatically.')
                                ->schema($recipeFields)
                                ->collapsible(),

                            Forms\Components\Section::make('Additional Information')
                                ->schema([
                                    Forms\Components\Textarea::make('notes')
                                        ->rows(4)
                                        ->columnSpanFull()
                                        ->placeholder('Add any special instructions or notes for this diet plan...'),

                                    Forms\Components\Toggle::make('is_active')
                                        ->label('Active')
                                        ->default(true)
                                        ->inline(false),
                                ])
                                ->columns(2),
                        ];
                    })
                    ->action(function (array $data, $record) {
                        $patient = $this->getOwnerRecord();

                        // Create diet plan
                        $dietPlan = $patient->dietPlans()->create([
                            'meeting_id' => $record->id,
                            'plan_name' => $data['plan_name'],
                            'plan_date' => $data['plan_date'],
                            'patient_weight' => $data['patient_weight'] ?? null,
                            'notes' => $data['notes'] ?? null,
                            'is_active' => $data['is_active'] ?? true,
                            'total_calories' => 0,
                        ]);

                        // Attach recipes with their meal categories
                        $mealCategories = \App\Models\MealCategory::where('is_active', true)->get();
                        $sortOrder = 0;

                        foreach ($mealCategories as $category) {
                            $fieldName = "recipes_{$category->id}";
                            if (!empty($data[$fieldName])) {
                                foreach ($data[$fieldName] as $recipeId) {
                                    $dietPlan->recipes()->attach($recipeId, [
                                        'meal_category_id' => $category->id,
                                        'sort_order' => $sortOrder++,
                                    ]);
                                }
                            }
                        }

                        // Calculate and update total calories
                        $totalCalories = $dietPlan->calculateTotalCalories();
                        $dietPlan->update(['total_calories' => $totalCalories]);

                        \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('Diet Plan Created')
                            ->body("Diet plan created successfully with {$totalCalories} total calories.")
                            ->send();
                    })
                    ->modalWidth('7xl')
                    ->modalHeading(fn ($record) => "Create Diet Plan for Visit #{$record->meeting_number}")
                    ->visible(fn ($record) => $record->status === 'completed'),

                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()
                    ->mutateFormDataUsing(function (array $data, $record): array {
                        // Store the status before removing payment fields
                        $data['_new_status'] = $data['status'];
                        $data['_old_status'] = $record->status;

                        // Remove payment fields from visit data when editing
                        unset($data['add_payment'], $data['payment_amount'], $data['payment_date'], $data['payment_method'], $data['payment_notes']);
                        return $data;
                    })
                    ->after(function (array $data, $record) {
                        $patient = $this->getOwnerRecord();
                        $patient->refresh(); // Refresh to get latest data

                        $originalStatus = $data['_old_status'] ?? $record->getOriginal('status');
                        $newStatus = $data['_new_status'] ?? $record->status;

                        // If status changed from non-completed to completed, decrement remaining visits
                        if ($originalStatus !== 'completed' && $newStatus === 'completed' && $patient->remaining_visits > 0) {
                            $patient->decrement('remaining_visits');
                        }

                        // If status changed from completed to non-completed, increment remaining visits
                        if ($originalStatus === 'completed' && $newStatus !== 'completed') {
                            $patient->increment('remaining_visits');
                        }
                    }),
                Tables\Actions\DeleteAction::make()
                    ->after(function ($record) {
                        $patient = $this->getOwnerRecord();

                        // If deleting a completed visit, restore the remaining visit
                        if ($record->status === 'completed') {
                            $patient->increment('remaining_visits');
                        }
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getNavigationLabel(): string
    {
        return 'Visits';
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
