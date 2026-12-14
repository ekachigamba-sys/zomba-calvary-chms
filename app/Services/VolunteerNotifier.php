<?php

namespace App\Services;

use App\Models\ShiftAssignment;
use Illuminate\Support\Facades\Mail;

class VolunteerNotifier
{
    public function __construct(protected SmsGateway $sms)
    {
    }

    public function remind(ShiftAssignment $assignment): void
    {
        $assignment->loadMissing(['member', 'shift.ministry']);

        $member = $assignment->member;
        $shift = $assignment->shift;

        if (! $member || ! $shift) {
            return;
        }

        $when = $shift->starts_at->format('D, d M Y \a\t H:i');
        $body = "Reminder: {$member->first_name}, you are scheduled for {$shift->title} "
            ."({$shift->ministry->name}) on {$when}. Please confirm or decline in the member portal: "
            .route('portal.schedule');

        if ($member->email) {
            try {
                Mail::raw($body, function ($message) use ($member, $shift) {
                    $message->to($member->email, $member->full_name)
                        ->subject("Volunteer reminder: {$shift->title}");
                });
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $this->sms->send($member, $body);

        $assignment->update(['reminder_sent_at' => now()]);
    }
}
