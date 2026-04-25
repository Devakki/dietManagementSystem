<?php

namespace App\Filament\Resources\PatientResource\Pages;

use App\Filament\Resources\PatientResource;
use App\Models\DietPlan;
use App\Models\DietTemplate;
use App\Models\MealCategory;
use App\Models\Recipe;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Blade;
use Filament\Actions;

class ManageDietPlans extends ManageRelatedRecords
{
    protected static string $resource = PatientResource::class;

    protected static string $relationship = 'dietPlans';

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $title = 'Manage Diet Plans';

    public function form(Form $form): Form
    {
        $patient = $this->getOwnerRecord();
        $meetingId = request()->query('meeting');
        $meeting = $meetingId ? $patient->meetings()->find($meetingId) : null;

        $mealCategories = MealCategory::where('is_active', true)
            ->orderBy('display_order')
            ->get();

        $recipeFields = [];
        foreach ($mealCategories as $category) {
            $recipeFields[] = Forms\Components\Select::make("recipes_{$category->id}")
                ->label($category->name)
                ->multiple()
                ->options(function () use ($category) {
                    return Recipe::where('meal_category_id', $category->id)
                        ->where('is_active', true)
                        ->get()
                        ->mapWithKeys(fn (Recipe $recipe) => [
                            $recipe->id => "{$recipe->name} ({$recipe->calories} kcal)"
                        ]);
                })
                ->searchable()
                ->preload()
                ->helperText("Select recipes for {$category->name}")
                ->columnSpanFull();
        }

        return $form
            ->schema([
                Forms\Components\Section::make('Basic Information')
                    ->schema([
                        Forms\Components\TextInput::make('plan_name')
                            ->required()
                            ->maxLength(255)
                            ->default(fn () => $meeting ?
                                "Diet Plan - Visit #{$meeting->meeting_number} - " . now()->format('M d, Y') :
                                "Diet Plan - " . now()->format('M d, Y')
                            )
                            ->columnSpanFull(),

                        Forms\Components\DatePicker::make('plan_date')
                            ->required()
                            ->native(false)
                            ->default(now())
                            ->maxDate(now()->addYear()),

                        Forms\Components\TextInput::make('patient_weight')
                            ->label('Patient Weight')
                            ->numeric()
                            ->suffix('kg')
                            ->default(fn () => $meeting ? $meeting->weight : $patient->weight)
                            ->helperText('Weight at time of plan creation'),

                        Forms\Components\Hidden::make('meeting_id')
                            ->default($meetingId),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Select Recipes by Meal Category')
                    ->description('Choose recipes for each meal category. Total calories will be calculated automatically.')
                    ->schema($recipeFields)
                    ->collapsible(),

                Forms\Components\Section::make('Additional Information')
                    ->schema([
                        Forms\Components\Textarea::make('notes')
                            ->rows(4)
                            ->columnSpanFull()
                            ->placeholder('Add any special instructions or notes for this diet plan...'),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Active')
                            ->default(true)
                            ->inline(false),
                    ])
                    ->columns(2),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('plan_name')
            ->columns([
                Tables\Columns\TextColumn::make('plan_name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('plan_date')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('meeting.meeting_number')
                    ->label('Visit #')
                    ->sortable(),

                Tables\Columns\TextColumn::make('patient_weight')
                    ->suffix(' kg')
                    ->sortable(),

                Tables\Columns\TextColumn::make('total_calories')
                    ->suffix(' kcal')
                    ->sortable()
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('recipes_count')
                    ->label('Recipes')
                    ->counts('recipes')
                    ->badge(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('plan_date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('meeting_id')
                    ->label('Visit')
                    ->relationship('meeting', 'meeting_number')
                    ->searchable()
                    ->preload(),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status')
                    ->placeholder('All plans')
                    ->trueLabel('Active only')
                    ->falseLabel('Inactive only'),
            ])
            ->headerActions([
                // Diet plans can only be created from Manage Visits page
            ])
            ->actions([
                Tables\Actions\Action::make('download_pdf')
                    ->label(fn (DietPlan $record): string =>
                        ($record->language ?? 'english') === 'gujarati'
                            ? 'Download PDF (Print)'
                            : 'Download PDF'
                    )
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->tooltip(fn (DietPlan $record): ?string =>
                        ($record->language ?? 'english') === 'gujarati'
                            ? 'Opens print view with auto-print dialog for Gujarati text'
                            : null
                    )
                    ->action(function (DietPlan $record) {
                        $language = $record->language ?? 'english';

                        if ($language === 'gujarati') {
                            // For Gujarati, use JavaScript to open in new tab
                            $url = route('diet-plan.print', $record);
                            $this->js("window.open('$url', '_blank')");
                            return;
                        }

                        // For English, download PDF directly
                        return $this->downloadPdf($record);
                    }),

                Tables\Actions\Action::make('print')
                    ->label('Preview')
                    ->icon('heroicon-o-printer')
                    ->color('info')
                    ->url(fn (DietPlan $record): string => route('diet-plan.print', $record))
                    ->openUrlInNewTab(),

                Tables\Actions\ViewAction::make(),

                Tables\Actions\Action::make('edit')
                    ->label('Edit')
                    ->icon('heroicon-o-pencil')
                    ->color('warning')
                    ->url(fn (DietPlan $record): string =>
                        PatientResource::getUrl('edit-diet-plan', [
                            'record' => $this->getOwnerRecord()->id,
                            'dietPlanId' => $record->id
                        ])
                    ),

                Tables\Actions\EditAction::make('quick_edit')
                    ->label('Quick Edit')
                    ->modalHeading('Quick Edit Diet Plan')
                    ->icon('heroicon-o-pencil-square')
                    ->mutateFormDataUsing(function (DietPlan $record, array $data): array {
                        // Pre-fill recipe selections by meal category
                        $recipesByCategory = $record->recipes()
                            ->withPivot('meal_category_id')
                            ->get()
                            ->groupBy('pivot.meal_category_id');

                        foreach ($recipesByCategory as $categoryId => $recipes) {
                            $data["recipes_{$categoryId}"] = $recipes->pluck('id')->toArray();
                        }

                        return $data;
                    })
                    ->using(function (DietPlan $record, array $data): DietPlan {
                        // Update basic fields
                        $record->update([
                            'plan_name' => $data['plan_name'],
                            'plan_date' => $data['plan_date'],
                            'patient_weight' => $data['patient_weight'] ?? null,
                            'notes' => $data['notes'] ?? null,
                            'is_active' => $data['is_active'] ?? true,
                        ]);

                        // Detach all existing recipes
                        $record->recipes()->detach();

                        // Reattach recipes with their meal categories
                        $mealCategories = MealCategory::where('is_active', true)->get();
                        $sortOrder = 0;

                        foreach ($mealCategories as $category) {
                            $fieldName = "recipes_{$category->id}";
                            if (!empty($data[$fieldName])) {
                                foreach ($data[$fieldName] as $recipeId) {
                                    $record->recipes()->attach($recipeId, [
                                        'meal_category_id' => $category->id,
                                        'sort_order' => $sortOrder++,
                                    ]);
                                }
                            }
                        }

                        // Recalculate total calories
                        $totalCalories = $record->calculateTotalCalories();
                        $record->update(['total_calories' => $totalCalories]);

                        return $record;
                    }),

                Tables\Actions\Action::make('save_as_template')
                    ->label('Save as Template')
                    ->icon('heroicon-o-document-duplicate')
                    ->color('info')
                    ->form([
                        Forms\Components\TextInput::make('template_name')
                            ->label('Template Name')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('e.g., Weight Loss 1500 cal'),
                        Forms\Components\Textarea::make('template_description')
                            ->label('Description')
                            ->rows(2)
                            ->placeholder('Describe when to use this template...'),
                    ])
                    ->action(function (DietPlan $record, array $data) {
                        $template = DietTemplate::createFromDietPlan(
                            $record,
                            $data['template_name'],
                            $data['template_description'] ?? null
                        );

                        \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('Template Created')
                            ->body("Diet plan saved as template '{$template->name}'.")
                            ->send();
                    })
                    ->requiresConfirmation()
                    ->modalHeading('Save Diet Plan as Template')
                    ->modalDescription('This will create a reusable template from this diet plan that can be used for other patients.')
                    ->modalSubmitActionLabel('Create Template'),

                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getNavigationLabel(): string
    {
        return 'Diet Plans';
    }

    protected function downloadPdf(DietPlan $dietPlan)
    {
        $patient = $dietPlan->patient;
        $recipesByCategory = $dietPlan->recipesByCategory();

        $pdf = Pdf::loadView('reports.diet-plan-report', [
            'dietPlan' => $dietPlan,
            'patient' => $patient,
            'recipesByCategory' => $recipesByCategory,
        ]);

        $filename = 'diet-plan-' . $patient->name . '-' . now()->format('Y-m-d') . '.pdf';

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, $filename);
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('back_to_dashboard')
                ->label('Back to Dashboard')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->url(fn () => PatientResource::getUrl('view', ['record' => $this->getOwnerRecord()])),
        ];
    }
}
