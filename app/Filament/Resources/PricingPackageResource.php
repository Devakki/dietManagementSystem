<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PricingPackageResource\Pages;
use App\Models\PricingPackage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PricingPackageResource extends Resource
{
    protected static ?string $model = PricingPackage::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';

    protected static ?string $navigationLabel = 'Pricing Packages';

    protected static ?string $modelLabel = 'Pricing Package';

    protected static ?int $navigationSort = 10;

    protected static ?string $navigationGroup = 'Website Content';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Package Details')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Package Name')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('e.g., Single Consultation'),
                        Forms\Components\Textarea::make('description')
                            ->rows(3)
                            ->placeholder('Brief description of the package')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Pricing')
                    ->schema([
                        Forms\Components\TextInput::make('price')
                            ->label('Final Price (₹)')
                            ->required()
                            ->numeric()
                            ->prefix('₹')
                            ->placeholder('2500')
                            ->helperText('The actual price customers pay'),
                        Forms\Components\TextInput::make('original_price')
                            ->label('Original Price (₹)')
                            ->numeric()
                            ->prefix('₹')
                            ->placeholder('3000')
                            ->helperText('Leave empty if no discount. Shows as strikethrough.'),
                        Forms\Components\TextInput::make('duration')
                            ->label('Duration')
                            ->placeholder('e.g., 1 month, 3 months, One-time')
                            ->maxLength(255),
                    ])
                    ->columns(3),

                Forms\Components\Section::make('Features')
                    ->schema([
                        Forms\Components\Repeater::make('features')
                            ->label('Package Features')
                            ->simple(
                                Forms\Components\TextInput::make('feature')
                                    ->label('Feature')
                                    ->required()
                                    ->placeholder('e.g., Personalized diet plan')
                            )
                            ->defaultItems(3)
                            ->addActionLabel('Add Feature')
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Display Settings')
                    ->schema([
                        Forms\Components\Toggle::make('is_popular')
                            ->label('Mark as "Most Popular"')
                            ->helperText('This package will be highlighted on the pricing page')
                            ->default(false),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Active')
                            ->helperText('Show this package on the website')
                            ->default(true),
                        Forms\Components\TextInput::make('sort_order')
                            ->label('Sort Order')
                            ->numeric()
                            ->default(0)
                            ->helperText('Lower numbers appear first'),
                    ])
                    ->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('price')
                    ->money('INR')
                    ->sortable()
                    ->description(fn ($record) => $record->has_discount ? '₹' . number_format($record->discount, 0) . ' OFF' : null),
                Tables\Columns\TextColumn::make('duration')
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_popular')
                    ->label('Popular')
                    ->boolean(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable(),
            ])
            ->defaultSort('sort_order')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active'),
                Tables\Filters\TernaryFilter::make('is_popular')
                    ->label('Popular'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPricingPackages::route('/'),
            'create' => Pages\CreatePricingPackage::route('/create'),
            'edit' => Pages\EditPricingPackage::route('/{record}/edit'),
        ];
    }
}
