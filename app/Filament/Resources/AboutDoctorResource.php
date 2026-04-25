<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AboutDoctorResource\Pages;
use App\Models\AboutDoctor;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AboutDoctorResource extends Resource
{
    protected static ?string $model = AboutDoctor::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';

    protected static ?string $navigationLabel = 'About Doctor';

    protected static ?string $modelLabel = 'About Doctor';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Basic Information')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Doctor Name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('subtitle')
                            ->label('Professional Title')
                            ->maxLength(255),
                        Forms\Components\FileUpload::make('image')
                            ->label('Profile Image')
                            ->image()
                            ->directory('about-doctor')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Description')
                    ->schema([
                        Forms\Components\RichEditor::make('description')
                            ->required()
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('mission')
                            ->rows(3)
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('vision')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Qualifications')
                    ->schema([
                        Forms\Components\Repeater::make('qualifications')
                            ->schema([
                                Forms\Components\TextInput::make('degree')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('institution')
                                    ->maxLength(255),
                                Forms\Components\Textarea::make('description')
                                    ->rows(2),
                            ])
                            ->columns(2)
                            ->defaultItems(0)
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Expertise Areas')
                    ->schema([
                        Forms\Components\Repeater::make('expertise')
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('icon')
                                    ->label('Icon (emoji)')
                                    ->maxLength(10),
                                Forms\Components\Textarea::make('description')
                                    ->rows(2),
                            ])
                            ->columns(2)
                            ->defaultItems(0)
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Statistics')
                    ->schema([
                        Forms\Components\TextInput::make('years_experience')
                            ->label('Years of Experience')
                            ->numeric()
                            ->default(5),
                        Forms\Components\TextInput::make('clients_served')
                            ->label('Clients Served')
                            ->numeric()
                            ->default(0),
                        Forms\Components\TextInput::make('rating')
                            ->label('Rating (0-5)')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(5)
                            ->step(0.1)
                            ->default(5.0),
                        Forms\Components\TextInput::make('total_reviews')
                            ->label('Total Reviews')
                            ->required()
                            ->numeric()
                            ->default(91),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Active')
                            ->required()
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('image'),
                Tables\Columns\TextColumn::make('years_experience')
                    ->label('Experience')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('rating')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                // Disable bulk delete to prevent accidental deletion
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\EditAboutDoctor::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        // Prevent creating multiple records
        return false;
    }
}
