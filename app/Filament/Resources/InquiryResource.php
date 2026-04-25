<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InquiryResource\Pages;
use App\Filament\Resources\InquiryResource\RelationManagers;
use App\Models\Inquiry;
use App\Models\PricingPackage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class InquiryResource extends Resource
{
    protected static ?string $model = Inquiry::class;

    protected static ?string $navigationIcon = 'heroicon-o-inbox';

    protected static ?string $navigationGroup = 'Customer Management';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Contact Information')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('phone')
                            ->tel()
                            ->required()
                            ->maxLength(255),
                    ])->columns(3),

                Forms\Components\Section::make('Package & Health Details')
                    ->schema([
                        Forms\Components\Select::make('pricing_package_id')
                            ->label('Selected Package')
                            ->relationship('pricingPackage', 'name')
                            ->searchable()
                            ->preload(),
                        Forms\Components\TextInput::make('service')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('source')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('current_weight')
                            ->label('Current Weight (kg)')
                            ->numeric()
                            ->step(0.1),
                        Forms\Components\TextInput::make('target_weight')
                            ->label('Target Weight (kg)')
                            ->numeric()
                            ->step(0.1),
                        Forms\Components\TextInput::make('age')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(120),
                        Forms\Components\Select::make('gender')
                            ->options([
                                'male' => 'Male',
                                'female' => 'Female',
                                'other' => 'Other',
                            ]),
                        Forms\Components\TagsInput::make('health_conditions')
                            ->separator(',')
                            ->columnSpanFull(),
                    ])->columns(3),

                Forms\Components\Section::make('Message & Status')
                    ->schema([
                        Forms\Components\Textarea::make('message')
                            ->columnSpanFull(),
                        Forms\Components\Select::make('status')
                            ->options([
                                'new' => 'New',
                                'contacted' => 'Contacted',
                                'converted' => 'Converted',
                                'closed' => 'Closed',
                            ])
                            ->default('new')
                            ->required(),
                        Forms\Components\Textarea::make('notes')
                            ->label('Admin Notes')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('phone')
                    ->searchable()
                    ->copyable(),
                Tables\Columns\TextColumn::make('service')
                    ->searchable()
                    ->badge()
                    ->color('primary'),
                Tables\Columns\TextColumn::make('pricingPackage.name')
                    ->label('Package')
                    ->badge()
                    ->color('success'),
                Tables\Columns\TextColumn::make('current_weight')
                    ->label('Current')
                    ->suffix(' kg')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('target_weight')
                    ->label('Target')
                    ->suffix(' kg')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('source')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'start-journey' => 'success',
                        'inquiry' => 'warning',
                        'contact' => 'gray',
                        default => 'gray',
                    })
                    ->toggleable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'new' => 'warning',
                        'contacted' => 'info',
                        'converted' => 'success',
                        'closed' => 'gray',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->since(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'new' => 'New',
                        'contacted' => 'Contacted',
                        'converted' => 'Converted',
                        'closed' => 'Closed',
                    ]),
                Tables\Filters\SelectFilter::make('source')
                    ->options([
                        'start-journey' => 'Start Journey',
                        'inquiry' => 'Inquiry Form',
                        'contact' => 'Contact Form',
                    ]),
                Tables\Filters\SelectFilter::make('pricing_package_id')
                    ->label('Package')
                    ->relationship('pricingPackage', 'name'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListInquiries::route('/'),
            'create' => Pages\CreateInquiry::route('/create'),
            'edit' => Pages\EditInquiry::route('/{record}/edit'),
        ];
    }
}
