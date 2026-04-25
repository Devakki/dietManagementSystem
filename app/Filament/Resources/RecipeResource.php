<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RecipeResource\Pages;
use App\Filament\Resources\RecipeResource\RelationManagers;
use App\Models\Recipe;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class RecipeResource extends Resource
{
    protected static ?string $model = Recipe::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Recipe Master';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Basic Information')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->placeholder('e.g., Grilled Chicken Salad'),

                        Forms\Components\Select::make('meal_category_id')
                            ->label('Meal Category')
                            ->relationship('mealCategory', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                Forms\Components\TextInput::make('name')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('display_order')
                                    ->numeric()
                                    ->default(0),
                                Forms\Components\Textarea::make('description')
                                    ->rows(2),
                            ]),

                        Forms\Components\Textarea::make('description')
                            ->label('Description (English)')
                            ->rows(4)
                            ->columnSpanFull()
                            ->placeholder('Describe the recipe, ingredients, and preparation method...'),

                        Forms\Components\Textarea::make('description_gujarati')
                            ->label('Description (Gujarati)')
                            ->rows(4)
                            ->columnSpanFull()
                            ->placeholder('રેસીપી, ઘટકો અને તૈયારીની પદ્ધતિ વર્ણવો...')
                            ->helperText('Recipe description in Gujarati language'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Nutritional Information')
                    ->schema([
                        Forms\Components\TextInput::make('calories')
                            ->numeric()
                            ->suffix('kcal')
                            ->placeholder('e.g., 250')
                            ->minValue(0),

                        Forms\Components\TextInput::make('serving_size')
                            ->maxLength(255)
                            ->placeholder('e.g., 1 cup, 200g, 2 pieces')
                            ->helperText('Specify the portion size'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Settings')
                    ->schema([
                        Forms\Components\Toggle::make('is_active')
                            ->label('Active')
                            ->default(true)
                            ->inline(false),
                    ]),

                Forms\Components\Section::make('Tags')
                    ->schema([
                        Forms\Components\TagsInput::make('tags')
                            ->placeholder('Add tags like Quick, Kids-friendly, High-fiber...')
                            ->suggestions([
                                'Quick',
                                'Kids-friendly',
                                'High-fiber',
                                'Diabetic-friendly',
                                'Low-sodium',
                                'Heart-healthy',
                                'Gluten-free',
                                'Dairy-free',
                                'Nut-free',
                                'Budget-friendly',
                                'Meal-prep',
                                'One-pot',
                                'No-cook',
                                'Spicy',
                                'Comfort-food',
                            ])
                            ->helperText('Press Enter after each tag'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('mealCategory.name')
                    ->label('Meal Category')
                    ->badge()
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('description')
                    ->label('Description (English)')
                    ->limit(50)
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('description_gujarati')
                    ->label('Description (ગુજરાતી)')
                    ->limit(50)
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('calories')
                    ->suffix(' kcal')
                    ->sortable()
                    ->alignCenter(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('meal_category_id')
                    ->label('Meal Category')
                    ->relationship('mealCategory', 'name')
                    ->searchable()
                    ->preload(),



                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status')
                    ->placeholder('All recipes')
                    ->trueLabel('Active only')
                    ->falseLabel('Inactive only'),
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
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListRecipes::route('/'),
            'create' => Pages\CreateRecipe::route('/create'),
            'edit' => Pages\EditRecipe::route('/{record}/edit'),
        ];
    }
}
