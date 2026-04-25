<?php

namespace App\Filament\Resources\PatientResource\Pages;

use App\Filament\Resources\PatientResource;
use App\Models\DietPlan;
use App\Models\DietTemplate;
use App\Models\MealCategory;
use App\Models\Recipe;
use App\Models\Patient;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Actions;
use Illuminate\Support\HtmlString;

class CreateDietPlan extends Page
{
    use InteractsWithRecord;

    protected static string $resource = PatientResource::class;

    protected static string $view = 'filament.resources.patient-resource.pages.create-diet-plan';

    protected static ?string $title = 'Create Diet Plan';

    public ?array $data = [];

    public function mount(int | string $record): void
    {
        $this->record = $this->resolveRecord($record);
        $patient = $this->getRecord();
        $meetingId = request()->query('meeting');
        $meeting = $meetingId ? $patient->meetings()->find($meetingId) : null;

        $this->form->fill([
            'plan_name' => $meeting ?
                "Diet Plan - Visit #{$meeting->meeting_number} - " . now()->format('M d, Y') :
                "Diet Plan - " . now()->format('M d, Y'),
            'plan_date' => $meeting ? $meeting->meeting_date : now(),
            'patient_weight' => $meeting ? $meeting->weight : $patient->weight,
            'meeting_id' => $meetingId,
            'is_active' => true,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Load from Template')
                    ->schema([
                        Forms\Components\Select::make('template_id')
                            ->label('Select Template (Optional)')
                            ->options(
                                DietTemplate::where('is_active', true)
                                    ->orderBy('name')
                                    ->get()
                                    ->mapWithKeys(fn ($template) => [
                                        $template->id => "{$template->name} ({$template->total_calories} kcal)"
                                    ])
                            )
                            ->placeholder('Start from scratch or select a template...')
                            ->searchable()
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                if ($state) {
                                    $template = DietTemplate::with('recipes')->find($state);
                                    if ($template) {
                                        $formData = $template->toFormData();

                                        // Set language
                                        $set('language', $formData['language']);

                                        // Set notes (if not already set)
                                        $currentNotes = $get('notes');
                                        if ($formData['notes'] && !$currentNotes) {
                                            $set('notes', $formData['notes']);
                                        }

                                        // Set meals
                                        $set('meals', $formData['meals']);

                                        \Filament\Notifications\Notification::make()
                                            ->success()
                                            ->title('Template Loaded')
                                            ->body("Loaded '{$template->name}' template. You can now customize it for this patient.")
                                            ->send();
                                    }
                                }
                            })
                            ->helperText('Select a template to auto-fill the diet plan. You can still customize everything after loading.')
                            ->columnSpanFull(),
                    ])
                    ->collapsible()
                    ->collapsed(false),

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
                    ->description('Add meals to the diet plan. Select meal category and recipe for each meal.')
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
                ->label('Create Diet Plan')
                ->action('create')
                ->color('success'),
            Actions\Action::make('cancel')
                ->label('Cancel')
                ->url(fn () => PatientResource::getUrl('visits', ['record' => $this->getRecord()]))
                ->color('gray'),
        ];
    }

    public function create(): void
    {
        $data = $this->form->getState();
        $patient = $this->getRecord();

        // Calculate total calories
        $totalCalories = 0;
        foreach ($data['meals'] ?? [] as $meal) {
            if (isset($meal['recipe_calories'])) {
                $totalCalories += (int) $meal['recipe_calories'];
            }
        }

        // Create diet plan
        $dietPlan = $patient->dietPlans()->create([
            'meeting_id' => $data['meeting_id'] ?? null,
            'plan_name' => $data['plan_name'],
            'plan_date' => $data['plan_date'],
            'patient_weight' => $data['patient_weight'] ?? null,
            'notes' => $data['notes'] ?? null,
            'is_active' => $data['is_active'] ?? true,
            'total_calories' => $totalCalories,
        ]);

        // Attach main recipes and alternates
        $sortOrder = 0;
        foreach ($data['meals'] ?? [] as $meal) {
            if (!empty($meal['recipe_id'])) {
                // Attach main recipe
                $dietPlan->recipes()->attach($meal['recipe_id'], [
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
                            $dietPlan->recipes()->attach($alternate['alternate_recipe_id'], [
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
            ->title('Diet Plan Created')
            ->body("Diet plan created successfully with {$totalCalories} total calories.")
            ->send();

        $this->redirect(PatientResource::getUrl('diet-plans', ['record' => $patient]));
    }
}
