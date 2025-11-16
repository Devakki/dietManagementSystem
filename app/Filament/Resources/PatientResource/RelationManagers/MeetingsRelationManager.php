<?php

namespace App\Filament\Resources\PatientResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MeetingsRelationManager extends RelationManager
{
    protected static string $relationship = 'meetings';

    protected static ?string $title = 'Visits / Meetings';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('payment_id')
                    ->relationship(
                        'payment',
                        'id',
                        fn (Builder $query) => $query
                            ->where('patient_id', $this->getOwnerRecord()->id)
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
                    ->default(1),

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
                    ->native(false),

                Forms\Components\TextInput::make('weight')
                    ->numeric()
                    ->step(0.1)
                    ->suffix('kg'),

                Forms\Components\TextInput::make('height')
                    ->numeric()
                    ->step(0.1)
                    ->suffix('cm'),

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
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('meeting_date')
            ->columns([
                Tables\Columns\TextColumn::make('meeting_number')
                    ->label('#')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('meeting_date')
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
            ->defaultSort('meeting_date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'scheduled' => 'Scheduled',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                        'missed' => 'Missed',
                    ]),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Add Visit'),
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
}
