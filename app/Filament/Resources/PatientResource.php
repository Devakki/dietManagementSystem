<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PatientResource\Pages;
use App\Filament\Resources\PatientResource\RelationManagers;
use App\Models\Patient;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PatientResource extends Resource
{
    protected static ?string $model = Patient::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Patient Directory';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationGroup = null;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Patient Information')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\Select::make('gender')
                            ->required()
                            ->options([
                                'male' => 'Male',
                                'female' => 'Female',
                                'other' => 'Other',
                            ])
                            ->native(false),

                        Forms\Components\TextInput::make('mobile_number')
                            ->tel()
                            ->required()
                            ->maxLength(255)
                            ->placeholder('+91 12345 67890'),

                        Forms\Components\TextInput::make('password')
                            ->password()
                            ->required(fn ($livewire) => $livewire instanceof \App\Filament\Resources\PatientResource\Pages\CreatePatient)
                            ->dehydrateStateUsing(fn ($state) => filled($state) ? \Illuminate\Support\Facades\Hash::make($state) : null)
                            ->dehydrated(fn ($state) => filled($state))
                            ->maxLength(255)
                            ->helperText('Leave blank to keep current password when editing'),

                        Forms\Components\TextInput::make('age')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(150)
                            ->suffix('years'),

                        Forms\Components\TextInput::make('weight')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(500)
                            ->step(0.1)
                            ->suffix('kg'),

                        Forms\Components\TextInput::make('height')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(300)
                            ->step(0.1)
                            ->suffix('cm'),

                        Forms\Components\TextInput::make('remaining_visits')
                            ->label('Remaining Visits')
                            ->numeric()
                            ->minValue(0)
                            ->default(0)
                            ->helperText('Number of visits remaining for this patient')
                            ->suffix('visits'),

                        Forms\Components\Textarea::make('remark')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Goals')
                    ->schema([
                        Forms\Components\Select::make('goal_type')
                            ->label('Goal Type')
                            ->options([
                                'weight_loss' => 'Weight Loss',
                                'health_related' => 'Health Related',
                            ])
                            ->native(false)
                            ->live()
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('target_weight')
                            ->label('Target Weight')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(500)
                            ->step(0.1)
                            ->suffix('kg')
                            ->visible(fn (Forms\Get $get) => $get('goal_type') === 'weight_loss'),

                        Forms\Components\Textarea::make('health_goal')
                            ->label('Health Goal Description')
                            ->rows(3)
                            ->columnSpanFull()
                            ->visible(fn (Forms\Get $get) => $get('goal_type') === 'health_related'),

                        Forms\Components\DatePicker::make('goal_start_date')
                            ->label('Start Date')
                            ->native(false)
                            ->visible(fn (Forms\Get $get) => $get('goal_type') !== null),

                        Forms\Components\DatePicker::make('goal_target_date')
                            ->label('Target Date')
                            ->native(false)
                            ->after('goal_start_date')
                            ->visible(fn (Forms\Get $get) => $get('goal_type') !== null),
                    ])
                    ->columns(2)
                    ->collapsed(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('gender')
                    ->badge()
                    ->colors([
                        'primary' => 'male',
                        'danger' => 'female',
                        'warning' => 'other',
                    ])
                    ->sortable(),

                Tables\Columns\TextColumn::make('mobile_number')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('age')
                    ->suffix(' yrs')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('weight')
                    ->suffix(' kg')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('height')
                    ->suffix(' cm')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('remaining_visits')
                    ->label('Remaining Visits')
                    ->badge()
                    ->color(fn ($state): string => match(true) {
                        $state === 0 => 'danger',
                        $state <= 2 => 'warning',
                        default => 'success',
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('goal_type')
                    ->label('Goal')
                    ->badge()
                    ->colors([
                        'success' => 'weight_loss',
                        'info' => 'health_related',
                    ])
                    ->formatStateUsing(fn (string $state = null): string => match ($state) {
                        'weight_loss' => 'Weight Loss',
                        'health_related' => 'Health Related',
                        default => 'N/A',
                    })
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('target_weight')
                    ->label('Target Weight')
                    ->suffix(' kg')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('goal_target_date')
                    ->label('Goal Date')
                    ->date()
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('gender')
                    ->options([
                        'male' => 'Male',
                        'female' => 'Female',
                        'other' => 'Other',
                    ]),
                Tables\Filters\SelectFilter::make('goal_type')
                    ->label('Goal Type')
                    ->options([
                        'weight_loss' => 'Weight Loss',
                        'health_related' => 'Health Related',
                    ]),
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

    public static function getRelations(): array
    {
        return [
            // Relation managers removed - use dedicated pages instead
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPatients::route('/'),
            'create' => Pages\CreatePatient::route('/create'),
            'view' => Pages\ViewPatientDashboard::route('/{record}'),
            'edit' => Pages\EditPatient::route('/{record}/edit'),
            'payments' => Pages\ManagePayments::route('/{record}/payments'),
            'visits' => Pages\ManageVisits::route('/{record}/visits'),
            'diet-plans' => Pages\ManageDietPlans::route('/{record}/diet-plans'),
            'create-diet-plan' => Pages\CreateDietPlan::route('/{record}/diet-plans/create'),
            'edit-diet-plan' => Pages\EditDietPlan::route('/{record}/diet-plans/{dietPlanId}/edit'),
        ];
    }
}
