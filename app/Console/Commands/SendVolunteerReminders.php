<?php

namespace App\Console\Commands;

use App\Models\ShiftAssignment;
use App\Services\VolunteerNotifier;
use Illuminate\Console\Command;

class SendVolunteerReminders extends Command
{
    protected $signature = 'chms:send-volunteer-reminders';

    protected $description = 'Send SMS and email reminders to volunteers with shifts in the next 24 hours';

    public function handle(VolunteerNotifier $notifier): int
    {
        $assignments = ShiftAssignment::with(['member', 'shift.ministry'])
            ->where('status', '!=', 'declined')
            ->whereNull('reminder_sent_at')
            ->whereHas('shift', fn ($q) => $q->whereBetween('starts_at', [now(), now()->addDay()]))
            ->get();

        foreach ($assignments as $assignment) {
            $notifier->remind($assignment);
        }

        $this->info("Sent {$assignments->count()} volunteer reminder(s).");

        return self::SUCCESS;
    }
}
