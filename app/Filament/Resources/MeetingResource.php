<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MeetingResource\Pages;
use App\Filament\Resources\MeetingResource\RelationManagers;
use App\Models\Meeting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MeetingResource extends Resource
{
    protected static ?string $model = Meeting::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Meetings';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationGroup = 'Patient Management';

    protected static bool $shouldRegisterNavigation = false;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Meeting Information')
                    ->schema([
                        Forms\Components\Select::make('patient_id')
                            ->relationship('patient', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(fn (Forms\Set $set) => $set('payment_id', null)),

                        Forms\Components\Select::make('payment_id')
                            ->relationship(
                                'payment',
                                'id',
                                fn (Builder $query, Forms\Get $get) => $query
                                    ->where('patient_id', $get('patient_id'))
                                    ->where('status', 'pending')
                            )
                            ->getOptionLabelFromRecordUsing(fn ($record) => "Payment #{$record->id} - {$record->payment_date->format('M d, Y')} (₹{$record->amount})")
                            ->searchable()
                            ->preload()
                            ->helperText('Select the payment package this meeting belongs to'),

                        Forms\Components\TextInput::make('meeting_number')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->default(1)
                            ->helperText('Meeting sequence number'),

                        Forms\Components\DateTimePicker::make('meeting_date')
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
                            ->default('scheduled')
                            ->native(false)
                            ->live(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Measurements')
                    ->schema([
                        Forms\Components\TextInput::make('weight')
                            ->numeric()
                            ->step(0.1)
                            ->suffix('kg')
                            ->minValue(0)
                            ->maxValue(500),

                        Forms\Components\TextInput::make('height')
                            ->numeric()
                            ->step(0.1)
                            ->suffix('cm')
                            ->minValue(0)
                            ->maxValue(300),
                    ])
                    ->columns(2)
                    ->visible(fn (Forms\Get $get) => in_array($get('status'), ['completed', 'scheduled'])),

                Forms\Components\Section::make('Meeting Notes')
                    ->schema([
                        Forms\Components\Textarea::make('difficulties')
                            ->label('Difficulties Discussed')
                            ->rows(3)
                            ->helperText('Any difficulties or challenges discussed during the meeting'),

                        Forms\Components\Textarea::make('changes_needed')
                            ->label('Changes Needed')
                            ->rows(3)
                            ->helperText('Diet or lifestyle changes discussed'),

                        Forms\Components\Textarea::make('weakness_notes')
                            ->label('Weakness / Health Concerns')
                            ->rows(3)
                            ->helperText('Any weakness or health concerns noted'),

                        Forms\Components\Textarea::make('general_notes')
                            ->label('General Notes')
                            ->rows(3)
                            ->helperText('Other important notes from the meeting'),
                    ])
                    ->visible(fn (Forms\Get $get) => in_array($get('status'), ['completed', 'scheduled'])),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('patient.name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('meeting_number')
                    ->label('Meeting #')
                    ->sortable()
                    ->alignCenter()
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('meeting_date')
                    ->dateTime('M d, Y h:i A')
                    ->sortable(),

                Tables\Columns\TextColumn::make('weight')
                    ->suffix(' kg')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('height')
                    ->suffix(' cm')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'warning' => 'scheduled',
                        'success' => 'completed',
                        'danger' => 'cancelled',
                        'gray' => 'missed',
                    ])
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('meeting_date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('patient')
                    ->relationship('patient', 'name')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'scheduled' => 'Scheduled',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                        'missed' => 'Missed',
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMeetings::route('/'),
            'create' => Pages\CreateMeeting::route('/create'),
            'edit' => Pages\EditMeeting::route('/{record}/edit'),
        ];
    }
}
