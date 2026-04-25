<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'title' => 'Weight Management',
                'slug' => 'weight-management',
                'short_description' => 'Achieve your ideal weight naturally through personalized diet plans',
                'description' => 'Our scientifically designed weight management programs focus on sustainable results through balanced nutrition, lifestyle modifications, and personalized meal plans tailored to your body type and metabolism.',
                'icon' => '🏃',
                'color' => 'green',
                'features' => [
                    'Customized diet plans based on your body type and metabolism',
                    'Weight loss and weight gain programs',
                    'Regular follow-ups and progress tracking',
                    'No starvation, no extreme restrictions',
                    'Sustainable lifestyle changes',
                ],
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'PCOD/PCOS Management',
                'slug' => 'pcod-pcos-management',
                'short_description' => 'Hormonal balance through nutrition',
                'description' => 'Specialized diet plans to manage PCOD/PCOS symptoms, regulate hormones, and improve overall reproductive health naturally through evidence-based nutrition strategies.',
                'icon' => '💊',
                'color' => 'purple',
                'features' => [
                    'Hormone-balancing meal plans',
                    'Weight management for PCOD patients',
                    'Insulin resistance management',
                    'Lifestyle and dietary modifications',
                    'Regular monitoring and support',
                ],
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Diabetes Care',
                'slug' => 'diabetes-care',
                'short_description' => 'Control blood sugar naturally',
                'description' => 'Evidence-based nutrition strategies to manage Type 1 and Type 2 diabetes, stabilize blood sugar levels, and prevent complications through proper diet and lifestyle.',
                'icon' => '🩺',
                'color' => 'blue',
                'features' => [
                    'Customized diabetic diet plans',
                    'Blood sugar monitoring guidance',
                    'Carbohydrate counting and meal timing',
                    'Pre-diabetes prevention programs',
                    'Complication prevention strategies',
                ],
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Pregnancy & Child Nutrition',
                'slug' => 'pregnancy-child-nutrition',
                'short_description' => 'Nurturing healthy beginnings',
                'description' => 'Specialized nutrition support for expecting mothers and growing children to ensure optimal health and development during critical life stages.',
                'icon' => '🤰',
                'color' => 'pink',
                'features' => [
                    'Pre-conception and pregnancy nutrition',
                    'Post-natal diet and lactation support',
                    'Infant weaning and complementary feeding',
                    'Children\'s nutrition and healthy eating habits',
                    'Growth and development monitoring',
                ],
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Sports Nutrition',
                'slug' => 'sports-nutrition',
                'short_description' => 'Fuel your performance',
                'description' => 'Tailored nutrition strategies for athletes and fitness enthusiasts to optimize performance, enhance recovery, and achieve fitness goals.',
                'icon' => '⚽',
                'color' => 'orange',
                'features' => [
                    'Performance optimization meal plans',
                    'Pre and post-workout nutrition',
                    'Muscle gain and fat loss programs',
                    'Supplement guidance (if needed)',
                    'Hydration and recovery strategies',
                ],
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'title' => 'Lifestyle Disorders Management',
                'slug' => 'lifestyle-disorders',
                'short_description' => 'Comprehensive health solutions',
                'description' => 'Specialized programs for various health conditions and lifestyle needs including thyroid disorders, cholesterol, hypertension, and digestive health.',
                'icon' => '🩺',
                'color' => 'indigo',
                'features' => [
                    'Thyroid disorder management',
                    'Cholesterol and heart health',
                    'Digestive health and gut wellness',
                    'Hypertension management',
                    'Senior citizen nutrition',
                ],
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($programs as $program) {
            Program::updateOrCreate(
                ['slug' => $program['slug']],
                $program
            );
        }
    }
}
