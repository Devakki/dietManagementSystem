<?php

namespace App\Filament\Resources\PatientResource\Pages;

use App\Filament\Resources\PatientResource;
use App\Models\DietPlan;
use App\Models\MealCategory;
use App\Models\Recipe;
use App\Models\Patient;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Actions;
use Illuminate\Support\HtmlString;

class EditDietPlan extends Page
{
    use InteractsWithRecord;

    protected static string $resource = PatientResource::class;

    protected static string $view = 'filament.resources.patient-resource.pages.edit-diet-plan';

    protected static ?string $title = 'Edit Diet Plan';

    public ?array $data = [];
    public DietPlan $dietPlan;

    public function mount(int | string $record, int | string $dietPlanId): void
    {
        $this->record = $this->resolveRecord($record);
        $patient = $this->getRecord();

        // Load the diet plan
        $this->dietPlan = DietPlan::with(['recipes'])->findOrFail($dietPlanId);

        // Check if diet plan belongs to this patient
        if ($this->dietPlan->patient_id !== $patient->id) {
            abort(403, 'Unauthorized');
        }

        // Load existing data - group by sort_order to separate main recipes from alternates
        $meals = [];
        $recipesBySortOrder = $this->dietPlan->recipes->groupBy('pivot.sort_order');

        foreach ($recipesBySortOrder as $sortOrder => $recipes) {
            // Find main recipe (is_alternate = false)
            $mainRecipe = $recipes->where('pivot.is_alternate', false)->first();

            if ($mainRecipe) {
                $mealData = [
                    'meal_category_id' => $mainRecipe->pivot->meal_category_id,
                    'recipe_id' => $mainRecipe->id,
                    'recipe_description' => $mainRecipe->pivot->custom_description ?? $mainRecipe->description,
                    'recipe_calories' => $mainRecipe->pivot->custom_calories ?? $mainRecipe->calories,
                    'notes' => $mainRecipe->pivot->notes,
                    'alternates' => [],
                ];

                // Find alternate recipes (is_alternate = true)
                $alternates = $recipes->where('pivot.is_alternate', true);
                foreach ($alternates as $altRecipe) {
                    $mealData['alternates'][] = [
                        'alternate_recipe_id' => $altRecipe->id,
                        'alternate_calories' => $altRecipe->pivot->custom_calories ?? $altRecipe->calories,
                        'alternate_description' => $altRecipe->pivot->custom_description ?? $altRecipe->description,
                    ];
                }

                $meals[] = $mealData;
            }
        }

        $this->form->fill([
            'plan_name' => $this->dietPlan->plan_name,
            'plan_date' => $this->dietPlan->plan_date,
            'language' => $this->dietPlan->language ?? 'english',
            'patient_weight' => $this->dietPlan->patient_weight,
            'meeting_id' => $this->dietPlan->meeting_id,
            'notes' => $this->dietPlan->notes,
            'is_active' => $this->dietPlan->is_active,
            'meals' => $meals,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Basic Information')
                    ->schema([
                        Forms\Components\Hidden::make('meeting_id'),

                        Forms\Components\TextInput::make('plan_name')
                            ->label('Diet Plan Name')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\DatePicker::make('plan_date')
                            ->label('Plan Date')
                            ->required()
                            ->native(false)
                            ->maxDate(now()->addYear()),

                        Forms\Components\Select::make('language')
                            ->label('Language')
                            ->options([
                                'english' => 'English',
                                'gujarati' => 'Gujarati',
                                
                            ])
                            ->default('english')
                            ->required()
                            ->live()
                            ->helperText('Select which language descriptions to use in the diet plan. Change this to update all recipe descriptions.'),

                        Forms\Components\TextInput::make('patient_weight')
                            ->label('Patient Weight')
                            ->numeric()
                            ->suffix('kg')
                            ->helperText('Weight at time of plan creation'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Meal Plan')
                    ->description('Edit meals in the diet plan. Select meal category and recipe for each meal.')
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
                                                // Only update if it's a new selection (not loading existing data)
                                                $currentDescription = $get('recipe_description');
                                                if (empty($currentDescription)) {
                                                    $language = $get('../../language') ?? 'english';
                                                    $description = '';

                                                    if ($language === 'english') {
                                                        $description = $recipe->description ?? '';
                                                    } elseif ($language === 'gujarati') {
                                                        $description = $recipe->description_gujarati ?? $recipe->description ?? '';
                                                        if ($gujaratiDesc) {
                                                            if ($englishDesc) {
                                                                $description .= "\n\n";
                                                            }
                                                            $description .= "ગુજરાતી:\n" . $gujaratiDesc;
                                                        }
                                                    }

                                                    $set('recipe_description', $description);
                                                }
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
                                    ->helperText('You can modify this description for this specific diet plan')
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
                                                        // Only update if it's a new selection (not loading existing data)
                                                        $currentDescription = $get('alternate_description');
                                                        if (empty($currentDescription)) {
                                                            $language = $get('../../../../language') ?? 'english';
                                                            $description = '';

                                                            if ($language === 'english') {
                                                                $description = $recipe->description ?? '';
                                                            } elseif ($language === 'gujarati') {
                                                                $description = $recipe->description_gujarati ?? $recipe->description ?? '';
                                                                if ($gujaratiDesc) {
                                                                    if ($englishDesc) {
                                                                        $description .= "\n\n";
                                                                    }
                                                                    $description .= "ગુજરાતી:\n" . $gujaratiDesc;
                                                                }
                                                            }

                                                            $set('alternate_description', $description);
                                                        }
                                                        $set('alternate_calories', $recipe->calories);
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
                                            ->helperText('You can modify this description for this specific diet plan')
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

                Forms\Components\Section::make('Additional Information')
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
                            })
                            ->columnSpan(1),

                        Forms\Components\Textarea::make('notes')
                            ->label('General Notes')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Active')
                            ->default(true)
                            ->inline(false),
                    ])
                    ->columns(2),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Actions\Action::make('save')
                ->label('Update Diet Plan')
                ->action('update')
                ->color('success'),
            Actions\Action::make('cancel')
                ->label('Cancel')
                ->url(fn () => PatientResource::getUrl('diet-plans', ['record' => $this->getRecord()]))
                ->color('gray'),
        ];
    }

    public function update(): void
    {
        $data = $this->form->getState();
        $patient = $this->getRecord();

        // Calculate total calories (only main recipes, not alternates)
        $totalCalories = 0;
        foreach ($data['meals'] ?? [] as $meal) {
            if (isset($meal['recipe_calories'])) {
                $totalCalories += (int) $meal['recipe_calories'];
            }
        }

        // Update diet plan
        $this->dietPlan->update([
            'meeting_id' => $data['meeting_id'] ?? null,
            'plan_name' => $data['plan_name'],
            'plan_date' => $data['plan_date'],
            'language' => $data['language'] ?? 'english',
            'patient_weight' => $data['patient_weight'] ?? null,
            'notes' => $data['notes'] ?? null,
            'is_active' => $data['is_active'] ?? true,
            'total_calories' => $totalCalories,
        ]);

        // Detach all existing recipes
        $this->dietPlan->recipes()->detach();

        // Attach updated recipes and alternates
        $sortOrder = 0;
        foreach ($data['meals'] ?? [] as $meal) {
            if (!empty($meal['recipe_id'])) {
                // Attach main recipe
                $this->dietPlan->recipes()->attach($meal['recipe_id'], [
                    'meal_category_id' => $meal['meal_category_id'],
                    'sort_order' => $sortOrder,
                    'is_alternate' => false,
                    'notes' => $meal['notes'] ?? null,
                    'custom_description' => $meal['recipe_description'] ?? null,
                    'custom_calories' => $meal['recipe_calories'] ?? null,
                ]);

                // Attach alternate recipes
                if (!empty($meal['alternates'])) {
                    foreach ($meal['alternates'] as $alternate) {
                        if (!empty($alternate['alternate_recipe_id'])) {
                            $this->dietPlan->recipes()->attach($alternate['alternate_recipe_id'], [
                                'meal_category_id' => $meal['meal_category_id'],
                                'sort_order' => $sortOrder,
                                'is_alternate' => true,
                                'notes' => 'Alternate option',
                                'custom_description' => $alternate['alternate_description'] ?? null,
                                'custom_calories' => $alternate['alternate_calories'] ?? null,
                            ]);
                        }
                    }
                }

                $sortOrder++;
            }
        }

        \Filament\Notifications\Notification::make()
            ->success()
            ->title('Diet Plan Updated')
            ->body("Diet plan updated successfully with {$totalCalories} total calories.")
            ->send();

        $this->redirect(PatientResource::getUrl('diet-plans', ['record' => $patient]));
    }
}
