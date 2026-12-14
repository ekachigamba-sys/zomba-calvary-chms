<?php

namespace App\Services;

use App\Models\Member;
use App\Models\MessageLog;
use Illuminate\Support\Facades\Mail;

class AutomationService
{
    /**
     * Welcome workflow fired when someone is flagged as a first-time visitor.
     * Demonstrates the "no one falls through the cracks" automated engagement
     * story. Swap the inline copy for an editable workflow template later.
     */
    public function sendVisitorWelcome(Member $member): void
    {
        $church = config('church.name');

        $body = "Dear {$member->first_name},\n\n"
            ."Thank you for worshipping with us at {$church}! We are so glad you came. "
            ."Someone from our welcome team will be in touch during the week. If we can pray "
            ."with you or answer any questions, simply reply to this message.\n\n"
            ."In Christ,\nThe {$church} Family";

        $log = MessageLog::create([
            'member_id' => $member->id,
            'channel' => 'email',
            'recipient' => $member->email ?: 'no-email',
            'subject' => 'Welcome to '.$church,
            'body' => $body,
            'status' => 'queued',
        ]);

        if (! $member->email) {
            $log->update(['status' => 'failed', 'error' => 'No email address on file.']);

            return;
        }

        try {
            Mail::raw($body, function ($message) use ($member, $church) {
                $message->to($member->email, $member->full_name)
                    ->subject('Welcome to '.$church);
            });

            $log->update(['status' => 'sent', 'sent_at' => now()]);
        } catch (\Throwable $e) {
            report($e);
            $log->update(['status' => 'failed', 'error' => $e->getMessage()]);
        }
    }
}
