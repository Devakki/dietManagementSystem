<?php

namespace App\Services;

use App\Models\Meeting;
use App\Models\Patient;
use Carbon\Carbon;

class VisitReminderService
{
    /**
     * Get today's visit reminders based on the rule:
     * If a patient visited last Saturday, remind on current Friday/Saturday
     */
    public function getTodaysReminders(): array
    {
        $today = Carbon::today();
        $reminders = [];

        // Check if today is Friday or Saturday
        if ($today->dayOfWeek === Carbon::FRIDAY || $today->dayOfWeek === Carbon::SATURDAY) {
            // Find the corresponding day from last week (Friday or Saturday)
            $lastWeekDate = $today->copy()->subWeek();
            
            $meetings = Meeting::whereDate('meeting_date', $lastWeekDate)
                ->where('status', 'completed')
                ->with('patient')
                ->get();
                
            foreach ($meetings as $meeting) {
                $reminders[] = [
                    'patient_name' => $meeting->patient->name,
                    'patient_mobile' => $meeting->patient->mobile_number ?? 'N/A',
                    'last_visit_date' => $lastWeekDate->format('M d, Y'),
                    'reminder_date' => $today->format('M d, Y'),
                    'visit_day' => $today->dayName,
                    'meeting' => $meeting,
                    'type' => 'followup'
                ];
            }
        }

        // Also include any meetings scheduled for today
        $todayMeetings = Meeting::whereDate('meeting_date', $today)
            ->where('status', 'scheduled')
            ->with('patient')
            ->get();
            
        foreach ($todayMeetings as $meeting) {
            $reminders[] = [
                'patient_name' => $meeting->patient->name,
                'patient_mobile' => $meeting->patient->mobile_number ?? 'N/A',
                'last_visit_date' => 'N/A',
                'reminder_date' => $today->format('M d, Y'),
                'visit_day' => 'Today',
                'meeting' => $meeting,
                'type' => 'scheduled'
            ];
        }

        return $reminders;
    }

    /**
     * Get upcoming visits for the week
     */
    public function getUpcomingVisits(): array
    {
        $today = Carbon::today();
        $endOfWeek = $today->copy()->endOfWeek();

        $meetings = Meeting::whereBetween('meeting_date', [$today, $endOfWeek])
            ->where('status', 'scheduled')
            ->with('patient')
            ->orderBy('meeting_date', 'asc')
            ->get();

        $upcoming = [];
        foreach ($meetings as $meeting) {
            $upcoming[] = [
                'patient_name' => $meeting->patient->name,
                'patient_mobile' => $meeting->patient->mobile_number ?? 'N/A',
                'meeting_date' => $meeting->meeting_date->format('M d, Y h:i A'),
                'visit_day' => $meeting->meeting_date->dayName,
                'meeting' => $meeting,
            ];
        }

        return $upcoming;
    }

    /**
     * Check if a patient should be reminded based on their last visit pattern
     */
    public function shouldRemindPatient(Patient $patient, Carbon $reminderDate = null): bool
    {
        if (!$reminderDate) {
            $reminderDate = Carbon::today();
        }

        // Get the patient's last completed visit
        $lastVisit = $patient->meetings()
            ->where('status', 'completed')
            ->orderBy('meeting_date', 'desc')
            ->first();

        if (!$lastVisit) {
            return false;
        }

        // Check if today is the expected follow-up day based on the last visit pattern
        // For now, we'll implement the specific logic: if visited last Saturday, remind this Friday/Saturday
        $lastVisitDate = $lastVisit->meeting_date->startOfDay();
        $expectedReminderDate = $lastVisitDate->copy()->addWeek();

        // Check if today matches the expected reminder pattern
        if ($lastVisitDate->dayOfWeek === Carbon::SATURDAY) {
            // If last visit was Saturday, remind on Friday or Saturday of following week
            $expectedFriday = $expectedReminderDate->copy()->previous(Carbon::FRIDAY);
            $expectedSaturday = $expectedReminderDate->copy()->previous(Carbon::SATURDAY);
            
            return $reminderDate->isSameDay($expectedFriday) || $reminderDate->isSameDay($expectedSaturday);
        }

        return false;
    }
}