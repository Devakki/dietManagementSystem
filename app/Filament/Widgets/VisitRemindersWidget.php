<?php

namespace App\Filament\Widgets;

use App\Models\Meeting;
use App\Services\VisitReminderService;
use Carbon\Carbon;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class VisitRemindersWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Today\'s Visit Reminders';

    public function table(Table $table): Table
    {
        $service = new VisitReminderService();
        $reminders = $service->getTodaysReminders();
        
        // Extract meeting IDs from reminders to use in the query
        $reminderMeetingIds = [];
        foreach ($reminders as $reminder) {
            if (isset($reminder['meeting'])) {
                $reminderMeetingIds[] = $reminder['meeting']->id;
            }
        }

        return $table
            ->query(
                Meeting::where(function($query) use ($reminderMeetingIds) {
                    if (!empty($reminderMeetingIds)) {
                        $query->whereIn('id', $reminderMeetingIds);
                    } else {
                        $query->where('id', 0); // Return empty if no reminders
                    }
                })
                ->with('patient')
                ->orderBy('meeting_date', 'asc')
            )
            ->columns([
                Tables\Columns\TextColumn::make('patient.name')
                    ->label('Patient')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('meeting_number')
                    ->label('Visit #')
                    ->numeric(),
                Tables\Columns\TextColumn::make('meeting_date')
                    ->label('Date')
                    ->dateTime('M d, Y h:i A')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'completed' => 'success',
                        'scheduled' => 'info',
                        'cancelled' => 'danger',
                        'missed' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(function (string $state, $record) use ($reminders) {
                        // Determine the type from reminders data
                        foreach ($reminders as $reminder) {
                            if (isset($reminder['meeting']) && $reminder['meeting']->id === $record->id) {
                                return $reminder['type'] === 'followup' ? 'Follow-up' : $state;
                            }
                        }
                        return $state;
                    }),
                Tables\Columns\TextColumn::make('patient.mobile_number')
                    ->label('Contact')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'scheduled' => 'Scheduled',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                        'missed' => 'Missed',
                    ]),
            ]);
    }
}