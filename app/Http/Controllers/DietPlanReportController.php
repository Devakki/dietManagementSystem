<?php

namespace App\Http\Controllers;

use App\Models\DietPlan;
use Barryvdh\DomPDF\Facade\Pdf;
use Elibyy\TCPDF\Facades\TCPDF;
use Illuminate\Http\Request;

class DietPlanReportController extends Controller
{
    /**
     * Display the diet plan in a printable format
     */
    public function print(DietPlan $dietPlan)
    {
        $patient = $dietPlan->patient;
        $recipesByCategory = $dietPlan->recipesByCategory();

        return view('reports.diet-plan-report', [
            'dietPlan' => $dietPlan,
            'patient' => $patient,
            'recipesByCategory' => $recipesByCategory,
        ]);
    }

    /**
     * Download the diet plan as PDF
     */
    public function downloadPdf(DietPlan $dietPlan)
    {
        $patient = $dietPlan->patient;
        $recipesByCategory = $dietPlan->recipesByCategory();

        $pdf = Pdf::loadView('reports.diet-plan-report', [
            'dietPlan' => $dietPlan,
            'patient' => $patient,
            'recipesByCategory' => $recipesByCategory,
        ]);

        $pdf->setPaper('a4', 'portrait');

        $filename = 'diet-plan-' . str_replace(' ', '-', strtolower($patient->name)) . '-' . now()->format('Y-m-d') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Stream the PDF in the browser
     */
    public function streamPdf(DietPlan $dietPlan)
    {
        $patient = $dietPlan->patient;
        $recipesByCategory = $dietPlan->recipesByCategory();

        $pdf = Pdf::loadView('reports.diet-plan-report', [
            'dietPlan' => $dietPlan,
            'patient' => $patient,
            'recipesByCategory' => $recipesByCategory,
        ]);

        $pdf->setPaper('a4', 'portrait');

        return $pdf->stream();
    }
}
