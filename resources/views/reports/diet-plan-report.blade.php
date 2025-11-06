<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diet Plan Report - {{ $dietPlan->plan_name }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #4a5568;
        }

        .header h1 {
            font-size: 28px;
            color: #2d3748;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .header .subtitle {
            font-size: 14px;
            color: #718096;
            margin-bottom: 5px;
        }

        .patient-info {
            background-color: #f7fafc;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            border: 1px solid #e2e8f0;
        }

        .patient-info h2 {
            font-size: 16px;
            color: #2d3748;
            margin-bottom: 12px;
            font-weight: bold;
            border-bottom: 2px solid #cbd5e0;
            padding-bottom: 5px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .info-item {
            display: flex;
            padding: 5px 0;
        }

        .info-label {
            font-weight: bold;
            color: #4a5568;
            min-width: 120px;
        }

        .info-value {
            color: #2d3748;
        }

        .plan-details {
            background-color: #edf2f7;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            border: 1px solid #cbd5e0;
        }

        .plan-details h2 {
            font-size: 16px;
            color: #2d3748;
            margin-bottom: 12px;
            font-weight: bold;
            border-bottom: 2px solid #a0aec0;
            padding-bottom: 5px;
        }

        .calorie-summary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            text-align: center;
        }

        .calorie-summary h3 {
            font-size: 14px;
            margin-bottom: 5px;
            font-weight: normal;
            opacity: 0.9;
        }

        .calorie-summary .calorie-number {
            font-size: 36px;
            font-weight: bold;
            margin: 10px 0;
        }

        .meal-section {
            margin-bottom: 30px;
            page-break-inside: avoid;
        }

        .meal-category-header {
            background-color: #4299e1;
            color: white;
            padding: 12px 15px;
            border-radius: 6px 6px 0 0;
            margin-bottom: 0;
            font-size: 16px;
            font-weight: bold;
        }

        .recipes-container {
            border: 2px solid #4299e1;
            border-top: none;
            border-radius: 0 0 6px 6px;
            overflow: hidden;
        }

        .recipe-card {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
            background-color: #ffffff;
        }

        .recipe-card:last-child {
            border-bottom: none;
        }

        .recipe-card:nth-child(even) {
            background-color: #f7fafc;
        }

        .recipe-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .recipe-name {
            font-size: 15px;
            font-weight: bold;
            color: #2d3748;
        }

        .recipe-calories {
            background-color: #48bb78;
            color: white;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: bold;
        }

        .recipe-details {
            margin-top: 8px;
        }

        .recipe-detail-row {
            display: flex;
            gap: 20px;
            margin-bottom: 5px;
            font-size: 11px;
        }

        .recipe-detail-item {
            display: flex;
            align-items: center;
        }

        .detail-label {
            font-weight: bold;
            color: #4a5568;
            margin-right: 5px;
        }

        .detail-value {
            color: #2d3748;
        }

        .recipe-description {
            color: #718096;
            font-size: 11px;
            margin-top: 8px;
            font-style: italic;
            line-height: 1.5;
        }

        .recipe-notes {
            background-color: #fef5e7;
            border-left: 3px solid #f59e0b;
            padding: 8px 12px;
            margin-top: 10px;
            border-radius: 4px;
        }

        .recipe-notes-label {
            font-weight: bold;
            color: #d97706;
            font-size: 10px;
            text-transform: uppercase;
            margin-bottom: 3px;
        }

        .recipe-notes-text {
            color: #78350f;
            font-size: 11px;
            line-height: 1.4;
        }

        .tags {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin-top: 8px;
        }

        .tag {
            background-color: #e2e8f0;
            color: #4a5568;
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 9px;
            font-weight: 600;
        }

        .general-notes {
            background-color: #fffbeb;
            border: 2px dashed #fbbf24;
            padding: 15px;
            border-radius: 8px;
            margin-top: 25px;
            page-break-inside: avoid;
        }

        .general-notes h3 {
            font-size: 14px;
            color: #92400e;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .general-notes p {
            color: #78350f;
            line-height: 1.6;
            font-size: 12px;
        }

        .footer {
            margin-top: 40px;
            padding-top: 15px;
            border-top: 2px solid #e2e8f0;
            text-align: center;
            color: #718096;
            font-size: 10px;
        }

        .footer-info {
            margin-bottom: 5px;
        }

        @media print {
            body {
                padding: 10px;
            }

            .meal-section {
                page-break-inside: avoid;
            }

            .recipe-card {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>Personalized Diet Plan</h1>
        <div class="subtitle">{{ $dietPlan->plan_name }}</div>
        <div class="subtitle">Report Generated: {{ now()->format('F d, Y - h:i A') }}</div>
    </div>

    <!-- Patient Information -->
    <div class="patient-info">
        <h2>Patient Information</h2>
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">Name:</span>
                <span class="info-value">{{ $patient->name }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Gender:</span>
                <span class="info-value">{{ ucfirst($patient->gender) }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Age:</span>
                <span class="info-value">{{ $patient->age }} years</span>
            </div>
            <div class="info-item">
                <span class="info-label">Mobile:</span>
                <span class="info-value">{{ $patient->mobile_number }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Current Weight:</span>
                <span class="info-value">{{ $dietPlan->patient_weight }} kg</span>
            </div>
            <div class="info-item">
                <span class="info-label">Height:</span>
                <span class="info-value">{{ $patient->height }} cm</span>
            </div>
            @if($patient->target_weight)
            <div class="info-item">
                <span class="info-label">Target Weight:</span>
                <span class="info-value">{{ $patient->target_weight }} kg</span>
            </div>
            @endif
            @if($patient->goal_type)
            <div class="info-item">
                <span class="info-label">Goal Type:</span>
                <span class="info-value">{{ str_replace('_', ' ', ucwords($patient->goal_type, '_')) }}</span>
            </div>
            @endif
        </div>
    </div>

    <!-- Plan Details -->
    <div class="plan-details">
        <h2>Plan Details</h2>
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">Plan Date:</span>
                <span class="info-value">{{ \Carbon\Carbon::parse($dietPlan->plan_date)->format('F d, Y') }}</span>
            </div>
            @if($dietPlan->meeting)
            <div class="info-item">
                <span class="info-label">Visit Number:</span>
                <span class="info-value">#{{ $dietPlan->meeting->meeting_number }}</span>
            </div>
            @endif
            <div class="info-item">
                <span class="info-label">Total Recipes:</span>
                <span class="info-value">{{ $recipesByCategory->sum(fn($recipes) => $recipes->count()) }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Meal Categories:</span>
                <span class="info-value">{{ $recipesByCategory->count() }}</span>
            </div>
        </div>
    </div>

    <!-- Calorie Summary -->
    <div class="calorie-summary">
        <h3>Daily Calorie Target</h3>
        <div class="calorie-number">{{ number_format($dietPlan->total_calories) }} kcal</div>
    </div>

    <!-- Meal Plan by Category -->
    @foreach($recipesByCategory as $categoryName => $recipes)
    <div class="meal-section">
        <div class="meal-category-header">
            {{ $categoryName }}
        </div>
        <div class="recipes-container">
            @foreach($recipes as $recipe)
            <div class="recipe-card">
                <div class="recipe-header">
                    <div class="recipe-name">{{ $recipe->name }}</div>
                    <div class="recipe-calories">{{ $recipe->calories }} kcal</div>
                </div>

                <div class="recipe-details">
                    <div class="recipe-detail-row">
                        @if($recipe->serving_size)
                        <div class="recipe-detail-item">
                            <span class="detail-label">Serving:</span>
                            <span class="detail-value">{{ $recipe->serving_size }}</span>
                        </div>
                        @endif

                        @if($recipe->diet_type)
                        <div class="recipe-detail-item">
                            <span class="detail-label">Diet Type:</span>
                            <span class="detail-value">{{ $recipe->diet_type }}</span>
                        </div>
                        @endif

                        @if($recipe->difficulty_level)
                        <div class="recipe-detail-item">
                            <span class="detail-label">Difficulty:</span>
                            <span class="detail-value">{{ $recipe->difficulty_level }}</span>
                        </div>
                        @endif
                    </div>

                    @if($recipe->cuisine_type)
                    <div class="recipe-detail-row">
                        <div class="recipe-detail-item">
                            <span class="detail-label">Cuisine:</span>
                            <span class="detail-value">{{ $recipe->cuisine_type }}</span>
                        </div>

                        @if($recipe->meal_goal)
                        <div class="recipe-detail-item">
                            <span class="detail-label">Goal:</span>
                            <span class="detail-value">{{ $recipe->meal_goal }}</span>
                        </div>
                        @endif
                    </div>
                    @endif
                </div>

                @if($recipe->description)
                <div class="recipe-description">
                    {{ $recipe->description }}
                </div>
                @endif

                @if($recipe->pivot->notes)
                <div class="recipe-notes">
                    <div class="recipe-notes-label">Special Instructions</div>
                    <div class="recipe-notes-text">{{ $recipe->pivot->notes }}</div>
                </div>
                @endif

                @if($recipe->tags)
                <div class="tags">
                    @php
                        $tags = is_array($recipe->tags) ? $recipe->tags : (is_string($recipe->tags) ? json_decode($recipe->tags, true) : []);
                    @endphp
                    @if($tags && is_array($tags))
                        @foreach($tags as $tag)
                        <span class="tag">{{ $tag }}</span>
                        @endforeach
                    @endif
                </div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endforeach

    <!-- General Notes -->
    @if($dietPlan->notes)
    <div class="general-notes">
        <h3>General Instructions & Notes</h3>
        <p>{{ $dietPlan->notes }}</p>
    </div>
    @endif

    <!-- Footer -->
    <div class="footer">
        <div class="footer-info">This diet plan is personalized for {{ $patient->name }}</div>
        <div class="footer-info">Please follow the instructions carefully and consult with your dietitian for any modifications</div>
        <div class="footer-info">Generated on {{ now()->format('F d, Y') }} | Diet Management System</div>
    </div>
</body>
</html>
