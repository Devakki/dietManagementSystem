<?php

namespace Database\Seeders;

use App\Models\AboutDoctor;
use Illuminate\Database\Seeder;

class AboutDoctorSeeder extends Seeder
{
    public function run(): void
    {
        AboutDoctor::updateOrCreate(
            ['id' => 1],
            [
                'title' => 'Dt. Zalak Vaghasia',
                'subtitle' => 'Expert Dietician & Clinical Nutritionist',
                'description' => 'With years of experience in clinical nutrition and dietetics, I am dedicated to helping individuals achieve their health goals through personalized, sustainable nutrition plans. My approach combines scientific evidence with practical solutions, ensuring that each client receives care tailored to their unique needs, lifestyle, and health conditions. I believe that good nutrition is not about restriction, but about making informed choices that support long-term health and well-being.',
                'mission' => 'To empower individuals to achieve optimal health through personalized nutrition guidance, evidence-based diet planning, and sustainable lifestyle modifications.',
                'vision' => 'To be the most trusted nutrition and wellness partner in Rajkot, helping hundreds of families live healthier, happier lives through proper diet and nutrition.',
                'qualifications' => [
                    [
                        'degree' => 'MSc in Clinical Nutrition & Dietetics',
                        'institution' => 'Recognized University',
                        'description' => 'Specialized in therapeutic diet planning and clinical nutrition management'
                    ],
                    [
                        'degree' => 'BSc in Nutrition & Dietetics',
                        'institution' => 'Recognized University',
                        'description' => 'Foundation in food science, nutrition, and dietetics'
                    ],
                    [
                        'degree' => 'Certified Dietician',
                        'institution' => 'Indian Dietetic Association',
                        'description' => 'Registered and certified practicing dietician'
                    ],
                ],
                'expertise' => [
                    [
                        'title' => 'Weight Management',
                        'icon' => '🏃',
                        'description' => 'Sustainable weight loss and weight gain programs tailored to individual metabolism and lifestyle'
                    ],
                    [
                        'title' => 'Therapeutic Diets',
                        'icon' => '💊',
                        'description' => 'Managing diabetes, PCOD/PCOS, thyroid disorders, and other lifestyle diseases through diet'
                    ],
                    [
                        'title' => 'Pregnancy Nutrition',
                        'icon' => '🤰',
                        'description' => 'Pre-conception, pregnancy, and post-natal nutrition for mother and baby'
                    ],
                    [
                        'title' => 'Child Nutrition',
                        'icon' => '👶',
                        'description' => 'Healthy growth and development nutrition for infants and children'
                    ],
                    [
                        'title' => 'Sports Nutrition',
                        'icon' => '⚽',
                        'description' => 'Performance optimization and recovery nutrition for athletes and fitness enthusiasts'
                    ],
                    [
                        'title' => 'Lifestyle Disorders',
                        'icon' => '🍎',
                        'description' => 'Hypertension, cholesterol, and heart health management through nutrition'
                    ],
                ],
                'years_experience' => 5,
                'clients_served' => 500,
                'rating' => 5.0,
                'total_reviews' => 91,
                'is_active' => true,
            ]
        );
    }
}
