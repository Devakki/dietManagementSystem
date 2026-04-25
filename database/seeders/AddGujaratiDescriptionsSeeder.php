<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Recipe;

class AddGujaratiDescriptionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Gujarati translations for all recipes
        $gujaratiDescriptions = [
            // Early Morning Drinks
            'Warm Water with Lemon' => 'અડધા લીંબુના રસ સાથે 2 ગ્લાસ ગરમ પાણી',
            'Chia Seeds Water' => 'ચિયા સીડ્સ સાથે પાણી - 1 ચમચી ચિયા સીડ્સ 1 ગ્લાસ પાણીમાં ભળાવો',

            // Breakfast
            'Milk with Oats and Almonds' => 'ઓટ્સ અને બદામ સાથે દૂધ - પોષક નાસ્તો',
            'Rajigara Khakhra with Milk' => 'રાજીગરા ખાખરા દૂધ સાથે - આરોગ્યપ્રદ નાસ્તો',
            'Protein Shake' => 'પ્રોટીન શેક - પ્રોટીન પાવડર, દૂધ અને કેળા સાથે',
            'Poha with Fruit Drink' => 'પોહા ફળોના રસ સાથે - હળવો અને સ્વાદિષ્ટ નાસ્તો',
            'Almond Walnut' => 'બદામ અને અખરોટ - 5 બદામ અને 2 અખરોટ',

            // Mid Breakfast
            'Apple Medium' => 'મધ્યમ સફરજન - 1 આખું સફરજન',
            'Pomegranate' => 'દાડમ - 1 કપ દાડમના દાણા',
            'Medium Guava' => 'મધ્યમ પેરુ - 1 આખું પેરુ',
            'Mix Fruit Dish' => 'મિક્સ ફળોની વાનગી - વિવિધ મોસમી ફળો',

            // Lunch
            'Upma with Vegetables' => 'શાકભાજી સાથે ઉપમા - પોષક બપોરનું ભોજન',
            'Wheat Ragi Roti with Sabji' => 'ઘઉં રાગી રોટલી શાક સાથે - આરોગ્યપ્રદ ભોજન',
            'Moong Ragi Soup' => 'મગ રાગી સૂપ - પ્રોટીન વાળો સૂપ',
            'Paneer Vegetable Cube' => 'પનીર શાકભાજી ક્યુબ - હાઈ પ્રોટીન ભોજન',
            'Bajra Roti with Sabji and Salad' => 'બાજરી રોટલી શાક અને સલાડ સાથે - પોષક ભોજન',

            // Before Dinner / Evening Snack
            'Nariyal Pani' => 'નારિયાળ પાણી - તાજું અને તાજગી આપનાર',
            'Chai Seeds Water Evening' => 'સાંજે ચિયા સીડ્સ પાણી - આરોગ્યપ્રદ પીણું',
            'Daliya with Vegetables' => 'શાકભાજી સાથે દાળીયા - પોષક નાસ્તો',

            // Dinner
            'Mix Dal Palak Khichadi' => 'મિક્સ દાળ પાલક ખીચડી - સંપૂર્ણ ભોજન',
            'palak khichadi' => 'પાલક ખીચડી - હળવું અને પાચક રાત્રિ ભોજન',
            'Jav Chaana Flour Roti' => 'જવ ચણા લોટની રોટલી - ફાઇબર વધારે',
            'Ragi Dosa with Podi Masala' => 'રાગી ડોસા પોડી મસાલા સાથે - આરોગ્યપ્રદ ભોજન',
            'Mung Dal Cheela Ragi Flour' => 'મગ દાળ ચીલા રાગી લોટ સાથે - પ્રોટીન વાળું ભોજન',
        ];

        $updated = 0;
        $notFound = [];

        foreach ($gujaratiDescriptions as $recipeName => $gujaratiDescription) {
            $recipe = Recipe::where('name', $recipeName)->first();

            if ($recipe) {
                $recipe->update([
                    'description_gujarati' => $gujaratiDescription
                ]);
                $this->command->info("✓ Updated: {$recipeName}");
                $updated++;
            } else {
                $notFound[] = $recipeName;
                $this->command->warn("✗ Not found: {$recipeName}");
            }
        }

        $this->command->info("\n" . str_repeat('=', 50));
        $this->command->info("Summary:");
        $this->command->info("Updated: {$updated} recipes");

        if (count($notFound) > 0) {
            $this->command->warn("Not found: " . count($notFound) . " recipes");
            $this->command->warn("Missing recipes: " . implode(', ', $notFound));
        }

        $this->command->info(str_repeat('=', 50));
        $this->command->info("\nGujarati descriptions added successfully!");
    }
}
