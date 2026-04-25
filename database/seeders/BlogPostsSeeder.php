<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;
use Carbon\Carbon;

class BlogPostsSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Get the first user (admin) as the author
        $author = User::first();

        if (!$author) {
            $this->command->error('No users found. Please create a user first.');
            return;
        }

        $posts = [
            [
                'title' => '10 Simple Tips for Healthy Weight Loss',
                'slug' => '10-simple-tips-for-healthy-weight-loss',
                'excerpt' => 'Discover science-backed strategies for sustainable weight loss without crash diets. Learn how to lose weight healthily and maintain it for life.',
                'content' => "Weight loss doesn't have to be complicated or involve extreme diets. Here are 10 simple, science-backed tips that can help you achieve healthy and sustainable weight loss:

1. Start Your Day with a Protein-Rich Breakfast
Eating a high-protein breakfast helps reduce cravings throughout the day and keeps you feeling full longer. Include eggs, Greek yogurt, paneer, or sprouts in your morning meal.

2. Stay Hydrated
Drinking water before meals can help reduce calorie intake. Aim for 8-10 glasses of water daily. Sometimes we mistake thirst for hunger!

3. Practice Mindful Eating
Eat slowly, chew your food thoroughly, and pay attention to hunger cues. Avoid eating while watching TV or using your phone.

4. Include More Fiber in Your Diet
High-fiber foods like vegetables, fruits, whole grains, and legumes keep you full and aid digestion. They also help regulate blood sugar levels.

5. Control Portion Sizes
Use smaller plates, measure your portions, and avoid eating directly from large packages. This simple trick can significantly reduce calorie intake.

6. Get Quality Sleep
Poor sleep disrupts hunger hormones (ghrelin and leptin), leading to increased appetite and cravings. Aim for 7-8 hours of quality sleep each night.

7. Limit Processed Foods and Added Sugars
Cut back on packaged snacks, sugary drinks, and refined carbohydrates. These provide empty calories and spike blood sugar levels.

8. Stay Active
Incorporate at least 30 minutes of physical activity daily. This could be walking, yoga, dancing, or any exercise you enjoy.

9. Plan Your Meals
Meal planning prevents impulsive food choices and helps you stick to your nutrition goals. Prepare healthy meals and snacks in advance.

10. Be Patient and Consistent
Healthy weight loss is gradual - aim for 0.5 to 1 kg per week. Focus on building sustainable habits rather than quick fixes.

Remember, everyone's body is different. What works for one person may not work for another. Consult with a qualified dietician like Dr. Zalak Vaghasia for a personalized diet plan tailored to your specific needs, lifestyle, and health conditions.

For professional guidance on weight management, book a consultation today!",
                'status' => 'published',
                'published_at' => Carbon::now()->subDays(7),
                'is_featured' => true,
                'tags' => ['Weight Loss', 'Healthy Eating', 'Nutrition Tips', 'Lifestyle'],
                'meta_title' => '10 Simple Tips for Healthy Weight Loss - Dr. Zalak Vaghasia',
                'meta_description' => 'Discover 10 science-backed tips for healthy, sustainable weight loss. Expert advice from Dr. Zalak Vaghasia, Rajkot\'s trusted dietician.',
            ],
            [
                'title' => 'PCOD Diet: Foods to Eat and Avoid for Better Management',
                'slug' => 'pcod-diet-foods-to-eat-and-avoid',
                'excerpt' => 'Learn about the best diet for PCOD management. Discover which foods help balance hormones and which ones to avoid for symptom relief.',
                'content' => "Polycystic Ovarian Disease (PCOD) affects millions of women worldwide and can be effectively managed with the right diet. Understanding what to eat and what to avoid is crucial for hormonal balance and symptom management.

Understanding PCOD and Diet
PCOD is a hormonal disorder that causes insulin resistance, irregular periods, weight gain, and other symptoms. A well-planned diet can help manage these symptoms and improve overall health.

Foods to Include in Your PCOD Diet

1. High-Fiber Foods
- Vegetables: Broccoli, cauliflower, spinach, kale, bell peppers
- Whole grains: Brown rice, quinoa, oats, whole wheat
- Legumes: Chickpeas, lentils (dal), kidney beans
Fiber helps regulate blood sugar and improves insulin sensitivity.

2. Lean Proteins
- Chicken breast, fish (salmon, mackerel)
- Eggs, Greek yogurt
- Plant proteins: Tofu, paneer, legumes
Protein helps stabilize blood sugar and supports hormone production.

3. Healthy Fats
- Nuts and seeds: Almonds, walnuts, flaxseeds, chia seeds
- Avocados, olive oil
- Fatty fish rich in omega-3
These reduce inflammation and support hormone balance.

4. Anti-Inflammatory Foods
- Turmeric, ginger, garlic
- Berries, tomatoes
- Green tea
These help reduce PCOD-related inflammation.

5. Low Glycemic Index Foods
Foods that don't spike blood sugar:
- Sweet potatoes, quinoa
- Non-starchy vegetables
- Most fruits (in moderation)

Foods to Avoid or Limit

1. Refined Carbohydrates
- White bread, white rice
- Maida-based products (pastries, biscuits)
- Instant noodles, pasta
These cause rapid blood sugar spikes.

2. Sugary Foods and Drinks
- Soft drinks, packaged juices
- Candies, chocolates, ice cream
- Sweetened beverages
Sugar worsens insulin resistance.

3. Processed and Fried Foods
- Chips, namkeen, pakoras
- Fast food, frozen meals
- Deep-fried items
These increase inflammation and weight gain.

4. Full-Fat Dairy (for some women)
Some women with PCOD are sensitive to dairy. Consider:
- Low-fat alternatives
- Plant-based milk (almond, soy)

5. Red Meat (in excess)
Limit consumption of red meat as it can increase inflammation.

Sample PCOD-Friendly Daily Meal Plan

Early Morning: Warm water with lemon or green tea

Breakfast: Vegetable poha with peanuts OR Oats with nuts and berries

Mid-Morning: A handful of almonds or an apple

Lunch: Brown rice + Dal + Mixed vegetable sabzi + Salad

Evening Snack: Roasted makhana or vegetable soup

Dinner: Roti (2) + Paneer/chicken curry + Salad

Lifestyle Tips for PCOD Management

1. Exercise regularly (at least 30 minutes daily)
2. Manage stress through yoga or meditation
3. Get adequate sleep (7-8 hours)
4. Stay hydrated
5. Maintain a healthy weight

Remember, PCOD management is different for everyone. What works for one person may not work for another. It's essential to get a personalized diet plan from a qualified dietician.

Dr. Zalak Vaghasia specializes in PCOD diet management and has helped numerous women achieve hormonal balance through customized nutrition plans. Book your consultation today for expert guidance tailored to your specific needs!",
                'status' => 'published',
                'published_at' => Carbon::now()->subDays(4),
                'is_featured' => true,
                'tags' => ['PCOD', 'PCOS', 'Hormonal Health', 'Women Health', 'Diet Plan'],
                'meta_title' => 'PCOD Diet: Best Foods to Eat and Avoid - Expert Guide',
                'meta_description' => 'Complete PCOD diet guide by Dr. Zalak Vaghasia. Learn which foods help manage PCOD symptoms and which to avoid for better hormonal balance.',
            ],
            [
                'title' => 'Diabetes Diet Plan: How to Control Blood Sugar Naturally',
                'slug' => 'diabetes-diet-plan-control-blood-sugar-naturally',
                'excerpt' => 'A comprehensive guide to managing diabetes through diet. Learn how to control blood sugar levels naturally with the right food choices.',
                'content' => "Managing diabetes doesn't mean you have to give up all your favorite foods. With the right dietary approach, you can control blood sugar levels effectively and live a healthy, active life.

Understanding Diabetes and Nutrition
Diabetes is a condition where the body cannot properly regulate blood sugar levels. The right diet plays a crucial role in managing diabetes and preventing complications.

Key Principles of a Diabetes Diet

1. Control Carbohydrate Intake
Not all carbs are bad, but choosing the right type and amount is crucial:
- Choose complex carbs over simple carbs
- Monitor portion sizes
- Distribute carbs evenly throughout the day

2. Focus on Low Glycemic Index Foods
Low GI foods release sugar slowly into the bloodstream:
- Whole grains: Brown rice, oats, whole wheat
- Legumes: All types of dal, chickpeas
- Most vegetables and fruits (in moderation)

3. Include Adequate Protein
Protein doesn't raise blood sugar and helps keep you full:
- Lean meats, fish, eggs
- Paneer, tofu, Greek yogurt
- Legumes and pulses

4. Choose Healthy Fats
Good fats improve insulin sensitivity:
- Nuts and seeds
- Olive oil, mustard oil (in moderation)
- Fatty fish like salmon, mackerel

Best Foods for Diabetes Management

Vegetables (eat liberally):
- Leafy greens: Spinach, methi, cabbage
- Non-starchy vegetables: Broccoli, cauliflower, beans
- Bitter gourd (karela), bottle gourd (lauki)

Whole Grains (controlled portions):
- Brown rice, quinoa
- Whole wheat roti
- Oats, barley

Proteins:
- Fish, chicken (skinless)
- Eggs, paneer
- Dal, rajma, chana

Fruits (limited portions):
- Berries, apples, guava
- Papaya, oranges
- Avoid: Mangoes, grapes, bananas (or eat in very small portions)

Nuts and Seeds:
- Almonds, walnuts
- Chia seeds, flaxseeds
- Pumpkin seeds

Foods to Avoid or Limit

1. Refined Carbohydrates
- White bread, white rice
- Maida products (biscuits, cakes)
- Refined flour snacks

2. Sugary Foods
- Sweets, desserts, mithai
- Sweetened beverages, soft drinks
- Packaged juices

3. Fried and Processed Foods
- Samosas, pakoras, vada pav
- Chips, namkeen
- Fast food items

4. High-Fat Foods
- Full-fat dairy products
- Butter, ghee (in excess)
- Fatty cuts of meat

Sample Diabetes-Friendly Meal Plan

Early Morning (7:00 AM):
- Methi water or green tea

Breakfast (8:00 AM):
- Vegetable oats upma OR
- 2 multigrain rotis with vegetable sabzi

Mid-Morning (11:00 AM):
- 1 small fruit (apple/guava) or buttermilk

Lunch (1:00 PM):
- 2 rotis (whole wheat/mixed grain)
- 1 bowl dal
- Mixed vegetable sabzi
- Salad (cucumber, tomato, onion)

Evening Snack (4:00 PM):
- Roasted chana or nuts (small handful)
- Green tea

Dinner (7:00 PM):
- 2 rotis or 1 cup brown rice
- Grilled chicken/fish or dal
- Vegetable curry
- Salad

Important Tips for Diabetes Management

1. Eat at Regular Intervals
Don't skip meals, especially if you're on medication. Eat every 2-3 hours to maintain stable blood sugar.

2. Monitor Portion Sizes
Even healthy foods can raise blood sugar if eaten in large quantities.

3. Stay Hydrated
Drink 8-10 glasses of water daily. Avoid sugary drinks.

4. Read Food Labels
Check for hidden sugars and choose foods with low sugar content.

5. Exercise Regularly
Physical activity helps control blood sugar. Aim for 30-45 minutes daily.

6. Monitor Blood Sugar Levels
Regular monitoring helps you understand how different foods affect your blood sugar.

7. Manage Stress
Stress hormones can raise blood sugar. Practice yoga, meditation, or deep breathing.

When to Consult a Dietician

While general guidelines help, diabetes management is highly individual. Factors like:
- Type of diabetes (Type 1, Type 2, Gestational)
- Medications you're taking
- Other health conditions
- Your lifestyle and food preferences

All these require a personalized approach. A qualified dietician like Dr. Zalak Vaghasia can create a customized meal plan that:
- Fits your lifestyle
- Accounts for your medication
- Considers your food preferences
- Helps achieve your health goals

Don't let diabetes control your life. With the right diet and guidance, you can manage your blood sugar effectively and enjoy a healthy, fulfilling life.

Book a consultation with Dr. Zalak Vaghasia for a personalized diabetes diet plan tailored to your needs!",
                'status' => 'published',
                'published_at' => Carbon::now()->subDays(2),
                'is_featured' => true,
                'tags' => ['Diabetes', 'Blood Sugar', 'Diabetic Diet', 'Health Management'],
                'meta_title' => 'Diabetes Diet Plan: Control Blood Sugar Naturally - Expert Guide',
                'meta_description' => 'Learn how to manage diabetes naturally with the right diet. Expert diabetes meal plan and nutrition tips from Dr. Zalak Vaghasia, Rajkot.',
            ],
        ];

        foreach ($posts as $postData) {
            $postData['author_id'] = $author->id;

            // Check if post already exists
            $existingPost = Post::where('slug', $postData['slug'])->first();

            if ($existingPost) {
                $this->command->info("Post '{$postData['title']}' already exists. Skipping...");
                continue;
            }

            Post::create($postData);
            $this->command->info("Created post: {$postData['title']}");
        }

        $this->command->info('Blog posts seeded successfully!');
    }
}
