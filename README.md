# Nutritionist Diet Management System

A comprehensive Laravel-based diet management system with Filament admin panel for nutritionists to manage customers, recipes, and automated diet plan generation.

## Features

- ✅ **Customer Management**: Track customer profiles with metrics (age, weight, height, activity level, goals)
- ✅ **Recipe Library**: Store recipes with detailed nutritional information per serving
- ✅ **Diet Plans**: Create multi-day diet plans composed of meals and recipes
- ✅ **Auto-Aggregation**: Automatic calculation of nutritional totals across meals, days, and entire plans
- ✅ **AI Plan Generation**: Deterministic algorithm to generate personalized 7-day diet plans based on customer metrics (BMR, TDEE, calorie targets)
- ✅ **Progress Tracking**: Log customer progress including weight, measurements, and adherence scores
- ✅ **REST API**: JSON endpoints for mobile/frontend integration
- ✅ **Filament Admin UI**: Modern, intuitive admin interface

## Tech Stack

- **Laravel** 11.x
- **Filament Admin** v3.3
- **SQLite** (default) / MySQL
- **PHP** 8.2+
- **Livewire** v3

## Quick Start

```bash
# Already done during setup:
composer install
php artisan migrate:fresh --seed
php artisan make:filament-user --name="Admin" --email="admin@example.com" --password="password"

# Start the application
php artisan serve

# In another terminal, start queue worker
php artisan queue:work
```

**Access the admin panel**: http://localhost:8000/admin
- Email: admin@example.com
- Password: password

## Testing

```bash
php artisan test
```

**Result**: ✅ 9 tests, 45 assertions passing

## API Endpoints

### 1. Get Customer's Active Diet Plan
```http
GET /api/customers/{id}/plan
```

### 2. Log Customer Progress
```http
POST /api/customers/{id}/progress
Content-Type: application/json

{
  "log_date": "2024-01-20",
  "weight": 78.5,
  "adherence_score": 95,
  "notes": "Feeling great!"
}
```

### 3. Search Recipes
```http
POST /api/recipes/search
Content-Type: application/json

{
  "tags": ["breakfast", "vegetarian"],
  "min_calories": 200,
  "max_calories": 500,
  "limit": 10
}
```

## AI Plan Generation

The system generates personalized diet plans using:

1. **BMR Calculation** (Mifflin-St Jeor Equation)
2. **TDEE** based on activity level
3. **Target Calories** adjusted for goals (weight loss: -500, muscle gain: +300)
4. **Meal Distribution**: Breakfast 25%, Lunch 35%, Dinner 30%, Snack 10%
5. **Smart Recipe Selection**: Matches meal types, tags, and calorie targets

To generate a plan:
1. Go to Customers → View a customer
2. Click "Generate AI Diet Plan"
3. Review the generated plan in Diet Plans

## Sample Data

The seeder includes **12 recipes**:
- 3 Breakfasts (350-380 cal)
- 3 Lunches (320-420 cal)
- 4 Dinners (260-380 cal)
- 2 Snacks (240-280 cal)

All recipes include complete nutrition info, ingredients, instructions, and tags.

## Key Features

### Automatic Nutrition Aggregation
```
Recipe (per serving) → MealRecipe (× servings) → Meal (sum) → DietPlan (sum & averages)
```

All calculations happen automatically via Eloquent events.

### Database Structure
- **customers**: Client profiles with metrics
- **recipes**: Nutrition library with tags
- **diet_plans**: Multi-day meal plans
- **meals**: Individual meals with day/type
- **meal_recipe**: Pivot with servings calculation
- **customer_assignments**: Plan assignments
- **progress_logs**: Weight & adherence tracking

## Customization

### Add Custom Tags
Edit `app/Filament/Resources/RecipeResource.php`

### Adjust Meal Distribution
Edit `getMealDistribution()` in `app/Jobs/GenerateDietPlanJob.php`

### Change Calorie Targets
Edit `calculateTargetCalories()` in `app/Models/Customer.php`

## Troubleshooting

**Queue not processing?**
```bash
php artisan queue:work
```

**Totals not updating?**
```bash
php artisan cache:clear
php artisan tinker
>>> App\Models\DietPlan::find(1)->recalculateTotals();
```

**Need more recipes?**
```bash
php artisan db:seed --class=DatabaseSeeder
```

## Project Structure

```
app/
├── Models/              # Eloquent models with business logic
├── Filament/Resources/  # Admin panel UI
├── Http/Controllers/    # API endpoints
└── Jobs/                # Background tasks

database/
├── migrations/          # Database schema
├── factories/           # Test data generators
└── seeders/             # Sample data

tests/Feature/           # PHPUnit tests
```

## Development Commands

```bash
# Run tests
php artisan test

# Fresh database with sample data
php artisan migrate:fresh --seed

# Create admin user
php artisan make:filament-user

# Clear caches
php artisan optimize:clear

# View queue jobs
php artisan queue:work --verbose
```

## Production Deployment

```bash
# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set up supervisor for queue worker
# Use Redis for queues (update .env)
QUEUE_CONNECTION=redis
```

## License

Development prototype - customize as needed.

---

**Built with Laravel 11 & Filament v3** 🥗

Ready to help nutritionists manage client diets efficiently!
