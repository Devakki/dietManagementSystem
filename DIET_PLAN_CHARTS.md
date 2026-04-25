# Diet Plan Charts & Visualizations

This document explains the chart and visualization features added to the Diet Plan Management System.

## Overview

Three types of charts have been implemented to help visualize diet plan data:

1. **Calorie Distribution Chart** - Shows calorie breakdown by meal category in PDF reports
2. **DietPlanCaloriesChart Widget** - Filament widget for viewing calorie distribution
3. **PatientWeightProgressChart Widget** - Filament widget for tracking patient weight over time

---

## 1. Calorie Distribution Chart (PDF Reports)

### Location
This chart appears in the diet plan PDF reports and print views.

### Features
- **Bar chart** showing calories for each meal category (Breakfast, Lunch, Dinner, Snacks, etc.)
- **Colorful visualization** with different colors for each meal category
- **Automatic calculation** based on recipes in each category
- **Professional styling** matching the report design

### How to View
1. Navigate to a patient's diet plans
2. Click on any diet plan
3. Click the **Download PDF** or **Print** action
4. The chart will appear after the calorie summary section

### Technical Details
- Uses **Chart.js 4.4.0** library loaded from CDN
- Data is calculated server-side using PHP
- Chart type: Bar chart
- Display format: Calories in kcal
- Colors: Auto-assigned from predefined palette

### File Location
[resources/views/reports/diet-plan-report.blade.php](resources/views/reports/diet-plan-report.blade.php#L381-L385)

---

## 2. DietPlanCaloriesChart Widget

### Location
This widget can be added to any Filament page or dashboard to show calorie distribution for a specific diet plan.

### Features
- **Interactive bar chart** with hover tooltips
- **Dynamic data** loaded from database
- **Meal category grouping** ordered by display order
- **Customizable colors** for each category
- **Responsive design** adapts to screen size

### How to Use

#### In Custom Pages
```php
use App\Filament\Widgets\DietPlanCaloriesChart;

// In your Filament page class
protected function getHeaderWidgets(): array
{
    return [
        DietPlanCaloriesChart::make([
            'dietPlanId' => $this->record->id,
        ]),
    ];
}
```

#### In Dashboard
The widget is automatically discovered and available. To add it to the dashboard:

```php
// In app/Providers/Filament/AdminPanelProvider.php
->widgets([
    \App\Filament\Widgets\DietPlanCaloriesChart::class,
    // ... other widgets
])
```

### Widget Properties
- `dietPlanId` (int|null) - The ID of the diet plan to display
- `heading` (string) - Widget title (default: "Calorie Distribution by Meal Category")
- `sort` (int) - Display order (default: 2)

### File Location
[app/Filament/Widgets/DietPlanCaloriesChart.php](app/Filament/Widgets/DietPlanCaloriesChart.php)

---

## 3. PatientWeightProgressChart Widget

### Location
This widget tracks a patient's weight changes over time across multiple diet plans.

### Features
- **Line chart** showing weight progression
- **Two lines:**
  - Blue solid line: Actual weight recorded at each diet plan
  - Red dashed line: Target weight goal
- **Date labels** showing when each diet plan was created
- **Interactive tooltips** displaying exact weight values
- **Responsive design** adapts to screen size

### How to Use

#### In Patient Pages
```php
use App\Filament\Widgets\PatientWeightProgressChart;

// In your Filament page class
protected function getHeaderWidgets(): array
{
    return [
        PatientWeightProgressChart::make([
            'patientId' => $this->record->id,
        ]),
    ];
}
```

#### In Dashboard
```php
// In app/Providers/Filament/AdminPanelProvider.php
->widgets([
    \App\Filament\Widgets\PatientWeightProgressChart::class,
    // ... other widgets
])
```

### Widget Properties
- `patientId` (int|null) - The ID of the patient to track
- `heading` (string) - Widget title (default: "Weight Progress Over Time")
- `sort` (int) - Display order (default: 3)

### Data Requirements
- Requires at least one diet plan with `patient_weight` recorded
- Shows all diet plans for the patient ordered by `plan_date`
- Target weight comes from the patient's `target_weight` field

### File Location
[app/Filament/Widgets/PatientWeightProgressChart.php](app/Filament/Widgets/PatientWeightProgressChart.php)

---

## Chart Types & Styling

### Color Palette
The charts use a consistent color palette:
- Red: `rgba(255, 99, 132, 0.7)`
- Blue: `rgba(54, 162, 235, 0.7)`
- Yellow: `rgba(255, 206, 86, 0.7)`
- Green: `rgba(75, 192, 192, 0.7)`
- Purple: `rgba(153, 102, 255, 0.7)`
- Orange: `rgba(255, 159, 64, 0.7)`
- Grey: `rgba(199, 199, 199, 0.7)`
- Indigo: `rgba(83, 102, 255, 0.7)`

### Chart Options
All charts include:
- Y-axis starting from appropriate baseline
- Unit labels (kcal, kg)
- Tooltips showing exact values
- Responsive scaling
- Print-friendly styling

---

## Database Queries

### Calorie Distribution Query
```sql
SELECT
    meal_categories.name as category,
    SUM(recipes.calories) as total_calories
FROM diet_plan_recipe
JOIN recipes ON diet_plan_recipe.recipe_id = recipes.id
JOIN meal_categories ON diet_plan_recipe.meal_category_id = meal_categories.id
WHERE diet_plan_recipe.diet_plan_id = ?
GROUP BY meal_categories.name, meal_categories.display_order
ORDER BY meal_categories.display_order
```

### Weight Progress Query
```sql
SELECT plan_date, patient_weight
FROM diet_plans
WHERE patient_id = ?
ORDER BY plan_date ASC
```

---

## Customization Examples

### Change Chart Type
You can change the chart type by modifying the `getType()` method:

```php
protected function getType(): string
{
    return 'pie';  // Options: bar, line, pie, doughnut, radar, polarArea
}
```

### Customize Colors
Override the color palette in the `getData()` method:

```php
$colors = [
    'rgba(34, 197, 94, 0.7)',   // Custom green
    'rgba(59, 130, 246, 0.7)',  // Custom blue
    // ... add more colors
];
```

### Add Additional Chart Options
Modify the `getOptions()` method to customize behavior:

```php
protected function getOptions(): array
{
    return [
        'responsive' => true,
        'maintainAspectRatio' => false,
        'scales' => [
            'y' => [
                'beginAtZero' => true,
                'max' => 3000,  // Set maximum value
            ],
        ],
        'plugins' => [
            'title' => [
                'display' => true,
                'text' => 'Custom Chart Title',
            ],
        ],
    ];
}
```

---

## Troubleshooting

### Chart Not Displaying in PDF
**Issue:** The chart appears blank or doesn't render in PDF

**Solutions:**
1. Ensure Chart.js CDN is accessible
2. Check browser console for JavaScript errors
3. Verify `$recipesByCategory` has data
4. Try regenerating the PDF

### Widget Shows No Data
**Issue:** Widget displays but shows "No data available"

**Solutions:**
1. Verify `dietPlanId` or `patientId` is set correctly
2. Check that the diet plan/patient exists in database
3. Ensure recipes are attached to the diet plan
4. Check database relationships are working

### Chart Colors Not Showing
**Issue:** All bars/lines appear in same color

**Solutions:**
1. Check the `backgroundColor` array has enough colors
2. Verify Chart.js version is compatible (4.4.0+)
3. Clear browser cache and reload

---

## Future Enhancements

Potential improvements for the chart system:

1. **Nutritional Breakdown Charts**
   - Add charts for protein, carbs, fats
   - Show micronutrient distribution

2. **Comparison Charts**
   - Compare multiple patients
   - Compare different diet plans

3. **Goal Progress Charts**
   - Show percentage towards goal weight
   - Display timeline to target date

4. **Export Options**
   - Download charts as images
   - Export data as CSV/Excel

5. **Interactive Filtering**
   - Filter by date range
   - Filter by meal category

---

## Dependencies

- **Chart.js**: 4.4.0 (loaded from CDN)
- **Filament**: 3.x (Chart widgets)
- **Laravel**: 11.x
- **DomPDF**: For PDF generation

## Support

For questions or issues with the chart system:
1. Check this documentation
2. Review the code comments in widget files
3. Consult Chart.js documentation: https://www.chartjs.org/docs/latest/

---

**Last Updated:** November 8, 2025
**Version:** 1.0
