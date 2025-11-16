<?php

namespace App\Console\Commands;

use App\Models\DietPlan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Console\Command;

class TestDietPlanReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'diet-plan:test-report {dietPlanId?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test diet plan report generation';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dietPlanId = $this->argument('dietPlanId');

        if ($dietPlanId) {
            $dietPlan = DietPlan::find($dietPlanId);
        } else {
            $dietPlan = DietPlan::with(['patient', 'recipes.mealCategory', 'meeting'])->first();
        }

        if (!$dietPlan) {
            $this->error('No diet plan found!');
            return 1;
        }

        $this->info('Testing report generation for:');
        $this->info('Diet Plan: ' . $dietPlan->plan_name);
        $this->info('Patient: ' . $dietPlan->patient->name);
        $this->info('Recipes: ' . $dietPlan->recipes->count());
        $this->info('Total Calories: ' . $dietPlan->total_calories . ' kcal');

        try {
            $patient = $dietPlan->patient;
            $recipesByCategory = $dietPlan->recipesByCategory();

            $this->info("\nRecipes by Category:");
            foreach ($recipesByCategory as $categoryName => $recipes) {
                $this->info("  - {$categoryName}: {$recipes->count()} recipe(s)");
            }

            // Test PDF generation
            $this->info("\nGenerating PDF...");

            $pdf = Pdf::loadView('reports.diet-plan-report', [
                'dietPlan' => $dietPlan,
                'patient' => $patient,
                'recipesByCategory' => $recipesByCategory,
            ]);

            $filename = storage_path('app/test-diet-plan-' . $dietPlan->id . '.pdf');
            $pdf->save($filename);

            $this->info("PDF generated successfully!");
            $this->info("Saved to: {$filename}");

            return 0;
        } catch (\Exception $e) {
            $this->error('Error generating report: ' . $e->getMessage());
            $this->error($e->getTraceAsString());
            return 1;
        }
    }
}
