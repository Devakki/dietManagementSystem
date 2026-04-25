<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DietTemplateResource\Pages;
use App\Models\DietTemplate;
use App\Models\MealCategory;
use App\Models\Recipe;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DietTemplateResource extends Resource
{
    protected static ?string $model = DietTemplate::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-duplicate';

    protected static ?string $navigationLabel = 'Diet Templates';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Template Information')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Template Name')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('e.g., Weight Loss 1500 cal, Diabetes Friendly')
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('description')
                            ->label('Description')
                            ->rows(2)
                            ->placeholder('Brief description of when to use this template...')
                            ->columnSpanFull(),

                        Forms\Components\Select::make('language')
                            ->label('Default Language')
                            ->options([
                                'english' => 'English',
                                'gujarati' => 'Gujarati',
                            ])
                            ->default('english')
                            ->required()
                            ->live()
                            ->helperText('Default language for recipe descriptions'),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Active')
                            ->default(true)
                            ->inline(false),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Meal Plan Template')
                    ->description('Define the meals for this template. These will be auto-populated when creating a diet plan.')
                    ->schema([
                        Forms\Components\Repeater::make('meals')
                            ->schema([
                                Forms\Components\Select::make('meal_category_id')
                                    ->label('Meal Category')
                                    ->options(MealCategory::where('is_active', true)->orderBy('display_order')->pluck('name', 'id'))
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(function ($state, callable $set) {
                                        $set('recipe_id', null);
                                        $set('recipe_description', null);
                                        $set('recipe_calories', null);
                                    })
                                    ->searchable()
                                    ->columnSpan(2),

                                Forms\Components\Select::make('recipe_id')
                                    ->label('Recipe')
                                    ->options(function (callable $get) {
                                        $categoryId = $get('meal_category_id');
                                        if (!$categoryId) {
                                            return [];
                                        }
                                        return Recipe::where('meal_category_id', $categoryId)
                                            ->where('is_active', true)
                                            ->pluck('name', 'id');
                                    })
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                        if ($state) {
                                            $recipe = Recipe::find($state);
                                            if ($recipe) {
                                                $language = $get('../../language') ?? 'english';

                                                if ($language === 'gujarati') {
                                                    $description = $recipe->description_gujarati ?? $recipe->description ?? '';
                                                } else {
                                                    $description = $recipe->description ?? '';
                                                }

                                                $set('recipe_description', $description);
                                                $set('recipe_calories', $recipe->calories);
                                            }
                                        } else {
                                            $set('recipe_description', null);
                                            $set('recipe_calories', null);
                                        }
                                    })
                                    ->searchable()
                                    ->columnSpan(3),

                                Forms\Components\TextInput::make('recipe_calories')
                                    ->label('Calories')
                                    ->numeric()
                                    ->suffix('kcal')
                                    ->required()
                                    ->minValue(0)
                                    ->live()
                                    ->helperText('Auto-filled from recipe, but you can override')
                                    ->columnSpan(1),

                                Forms\Components\Textarea::make('recipe_description')
                                    ->label('Recipe Description')
                                    ->rows(2)
                                    ->placeholder('Edit the recipe description as needed...')
                                    ->helperText('You can modify this description for this template')
                                    ->columnSpanFull(),

                                Forms\Components\Repeater::make('alternates')
                                    ->label('Alternate Recipes')
                                    ->schema([
                                        Forms\Components\Select::make('alternate_recipe_id')
                                            ->label('Alternate Recipe')
                                            ->options(function (callable $get) {
                                                $categoryId = $get('../../meal_category_id');
                                                $mainRecipeId = $get('../../recipe_id');
                                                if (!$categoryId) {
                                                    return [];
                                                }
                                                return Recipe::where('meal_category_id', $categoryId)
                                                    ->where('is_active', true)
                                                    ->where('id', '!=', $mainRecipeId)
                                                    ->pluck('name', 'id');
                                            })
                                            ->required()
                                            ->live()
                                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                                if ($state) {
                                                    $recipe = Recipe::find($state);
                                                    if ($recipe) {
                                                        $language = $get('../../../../language') ?? 'english';

                                                        if ($language === 'gujarati') {
                                                            $description = $recipe->description_gujarati ?? $recipe->description ?? '';
                                                        } else {
                                                            $description = $recipe->description ?? '';
                                                        }

                                                        $set('alternate_calories', $recipe->calories);
                                                        $set('alternate_description', $description);
                                                    }
                                                } else {
                                                    $set('alternate_calories', null);
                                                    $set('alternate_description', null);
                                                }
                                            })
                                            ->searchable()
                                            ->columnSpan(4),

                                        Forms\Components\TextInput::make('alternate_calories')
                                            ->label('Calories')
                                            ->numeric()
                                            ->suffix('kcal')
                                            ->required()
                                            ->minValue(0)
                                            ->live()
                                            ->helperText('Auto-filled from recipe, but you can override')
                                            ->columnSpan(2),

                                        Forms\Components\Textarea::make('alternate_description')
                                            ->label('Alternate Recipe Description')
                                            ->rows(2)
                                            ->placeholder('Edit the alternate recipe description as needed...')
                                            ->helperText('You can modify this description for this template')
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(6)
                                    ->collapsible()
                                    ->collapsed()
                                    ->itemLabel(fn (array $state): ?string =>
                                        $state['alternate_recipe_id'] ?
                                        'Alternate: ' . Recipe::find($state['alternate_recipe_id'])?->name :
                                        'New Alternate'
                                    )
                                    ->addActionLabel('Add Alternate Recipe')
                                    ->defaultItems(0)
                                    ->columnSpanFull(),

                                Forms\Components\Textarea::make('notes')
                                    ->label('Meal Notes')
                                    ->rows(2)
                                    ->placeholder('Special instructions for this meal...')
                                    ->columnSpanFull(),
                            ])
                            ->columns(6)
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string =>
                                $state['meal_category_id'] && $state['recipe_id'] ?
                                MealCategory::find($state['meal_category_id'])?->name . ' - ' . Recipe::find($state['recipe_id'])?->name :
                                'New Meal'
                            )
                            ->addActionLabel('Add Meal')
                            ->reorderable()
                            ->defaultItems(0)
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Summary')
                    ->schema([
                        Forms\Components\Placeholder::make('total_calories_display')
                            ->label('Total Calories')
                            ->content(function (callable $get): string {
                                $meals = $get('meals') ?? [];
                                $total = 0;
                                foreach ($meals as $meal) {
                                    if (isset($meal['recipe_calories'])) {
                                        $total += (int) $meal['recipe_calories'];
                                    }
                                }
                                return $total . ' kcal';
                            }),

                        Forms\Components\Textarea::make('notes')
                            ->label('General Notes')
                            ->rows(3)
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
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('description')
                    ->limit(50)
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('language')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'gujarati' ? 'warning' : 'info'),

                Tables\Columns\TextColumn::make('total_calories')
                    ->suffix(' kcal')
                    ->sortable()
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('recipes_count')
                    ->label('Meals')
                    ->counts('recipes')
                    ->badge(),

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
                Tables\Filters\SelectFilter::make('language')
                    ->options([
                        'english' => 'English',
                        'gujarati' => 'Gujarati',
                    ]),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('duplicate')
                    ->label('Duplicate')
                    ->icon('heroicon-o-document-duplicate')
                    ->color('info')
                    ->action(function (DietTemplate $record) {
                        // Create new template manually to avoid copying computed attributes like recipes_count
                        $newTemplate = DietTemplate::create([
                            'name' => $record->name . ' (Copy)',
                            'description' => $record->description,
                            'language' => $record->language,
                            'total_calories' => $record->total_calories,
                            'notes' => $record->notes,
                            'is_active' => $record->is_active,
                        ]);

                        foreach ($record->recipes as $recipe) {
                            $newTemplate->recipes()->attach($recipe->id, [
                                'meal_category_id' => $recipe->pivot->meal_category_id,
                                'sort_order' => $recipe->pivot->sort_order,
                                'is_alternate' => $recipe->pivot->is_alternate,
                                'notes' => $recipe->pivot->notes,
                                'custom_description' => $recipe->pivot->custom_description,
                                'custom_calories' => $recipe->pivot->custom_calories,
                            ]);
                        }

                        \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('Template Duplicated')
                            ->body("Created '{$newTemplate->name}'.")
                            ->send();
                    })
                    ->requiresConfirmation(),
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDietTemplates::route('/'),
            'create' => Pages\CreateDietTemplate::route('/create'),
            'edit' => Pages\EditDietTemplate::route('/{record}/edit'),
        ];
    }
}
