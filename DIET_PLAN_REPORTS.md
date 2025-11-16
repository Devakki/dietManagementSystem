# Diet Plan Report Feature

## Overview

The Diet Management System now includes a comprehensive diet plan reporting feature that allows you to generate professional, printable reports for your patients.

## Features

### 1. **Professional PDF Reports**
- Beautifully formatted diet plan reports
- Patient information section with goals and measurements
- Organized meal plans by category (Breakfast, Lunch, Dinner, Snacks, etc.)
- Calorie tracking and nutritional information
- Recipe details including serving size, diet type, and difficulty level
- Special instructions and notes for each recipe
- General plan notes and instructions

### 2. **Multiple Export Options**
- **Download PDF**: Download the diet plan as a PDF file
- **Print View**: Open a printer-friendly view in a new browser tab
- **Stream PDF**: View the PDF directly in the browser

## How to Use

### From the Filament Admin Panel

1. **Navigate to a Patient's Diet Plans**
   - Go to **Patients** in the admin panel
   - Select a patient
   - Click on the **Diet Plans** tab

2. **Generate a Report**
   - Find the diet plan you want to export
   - You'll see three action buttons for each diet plan:
     - **Download PDF** (Green button with download icon)
     - **Print** (Blue button with printer icon)
     - **View** (View the diet plan details)
     - **Edit** (Edit the diet plan)

3. **Download PDF**
   - Click the "Download PDF" button
   - The PDF will be automatically downloaded to your device
   - Filename format: `diet-plan-{patient-name}-{date}.pdf`

4. **Print**
   - Click the "Print" button
   - A new browser tab will open with a printer-friendly view
   - Use your browser's print function (Ctrl+P or Cmd+P)
   - You can also save as PDF from the print dialog

## Report Contents

### Header Section
- Diet plan name
- Report generation date and time

### Patient Information
- Name, gender, age
- Mobile number
- Current weight and height
- Target weight (if set)
- Goal type (Weight Loss, Health Related, etc.)

### Plan Details
- Plan date
- Visit number (if linked to a meeting)
- Total recipes count
- Number of meal categories

### Daily Calorie Target
- Large, prominent display of total daily calories

### Meal Plan Breakdown
For each meal category (Breakfast, Lunch, Dinner, Snacks, etc.):
- **Recipe Name** with calorie count
- **Serving Size**: Portion information
- **Diet Type**: Low-Carb, Keto, Vegan, etc.
- **Difficulty Level**: Easy, Medium, Hard
- **Cuisine Type**: Indian, Chinese, Italian, etc.
- **Meal Goal**: Weight Loss, Muscle Gain, etc.
- **Description**: Brief recipe description
- **Special Instructions**: Any notes specific to this recipe in the plan
- **Tags**: Quick reference tags (if available)

### General Instructions
- Overall diet plan notes and instructions
- Important reminders for the patient

### Footer
- Patient name reminder
- Important disclaimer
- Generation date
- System attribution

## Using the API Routes

If you want to integrate the reports into your own application:

### Print View
```
GET /diet-plan/{dietPlanId}/print
```
Returns an HTML view suitable for printing.

### Download PDF
```
GET /diet-plan/{dietPlanId}/pdf
```
Downloads the diet plan as a PDF file.

### Stream PDF
```
GET /diet-plan/{dietPlanId}/pdf-stream
```
Displays the PDF in the browser.

## Command Line Testing

Test the report generation from the command line:

```bash
# Test with the first available diet plan
php artisan diet-plan:test-report

# Test with a specific diet plan ID
php artisan diet-plan:test-report 1
```

This will:
- Display diet plan information
- Show recipes by category
- Generate a PDF
- Save it to `storage/app/test-diet-plan-{id}.pdf`

## Customization

### Styling
The report template is located at:
```
resources/views/reports/diet-plan-report.blade.php
```

You can customize:
- Colors and fonts
- Layout and spacing
- Header and footer content
- Section organization

### PDF Configuration
DomPDF configuration is available at:
```
config/dompdf.php
```

Adjust settings for:
- Paper size (default: A4)
- Orientation (default: portrait)
- Font rendering
- Image handling

## Technical Details

### Technologies Used
- **Laravel 11**: Backend framework
- **Filament 3**: Admin panel
- **DomPDF**: PDF generation library
- **Blade**: Template engine

### Files Created/Modified

**New Files:**
- `resources/views/reports/diet-plan-report.blade.php` - Report template
- `app/Http/Controllers/DietPlanReportController.php` - Report controller
- `app/Console/Commands/TestDietPlanReport.php` - Test command

**Modified Files:**
- `app/Filament/Resources/PatientResource/Pages/ManageDietPlans.php` - Added export actions
- `app/Models/DietPlan.php` - Fixed `recipesByCategory()` method
- `routes/web.php` - Added report routes

### Dependencies Added
- `barryvdh/laravel-dompdf` (v3.1.1)

## Tips for Best Results

1. **Complete Information**: Ensure all patient and recipe information is filled out for comprehensive reports
2. **Recipe Details**: Add descriptions and special instructions for better context
3. **Categories**: Organize recipes into appropriate meal categories
4. **Notes**: Use the notes field for important dietary restrictions or guidelines
5. **Regular Updates**: Keep patient weight and measurements current

## Troubleshooting

### PDF Not Generating
- Check that the patient has recipes in their diet plan
- Ensure all required relationships are loaded (patient, recipes, meal categories)
- Check Laravel logs at `storage/logs/laravel.log`

### Styling Issues
- Clear the view cache: `php artisan view:clear`
- Check CSS in the Blade template
- Verify fonts are available to DomPDF

### Missing Data
- Confirm recipes have meal categories assigned
- Check pivot table `diet_plan_recipe` has correct data
- Verify patient information is complete

## Future Enhancements

Potential features for future development:
- Email reports directly to patients
- Nutritional breakdown charts
- Progress tracking over multiple plans
- Meal prep shopping lists
- Weekly meal calendars
- Multi-language support
- Custom branding/logos

## Support

For issues or questions about the diet plan reports:
1. Check the Laravel logs
2. Run the test command to verify functionality
3. Review the blade template for any errors
4. Ensure all database relationships are properly set up

---

**Version**: 1.0
**Last Updated**: November 6, 2025
**Compatible with**: Laravel 11, Filament 3
