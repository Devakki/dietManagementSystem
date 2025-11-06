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

                        Forms\Components\TextInput::make('cuisine_type')
                            ->maxLength(255)
                            ->placeholder('e.g., Indian, Italian, Chinese, Mexican')
                            ->datalist([
                                'Indian',
                                'Italian',
                                'Chinese',
                                'Mexican',
                                'Thai',
                                'Japanese',
                                'Mediterranean',
                                'American',
                                'French',
                                'Greek',
                            ]),

                        Forms\Components\Textarea::make('description')
                            ->rows(4)
                            ->columnSpanFull()
                            ->placeholder('Describe the recipe, ingredients, and preparation method...'),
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

                Forms\Components\Section::make('Classification')
                    ->schema([
                        Forms\Components\Select::make('diet_type')
                            ->label('Diet Type')
                            ->required()
                            ->options([
                                'Low-Carb' => 'Low-Carb',
                                'Keto' => 'Keto',
                                'Vegan' => 'Vegan',
                                'Vegetarian' => 'Vegetarian',
                                'High-Protein' => 'High-Protein',
                                'Paleo' => 'Paleo',
                                'Mediterranean' => 'Mediterranean',
                                'Gluten-Free' => 'Gluten-Free',
                            ])
                            ->default('Vegetarian')
                            ->native(false)
                            ->searchable(),

                        Forms\Components\Select::make('difficulty_level')
                            ->label('Difficulty Level')
                            ->required()
                            ->options([
                                'Easy' => 'Easy',
                                'Medium' => 'Medium',
                                'Hard' => 'Hard',
                            ])
                            ->default('Easy')
                            ->native(false),

                        Forms\Components\Select::make('meal_goal')
                            ->label('Meal Goal')
                            ->required()
                            ->options([
                                'Weight Loss' => 'Weight Loss',
                                'Muscle Gain' => 'Muscle Gain',
                                'Balanced Diet' => 'Balanced Diet',
                                'Maintenance' => 'Maintenance',
                                'Energy Boost' => 'Energy Boost',
                            ])
                            ->default('Balanced Diet')
                            ->native(false)
                            ->searchable(),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Active')
                            ->default(true)
                            ->inline(false),
                    ])
                    ->columns(2),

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

                Tables\Columns\TextColumn::make('cuisine_type')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('calories')
                    ->suffix(' kcal')
                    ->sortable()
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('diet_type')
                    ->badge()
                    ->colors([
                        'success' => 'Vegan',
                        'info' => 'Vegetarian',
                        'warning' => 'Keto',
                        'danger' => 'High-Protein',
                    ])
                    ->sortable(),

                Tables\Columns\TextColumn::make('difficulty_level')
                    ->badge()
                    ->colors([
                        'success' => 'Easy',
                        'warning' => 'Medium',
                        'danger' => 'Hard',
                    ])
                    ->sortable(),

                Tables\Columns\TextColumn::make('meal_goal')
                    ->label('Goal')
                    ->badge()
                    ->sortable()
                    ->toggleable(),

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

                Tables\Filters\SelectFilter::make('diet_type')
                    ->options([
                        'Low-Carb' => 'Low-Carb',
                        'Keto' => 'Keto',
                        'Vegan' => 'Vegan',
                        'Vegetarian' => 'Vegetarian',
                        'High-Protein' => 'High-Protein',
                        'Paleo' => 'Paleo',
                        'Mediterranean' => 'Mediterranean',
                        'Gluten-Free' => 'Gluten-Free',
                    ])
                    ->multiple(),

                Tables\Filters\SelectFilter::make('difficulty_level')
                    ->options([
                        'Easy' => 'Easy',
                        'Medium' => 'Medium',
                        'Hard' => 'Hard',
                    ]),

                Tables\Filters\SelectFilter::make('meal_goal')
                    ->options([
                        'Weight Loss' => 'Weight Loss',
                        'Muscle Gain' => 'Muscle Gain',
                        'Balanced Diet' => 'Balanced Diet',
                        'Maintenance' => 'Maintenance',
                        'Energy Boost' => 'Energy Boost',
                    ]),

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
